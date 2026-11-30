<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GlobalCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) ($request->query('q') ?? $request->query('search', '')));
        $selectedTenantId = $request->filled('tenant_id') ? $request->integer('tenant_id') : null;

        $query = Product::query()
            ->with(['tenant', 'category', 'images'])
            ->withCount([
                'inventoryUnits as ready_units_count' => fn ($q) => $q->where('status', 'available'),
                'reviews',
            ])
            ->withAvg('reviews', 'rating')
            ->where('is_available', true)
            ->whereHas('tenant', fn ($q) => $q->where('status', 'active'))
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($selectedTenantId !== null) {
            $query->where('tenant_id', $selectedTenantId);
        }

        $products = $query->paginate(12)->withQueryString();
        $tenants = Tenant::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return view('customer.catalog.all', [
            'products' => $products,
            'tenants' => $tenants,
            'search' => $search,
            'selectedTenantId' => $selectedTenantId,
        ]);
    }
}
