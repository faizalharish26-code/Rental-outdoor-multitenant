<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\TenantPayout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TenantFinanceController extends Controller
{
    public const CLEARING_DAYS = 3;

    /** @var list<string> */
    public const SUPPORTED_BANKS = [
        'BCA',
        'BRI',
        'BNI',
        'Mandiri',
        'BSI',
        'CIMB Niaga',
        'Bank Jatim',
        'GoPay',
        'OVO',
        'DANA',
        'ShopeePay',
    ];

    public function index(Tenant $tenant): View
    {
        Gate::authorize('viewAny', [Product::class, $tenant]);

        $balances = $this->calculateBalances($tenant);

        $orders = Order::query()
            ->where('tenant_id', $tenant->id)
            ->with('user')
            ->latest()
            ->paginate(10, ['*'], 'orders_page');

        $payouts = TenantPayout::query()
            ->where('tenant_id', $tenant->id)
            ->latest()
            ->paginate(10, ['*'], 'payouts_page');

        return view('tenant.finance.index', [
            'tenant' => $tenant,
            'clearingDays' => self::CLEARING_DAYS,
            'supportedBanks' => self::SUPPORTED_BANKS,
            'commissionRate' => $balances['commissionRate'],
            'platformCommissionAmount' => $balances['platformCommissionAmount'],
            'totalGrossRevenue' => $balances['totalGrossRevenue'],
            'walkInRevenue' => $balances['walkInRevenue'],
            'clearingBalance' => $balances['clearingBalance'],
            'totalRequestedOrPaid' => $balances['totalRequestedOrPaid'],
            'availableBalance' => $balances['availableBalance'],
            'orders' => $orders,
            'payouts' => $payouts,
        ]);
    }

    public function updateBankAccount(Request $request, Tenant $tenant): RedirectResponse
    {
        $this->authorizeOwner($request, $tenant);

        $validated = $request->validate([
            'payout_bank_name' => ['required', 'string', 'max:100'],
            'payout_account_number' => ['required', 'string', 'min:5', 'max:50'],
            'payout_account_holder' => ['required', 'string', 'min:2', 'max:150'],
        ]);

        $tenant->update([
            'payout_bank_name' => trim($validated['payout_bank_name']),
            'payout_account_number' => trim($validated['payout_account_number']),
            'payout_account_holder' => trim($validated['payout_account_holder']),
        ]);

        AuditLog::record(
            actorId: $request->user()?->id,
            action: 'tenant.bank_account_updated',
            description: "Memperbarui rekening pencairan utama toko {$tenant->name} ({$tenant->payout_bank_name} · {$tenant->payout_account_number}).",
            tenantId: $tenant->id,
            subjectType: Tenant::class,
            subjectId: (string) $tenant->id,
            ipAddress: $request->ip(),
        );

        return back()->with('success', 'Rekening pencairan utama toko berhasil disimpan.');
    }

    public function storePayout(Request $request, Tenant $tenant): RedirectResponse
    {
        $this->authorizeOwner($request, $tenant);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:10000'],
            'bank_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'min:5', 'max:50'],
            'account_holder' => ['required', 'string', 'min:2', 'max:150'],
        ]);

        $bankName = trim($validated['bank_name']);
        $accountNumber = trim($validated['account_number']);
        $accountHolder = trim($validated['account_holder']);

        $payout = null;

        DB::transaction(function () use ($tenant, $validated, $bankName, $accountNumber, $accountHolder, &$payout): void {
            $balances = $this->calculateBalances($tenant, lock: true);
            $availableBalance = $balances['availableBalance'];
            $clearingBalance = $balances['clearingBalance'];
            $requestedAmount = (float) $validated['amount'];

            if ($requestedAmount > $availableBalance) {
                $message = 'Nominal pencairan melebihi saldo tersedia (Rp '.number_format($availableBalance, 0, ',', '.').').';

                if ($clearingBalance > 0) {
                    $message .= ' Dana Rp '.number_format($clearingBalance, 0, ',', '.').' masih dalam masa kliring '.self::CLEARING_DAYS.' hari.';
                }

                throw ValidationException::withMessages([
                    'amount' => $message,
                ]);
            }

            $payout = TenantPayout::create([
                'tenant_id' => $tenant->id,
                'order_id' => null,
                'amount' => $requestedAmount,
                'bank_name' => $bankName,
                'account_number' => $accountNumber,
                'account_holder' => $accountHolder,
                'status' => 'pending',
                'reference_code' => 'PO-'.strtoupper(Str::random(10)),
                'paid_at' => null,
            ]);

            if (! $tenant->payout_bank_name || ! $tenant->payout_account_number) {
                $tenant->update([
                    'payout_bank_name' => $bankName,
                    'payout_account_number' => $accountNumber,
                    'payout_account_holder' => $accountHolder,
                ]);
            }
        });

        if ($payout instanceof TenantPayout) {
            AuditLog::record(
                actorId: $request->user()?->id,
                action: 'payout.requested',
                description: "Mengajukan pencairan dana {$payout->reference_code} sebesar Rp ".number_format((float) $payout->amount, 0, ',', '.')." ke {$payout->bank_name} ({$payout->account_number}).",
                tenantId: $tenant->id,
                subjectType: TenantPayout::class,
                subjectId: (string) $payout->id,
                ipAddress: $request->ip(),
            );
        }

        return back()->with('success', 'Pengajuan pencairan dana berhasil dibuat dan menunggu pemrosesan.');
    }

    private function authorizeOwner(Request $request, Tenant $tenant): void
    {
        $user = $request->user();
        $isOwner = $user !== null && $user->tenantStaff()
            ->where('tenant_id', $tenant->id)
            ->where('role', 'owner')
            ->where('is_active', true)
            ->exists();

        abort_unless($isOwner, 403);
    }

    /**
     * @return array{commissionRate: float, platformCommissionAmount: float, totalGrossRevenue: float, walkInRevenue: float, clearingBalance: float, totalRequestedOrPaid: float, availableBalance: float}
     */
    private function calculateBalances(Tenant $tenant, bool $lock = false): array
    {
        $clearingCutoff = now()->subDays(self::CLEARING_DAYS);
        $commissionRate = TenantPayout::platformCommissionRate();
        $netFactor = max(0.0, 1 - ($commissionRate / 100));

        // Hanya transaksi online yang masuk ke saldo platform/kliring & pencairan dana
        $completedQuery = Order::query()
            ->where('tenant_id', $tenant->id)
            ->where('source', '!=', 'walk_in')
            ->where('status', 'completed');

        $walkInQuery = Order::query()
            ->where('tenant_id', $tenant->id)
            ->where('source', 'walk_in')
            ->whereIn('status', ['fulfilled', 'completed']);

        $settledQuery = Order::query()
            ->where('tenant_id', $tenant->id)
            ->where('source', '!=', 'walk_in')
            ->where('status', 'completed')
            ->where('updated_at', '<=', $clearingCutoff);

        $clearingQuery = Order::query()
            ->where('tenant_id', $tenant->id)
            ->where('source', '!=', 'walk_in')
            ->where(function ($query) use ($clearingCutoff): void {
                $query->whereIn('status', ['paid', 'fulfilled', 'picked_up'])
                    ->orWhere(function ($completedRecent) use ($clearingCutoff): void {
                        $completedRecent->where('status', 'completed')
                            ->where('updated_at', '>', $clearingCutoff);
                    });
            });

        $payoutQuery = TenantPayout::query()
            ->where('tenant_id', $tenant->id)
            ->whereIn('status', ['pending', 'approved', 'paid', 'completed']);

        if ($lock) {
            $completedQuery->lockForUpdate();
            $walkInQuery->lockForUpdate();
            $settledQuery->lockForUpdate();
            $clearingQuery->lockForUpdate();
            $payoutQuery->lockForUpdate();
        }

        $totalGrossRevenue = (float) $completedQuery->sum('total_amount');
        $walkInRevenue = (float) $walkInQuery->sum('total_amount');
        $settledGrossRevenue = (float) $settledQuery->sum('total_amount');
        $grossClearingBalance = (float) $clearingQuery->sum('total_amount');
        $totalRequestedOrPaid = (float) $payoutQuery->sum('amount');

        $platformCommissionAmount = round($totalGrossRevenue * ($commissionRate / 100), 2);
        $netSettledRevenue = round($settledGrossRevenue * $netFactor, 2);
        $clearingBalance = round($grossClearingBalance * $netFactor, 2);
        $availableBalance = max(0.0, $netSettledRevenue - $totalRequestedOrPaid);

        return [
            'commissionRate' => $commissionRate,
            'platformCommissionAmount' => $platformCommissionAmount,
            'totalGrossRevenue' => $totalGrossRevenue,
            'walkInRevenue' => $walkInRevenue,
            'clearingBalance' => $clearingBalance,
            'totalRequestedOrPaid' => $totalRequestedOrPaid,
            'availableBalance' => $availableBalance,
        ];
    }
}
