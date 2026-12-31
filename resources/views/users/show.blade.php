@extends('layouts.app')

@section('title', $user->name)
@section('page_title', $user->name)
@section('page_subtitle', $user->email)

@section('topbar_actions')
    <a href="{{ route('users.edit', $user) }}" class="btn btn-primary btn-sm">
        <i class="bi bi-pencil me-1"></i> Edit User
    </a>
    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    @php($currency = config('inventory.currency_symbol', '₹'))

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Assigned Role</div>
                    <div class="mt-2"><span class="badge {{ $user->roleBadgeClass() }} fs-6">{{ $user->roleLabel() }}</span></div>
                    @if ($user->billingCounter)
                        <div class="text-muted small mt-2">
                            Counter: <span class="badge badge-soft-primary">{{ $user->billingCounter->name }} ({{ $user->billingCounter->counter_code }})</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Account Status</div>
                    <div class="mt-2">
                        <span class="badge {{ $user->is_active ? 'badge-soft-success' : 'badge-soft-danger' }} fs-6">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Orders Billed</div>
                    <div class="fs-4 fw-bold mt-1">{{ number_format($stats['total_orders']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Sales</div>
                    <div class="fs-4 fw-bold text-success mt-1">{{ $currency }}{{ number_format((float) $stats['total_sales'], 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="h6 fw-semibold mb-0">Orders Billed by {{ $user->name }}</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Counter</th>
                        <th class="text-center">Items</th>
                        <th class="text-end">Grand Total</th>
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
                            <td>{{ $order->customer->name }}</td>
                            <td><span class="badge badge-soft-secondary">{{ $order->billingCounter->name }}</span></td>
                            <td class="text-center">{{ $order->items_count }}</td>
                            <td class="text-end fw-semibold">{{ $currency }}{{ number_format((float) $order->grand_total, 2) }}</td>
                            <td class="text-muted small">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                            <td class="text-end">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('orders.invoice', $order) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                This user has not billed any orders yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($orders->hasPages())
            <div class="card-footer bg-white">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
