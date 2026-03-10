<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pet Shop - Chăm sóc thú cưng chuyên nghiệp</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Font Setup */
        body {
            font-family: 'Nunito', sans-serif;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Quicksand', sans-serif;
        }
        
        /* Color Variables */
        :root {
            --primary-color: #FF6B9D;
            --secondary-color: #FFA07A;
            --accent-color: #87CEEB;
            --success-color: #90EE90;
            --warning-color: #FFD700;
            --text-dark: #2C3E50;
            --text-light: #7F8C8D;
            --bg-light: #FFF8F3;
        }
        
        /* Main Navbar Styling */
        .navbar-custom {
            background: #fff;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            padding: 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .navbar-custom.scrolled {
            box-shadow: 0 4px 30px rgba(0,0,0,0.15);
        }
        
        .navbar-custom .navbar-brand {
            font-family: 'Quicksand', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color) !important;
            letter-spacing: 0.5px;
            padding: 1rem 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .navbar-custom .navbar-brand i {
            font-size: 2rem;
            color: var(--primary-color);
        }
        
        /* Secondary Navbar */
        .navbar-secondary {
            background: var(--primary-color);
            border-top: 1px solid rgba(255,255,255,0.1);
            padding: 0;
        }
        
        .navbar-secondary .nav-link {
            color: white !important;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 15px 20px !important;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .navbar-secondary .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: white;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .navbar-secondary .nav-link:hover::after,
        .navbar-secondary .nav-link.active::after {
            width: 80%;
        }
        
        .navbar-secondary .nav-link:hover {
            background: rgba(255,255,255,0.15);
        }
        
        .navbar-secondary .nav-link.active {
            background: rgba(255,255,255,0.2);
            font-weight: 700;
        }
        
        /* Search Bar */
        .search-bar {
            position: relative;
            max-width: 650px;
            width: 100%;
        }
        
        .search-bar input {
            border: 2px solid #e0e0e0;
            border-radius: 30px;
            padding: 12px 50px 12px 20px;
            font-size: 0.95rem;
            transition: all 0.3s;
            width: 100%;
        }
        
        .search-bar input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(255, 107, 157, 0.1);
        }
        
        .search-bar button {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: var(--primary-color);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            transition: all 0.3s;
        }
        
        .search-bar button:hover {
            background: #FF4081;
            transform: translateY(-50%) scale(1.1);
            box-shadow: 0 4px 12px rgba(255, 107, 157, 0.4);
        }
        
        /* Search Autocomplete Dropdown */
        .search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
            max-height: 400px;
            overflow-y: auto;
            z-index: 1000;
            margin-top: 8px;
            display: none;
        }
        
        .search-results.show {
            display: block;
        }
        
        .search-result-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-bottom: 1px solid #f5f5f5;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            color: inherit;
        }
        
        .search-result-item:last-child {
            border-bottom: none;
        }
        
        .search-result-item:hover {
            background: var(--bg-light);
        }
        
        .search-result-image {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 10px;
            margin-right: 12px;
            flex-shrink: 0;
        }
        
        .search-result-info {
            flex: 1;
            min-width: 0;
        }
        
        .search-result-name {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--text-dark);
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .search-result-type {
            display: inline-block;
            background: var(--accent-color);
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .search-result-price {
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .price-original {
            text-decoration: line-through;
            color: var(--text-light);
            font-size: 0.85rem;
        }
        
        .price-final {
            color: var(--primary-color);
            font-weight: 700;
        }
        
        .search-no-results {
            padding: 30px;
            text-align: center;
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        .search-loading {
            padding: 20px;
            text-align: center;
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        /* Action Icons */
        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .action-icon {
            position: relative;
            color: var(--text-dark);
            font-size: 1.4rem;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .action-icon:hover {
            color: var(--primary-color);
            transform: scale(1.1);
        }
        
        .navbar-custom .dropdown-menu {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.12);
            margin-top: 15px;
            padding: 12px;
            min-width: 220px;
        }
        
        .navbar-custom .dropdown-item {
            padding: 12px 18px;
            transition: all 0.3s ease;
            border-radius: 10px;
            margin: 3px 0;
            font-size: 0.95rem;
            color: var(--text-dark);
        }
        
        .navbar-custom .dropdown-item:hover {
            background: var(--primary-color);
            color: white;
            transform: translateX(5px);
        }
        
        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-right: 10px;
            font-size: 0.9rem;
        }

        .action-icon, .action-icon * {
            text-decoration: none !important;
            color: inherit;
        }

        /* Mobile Sidebar */
        .mobile-sidebar {
            position: fixed;
            top: 0;
            left: -300px;
            width: 300px;
            height: 100vh;
            background: #fff;
            box-shadow: 2px 0 20px rgba(0,0,0,0.1);
            z-index: 1050;
            transition: left 0.3s ease;
            overflow-y: auto;
        }

        .mobile-sidebar.active {
            left: 0;
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1040;
            display: none;
            transition: opacity 0.3s ease;
        }

        .sidebar-overlay.active {
            display: block;
        }

        .sidebar-header {
            padding: 20px;
            background: var(--primary-color);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .sidebar-header h5 {
            font-family: 'Quicksand', sans-serif;
            margin: 0;
            font-weight: 700;
        }

        .sidebar-header .btn-close {
            filter: brightness(0) invert(1);
            opacity: 1;
        }

        .sidebar-content {
            padding: 0;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu > li {
            border-bottom: 1px solid #f0f0f0;
        }

        .sidebar-menu > li > a {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: #333;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .sidebar-menu > li > a:hover,
        .sidebar-menu > li > a.active {
            background: var(--primary-color);
            color: white;
        }

        .sidebar-menu > li > a i {
            margin-right: 12px;
            width: 20px;
        }

        /* Mobile Search Bar */
        .mobile-search-bar {
            background: white;
            border-bottom: 2px solid var(--primary-color);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            width: 100%;
            z-index: 999;
            padding: 15px 0;
        }
        
        .mobile-search-bar.show {
            display: block !important;
            animation: slideDown 0.3s ease-out;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .mobile-search-bar .search-bar {
            margin: 0 !important;
        }
        
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #FF4757;
            color: white;
            border-radius: 50%;
            min-width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0 6px;
            box-shadow: 0 2px 8px rgba(255, 71, 87, 0.4);
        }
        
        /* Footer Styling */
        .footer-custom {
            background: var(--text-dark);
            color: #e0e0e0;
            padding: 70px 0 25px 0;
            margin-top: 100px;
            border-top: 4px solid var(--primary-color);
        }
        
        .footer-title {
            font-family: 'Quicksand', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 15px;
            color: #fff;
        }
        
        .footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--primary-color);
            border-radius: 2px;
        }
        
        .footer-custom p, .footer-custom li {
            color: rgba(255,255,255,0.7);
            line-height: 1.8;
        }
        
        .footer-custom a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .footer-custom a:hover {
            color: white;
            transform: translateX(5px);
        }
        
        .social-links a {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background: var(--primary-color);
            transform: translateY(-5px);
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 40px;
            padding-top: 20px;
            text-align: center;
            color: rgba(255,255,255,0.5);
        }
        
        .contact-info {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .contact-info i {
            width: 42px;
            height: 42px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
        }
        
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
            max-width: 100vw;
        }
        
        main {
            flex: 1;
            overflow-x: hidden;
            width: 100%;
        }
        
        html {
            overflow-x: hidden;
        }
        
        /* Mobile Responsive */
        @media (max-width: 991px) {
            /* Desktop search bar is hidden by d-none d-lg-block classes */
            
            .mobile-search-bar .search-bar {
                display: block !important;
                width: 100% !important;
            }
            
            .mobile-search-bar .search-bar input {
                display: block !important;
                width: 100% !important;
                opacity: 1 !important;
                visibility: visible !important;
            }
            
            .mobile-search-bar .search-bar button {
                display: block !important;
                opacity: 1 !important;
                visibility: visible !important;
            }
            
            .navbar-actions .dropdown {
                display: none;
            }
            
            .navbar-secondary {
                display: none !important;
            }
            
            .footer-custom .col-lg-4,
            .footer-custom .col-lg-2,
            .footer-custom .col-lg-3,
            .footer-custom .col-md-6 {
                text-align: center !important;
            }
            
            .footer-title::after {
                left: 50% !important;
                transform: translateX(-50%);
            }
            
            .social-links {
                justify-content: center;
            }
            
            .contact-info {
                justify-content: center;
                text-align: left;
            }
        }
    </style>
</head>

<body>
    <!-- Loading Overlay -->
    <div id="loading-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.9); z-index: 9999;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
            <div class="spinner-border" style="color: var(--primary-color);" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <!-- Mobile Sidebar Toggle -->
            <button class="btn d-lg-none" id="sidebarToggle" style="color: var(--primary-color); font-size: 1.5rem;">
                <i class="fas fa-bars"></i>
            </button>

            <a class="navbar-brand mx-auto mx-lg-0" href="{{ route('home') }}">
                <i class="fas fa-paw"></i>
                <span>Pet Shop</span>
            </a>

            <!-- Search Bar (Desktop) -->
            <div class="search-bar mx-auto d-none d-lg-block">
                <input type="text" id="search-input" placeholder="Tìm kiếm sản phẩm, dịch vụ cho thú cưng..." autocomplete="off">
                <button type="button">
                    <i class="fas fa-search"></i>
                </button>
                <div class="search-results" id="search-results">
                    <!-- Results populated by JavaScript -->
                </div>
            </div>

            <!-- Mobile Search Toggle -->
            <button class="btn d-lg-none" id="mobileSearchToggle" style="color: var(--primary-color); font-size: 1.3rem;">
                <i class="fas fa-search"></i>
            </button>

            <!-- User Actions -->
            <div class="navbar-actions d-none d-lg-flex">
                @guest
                <a href="{{ route('login') }}" class="btn" style="color: var(--text-dark); font-weight: 600;">
                    <i class="fas fa-sign-in-alt me-1"></i> Đăng nhập
                </a>
                <a href="{{ route('register') }}" class="btn" style="background: var(--primary-color); color: white; border-radius: 25px; font-weight: 600; padding: 10px 25px;">
                    <i class="fas fa-user-plus me-1"></i> Đăng ký
                </a>
                @else
                <div class="dropdown">
                    <a class="action-icon dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" style="text-decoration: none;">
                        <span class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->khachhang->HoTen ?? Auth::user()->Email, 0, 1)) }}
                        </span>
                        <span class="d-none d-xl-inline" style="color: var(--text-dark); font-weight: 600;">
                            {{ Str::limit(Auth::user()->khachhang->HoTen ?? Auth::user()->Email, 20) }}
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile') }}">
                                <i class="fas fa-user-cog me-2"></i> Thông tin tài khoản
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('change-password') }}">
                                <i class="fas fa-key me-2"></i> Đổi mật khẩu
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form id="logout-form" method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger" onclick="event.preventDefault(); confirmLogout();">
                                    <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @endguest
            </div>
        </div>
    </nav>

    <!-- Mobile Search Bar (Hidden by default) -->
    <div class="mobile-search-bar" id="mobileSearchBar" style="display: none; padding: 15px 0;">
        <div class="container">
            <div class="search-bar" style="max-width: 100%; margin: 0;">
                <input type="text" id="mobile-search-input" placeholder="Tìm kiếm sản phẩm, dịch vụ..." autocomplete="off">
                <button type="button">
                    <i class="fas fa-search"></i>
                </button>
                <div class="search-results" id="mobile-search-results">
                    <!-- Results populated by JavaScript -->
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Sidebar -->
    <div class="mobile-sidebar" id="mobileSidebar">
        <div class="sidebar-header">
            <h5><i class="fas fa-paw me-2"></i>Pet Shop</h5>
            <button type="button" class="btn-close" id="sidebarClose"></button>
        </div>
        <div class="sidebar-content">
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="fas fa-home"></i> Trang chủ
                    </a>
                </li>
                <li>
                    <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'active' : '' }}">
                        <i class="fas fa-heartbeat"></i> Dịch vụ
                    </a>
                </li>
                <li>
                    <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <i class="fas fa-gift"></i> Sản phẩm
                    </a>
                </li>
                @auth
                <li>
                    <a href="{{ route('pets.index') }}" class="{{ request()->routeIs('pets.*') ? 'active' : '' }}">
                        <i class="fas fa-dog"></i> Thú cưng của tôi
                    </a>
                </li>
                <li>
                    <a href="{{ route('cart') }}" class="{{ request()->routeIs('cart') ? 'active' : '' }}">
                        <i class="fas fa-shopping-cart"></i> Giỏ hàng
                        @php
                            $cartArr = session()->get('cart', []);
                            $cartCount = 0;
                            if ($cartArr && is_array($cartArr)) {
                                foreach ($cartArr as $c) {
                                    $cartCount += isset($c['SoLuong']) ? (int)$c['SoLuong'] : 0;
                                }
                            }
                        @endphp
                        @if($cartCount > 0)
                            <span class="badge bg-danger ms-auto">{{ $cartCount }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="{{ route('orders') }}" class="{{ request()->routeIs('orders') ? 'active' : '' }}">
                        <i class="fas fa-receipt"></i> Đơn hàng
                    </a>
                </li>
                <li>
                    <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check"></i> Đặt lịch khám
                    </a>
                </li>
                <li style="border-top: 2px solid #e9ecef; margin-top: 10px; padding-top: 10px;">
                    <a href="{{ route('profile') }}">
                        <i class="fas fa-user-cog"></i> Thông tin tài khoản
                    </a>
                </li>
                <li>
                    <a href="{{ route('change-password') }}">
                        <i class="fas fa-key"></i> Đổi mật khẩu
                    </a>
                </li>
                <li>
                    <a href="#" onclick="event.preventDefault(); confirmSidebarLogout();" class="text-danger">
                        <i class="fas fa-sign-out-alt"></i> Đăng xuất
                    </a>
                    <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
                @else
                <li>
                    <a href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt"></i> Đăng nhập
                    </a>
                </li>
                <li>
                    <a href="{{ route('register') }}">
                        <i class="fas fa-user-plus"></i> Đăng ký
                    </a>
                </li>
                @endauth
            </ul>
        </div>
    </div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Secondary Navbar (Desktop only) -->
    <nav class="navbar navbar-expand-lg navbar-secondary d-none d-lg-block">
        <div class="container">
            <div class="collapse navbar-collapse justify-content-center">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="fas fa-home me-1"></i> Trang chủ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">
                            <i class="fas fa-heartbeat me-1"></i> Dịch vụ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                            <i class="fas fa-gift me-1"></i> Sản phẩm
                        </a>
                    </li>
                    @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pets.*') ? 'active' : '' }}" href="{{ route('pets.index') }}">
                            <i class="fas fa-dog me-1"></i> Thú cưng
                        </a>
                    </li>
                    <li class="nav-item position-relative">
                        <a class="nav-link {{ request()->routeIs('cart') ? 'active' : '' }}" href="{{ route('cart') }}">
                            <i class="fas fa-shopping-cart me-1"></i> Giỏ hàng
                            @php
                                $cartArr = session()->get('cart', []);
                                $cartCount = 0;
                                if ($cartArr && is_array($cartArr)) {
                                    foreach ($cartArr as $c) {
                                        $cartCount += isset($c['SoLuong']) ? (int)$c['SoLuong'] : 0;
                                    }
                                }
                            @endphp
                            <span class="cart-badge" id="cart-count" @if($cartCount > 0) style="display: flex;" @else style="display: none;" @endif>{{ $cartCount }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('orders') ? 'active' : '' }}" href="{{ route('orders') }}">
                            <i class="fas fa-receipt me-1"></i> Đơn hàng
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('appointments.*') ? 'active' : '' }}" href="{{ route('appointments.index') }}">
                            <i class="fas fa-calendar-check me-1"></i> Đặt lịch khám
                        </a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    
    @php
        $isLoggedIn = auth()->check();
        $loginUrl = route('login');
    @endphp
    
    <div id="app-config" data-is-logged-in="{{ $isLoggedIn ? 'true' : 'false' }}" data-login-url="{{ $loginUrl }}" style="display:none;"></div>
    
    <script>
        // Expose auth state to client-side scripts
        const appConfig = document.getElementById('app-config');
        window.isLoggedIn = appConfig.getAttribute('data-is-logged-in') === 'true';
        window.loginUrl = appConfig.getAttribute('data-login-url');
        
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-custom');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Search autocomplete variables
        let searchTimeout = null;
        let currentSearchQuery = '';
        
        // Confirm logout
        function confirmLogout() {
            Swal.fire({
                title: 'Xác nhận đăng xuất',
                text: 'Bạn có chắc chắn muốn đăng xuất?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Đăng xuất',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        }

        function confirmSidebarLogout() {
            Swal.fire({
                title: 'Xác nhận đăng xuất',
                text: 'Bạn có chắc chắn muốn đăng xuất?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Đăng xuất',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('sidebar-logout-form').submit();
                }
            });
        }

        // Format currency
        function formatCurrency(amount) {
            return amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
        
        // Perform live search
        async function performLiveSearch(query, resultsContainerId) {
            if (query.length < 2) {
                document.getElementById(resultsContainerId).classList.remove('show');
                return;
            }

            currentSearchQuery = query;
            
            const resultsContainer = document.getElementById(resultsContainerId);
            resultsContainer.innerHTML = '<div class="search-loading"><i class="fas fa-spinner fa-spin"></i> Đang tìm kiếm...</div>';
            resultsContainer.classList.add('show');

            try {
                const response = await fetch(`/api/v1/live-search?q=${encodeURIComponent(query)}`);
                const data = await response.json();

                if (currentSearchQuery !== query) return;

                if (data.success && data.data.length > 0) {
                    let html = '';
                    data.data.forEach(item => {
                        html += `
                            <a href="${item.url}" class="search-result-item">
                                <img src="${item.image}" alt="${item.name}" class="search-result-image" onerror="this.src='/images/default-pet.jpg'">
                                <div class="search-result-info">
                                    <div class="search-result-name">${item.name}</div>
                                    <span class="search-result-type">${item.type_label}</span>
                                    <div class="search-result-price">
                                        ${item.has_discount ? `<span class="price-original">${formatCurrency(item.original_price)}đ</span>` : ''}
                                        <span class="price-final">${formatCurrency(item.final_price)}đ</span>
                                        ${item.has_discount ? `<span class="badge bg-danger" style="font-size: 0.7rem;">-${item.discount_percent}%</span>` : ''}
                                    </div>
                                </div>
                            </a>
                        `;
                    });
                    resultsContainer.innerHTML = html;
                } else {
                    resultsContainer.innerHTML = '<div class="search-no-results"><i class="fas fa-search fa-2x mb-2"></i><br>Không tìm thấy kết quả phù hợp</div>';
                }
            } catch (error) {
                console.error('Search error:', error);
                resultsContainer.innerHTML = '<div class="search-no-results">Có lỗi xảy ra khi tìm kiếm</div>';
            }
        }
        
        // Desktop search input listener
        const searchInput = document.getElementById('search-input');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value.trim();
                
                searchTimeout = setTimeout(() => {
                    performLiveSearch(query, 'search-results');
                }, 300);
            });

            searchInput.addEventListener('focus', function() {
                if (this.value.trim().length >= 2) {
                    document.getElementById('search-results').classList.add('show');
                }
            });

            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !document.getElementById('search-results').contains(e.target)) {
                    document.getElementById('search-results').classList.remove('show');
                }
            });
        }
        
        // Mobile search input listener
        const mobileSearchInput = document.getElementById('mobile-search-input');
        if (mobileSearchInput) {
            mobileSearchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value.trim();
                
                searchTimeout = setTimeout(() => {
                    performLiveSearch(query, 'mobile-search-results');
                }, 300);
            });

            mobileSearchInput.addEventListener('focus', function() {
                if (this.value.trim().length >= 2) {
                    document.getElementById('mobile-search-results').classList.add('show');
                }
            });

            document.addEventListener('click', function(e) {
                if (!mobileSearchInput.contains(e.target) && !document.getElementById('mobile-search-results').contains(e.target)) {
                    document.getElementById('mobile-search-results').classList.remove('show');
                }
            });
        }

        // Mobile Sidebar Toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarClose = document.getElementById('sidebarClose');
        const mobileSidebar = document.getElementById('mobileSidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function openSidebar() {
            mobileSidebar.classList.add('active');
            sidebarOverlay.classList.add('active');
        }

        function closeSidebar() {
            mobileSidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        }

        sidebarToggle?.addEventListener('click', openSidebar);
        sidebarClose?.addEventListener('click', closeSidebar);
        sidebarOverlay?.addEventListener('click', closeSidebar);

        // Mobile Search Toggle
        const mobileSearchToggle = document.getElementById('mobileSearchToggle');
        const mobileSearchBar = document.getElementById('mobileSearchBar');

        if (mobileSearchToggle && mobileSearchBar) {
            mobileSearchToggle.addEventListener('click', function(e) {
                e.preventDefault();
                
                if (mobileSearchBar.style.display === 'none' || !mobileSearchBar.style.display) {
                    mobileSearchBar.style.display = 'block';
                    mobileSearchBar.classList.add('show');
                    
                    setTimeout(() => {
                        mobileSearchBar.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                        const mobileInput = document.getElementById('mobile-search-input');
                        if (mobileInput) {
                            mobileInput.focus();
                        }
                    }, 100);
                } else {
                    mobileSearchBar.style.display = 'none';
                    mobileSearchBar.classList.remove('show');
                }
            });
        }
    </script>

    <main class="py-4">
        @yield('content')
    </main>

    <footer class="footer-custom">
        <div class="container">
            <div class="row">
                <!-- About Section -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="footer-title">
                        <i class="fas fa-paw me-2"></i> Pet Shop
                    </h5>
                    <p>
                        Chúng tôi cung cấp dịch vụ chăm sóc thú cưng chuyên nghiệp với đội ngũ 
                        bác sĩ thú y giàu kinh nghiệm và trang thiết bị hiện đại.
                    </p>
                    <div class="social-links mt-3">
                        <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="footer-title">Liên kết</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('home') }}"><i class="fas fa-chevron-right me-2"></i>Trang chủ</a></li>
                        <li class="mb-2"><a href="#services"><i class="fas fa-chevron-right me-2"></i>Dịch vụ</a></li>
                        <li class="mb-2"><a href="#products"><i class="fas fa-chevron-right me-2"></i>Sản phẩm</a></li>
                        <li class="mb-2"><a href="{{ route('about') }}"><i class="fas fa-chevron-right me-2"></i>Về chúng tôi</a></li>
                        <li class="mb-2"><a href="{{ route('contact') }}"><i class="fas fa-chevron-right me-2"></i>Liên hệ</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">Dịch vụ</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#"><i class="fas fa-heartbeat me-2"></i>Khám sức khỏe</a></li>
                        <li class="mb-2"><a href="#"><i class="fas fa-syringe me-2"></i>Tiêm phòng vaccine</a></li>
                        <li class="mb-2"><a href="#"><i class="fas fa-cut me-2"></i>Spa & Grooming</a></li>
                        <li class="mb-2"><a href="#"><i class="fas fa-hotel me-2"></i>Khách sạn thú cưng</a></li>
                        <li class="mb-2"><a href="#"><i class="fas fa-stethoscope me-2"></i>Điều trị chuyên sâu</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">Liên hệ</h5>
                    <div class="contact-info">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Địa chỉ:</strong><br>
                            140 Lê Trọng Tấn, Phường Tây Thạnh, TP.HCM
                        </div>
                    </div>
                    <div class="contact-info">
                        <i class="fas fa-phone-alt"></i>
                        <div>
                            <strong>Hotline:</strong><br>
                            (84)1234-5678
                        </div>
                    </div>
                    <div class="contact-info">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <strong>Email:</strong><br>
                            info@petshop.com
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p class="mb-0">
                    &copy; {{ date('Y') }} Pet Shop. All rights reserved. 
                    <span class="mx-2">|</span> 
                    Made with <i class="fas fa-heart text-danger"></i> for pets
                </p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Kiểm tra trạng thái đăng nhập
        async function validateAuth() {
            console.log('Validating auth...');
            const token = localStorage.getItem('token');
            const isLoggedIn = localStorage.getItem('isLoggedIn');

            if (!token || !isLoggedIn) {
                console.log('No token or not logged in');
                return false;
            }

            try {
                const response = await fetch('/api/profile', {
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }
                });

                if (!response.ok) {
                    throw new Error('Invalid token');
                }

                // Cập nhật thông tin user từ response mới nhất
                const data = await response.json();
                localStorage.setItem('user', JSON.stringify(data.user));
                return true;
            } catch (error) {
                console.error('Auth validation failed:', error);
                localStorage.removeItem('token');
                localStorage.removeItem('user');
                localStorage.removeItem('isLoggedIn');
                return false;
            }
        }

        // Thêm token vào header cho mọi request API và gửi cookie (credentials)
        // Intercept fetch để tự động thêm credentials cho API calls
        let originalFetch = window.fetch;
        window.fetch = async function(url, options = {}) {
            options = options || {};
            if (typeof url === 'string' && url.startsWith('/api/')) {
                console.log('Fetching API:', url);
                // Luôn yêu cầu gửi cookie để sử dụng session-based auth
                options.credentials = options.credentials || 'include';
                const token = localStorage.getItem('token');
                if (token) {
                    options.headers = {
                        ...options.headers,
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    };
                    console.log('Added auth headers and credentials');
                }
            }
            return originalFetch(url, options);
        };

        // Kiểm tra trạng thái đăng nhập qua API (chỉ cho API-based auth)
        async function checkAuthStatus() {
            const token = localStorage.getItem('token');
            const isLoggedIn = localStorage.getItem('isLoggedIn');

            // Nếu không có token, không cần check
            if (!token || !isLoggedIn) {
                return false;
            }

            try {
                console.log('Checking API auth status...');
                const response = await fetch('/api/auth/profile', {
                    credentials: 'include',
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`,
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                console.log('Profile API response:', response.status);

                if (response.status === 401) {
                    console.warn('Token expired or invalid (401)');
                    // Clear localStorage
                    localStorage.removeItem('token');
                    localStorage.removeItem('user');
                    localStorage.removeItem('isLoggedIn');
                    
                    // Redirect to login if on protected page
                    const currentPath = window.location.pathname;
                    const authRequiredPaths = ['/pets', '/cart', '/orders', '/profile'];
                    if (authRequiredPaths.some(path => currentPath.startsWith(path))) {
                        localStorage.setItem('redirectUrl', currentPath);
                        window.location.href = '/login';
                    }
                    return false;
                }

                if (response.status !== 200) {
                    console.error('Server error:', response.status, response.statusText);
                    return false;
                }

                const data = await response.json();
                localStorage.setItem('user', JSON.stringify(data.user));
                window.showLoggedInUI(data.user);
                return true;
            } catch (error) {
                console.error('Error fetching profile:', error);
                return false;
            }
        }

        // Chỉ check auth status nếu user sử dụng API-based login
        if (localStorage.getItem('token')) {
            checkAuthStatus();
        }

        // Function to update cart count
        window.updateCartCount = async function() {
            try {
                const response = await fetch('/api/v1/cart/count', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    credentials: 'same-origin'
                });
                
                const data = await response.json();
                const cartBadge = document.getElementById('cart-count');
                
                if (data.count > 0) {
                    if (cartBadge) {
                        cartBadge.textContent = data.count;
                        cartBadge.style.display = 'flex';
                    } else {
                        // Create badge if it doesn't exist
                        const cartLink = document.querySelector('a[href="{{ route("cart") }}"]');
                        if (cartLink) {
                            const badge = document.createElement('span');
                            badge.className = 'cart-badge';
                            badge.id = 'cart-count';
                            badge.textContent = data.count;
                            badge.style.display = 'flex';
                            cartLink.appendChild(badge);
                        }
                    }
                } else {
                    if (cartBadge) {
                        cartBadge.style.display = 'none';
                    }
                }
            } catch (error) {
                console.error('Error updating cart count:', error);
            }
        };

        // Update cart count on page load
        if (document.querySelector('a[href="{{ route("cart") }}"]')) {
            updateCartCount();
        }
    </script>

    <!-- SweetAlert2 CDN (required for modals) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- API Utilities (required for API calls) -->
    <script src="{{ asset('js/api-utils.js') }}"></script>

    @stack('scripts')
</body>

</html>