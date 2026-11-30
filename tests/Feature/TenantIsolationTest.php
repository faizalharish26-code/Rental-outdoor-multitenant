<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\InventoryUnit;
use App\Models\Order;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\TenantStaff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_cross_tenant_isolation_holds_across_all_tenant_and_platform_modules(): void
    {
        $ownerA = User::factory()->create(['is_platform_admin' => false]);
        $ownerB = User::factory()->create(['is_platform_admin' => false]);
        $customer = User::factory()->create(['is_platform_admin' => false]);

        $tenantA = Tenant::factory()->create(['status' => 'active']);
        $tenantB = Tenant::factory()->create(['status' => 'active']);

        TenantStaff::create([
            'tenant_id' => $tenantA->id,
            'user_id' => $ownerA->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $staffB = TenantStaff::create([
            'tenant_id' => $tenantB->id,
            'user_id' => $ownerB->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $categoryB = Category::factory()->create(['tenant_id' => $tenantB->id]);
        $productB = Product::factory()->create([
            'tenant_id' => $tenantB->id,
            'category_id' => $categoryB->id,
            'is_available' => true,
        ]);

        $unitB = InventoryUnit::create([
            'tenant_id' => $tenantB->id,
            'product_id' => $productB->id,
            'unit_code' => 'B-UNIT-01',
            'status' => 'available',
        ]);

        $orderB = Order::create([
            'user_id' => $customer->id,
            'tenant_id' => $tenantB->id,
            'order_number' => 'ORD-ISOLATION-B',
            'total_amount' => 100000,
            'deposit_amount' => 50000,
            'payment_status' => 'paid',
            'status' => 'paid',
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
        ]);

        // 1. Dashboard isolation
        $this->actingAs($ownerA)->get(route('tenant.dashboard', $tenantB))->assertForbidden();

        // 2. Product edit isolation (direct tenant B and cross-scoped via tenant A)
        $this->actingAs($ownerA)->get(route('tenant.products.edit', [$tenantB, $productB]))->assertForbidden();
        $this->actingAs($ownerA)->get(route('tenant.products.edit', [$tenantA, $productB]))->assertNotFound();

        // 3. Category isolation
        $this->actingAs($ownerA)->get(route('tenant.categories.edit', [$tenantB, $categoryB]))->assertForbidden();
        $this->actingAs($ownerA)->get(route('tenant.categories.edit', [$tenantA, $categoryB]))->assertNotFound();

        // 4. Inventory unit isolation
        $this->actingAs($ownerA)->get(route('tenant.inventory.edit', [$tenantB, $unitB]))->assertForbidden();
        $this->actingAs($ownerA)->get(route('tenant.inventory.edit', [$tenantA, $unitB]))->assertNotFound();

        // 5. Tenant order detail & status mutation isolation
        $this->actingAs($ownerA)->get(route('tenant.orders.show', [$tenantB, $orderB]))->assertForbidden();
        $this->actingAs($ownerA)->get(route('tenant.orders.show', [$tenantA, $orderB]))->assertNotFound();

        // 6. Store profile isolation
        $this->actingAs($ownerA)->put(route('tenant.profile.update', $tenantB), [
            'name' => 'Dibajak',
            'address' => 'Alamat Palsu',
        ])->assertForbidden();

        // 7. Staff access management isolation
        $this->actingAs($ownerA)->get(route('tenant.staff.index', $tenantB))->assertForbidden();
        $this->actingAs($ownerA)->patch(route('tenant.staff.toggle', [$tenantA, $staffB]))->assertNotFound();

        // 8. Reviews & finance isolation
        $this->actingAs($ownerA)->get(route('tenant.reviews.index', $tenantB))->assertForbidden();
        $this->actingAs($ownerA)->get(route('tenant.finance.index', $tenantB))->assertForbidden();
        $this->actingAs($ownerA)->post(route('tenant.finance.payouts.store', $tenantB), ['amount' => 50000])->assertForbidden();

        // 9. Customer order isolation (Owner A cannot view Customer's order as customer)
        $this->actingAs($ownerA)->get(route('customer.orders.show', $orderB))->assertForbidden();

        // 10. Super Admin platform isolation (Tenant Owner cannot access /admin/*)
        $this->actingAs($ownerA)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($ownerA)->get(route('admin.payouts.index'))->assertForbidden();
        $this->actingAs($ownerA)->get(route('admin.integrations.index'))->assertForbidden();
        $this->actingAs($ownerA)->get(route('admin.audit-logs.index'))->assertForbidden();
    }
}
