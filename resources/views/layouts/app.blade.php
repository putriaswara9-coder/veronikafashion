<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'VERONIKA Fashion - Toko Online Terpercaya')</title>
    <link rel="icon" type="image/png+xml" href="{{ asset('images/icon.png') }}">
    <link rel="shortcut icon" type="image/png+xml" href="{{ asset('images/icon.png') }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #64748b;
            --success: #14b8a6;
            --danger: #f43f5e;
            --warning: #eab308;
            --light: #f8fafc;
            --border: #e2e8f0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            animation: fadeInPage 0.6s ease-out;
        }

        @keyframes fadeInPage {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-header {
            animation: slideInUp 0.5s ease-out;
        }

        .card {
            animation: slideInUp 0.4s ease-out;
        }

        /* Navbar */
        .navbar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 1rem 2rem;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .navbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-menu {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .navbar-menu a {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            font-size: 0.95rem;
        }

        .navbar-menu a:hover {
            color: var(--primary);
        }

        .navbar-end {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--secondary);
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1 0%, #ec4899 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 80px;
            width: 260px;
            height: calc(100vh - 80px);
            background: linear-gradient(180deg, #4f46e5 0%, #6366f1 100%);
            overflow-y: auto;
            padding: 1.5rem 0;
            z-index: 999;
        }

        .sidebar a, .sidebar button {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1.5rem;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            font-size: 0.95rem;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }

        .sidebar a:hover, .sidebar button:hover,
        .sidebar a.active, .sidebar button.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: #fbbf24;
            padding-left: 1.75rem;
        }

        .sidebar hr {
            border: none;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin: 1rem 0;
        }

        /* Main Content */
        .main-wrapper {
            display: flex;
        }

        .main-content {
            margin-left: 260px;
            margin-top: 80px;
            flex: 1;
            min-height: calc(100vh - 80px);
            padding: 2rem;
        }

        .main-content-full {
            margin-top: 80px;
            flex: 1;
            min-height: calc(100vh - 80px);
            padding: 2rem;
        }

        /* Cards */
        .card {
            background: white;
            border: none;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 8px 16px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }

        .card-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
            background: #f8fafc;
            border-radius: 10px 10px 0 0;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Buttons */
        .btn {
            padding: 0.625rem 1.25rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            font-size: 0.95rem;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37,99,235,0.3);
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }

        /* Table */
        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 0.5rem;
        }

        .table thead th {
            background: #f3f4f6;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--secondary);
            border: none;
            font-size: 0.85rem;
        }

        .table tbody td {
            padding: 1rem;
            border: none;
            background: white;
        }

        .table tbody tr {
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            border-radius: 6px;
        }

        /* Alerts */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 4px solid;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border-left-color: var(--success);
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border-left-color: var(--danger);
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border-left-color: var(--warning);
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.8rem;
        }

        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-info { background: #dbeafe; color: #0c4a6e; }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                overflow: hidden;
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }

            .navbar-menu {
                gap: 1rem;
            }

            .navbar-brand {
                font-size: 1.2rem;
            }
        }

        /* Footer */
        .footer {
            background: #1f2937;
            color: #d1d5db;
            padding: 2rem;
            text-align: center;
            margin-top: 3rem;
        }

        /* Header */
        .page-header {
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-size: 2rem;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: var(--secondary);
        }

        /* Grid */
        .grid {
            display: grid;
            gap: 1.5rem;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        }

        .grid-4 {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }

        @media (max-width: 1024px) {
            .grid { grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); }
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 640px) {
            .grid { grid-template-columns: 1fr; }
            .grid-4 { grid-template-columns: 1fr; }
        }

        /* Product Image Standardization */
        
        /* Product Card Images (Grid View) */
        .product-card-image {
            width: 100%;
            height: 300px;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 8px;
        }

        .product-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Product Detail Images */
        .product-detail-image {
            width: 100%;
            height: 400px;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 10px;
        }

        .product-detail-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Product Table Thumbnail Images */
        .product-thumbnail {
            width: 50px;
            height: 50px;
            border-radius: 6px;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #f0f0f0;
        }

        .product-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Image placeholder styles */
        .product-card-image i,
        .product-detail-image i,
        .product-thumbnail i {
            color: #ccc;
        }

        /* Responsive adjustments for product images */
        @media (max-width: 768px) {
            .product-card-image {
                height: 250px;
            }
            
            .product-detail-image {
                height: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-content">
            <a href="/" class="navbar-brand">
                <i class="fas fa-store"></i> VERONIKA Fashion
            </a>
            
            @if(auth()->check())
                <div class="navbar-menu">
                    @if(auth()->user()->role === 'customer')
                        <a href="/shop"><i class="fas fa-shopping-bag"></i> Belanja</a>
                        <a href="/cart"><i class="fas fa-cart-shopping"></i> Keranjang</a>
                        <a href="/orders"><i class="fas fa-receipt"></i> Pesanan</a>
                    @endif
                </div>
                
                <div class="navbar-end">
                    <div class="user-info">
                        <span>{{ auth()->user()->name }}</span>
                        <div class="avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                    </div>
                    <a href="/logout" title="Logout" style="color: var(--danger); text-decoration: none;">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            @else
                <div class="navbar-end">
                    <a href="/login" class="btn btn-outline" style="padding: 0.5rem 1rem;">Login</a>
                    <a href="/register" class="btn btn-primary" style="padding: 0.5rem 1rem;">Daftar</a>
                </div>
            @endif
        </div>
    </div>

    <div class="main-wrapper">
        @if(auth()->check() && auth()->user()->role === 'admin')
            <div class="sidebar">
                <a href="/dashboard" @if(request()->path() === 'dashboard') class="active" @endif>
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
                <a href="/products" @if(str_contains(request()->path(), 'products')) class="active" @endif>
                    <i class="fas fa-box"></i> Produk
                </a>
                <a href="/categories" @if(str_contains(request()->path(), 'categories')) class="active" @endif>
                    <i class="fas fa-folder"></i> Kategori
                </a>
                <a href="/users" @if(str_contains(request()->path(), 'users')) class="active" @endif>
                    <i class="fas fa-users"></i> Pelanggan
                </a>
                <a href="/transactions" @if(str_contains(request()->path(), 'transactions')) class="active" @endif>
                    <i class="fas fa-receipt"></i> Transaksi
                </a>
                <a href="/admin/team" @if(str_contains(request()->path(), 'admin/team')) class="active" @endif>
                    <i class="fas fa-users"></i> Tim Produksi
                </a>
                <hr>
                <a href="/profile" @if(str_contains(request()->path(), 'profile')) class="active" @endif>
                    <i class="fas fa-user-circle"></i> Profil
                </a>
            </div>
            <div class="main-content">
                @yield('content')
            </div>
        @else
            <div class="main-content-full">
                @yield('content')
            </div>
        @endif
    </div>

    @include('components.footer')

    <script>
        // Auto close alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.3s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);
    </script>
</body>
</html>
