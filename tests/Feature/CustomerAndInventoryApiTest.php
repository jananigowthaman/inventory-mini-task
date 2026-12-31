<?php

namespace Tests\Feature;

use App\Models\BillingCounter;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class CustomerAndInventoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_customer_order_history_with_normalized_email(): void
    {
        Queue::fake();

        $counter = BillingCounter::factory()->create(['name' => 'Counter 1']);
        $rice = Product::factory()->create([
            'name' => 'Rice',
            'code' => 'RICE-001',
            'price' => '60.00',
            'tax_percentage' => '5.00',
            'stock_quantity' => 20,
        ]);

        $this->postJson('/api/orders', [
            'customer' => ['name' => 'John Doe', 'email' => 'john@example.com'],
            'billing_counter_id' => $counter->id,
            'items' => [['product_id' => $rice->id, 'quantity' => 2]],
        ])->assertCreated();

        $response = $this->getJson('/api/customers/orders?email=JOHN@EXAMPLE.COM');

        $response->assertOk()
            ->assertJsonPath('customer.email', 'john@example.com')
            ->assertJsonPath('total_orders', 1)
            ->assertJsonPath('orders.0.billing_counter.name', 'Counter 1')
            ->assertJsonPath('orders.0.grand_total', '126.00')
            ->assertJsonPath('orders.0.items.0.product_name', 'Rice');
    }

    public function test_returns_404_for_unknown_customer_email(): void
    {
        $response = $this->getJson('/api/customers/orders?email=nobody@example.com');

        $response->assertNotFound()
            ->assertJsonPath('data', null);
    }

    public function test_returns_low_stock_products_using_default_and_override_threshold(): void
    {
        Product::factory()->create(['name' => 'Oil', 'code' => 'OIL-1', 'stock_quantity' => 5]);
        Product::factory()->create(['name' => 'Soap', 'code' => 'SOAP-1', 'stock_quantity' => 12]);
        Product::factory()->create(['name' => 'Rice', 'code' => 'RICE-1', 'stock_quantity' => 50]);

        // Default threshold (10)
        $this->getJson('/api/products/low-stock')
            ->assertOk()
            ->assertJsonPath('threshold', 10)
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.code', 'OIL-1')
            ->assertJsonPath('data.0.available_stock', 5);

        // Override threshold (15)
        $this->getJson('/api/products/low-stock?threshold=15')
            ->assertOk()
            ->assertJsonPath('threshold', 15)
            ->assertJsonPath('count', 2);
    }

    public function test_returns_empty_array_when_no_low_stock_products_exist(): void
    {
        Product::factory()->create(['stock_quantity' => 25]);
        Product::factory()->create(['stock_quantity' => 50]);

        $this->getJson('/api/products/low-stock')
            ->assertOk()
            ->assertJsonPath('count', 0)
            ->assertJsonPath('data', []);
    }

    public function test_rejects_invalid_low_stock_threshold(): void
    {
        $this->getJson('/api/products/low-stock?threshold=0')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['threshold']);

        $this->getJson('/api/products/low-stock?threshold=abc')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['threshold']);
    }
}
