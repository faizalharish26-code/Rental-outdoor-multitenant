<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Tenant;
use App\Models\TenantPayout;
use App\Models\TenantStaff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartnerAndAdminFinalTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_apply_as_partner_store_and_super_admin_can_approve(): void
    {
        $applicant = User::factory()->create(['name' => 'Budi Pendaki']);
        $admin = User::factory()->create(['is_platform_admin' => true]);

        $this->actingAs($applicant)
            ->get(route('partner.create'))
            ->assertOk()
            ->assertSee('Buka Toko Rental Outdoor');

        $this->actingAs($applicant)
            ->post(route('partner.store'), [
                'name' => 'Prau Basecamp Gear',
                'address' => 'Jl. Dieng KM 12, Wonosobo',
                'description' => 'Sewa perlengkapan gunung Prau.',
                'opening_hours' => '07:00',
                'closing_hours' => '21:00',
            ])
            ->assertRedirect(route('partner.create'));

        $tenant = Tenant::query()->where('slug', 'prau-basecamp-gear')->firstOrFail();

        $this->assertSame('pending', $tenant->status);
        $this->assertTrue(
            TenantStaff::query()
                ->where('tenant_id', $tenant->id)
                ->where('user_id', $applicant->id)
                ->where('role', 'owner')
                ->where('is_active', true)
                ->exists()
        );
        $this->assertTrue(
            AuditLog::query()
                ->where('tenant_id', $tenant->id)
                ->where('action', 'tenant.partner_applied')
                ->exists()
        );

        // Pending store must NOT appear on public catalog yet
        $this->get(route('customer.catalog.index', $tenant))->assertNotFound();

        // Super Admin approves pending store
        $this->actingAs($admin)
            ->patch(route('admin.tenants.status', $tenant), [
                'status' => 'active',
                'reason' => 'Verifikasi dokumen selesai',
            ])
            ->assertRedirect(route('admin.tenants.show', $tenant));

        $this->assertSame('active', $tenant->fresh()->status);

        // Now publicly accessible
        $this->get(route('customer.catalog.index', $tenant))
            ->assertOk()
            ->assertSee('Prau Basecamp Gear');
    }

    public function test_super_admin_can_approve_and_reject_payouts_and_view_integrations(): void
    {
        $admin = User::factory()->create(['is_platform_admin' => true]);
        $regularUser = User::factory()->create(['is_platform_admin' => false]);
        $tenant = Tenant::factory()->create(['status' => 'active']);

        $payoutApprove = TenantPayout::create([
            'tenant_id' => $tenant->id,
            'amount' => 150000,
            'status' => 'pending',
            'reference_code' => 'PO-TEST-001',
        ]);

        $payoutReject = TenantPayout::create([
            'tenant_id' => $tenant->id,
            'amount' => 75000,
            'status' => 'pending',
            'reference_code' => 'PO-TEST-002',
        ]);

        // Non-admin blocked
        $this->actingAs($regularUser)->get(route('admin.payouts.index'))->assertForbidden();
        $this->actingAs($regularUser)->get(route('admin.integrations.index'))->assertForbidden();
        $this->actingAs($regularUser)->patch(route('admin.payouts.status', $payoutApprove), [
            'status' => 'completed',
        ])->assertForbidden();

        // Admin views payouts & integrations
        $this->actingAs($admin)
            ->get(route('admin.payouts.index'))
            ->assertOk()
            ->assertSee('PO-TEST-001')
            ->assertSee('PO-TEST-002');

        $this->actingAs($admin)
            ->get(route('admin.integrations.index'))
            ->assertOk()
            ->assertSee('Status Integrasi')
            ->assertSee('Database Transaksional');

        // Admin approves & rejects
        $this->actingAs($admin)
            ->patch(route('admin.payouts.status', $payoutApprove), ['status' => 'completed'])
            ->assertRedirect(route('admin.payouts.index'));

        $this->actingAs($admin)
            ->patch(route('admin.payouts.status', $payoutReject), ['status' => 'rejected'])
            ->assertRedirect(route('admin.payouts.index'));

        $this->assertSame('completed', $payoutApprove->fresh()->status);
        $this->assertNotNull($payoutApprove->fresh()->paid_at);
        $this->assertSame('rejected', $payoutReject->fresh()->status);
        $this->assertSame(2, AuditLog::query()->where('action', 'payout.status_updated')->count());
    }
}
