@extends('layouts.app')

@section('title', 'Orders')
@section('page_title', 'Orders')
@section('page_subtitle', 'Browse, search, and filter all completed store orders')

@section('topbar_actions')
    <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> New Order
    </a>
@endsection

@section('content')
    @php($currency = config('inventory.currency_symbol', '₹'))

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('orders.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Order Number</label>
                    <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="ORD-...">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Customer</label>
                    <select name="customer_id" class="form-select form-select-sm">
                        <option value="">All Customers</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" {{ (string) $customerId === (string) $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Counter</label>
                    <select name="billing_counter_id" class="form-select form-select-sm">
                        <option value="">All Counters</option>
                        @foreach ($counters as $counter)
                            <option value="{{ $counter->id }}" {{ (string) $counterId === (string) $counter->id ? 'selected' : '' }}>
                                {{ $counter->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @if (! auth()->user()->isBiller())
                    <div class="col-md-2">
                        <label class="form-label small text-muted mb-1">Biller</label>
                        <select name="biller_id" class="form-select form-select-sm">
                            <option value="">All Billers</option>
                            @foreach ($billers as $biller)
                                <option value="{{ $biller->id }}" {{ (string) $billerId === (string) $biller->id ? 'selected' : '' }}>
                                    {{ $biller->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-navy btn-sm flex-grow-1">Filter</button>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Biller</th>
                        <th>Customer</th>
                        <th>Counter</th>
                        <th class="text-center">Items</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">Tax</th>
                        <th class="text-end">Grand Total</th>
                        <th class="text-center">Payment</th>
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
                            <td class="text-muted small">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                            <td>
                                @if ($order->biller)
                                    <span class="small fw-medium">{{ $order->biller->name }}</span>
                                @else
                                    <span class="badge badge-soft-secondary">API</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-medium">{{ $order->customer->name }}</div>
                                <small class="text-muted">{{ $order->customer->email }}</small>
                            </td>
                            <td><span class="badge badge-soft-secondary">{{ $order->billingCounter->name }}</span></td>
                            <td class="text-center">{{ $order->items_count }}</td>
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
                                <i class="bi bi-bag-x fs-2 d-block mb-2"></i>
                                No orders found matching the selected criteria.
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
