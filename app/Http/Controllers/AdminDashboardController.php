<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\Tenant;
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
            'recentTenants' => $recentTenants,
            'recentAuditLogs' => $recentAuditLogs,
        ]);
    }
}
