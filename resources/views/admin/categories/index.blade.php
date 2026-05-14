@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #1b2559;">Categories</h2>
            <p class="text-muted fw-500">Manage marketplace categories.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary px-4 py-2" style="border-radius: 12px; font-weight: 700; box-shadow: 0 10px 20px -10px rgba(67, 97, 238, 0.4);">
            <i class="fa-solid fa-plus me-2"></i> Add Category
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-circle-check fs-4 me-3"></i>
                <div>{{ session('success') }}</div>
            </div>
        </div>
    @endif

    <div class="card-saas">
        <div class="table-responsive">
            <table class="table table-premium align-middle mb-0">
                <thead>
                    <tr>
                        <th class="px-4">Category</th>
                        <th>Slug</th>
                        <th>Icon</th>
                        <th class="text-end px-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td class="px-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-light-primary rounded-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="fa-solid {{ $category->icon ?? 'fa-tag' }} fs-5 text-primary"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $category->name }}</div>
                                    <div class="small text-muted">ID: #CAT-{{ $category->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="fw-bold">{{ $category->slug }}</td>
                        <td>
                            @if($category->icon)
                                <span class="badge bg-light text-primary">{{ $category->icon }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-end px-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-light btn-sm rounded-3 p-2">
                                    <i class="fa-solid fa-pen-to-square text-primary"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light btn-sm rounded-3 p-2">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <img src="https://illustrations.popsy.co/blue/empty-box.svg" width="150" class="mb-3">
                            <p class="text-muted fw-bold">No categories found.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4 px-4 pb-2">{{ $categories->links() }}</div>
    </div>
</div>
@endsection

