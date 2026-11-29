<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Tenant;
use App\Models\TenantStaff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPlatformTest extends TestCase
{
    use RefreshDatabase;

    public function test_platform_admin_can_monitor_onboard_deactivate_tenant_and_search_audit_logs(): void
    {
        $admin = User::factory()->create(['is_platform_admin' => true]);
        $owner = User::factory()->create(['email' => 'owner-baru@example.com']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan &amp; monitoring lintas tenant', false);

        $this->actingAs($admin)
            ->post(route('admin.tenants.store'), [
                'name' => 'Semeru Outdoor Gear',
                'slug' => 'semeru-outdoor-gear',
                'address' => 'Jl. Ranupani No. 7',
                'description' => 'Sewa perlengkapan pendakian Semeru.',
                'status' => 'active',
                'owner_email' => $owner->email,
            ])
            ->assertRedirect(route('admin.tenants.show', 'semeru-outdoor-gear'));

        $tenant = Tenant::query()->where('slug', 'semeru-outdoor-gear')->firstOrFail();

        $this->assertTrue(
            TenantStaff::query()
                ->where('tenant_id', $tenant->id)
                ->where('user_id', $owner->id)
                ->where('role', 'owner')
                ->where('is_active', true)
                ->exists()
        );

        $this->actingAs($admin)
            ->patch(route('admin.tenants.status', $tenant), [
                'status' => 'suspended',
                'reason' => 'Evaluasi operasional sementara',
            ])
            ->assertRedirect(route('admin.tenants.show', $tenant));

        $this->assertSame('suspended', $tenant->fresh()->status);
        $this->assertSame(2, AuditLog::query()->where('tenant_id', $tenant->id)->count());

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index', ['q' => 'Semeru Outdoor Gear']))
            ->assertOk()
            ->assertSee('tenant.created')
            ->assertSee('tenant.status_updated');
    }

    public function test_non_platform_admin_cannot_access_admin_platform_routes(): void
    {
        $user = User::factory()->create(['is_platform_admin' => false]);
        $tenant = Tenant::factory()->create();

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.tenants.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.tenants.create'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.tenants.store'), [
            'name' => 'Tenant Ilegal',
            'address' => 'Alamat',
            'status' => 'active',
        ])->assertForbidden();
        $this->actingAs($user)->patch(route('admin.tenants.status', $tenant), [
            'status' => 'inactive',
        ])->assertForbidden();
        $this->actingAs($user)->get(route('admin.audit-logs.index'))->assertForbidden();
    }
}
