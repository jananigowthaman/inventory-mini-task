@extends('layouts.app')

@section('title', 'Products')
@section('page_title', 'Products')
@section('page_subtitle', 'Manage store catalog, product images, pricing, tax rates, and shared stock')

@section('topbar_actions')
    @if (auth()->user()->hasRole('superadmin', 'manager'))
        <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Product
        </a>
    @endif
@endsection

@section('content')
    @php($currency = config('inventory.currency_symbol', '₹'))
    @php($canManage = auth()->user()->hasRole('superadmin', 'manager'))

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('products.index') }}" class="row g-2 align-items-center">
                <div class="col-md-5 col-lg-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search by product name or code...">
                    </div>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-navy btn-sm">Search</button>
                    @if ($search !== '')
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
                    @endif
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
                        <th class="text-end">Unit Price</th>
                        <th class="text-end">Tax %</th>
                        <th class="text-center">Stock</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="product-thumb">
                            </td>
                            <td><span class="badge badge-soft-secondary fw-medium">{{ $product->code }}</span></td>
                            <td class="fw-medium">
                                <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">
                                    {{ $product->name }}
                                </a>
                            </td>
                            <td class="text-end">{{ $currency }}{{ number_format((float) $product->price, 2) }}</td>
                            <td class="text-end">{{ number_format((float) $product->tax_percentage, 2) }}%</td>
                            <td class="text-center fw-semibold">{{ $product->stock_quantity }}</td>
                            <td>
                                @if ($product->stock_quantity === 0)
                                    <span class="badge badge-soft-danger">Out of Stock</span>
                                @elseif ($product->isLowStock($threshold))
                                    <span class="badge badge-soft-warning">Low Stock</span>
                                @else
                                    <span class="badge badge-soft-success">In Stock</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-secondary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if ($canManage)
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('Delete product {{ addslashes($product->name) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-box-seam fs-2 d-block mb-2"></i>
                                No products found{{ $search !== '' ? " matching \"{$search}\"" : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="card-footer bg-white">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
