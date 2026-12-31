<?php

namespace Tests\Feature;

use App\Models\BillingCounter;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class WebPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_primary_dashboard_pages_load_successfully_for_superadmin(): void
    {
        Queue::fake();

        $admin = User::factory()->create(['role' => User::ROLE_SUPERADMIN, 'is_active' => true]);
        $product = Product::factory()->create(['stock_quantity' => 5]);
        $customer = Customer::factory()->create();
        $counter = BillingCounter::factory()->create();

        $this->actingAs($admin);

        $this->get(route('dashboard'))->assertOk();
        $this->get(route('sales.index'))->assertOk();
        $this->get(route('products.index'))->assertOk();
        $this->get(route('products.create'))->assertOk();
        $this->get(route('products.show', $product))->assertOk();
        $this->get(route('products.edit', $product))->assertOk();
        $this->get(route('customers.index'))->assertOk();
        $this->get(route('customers.create'))->assertOk();
        $this->get(route('customers.show', $customer))->assertOk();
        $this->get(route('customers.edit', $customer))->assertOk();
        $this->get(route('orders.create'))->assertOk();
        $this->get(route('orders.index'))->assertOk();
        $this->get(route('inventory.index'))->assertOk();
        $this->get(route('users.index'))->assertOk();
        $this->get(route('users.create'))->assertOk();
        $this->get(route('users.show', $admin))->assertOk();
        $this->get(route('users.edit', $admin))->assertOk();

        // Create an order via web POST and verify biller tracking + detail/invoice pages
        $response = $this->post(route('orders.store'), [
            'customer' => ['name' => $customer->name, 'email' => $customer->email],
            'billing_counter_id' => $counter->id,
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
        ]);

        $order = Order::firstOrFail();
        $this->assertSame($admin->id, $order->biller_id);
        $response->assertRedirect(route('orders.invoice', $order));
        $this->get(route('orders.show', $order))->assertOk()->assertSee($admin->name);
        $this->get(route('orders.invoice', $order))->assertOk()->assertSee($admin->name);
    }
}
