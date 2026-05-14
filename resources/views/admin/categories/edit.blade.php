@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #1b2559;">Edit Category</h2>
            <p class="text-muted fw-500">Update category details.</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Back</a>
    </div>

    <div class="card-saas">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Slug (optional)</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $category->slug) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Icon (Font Awesome class)</label>
                    <input type="text" name="icon" class="form-control" placeholder="fa-tag" value="{{ old('icon', $category->icon) }}">
                    <div class="text-muted small mt-2">Example: fa-tags, fa-bag-shopping, fa-book</div>
                </div>
                <div class="col-md-12 text-end">
                    <button type="submit" class="btn btn-primary px-5 py-2 fw-bold" style="border-radius: 15px; box-shadow: 0 10px 20px -10px rgba(67, 97, 238, 0.4);">Update</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-light ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

