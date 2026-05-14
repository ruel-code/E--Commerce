@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold mb-1" style="color: #1b2559;">Create New Product</h2>
        <p class="text-muted fw-500">Add a new item to your marketplace catalog.</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card-saas p-4">
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">PRODUCT NAME</label>
                            <input type="text" name="name" class="form-control bg-light border-0 py-3 @error('name') is-invalid @enderror" style="border-radius: 12px;" value="{{ old('name') }}" placeholder="Enter product name">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">CATEGORY</label>
                            <select name="category_id" class="form-select bg-light border-0 py-3 @error('category_id') is-invalid @enderror" style="border-radius: 12px;">
                                <option value="">Select category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">PRICE ($)</label>
                            <input type="number" step="0.01" name="price" class="form-control bg-light border-0 py-3 @error('price') is-invalid @enderror" style="border-radius: 12px;" value="{{ old('price') }}" placeholder="0.00">
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">STOCK QUANTITY</label>
                            <input type="number" name="stock" class="form-control bg-light border-0 py-3 @error('stock') is-invalid @enderror" style="border-radius: 12px;" value="{{ old('stock') }}" placeholder="0">
                            @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">STATUS</label>
                            <select name="status" class="form-select bg-light border-0 py-3" style="border-radius: 12px;">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">DESCRIPTION</label>
                            <textarea name="description" class="form-control bg-light border-0 py-3 @error('description') is-invalid @enderror" style="border-radius: 12px;" rows="4" placeholder="Write something about the product...">{{ old('description') }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">PRODUCT IMAGE</label>
                            <div class="p-4 border-2 border-dashed rounded-3 text-center bg-light" style="border-style: dashed !important; border-color: #cbd5e1 !important;">
                                <i class="fa-solid fa-cloud-arrow-up fs-1 text-muted mb-2"></i>
                                <input type="file" name="image" class="form-control mt-2">
                                <div class="text-muted small mt-2">JPEG, PNG, JPG (Max. 2MB)</div>
                            </div>
                        </div>

                        <div class="col-12 mt-5">
                            <button type="submit" class="btn btn-primary px-5 py-3 fw-bold me-2" style="border-radius: 15px; box-shadow: 0 10px 20px -10px rgba(67, 97, 238, 0.4);">
                                Create Product
                            </button>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-light px-5 py-3 fw-bold" style="border-radius: 15px;">
                                Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card-saas bg-primary text-white p-4">
                <h5 class="fw-bold mb-3">Quick Tips</h5>
                <ul class="small list-unstyled">
                    <li class="mb-2"><i class="fa-solid fa-circle-check me-2"></i> Use high quality images (1:1 ratio recommended).</li>
                    <li class="mb-2"><i class="fa-solid fa-circle-check me-2"></i> Write a clear and concise description.</li>
                    <li class="mb-2"><i class="fa-solid fa-circle-check me-2"></i> Double check the price and stock before saving.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
