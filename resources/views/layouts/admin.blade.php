<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản trị') - Pet Shop Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #FF6B9D;      /* Hồng Pet Shop */
            --primary-dark: #FF4081;       /* Hồng đậm */
            --primary-light: #FFE5EC;      /* Hồng nhạt */
            --sidebar-bg: #FFFFFF;         /* Trắng */
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 80px;
            --topbar-height: 60px;
            --text-primary: #333333;
            --text-secondary: #666666;
            --border-color: #FFE5E5;
            --hover-bg: #FFF8F3;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #FFF8F3 0%, #FFE5EC 100%);
            min-height: 100vh;
        }

        /* Topbar */
        .topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--topbar-height);
            background: white;
            box-shadow: 0 2px 10px rgba(255, 107, 157, 0.1);
            z-index: 1000;
            display: flex;
            align-items: center;
            padding: 0 20px;
        }

        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
            transition: all 0.3s;
        }

        .topbar-brand:hover {
            color: var(--primary-dark);
        }

        .topbar-brand i {
            font-size: 1.8rem;
        }

        .sidebar-toggle {
            background: var(--primary-light);
            border: none;
            color: var(--primary-dark);
            width: 40px;
            height: 40px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            margin-left: auto;
            margin-right: 20px;
        }

        .sidebar-toggle:hover {
            background: var(--primary-color);
            color: white;
            transform: scale(1.05);
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 15px;
            border-radius: 10px;
            background: var(--primary-light);
            color: var(--text-primary);
            transition: all 0.3s;
        }
        
        .topbar-user:hover {
            background: var(--primary-color);
            color: white;
        }
        
        .topbar-user:hover i {
            color: white !important;
        }

        .topbar-user img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            border: 2px solid var(--primary-color);
        }
        
        /* Dropdown Menu Styles */
        .dropdown-item {
            transition: all 0.3s;
        }
        
        .dropdown-item:hover {
            background: var(--hover-bg) !important;
            color: var(--primary-dark) !important;
            transform: translateX(5px);
        }
        
        .dropdown-item.text-danger:hover {
            background: #FFE5E5 !important;
            color: #E74C3C !important;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: var(--topbar-height);
            left: 0;
            width: var(--sidebar-width);
            height: calc(100vh - var(--topbar-height));
            background: var(--sidebar-bg);
            box-shadow: 2px 0 10px rgba(255, 107, 157, 0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 999;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: var(--primary-light);
            border-radius: 10px;
        }

        .sidebar-nav {
            padding: 20px 10px;
        }

        .nav-section {
            margin-bottom: 25px;
        }

        .nav-section-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            color: var(--text-secondary);
            font-weight: 600;
            padding: 0 20px;
            margin-bottom: 10px;
            letter-spacing: 1px;
            transition: opacity 0.3s;
        }

        .sidebar.collapsed .nav-section-title {
            opacity: 0;
            height: 0;
            margin: 0;
            padding: 0;
        }

        .nav-item {
            margin-bottom: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--text-primary);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s;
            position: relative;
            white-space: nowrap;
        }

        .nav-link:hover {
            background: var(--hover-bg);
            color: var(--primary-dark);
            transform: translateX(5px);
        }

        .nav-link.active {
            background: linear-gradient(90deg, var(--primary-color), var(--primary-light));
            color: white;
            box-shadow: 0 4px 10px rgba(135, 206, 235, 0.3);
        }

        .nav-link i {
            font-size: 1.2rem;
            width: 24px;
            margin-right: 15px;
            text-align: center;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 12px;
        }

        .sidebar.collapsed .nav-link i {
            margin-right: 0;
        }

        .nav-link-text {
            transition: opacity 0.3s;
        }

        .sidebar.collapsed .nav-link-text {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }

        .nav-badge {
            margin-left: auto;
            background: #E74C3C;
            color: white;
            font-size: 0.7rem;
            padding: 2px 8px;
            border-radius: 20px;
            font-weight: 600;
        }

        .sidebar.collapsed .nav-badge {
            display: none;
        }

        /* Submenu */
        .nav-submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            padding-left: 20px;
        }

        .nav-submenu.show {
            max-height: 500px;
        }

        .sidebar.collapsed .nav-submenu {
            display: none;
        }

        .nav-submenu .nav-link {
            font-size: 0.9rem;
            padding: 8px 20px;
        }

        .nav-link.has-submenu::after {
            content: '\f107';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            margin-left: auto;
            transition: transform 0.3s;
        }

        .nav-link.has-submenu.active::after {
            transform: rotate(180deg);
        }

        .sidebar.collapsed .nav-link.has-submenu::after {
            display: none;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 30px;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-height: calc(100vh - var(--topbar-height));
        }

        .main-content.sidebar-collapsed {
            margin-left: var(--sidebar-collapsed-width);
        }

        .page-header {
            background: white;
            padding: 25px 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(255, 107, 157, 0.1);
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }

        .page-breadcrumb {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .content-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(255, 107, 157, 0.1);
            margin-bottom: 25px;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(255, 107, 157, 0.1);
            border-left: 4px solid var(--primary-color);
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(255, 107, 157, 0.2);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: var(--primary-light);
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-top: 5px;
        }

        /* Buttons */
        .btn-primary {
            background: var(--primary-color);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
        }

        /* Ensure select and option are readable across admin pages */
        select, select option {
            color: #000 !important;
            background-color: #fff !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .topbar-brand span {
                display: none;
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .content-card {
            animation: fadeIn 0.5s ease;
        }
    </style>

    @stack('styles')
    
    <style>
        /* Scroll ngang cho bảng có xem chi tiết */
        .table-scrollable {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .table-scrollable table {
            min-width: 100%;
            white-space: nowrap;
        }
        
        /* Text truncate cho các cột dài */
        .table-scrollable .text-truncate-cell {
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        /* Đảm bảo các cột có width tối thiểu */
        .table-scrollable th,
        .table-scrollable td {
            min-width: 100px;
        }
        
        /* Scrollbar styling */
        .table-scrollable::-webkit-scrollbar {
            height: 8px;
        }
        
        .table-scrollable::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        
        .table-scrollable::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        
        .table-scrollable::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
        
        /* Copy button styling */
        .copy-btn {
            cursor: pointer;
            padding: 2px 6px;
            margin-left: 5px;
            color: #6c757d;
            transition: color 0.2s;
        }
        
        .copy-btn:hover {
            color: var(--primary-color);
        }
        
        .copy-btn.copied {
            color: #28a745;
        }
    </style>
</head>
<body>
    <!-- Topbar -->
    <div class="topbar">
        <a href="{{ route('layouts.admin') }}" class="topbar-brand">
            <i class="fas fa-paw"></i>
            <span>PetShop Admin</span>
        </a>

        <button class="sidebar-toggle" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>

        <div class="topbar-actions">
            <a href="{{ route('home') }}" class="btn btn-sm" style="background: var(--primary-light); color: var(--primary-dark); border-radius: 8px;">
                <i class="fas fa-home"></i> Trang chủ
            </a>
            
            <!-- Admin Dropdown -->
            <div class="dropdown">
                <button class="topbar-user dropdown-toggle" type="button" id="adminDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="border: none; cursor: pointer;">
                    <i class="fas fa-user-circle" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                    <span>{{ Auth::user()->nhanvien->HoTen ?? Auth::user()->Email ?? 'Admin' }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown" style="border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.15); border: none; min-width: 220px; padding: 10px;">
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.profile') }}" style="padding: 12px 15px; border-radius: 8px; transition: all 0.3s;">
                            <i class="fas fa-user-cog me-2" style="color: var(--primary-color);"></i>Thông tin tài khoản
                        </a>
                    </li>
                    @if(Auth::user()->phanquyen?->VaiTroID != 2 && Auth::user()->phanquyen?->VaiTroID != 3)
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.change-password') }}" style="padding: 12px 15px; border-radius: 8px; transition: all 0.3s;">
                            <i class="fas fa-key me-2" style="color: var(--primary-color);"></i>Đổi mật khẩu
                        </a>
                    </li>
                    @endif
                    <li><hr class="dropdown-divider" style="margin: 10px 0;"></li>
                    <li>
                        <form method="POST" action="{{ route('admin.logout') }}" style="margin: 0;">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger" style="padding: 12px 15px; border: none; background: none; cursor: pointer; width: 100%; text-align: left; border-radius: 8px; transition: all 0.3s;">
                                <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <nav class="sidebar-nav">
            <!-- Dashboard -->
            <div class="nav-section">
                <div class="nav-section-title">Tổng quan</div>
                <div class="nav-item">
                    <a href="{{ route('layouts.admin') }}" class="nav-link {{ request()->routeIs('layouts.admin') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i>
                        <span class="nav-link-text">Dashboard</span>
                    </a>
                </div>
            </div>

            <!-- Quản lý sản phẩm & dịch vụ -->
            <div class="nav-section">
                <div class="nav-section-title">Sản phẩm & Dịch vụ</div>
                <div class="nav-item">
                    <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="fas fa-th-large"></i>
                        <span class="nav-link-text">Danh mục</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <i class="fas fa-box"></i>
                        <span class="nav-link-text">Sản phẩm</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.inventories.index') }}" class="nav-link {{ request()->routeIs('admin.inventories.*') ? 'active' : '' }}">
                        <i class="fas fa-warehouse"></i>
                        <span class="nav-link-text">Tồn kho</span>
                    </a>
                </div>
            </div>

            <!-- Vaccine -->
            <div class="nav-section">
                <div class="nav-section-title">Y tế</div>
                <div class="nav-item">
                    <a href="#" class="nav-link has-submenu" onclick="toggleSubmenu(event, 'vaccine-submenu')">
                        <i class="fas fa-syringe"></i>
                        <span class="nav-link-text">Vaccine</span>
                    </a>
                    <div class="nav-submenu" id="vaccine-submenu">
                        <a href="{{ route('admin.vaccines.index') }}" class="nav-link">
                            <i class="fas fa-list"></i>
                            <span class="nav-link-text">Danh sách vaccine</span>
                        </a>
                        <a href="{{ route('admin.vaccines.expiring') }}" class="nav-link">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span class="nav-link-text">Sắp hết hạn</span>
                            <span class="nav-badge">!</span>
                        </a>
                        <a href="{{ route('admin.vaccines.expired') }}" class="nav-link">
                            <i class="fas fa-times-circle"></i>
                            <span class="nav-link-text">Đã hết hạn</span>
                        </a>
                    </div>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.vaccination-schedules.index') }}" class="nav-link {{ request()->routeIs('admin.vaccination-schedules.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt"></i>
                        <span class="nav-link-text">Lịch tiêm phòng</span>
                    </a>
                </div>
            </div>

            <!-- Khách hàng & Thú cưng -->
            <div class="nav-section">
                <div class="nav-section-title">Khách hàng</div>
                <div class="nav-item">
                    <a href="{{ route('admin.customers.index') }}" class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span class="nav-link-text">Khách hàng</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.pets.index') }}" class="nav-link {{ request()->routeIs('admin.pets.*') ? 'active' : '' }}">
                        <i class="fas fa-dog"></i>
                        <span class="nav-link-text">Thú cưng</span>
                    </a>
                </div>
                @if(Auth::user()->phanquyen?->VaiTroID != 3)
                <div class="nav-item">
                    <a href="{{ route('admin.medical-records.index') }}" class="nav-link {{ request()->routeIs('admin.medical-records.*') ? 'active' : '' }}">
                        <i class="fas fa-notes-medical"></i>
                        <span class="nav-link-text">Hồ sơ Sức khỏe</span>
                    </a>
                </div>
                @endif
                <div class="nav-item">
                    <a href="{{ route('admin.appointments.index') }}" class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check"></i>
                        <span class="nav-link-text">Đặt lịch khám</span>
                    </a>
                </div>
            </div>

            <!-- Đơn hàng -->
            <div class="nav-section">
                <div class="nav-section-title">Bán hàng</div>
                <div class="nav-item">
                    <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="nav-link-text">Đơn hàng</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.promotions.index') }}" class="nav-link {{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i>
                        <span class="nav-link-text">Khuyến mãi</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.reviews.index') }}" class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                        <i class="fas fa-star"></i>
                        <span class="nav-link-text">Đánh giá</span>
                    </a>
                </div>
            </div>

            <!-- Báo cáo & Thống kê -->
            <div class="nav-section">
                <div class="nav-section-title">Tài chính</div>
                <div class="nav-item">
                    <a href="{{ route('admin.expenses.index') }}" class="nav-link {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}">
                        <i class="fas fa-money-bill-wave"></i>
                        <span class="nav-link-text">Chi phí</span>
                    </a>
                </div>
                @if(Auth::user()->phanquyen?->VaiTroID == 1)
                <div class="nav-item">
                    <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i>
                        <span class="nav-link-text">Báo cáo</span>
                    </a>
                </div>
                @endif
            </div>

            @if(Auth::user()->phanquyen?->VaiTroID == 1)
            <!-- Hệ thống (Admin only) -->
            <div class="nav-section">
                <div class="nav-section-title">Hệ thống</div>
                <div class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="fas fa-user-cog"></i>
                        <span class="nav-link-text">Người dùng</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <i class="fas fa-cog"></i>
                        <span class="nav-link-text">Cài đặt</span>
                    </a>
                </div>
            </div>
            @endif
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 10px; border-left: 4px solid #27AE60;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 10px; border-left: 4px solid #E74C3C;">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Toggle Sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('sidebar-collapsed');
            
            // Save state
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        }

        // Toggle Submenu
        function toggleSubmenu(event, submenuId) {
            event.preventDefault();
            const submenu = document.getElementById(submenuId);
            const link = event.currentTarget;
            
            submenu.classList.toggle('show');
            link.classList.toggle('active');
        }

        // Restore sidebar state and preserve scroll positions between admin page navigations
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (sidebarCollapsed) {
                document.getElementById('sidebar').classList.add('collapsed');
                document.getElementById('mainContent').classList.add('sidebar-collapsed');
            }

            // Auto-expand active submenu
            const activeSubmenuLink = document.querySelector('.nav-submenu .nav-link.active');
            if (activeSubmenuLink) {
                const submenu = activeSubmenuLink.closest('.nav-submenu');
                const parentLink = submenu.previousElementSibling;
                submenu.classList.add('show');
                parentLink.classList.add('active');
            }

            // Restore previously saved scroll positions (if any)
            try {
                const mainScroll = sessionStorage.getItem('admin_main_scroll');
                if (mainScroll !== null) {
                    window.scrollTo(0, parseInt(mainScroll, 10) || 0);
                    // keep it for future navigations until explicitly cleared
                }

                const sidebarEl = document.getElementById('sidebar');
                const sidebarScroll = sessionStorage.getItem('admin_sidebar_scroll');
                if (sidebarEl && sidebarScroll !== null) {
                    sidebarEl.scrollTop = parseInt(sidebarScroll, 10) || 0;
                }
            } catch (e) {
                // ignore storage errors
                console.warn('Could not restore admin scroll positions', e);
            }

            // Save scroll positions when clicking sidebar links so next page can restore
            document.querySelectorAll('#sidebar a.nav-link, #sidebar .nav-submenu a.nav-link').forEach(link => {
                link.addEventListener('click', function() {
                    try {
                        sessionStorage.setItem('admin_main_scroll', String(window.scrollY || window.pageYOffset || 0));
                        const sb = document.getElementById('sidebar');
                        sessionStorage.setItem('admin_sidebar_scroll', String(sb ? sb.scrollTop : 0));
                    } catch (e) {
                        // ignore
                    }
                });
            });
        });

        // Mobile sidebar toggle
        if (window.innerWidth <= 768) {
            document.querySelector('.sidebar-toggle').addEventListener('click', function() {
                document.getElementById('sidebar').classList.toggle('show');
            });
        }
    </script>

    <!-- SweetAlert2 (used across admin pages) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @stack('scripts')
</body>
</html>
