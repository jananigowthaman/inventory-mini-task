<?php

namespace App\Http\Controllers;

use App\Models\BillingCounter;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesOverviewController extends Controller
{
    public function index(Request $request): View
    {
        $billerId = $request->query('biller_id');
        $counterId = $request->query('billing_counter_id');
        $fromDate = $request->query('from_date');
        $toDate = $request->query('to_date');

        $baseQuery = Order::query()
            ->when($billerId === 'api', fn ($q) => $q->whereNull('biller_id'))
            ->when($billerId && $billerId !== 'api', fn ($q) => $q->where('biller_id', $billerId))
            ->when($counterId, fn ($q) => $q->where('billing_counter_id', $counterId))
            ->when($fromDate, fn ($q) => $q->whereDate('created_at', '>=', $fromDate))
            ->when($toDate, fn ($q) => $q->whereDate('created_at', '<=', $toDate));

        $overallStats = [
            'total_orders' => (clone $baseQuery)->count(),
            'total_subtotal' => (string) ((clone $baseQuery)->sum('subtotal') ?? '0.00'),
            'total_tax' => (string) ((clone $baseQuery)->sum('tax_amount') ?? '0.00'),
            'total_discount' => (string) ((clone $baseQuery)->sum('discount_amount') ?? '0.00'),
            'total_sales' => (string) ((clone $baseQuery)->sum('grand_total') ?? '0.00'),
            'total_paid' => (string) ((clone $baseQuery)->sum('paid_amount') ?? '0.00'),
            'total_due' => (string) ((clone $baseQuery)->sum('due_amount') ?? '0.00'),
        ];

        $billerSummaries = User::query()
            ->withCount(['orders' => function ($q) use ($counterId, $fromDate, $toDate) {
                $q->when($counterId, fn ($sub) => $sub->where('billing_counter_id', $counterId))
                    ->when($fromDate, fn ($sub) => $sub->whereDate('created_at', '>=', $fromDate))
                    ->when($toDate, fn ($sub) => $sub->whereDate('created_at', '<=', $toDate));
            }])
            ->withSum(['orders as total_subtotal' => function ($q) use ($counterId, $fromDate, $toDate) {
                $q->when($counterId, fn ($sub) => $sub->where('billing_counter_id', $counterId))
                    ->when($fromDate, fn ($sub) => $sub->whereDate('created_at', '>=', $fromDate))
                    ->when($toDate, fn ($sub) => $sub->whereDate('created_at', '<=', $toDate));
            }], 'subtotal')
            ->withSum(['orders as total_tax' => function ($q) use ($counterId, $fromDate, $toDate) {
                $q->when($counterId, fn ($sub) => $sub->where('billing_counter_id', $counterId))
                    ->when($fromDate, fn ($sub) => $sub->whereDate('created_at', '>=', $fromDate))
                    ->when($toDate, fn ($sub) => $sub->whereDate('created_at', '<=', $toDate));
            }], 'tax_amount')
            ->withSum(['orders as total_sales' => function ($q) use ($counterId, $fromDate, $toDate) {
                $q->when($counterId, fn ($sub) => $sub->where('billing_counter_id', $counterId))
                    ->when($fromDate, fn ($sub) => $sub->whereDate('created_at', '>=', $fromDate))
                    ->when($toDate, fn ($sub) => $sub->whereDate('created_at', '<=', $toDate));
            }], 'grand_total')
            ->withMax(['orders as last_order_at' => function ($q) use ($counterId, $fromDate, $toDate) {
                $q->when($counterId, fn ($sub) => $sub->where('billing_counter_id', $counterId))
                    ->when($fromDate, fn ($sub) => $sub->whereDate('created_at', '>=', $fromDate))
                    ->when($toDate, fn ($sub) => $sub->whereDate('created_at', '<=', $toDate));
            }], 'created_at')
            ->orderByDesc('total_sales')
            ->orderBy('name')
            ->get();

        // Also capture orders placed directly via REST API (biller_id = null)
        $apiOrdersQuery = Order::query()
            ->whereNull('biller_id')
            ->when($counterId, fn ($q) => $q->where('billing_counter_id', $counterId))
            ->when($fromDate, fn ($q) => $q->whereDate('created_at', '>=', $fromDate))
            ->when($toDate, fn ($q) => $q->whereDate('created_at', '<=', $toDate));

        $apiSummary = [
            'orders_count' => (clone $apiOrdersQuery)->count(),
            'total_subtotal' => (string) ((clone $apiOrdersQuery)->sum('subtotal') ?? '0.00'),
            'total_tax' => (string) ((clone $apiOrdersQuery)->sum('tax_amount') ?? '0.00'),
            'total_sales' => (string) ((clone $apiOrdersQuery)->sum('grand_total') ?? '0.00'),
            'last_order_at' => (clone $apiOrdersQuery)->max('created_at'),
        ];

        $orders = (clone $baseQuery)
            ->with(['customer', 'billingCounter', 'biller', 'items'])
            ->latest('created_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $billers = User::orderBy('name')->get(['id', 'name', 'role']);
        $counters = BillingCounter::orderBy('name')->get(['id', 'name', 'counter_code']);

        return view('sales.index', compact(
            'overallStats',
            'billerSummaries',
            'apiSummary',
            'orders',
            'billers',
            'counters',
            'billerId',
            'counterId',
            'fromDate',
            'toDate'
        ));
    }
}
