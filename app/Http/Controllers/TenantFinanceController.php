<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\TenantPayout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TenantFinanceController extends Controller
{
    public function index(Request $request): View
    {
        $tenantId = (int) $request->user()->tenant_id;
        abort_unless($tenantId > 0, 403);

        $completedOrdersQuery = Order::query()
            ->where('tenant_id', $tenantId)
            ->where('status', 'completed');

        $totalGrossRevenue = (float) (clone $completedOrdersQuery)->sum('total_amount');

        $totalRequestedOrPaid = (float) TenantPayout::query()
            ->where('tenant_id', $tenantId)
            ->whereIn('status', ['pending', 'approved', 'paid'])
            ->sum('amount');

        $availableBalance = max(0.0, $totalGrossRevenue - $totalRequestedOrPaid);

        $orders = Order::query()
            ->where('tenant_id', $tenantId)
            ->with('user')
            ->latest()
            ->paginate(10, ['*'], 'orders_page');

        $payouts = TenantPayout::query()
            ->where('tenant_id', $tenantId)
            ->latest()
            ->paginate(10, ['*'], 'payouts_page');

        return view('tenant.finance.index', [
            'totalGrossRevenue' => $totalGrossRevenue,
            'totalRequestedOrPaid' => $totalRequestedOrPaid,
            'availableBalance' => $availableBalance,
            'orders' => $orders,
            'payouts' => $payouts,
        ]);
    }

    public function storePayout(Request $request): RedirectResponse
    {
        $tenantId = (int) $request->user()->tenant_id;
        abort_unless($tenantId > 0, 403);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:10000'],
        ]);

        DB::transaction(function () use ($tenantId, $validated) {
            $totalGrossRevenue = (float) Order::query()
                ->where('tenant_id', $tenantId)
                ->where('status', 'completed')
                ->lockForUpdate()
                ->sum('total_amount');

            $totalRequestedOrPaid = (float) TenantPayout::query()
                ->where('tenant_id', $tenantId)
                ->whereIn('status', ['pending', 'approved', 'paid'])
                ->lockForUpdate()
                ->sum('amount');

            $availableBalance = max(0.0, $totalGrossRevenue - $totalRequestedOrPaid);
            $requestedAmount = (float) $validated['amount'];

            if ($requestedAmount > $availableBalance) {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal pencairan melebihi saldo tersedia (Rp '.number_format($availableBalance, 0, ',', '.').').',
                ]);
            }

            TenantPayout::create([
                'tenant_id' => $tenantId,
                'order_id' => null,
                'amount' => $requestedAmount,
                'status' => 'pending',
                'reference_code' => 'PO-'.strtoupper(Str::random(10)),
                'paid_at' => null,
            ]);
        });

        return back()->with('success', 'Pengajuan pencairan dana berhasil dibuat dan menunggu pemrosesan.');
    }
}