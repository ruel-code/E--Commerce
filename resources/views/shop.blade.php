<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .product-card { border: none; border-radius: 12px; background: #fff; transition: 0.3s; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px rgba(0,0,0,0.1); }
        .product-img { height: 200px; object-fit: cover; border-top-left-radius: 12px; border-top-right-radius: 12px; }
        .category-link { text-decoration: none; color: #64748b; padding: 8px 16px; border-radius: 20px; border: 1px solid #e2e8f0; display: inline-block; margin-bottom: 8px; transition: 0.3s; }
        .category-link:hover, .category-link.active { background: #0d6efd; color: #fff; border-color: #0d6efd; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">E-COMMERCE</a>
            <div class="d-flex align-items-center">
                <form action="{{ route('shop') }}" method="GET" class="d-none d-md-flex me-3">
                    <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ request('search') }}">
                </form>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm">Login Admin</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <h5 class="fw-bold mb-3">Categories</h5>
                <div class="mb-4">
                    <a href="{{ route('shop') }}" class="category-link {{ !request('category') ? 'active' : '' }}">All Products</a>
                    @foreach($categories as $cat)
                        <a href="{{ route('shop', ['category' => $cat->slug]) }}" class="category-link {{ request('category') == $cat->slug ? 'active' : '' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold mb-0">
                        @if(request('category'))
                            {{ $categories->where('slug', request('category'))->first()->name ?? 'Shop' }}
                        @elseif(request('search'))
                            Search Results for "{{ request('search') }}"
                        @else
                            All Products
                        @endif
                    </h3>
                    <div class="text-muted small">{{ $products->total() }} items found</div>
                </div>

                <div class="row g-4">
                    @forelse($products as $product)
                        <div class="col-md-4">
                            <div class="product-card h-100">
                                <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" class="product-img w-100" alt="{{ $product->name }}">
                                <div class="p-3">
                                    <span class="badge bg-light text-primary mb-2">{{ $product->category->name }}</span>
                                    <h6 class="fw-bold mb-1">{{ $product->name }}</h6>
                                    <p class="text-muted small mb-3">{{ Str::limit($product->description, 60) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-primary">${{ number_format($product->price, 2) }}</span>
                                        <button
                                            class="btn btn-primary btn-sm rounded-pill px-3 add-to-cart"
                                            data-id="{{ $product->id }}"
                                            data-qty="1"
                                            type="button"
                                        >
                                            <i class="fa-solid fa-plus me-1"></i>Add to Cart
                                        </button>

                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <i class="fa-solid fa-box-open fs-1 text-muted mb-3"></i>
                            <p class="text-muted">No products found in this category.</p>
                            <a href="{{ route('shop') }}" class="btn btn-primary">Clear Filters</a>
                        </div>
                    @endforelse
                </div>

                <div class="mt-5">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white border-top py-4 mt-5">
        <div class="container text-center text-muted small">
            &copy; 2026 {{ config('app.name') }}. All rights reserved.
        </div>
    </footer>

    <script>
        (function () {
            const buttons = document.querySelectorAll('.add-to-cart');
            buttons.forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const productId = btn.getAttribute('data-id');
                    const qty = btn.getAttribute('data-qty') || 1;

                    // Simple disabled state (user-friendly)
                    const oldText = btn.innerHTML;
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i>Adding...';

                    try {
                        const form = new FormData();
                        form.append('product_id', productId);
                        form.append('quantity', qty);

                        const res = await fetch('{{ route('cart.add') }}', {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': (document.querySelector('input[name="_token"]')?.value || document.querySelector('meta[name="csrf-token"]')?.content || ''),
                            },
                            body: form,
                        });

                        // Laravel may require CSRF header; if meta doesn't exist, fetch still works if session cookie present.
                        // We still accept response errors silently.
                        if (!res.ok) {
                            throw new Error('Request failed');
                        }

                        // Small inline feedback
                        btn.innerHTML = '<i class="fa-solid fa-check me-1"></i>Added';
                        setTimeout(() => {
                            btn.disabled = false;
                            btn.innerHTML = oldText;
                        }, 1000);
                    } catch (e) {
                        btn.disabled = false;
                        btn.innerHTML = oldText;
                        alert('Gagal menambah cart.');
                    }
                });
            });
        })();
    </script>
</body>
</html>

