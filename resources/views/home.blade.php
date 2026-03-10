@extends('layouts.app')

@section('content')
<style>
    /* Hero Section Styling */
    .hero-section {
        background: linear-gradient(135deg, #FFE5EC 0%, #FFF8F3 100%);
        color: #2C3E50;
        padding: 80px 0;
        margin-bottom: 50px;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
        border: 2px solid #FFD4E5;
    }
    
    .hero-section::before {
        content: '\f1b0';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        font-size: 200px;
        top: -50px;
        right: -30px;
        opacity: 0.1;
        transform: rotate(-15deg);
    }
    
    .hero-content {
        position: relative;
        z-index: 1;
    }
    
    .hero-title {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 20px;
        color: #FF6B9D;
        text-shadow: none;
    }
    
    .hero-subtitle {
        font-size: 1.2rem;
        margin-bottom: 30px;
        color: #7F8C8D;
        line-height: 1.8;
    }
    
    .hero-btn {
        padding: 14px 35px;
        font-size: 1rem;
        border-radius: 30px;
        background: #FF6B9D;
        color: white;
        border: none;
        box-shadow: 0 4px 15px rgba(255, 107, 157, 0.3);
        transition: all 0.3s ease;
        font-weight: 600;
    }
    
    .hero-btn:hover {
        background: #FF4081;
        box-shadow: 0 6px 20px rgba(255, 107, 157, 0.4);
        transform: translateY(-2px);
        color: white;
    }
    
    /* Section Headers */
    .section-header {
        position: relative;
        margin-bottom: 40px;
        text-align: center;
    }
    
    .section-title {
        font-size: 2.2rem;
        font-weight: 700;
        color: #2C3E50;
        margin-bottom: 12px;
    }
    
    .section-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: #FF6B9D;
        margin: 15px auto;
        border-radius: 2px;
    }
    
    /* Card Styling */
    .service-card, .product-card, .category-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        height: 100%;
        background: white;
    }
    
    .service-card:hover, .product-card:hover, .category-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 25px rgba(255, 107, 157, 0.2);
    }
    
    .card-img-top {
        height: 240px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .service-card:hover .card-img-top,
    .product-card:hover .card-img-top {
        transform: scale(1.05);
    }
    
    .card-body {
        padding: 20px;
    }
    
    .card-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #2C3E50;
        margin-bottom: 12px;
    }
    
    .card-text {
        color: #7F8C8D;
        line-height: 1.6;
        font-size: 0.95rem;
    }
    
    /* Price Badge */
    .price-badge {
        font-size: 1.3rem;
        font-weight: 700;
        color: #FF6B9D;
        display: inline-block;
    }
    
    /* Buttons */
    .btn-detail {
        border-radius: 20px;
        padding: 8px 22px;
        font-weight: 600;
        border: 2px solid #FF6B9D;
        color: #FF6B9D;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }
    
    .btn-detail:hover {
        background: #FF6B9D;
        color: white;
        transform: translateY(-2px);
    }
    
    .btn-cart {
        border-radius: 20px;
        padding: 10px 22px;
        font-weight: 600;
        background: #FF6B9D;
        border: none;
        color: white;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }
    
    .btn-cart:hover {
        background: #FF4081;
        box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);
        transform: translateY(-2px);
    }
    
    /* Category Cards */
    .category-card {
        background: #FFE5EC;
        color: #2C3E50;
        text-align: center;
        padding: 35px 20px;
        border: 2px solid #FFD4E5;
    }
    
    .category-card:nth-child(2) {
        background: #E3F2FD;
        border-color: #BBDEFB;
    }
    
    .category-card:nth-child(3) {
        background: #E8F5E9;
        border-color: #C8E6C9;
    }
    
    .category-card:nth-child(4) {
        background: #FFF9C4;
        border-color: #FFF59D;
    }
    
    .category-card .card-title {
        color: #2C3E50;
        font-size: 1.4rem;
        margin-bottom: 10px;
        font-weight: 700;
    }
    
    .category-card .card-text {
        color: #7F8C8D;
        margin-bottom: 20px;
    }
    
    .btn-category {
        background: #FF6B9D;
        color: white;
        border: none;
        border-radius: 20px;
        padding: 10px 28px;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }
    
    .btn-category:hover {
        background: #FF4081;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);
    }
    
    /* Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-item {
        animation: fadeInUp 0.6s ease-out;
    }
    
    /* Icon Styling */
    .icon-wrapper {
        width: 60px;
        height: 60px;
        background: #FFE5EC;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 24px;
        color: #FF6B9D;
        border: 2px solid #FFD4E5;
    }
    
    /* Mobile Responsive */
    @media (max-width: 768px) {
        .hero-section {
            padding: 50px 0;
            text-align: center;
        }
        
        .hero-title {
            font-size: 2rem;
        }
        
        .hero-subtitle {
            font-size: 1rem;
        }
        
        .hero-btn {
            padding: 12px 28px;
            font-size: 0.95rem;
            margin: 5px;
        }
        
        .section-title {
            font-size: 1.8rem;
        }
        
        .service-card, .product-card, .category-card {
            margin-bottom: 20px;
        }
    }
</style>

<div class="container-fluid px-4" style="background: #FFF8F3; padding-top: 30px; padding-bottom: 30px;">
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="hero-title"><i class="fas fa-paw me-2"></i>Chào mừng đến Pet Shop</h1>
                    <p class="hero-subtitle">
                        Nơi chăm sóc và yêu thương thú cưng của bạn với dịch vụ chuyên nghiệp 
                        và sản phẩm chất lượng cao nhất
                    </p>
                    <a class="btn hero-btn" href="#services">
                        <i class="fas fa-paw me-2"></i> Khám phá dịch vụ
                    </a>
                    <a class="btn hero-btn ms-3" href="#products">
                        <i class="fas fa-shopping-bag me-2"></i> Xem sản phẩm
                    </a>
                </div>
            </div>
        </div>
    </div>


    <!-- Services Section -->
    <section id="services" class="mb-5">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-heartbeat text-primary me-2"></i> Dịch vụ chăm sóc thú cưng
            </h2>
            <p class="text-muted">Các dịch vụ chuyên nghiệp với đội ngũ bác sĩ thú y giàu kinh nghiệm</p>
        </div>
        
        <div class="row" id="services-container">
            <!-- Services will be loaded via API -->
            <div class="col-12 text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="text-muted mt-3">Đang tải dịch vụ...</p>
            </div>
        </div>

        @if($totalServices >= 6)
        <div class="text-center mt-4">
            <a href="{{ route('services.index') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-eye me-2"></i> Xem tất cả dịch vụ
            </a>
        </div>
        @endif
    </section>


    <!-- Products Section -->
    <section id="products" class="mb-5">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-gift text-danger me-2"></i> Sản phẩm nổi bật
            </h2>
            <p class="text-muted">Những sản phẩm chất lượng cao, an toàn cho thú cưng của bạn</p>
        </div>
        
        <div class="row" id="products-container">
            <!-- Products will be loaded via API -->
            <div class="col-12 text-center py-5">
                <div class="spinner-border text-danger" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="text-muted mt-3">Đang tải sản phẩm...</p>
            </div>
        </div>

        @if($totalProducts >= 6)
        <div class="text-center mt-4">
            <a href="{{ route('products.index') }}" class="btn btn-danger btn-lg">
                <i class="fas fa-shopping-bag me-2"></i> Xem tất cả sản phẩm
            </a>
        </div>
        @endif
    </section>


    <!-- Categories Section -->
    <section class="mb-5">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-th-large text-success me-2"></i> Danh mục sản phẩm
            </h2>
            <p class="text-muted">Khám phá các danh mục đa dạng cho thú cưng của bạn</p>
        </div>
        
        <div class="row">
            @forelse($categories as $index => $category)
            <div class="col-lg-3 col-md-6 mb-4 animate-item" style="animation-delay: {{ ($index * 0.15) }}s">
                <div class="card category-card">
                    <h5 class="card-title">{{ $category->TenLoai }}</h5>
                    <p class="card-text">{{ Str::limit($category->MoTa, 60) }}</p>
                    @php
                        // Decide destination: if category has products, link to products.index, else services.index
                        $destRoute = $category->is_product ? route('products.index', ['category' => $category->LoaiDV_SPID]) : route('services.index', ['category' => $category->LoaiDV_SPID]);
                    @endphp
                    <a href="{{ $destRoute }}" class="btn btn-category">
                        Xem thêm <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-tags fa-4x text-muted mb-3"></i>
                <p class="text-muted">Chưa có danh mục nào</p>
            </div>
            @endforelse
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="mb-5 py-5" style="background: white; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.08);">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="feature-box">
                        <div class="icon-wrapper mx-auto mb-3">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <h5 class="fw-bold" style="color: #2C3E50;">Giao hàng nhanh</h5>
                        <p class="text-muted">Miễn phí ship đơn từ 500k</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="feature-box">
                        <div class="icon-wrapper mx-auto mb-3" style="background: #E3F2FD; border-color: #BBDEFB; color: #42A5F5;">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h5 class="fw-bold" style="color: #2C3E50;">Chất lượng đảm bảo</h5>
                        <p class="text-muted">Sản phẩm chính hãng 100%</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="feature-box">
                        <div class="icon-wrapper mx-auto mb-3" style="background: #E8F5E9; border-color: #C8E6C9; color: #66BB6A;">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h5 class="fw-bold" style="color: #2C3E50;">Hỗ trợ 24/7</h5>
                        <p class="text-muted">Tư vấn nhiệt tình</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="feature-box">
                        <div class="icon-wrapper mx-auto mb-3" style="background: #FFF9C4; border-color: #FFF59D; color: #FBC02D;">
                            <i class="fas fa-undo-alt"></i>
                        </div>
                        <h5 class="fw-bold" style="color: #2C3E50;">Đổi trả dễ dàng</h5>
                        <p class="text-muted">Trong vòng 7 ngày</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    // Xử lý thêm vào giỏ hàng với AJAX
    document.addEventListener('DOMContentLoaded', function() {
        const cartForms = document.querySelectorAll('form[action="{{ route("cart.add") }}"]');
        
        cartForms.forEach(form => {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const button = this.querySelector('button[type="submit"]');
                const originalText = button.innerHTML;
                button.disabled = true;
                button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang thêm...';
                
                try {
                    const formData = new FormData(this);
                    const response = await fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    
                    // Kiểm tra nếu chưa đăng nhập (redirect về login)
                    if (response.redirected || response.status === 401 || response.url.includes('/login')) {
                        window.location.href = '{{ route("login") }}';
                        return;
                    }
                    
                    // Kiểm tra content type trước khi parse JSON
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('application/json')) {
                        // Nếu không phải JSON, có thể là redirect sang login
                        window.location.href = '{{ route("login") }}';
                        return;
                    }
                    
                    const data = await response.json();
                    
                    if (response.ok) {
                        // Update cart badge
                        if (window.updateCartCount) {
                            window.updateCartCount();
                        }
                        
                        // Show success message
                        button.innerHTML = '<i class="fas fa-check me-1"></i> Đã thêm!';
                        button.classList.add('btn-success');
                        
                        // Reset button after 2 seconds
                        setTimeout(() => {
                            button.innerHTML = originalText;
                            button.classList.remove('btn-success');
                            button.disabled = false;
                        }, 2000);
                        
                        // Show toast notification if available
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Thành công!',
                                text: 'Đã thêm sản phẩm vào giỏ hàng',
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000
                            });
                        }
                    } else {
                        throw new Error(data.message || 'Có lỗi xảy ra');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    button.innerHTML = originalText;
                    button.disabled = false;
                    
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Lỗi!',
                            text: error.message || 'Không thể thêm vào giỏ hàng',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
                    } else {
                        alert(error.message || 'Không thể thêm vào giỏ hàng');
                    }
                }
            });
        });
    });
</script>

<!-- Load Home API Handler -->
<script src="{{ asset('js/home-api.js') }}"></script>
@endpush