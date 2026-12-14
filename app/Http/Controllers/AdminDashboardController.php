<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\TenantPayout;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        abort_unless((bool) $request->user()?->isPlatformAdmin(), 403);

        $tenantCount = Tenant::query()->count();
        $activeTenantCount = Tenant::query()->where('status', 'active')->count();
        $inactiveTenantCount = Tenant::query()->where('status', '!=', 'active')->count();
        $userCount = User::query()->count();
        $productCount = Product::query()->count();
        $orderCount = Order::query()->count();
        $commissionRate = TenantPayout::platformCommissionRate();
        $completedGrossVolume = (float) Order::query()
            ->where('status', 'completed')
            ->where('source', '!=', 'walk_in')
            ->whereHas('tenant', fn ($q) => $q->where('status', 'active'))
            ->sum('total_amount');
        $platformCommissionTotal = round($completedGrossVolume * ($commissionRate / 100), 2);
        $platformCommissionRevenue = max(0.0, $platformCommissionTotal - TenantPayout::platformCommissionWithdrawnTotal());

        $recentTenants = Tenant::query()
            ->withCount(['products', 'orders', 'staff'])
            ->latest()
            ->limit(5)
            ->get();

        $recentAuditLogs = AuditLog::query()
            ->with(['actor', 'tenant'])
            ->latest('created_at')
            ->limit(8)
            ->get();

        return view('admin.dashboard', [
            'tenantCount' => $tenantCount,
            'activeTenantCount' => $activeTenantCount,
            'inactiveTenantCount' => $inactiveTenantCount,
            'userCount' => $userCount,
            'productCount' => $productCount,
            'orderCount' => $orderCount,
            'commissionRate' => $commissionRate,
            'platformCommissionRevenue' => $platformCommissionRevenue,
            'recentTenants' => $recentTenants,
            'recentAuditLogs' => $recentAuditLogs,
        ]);
    }
}
