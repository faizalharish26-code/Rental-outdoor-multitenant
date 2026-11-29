<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateTenantProfileRequest;
use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TenantProfileController extends Controller
{
    public function edit(Tenant $tenant): View
    {
        Gate::authorize('create', [Product::class, $tenant]);

        return view('tenant.profile.edit', [
            'tenant' => $tenant,
        ]);
    }

    public function update(UpdateTenantProfileRequest $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validated();

        $operationalHours = array_filter([
            'open' => $validated['opening_hours'] ?? null,
            'close' => $validated['closing_hours'] ?? null,
        ], fn (?string $value): bool => $value !== null && $value !== '');

        $tenant->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'address' => $validated['address'],
            'operational_hours' => $operationalHours !== [] ? $operationalHours : null,
        ]);

        return to_route('tenant.profile.edit', $tenant)
            ->with('success', 'Profil toko berhasil diperbarui.');
    }
}
