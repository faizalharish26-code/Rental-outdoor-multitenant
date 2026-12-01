<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Order;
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
        $commissionRate = TenantPayout::platformCommissionRate();
        $completedGrossVolume = (float) Order::query()->where('status', 'completed')->sum('total_amount');
        $platformCommissionRevenue = round($completedGrossVolume * ($commissionRate / 100), 2);

        return view('admin.payouts.index', [
            'payouts' => $payouts,
            'status' => $status,
            'pendingCount' => $pendingCount,
            'pendingAmount' => $pendingAmount,
            'completedAmount' => $completedAmount,
            'commissionRate' => $commissionRate,
            'platformCommissionRevenue' => $platformCommissionRevenue,
        ]);
    }

    public function updateCommission(Request $request): RedirectResponse
    {
        abort_unless((bool) $request->user()?->isPlatformAdmin(), 403);

        $validated = $request->validate([
            'commission_rate' => ['required', 'numeric', 'min:0', 'max:25'],
        ]);

        $previousRate = TenantPayout::platformCommissionRate();
        $newRate = TenantPayout::setPlatformCommissionRate((float) $validated['commission_rate']);

        AuditLog::record(
            actorId: $request->user()?->id,
            action: 'platform.commission_updated',
            description: "Mengubah komisi platform dari {$previousRate}% menjadi {$newRate}%.",
            metadata: [
                'from' => $previousRate,
                'to' => $newRate,
            ],
            ipAddress: $request->ip(),
        );

        return back()->with('success', "Komisi platform berhasil diperbarui menjadi {$newRate}%.");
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
