<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Http\Requests\StoreOrderRequest;
use App\Models\BillingCounter;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\InventoryService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly InventoryService $inventoryService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('search', ''));
        $customerId = $request->query('customer_id');
        $counterId = $request->query('billing_counter_id');
        $billerId = $request->query('biller_id');

        $orders = Order::query()
            ->with(['customer', 'billingCounter', 'biller'])
            ->withCount('items')
            ->when($user->isBiller(), fn ($q) => $q->where('biller_id', $user->id))
            ->when(! $user->isBiller() && $billerId, fn ($q) => $q->where('biller_id', $billerId))
            ->when($search !== '', fn ($q) => $q->where('order_number', 'like', "%{$search}%"))
            ->when($customerId, fn ($q) => $q->where('customer_id', $customerId))
            ->when($counterId, fn ($q) => $q->where('billing_counter_id', $counterId))
            ->latest('created_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $customers = Customer::orderBy('name')->get(['id', 'name', 'email']);
        $counters = BillingCounter::orderBy('name')->get(['id', 'name', 'counter_code', 'is_active']);
        $billers = $user->isBiller() ? collect() : User::orderBy('name')->get(['id', 'name', 'role']);

        return view('orders.index', compact('orders', 'customers', 'counters', 'billers', 'search', 'customerId', 'counterId', 'billerId'));
    }

    public function create(Request $request): View
    {
        $counters = BillingCounter::orderByDesc('is_active')->orderBy('name')->get();
        $customers = Customer::orderBy('name')->get(['id', 'name', 'email']);
        $products = Product::orderBy('name')->get(['id', 'name', 'code', 'image', 'price', 'tax_percentage', 'stock_quantity']);
        $threshold = $this->inventoryService->getLowStockThreshold();
        $user = $request->user();
        $assignedCounterId = $user?->billing_counter_id;
        $assignedCounter = $user?->billingCounter;

        return view('orders.create', compact('counters', 'customers', 'products', 'threshold', 'assignedCounterId', 'assignedCounter'));
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        try {
            $order = $this->orderService->createOrder(
                $request->validated(),
                $request->user()?->id
            );

            return redirect()
                ->route('orders.invoice', $order)
                ->with('success', "Order {$order->order_number} created successfully! Confirmation job queued.");
        } catch (InsufficientStockException $e) {
            return back()
                ->withInput()
                ->withErrors(['stock' => $e->getMessage()]);
        } catch (ValidationException $e) {
            return back()
                ->withInput()
                ->withErrors($e->errors());
        } catch (Throwable $e) {
            Log::error('Unexpected web order creation error.', [
                'exception' => $e::class,
                'message' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['order' => 'An unexpected error occurred while creating the order. Please try again.']);
        }
    }

    public function show(Request $request, Order $order): View
    {
        $this->authorizeOrderAccess($request->user(), $order);

        $order->load(['customer', 'billingCounter', 'biller', 'items.product']);

        return view('orders.show', compact('order'));
    }

    public function invoice(Request $request, Order $order): View
    {
        $this->authorizeOrderAccess($request->user(), $order);

        $order->load(['customer', 'billingCounter', 'biller', 'items']);

        return view('orders.invoice', compact('order'));
    }

    public function recordPayment(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOrderAccess($request->user(), $order);

        $validated = $request->validate([
            'payment_amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'string', 'in:cash,upi,card,other'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $updated = $this->orderService->recordPayment(
                $order,
                (string) $validated['payment_amount'],
                $validated['payment_method'],
                $validated['notes'] ?? null,
            );

            $statusLabel = strtoupper($updated->payment_status);

            return redirect()
                ->route('orders.show', $updated)
                ->with('success', "Payment recorded! Status is now {$statusLabel}. Due balance: " . config('inventory.currency_symbol', '₹') . number_format((float) $updated->due_amount, 2));
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }
    }

    private function authorizeOrderAccess(User $user, Order $order): void
    {
        if ($user->isBiller() && $order->biller_id !== $user->id) {
            abort(403, 'You can only view orders that you billed.');
        }
    }
}
