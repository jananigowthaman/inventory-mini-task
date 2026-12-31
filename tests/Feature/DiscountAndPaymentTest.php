<?php

namespace Tests\Feature;

use App\Models\BillingCounter;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class DiscountAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_shows_only_clean_retail_store_form_with_password_toggle(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('Retail Store')
            ->assertDontSee('Apex')
            ->assertDontSee('superadmin@store.com')
            ->assertDontSee('Quick Demo Accounts')
            ->assertSee('togglePassword');
    }

    public function test_creates_order_with_discount_and_cash_change(): void
    {
        Queue::fake();

        $biller = User::factory()->create(['role' => User::ROLE_BILLER, 'is_active' => true]);
        $counter = BillingCounter::factory()->create();
        $product = Product::factory()->create(['price' => '100.00', 'tax_percentage' => '10.00', 'stock_quantity' => 10]);

        // 2 * 100 = 200 subtotal + 20 tax = 220 gross - 20 discount = 200 net; paid 250 -> change 50
        $this->actingAs($biller)->post(route('orders.store'), [
            'customer' => ['name' => 'Cash Buyer', 'email' => 'cash@example.com'],
            'billing_counter_id' => $counter->id,
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
            'discount_amount' => '20.00',
            'payment_method' => 'cash',
            'paid_amount' => '250.00',
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame('200.00', (string) $order->subtotal);
        $this->assertSame('20.00', (string) $order->tax_amount);
        $this->assertSame('20.00', (string) $order->discount_amount);
        $this->assertSame('200.00', (string) $order->grand_total);
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('200.00', (string) $order->paid_amount);
        $this->assertSame('0.00', (string) $order->due_amount);
        $this->assertSame('50.00', (string) $order->change_amount);
    }

    public function test_creates_partial_and_pending_orders_and_records_remaining_payment(): void
    {
        Queue::fake();

        $biller = User::factory()->create(['role' => User::ROLE_BILLER, 'is_active' => true]);
        $counter = BillingCounter::factory()->create();
        $product = Product::factory()->create(['price' => '100.00', 'tax_percentage' => '0.00', 'stock_quantity' => 10]);

        // Partial payment: 40 paid out of 100 -> due 60
        $this->actingAs($biller)->post(route('orders.store'), [
            'customer' => ['name' => 'Partial Buyer', 'email' => 'partial@example.com'],
            'billing_counter_id' => $counter->id,
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
            'payment_method' => 'cash',
            'paid_amount' => '40.00',
        ])->assertRedirect();

        $partialOrder = Order::firstOrFail();
        $this->assertSame('partial', $partialOrder->payment_status);
        $this->assertSame('40.00', (string) $partialOrder->paid_amount);
        $this->assertSame('60.00', (string) $partialOrder->due_amount);

        // Record remaining 60 payment via UPI (performed by Manager/SuperAdmin on order detail)
        $manager = User::factory()->create(['role' => User::ROLE_MANAGER, 'is_active' => true]);
        $this->actingAs($manager)->post(route('orders.payments.store', $partialOrder), [
            'payment_amount' => '60.00',
            'payment_method' => 'upi',
            'notes' => 'Settled remaining balance',
        ])->assertRedirect(route('orders.show', $partialOrder));

        $partialOrder->refresh();
        $this->assertSame('paid', $partialOrder->payment_status);
        $this->assertSame('100.00', (string) $partialOrder->paid_amount);
        $this->assertSame('0.00', (string) $partialOrder->due_amount);
        $this->assertSame('upi', $partialOrder->payment_method);

        // Pending payment: 0 paid out of 100 -> due 100
        $this->actingAs($biller)->post(route('orders.store'), [
            'customer' => ['name' => 'Pending Buyer', 'email' => 'pending@example.com'],
            'billing_counter_id' => $counter->id,
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
            'payment_method' => 'cash',
            'paid_amount' => '0.00',
        ])->assertRedirect();

        $pendingOrder = Order::latest('id')->firstOrFail();
        $this->assertSame('pending', $pendingOrder->payment_status);
        $this->assertSame('0.00', (string) $pendingOrder->paid_amount);
        $this->assertSame('100.00', (string) $pendingOrder->due_amount);
    }

    public function test_rejects_discount_greater_than_gross_total(): void
    {
        Queue::fake();

        $counter = BillingCounter::factory()->create();
        $product = Product::factory()->create(['price' => '50.00', 'tax_percentage' => '0.00', 'stock_quantity' => 10]);

        $this->postJson('/api/orders', [
            'customer' => ['name' => 'Test', 'email' => 'test@example.com'],
            'billing_counter_id' => $counter->id,
            'discount_amount' => 100.00,
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['discount_amount']);
    }
}
