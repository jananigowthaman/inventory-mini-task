<?php

namespace Tests\Feature;

use App\Jobs\SendOrderConfirmationJob;
use App\Models\BillingCounter;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_order_for_new_customer_with_accurate_totals_and_dispatches_job(): void
    {
        Queue::fake();

        $counter = BillingCounter::factory()->create(['is_active' => true]);
        $rice = Product::factory()->create([
            'name' => 'Rice',
            'code' => 'RICE-001',
            'price' => '60.00',
            'tax_percentage' => '5.00',
            'stock_quantity' => 20,
        ]);
        $sugar = Product::factory()->create([
            'name' => 'Sugar',
            'code' => 'SUGAR-002',
            'price' => '45.00',
            'tax_percentage' => '5.00',
            'stock_quantity' => 20,
        ]);

        $response = $this->postJson('/api/orders', [
            'customer' => [
                'name' => 'John Doe',
                'email' => '  JOHN@Example.COM  ',
            ],
            'billing_counter_id' => $counter->id,
            'items' => [
                ['product_id' => $rice->id, 'quantity' => 2],
                ['product_id' => $sugar->id, 'quantity' => 3],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.subtotal', '255.00')
            ->assertJsonPath('data.tax_amount', '12.75')
            ->assertJsonPath('data.grand_total', '267.75')
            ->assertJsonPath('data.customer.email', 'john@example.com')
            ->assertJsonPath('data.billing_counter.id', $counter->id)
            ->assertJsonCount(2, 'data.items');

        $this->assertDatabaseHas('customers', ['email' => 'john@example.com', 'name' => 'John Doe']);
        $this->assertDatabaseHas('products', ['id' => $rice->id, 'stock_quantity' => 18]);
        $this->assertDatabaseHas('products', ['id' => $sugar->id, 'stock_quantity' => 17]);

        $orderId = $response->json('data.id');
        Queue::assertPushed(SendOrderConfirmationJob::class, function (SendOrderConfirmationJob $job) use ($orderId) {
            return $job->orderId === $orderId;
        });
    }

    public function test_reuses_existing_customer_using_normalized_email(): void
    {
        Queue::fake();

        $existing = Customer::factory()->create([
            'name' => 'Priya Sharma',
            'email' => 'priya@example.com',
        ]);
        $counter = BillingCounter::factory()->create();
        $product = Product::factory()->create(['stock_quantity' => 10, 'price' => '100.00', 'tax_percentage' => '10.00']);

        $response = $this->postJson('/api/orders', [
            'customer' => [
                'name' => 'Priya Different Name',
                'email' => 'PRIYA@EXAMPLE.COM',
            ],
            'billing_counter_id' => $counter->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.customer.id', $existing->id)
            ->assertJsonPath('data.customer.email', 'priya@example.com');

        $this->assertDatabaseCount('customers', 1);
    }

    public function test_shared_inventory_across_multiple_billing_counters(): void
    {
        Queue::fake();

        $c1 = BillingCounter::factory()->create();
        $c2 = BillingCounter::factory()->create();
        $c3 = BillingCounter::factory()->create();
        $rice = Product::factory()->create(['stock_quantity' => 20, 'price' => '60.00', 'tax_percentage' => '5.00']);

        $this->postJson('/api/orders', [
            'customer' => ['name' => 'A', 'email' => 'a@example.com'],
            'billing_counter_id' => $c1->id,
            'items' => [['product_id' => $rice->id, 'quantity' => 5]],
        ])->assertCreated();

        $this->postJson('/api/orders', [
            'customer' => ['name' => 'B', 'email' => 'b@example.com'],
            'billing_counter_id' => $c2->id,
            'items' => [['product_id' => $rice->id, 'quantity' => 8]],
        ])->assertCreated();

        $this->postJson('/api/orders', [
            'customer' => ['name' => 'C', 'email' => 'c@example.com'],
            'billing_counter_id' => $c3->id,
            'items' => [['product_id' => $rice->id, 'quantity' => 4]],
        ])->assertCreated();

        $this->assertDatabaseHas('products', ['id' => $rice->id, 'stock_quantity' => 3]);

        // Attempt to buy 4 when only 3 remain must be rejected.
        $this->postJson('/api/orders', [
            'customer' => ['name' => 'D', 'email' => 'd@example.com'],
            'billing_counter_id' => $c1->id,
            'items' => [['product_id' => $rice->id, 'quantity' => 4]],
        ])->assertStatus(422)
            ->assertJsonPath('error', 'insufficient_stock');

        $this->assertDatabaseHas('products', ['id' => $rice->id, 'stock_quantity' => 3]);
    }

    public function test_product_snapshots_remain_unchanged_after_product_update(): void
    {
        Queue::fake();

        $counter = BillingCounter::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Rice',
            'code' => 'RICE-001',
            'price' => '60.00',
            'tax_percentage' => '5.00',
            'stock_quantity' => 10,
        ]);

        $this->postJson('/api/orders', [
            'customer' => ['name' => 'John Doe', 'email' => 'john@example.com'],
            'billing_counter_id' => $counter->id,
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
        ])->assertCreated();

        $product->update([
            'name' => 'Premium Aged Rice',
            'code' => 'RICE-PRO',
            'price' => '95.00',
            'tax_percentage' => '12.00',
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'product_name' => 'Rice',
            'product_code' => 'RICE-001',
            'unit_price' => '60.00',
            'tax_percentage' => '5.00',
            'subtotal' => '120.00',
            'tax_amount' => '6.00',
            'total' => '126.00',
        ]);
    }

    public function test_consolidates_duplicate_product_ids_and_rejects_when_combined_quantity_exceeds_stock(): void
    {
        Queue::fake();

        $counter = BillingCounter::factory()->create();
        $product = Product::factory()->create(['stock_quantity' => 5]);

        $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'billing_counter_id' => $counter->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 3],
                ['product_id' => $product->id, 'quantity' => 3],
            ],
        ])->assertStatus(422)
            ->assertJsonPath('error', 'insufficient_stock');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock_quantity' => 5]);
        Queue::assertNothingPushed();
    }

    public function test_rolls_back_entire_order_when_one_item_has_insufficient_stock(): void
    {
        Queue::fake();

        $counter = BillingCounter::factory()->create();
        $inStock = Product::factory()->create(['stock_quantity' => 20]);
        $lowStock = Product::factory()->create(['stock_quantity' => 1]);

        $this->postJson('/api/orders', [
            'customer' => ['name' => 'Rollback Test', 'email' => 'rollback@example.com'],
            'billing_counter_id' => $counter->id,
            'items' => [
                ['product_id' => $inStock->id, 'quantity' => 5],
                ['product_id' => $lowStock->id, 'quantity' => 3],
            ],
        ])->assertStatus(422);

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertDatabaseCount('customers', 0);
        $this->assertDatabaseHas('products', ['id' => $inStock->id, 'stock_quantity' => 20]);
        $this->assertDatabaseHas('products', ['id' => $lowStock->id, 'stock_quantity' => 1]);
        Queue::assertNothingPushed();
    }

    public function test_rejects_inactive_billing_counter(): void
    {
        Queue::fake();

        $inactive = BillingCounter::factory()->inactive()->create();
        $product = Product::factory()->create(['stock_quantity' => 10]);

        $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'billing_counter_id' => $inactive->id,
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['billing_counter_id']);

        $this->assertDatabaseCount('orders', 0);
        Queue::assertNothingPushed();
    }

    public function test_rejects_invalid_product_zero_or_negative_quantity_and_empty_items(): void
    {
        $counter = BillingCounter::factory()->create();
        $product = Product::factory()->create(['stock_quantity' => 10]);

        // Empty items
        $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'billing_counter_id' => $counter->id,
            'items' => [],
        ])->assertStatus(422)->assertJsonValidationErrors(['items']);

        // Invalid product ID
        $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'billing_counter_id' => $counter->id,
            'items' => [['product_id' => 999999, 'quantity' => 1]],
        ])->assertStatus(422)->assertJsonValidationErrors(['items.0.product_id']);

        // Zero quantity
        $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'billing_counter_id' => $counter->id,
            'items' => [['product_id' => $product->id, 'quantity' => 0]],
        ])->assertStatus(422)->assertJsonValidationErrors(['items.0.quantity']);

        // Negative quantity
        $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'billing_counter_id' => $counter->id,
            'items' => [['product_id' => $product->id, 'quantity' => -3]],
        ])->assertStatus(422)->assertJsonValidationErrors(['items.0.quantity']);
    }

    public function test_ignores_tampered_financial_values_from_client(): void
    {
        Queue::fake();

        $counter = BillingCounter::factory()->create();
        $product = Product::factory()->create([
            'price' => '100.00',
            'tax_percentage' => '18.00',
            'stock_quantity' => 10,
        ]);

        $response = $this->postJson('/api/orders', [
            'customer' => ['name' => 'John', 'email' => 'john@example.com'],
            'billing_counter_id' => $counter->id,
            'subtotal' => 1.00,
            'tax_amount' => 0.00,
            'grand_total' => 1.00,
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                    'unit_price' => 0.50,
                    'tax_percentage' => 0,
                ],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.subtotal', '200.00')
            ->assertJsonPath('data.tax_amount', '36.00')
            ->assertJsonPath('data.grand_total', '236.00');
    }
}
