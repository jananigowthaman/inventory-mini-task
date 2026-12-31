<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Jobs\SendOrderConfirmationJob;
use App\Models\BillingCounter;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private readonly InventoryService $inventoryService,
    ) {}

    /**
     * Create an order inside a database transaction with InnoDB row-level locking,
     * decimal-safe calculations, product snapshots, and after-commit job dispatch.
     *
     * @param  array{
     *     customer: array{name: string, email: string},
     *     billing_counter_id: int,
     *     items: array<int, array{product_id: int, quantity: int}>
     * }  $payload
     *
     * @throws InsufficientStockException
     * @throws ValidationException
     */
    public function createOrder(array $payload, ?int $billerId = null): Order
    {
        $consolidatedItems = $this->consolidateItems($payload['items']);

        $order = DB::transaction(function () use ($payload, $consolidatedItems, $billerId): Order {
            $counter = BillingCounter::query()
                ->whereKey($payload['billing_counter_id'])
                ->lockForUpdate()
                ->first();

            if (! $counter || ! $counter->is_active) {
                throw ValidationException::withMessages([
                    'billing_counter_id' => ['The selected billing counter is inactive or does not exist.'],
                ]);
            }

            // Lock products in ascending ID order to guarantee deadlock-free concurrency.
            $products = $this->inventoryService->lockProductsInOrder(array_keys($consolidatedItems));

            $lineItems = [];
            $orderSubtotal = '0.00';
            $orderTaxAmount = '0.00';

            foreach ($consolidatedItems as $productId => $quantity) {
                $product = $products->get($productId);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => ["Product ID {$productId} was not found."],
                    ]);
                }

                if ($product->stock_quantity < $quantity) {
                    throw new InsufficientStockException(
                        productId: $product->id,
                        productName: $product->name,
                        productCode: $product->code,
                        requested: $quantity,
                        available: $product->stock_quantity,
                    );
                }

                $unitPrice = $this->normalizeDecimal((string) $product->price);
                $taxPercentage = $this->normalizeDecimal((string) $product->tax_percentage);

                $lineSubtotal = $this->roundHalfUp(bcmul($unitPrice, (string) $quantity, 6));
                $lineTax = $this->roundHalfUp(
                    bcdiv(bcmul($lineSubtotal, $taxPercentage, 8), '100', 8)
                );
                $lineTotal = bcadd($lineSubtotal, $lineTax, 2);

                $orderSubtotal = bcadd($orderSubtotal, $lineSubtotal, 2);
                $orderTaxAmount = bcadd($orderTaxAmount, $lineTax, 2);

                $lineItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'data' => [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_code' => $product->code,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'tax_percentage' => $taxPercentage,
                        'subtotal' => $lineSubtotal,
                        'tax_amount' => $lineTax,
                        'total' => $lineTotal,
                    ],
                ];
            }

            $grossTotal = bcadd($orderSubtotal, $orderTaxAmount, 2);

            $discountAmount = isset($payload['discount_amount']) && $payload['discount_amount'] !== '' && $payload['discount_amount'] !== null
                ? $this->roundHalfUp($this->normalizeDecimal((string) $payload['discount_amount']))
                : '0.00';

            if (bccomp($discountAmount, '0.00', 2) < 0) {
                throw ValidationException::withMessages([
                    'discount_amount' => ['Discount amount cannot be negative.'],
                ]);
            }

            if (bccomp($discountAmount, $grossTotal, 2) > 0) {
                throw ValidationException::withMessages([
                    'discount_amount' => ["Discount amount cannot exceed the gross order total ({$grossTotal})."],
                ]);
            }

            $grandTotal = bcsub($grossTotal, $discountAmount, 2);

            $paymentMethod = $payload['payment_method'] ?? 'cash';

            // If paid_amount is omitted (e.g. direct API call), default to full payment.
            $tenderedRaw = array_key_exists('paid_amount', $payload) && $payload['paid_amount'] !== null && $payload['paid_amount'] !== ''
                ? $this->roundHalfUp($this->normalizeDecimal((string) $payload['paid_amount']))
                : $grandTotal;

            if (bccomp($tenderedRaw, '0.00', 2) < 0) {
                throw ValidationException::withMessages([
                    'paid_amount' => ['Paid amount cannot be negative.'],
                ]);
            }

            if (bccomp($tenderedRaw, $grandTotal, 2) >= 0) {
                $paymentStatus = 'paid';
                $paidAmount = $grandTotal;
                $dueAmount = '0.00';
                $changeAmount = bcsub($tenderedRaw, $grandTotal, 2);
            } elseif (bccomp($tenderedRaw, '0.00', 2) > 0) {
                $paymentStatus = 'partial';
                $paidAmount = $tenderedRaw;
                $dueAmount = bcsub($grandTotal, $tenderedRaw, 2);
                $changeAmount = '0.00';
            } else {
                $paymentStatus = 'pending';
                $paidAmount = '0.00';
                $dueAmount = $grandTotal;
                $changeAmount = '0.00';
            }

            $normalizedEmail = Customer::normalizeEmail($payload['customer']['email']);
            $customer = Customer::firstOrCreate(
                ['email' => $normalizedEmail],
                ['name' => trim($payload['customer']['name'])]
            );

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'customer_id' => $customer->id,
                'billing_counter_id' => $counter->id,
                'biller_id' => $billerId,
                'subtotal' => $orderSubtotal,
                'tax_amount' => $orderTaxAmount,
                'discount_amount' => $discountAmount,
                'grand_total' => $grandTotal,
                'status' => 'completed',
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'paid_amount' => $paidAmount,
                'due_amount' => $dueAmount,
                'change_amount' => $changeAmount,
                'notes' => isset($payload['notes']) ? trim((string) $payload['notes']) : null,
            ]);

            foreach ($lineItems as $line) {
                $order->items()->create($line['data']);
                $this->inventoryService->deductStock($line['product'], $line['quantity']);
            }

            // Dispatch strictly after the surrounding database transaction commits.
            SendOrderConfirmationJob::dispatch($order->id)->afterCommit();

            return $order;
        }, attempts: 3);

        return $order->load(['customer', 'billingCounter', 'biller', 'items']);
    }

    /**
     * Record an additional payment against a partial or pending order inside a transaction.
     */
    public function recordPayment(Order $order, string|float|int $amount, string $paymentMethod = 'cash', ?string $notes = null): Order
    {
        $updated = DB::transaction(function () use ($order, $amount, $paymentMethod, $notes): Order {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            $incoming = $this->roundHalfUp($this->normalizeDecimal((string) $amount));
            if (bccomp($incoming, '0.00', 2) <= 0) {
                throw ValidationException::withMessages([
                    'payment_amount' => ['Payment amount must be greater than zero.'],
                ]);
            }

            if (bccomp((string) $locked->due_amount, '0.00', 2) <= 0) {
                throw ValidationException::withMessages([
                    'payment_amount' => ['This order is already fully paid.'],
                ]);
            }

            $totalTendered = bcadd((string) $locked->paid_amount, $incoming, 2);
            $grandTotal = $this->normalizeDecimal((string) $locked->grand_total);

            if (bccomp($totalTendered, $grandTotal, 2) >= 0) {
                $locked->payment_status = 'paid';
                $locked->paid_amount = $grandTotal;
                $locked->due_amount = '0.00';
                $locked->change_amount = bcsub($totalTendered, $grandTotal, 2);
            } else {
                $locked->payment_status = 'partial';
                $locked->paid_amount = $totalTendered;
                $locked->due_amount = bcsub($grandTotal, $totalTendered, 2);
                $locked->change_amount = '0.00';
            }

            $locked->payment_method = $paymentMethod;
            if ($notes !== null && trim($notes) !== '') {
                $existingNotes = $locked->notes ? $locked->notes . "\n" : '';
                $locked->notes = $existingNotes . trim($notes);
            }

            $locked->save();

            return $locked;
        }, attempts: 3);

        return $updated->load(['customer', 'billingCounter', 'biller', 'items']);
    }

    /**
     * Normalize and consolidate duplicate product IDs by summing their quantities.
     *
     * @param  array<int, array{product_id: int, quantity: int}>  $items
     * @return array<int, int>
     */
    private function consolidateItems(array $items): array
    {
        $consolidated = [];

        foreach ($items as $item) {
            $productId = (int) $item['product_id'];
            $quantity = (int) $item['quantity'];

            if ($quantity <= 0) {
                throw ValidationException::withMessages([
                    'items' => ['Each item quantity must be a positive integer.'],
                ]);
            }

            $consolidated[$productId] = ($consolidated[$productId] ?? 0) + $quantity;
        }

        ksort($consolidated);

        return $consolidated;
    }

    private function generateOrderNumber(): string
    {
        $datePrefix = now()->format('Ymd');

        do {
            $candidate = 'ORD-' . $datePrefix . '-' . strtoupper(Str::random(6));
        } while (Order::where('order_number', $candidate)->exists());

        return $candidate;
    }

    private function normalizeDecimal(string $value): string
    {
        return bcadd($value, '0', 2);
    }

    /**
     * Round an arbitrary-precision decimal string to 2 decimal places using half-up strategy.
     */
    private function roundHalfUp(string $value): string
    {
        $isNegative = str_starts_with($value, '-');
        $abs = ltrim($value, '-');
        $rounded = bcadd($abs, '0.005', 2);

        return $isNegative && $rounded !== '0.00' ? '-' . $rounded : $rounded;
    }
}
