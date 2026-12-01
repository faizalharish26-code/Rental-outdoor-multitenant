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
            'google_maps_url' => isset($validated['google_maps_url']) ? trim((string) $validated['google_maps_url']) : null,
        ], fn (?string $value): bool => $value !== null && $value !== '');

        $attributes = [
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'address' => $validated['address'],
            'operational_hours' => $operationalHours !== [] ? $operationalHours : null,
        ];

        if ($request->hasFile('logo')) {
            $attributes['logo'] = $request->file('logo')->store("tenants/{$tenant->id}", 'public');
        }

        if ($request->hasFile('banner')) {
            $attributes['banner'] = $request->file('banner')->store("tenants/{$tenant->id}", 'public');
        }

        $tenant->update($attributes);

        return to_route('tenant.profile.edit', $tenant)
            ->with('success', 'Profil toko berhasil diperbarui.');
    }
}
