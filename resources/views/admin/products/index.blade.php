@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #1b2559;">Products Management</h2>
            <p class="text-muted fw-500">Add, edit, or delete your marketplace products.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary px-4 py-2" style="border-radius: 12px; font-weight: 700; box-shadow: 0 10px 20px -10px rgba(67, 97, 238, 0.4);">
            <i class="fa-solid fa-plus me-2"></i> Add New Product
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
                        <th class="px-4">Product Info</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th class="text-end px-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td class="px-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-light-primary rounded-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="fa-solid fa-box fs-5"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $product->name }}</div>
                                    <div class="small text-muted">ID: #PROD-{{ $product->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="fw-bold px-3 py-1 bg-light rounded-pill small">{{ $product->category->name }}</span>
                        </td>
                        <td class="fw-bold text-primary">${{ number_format($product->price, 2) }}</td>
                        <td>
                            <div class="fw-bold">{{ $product->stock }} <span class="text-muted fw-normal small">units</span></div>
                        </td>
                        <td>
                            @if($product->status === 'active')
                                <span class="status-badge status-success">Active</span>
                            @else
                                <span class="status-badge status-danger">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end px-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-light btn-sm rounded-3 p-2">
                                    <i class="fa-solid fa-pen-to-square text-primary"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?')">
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
                        <td colspan="6" class="text-center py-5">
                            <img src="https://illustrations.popsy.co/blue/empty-box.svg" width="150" class="mb-3">
                            <p class="text-muted fw-bold">No products found.</p>
                            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm px-4">Add your first product</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4 px-4 pb-2">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
