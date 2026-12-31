@extends('layouts.app')

@section('title', $customer->name)
@section('page_title', $customer->name)
@section('page_subtitle', $customer->email)

@section('topbar_actions')
    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-pencil me-1"></i> Edit
    </a>
    @if (auth()->user()->hasRole('superadmin', 'manager'))
        <form method="POST" action="{{ route('customers.destroy', $customer) }}" class="d-inline" onsubmit="return confirm('Delete customer {{ addslashes($customer->name) }}?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash me-1"></i> Delete
            </button>
        </form>
    @endif
    <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> New Order
    </a>
@endsection

@section('content')
    @php($currency = config('inventory.currency_symbol', '₹'))

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Email Address</div>
                    <div class="fw-semibold mt-1">{{ $customer->email }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Orders</div>
                    <div class="fs-4 fw-bold mt-1">{{ $orders->total() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Lifetime Spend</div>
                    <div class="fs-4 fw-bold text-success mt-1">{{ $currency }}{{ number_format((float) $totalSpent, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="h6 fw-semibold mb-0">Order History</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Billing Counter</th>
                        <th class="text-center">Items</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">Tax</th>
                        <th class="text-end">Grand Total</th>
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
                            <td><span class="badge badge-soft-secondary">{{ $order->billingCounter->name }}</span></td>
                            <td class="text-center">{{ $order->items->count() }}</td>
                            <td class="text-end">{{ $currency }}{{ number_format((float) $order->subtotal, 2) }}</td>
                            <td class="text-end">{{ $currency }}{{ number_format((float) $order->tax_amount, 2) }}</td>
                            <td class="text-end fw-semibold">{{ $currency }}{{ number_format((float) $order->grand_total, 2) }}</td>
                            <td class="text-end">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-secondary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('orders.invoice', $order) }}" class="btn btn-sm btn-outline-primary" title="Invoice">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-bag fs-2 d-block mb-2"></i>
                                This customer has not placed any orders yet.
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
