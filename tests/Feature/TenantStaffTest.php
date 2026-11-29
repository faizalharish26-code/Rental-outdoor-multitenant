<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\TenantStaff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantStaffTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_view_invite_and_deactivate_staff(): void
    {
        $owner = User::factory()->create();
        $candidate = User::factory()->create(['email' => 'rani@example.com', 'name' => 'Rani']);
        $tenant = Tenant::factory()->create();

        TenantStaff::create([
            'tenant_id' => $tenant->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->get(route('tenant.staff.index', $tenant))
            ->assertOk()
            ->assertSee('Tim & akses staf');

        $this->actingAs($owner)
            ->post(route('tenant.staff.store', $tenant), [
                'email' => $candidate->email,
                'role' => 'manager',
            ])
            ->assertRedirect(route('tenant.staff.index', $tenant));

        $staffMember = TenantStaff::query()
            ->where('tenant_id', $tenant->id)
            ->where('user_id', $candidate->id)
            ->firstOrFail();

        $this->assertSame('manager', $staffMember->role);
        $this->assertTrue($staffMember->is_active);

        $this->actingAs($owner)
            ->patch(route('tenant.staff.toggle', [$tenant, $staffMember]))
            ->assertRedirect(route('tenant.staff.index', $tenant));

        $this->assertFalse($staffMember->fresh()->is_active);
    }

    public function test_owner_cannot_deactivate_self(): void
    {
        $owner = User::factory()->create();
        $tenant = Tenant::factory()->create();

        $ownerStaff = TenantStaff::create([
            'tenant_id' => $tenant->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->patch(route('tenant.staff.toggle', [$tenant, $ownerStaff]))
            ->assertRedirect(route('tenant.staff.index', $tenant))
            ->assertSessionHasErrors('staff');

        $this->assertTrue($ownerStaff->fresh()->is_active);
    }

    public function test_non_owner_and_cross_tenant_owner_cannot_manage_staff(): void
    {
        $ownerA = User::factory()->create();
        $managerA = User::factory()->create();
        $staffBUser = User::factory()->create();
        $tenantA = Tenant::factory()->create();
        $tenantB = Tenant::factory()->create();

        TenantStaff::create([
            'tenant_id' => $tenantA->id,
            'user_id' => $ownerA->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        TenantStaff::create([
            'tenant_id' => $tenantA->id,
            'user_id' => $managerA->id,
            'role' => 'manager',
            'is_active' => true,
        ]);

        $staffB = TenantStaff::create([
            'tenant_id' => $tenantB->id,
            'user_id' => $staffBUser->id,
            'role' => 'staff',
            'is_active' => true,
        ]);

        // Manager cannot manage staff
        $this->actingAs($managerA)
            ->get(route('tenant.staff.index', $tenantA))
            ->assertForbidden();

        // Owner of Tenant A cannot access Tenant B staff
        $this->actingAs($ownerA)
            ->get(route('tenant.staff.index', $tenantB))
            ->assertForbidden();

        // Owner of Tenant A cannot toggle Tenant B staff via Tenant A URL
        $this->actingAs($ownerA)
            ->patch(route('tenant.staff.toggle', [$tenantA, $staffB]))
            ->assertNotFound();
    }
}
