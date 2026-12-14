<?php

namespace Tests\Feature;

use App\Livewire\CheckoutForm;
use App\Models\Category;
use App\Models\Dispute;
use App\Models\InventoryUnit;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\StockOpname;
use App\Models\Tenant;
use App\Models\TenantPayout;
use App\Models\TenantStaff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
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

    public function test_customer_can_use_rental_cart_in_place_and_checkout_without_reselecting_store(): void
    {
        $customer = User::factory()->create();
        $tenant = Tenant::factory()->create(['name' => 'Basecamp Merapi', 'status' => 'active']);
        $category = Category::factory()->create(['tenant_id' => $tenant->id]);
        $productA = Product::factory()->create([
            'tenant_id' => $tenant->id,
            'category_id' => $category->id,
            'name' => 'Carrier 60L',
            'rental_price_per_day' => 45000,
            'is_available' => true,
        ]);
        $productB = Product::factory()->create([
            'tenant_id' => $tenant->id,
            'category_id' => $category->id,
            'name' => 'Tenda Dome 4P',
            'rental_price_per_day' => 65000,
            'is_available' => true,
        ]);

        foreach ([$productA, $productB] as $prod) {
            for ($i = 1; $i <= 2; $i++) {
                InventoryUnit::create([
                    'tenant_id' => $tenant->id,
                    'product_id' => $prod->id,
                    'unit_code' => 'UNIT-'.$prod->id.'-0'.$i,
                    'condition' => 'good',
                    'status' => 'available',
                ]);
            }
        }

        $start = now()->addDay()->toDateString();
        $end = now()->addDays(2)->toDateString();

        // 1. Tambah alat pertama langsung dari halaman katalog toko -> tetap di halaman katalog toko (tidak terlempar ke keranjang)
        $catalogUrl = route('customer.catalog.index', $tenant);
        $this->actingAs($customer)
            ->from($catalogUrl)
            ->post(route('rental.cart.add', $productA), [
                'quantity' => 1,
                'start_date' => $start,
                'end_date' => $end,
            ])
            ->assertRedirect($catalogUrl);

        // 2. Tambah alat kedua berturut-turut di toko yang sama -> tetap di halaman katalog toko
        $this->actingAs($customer)
            ->from($catalogUrl)
            ->post(route('rental.cart.add', $productB), [
                'quantity' => 1,
            ])
            ->assertRedirect($catalogUrl);

        // 3. Cek keranjang sewa & ubah jumlah unit inline (serta pastikan tidak bisa melebihi stok 2 unit)
        $lineKeyA = $productA->id.'_'.$start.'_'.$end;
        $this->actingAs($customer)
            ->patch(route('rental.cart.update', $lineKeyA), ['quantity' => 29])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame(2, session("rental_cart.items.{$lineKeyA}.quantity"));

        // Mencoba tambah lagi dari katalog ketika stok 2 unit sudah penuh di keranjang -> ditolak tetap 2 unit
        $this->actingAs($customer)
            ->from($catalogUrl)
            ->post(route('rental.cart.add', $productA), ['quantity' => 1])
            ->assertRedirect($catalogUrl)
            ->assertSessionHas('error');

        $this->assertSame(2, session("rental_cart.items.{$lineKeyA}.quantity"));

        $this->actingAs($customer)
            ->get(route('rental.cart.index'))
            ->assertOk()
            ->assertSee('Basecamp Merapi')
            ->assertSee('Carrier 60L')
            ->assertSee('Tenda Dome 4P')
            ->assertSee('180.000');

        // 4. Buka halaman Checkout -> otomatis terkunci ke Basecamp Merapi & daftar alat terisi tanpa dropdown pilih toko
        $this->actingAs($customer)
            ->get(route('checkout'))
            ->assertOk()
            ->assertSee('Basecamp Merapi')
            ->assertSee('Carrier 60L')
            ->assertSee('Tenda Dome 4P')
            ->assertDontSee('Pilih toko');

        // Pastikan tombol + maupun input manual di CheckoutForm juga tidak bisa melebihi stok 2 unit
        Livewire::actingAs($customer)
            ->test(CheckoutForm::class)
            ->assertSet('tenant_id', $tenant->id)
            ->call('incrementItem', 0)
            ->assertSet('items.0.quantity', 2)
            ->assertHasErrors(['items'])
            ->set('items.0.quantity', 29)
            ->assertSet('items.0.quantity', 2)
            ->assertHasErrors(['items'])
            ->set('items.0.quantity', 2)
            ->call('submitOrder')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertNull(session('rental_cart'));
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

        // Tenant finance: newly completed order is held in 3-day clearing
        $this->actingAs($owner)
            ->get(route('tenant.finance.index', $tenant))
            ->assertOk()
            ->assertSee('Saldo Dalam Kliring')
            ->assertSee('120.000');

        // Save default payout bank account
        $this->actingAs($owner)
            ->put(route('tenant.finance.bank-account.update', $tenant), [
                'payout_bank_name' => 'BCA',
                'payout_account_number' => '1234567890',
                'payout_account_holder' => 'GH Adventure Banyuwangi',
            ])
            ->assertRedirect();

        $tenant->refresh();
        $this->assertSame('BCA', $tenant->payout_bank_name);
        $this->assertSame('1234567890', $tenant->payout_account_number);

        // Payout blocked while funds are still within 3-day clearing period
        $this->actingAs($owner)
            ->post(route('tenant.finance.payouts.store', $tenant), [
                'amount' => 50000,
                'bank_name' => 'BCA',
                'account_number' => '1234567890',
                'account_holder' => 'GH Adventure Banyuwangi',
            ])
            ->assertSessionHasErrors('amount');

        $this->assertSame(0, TenantPayout::query()->where('tenant_id', $tenant->id)->count());

        // After 3-day clearing period passes, funds settle into available balance
        Order::query()->whereKey($order->id)->update(['updated_at' => now()->subDays(4)]);

        $this->actingAs($owner)
            ->post(route('tenant.finance.payouts.store', $tenant), [
                'amount' => 50000,
                'bank_name' => 'BCA',
                'account_number' => '1234567890',
                'account_holder' => 'GH Adventure Banyuwangi',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $payout = TenantPayout::query()->where('tenant_id', $tenant->id)->first();
        $this->assertNotNull($payout);
        $this->assertSame('BCA', $payout->bank_name);
        $this->assertSame('1234567890', $payout->account_number);
        $this->assertSame('GH Adventure Banyuwangi', $payout->account_holder);

        // Non-member cannot access tenant finance
        $this->actingAs($customer)
            ->get(route('tenant.finance.index', $tenant))
            ->assertForbidden();
    }

    public function test_owner_cannot_rent_from_own_store_and_super_admin_cannot_rent(): void
    {
        $superAdmin = User::factory()->create(['is_platform_admin' => true]);
        $owner = User::factory()->create();
        $ownTenant = Tenant::factory()->create(['status' => 'active']);
        $otherTenant = Tenant::factory()->create(['status' => 'active']);

        TenantStaff::create([
            'tenant_id' => $ownTenant->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $ownProduct = Product::factory()->create([
            'tenant_id' => $ownTenant->id,
            'is_available' => true,
            'rental_price_per_day' => 50000,
        ]);
        InventoryUnit::create([
            'tenant_id' => $ownTenant->id,
            'product_id' => $ownProduct->id,
            'unit_code' => 'OWN-01',
            'condition' => 'good',
            'status' => 'available',
        ]);

        $otherProduct = Product::factory()->create([
            'tenant_id' => $otherTenant->id,
            'is_available' => true,
            'rental_price_per_day' => 40000,
        ]);
        InventoryUnit::create([
            'tenant_id' => $otherTenant->id,
            'product_id' => $otherProduct->id,
            'unit_code' => 'OTH-01',
            'condition' => 'good',
            'status' => 'available',
        ]);

        // 1. Owner diblokir menyewa produk tokonya sendiri (cart & checkout)
        $this->actingAs($owner)
            ->post(route('rental.cart.add', $ownProduct), ['quantity' => 1])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertNull(session('rental_cart'));

        Livewire::actingAs($owner)
            ->test(CheckoutForm::class)
            ->set('tenant_id', $ownTenant->id)
            ->set('start_date', now()->addDay()->format('Y-m-d\\TH:i'))
            ->set('end_date', now()->addDays(2)->format('Y-m-d\\TH:i'))
            ->set('items', [['product_id' => $ownProduct->id, 'quantity' => 1]])
            ->call('submitOrder')
            ->assertHasErrors(['tenant_id']);

        // 2. Owner tetap boleh menyewa dari toko lain
        $this->actingAs($owner)
            ->post(route('rental.cart.add', $otherProduct), ['quantity' => 1])
            ->assertRedirect()
            ->assertSessionHas('success');

        // 3. Super Admin tidak bisa menyewa dan diarahkan ke panel admin
        $this->actingAs($superAdmin)
            ->get(route('rental.cart.index'))
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($superAdmin)
            ->post(route('rental.cart.add', $otherProduct), ['quantity' => 1])
            ->assertRedirect()
            ->assertSessionHas('error');

        Livewire::actingAs($superAdmin)
            ->test(CheckoutForm::class)
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_owner_can_record_stock_opname_and_requires_note_on_discrepancy(): void
    {
        $owner = User::factory()->create();
        $outsider = User::factory()->create();
        $tenant = Tenant::factory()->create(['status' => 'active']);

        TenantStaff::create([
            'tenant_id' => $tenant->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $product = Product::factory()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Tenda Dome 4 Orang',
            'is_available' => true,
        ]);

        InventoryUnit::create([
            'tenant_id' => $tenant->id,
            'product_id' => $product->id,
            'unit_code' => 'TND-OP-01',
            'condition' => 'good',
            'status' => 'available',
        ]);
        InventoryUnit::create([
            'tenant_id' => $tenant->id,
            'product_id' => $product->id,
            'unit_code' => 'TND-OP-02',
            'condition' => 'good',
            'status' => 'available',
        ]);

        // Non-member blocked
        $this->actingAs($outsider)
            ->get(route('tenant.stock-opname.index', $tenant))
            ->assertForbidden();

        // Owner sees create page
        $this->actingAs($owner)
            ->get(route('tenant.stock-opname.create', $tenant))
            ->assertOk()
            ->assertSee('Tenda Dome 4 Orang');

        // Discrepancy without note is rejected
        $this->actingAs($owner)
            ->post(route('tenant.stock-opname.store', $tenant), [
                'opname_date' => now()->format('Y-m-d'),
                'items' => [
                    $product->id => [
                        'physical_qty' => 1,
                        'note' => '',
                    ],
                ],
            ])
            ->assertSessionHasErrors("items.{$product->id}.note");

        // Discrepancy with note is recorded cleanly
        $this->actingAs($owner)
            ->post(route('tenant.stock-opname.store', $tenant), [
                'opname_date' => now()->format('Y-m-d'),
                'notes' => 'Audit rutin awal bulan',
                'items' => [
                    $product->id => [
                        'physical_qty' => 1,
                        'note' => '1 unit masih di bengkel jahit resleting',
                    ],
                ],
            ])
            ->assertRedirect();

        $opname = StockOpname::query()->where('tenant_id', $tenant->id)->first();
        $this->assertNotNull($opname);
        $this->assertSame(1, $opname->total_products);
        $this->assertSame(1, $opname->total_discrepancy_items);
        $this->assertSame(-1, $opname->items()->first()->discrepancy);

        $this->actingAs($owner)
            ->get(route('tenant.stock-opname.show', [$tenant, $opname]))
            ->assertOk()
            ->assertSee($opname->reference_code)
            ->assertSee('1 unit masih di bengkel jahit resleting');
    }

    public function test_staff_can_record_walk_in_rental_locking_inventory_and_excluding_online_payouts(): void
    {
        $staff = User::factory()->create();
        $onlineCustomer = User::factory()->create();
        $tenant = Tenant::factory()->create(['status' => 'active']);

        TenantStaff::create([
            'tenant_id' => $tenant->id,
            'user_id' => $staff->id,
            'role' => 'staff',
            'is_active' => true,
        ]);

        $product = Product::factory()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Tenda Walk-in 2P',
            'rental_price_per_day' => 50000,
            'is_available' => true,
        ]);

        $unit = InventoryUnit::create([
            'tenant_id' => $tenant->id,
            'product_id' => $product->id,
            'unit_code' => 'WLK-UNIT-01',
            'condition' => 'good',
            'status' => 'available',
        ]);

        $start = now()->format('Y-m-d\TH:i');
        $end = now()->addDays(2)->format('Y-m-d\TH:i');

        // Staff records walk-in rental at the store counter
        $this->actingAs($staff)
            ->post(route('tenant.orders.store', $tenant), [
                'walk_in_name' => 'Bagus Pendaki',
                'walk_in_phone' => '081234567899',
                'walk_in_payment_method' => 'cash',
                'walk_in_notes' => 'KTP asli dititipkan di toko',
                'start_date' => $start,
                'end_date' => $end,
                'quantities' => [
                    $product->id => 1,
                ],
            ])
            ->assertRedirect();

        $order = Order::query()->where('tenant_id', $tenant->id)->first();
        $this->assertNotNull($order);
        $this->assertNull($order->user_id);
        $this->assertSame('walk_in', $order->source);
        $this->assertSame('fulfilled', $order->status);
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('Bagus Pendaki', $order->walk_in_name);
        $this->assertSame('rented', $unit->fresh()->status);

        // Online customer cannot add the rented unit to cart
        $this->actingAs($onlineCustomer)
            ->post(route('rental.cart.add', $product), ['quantity' => 1])
            ->assertRedirect()
            ->assertSessionHas('error');

        // Completing return releases the unit back to available
        $orderItem = $order->items()->firstOrFail();

        $this->actingAs($staff)
            ->post(route('tenant.orders.status', [$tenant, $order]), [
                'status' => 'completed',
                'returns' => [
                    $orderItem->id => [
                        'condition' => 'good',
                        'note' => '',
                    ],
                ],
            ])
            ->assertRedirect();

        $this->assertSame('completed', $order->fresh()->status);
        $this->assertSame('available', $unit->fresh()->status);

        // Walk-in cash does NOT inflate online clearing or available payout balance
        Order::query()->whereKey($order->id)->update(['updated_at' => now()->subDays(5)]);
        $owner = User::factory()->create();
        TenantStaff::create([
            'tenant_id' => $tenant->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->post(route('tenant.finance.payouts.store', $tenant), [
                'amount' => 50000,
                'bank_name' => 'BCA',
                'account_number' => '1234567890',
                'account_holder' => 'Toko Test',
            ])
            ->assertSessionHasErrors('amount');
    }
}
