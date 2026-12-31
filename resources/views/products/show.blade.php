@extends('layouts.app')

@section('title', $product->name)
@section('page_title', $product->name)
@section('page_subtitle', 'Product Code: ' . $product->code)

@section('topbar_actions')
    @if (auth()->user()->hasRole('superadmin', 'manager'))
        <a href="{{ route('products.edit', $product) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit Product
        </a>
        <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('Delete product {{ addslashes($product->name) }}?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash me-1"></i> Delete
            </button>
        </form>
    @endif
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    @php($currency = config('inventory.currency_symbol', '₹'))

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center justify-content-center p-2">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="img-fluid rounded-3" style="max-height: 150px; object-fit: cover;">
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="row g-3 h-100">
                <div class="col-6 col-md-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="text-muted small">Unit Price</div>
                            <div class="fs-4 fw-bold mt-1">{{ $currency }}{{ number_format((float) $product->price, 2) }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="text-muted small">Tax Percentage</div>
                            <div class="fs-4 fw-bold mt-1">{{ number_format((float) $product->tax_percentage, 2) }}%</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="text-muted small">Available Stock</div>
                            <div class="fs-4 fw-bold mt-1 {{ $product->isLowStock($threshold) ? 'text-danger' : 'text-success' }}">
                                {{ $product->stock_quantity }} units
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="text-muted small">Stock Status</div>
                            <div class="mt-2">
                                @if ($product->stock_quantity === 0)
                                    <span class="badge badge-soft-danger fs-6">Out of Stock</span>
                                @elseif ($product->isLowStock($threshold))
                                    <span class="badge badge-soft-warning fs-6">Low Stock (&lt; {{ $threshold }})</span>
                                @else
                                    <span class="badge badge-soft-success fs-6">In Stock</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="h6 fw-semibold mb-0">Recent Orders Containing This Product</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Biller</th>
                        <th>Customer</th>
                        <th>Counter</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Snapshot Price</th>
                        <th class="text-end">Line Total</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentOrderItems as $item)
                        <tr>
                            <td>
                                <a href="{{ route('orders.show', $item->order) }}" class="fw-semibold text-decoration-none">
                                    {{ $item->order->order_number }}
                                </a>
                            </td>
                            <td>
                                @if ($item->order->biller)
                                    <span class="small fw-medium">{{ $item->order->biller->name }}</span>
                                @else
                                    <span class="badge badge-soft-secondary">API</span>
                                @endif
                            </td>
                            <td>{{ $item->order->customer->name }}</td>
                            <td><span class="badge badge-soft-secondary">{{ $item->order->billingCounter->name }}</span></td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end">{{ $currency }}{{ number_format((float) $item->unit_price, 2) }}</td>
                            <td class="text-end fw-semibold">{{ $currency }}{{ number_format((float) $item->total, 2) }}</td>
                            <td class="text-muted small">{{ $item->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                This product has not been included in any orders yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
