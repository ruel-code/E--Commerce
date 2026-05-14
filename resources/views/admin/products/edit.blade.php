@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold mb-1" style="color: #1b2559;">Edit Product</h2>
        <p class="text-muted fw-500">Modify existing product information.</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card-saas p-4">
                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">PRODUCT NAME</label>
                            <input type="text" name="name" class="form-control bg-light border-0 py-3 @error('name') is-invalid @enderror" style="border-radius: 12px;" value="{{ old('name', $product->name) }}">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">CATEGORY</label>
                            <select name="category_id" class="form-select bg-light border-0 py-3 @error('category_id') is-invalid @enderror" style="border-radius: 12px;">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">PRICE ($)</label>
                            <input type="number" step="0.01" name="price" class="form-control bg-light border-0 py-3 @error('price') is-invalid @enderror" style="border-radius: 12px;" value="{{ old('price', $product->price) }}">
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">STOCK QUANTITY</label>
                            <input type="number" name="stock" class="form-control bg-light border-0 py-3 @error('stock') is-invalid @enderror" style="border-radius: 12px;" value="{{ old('stock', $product->stock) }}">
                            @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">STATUS</label>
                            <select name="status" class="form-select bg-light border-0 py-3" style="border-radius: 12px;">
                                <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">DESCRIPTION</label>
                            <textarea name="description" class="form-control bg-light border-0 py-3 @error('description') is-invalid @enderror" style="border-radius: 12px;" rows="4">{{ old('description', $product->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 mt-5">
                            <button type="submit" class="btn btn-primary px-5 py-3 fw-bold me-2" style="border-radius: 15px; box-shadow: 0 10px 20px -10px rgba(67, 97, 238, 0.4);">
                                Update Product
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
            <div class="card-saas border-primary p-4" style="border: 2px solid var(--primary) !important;">
                <h5 class="fw-bold mb-3 text-primary">Status Info</h5>
                <p class="small text-muted mb-0">You are currently editing <strong>{{ $product->name }}</strong>. Make sure all changes are correct before saving.</p>
            </div>
        </div>
    </div>
</div>
@endsection
