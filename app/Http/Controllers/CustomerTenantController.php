<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerTenantIndexRequest;
use App\Models\Tenant;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CustomerTenantController extends Controller
{
    public function index(CustomerTenantIndexRequest $request): View
    {
        $search = $request->validated('q');
        $hasCityColumn = Schema::hasColumn('tenants', 'city');

        $tenants = Tenant::query()
            ->where('status', 'active') // Hanya tenant aktif
            ->when($search, function ($query, string $search) use ($hasCityColumn) {
                $query->where(function ($subQuery) use ($search, $hasCityColumn) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");

                    if ($hasCityColumn) {
                        $subQuery->orWhere('city', 'like', "%{$search}%");
                    }
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('customer.tenants.index', [
            'tenants' => $tenants,
            'search' => $search,
        ]);
    }
}
