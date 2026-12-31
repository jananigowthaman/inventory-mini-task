<?php

namespace Tests\Unit;

use App\Models\BillingCounter;
use App\Models\Product;
use App\Services\InventoryService;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class OrderCalculationTest extends TestCase
{
    use RefreshDatabase;

    public function test_decimal_safe_half_up_tax_rounding(): void
    {
        Queue::fake();

        $counter = BillingCounter::factory()->create();
        $item = Product::factory()->create([
            'price' => '19.99',
            'tax_percentage' => '7.50',
            'stock_quantity' => 10,
        ]);

        $service = app(OrderService::class);
        $order = $service->createOrder([
            'customer' => ['name' => 'Rounding Check', 'email' => 'round@example.com'],
            'billing_counter_id' => $counter->id,
            'items' => [['product_id' => $item->id, 'quantity' => 3]],
        ]);

        // 19.99 * 3 = 59.97; 59.97 * 7.5% = 4.49775 -> half-up 4.50; total = 64.47
        $this->assertSame('59.97', (string) $order->subtotal);
        $this->assertSame('4.50', (string) $order->tax_amount);
        $this->assertSame('64.47', (string) $order->grand_total);
    }

    public function test_inventory_service_uses_configured_threshold(): void
    {
        config(['inventory.low_stock_threshold' => 10]);

        $service = app(InventoryService::class);
        $this->assertSame(10, $service->getLowStockThreshold());
        $this->assertSame(25, $service->getLowStockThreshold(25));
    }
}
