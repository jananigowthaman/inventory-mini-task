@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Real-time store overview, sales, and inventory metrics')

@section('topbar_actions')
    @if (auth()->user()->hasRole('superadmin', 'manager'))
        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-bar-chart-line me-1"></i> Sales Overview
        </a>
    @endif
    <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> New Order
    </a>
@endsection

@section('content')
    @php($currency = config('inventory.currency_symbol', '₹'))

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="text-muted small fw-medium">Products</div>
                        <div class="fs-4 fw-bold mt-1">{{ number_format($stats['total_products']) }}</div>
                    </div>
                    <span class="stat-card-icon badge-soft-primary">
                        <i class="bi bi-box-seam"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="text-muted small fw-medium">Customers</div>
                        <div class="fs-4 fw-bold mt-1">{{ number_format($stats['total_customers']) }}</div>
                    </div>
                    <span class="stat-card-icon badge-soft-secondary">
                        <i class="bi bi-people"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="text-muted small fw-medium">Orders</div>
                        <div class="fs-4 fw-bold mt-1">{{ number_format($stats['total_orders']) }}</div>
                    </div>
                    <span class="stat-card-icon badge-soft-primary">
                        <i class="bi bi-bag-check"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="text-muted small fw-medium">Inventory Units</div>
                        <div class="fs-4 fw-bold mt-1">{{ number_format($stats['total_inventory_units']) }}</div>
                    </div>
                    <span class="stat-card-icon badge-soft-success">
                        <i class="bi bi-layers"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="text-muted small fw-medium">Low-Stock</div>
                        <div class="fs-4 fw-bold mt-1 {{ $stats['low_stock_products'] > 0 ? 'text-danger' : 'text-success' }}">
                            {{ number_format($stats['low_stock_products']) }}
                        </div>
                    </div>
                    <span class="stat-card-icon {{ $stats['low_stock_products'] > 0 ? 'badge-soft-danger' : 'badge-soft-success' }}">
                        <i class="bi bi-exclamation-triangle"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="text-muted small fw-medium">Total Sales</div>
                        <div class="fs-5 fw-bold mt-1 text-success">{{ $currency }}{{ number_format((float) $stats['total_sales'], 2) }}</div>
                    </div>
                    <span class="stat-card-icon badge-soft-success">
                        <i class="bi bi-currency-rupee"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-semibold mb-0">{{ auth()->user()->isBiller() ? 'My Recent Orders' : 'Recent Orders' }}</h2>
                    <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Biller</th>
                                <th>Customer</th>
                                <th>Counter</th>
                                <th class="text-end">Total</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('orders.show', $order) }}" class="fw-semibold text-decoration-none">
                                            {{ $order->order_number }}
                                        </a>
                                    </td>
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
                                    <td>
                                        <span class="badge badge-soft-secondary">{{ $order->billingCounter->name }}</span>
                                    </td>
                                    <td class="text-end fw-semibold">{{ $currency }}{{ number_format((float) $order->grand_total, 2) }}</td>
                                    <td class="text-muted small">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                        No orders recorded yet. <a href="{{ route('orders.create') }}">Create the first order</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="h6 fw-semibold mb-0">Low-Stock Alerts</h2>
                        <small class="text-muted">Below {{ $threshold }} units</small>
                    </div>
                    <a href="{{ route('inventory.index', ['low_stock_only' => 1]) }}" class="btn btn-sm btn-outline-secondary">Inventory</a>
                </div>
                <div class="card-body p-0">
                    @forelse ($lowStockItems as $item)
                        <div class="d-flex align-items-center justify-content-between px-3 py-3 border-bottom">
                            <div>
                                <a href="{{ route('products.show', $item) }}" class="fw-medium text-decoration-none text-dark d-block">
                                    {{ $item->name }}
                                </a>
                                <small class="text-muted">{{ $item->code }}</small>
                            </div>
                            <span class="badge {{ $item->stock_quantity === 0 ? 'badge-soft-danger' : 'badge-soft-warning' }} px-2 py-1">
                                {{ $item->stock_quantity }} left
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-5 px-3 text-muted">
                            <i class="bi bi-check-circle text-success fs-2 d-block mb-2"></i>
                            All products are well stocked above {{ $threshold }} units.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
