@extends('layouts.app')

@section('title', 'Edit Product')
@section('page_title', 'Edit Product')
@section('page_subtitle', 'Update details for ' . $product->name)

@section('topbar_actions')
    <a href="{{ route('products.show', $product) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to Product
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="alert alert-info d-flex align-items-start gap-2 small">
                <i class="bi bi-info-circle-fill mt-1"></i>
                <div>Updating product name, code, price, or tax rate applies to <strong>future orders only</strong>. Historical order items retain their original snapshots.</div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="h6 fw-semibold mb-0">Edit Product Details</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="name" class="form-label fw-medium">Product Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="code" class="form-label fw-medium">Product Code <span class="text-danger">*</span></label>
                                <input type="text" name="code" id="code" value="{{ old('code', $product->code) }}" class="form-control text-uppercase @error('code') is-invalid @enderror" required>
                                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="price" class="form-label fw-medium">Unit Price ({{ config('inventory.currency_symbol', '₹') }}) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0.01" name="price" id="price" value="{{ old('price', $product->price) }}" class="form-control @error('price') is-invalid @enderror" required>
                                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="tax_percentage" class="form-label fw-medium">Tax (%) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" max="100" name="tax_percentage" id="tax_percentage" value="{{ old('tax_percentage', $product->tax_percentage) }}" class="form-control @error('tax_percentage') is-invalid @enderror" required>
                                @error('tax_percentage') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="stock_quantity" class="form-label fw-medium">Stock Quantity <span class="text-danger">*</span></label>
                                <input type="number" min="0" step="1" name="stock_quantity" id="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" class="form-control @error('stock_quantity') is-invalid @enderror" required>
                                @error('stock_quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="image" class="form-label fw-medium">Product Image <small class="text-muted">(Upload new to replace · JPG, PNG, WebP · max 2MB)</small></label>
                                <div class="d-flex align-items-center gap-3">
                                    <img id="imagePreview" src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded-3 border bg-light" style="width: 110px; height: 76px; object-fit: cover;">
                                    <div class="flex-grow-1">
                                        <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" class="form-control @error('image') is-invalid @enderror">
                                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i> Update Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('image')?.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            document.getElementById('imagePreview').src = URL.createObjectURL(file);
        }
    });
</script>
@endpush
