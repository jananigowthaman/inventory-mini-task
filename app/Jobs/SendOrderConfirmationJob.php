<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendOrderConfirmationJob implements ShouldQueue
{
    use Queueable;

    /**
     * Maximum number of attempts before marking the job as failed.
     */
    public int $tries = 3;

    /**
     * Exponential backoff intervals (in seconds) between retry attempts.
     *
     * @var array<int, int>
     */
    public array $backoff = [10, 30, 60];

    public function __construct(
        public readonly int $orderId,
    ) {}

    public function handle(): void
    {
        $order = Order::with(['customer', 'billingCounter', 'items'])
            ->find($this->orderId);

        if (! $order) {
            Log::warning('Order confirmation skipped: order not found.', [
                'order_id' => $this->orderId,
            ]);

            return;
        }

        Log::info('Order Confirmation Email Sent (Simulated)', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'customer_name' => $order->customer->name,
            'customer_email' => $order->customer->email,
            'billing_counter' => $order->billingCounter->name,
            'items_count' => $order->items->count(),
            'subtotal' => (string) $order->subtotal,
            'tax_amount' => (string) $order->tax_amount,
            'discount_amount' => (string) $order->discount_amount,
            'grand_total' => (string) $order->grand_total,
            'payment_method' => $order->payment_method,
            'payment_status' => $order->payment_status,
            'paid_amount' => (string) $order->paid_amount,
            'due_amount' => (string) $order->due_amount,
            'status' => $order->status,
            'sent_at' => now()->toIso8601String(),
        ]);
    }

    public function failed(?Throwable $exception): void
    {
        Log::error('SendOrderConfirmationJob failed permanently.', [
            'order_id' => $this->orderId,
            'error' => $exception?->getMessage(),
        ]);
    }
}
