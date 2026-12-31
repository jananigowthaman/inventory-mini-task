@extends('layouts.app')

@section('title', 'Sales Overview')
@section('page_title', 'Sales Overview')
@section('page_subtitle', 'Overall revenue breakdown by biller with detailed order history')

@section('topbar_actions')
    <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> New Order
    </a>
@endsection

@section('content')
    @php($currency = config('inventory.currency_symbol', '₹'))

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('sales.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Biller</label>
                    <select name="biller_id" class="form-select form-select-sm">
                        <option value="">All Billers &amp; API</option>
                        @foreach ($billers as $biller)
                            <option value="{{ $biller->id }}" {{ (string) $billerId === (string) $biller->id ? 'selected' : '' }}>
                                {{ $biller->name }} ({{ $biller->roleLabel() }})
                            </option>
                        @endforeach
                        <option value="api" {{ $billerId === 'api' ? 'selected' : '' }}>Direct REST API Orders</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Billing Counter</label>
                    <select name="billing_counter_id" class="form-select form-select-sm">
                        <option value="">All Counters</option>
                        @foreach ($counters as $counter)
                            <option value="{{ $counter->id }}" {{ (string) $counterId === (string) $counter->id ? 'selected' : '' }}>
                                {{ $counter->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">From Date</label>
                    <input type="date" name="from_date" value="{{ $fromDate }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">To Date</label>
                    <input type="date" name="to_date" value="{{ $toDate }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-navy btn-sm flex-grow-1">Apply</button>
                    <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Overall KPI Summary -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-2 col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Orders</div>
                    <div class="fs-4 fw-bold mt-1">{{ number_format($overallStats['total_orders']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-2 col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Discounts</div>
                    <div class="fs-5 fw-bold text-danger mt-1">{{ $currency }}{{ number_format((float) $overallStats['total_discount'], 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-2 col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Tax Collected</div>
                    <div class="fs-5 fw-bold text-primary mt-1">{{ $currency }}{{ number_format((float) $overallStats['total_tax'], 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-2 col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Sales</div>
                    <div class="fs-5 fw-bold mt-1" style="color: var(--brand-navy);">{{ $currency }}{{ number_format((float) $overallStats['total_sales'], 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-2 col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Collected (Paid)</div>
                    <div class="fs-5 fw-bold text-success mt-1">{{ $currency }}{{ number_format((float) $overallStats['total_paid'], 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-2 col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Pending Due</div>
                    <div class="fs-5 fw-bold text-danger mt-1">{{ $currency }}{{ number_format((float) $overallStats['total_due'], 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales By Biller Summary -->
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h2 class="h6 fw-semibold mb-0">Sales Breakdown by Biller</h2>
                <small class="text-muted">Click "Filter Orders" on any biller to view their exact orders below</small>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Biller</th>
                        <th>Role</th>
                        <th class="text-center">Orders</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">Tax</th>
                        <th class="text-end">Total Sales</th>
                        <th>Last Order</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($billerSummaries as $summary)
                        <tr class="{{ (string) $billerId === (string) $summary->id ? 'table-primary' : '' }}">
                            <td>
                                <div class="fw-semibold">{{ $summary->name }}</div>
                                <small class="text-muted">{{ $summary->email }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $summary->roleBadgeClass() }}">{{ $summary->roleLabel() }}</span>
                            </td>
                            <td class="text-center fw-semibold">{{ $summary->orders_count }}</td>
                            <td class="text-end">{{ $currency }}{{ number_format((float) ($summary->total_subtotal ?? 0), 2) }}</td>
                            <td class="text-end">{{ $currency }}{{ number_format((float) ($summary->total_tax ?? 0), 2) }}</td>
                            <td class="text-end fw-bold text-success">{{ $currency }}{{ number_format((float) ($summary->total_sales ?? 0), 2) }}</td>
                            <td class="text-muted small">
                                {{ $summary->last_order_at ? \Carbon\Carbon::parse($summary->last_order_at)->format('d M Y, h:i A') : '—' }}
                            </td>
                            <td class="text-end">
                                <a href="{{ route('sales.index', array_filter(['biller_id' => $summary->id, 'billing_counter_id' => $counterId, 'from_date' => $fromDate, 'to_date' => $toDate])) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Filter Orders
                                </a>
                            </td>
                        </tr>
                    @endforeach

                    @if ($apiSummary['orders_count'] > 0)
                        <tr class="{{ $billerId === 'api' ? 'table-primary' : '' }}">
                            <td>
                                <div class="fw-semibold">Direct REST API</div>
                                <small class="text-muted">Unauthenticated API orders</small>
                            </td>
                            <td><span class="badge badge-soft-secondary">API</span></td>
                            <td class="text-center fw-semibold">{{ $apiSummary['orders_count'] }}</td>
                            <td class="text-end">{{ $currency }}{{ number_format((float) $apiSummary['total_subtotal'], 2) }}</td>
                            <td class="text-end">{{ $currency }}{{ number_format((float) $apiSummary['total_tax'], 2) }}</td>
                            <td class="text-end fw-bold text-success">{{ $currency }}{{ number_format((float) $apiSummary['total_sales'], 2) }}</td>
                            <td class="text-muted small">
                                {{ $apiSummary['last_order_at'] ? \Carbon\Carbon::parse($apiSummary['last_order_at'])->format('d M Y, h:i A') : '—' }}
                            </td>
                            <td class="text-end">
                                <a href="{{ route('sales.index', array_filter(['biller_id' => 'api', 'billing_counter_id' => $counterId, 'from_date' => $fromDate, 'to_date' => $toDate])) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    Filter Orders
                                </a>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- Detailed Orders Table -->
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h2 class="h6 fw-semibold mb-0">
                Detailed Order Records
                @if ($billerId)
                    <span class="badge badge-soft-primary ms-2">Filtered</span>
                @endif
            </h2>
            <span class="small text-muted">{{ $orders->total() }} {{ $orders->total() === 1 ? 'order' : 'orders' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Biller</th>
                        <th>Customer</th>
                        <th>Counter</th>
                        <th class="text-center">Items</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">Tax</th>
                        <th class="text-end">Grand Total</th>
                        <th class="text-center">Payment</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" class="fw-semibold text-decoration-none">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td>
                                @if ($order->biller)
                                    <div class="fw-medium">{{ $order->biller->name }}</div>
                                    <span class="badge {{ $order->biller->roleBadgeClass() }}" style="font-size: 0.65rem;">{{ $order->biller->roleLabel() }}</span>
                                @else
                                    <span class="badge badge-soft-secondary">REST API</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-medium">{{ $order->customer->name }}</div>
                                <small class="text-muted">{{ $order->customer->email }}</small>
                            </td>
                            <td><span class="badge badge-soft-secondary">{{ $order->billingCounter->name }}</span></td>
                            <td class="text-center">{{ $order->items->count() }}</td>
                            <td class="text-end">{{ $currency }}{{ number_format((float) $order->subtotal, 2) }}</td>
                            <td class="text-end">{{ $currency }}{{ number_format((float) $order->tax_amount, 2) }}</td>
                            <td class="text-end fw-semibold">
                                {{ $currency }}{{ number_format((float) $order->grand_total, 2) }}
                                @if ((float) $order->discount_amount > 0)
                                    <div class="text-danger" style="font-size: 0.68rem;">-{{ $currency }}{{ number_format((float) $order->discount_amount, 2) }} disc</div>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $order->paymentStatusBadgeClass() }} text-uppercase">{{ $order->payment_status }}</span>
                                @if ((float) $order->due_amount > 0)
                                    <div class="text-danger fw-semibold" style="font-size: 0.68rem;">Due {{ $currency }}{{ number_format((float) $order->due_amount, 2) }}</div>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                            <td class="text-end">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-secondary" title="View Details">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('orders.invoice', $order) }}" class="btn btn-sm btn-outline-primary" title="Invoice">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-5 text-muted">
                                <i class="bi bi-bar-chart fs-2 d-block mb-2"></i>
                                No orders match the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="card-footer bg-white">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
