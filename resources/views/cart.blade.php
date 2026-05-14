<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .page-title { font-weight: 800; letter-spacing: -0.5px; }
        .product-row { background: #fff; border-radius: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .btn-primary { border-radius: 12px; font-weight: 700; }
        .badge-pill { border-radius: 999px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">E-COMMERCE</a>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('shop') }}" class="btn btn-outline-primary btn-sm">Shop</a>
            <a href="{{ route('cart.index') }}" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-cart-shopping me-1"></i> Cart
                <span class="badge bg-light text-primary ms-1 badge-pill">{{ $cart_count ?? 0 }}</span>
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="d-flex align-items-end justify-content-between mb-4">
        <div>
            <h1 class="page-title mb-1">Your Cart</h1>
            <div class="text-muted">{{ $cart_count ?? 0 }} item(s) ready to checkout</div>
        </div>
        <div>
            <form method="POST" action="{{ route('cart.clear') }}">
                @csrf
                <button class="btn btn-outline-danger btn-sm" type="submit" {{ ($cart_count ?? 0) === 0 ? 'disabled' : '' }}>
                    Clear
                </button>
            </form>
        </div>
    </div>

    @if(empty($items))
        <div class="text-center py-5">
            <i class="fa-solid fa-box-open fs-1 text-muted mb-3"></i>
            <p class="text-muted fw-bold">Your cart is empty.</p>
            <a href="{{ route('shop') }}" class="btn btn-primary">Browse products</a>
        </div>
    @else
        <div class="row g-3">
            @foreach($items as $item)
                <div class="col-12">
                    <div class="product-row p-3">
                        <div class="row align-items-center g-3">
                            <div class="col-md-3">
                                <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=500&q=80" class="img-fluid rounded" alt="{{ $item['product']->name }}">
                            </div>
                            <div class="col-md-5">
                                <div class="fw-bold">{{ $item['product']->name }}</div>
                                <div class="text-muted small">
                                    {{ $item['product']->category?->name }} • Qty: {{ $item['qty'] }}
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <div class="fw-bold text-primary">${{ number_format($item['subtotal'], 2) }}</div>
                                <div class="text-muted small">${{ number_format($item['product']->price, 2) }} each</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="col-12">
                <div class="d-flex justify-content-end">
                    <div class="p-3" style="min-width: 320px; background: #fff; border-radius: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
                        <div class="d-flex justify-content-between">
                            <div class="text-muted">Total</div>
                            <div class="fw-bold text-primary" style="font-size: 1.25rem;">${{ number_format($total, 2) }}</div>
                        </div>
                        <button class="btn btn-primary w-100 mt-3" type="button">
                            Checkout (demo)
                        </button>
                        <div class="text-muted small mt-2">Checkout belum diimplementasi di project ini.</div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
</body>
</html>

