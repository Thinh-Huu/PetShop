@extends('layouts.app')

@section('title', $product->Ten)

@section('content')
<div class="product-detail-page">
    <div class="container py-4">
        <!-- Breadcrumb với thiết kế mới -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb custom-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fas fa-home me-1"></i>Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Sản phẩm</a></li>
                <li class="breadcrumb-item active">{{ $product->Ten }}</li>
            </ol>
        </nav>

        <div class="row g-4">
            <!-- Hình ảnh sản phẩm -->
            <div class="col-lg-6">
                <div class="product-image-container">
                    @if($product->HinhAnhURL)
                    <img src="{{ asset('storage/' . $product->HinhAnhURL) }}" class="product-main-image" alt="{{ $product->Ten }}">
                    @else
                    <div class="product-placeholder">
                        <i class="fas fa-paw"></i>
                    </div>
                    @endif

                    <!-- Badge nổi bật -->
                    @if($product->tonkho && $product->tonkho->SoLuongTon > 0)
                    <div class="stock-badge in-stock">
                        <i class="fas fa-check-circle me-1"></i>Còn hàng
                    </div>
                    @else
                    <div class="stock-badge out-of-stock">
                        <i class="fas fa-times-circle me-1"></i>Hết hàng
                    </div>
                    @endif
                </div>
            </div>

            <!-- Thông tin sản phẩm -->
            <div class="col-lg-6">
                <div class="product-info-card">
                    <!-- Category Badge -->
                    <div class="category-badge">
                        <i class="fas fa-tag me-1"></i>{{ $product->loai->TenLoai ?? 'Chưa phân loại' }}
                    </div>

                    <!-- Tên sản phẩm -->
                    <h1 class="product-title">{{ $product->Ten }}</h1>

                    <!-- Rating & Reviews -->
                    @php
                    $avgRating = isset($product->avg_rating) ? $product->avg_rating : (float) number_format($product->danhgias()->where('TrangThaiDuyet',1)->avg('SoSao') ?? 0, 1);
                    $reviewCount = isset($product->review_count) ? $product->review_count : (int) $product->danhgias()->where('TrangThaiDuyet',1)->count();
                    @endphp
                    <div class="rating-section">
                        <div class="stars">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <=floor($avgRating))
                                <i class="fas fa-star"></i>
                                @elseif($i - $avgRating < 1)
                                    <i class="fas fa-star-half-alt"></i>
                                    @else
                                    <i class="far fa-star"></i>
                                    @endif
                                    @endfor
                        </div>
                        <span class="rating-number">{{ $avgRating }}</span>
                        <span class="review-count">({{ $reviewCount }} đánh giá)</span>
                    </div>

                    <!-- Mã sản phẩm -->
                    <!-- <div class="product-code">
                        <span class="label">Mã sản phẩm:</span>
                        <span class="code">{{ $product->MaDV_SP }}</span>
                    </div> -->

                    <div class="divider"></div>

                    <!-- Giá sản phẩm -->
                    <div class="price-section">
                        <div class="current-price">{{ number_format($product->GiaBan, 0, ',', '.') }}đ</div>
                    </div>

                    @php
                    $today = date('Y-m-d');
                    $activePromotions = \App\Models\KhuyenMai::where('TrangThai', 1)
                    ->whereDate('NgayBatDau', '<=', $today)
                        ->whereDate('NgayKetThuc', '>=', $today)
                        ->whereHas('sanphams', function($q) use ($product) {
                        $q->where('dichvu_sanpham.DV_SPID', $product->DV_SPID);
                        })->get();
                        @endphp

                        @if($activePromotions->count() > 0)
                        <div class="promotion-section mt-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-body">
                                    <h5 class="card-title mb-3"><i class="fas fa-tags me-2"></i>Chương trình khuyến mãi áp dụng</h5>
                                    <div class="list-group">
                                        @foreach($activePromotions as $promo)
                                        @php
                                        $discounted = (float) $product->GiaBan * (1 - ((float)$promo->PhanTramGiamGia / 100));
                                        @endphp
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>{{ $promo->TenChuongTrinh }}</strong>
                                                <div class="text-muted small">Mã: {{ $promo->MaKhuyenMai ?? '-' }}</div>
                                                <div class="text-muted small">{{ \Carbon\Carbon::parse($promo->NgayBatDau)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($promo->NgayKetThuc)->format('d/m/Y') }}</div>
                                            </div>
                                            <div class="text-end">
                                                <div class="mb-2">
                                                    <span class="badge bg-danger">-{{ (int) round((float) $promo->PhanTramGiamGia) }}%</span>
                                                </div>
                                                <button type="button" class="show-discount-btn promo-discount-btn" data-promo-id="{{ $promo->KhuyenMaiID }}" data-discount="{{ $promo->PhanTramGiamGia }}" data-original-price="{{ $product->GiaBan }}">
                                                    <i class="fas fa-percent me-2"></i>
                                                    <span class="promo-btn-text">Xem giá sau khi giảm</span>
                                                </button>
                                                <div id="discount-{{ $promo->KhuyenMaiID }}" class="mt-2 discounted-price" style="display:none; font-weight:700;">
                                                    <span class="text-decoration-line-through text-muted me-2">{{ number_format($product->GiaBan, 0, ',', '.') }}đ</span>
                                                    <span class="text-danger">{{ number_format($discounted, 0, ',', '.') }}đ</span>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="divider"></div>
                        @endif

                        <!-- Số lượng đã bán - chỉ tính từ đơn hàng đã hoàn thành -->
                        @php
                        $soldCount = \Illuminate\Support\Facades\DB::table('chitietdonhang')
                        ->join('donhang', 'chitietdonhang.DonHangID', '=', 'donhang.DonHangID')
                        ->where('chitietdonhang.DV_SPID', $product->DV_SPID)
                        ->where('donhang.TrangThaiDonHang', 'Hoàn thành')
                        ->sum('chitietdonhang.SoLuong');
                        @endphp
                        <div class="sold-section">
                            <i class="fas fa-shopping-bag"></i>
                            <span class="sold-label">Đã bán:</span>
                            <span class="sold-count">{{ number_format($soldCount) }}</span>
                        </div>

                        <div class="divider"></div>

                        <!-- Mô tả ngắn -->
                        @if($product->MoTa)
                        <div class="description-section">
                            <h6 class="section-title"><i class="fas fa-info-circle me-2"></i>Mô tả</h6>
                            <p class="description-text">{{ $product->MoTa }}</p>
                        </div>
                        @endif

                        <!-- Thông tin tồn kho -->
                        @if($product->tonkho)
                        @php
                        // Force fresh data from database
                        $currentStock = \App\Models\TonKho::where('DV_SPID', $product->DV_SPID)->value('SoLuongTon');
                        @endphp
                        <div class="stock-info">
                            <i class="fas fa-warehouse me-2"></i>
                            <span class="stock-label">Còn lại:</span>
                            @if($currentStock > 0)
                            <span class="stock-available">{{ $currentStock }} sản phẩm</span>
                            @else
                            <span class="stock-unavailable">Hết hàng</span>
                            @endif
                        </div>
                        @endif

                        <!-- Thông tin vaccine -->
                        @if($product->vacxin)
                        <div class="vaccine-info-box">
                            <h6 class="section-title"><i class="fas fa-syringe me-2"></i>Thông tin vaccine</h6>
                            <div class="vaccine-details">
                                <div class="detail-item">
                                    <span class="detail-label">Nước sản xuất:</span>
                                    <span class="detail-value">{{ $product->vacxin->NuocSanXuat }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Hạn sử dụng:</span>
                                    <span class="detail-value">{{ \Carbon\Carbon::parse($product->vacxin->ThoiHanSuDung)->format('d/m/Y') }}</span>
                                </div>
                                @php
                                $vaccineQty = $product->tonkho->SoLuongTon ?? ($product->vacxin->SoLuong ?? null);
                                $unit = $product->DonViTinh ?? ($product->vacxin->DonViTinh ?? null);
                                @endphp
                                @if($vaccineQty !== null)
                                <div class="detail-item">
                                    <span class="detail-label">Số lượng còn lại:</span>
                                    <span class="detail-value">{{ $vaccineQty }}@if($unit) {{ $unit }}@endif</span>
                                </div>
                                @endif
                                @if(!empty($product->vacxin->GhiChu))
                                <div class="detail-item">
                                    <span class="detail-label">Ghi chú:</span>
                                    <span class="detail-value">{{ $product->vacxin->GhiChu }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        <div class="divider"></div>

                        <!-- Nút hành động -->
                        @auth
                        <div class="action-section">
                            @if(!$product->tonkho || $product->tonkho->SoLuongTon > 0)
                            <form id="product-add-to-cart-form" action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="DV_SPID" value="{{ $product->DV_SPID }}">
                                <div class="quantity-cart-wrapper">
                                    <!-- Quantity selector -->
                                    <div class="quantity-selector">
                                        <button type="button" class="qty-btn minus">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="number" name="qty" id="product-qty-input" value="1" min="1"
                                            max="{{ $product->tonkho ? $product->tonkho->SoLuongTon : 999 }}"
                                            data-max="{{ $product->tonkho ? $product->tonkho->SoLuongTon : 999 }}">
                                        <button type="button" class="qty-btn plus">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>

                                    <!-- Add to cart button -->
                                    <button id="product-add-to-cart-btn" type="submit" class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus me-2"></i>
                                        <span id="product-add-to-cart-btn-text">Thêm vào giỏ hàng</span>
                                    </button>
                                </div>
                            </form>
                            @else
                            <button class="out-of-stock-btn" disabled>
                                <i class="fas fa-times-circle me-2"></i>Sản phẩm đã hết hàng
                            </button>
                            @endif
                        </div>
                        @else
                        <div class="login-alert">
                            <i class="fas fa-info-circle me-2"></i>
                            <a href="{{ route('login', ['redirect' => url()->full()]) }}">Đăng nhập</a> để mua sản phẩm
                        </div>
                        @endauth
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @php
        $related = \App\Models\DichVuSanPham::where('LoaiHinh', 2)
        ->where('LoaiDV_SPID', $product->LoaiDV_SPID)
        ->where('DV_SPID', '!=', $product->DV_SPID)
        ->take(4)
        ->get();
        @endphp

        @if($related->count() > 0)
        <div class="related-products-section">
            <h3 class="section-heading">
                <span class="heading-text">Sản phẩm liên quan</span>
                <div class="heading-line"></div>
            </h3>
            <div class="row g-4">
                @foreach($related as $item)
                <div class="col-md-3">
                    <div class="product-card-mini">
                        <div class="product-card-image">
                            @if($item->HinhAnhURL)
                            <img src="{{ asset('storage/' . $item->HinhAnhURL) }}" alt="{{ $item->Ten }}">
                            @else
                            <div class="product-card-placeholder">
                                <i class="fas fa-box"></i>
                            </div>
                            @endif
                        </div>
                        <div class="product-card-body">
                            <h6 class="product-card-title">{{ Str::limit($item->Ten, 50) }}</h6>
                            <p class="product-card-price">{{ number_format($item->GiaBan, 0, ',', '.') }}đ</p>
                            <a href="{{ route('products.show', $item->DV_SPID) }}" class="product-card-btn">
                                Xem chi tiết
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Reviews Section -->
        <div class="reviews-section">
            <h3 class="section-heading">
                <span class="heading-text">Đánh giá từ khách hàng</span>
                <div class="heading-line"></div>
            </h3>

            @if(isset($product->avg_rating) && $product->avg_rating > 0)
            <div class="rating-summary">
                <div class="rating-score">
                    <div class="score-number">{{ $product->avg_rating }}</div>
                    <div class="stars-small">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <=floor($product->avg_rating))
                            <i class="fas fa-star"></i>
                            @elseif($i - $product->avg_rating < 1)
                                <i class="fas fa-star-half-alt"></i>
                                @else
                                <i class="far fa-star"></i>
                                @endif
                                @endfor
                    </div>
                    <div class="total-reviews">{{ $reviewCount }} đánh giá</div>
                </div>
            </div>
            @endif

            @if(isset($product->reviews) && $product->reviews->count() > 0)
            <div class="reviews-list">
                @foreach($product->reviews as $rev)
                <div class="review-item">
                    <div class="review-header">
                        <div class="reviewer-info">
                            <div class="reviewer-avatar">
                                @php
                                $reviewerName = 'Khách';
                                if (isset($rev->KhachHangID) && \App\Models\KhachHang::where('KhachHangID', $rev->KhachHangID)->exists()) {
                                $kh = \App\Models\KhachHang::where('KhachHangID', $rev->KhachHangID)->first();
                                if (auth()->check() && $kh->TaiKhoanID == auth()->id()) {
                                $reviewerName = 'Bạn';
                                } else {
                                $reviewerName = $kh->HoTen ?: $reviewerName;
                                }
                                } elseif (!empty($rev->KhachHangName)) {
                                $reviewerName = $rev->KhachHangName;
                                }
                                $initial = mb_substr($reviewerName, 0, 1, 'UTF-8');
                                @endphp
                                <span>{{ $initial }}</span>
                            </div>
                            <div class="reviewer-details">
                                <h6 class="reviewer-name">{{ $reviewerName }}</h6>
                                <div class="review-stars">
                                    @for($i=0;$i<5;$i++)
                                        @if($i < $rev->SoSao)
                                        <i class="fas fa-star"></i>
                                        @else
                                        <i class="far fa-star"></i>
                                        @endif
                                        @endfor
                                </div>
                            </div>
                        </div>
                        <div class="review-date">
                            {{ \Carbon\Carbon::parse($rev->NgayDanhGia)->format('d/m/Y') }}
                        </div>
                    </div>
                    <div class="review-content">
                        <p>{{ $rev->BinhLuan }}</p>
                        @if($rev->TrangThaiDuyet == 0)
                        <span class="pending-badge">Đang chờ duyệt</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="no-reviews">
                <i class="fas fa-comments"></i>
                <p>Chưa có đánh giá nào cho sản phẩm này</p>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* ===== PRODUCT DETAIL PAGE STYLES ===== */
    .product-detail-page {
        background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
        min-height: 100vh;
    }

    /* Breadcrumb */
    .custom-breadcrumb {
        background: white;
        padding: 12px 20px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(255, 107, 157, 0.1);
        border-left: 4px solid #FF6B9D;
    }

    .custom-breadcrumb a {
        color: #666;
        text-decoration: none;
        transition: all 0.3s;
    }

    .custom-breadcrumb a:hover {
        color: #FF6B9D;
    }

    .custom-breadcrumb .active {
        color: #FF6B9D;
        font-weight: 600;
    }

    /* Product Image Container */
    .product-image-container {
        position: relative;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .product-main-image {
        width: 100%;
        height: 550px;
        object-fit: cover;
        display: block;
    }

    .product-placeholder {
        width: 100%;
        height: 550px;
        background-color: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
    }

    .product-placeholder i {
        font-size: 120px;
        color: #9e9e9e;
    }

    .stock-badge {
        position: absolute;
        top: 20px;
        right: 20px;
        padding: 10px 20px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 13px;
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    }

    .stock-badge.in-stock {
        background: rgba(76, 175, 80, 0.95);
        color: white;
    }

    .stock-badge.out-of-stock {
        background: rgba(244, 67, 54, 0.95);
        color: white;
    }

    /* Product Info Card */
    .product-info-card {
        background: white;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        height: 100%;
    }

    .category-badge {
        display: inline-block;
        background: linear-gradient(135deg, #FF6B9D 0%, #FF8FB3 100%);
        color: white;
        padding: 8px 18px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 15px;
        box-shadow: 0 2px 10px rgba(255, 107, 157, 0.3);
    }

    .product-title {
        font-size: 32px;
        font-weight: 800;
        color: #333;
        margin-bottom: 15px;
        line-height: 1.3;
    }

    /* Rating Section */
    .rating-section {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .rating-section .stars {
        display: flex;
        gap: 4px;
    }

    .rating-section .stars i {
        color: #fbbf24;
        font-size: 18px;
    }

    .rating-number {
        font-weight: 700;
        font-size: 18px;
        color: #2d3748;
    }

    .review-count {
        color: #6c757d;
        font-size: 15px;
    }

    .product-code {
        margin-bottom: 20px;
        font-size: 14px;
    }

    .product-code .label {
        color: #6c757d;
        margin-right: 8px;
    }

    .product-code .code {
        font-weight: 600;
        color: #495057;
        background: #f8f9fa;
        padding: 4px 12px;
        border-radius: 6px;
    }

    .divider {
        height: 1px;
        background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
        margin: 25px 0;
    }

    /* Price Section */
    .price-section {
        margin-bottom: 20px;
    }

    .current-price {
        font-size: 38px;
        font-weight: 800;
        background: linear-gradient(135deg, #FF6B9D 0%, #FF8FB3 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Sold Section */
    .sold-section {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 18px;
        background: linear-gradient(135deg, #FFB6C1 0%, #FF6B9D 100%);
        border-radius: 12px;
        color: white;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(255, 107, 157, 0.3);
    }

    .sold-section i {
        font-size: 18px;
    }

    .sold-label {
        font-weight: 500;
    }

    .sold-count {
        font-weight: 700;
        font-size: 20px;
    }

    /* Description & Info Sections */
    .section-title {
        font-size: 16px;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 12px;
    }

    .description-text {
        color: #4a5568;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .stock-info {
        padding: 15px 20px;
        background: #FFF8F3;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        border: 2px solid #FFE5E5;
    }

    .stock-info i {
        color: #FF6B9D;
        font-size: 18px;
    }

    .stock-label {
        color: #6c757d;
        font-weight: 500;
    }

    .stock-available {
        color: #28c76f;
        font-weight: 700;
    }

    .stock-unavailable {
        color: #ea5455;
        font-weight: 700;
    }

    /* Vaccine Info Box */
    .vaccine-info-box {
        background: linear-gradient(135deg, #FFF0F5 0%, #FFE5EC 100%);
        border: 2px solid #FF6B9D;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .vaccine-details {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid rgba(255, 107, 157, 0.2);
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-label {
        color: #E91E63;
        font-weight: 600;
    }

    .detail-value {
        color: #C2185B;
        font-weight: 500;
    }

    /* Action Section */
    .action-section {
        margin-top: 30px;
    }

    .quantity-cart-wrapper {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .quantity-selector {
        display: flex;
        align-items: center;
        border: 2px solid #FFE5E5;
        border-radius: 25px;
        overflow: hidden;
        background: white;
    }

    .qty-btn {
        background: white;
        border: none;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        color: #FF6B9D;
    }

    .qty-btn:hover {
        background: #FF6B9D;
        color: white;
    }

    .quantity-selector input {
        border: none;
        width: 60px;
        text-align: center;
        font-weight: 700;
        font-size: 16px;
        color: #333;
    }

    .add-to-cart-btn {
        flex: 1;
        background: linear-gradient(135deg, #FF6B9D 0%, #FF8FB3 100%);
        color: white;
        border: none;
        padding: 14px 30px;
        border-radius: 25px;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(255, 107, 157, 0.4);
    }

    .add-to-cart-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 107, 157, 0.5);
    }

    .out-of-stock-btn {
        width: 100%;
        background: #6c757d;
        color: white;
        border: none;
        padding: 14px;
        border-radius: 50px;
        font-weight: 700;
        cursor: not-allowed;
    }

    /* Promo discount button (visually aligned with add-to-cart) */
    .promo-discount-btn {
        display: inline-flex;
        align-items: center;
        background: linear-gradient(135deg, #FF6B9D 0%, #FF8FB3 100%);
        color: white;
        border: none;
        padding: 8px 14px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.25s;
        box-shadow: 0 6px 18px rgba(255, 107, 157, 0.25);
    }

    .promo-discount-btn i {
        font-size: 14px;
    }

    .promo-discount-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(255, 107, 157, 0.35);
    }

    .login-alert {
        background: linear-gradient(135deg, #FFF0F5 0%, #FFE5EC 100%);
        border: 2px solid #FF6B9D;
        border-radius: 12px;
        padding: 18px 24px;
        color: #C2185B;
        margin-top: 30px;
    }

    .login-alert a {
        color: #FF6B9D;
        font-weight: 700;
        text-decoration: none;
    }

    .login-alert a:hover {
        text-decoration: underline;
    }

    /* Related Products */
    .related-products-section {
        margin-top: 60px;
    }

    .section-heading {
        text-align: center;
        margin-bottom: 40px;
    }

    .heading-text {
        font-size: 32px;
        font-weight: 800;
        color: #333;
        position: relative;
        display: inline-block;
        padding-bottom: 15px;
    }

    .heading-line {
        width: 100px;
        height: 4px;
        background: linear-gradient(90deg, #FF6B9D, #FF8FB3);
        margin: 10px auto 0;
        border-radius: 2px;
    }

    .product-card-mini {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s;
        height: 100%;
    }

    .product-card-mini:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    .product-card-image {
        width: 100%;
        height: 220px;
        overflow: hidden;
    }

    .product-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s;
    }

    .product-card-mini:hover .product-card-image img {
        transform: scale(1.1);
    }

    .product-card-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #FFB6C1 0%, #FF6B9D 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-card-placeholder i {
        font-size: 60px;
        color: rgba(255, 255, 255, 0.4);
    }

    .product-card-body {
        padding: 20px;
    }

    .product-card-title {
        font-size: 15px;
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
        min-height: 40px;
    }

    .product-card-price {
        font-size: 20px;
        font-weight: 700;
        color: #FF6B9D;
        margin-bottom: 15px;
    }

    .product-card-btn {
        display: block;
        width: 100%;
        text-align: center;
        padding: 10px;
        background: linear-gradient(135deg, #FF6B9D 0%, #FF8FB3 100%);
        color: white;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }

    .product-card-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 107, 157, 0.4);
        color: white;
    }

    /* Reviews Section */
    .reviews-section {
        margin-top: 60px;
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .rating-summary {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 30px;
        text-align: center;
    }

    .rating-score {
        display: inline-block;
    }

    .score-number {
        font-size: 48px;
        font-weight: 800;
        color: #f59e0b;
        margin-bottom: 10px;
    }

    .stars-small {
        display: flex;
        justify-content: center;
        gap: 6px;
        margin-bottom: 10px;
    }

    .stars-small i {
        color: #fbbf24;
        font-size: 20px;
    }

    .total-reviews {
        color: #92400e;
        font-weight: 600;
    }

    .reviews-list {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .review-item {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 24px;
        transition: all 0.3s;
    }

    .review-item:hover {
        background: #e9ecef;
        transform: translateX(5px);
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .reviewer-info {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .reviewer-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #FF6B9D 0%, #FF8FB3 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 20px;
    }

    .reviewer-name {
        font-size: 16px;
        font-weight: 700;
        color: #333;
        margin-bottom: 5px;
    }

    .review-stars {
        display: flex;
        gap: 3px;
    }

    .review-stars i {
        color: #fbbf24;
        font-size: 14px;
    }

    .review-date {
        color: #6c757d;
        font-size: 13px;
    }

    .review-content p {
        color: #4a5568;
        line-height: 1.7;
        margin-bottom: 10px;
    }

    .pending-badge {
        background: #fef3c7;
        color: #92400e;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
    }

    .no-reviews {
        text-align: center;
        padding: 60px 20px;
    }

    .no-reviews i {
        font-size: 64px;
        color: #cbd5e0;
        margin-bottom: 20px;
    }

    .no-reviews p {
        color: #6c757d;
        font-size: 16px;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .product-title {
            font-size: 26px;
        }

        .current-price {
            font-size: 32px;
        }

        .quantity-cart-wrapper {
            flex-direction: column;
        }

        .quantity-selector {
            width: 100%;
            justify-content: center;
        }

        .add-to-cart-btn {
            width: 100%;
        }
    }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('product-add-to-cart-form');
        const qtyInput = document.getElementById('product-qty-input');
        const btn = document.getElementById('product-add-to-cart-btn');
        const btnText = document.getElementById('product-add-to-cart-btn-text');
        const minusBtn = document.querySelector('.qty-btn.minus');
        const plusBtn = document.querySelector('.qty-btn.plus');

        // Quantity controls
        if (minusBtn && plusBtn && qtyInput) {
            const maxStock = parseInt(qtyInput.getAttribute('data-max') || qtyInput.max || 999);

            // Validate input on change
            qtyInput.addEventListener('input', function() {
                let v = parseInt(this.value) || 1;
                const min = parseInt(this.min || 1);

                if (v < min) {
                    this.value = min;
                } else if (v > maxStock) {
                    // Show error using SweetAlert2 if available
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Vượt quá số lượng tồn kho',
                            text: `Số lượng tối đa có thể mua là ${maxStock} sản phẩm`,
                            confirmButtonText: 'OK'
                        });
                    } else {
                        alert(`Số lượng tối đa có thể mua là ${maxStock} sản phẩm`);
                    }
                    this.value = maxStock;
                }
            });

            // Validate on blur (when user leaves the input)
            qtyInput.addEventListener('blur', function() {
                let v = parseInt(this.value);
                const min = parseInt(this.min || 1);

                if (isNaN(v) || v < min) {
                    this.value = min;
                } else if (v > maxStock) {
                    this.value = maxStock;
                }
            });

            minusBtn.addEventListener('click', function() {
                let v = parseInt(qtyInput.value) || 1;
                if (v > parseInt(qtyInput.min || 1)) {
                    qtyInput.value = v - 1;
                }
            });

            plusBtn.addEventListener('click', function() {
                let v = parseInt(qtyInput.value) || 1;
                if (v < maxStock) {
                    qtyInput.value = v + 1;
                } else {
                    // Show error when trying to increase beyond max
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Đã đạt số lượng tối đa',
                            text: `Chỉ còn ${maxStock} sản phẩm trong kho`,
                            confirmButtonText: 'OK'
                        });
                    }
                }
            });
        }

        if (!form) return;

        form.addEventListener('submit', async function(e) {
            if (typeof window.isLoggedIn !== 'undefined' && !window.isLoggedIn) {
                window.location.href = window.loginUrl || "{{ route('login') }}";
                return;
            }
            e.preventDefault();

            const productId = this.querySelector('input[name="DV_SPID"]').value;
            const quantity = parseInt(qtyInput.value) || 1;

            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.style.opacity = '0.7';
            btnText.textContent = 'Đang thêm...';

            try {
                const response = await apiPost('/api/v1/cart/items', {
                    dv_spid: productId,
                    quantity: quantity
                });

                if (response && response.success) {
                    // Update cart count immediately after successful add
                    if (typeof window.updateCartCount === 'function') {
                        await window.updateCartCount();
                    }

                    btnText.textContent = 'Đã thêm vào giỏ!';
                    btn.style.background = 'linear-gradient(135deg, #28c76f 0%, #22a55d 100%)';

                    setTimeout(() => {
                        btn.disabled = false;
                        btnText.textContent = 'Thêm vào giỏ hàng';
                        btn.style.background = 'linear-gradient(135deg, #48bb78 0%, #38a169 100%)';
                        btn.style.opacity = '1';
                    }, 2000);
                } else {
                    throw new Error(response && response.message ? response.message : 'Không thể thêm vào giỏ hàng');
                }
            } catch (err) {
                console.error('Add to cart error:', err);
                if (err && err.status === 401 && err.data && err.data.redirect) {
                    window.location.href = err.data.redirect;
                    return;
                }

                btn.disabled = false;
                btnText.textContent = 'Thêm vào giỏ hàng';
                btn.style.opacity = '1';

                if (typeof showErrorMessage === 'function') {
                    showErrorMessage(err.message || 'Không thể thêm vào giỏ hàng');
                } else {
                    alert(err.message || 'Không thể thêm vào giỏ hàng');
                }
            }
        });

        // Discount toggle for promotions (products)
        document.querySelectorAll('.show-discount-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var promoId = btn.getAttribute('data-promo-id');
                var target = document.getElementById('discount-' + promoId);
                if (!target) return;

                if (target.style.display === 'none' || target.style.display === '') {
                    target.style.display = 'block';
                    var textSpan = btn.querySelector('.promo-btn-text');
                    if (textSpan) textSpan.innerText = 'Ẩn giá sau khi giảm';
                } else {
                    target.style.display = 'none';
                    var textSpan = btn.querySelector('.promo-btn-text');
                    if (textSpan) textSpan.innerText = 'Xem giá sau khi giảm';
                }
            });
        });
    });
</script>
@endpush