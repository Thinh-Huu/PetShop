@extends('layouts.app')

@section('title', $service->Ten)

@section('content')
<div class="service-detail-page">
    <div class="container py-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb custom-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fas fa-home me-1"></i>Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="{{ route('services.index') }}">{{ $service->LoaiHinh == 1 ? 'Dịch vụ' : 'Sản phẩm' }}</a></li>
                <li class="breadcrumb-item active">{{ $service->Ten }}</li>
            </ol>
        </nav>

        <div class="row g-4">
            <!-- Service Image -->
            <div class="col-lg-6">
                <div class="service-image-container">
                    @if($service->HinhAnhURL)
                        <img src="{{ asset('storage/' . $service->HinhAnhURL) }}" class="service-main-image" alt="{{ $service->Ten }}">
                    @else
                        <div class="service-placeholder">
                            <i class="fas {{ $service->LoaiHinh == 1 ? 'fa-stethoscope' : 'fa-box' }}"></i>
                        </div>
                    @endif
                    
                    <!-- Service type badge -->
                    <div class="type-badge {{ $service->LoaiHinh == 1 ? 'service-type' : 'product-type' }}">
                        <i class="fas {{ $service->LoaiHinh == 1 ? 'fa-concierge-bell' : 'fa-box' }} me-1"></i>
                        {{ $service->LoaiHinh == 1 ? 'Dịch vụ' : 'Sản phẩm' }}
                    </div>
                </div>
            </div>

            <!-- Service Details -->
            <div class="col-lg-6">
                <div class="service-info-card">
                    <!-- Category Badge -->
                    <div class="category-badge">
                        <i class="fas fa-tag me-1"></i>{{ $service->loai->TenLoai ?? 'Chưa phân loại' }}
                    </div>
                    
                    <!-- Service Name -->
                    <h1 class="service-title">{{ $service->Ten }}</h1>

                    <!-- Rating & Reviews -->
                    @php
                        $avgRating = isset($service->avg_rating) ? $service->avg_rating : (float) number_format($service->danhgias()->where('TrangThaiDuyet',1)->avg('SoSao') ?? 0, 1);
                        $reviewCount = isset($service->review_count) ? $service->review_count : (int) $service->danhgias()->where('TrangThaiDuyet',1)->count();
                    @endphp
                    <div class="rating-section">
                        <div class="stars">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($avgRating))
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

                    <!-- Service Code -->
                    <!-- <div class="service-code">
                        <span class="label">Mã:</span>
                        <span class="code">{{ $service->MaDV_SP }}</span>
                    </div> -->

                    <div class="divider"></div>

                    <!-- Price Section -->
                    <div class="price-section">
                        <div class="current-price">{{ number_format($service->GiaBan, 0, ',', '.') }}đ</div>
                    </div>

                    @php
                        // Find currently active promotions that apply to this product
                        $today = date('Y-m-d');
                        $activePromotions = \App\Models\KhuyenMai::where('TrangThai', 1)
                            ->whereDate('NgayBatDau', '<=', $today)
                            ->whereDate('NgayKetThuc', '>=', $today)
                            ->whereHas('sanphams', function($q) use ($service) {
                                $q->where('dichvu_sanpham.DV_SPID', $service->DV_SPID);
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
                                            $discounted = (float) $service->GiaBan * (1 - ((float)$promo->PhanTramGiamGia / 100));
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
                                                <button type="button" class="show-discount-btn promo-discount-btn" data-promo-id="{{ $promo->KhuyenMaiID }}" data-discount="{{ $promo->PhanTramGiamGia }}" data-original-price="{{ $service->GiaBan }}">
                                                    <i class="fas fa-percent me-2"></i>
                                                    <span class="promo-btn-text">Xem giá sau khi giảm</span>
                                                </button>
                                                <div id="discount-{{ $promo->KhuyenMaiID }}" class="mt-2 discounted-price" style="display:none; font-weight:700;">
                                                    <span class="text-decoration-line-through text-muted me-2">{{ number_format($service->GiaBan, 0, ',', '.') }}đ</span>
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

                    <div class="divider"></div>

                    <!-- Description -->
                    @if($service->MoTa)
                    <div class="description-section">
                        <h6 class="section-title"><i class="fas fa-info-circle me-2"></i>Mô tả</h6>
                        <p class="description-text">{{ $service->MoTa }}</p>
                    </div>
                    @endif

                    <!-- Vaccine Information -->
                    @if($service->vacxin)
                    <div class="vaccine-info-box">
                        <h6 class="section-title"><i class="fas fa-syringe me-2"></i>Thông tin vaccine</h6>
                        <div class="vaccine-details">
                            <div class="detail-item">
                                <span class="detail-label">Nước sản xuất:</span>
                                <span class="detail-value">{{ $service->vacxin->NuocSanXuat }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Hạn sử dụng:</span>
                                <span class="detail-value">{{ \Carbon\Carbon::parse($service->vacxin->ThoiHanSuDung)->format('d/m/Y') }}</span>
                            </div>
                            @php
                                $vaccineQty = $service->tonkho->SoLuongTon ?? ($service->vacxin->SoLuong ?? null);
                                // Prefer DonViTinh from the vacxin relation (DB column). Fallback to service-level DonViTinh.
                                $unit = $service->vacxin->DonViTinh ?? $service->DonViTinh ?? null;
                            @endphp
                            @if($vaccineQty !== null)
                            <div class="detail-item">
                                <span class="detail-label">Số lượng còn lại:</span>
                                <span class="detail-value">{{ $vaccineQty }}@if($unit) {{ $unit }}@endif</span>
                            </div>
                            @endif
                            @if(!empty($service->vacxin->GhiChu))
                            <div class="detail-item">
                                <span class="detail-label">Ghi chú:</span>
                                <span class="detail-value">{{ $service->vacxin->GhiChu }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    @elseif($service->LoaiHinh == 2 && $service->tonkho)
                    <!-- Stock Information for Products -->
                    <div class="stock-info">
                        <i class="fas fa-warehouse me-2"></i>
                        <span class="stock-label">Tồn kho:</span>
                        @if($service->tonkho->SoLuongTon > 0)
                            <span class="stock-available">{{ $service->tonkho->SoLuongTon }} sản phẩm</span>
                        @else
                            <span class="stock-unavailable">Hết hàng</span>
                        @endif
                    </div>
                    @endif

                    <div class="divider"></div>

                    <!-- Action Buttons -->
                    @auth
                    <div class="action-section">
                        @if($service->LoaiHinh == 1)
                            <a href="{{ route('appointments.create', ['service' => $service->Ten]) }}" class="book-service-btn">
                                <i class="fas fa-calendar-check me-2"></i>Đặt lịch dịch vụ
                            </a>
                        @else
                            @if(!$service->tonkho || $service->tonkho->SoLuongTon > 0)
                                <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form">
                                    @csrf
                                    <input type="hidden" name="DV_SPID" value="{{ $service->DV_SPID }}">
                                    <div class="quantity-cart-wrapper">
                                        <div class="quantity-selector">
                                            <button type="button" class="qty-btn minus">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" name="qty" class="qty-input" value="1" min="1" 
                                                   max="{{ $service->tonkho ? $service->tonkho->SoLuongTon : 999 }}" readonly>
                                            <button type="button" class="qty-btn plus">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                        <button type="submit" class="add-to-cart-btn">
                                            <i class="fas fa-shopping-cart me-2"></i>Thêm vào giỏ hàng
                                        </button>
                                    </div>
                                </form>
                            @else
                                <button class="out-of-stock-btn" disabled>
                                    <i class="fas fa-times-circle me-2"></i>Sản phẩm đã hết hàng
                                </button>
                            @endif
                        @endif
                    </div>
                    @else
                    <div class="login-alert">
                        <i class="fas fa-info-circle me-2"></i>
                        <a href="{{ route('login', ['redirect' => url()->full()]) }}">Đăng nhập</a> để {{ $service->LoaiHinh == 1 ? 'đặt lịch dịch vụ' : 'mua sản phẩm' }}
                    </div>
                    @endauth
                </div>
            </div>
        </div>

    <!-- Related Items -->
    @php
        $related = \App\Models\DichVuSanPham::where('LoaiHinh', $service->LoaiHinh)
            ->where('LoaiDV_SPID', $service->LoaiDV_SPID)
            ->where('DV_SPID', '!=', $service->DV_SPID)
            ->take(4)
            ->get();
    @endphp

    @if($related->count() > 0)
    <div class="related-items-section">
        <h3 class="section-heading">
            <span class="heading-text">{{ $service->LoaiHinh == 1 ? 'Dịch vụ liên quan' : 'Sản phẩm liên quan' }}</span>
            <div class="heading-line"></div>
        </h3>
        <div class="row g-4">
            @foreach($related as $item)
            <div class="col-md-3">
                <div class="item-card-mini">
                    <div class="item-card-image">
                        @if($item->HinhAnhURL)
                            <img src="{{ asset('storage/' . $item->HinhAnhURL) }}" alt="{{ $item->Ten }}">
                        @else
                            <div class="item-card-placeholder">
                                <i class="fas {{ $item->LoaiHinh == 1 ? 'fa-stethoscope' : 'fa-box' }}"></i>
                            </div>
                        @endif
                    </div>
                    <div class="item-card-body">
                        <h6 class="item-card-title">{{ Str::limit($item->Ten, 50) }}</h6>
                        <p class="item-card-price">{{ number_format($item->GiaBan, 0, ',', '.') }}đ</p>
                        @php
                            $detailRoute = $item->LoaiHinh == 1 ? route('services.show', $item->DV_SPID) : route('products.show', $item->DV_SPID);
                        @endphp
                        <a href="{{ $detailRoute }}" class="item-card-btn">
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
        
        @if(isset($service->avg_rating) && $service->avg_rating > 0)
        <div class="rating-summary">
            <div class="rating-score">
                <div class="score-number">{{ $service->avg_rating }}</div>
                <div class="stars-small">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= floor($service->avg_rating))
                            <i class="fas fa-star"></i>
                        @elseif($i - $service->avg_rating < 1)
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

        @if(isset($service->reviews) && $service->reviews->count() > 0)
            <div class="reviews-list">
                @foreach($service->reviews as $rev)
                    <div class="review-item">
                        <div class="review-header">
                            <div class="reviewer-info">
                                <div class="reviewer-avatar">
                                    @php
                                        $reviewerName = 'Khách';
                                        if (auth()->check() && isset($rev->KhachHangID) && \App\Models\KhachHang::where('KhachHangID', $rev->KhachHangID)->exists()) {
                                            $kh = \App\Models\KhachHang::where('KhachHangID', $rev->KhachHangID)->first();
                                            if ($kh->TaiKhoanID == auth()->id()) {
                                                $reviewerName = 'Bạn';
                                            } else {
                                                $reviewerName = $kh->HoTen;
                                            }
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
                <p>Chưa có đánh giá nào cho {{ $service->LoaiHinh == 1 ? 'dịch vụ' : 'sản phẩm' }} này</p>
            </div>
        @endif
    </div>
</div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.show-discount-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var promoId = btn.getAttribute('data-promo-id');
                var discount = parseFloat(btn.getAttribute('data-discount')) || 0;
                var original = parseFloat(btn.getAttribute('data-original-price')) || 0;
                var target = document.getElementById('discount-' + promoId);
                if (!target) return;

                if (target.style.display === 'none' || target.style.display === '') {
                    // show (already pre-rendered discounted value), just toggle visibility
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

<style>
/* ===== SERVICE DETAIL PAGE STYLES ===== */
.service-detail-page {
    background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
    min-height: 100vh;
}

/* Breadcrumb */
.custom-breadcrumb {
    background: white;
    padding: 12px 20px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(255,107,157,0.1);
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

/* Service Image Container */
.service-image-container {
    position: relative;
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.service-main-image {
    width: 100%;
    height: 550px;
    object-fit: cover;
    display: block;
}

.service-placeholder {
    width: 100%;
    height: 550px;
    background: linear-gradient(135deg, #FFB6C1 0%, #FF6B9D 100%);
    display: flex;
    align-items: center;
    justify-content: center;
}

.service-placeholder i {
    font-size: 120px;
    color: rgba(255,255,255,0.4);
}

.type-badge {
    position: absolute;
    top: 20px;
    right: 20px;
    padding: 10px 20px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 13px;
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
}

.type-badge.service-type {
    background: rgba(255, 107, 157, 0.95);
    color: white;
}

.type-badge.product-type {
    background: rgba(255, 152, 0, 0.95);
    color: white;
}

/* Service Info Card */
.service-info-card {
    background: white;
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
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
    box-shadow: 0 2px 10px rgba(255,107,157,0.3);
}

.service-title {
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

.service-code {
    margin-bottom: 20px;
    font-size: 14px;
}

.service-code .label {
    color: #6c757d;
    margin-right: 8px;
}

.service-code .code {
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

.book-service-btn {
    display: block;
    width: 100%;
    text-align: center;
    background: linear-gradient(135deg, #FF6B9D 0%, #FF8FB3 100%);
    color: white;
    border: none;
    padding: 16px;
    border-radius: 25px;
    font-weight: 700;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.3s;
    box-shadow: 0 4px 15px rgba(255, 107, 157, 0.4);
}

.book-service-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 107, 157, 0.5);
    color: white;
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

.qty-input {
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

/* Promo discount button (visually aligned with product page add-to-cart) */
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
    box-shadow: 0 6px 18px rgba(255,107,157,0.25);
}

.promo-discount-btn i {
    font-size: 14px;
}

.promo-discount-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(255,107,157,0.35);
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

/* Related Items */
.related-items-section {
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

.item-card-mini {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: all 0.3s;
    height: 100%;
}

.item-card-mini:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}

.item-card-image {
    width: 100%;
    height: 220px;
    overflow: hidden;
}

.item-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.item-card-mini:hover .item-card-image img {
    transform: scale(1.1);
}

.item-card-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #FFB6C1 0%, #FF6B9D 100%);
    display: flex;
    align-items: center;
    justify-content: center;
}

.item-card-placeholder i {
    font-size: 60px;
    color: rgba(255,255,255,0.4);
}

.item-card-body {
    padding: 20px;
}

.item-card-title {
    font-size: 15px;
    font-weight: 600;
    color: #333;
    margin-bottom: 10px;
    min-height: 40px;
}

.item-card-price {
    font-size: 20px;
    font-weight: 700;
    color: #FF6B9D;
    margin-bottom: 15px;
}

.item-card-btn {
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

.item-card-btn:hover {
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
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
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
    .service-title {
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
        // Quantity controls
        const qtyInput = document.querySelector('.qty-input');
        const minusBtn = document.querySelector('.qty-btn.minus');
        const plusBtn = document.querySelector('.qty-btn.plus');

        if (minusBtn && plusBtn && qtyInput) {
            minusBtn.addEventListener('click', function() {
                let v = parseInt(qtyInput.value) || 1;
                if (v > parseInt(qtyInput.min || 1)) {
                    qtyInput.value = v - 1;
                }
            });

            plusBtn.addEventListener('click', function() {
                let v = parseInt(qtyInput.value) || 1;
                const max = parseInt(qtyInput.max || 999);
                if (v < max) {
                    qtyInput.value = v + 1;
                }
            });
        }

        // Cart form submission
        const cartForm = document.querySelector('.add-to-cart-form');
        
        if (cartForm) {
            cartForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const button = this.querySelector('.add-to-cart-btn');
                const originalHtml = button.innerHTML;
                button.disabled = true;
                button.style.opacity = '0.7';
                button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang thêm...';
                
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
                    
                    if (response.redirected || response.status === 401 || response.url.includes('/login')) {
                        window.location.href = '{{ route("login") }}';
                        return;
                    }
                    
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('application/json')) {
                        window.location.href = '{{ route("login") }}';
                        return;
                    }
                    
                    const data = await response.json();
                    
                    if (response.ok) {
                        if (window.updateCartCount) {
                            window.updateCartCount();
                        }
                        
                        button.innerHTML = '<i class="fas fa-check me-2"></i>Đã thêm vào giỏ!';
                        button.style.background = 'linear-gradient(135deg, #28c76f 0%, #22a55d 100%)';
                        
                        setTimeout(() => {
                            button.innerHTML = originalHtml;
                            button.style.background = 'linear-gradient(135deg, #48bb78 0%, #38a169 100%)';
                            button.disabled = false;
                            button.style.opacity = '1';
                        }, 2000);
                        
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
                    button.innerHTML = originalHtml;
                    button.disabled = false;
                    button.style.opacity = '1';
                    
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
        }
    });
</script>
@endpush
