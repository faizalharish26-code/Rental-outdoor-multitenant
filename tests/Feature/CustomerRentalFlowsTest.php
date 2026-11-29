<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Dispute;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\Tenant;
use App\Models\TenantPayout;
use App\Models\TenantStaff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerRentalFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_global_catalog_shows_only_active_tenant_available_products(): void
    {
        $activeTenant = Tenant::factory()->create(['status' => 'active']);
        $inactiveTenant = Tenant::factory()->create(['status' => 'inactive']);

        $activeCategory = Category::factory()->create(['tenant_id' => $activeTenant->id]);
        $inactiveCategory = Category::factory()->create(['tenant_id' => $inactiveTenant->id]);

        Product::factory()->create([
            'tenant_id' => $activeTenant->id,
            'category_id' => $activeCategory->id,
            'name' => 'Tenda Merbabu Pro',
            'rental_price_per_day' => 75000,
            'is_available' => true,
        ]);

        Product::factory()->create([
            'tenant_id' => $inactiveTenant->id,
            'category_id' => $inactiveCategory->id,
            'name' => 'Tenda Toko Tutup',
            'is_available' => true,
        ]);

        $this->get(route('customer.catalog.all', ['q' => 'Tenda']))
            ->assertOk()
            ->assertSee('Tenda Merbabu Pro')
            ->assertSee('75.000')
            ->assertDontSee('Tenda Toko Tutup');
    }

    public function test_customer_can_use_rental_cart_with_real_daily_price(): void
    {
        $customer = User::factory()->create();
        $tenant = Tenant::factory()->create(['status' => 'active']);
        $category = Category::factory()->create(['tenant_id' => $tenant->id]);
        $product = Product::factory()->create([
            'tenant_id' => $tenant->id,
            'category_id' => $category->id,
            'name' => 'Carrier 60L',
            'rental_price_per_day' => 45000,
            'is_available' => true,
        ]);

        $start = now()->addDay()->toDateString();
        $end = now()->addDays(2)->toDateString();

        $this->actingAs($customer)
            ->post(route('rental.cart.add', $product), [
                'quantity' => 1,
                'start_date' => $start,
                'end_date' => $end,
            ])
            ->assertRedirect(route('rental.cart.index'));

        $this->actingAs($customer)
            ->get(route('rental.cart.index'))
            ->assertOk()
            ->assertSee('Carrier 60L')
            ->assertSee('90.000');
    }

    public function test_customer_order_detail_review_dispute_and_tenant_finance_work_end_to_end(): void
    {
        $owner = User::factory()->create();
        $customer = User::factory()->create();
        $otherCustomer = User::factory()->create();
        $tenant = Tenant::factory()->create(['status' => 'active']);
        $category = Category::factory()->create(['tenant_id' => $tenant->id]);

        TenantStaff::create([
            'tenant_id' => $tenant->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $product = Product::factory()->create([
            'tenant_id' => $tenant->id,
            'category_id' => $category->id,
            'name' => 'Sleeping Bag Thermal',
            'rental_price_per_day' => 30000,
            'is_available' => true,
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'tenant_id' => $tenant->id,
            'order_number' => 'ORD-FLOW-001',
            'total_amount' => 120000,
            'deposit_amount' => 60000,
            'payment_status' => 'paid',
            'status' => 'completed',
            'start_date' => now()->subDays(4),
            'end_date' => now()->subDay(),
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price_per_day' => 30000,
            'subtotal' => 120000,
        ]);

        // Order detail isolation
        $this->actingAs($otherCustomer)
            ->get(route('customer.orders.show', $order))
            ->assertForbidden();

        $this->actingAs($customer)
            ->get(route('customer.orders.show', $order))
            ->assertOk()
            ->assertSee('ORD-FLOW-001');

        // Customer review + Tenant review list
        $this->actingAs($customer)
            ->post(route('customer.reviews.store', $order), [
                'order_item_id' => $orderItem->id,
                'rating' => 5,
                'comment' => 'Barang bersih dan hangat!',
            ])
            ->assertRedirect(route('customer.orders.show', $order));

        $this->assertSame(1, Review::query()->where('order_id', $order->id)->count());

        $this->actingAs($owner)
            ->get(route('tenant.reviews.index', $tenant))
            ->assertOk()
            ->assertSee('Barang bersih dan hangat!');

        // Customer dispute + Tenant return damage record
        $this->actingAs($customer)
            ->post(route('customer.disputes.store', $order), [
                'order_item_id' => $orderItem->id,
                'reason' => 'Tas penyimpanan sedikit sobek',
                'description' => 'Sobek kecil di bagian kantong luar.',
            ])
            ->assertRedirect(route('customer.orders.show', $order));

        $this->actingAs($owner)
            ->post(route('tenant.orders.return-damage', [$tenant, $order]), [
                'order_item_id' => $orderItem->id,
                'damage_notes' => 'Perlu jahit kantong luar.',
                'fine_amount' => 15000,
            ])
            ->assertRedirect();

        $this->assertSame(2, Dispute::query()->where('order_id', $order->id)->count());

        // Tenant finance & payout request
        $this->actingAs($owner)
            ->get(route('tenant.finance.index', $tenant))
            ->assertOk()
            ->assertSee('120.000');

        $this->actingAs($owner)
            ->post(route('tenant.finance.payouts.store', $tenant), [
                'amount' => 50000,
            ])
            ->assertRedirect();

        $this->assertSame(1, TenantPayout::query()->where('tenant_id', $tenant->id)->count());

        // Non-member cannot access tenant finance
        $this->actingAs($customer)
            ->get(route('tenant.finance.index', $tenant))
            ->assertForbidden();
    }
}
