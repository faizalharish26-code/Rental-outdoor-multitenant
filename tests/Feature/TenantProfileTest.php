<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\TenantStaff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_view_and_update_own_tenant_profile(): void
    {
        $owner = User::factory()->create();
        $tenant = Tenant::factory()->create(['name' => 'Toko Lama']);

        TenantStaff::create([
            'tenant_id' => $tenant->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->get(route('tenant.profile.edit', $tenant))
            ->assertOk()
            ->assertSee('Profil toko');

        $this->actingAs($owner)
            ->put(route('tenant.profile.update', $tenant), [
                'name' => 'Outdoor Merbabu Baru',
                'description' => 'Sewa alat camping lengkap.',
                'address' => 'Jl. Raya Merbabu No. 10',
                'opening_hours' => '07:00',
                'closing_hours' => '22:00',
            ])
            ->assertRedirect(route('tenant.profile.edit', $tenant));

        $tenant->refresh();
        $this->assertSame('Outdoor Merbabu Baru', $tenant->name);
        $this->assertSame('Sewa alat camping lengkap.', $tenant->description);
        $this->assertSame('Jl. Raya Merbabu No. 10', $tenant->address);
        $this->assertSame('07:00', $tenant->operational_hours['open']);
        $this->assertSame('22:00', $tenant->operational_hours['close']);
    }

    public function test_owner_cannot_view_or_update_other_tenant_profile(): void
    {
        $ownerA = User::factory()->create();
        $tenantA = Tenant::factory()->create();
        $tenantB = Tenant::factory()->create(['name' => 'Toko B']);

        TenantStaff::create([
            'tenant_id' => $tenantA->id,
            'user_id' => $ownerA->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->actingAs($ownerA)
            ->get(route('tenant.profile.edit', $tenantB))
            ->assertForbidden();

        $this->actingAs($ownerA)
            ->put(route('tenant.profile.update', $tenantB), [
                'name' => 'Diubah Paksa',
                'address' => 'Alamat Palsu',
            ])
            ->assertForbidden();

        $this->assertSame('Toko B', $tenantB->fresh()->name);
    }

    public function test_inactive_staff_cannot_update_tenant_profile(): void
    {
        $staff = User::factory()->create();
        $tenant = Tenant::factory()->create(['name' => 'Toko Asli']);

        TenantStaff::create([
            'tenant_id' => $tenant->id,
            'user_id' => $staff->id,
            'role' => 'owner',
            'is_active' => false,
        ]);

        $this->actingAs($staff)
            ->put(route('tenant.profile.update', $tenant), [
                'name' => 'Tidak Boleh Berubah',
                'address' => 'Alamat Baru',
            ])
            ->assertForbidden();
    }
}
