@extends('layouts.app')

@section('title', 'Add Product')
@section('page_title', 'Add Product')
@section('page_subtitle', 'Register a new item in the shared store catalog')

@section('topbar_actions')
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to Products
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h2 class="h6 fw-semibold mb-0">Product Details</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="name" class="form-label fw-medium">Product Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Basmati Rice" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="code" class="form-label fw-medium">Product Code <span class="text-danger">*</span></label>
                                <input type="text" name="code" id="code" value="{{ old('code') }}" class="form-control text-uppercase @error('code') is-invalid @enderror" placeholder="e.g. RICE-009" required>
                                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="price" class="form-label fw-medium">Unit Price ({{ config('inventory.currency_symbol', '₹') }}) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0.01" name="price" id="price" value="{{ old('price') }}" class="form-control @error('price') is-invalid @enderror" placeholder="0.00" required>
                                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="tax_percentage" class="form-label fw-medium">Tax (%) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" max="100" name="tax_percentage" id="tax_percentage" value="{{ old('tax_percentage', '5.00') }}" class="form-control @error('tax_percentage') is-invalid @enderror" required>
                                @error('tax_percentage') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="stock_quantity" class="form-label fw-medium">Opening Stock <span class="text-danger">*</span></label>
                                <input type="number" min="0" step="1" name="stock_quantity" id="stock_quantity" value="{{ old('stock_quantity', 0) }}" class="form-control @error('stock_quantity') is-invalid @enderror" required>
                                @error('stock_quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="image" class="form-label fw-medium">Product Image <small class="text-muted">(Optional · JPG, PNG, WebP · max 2MB)</small></label>
                                <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" class="form-control @error('image') is-invalid @enderror">
                                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="mt-2 d-none" id="previewWrapper">
                                    <img id="imagePreview" src="" alt="Preview" class="rounded-3 border" style="height: 110px; object-fit: cover;">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i> Save Product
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
        const wrapper = document.getElementById('previewWrapper');
        const preview = document.getElementById('imagePreview');
        if (file) {
            preview.src = URL.createObjectURL(file);
            wrapper.classList.remove('d-none');
        } else {
            wrapper.classList.add('d-none');
        }
    });
</script>
@endpush
