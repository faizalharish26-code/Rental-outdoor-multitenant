<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Tenant;
use App\Models\TenantPayout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminPayoutController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless((bool) $request->user()?->isPlatformAdmin(), 403);

        $status = trim((string) $request->query('status', ''));

        $payouts = TenantPayout::query()
            ->with('tenant')
            ->when(in_array($status, ['pending', 'completed', 'rejected'], true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $pendingCount = TenantPayout::query()->where('status', 'pending')->count();
        $pendingAmount = (float) TenantPayout::query()->where('status', 'pending')->sum('amount');
        $completedAmount = (float) TenantPayout::query()->whereIn('status', ['completed', 'paid'])->sum('amount');
        $commissionSettings = TenantPayout::platformCommissionSettings();
        $commissionRate = $commissionSettings['rate'];
        $completedGrossVolume = (float) Order::query()
            ->where('status', 'completed')
            ->where('source', '!=', 'walk_in')
            ->whereHas('tenant', fn ($q) => $q->where('status', 'active'))
            ->sum('total_amount');
        $platformCommissionTotal = round($completedGrossVolume * ($commissionRate / 100), 2);
        $platformCommissionWithdrawn = TenantPayout::platformCommissionWithdrawnTotal();
        $platformCommissionAvailable = max(0.0, $platformCommissionTotal - $platformCommissionWithdrawn);

        $tenantCommissions = Tenant::query()
            ->where('status', 'active')
            ->withCount(['orders as completed_orders_count' => fn ($q) => $q->where('status', 'completed')->where('source', '!=', 'walk_in')])
            ->withSum(['orders as completed_gross_sum' => fn ($q) => $q->where('status', 'completed')->where('source', '!=', 'walk_in')], 'total_amount')
            ->orderByDesc('completed_gross_sum')
            ->get()
            ->map(function (Tenant $tenant) use ($commissionRate): array {
                $gross = (float) ($tenant->completed_gross_sum ?? 0);
                $commission = round($gross * ($commissionRate / 100), 2);

                return [
                    'tenant' => $tenant,
                    'orders_count' => (int) ($tenant->completed_orders_count ?? 0),
                    'gross' => $gross,
                    'commission' => $commission,
                    'net' => max(0.0, $gross - $commission),
                ];
            });

        return view('admin.payouts.index', [
            'payouts' => $payouts,
            'status' => $status,
            'pendingCount' => $pendingCount,
            'pendingAmount' => $pendingAmount,
            'completedAmount' => $completedAmount,
            'commissionRate' => $commissionRate,
            'platformCommissionTotal' => $platformCommissionTotal,
            'platformCommissionWithdrawn' => $platformCommissionWithdrawn,
            'platformCommissionRevenue' => $platformCommissionAvailable,
            'commissionWithdrawals' => $commissionSettings['withdrawals'],
            'tenantCommissions' => $tenantCommissions,
            'supportedBanks' => TenantFinanceController::SUPPORTED_BANKS,
        ]);
    }

    public function withdrawCommission(Request $request): RedirectResponse
    {
        abort_unless((bool) $request->user()?->isPlatformAdmin(), 403);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1000'],
            'bank_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'min:5', 'max:50'],
            'account_holder' => ['required', 'string', 'min:2', 'max:150'],
        ]);

        $commissionSettings = TenantPayout::platformCommissionSettings();
        $completedGrossVolume = (float) Order::query()
            ->where('status', 'completed')
            ->where('source', '!=', 'walk_in')
            ->whereHas('tenant', fn ($q) => $q->where('status', 'active'))
            ->sum('total_amount');
        $available = max(
            0.0,
            round($completedGrossVolume * ($commissionSettings['rate'] / 100), 2) - TenantPayout::platformCommissionWithdrawnTotal()
        );
        $requested = (float) $validated['amount'];

        if ($requested > $available) {
            return back()
                ->withErrors(['amount' => 'Nominal pencairan melebihi saldo komisi tersedia (Rp '.number_format($available, 0, ',', '.').').'])
                ->withInput();
        }

        $entry = TenantPayout::recordPlatformCommissionWithdrawal(
            amount: $requested,
            bankName: $validated['bank_name'],
            accountNumber: $validated['account_number'],
            accountHolder: $validated['account_holder'],
            actorName: (string) ($request->user()?->name ?? 'Super Admin'),
        );

        AuditLog::record(
            actorId: $request->user()?->id,
            action: 'platform.commission_withdrawn',
            description: "Mencairkan komisi platform {$entry['reference_code']} sebesar Rp ".number_format($requested, 0, ',', '.')." ke {$entry['bank_name']} ({$entry['account_number']}).",
            metadata: $entry,
            ipAddress: $request->ip(),
        );

        return back()->with('success', 'Komisi platform Rp '.number_format($requested, 0, ',', '.')." berhasil dicairkan ({$entry['reference_code']}).");
    }

    public function updateCommission(Request $request): RedirectResponse
    {
        abort_unless((bool) $request->user()?->isPlatformAdmin(), 403);

        $validated = $request->validate([
            'commission_rate' => ['required', 'numeric', 'min:0', 'max:25'],
            'reset_counter' => ['nullable', 'boolean'],
        ]);

        $previousRate = TenantPayout::platformCommissionRate();
        $resetCounter = $request->boolean('reset_counter');
        $newRate = TenantPayout::setPlatformCommissionRate((float) $validated['commission_rate'], $resetCounter);

        AuditLog::record(
            actorId: $request->user()?->id,
            action: 'platform.commission_updated',
            description: $resetCounter
                ? "Mereset perhitungan komisi platform ke Rp 0 (tarif {$newRate}%)."
                : "Mengubah komisi platform dari {$previousRate}% menjadi {$newRate}%.",
            metadata: [
                'from' => $previousRate,
                'to' => $newRate,
                'reset_counter' => $resetCounter,
            ],
            ipAddress: $request->ip(),
        );

        return back()->with(
            'success',
            $resetCounter
                ? "Perhitungan komisi platform berhasil direset ke Rp 0 (tarif {$newRate}%)."
                : "Komisi platform berhasil diperbarui menjadi {$newRate}%."
        );
    }

    public function updateStatus(Request $request, TenantPayout $payout): RedirectResponse
    {
        abort_unless((bool) $request->user()?->isPlatformAdmin(), 403);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(['completed', 'rejected'])],
        ]);

        $previousStatus = $payout->status;
        $newStatus = $validated['status'];

        $payout->update([
            'status' => $newStatus,
            'paid_at' => $newStatus === 'completed' ? now() : null,
        ]);

        AuditLog::record(
            actorId: $request->user()?->id,
            action: 'payout.status_updated',
            description: "Mengubah status pencairan {$payout->reference_code} sebesar Rp ".number_format((float) $payout->amount, 0, ',', '.')." dari {$previousStatus} menjadi {$newStatus}.",
            tenantId: $payout->tenant_id,
            subjectType: TenantPayout::class,
            subjectId: (string) $payout->id,
            metadata: [
                'reference_code' => $payout->reference_code,
                'amount' => (float) $payout->amount,
                'from' => $previousStatus,
                'to' => $newStatus,
            ],
            ipAddress: $request->ip(),
        );

        return to_route('admin.payouts.index')
            ->with('success', "Status pencairan {$payout->reference_code} berhasil diubah menjadi {$newStatus}.");
    }
}
