@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #1b2559;">Create Category</h2>
            <p class="text-muted fw-500">Add a new category to organize products.</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Back</a>
    </div>

    <div class="card-saas">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Slug (optional)</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Icon (Font Awesome class)</label>
                    <input type="text" name="icon" class="form-control" placeholder="fa-tag" value="{{ old('icon') }}">
                    <div class="text-muted small mt-2">Example: fa-tags, fa-bag-shopping, fa-book</div>
                </div>
                <div class="col-md-12 text-end">
                    <button type="submit" class="btn btn-primary px-5 py-2 fw-bold" style="border-radius: 15px; box-shadow: 0 10px 20px -10px rgba(67, 97, 238, 0.4);">Create</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

