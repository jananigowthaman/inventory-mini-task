@extends('layouts.app')

@section('title', 'Inventory & Low Stock')
@section('page_title', 'Inventory & Low Stock')
@section('page_subtitle', 'Shared stock levels across all billing counters')

@section('topbar_actions')
    <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Add Product
    </a>
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Inventory Units</div>
                    <div class="fs-4 fw-bold mt-1">{{ number_format($totalUnits) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Low-Stock Products (&lt; {{ $threshold }})</div>
                    <div class="fs-4 fw-bold mt-1 {{ $lowStockCount > 0 ? 'text-danger' : 'text-success' }}">{{ number_format($lowStockCount) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">Configured Threshold</div>
                    <div class="fs-4 fw-bold mt-1">{{ $threshold }} units</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('inventory.index') }}" class="row g-2 align-items-center">
                <div class="col-auto">
                    <label for="threshold" class="col-form-label col-form-label-sm fw-medium">Threshold:</label>
                </div>
                <div class="col-auto">
                    <input type="number" name="threshold" id="threshold" min="1" max="1000000" value="{{ $threshold }}" class="form-control form-control-sm" style="width: 100px;">
                </div>
                <div class="col-auto">
                    <div class="form-check form-check-inline mb-0 ms-2">
                        <input class="form-check-input" type="checkbox" name="low_stock_only" value="1" id="low_stock_only" {{ $onlyLowStock ? 'checked' : '' }}>
                        <label class="form-check-label small" for="low_stock_only">Show low-stock only</label>
                    </div>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-navy btn-sm">Apply</button>
                    <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 68px;">Image</th>
                        <th>Code</th>
                        <th>Product Name</th>
                        <th class="text-center">Available Stock</th>
                        <th class="text-center">Threshold</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        @php($isLow = $product->isLowStock($threshold))
                        <tr class="{{ $isLow ? 'table-warning' : '' }}">
                            <td><img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="product-thumb"></td>
                            <td><span class="badge badge-soft-secondary">{{ $product->code }}</span></td>
                            <td class="fw-medium">
                                <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">
                                    {{ $product->name }}
                                </a>
                            </td>
                            <td class="text-center fw-bold {{ $product->stock_quantity === 0 ? 'text-danger' : ($isLow ? 'text-warning' : 'text-success') }}">
                                {{ $product->stock_quantity }}
                            </td>
                            <td class="text-center text-muted">{{ $threshold }}</td>
                            <td>
                                @if ($product->stock_quantity === 0)
                                    <span class="badge badge-soft-danger">Out of Stock</span>
                                @elseif ($isLow)
                                    <span class="badge badge-soft-warning">Low Stock</span>
                                @else
                                    <span class="badge badge-soft-success">Healthy</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil me-1"></i> Restock / Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-check-circle text-success fs-2 d-block mb-2"></i>
                                @if ($onlyLowStock)
                                    Great news! No products are below the low-stock threshold of {{ $threshold }} units.
                                @else
                                    No products found in inventory.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
