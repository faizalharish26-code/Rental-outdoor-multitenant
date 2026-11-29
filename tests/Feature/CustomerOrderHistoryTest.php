<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerOrderHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('customer.orders.index'))
            ->assertRedirect(route('login'));
    }

    public function test_customer_sees_only_their_orders_and_payment_details_link(): void
    {
        $customer = User::factory()->create();
        $otherCustomer = User::factory()->create();
        $tenant = Tenant::factory()->create(['name' => 'Wisnu Outdoor']);
        $otherTenant = Tenant::factory()->create(['name' => 'Fais Outdoor']);

        $ownOrder = $this->createOrder($customer, $tenant, 'ORD-CUSTOMER-OWN');
        Payment::create([
            'order_id' => $ownOrder->id,
            'provider' => 'simulation',
            'reference' => 'SIM-'.$ownOrder->order_number,
            'amount' => 50000,
            'status' => 'paid',
            'paid_at' => now(),
        ]);
        $otherOrder = $this->createOrder($otherCustomer, $otherTenant, 'ORD-CUSTOMER-OTHER');

        $this->actingAs($customer)
            ->get(route('customer.orders.index'))
            ->assertOk()
            ->assertSee('ORD-CUSTOMER-OWN')
            ->assertSee('Wisnu Outdoor')
            ->assertSee('Lihat pembayaran dan rincian')
            ->assertDontSee('ORD-CUSTOMER-OTHER')
            ->assertDontSee('Fais Outdoor');
    }

    public function test_customer_gets_an_empty_state_when_they_have_no_orders(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get(route('customer.orders.index'))
            ->assertOk()
            ->assertSee('Belum ada pesanan')
            ->assertSee('Mulai menyewa');
    }

    private function createOrder(User $customer, Tenant $tenant, string $number): Order
    {
        return Order::create([
            'user_id' => $customer->id,
            'tenant_id' => $tenant->id,
            'order_number' => $number,
            'total_amount' => 100000,
            'deposit_amount' => 50000,
            'payment_status' => 'paid',
            'status' => 'paid',
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
        ]);
    }
}
