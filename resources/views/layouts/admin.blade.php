<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - {{ config('app.name') }}</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --info: #4895ef;
            --warning: #f72585;
            --danger: #e63946;
            --dark: #212529;
            --light: #f8f9fa;
            --sidebar-bg: #ffffff;
            --main-bg: #f4f7fe;
            --border-color: #f1f4f9;
            --card-shadow: 0 10px 30px 0 rgba(82, 63, 105, 0.05);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--main-bg);
            color: #2b3674;
            overflow-x: hidden;
        }

        /* Sidebar Modern */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            background: var(--sidebar-bg);
            border-right: none;
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1050;
            padding: 2rem 1.5rem;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary);
            text-decoration: none;
            margin-bottom: 3rem;
            padding-left: 1rem;
        }

        .sidebar-brand span { color: #1b2559; }

        .sidebar-menu { list-style: none; padding: 0; margin: 0; }
        
        .menu-title {
            font-size: 0.75rem;
            font-weight: 700;
            text-uppercase: uppercase;
            color: #a3aed0;
            margin: 1.5rem 0 0.75rem 1rem;
            letter-spacing: 1px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            padding: 0.875rem 1.25rem;
            color: #a3aed0;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            margin-bottom: 0.5rem;
            transition: 0.3s;
        }

        .menu-link i {
            font-size: 1.25rem;
            margin-right: 12px;
            width: 24px;
            text-align: center;
        }

        .menu-link:hover {
            color: var(--primary);
            background: #f4f7fe;
        }

        .menu-link.active {
            background: var(--primary);
            color: #ffffff;
            box-shadow: 0 12px 20px -10px rgba(67, 97, 238, 0.4);
        }

        .menu-link.active i { color: #ffffff; }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 2rem;
            transition: 0.4s;
            min-height: 100vh;
        }

        /* Top Navbar */
        .top-navbar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 1.5rem;
            z-index: 999;
        }

        .search-wrapper {
            position: relative;
            width: 300px;
        }

        .search-wrapper input {
            background: var(--main-bg);
            border: none;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            border-radius: 30px;
            font-size: 0.875rem;
            width: 100%;
        }

        .search-wrapper i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #a3aed0;
        }

        .profile-badge {
            background: #f4f7fe;
            padding: 0.5rem 1rem;
            border-radius: 30px;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: 0.3s;
        }

        .profile-badge:hover { background: #e9edf7; }

        /* Modern Cards */
        .card-saas {
            background: #ffffff;
            border: none;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            height: 100%;
            transition: 0.3s;
        }

        .card-saas:hover { transform: translateY(-5px); }

        .stat-card {
            display: flex;
            align-items: center;
        }

        .stat-icon-wrapper {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-right: 1.25rem;
        }

        .bg-light-primary { background: #f4f7fe; color: var(--primary); }
        .bg-light-success { background: #e6faf5; color: #05cd99; }
        .bg-light-info { background: #e1f5fe; color: #00b8d9; }
        .bg-light-warning { background: #fff8e1; color: #ffab00; }

        .stat-label { color: #a3aed0; font-size: 0.875rem; font-weight: 700; }
        .stat-value { font-size: 1.5rem; font-weight: 800; color: #1b2559; margin: 0.25rem 0; }

        /* Tables */
        .table-premium thead th {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            color: #a3aed0;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            padding: 1rem;
        }

        .table-premium tbody td {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid var(--border-color);
            color: #1b2559;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.75rem;
        }

        .status-success { background: #e6faf5; color: #05cd99; }
        .status-warning { background: #fff8e1; color: #ffab00; }
        .status-danger { background: #ffebee; color: #e63946; }

        @media (max-width: 1200px) {
            .sidebar { left: -280px; }
            .sidebar.show { left: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <a href="{{ route('home') }}" class="sidebar-brand">
            <i class="fa-solid fa-rocket me-2"></i>E-<span>COMMERCE</span>
        </a>
        
        <div class="menu-title">Main Menu</div>
        <ul class="sidebar-menu">
            <li class="menu-item">
                <a href="{{ route('admin.dashboard') }}" class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-grid-2"></i>
                    <i class="fa-solid fa-house"></i> Dashboard
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.products.index') }}" class="menu-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-box"></i> Products
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.categories.index') }}" class="menu-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-layer-group"></i> Categories
                </a>
            </li>
            

            
        </ul>

        <div class="menu-title">Business</div>
        <ul class="sidebar-menu">
            <li class="menu-item">
                <a href="{{ route('admin.orders.index') }}" class="menu-link {{ request()->routeIs('admin.orders.index') ? 'active' : '' }}">
                    <i class="fa-solid fa-cart-shopping"></i> Orders
                </a>
            </li>

            <li class="menu-item">
                <a href="{{ route('admin.customers.index') }}" class="menu-link {{ request()->routeIs('admin.customers.index') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i> Customers
                </a>
            </li>

            <li class="menu-item">
                <a href="{{ route('admin.reports.index') }}" class="menu-link {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line"></i> Reports
                </a>
            </li>



        </ul>

        <div class="menu-title">System</div>
        <ul class="sidebar-menu">
            <li class="menu-item">
                <a href="{{ route('admin.settings.index') }}" class="menu-link {{ request()->routeIs('admin.settings.index') ? 'active' : '' }}">
                    <i class="fa-solid fa-gear"></i> Settings
                </a>
            </li>


            <li class="menu-item mt-4">
                <a href="{{ route('home') }}" class="menu-link text-danger">
                    <i class="fa-solid fa-power-off"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="d-flex align-items-center">
                <button class="btn btn-light d-xl-none me-3" id="sidebarToggle">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="search-wrapper d-none d-md-block">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" placeholder="Search anything...">
                </div>
            </div>
            
            <div class="d-flex align-items-center">
                <div class="me-4 position-relative cursor-pointer">
                    <i class="fa-solid fa-bell fs-5 text-muted"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger p-1"></span>
                </div>
                <div class="profile-badge">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=4361ee&color=fff" class="rounded-circle me-2" width="30">
                    <span class="fw-bold small text-dark d-none d-sm-block">Admin User</span>
                </div>
            </div>
        </div>

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        
        if(sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('show');
            });
        }
    </script>
</body>
</html>
