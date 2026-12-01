<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Tenant;
use App\Models\TenantStaff;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PartnerRegistrationController extends Controller
{
    public function create(Request $request): View
    {
        $existingMembership = $request->user()
            ->tenantStaff()
            ->with('tenant')
            ->latest()
            ->first();

        return view('partner.create', [
            'existingTenant' => $existingMembership?->tenant,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->tenantStaff()->exists()) {
            return to_route('partner.create')
                ->withErrors(['name' => 'Akun Anda sudah terhubung dengan sebuah toko mitra.']);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'google_maps_url' => ['nullable', 'url', 'max:1000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'opening_hours' => ['nullable', 'string', 'max:100'],
            'closing_hours' => ['nullable', 'string', 'max:100'],
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug !== '' ? $baseSlug : 'toko-outdoor';
        $counter = 2;

        while (Tenant::query()->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $operationalHours = array_filter([
            'open' => $validated['opening_hours'] ?? null,
            'close' => $validated['closing_hours'] ?? null,
            'google_maps_url' => isset($validated['google_maps_url']) ? trim((string) $validated['google_maps_url']) : null,
        ], fn (?string $value): bool => $value !== null && $value !== '');

        $tenant = DB::transaction(function () use ($user, $validated, $slug, $operationalHours, $request): Tenant {
            $tenant = Tenant::query()->create([
                'name' => $validated['name'],
                'slug' => $slug,
                'address' => $validated['address'],
                'description' => $validated['description'] ?? null,
                'operational_hours' => $operationalHours !== [] ? $operationalHours : null,
                'status' => 'pending',
            ]);

            TenantStaff::query()->create([
                'tenant_id' => $tenant->id,
                'user_id' => $user->id,
                'role' => 'owner',
                'is_active' => true,
            ]);

            AuditLog::record(
                actorId: $user->id,
                action: 'tenant.partner_applied',
                description: "Pengguna {$user->name} mengajukan pendaftaran mitra toko {$tenant->name} ({$tenant->slug}).",
                tenantId: $tenant->id,
                subjectType: Tenant::class,
                subjectId: (string) $tenant->id,
                metadata: ['status' => 'pending'],
                ipAddress: $request->ip(),
            );

            return $tenant;
        });

        return to_route('partner.create')
            ->with('success', "Pengajuan toko {$tenant->name} berhasil dikirim dan menunggu persetujuan.");
    }
}
