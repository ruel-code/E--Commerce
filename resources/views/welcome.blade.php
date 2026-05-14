<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Modern Marketplace</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        :root {
            --primary: #0d6efd;
            --primary-dark: #0a58ca;
            --bg-light: #f8fafc;
            --text-main: #1e293b;
        }
        
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-light); color: var(--text-main); }
        
        .navbar-brand { font-weight: 800; letter-spacing: -1px; font-size: 1.5rem; color: var(--primary); }
        
        .hero-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #fff 0%, #f1f5f9 100%);
            border-bottom: 1px solid #e2e8f0;
        }
        
        .hero-title { font-weight: 800; font-size: 3.5rem; line-height: 1.2; margin-bottom: 1.5rem; }
        
        .hero-subtitle { font-size: 1.25rem; color: #64748b; margin-bottom: 2rem; }
        
        .btn-hero {
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .product-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            transition: all 0.3s;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        }
        
        .product-img-wrapper { position: relative; height: 200px; background: #f8fafc; }
        
        .product-img-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        
        .badge-category {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(255, 255, 255, 0.9);
            color: var(--primary);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        
        .footer { background: #0f172a; color: #94a3b8; padding: 60px 0 20px; }
        
        .footer h5 { color: #fff; font-weight: 700; margin-bottom: 1.5rem; }
        
        .footer-link { color: #94a3b8; text-decoration: none; transition: 0.3s; }
        
        .footer-link:hover { color: #fff; }
        
        /* Dark Mode Toggle */
        .theme-switch {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: 0.3s;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top border-bottom">
        <div class="container">
            <a class="navbar-brand" href="#">E-<span class="text-dark">COMMERCE</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link px-3" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="{{ route('shop') }}">Categories</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="{{ route('shop') }}">Shop</a></li>
                    <li class="nav-item px-3">
                        <a href="#" class="position-relative">
                            <i class="fa-solid fa-cart-shopping fs-5 text-dark"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">0</span>
                        </a>
                    </li>
                    <li class="nav-item px-3">
                        <div class="theme-switch" id="themeToggle">
                            <i class="fa-solid fa-moon"></i>
                        </div>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary-saas">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 fade-in-up">
                    <h1 class="hero-title">Experience the Next Gen <span class="text-primary">Marketplace</span></h1>
                    <p class="hero-subtitle">Discover premium products with a seamless shopping experience. Built for the modern digital era.</p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('shop') }}" class="btn btn-primary btn-hero">Start Shopping</a>
                        <a href="#" class="btn btn-outline-dark btn-hero">Learn More</a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <img src="https://img.freepik.com/free-vector/shopping-online-concept-illustration_114360-1141.jpg" alt="Hero" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="fw-bold">Browse Categories</h2>
                    <p class="text-muted">Find exactly what you're looking for</p>
                </div>
                <a href="{{ route('shop') }}" class="text-primary fw-bold text-decoration-none">View All <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
            <div class="row g-4">
                @foreach($categories as $category)
                <div class="col-6 col-md-3">
                    <a href="{{ route('shop', ['category' => $category->slug]) }}" class="text-decoration-none">
                        <div class="card card-saas p-4 text-center">
                            <i class="fa-solid {{ $category->icon ?? 'fa-tag' }} fs-1 text-primary mb-3"></i>
                            <h6 class="fw-bold mb-0 text-dark">{{ $category->name }}</h6>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Latest Products -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="fw-bold">New Arrivals</h2>
                    <p class="text-muted">Fresh products just for you</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary btn-sm rounded-circle"><i class="fa-solid fa-chevron-left"></i></button>
                    <button class="btn btn-outline-secondary btn-sm rounded-circle"><i class="fa-solid fa-chevron-right"></i></button>
                </div>
            </div>
            <div class="row g-4">
                @forelse($featuredProducts as $product)
                <div class="col-md-3">
                    <div class="product-card">
                        <div class="product-img-wrapper">
                            <span class="badge-category">{{ $product->category->name }}</span>
                            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="{{ $product->name }}">
                        </div>
                        <div class="p-3">
                            <h6 class="fw-bold mb-1">{{ $product->name }}</h6>
                            <p class="text-muted small mb-2">{{ Str::limit($product->description, 50) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">${{ number_format($product->price, 2) }}</span>
                            <button class="btn btn-sm btn-light rounded-circle addToCart" data-id="{{ $product->id }}" data-qty="1" type="button" aria-label="Add to Cart">
                                <i class="fa-solid fa-plus"></i>
                            </button>

                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No featured products yet.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="navbar-brand text-white mb-4">E-<span class="text-primary">COMMERCE</span></h5>
                    <p>The leading marketplace for modern digital products and physical goods. Quality guaranteed.</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="footer-link fs-5"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#" class="footer-link fs-5"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="footer-link fs-5"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 ms-lg-auto">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="footer-link">About Us</a></li>
                        <li><a href="#" class="footer-link">Contact</a></li>
                        <li><a href="#" class="footer-link">Privacy Policy</a></li>
                        <li><a href="#" class="footer-link">Terms</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5>Newsletter</h5>
                    <p>Subscribe to get special offers and news.</p>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control bg-dark border-secondary text-white" placeholder="Email address">
                        <button class="btn btn-primary" type="button">Join</button>
                    </div>
                </div>
            </div>
            <hr class="mt-5 border-secondary">
            <div class="text-center py-3">
                <p class="mb-0 small">&copy; 2026 {{ config('app.name') }} Marketplace. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Dark Mode Toggle Logic
        const themeToggle = document.getElementById('themeToggle');
        const body = document.body;

        if (localStorage.getItem('theme') === 'dark') {
            body.setAttribute('data-theme', 'dark');
            if (themeToggle) themeToggle.innerHTML = '<i class="fa-solid fa-sun"></i>';
        }

        if (themeToggle) {
            themeToggle.addEventListener('click', () => {
                if (body.getAttribute('data-theme') === 'dark') {
                    body.removeAttribute('data-theme');
                    localStorage.setItem('theme', 'light');
                    themeToggle.innerHTML = '<i class="fa-solid fa-moon"></i>';
                } else {
                    body.setAttribute('data-theme', 'dark');
                    localStorage.setItem('theme', 'dark');
                    themeToggle.innerHTML = '<i class="fa-solid fa-sun"></i>';
                }
            });
        }

        // Add to Cart (works with /cart/add)
        document.querySelectorAll('.addToCart').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const productId = btn.getAttribute('data-id');
                const qty = btn.getAttribute('data-qty') || 1;

                const old = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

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

                    if (!res.ok) throw new Error('Request failed');

                    btn.innerHTML = '<i class="fa-solid fa-check"></i>';
                    setTimeout(() => {
                        btn.disabled = false;
                        btn.innerHTML = old;
                    }, 800);
                } catch (e) {
                    btn.disabled = false;
                    btn.innerHTML = old;
                    alert('Gagal menambah cart.');
                }
            });
        });
    </script>
</body>
</html>

