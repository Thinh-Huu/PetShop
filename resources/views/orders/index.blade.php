@extends('layouts.app')

@section('content')
<style>
    .orders-container {
        padding: 40px 0;
        min-height: 70vh;
        background: #FFF8F3;
    }
    
    .page-header {
        background: white;
        color: #2C3E50;
        border-radius: 12px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .page-header h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 8px;
        color: #2C3E50;
    }
    
    .page-header h1 i {
        color: #FF6B9D;
    }
    
    .page-header p {
        color: #7F8C8D;
    }

    /* Filter buttons styling */
    .order-filter-btn {
        background: white;
        border: 1px solid #cbd5e0;
        color: #4a5568;
        padding: 8px 18px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .order-filter-btn:hover {
        border-color: #FF6B9D;
        color: #FF6B9D;
        box-shadow: 0 2px 8px rgba(255, 107, 157, 0.15);
    }

    .order-filter-btn.active {
        background: #FF6B9D;
        color: white;
        border-color: #FF6B9D;
    }

    .orders-filter-label { 
        color: #4a5568; 
        font-weight: 600; 
    }
    
    .order-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        margin-bottom: 20px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .order-card:hover {
        border-color: #FF6B9D;
        box-shadow: 0 4px 12px rgba(255, 107, 157, 0.15);
    }
    
    .order-header {
        background: #fafbfc;
        padding: 20px 25px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .order-id {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2C3E50;
    }
    
    .status-badge {
        padding: 6px 14px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.85rem;
    }
    
    .status-pending { background: #fef3c7; color: #92400e; }
    .status-processing { background: #dbeafe; color: #1e40af; }
    .status-completed { background: #d1fae5; color: #065f46; }
    .status-cancelled { background: #fee2e2; color: #991b1b; }
    
    .order-body { padding: 25px; }
    
    .product-item {
        display: flex;
        align-items: center;
        padding: 15px;
        border-radius: 8px;
        background: #fafbfc;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
    }
    
    .product-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        margin-right: 15px;
    }
    
    .info-section {
        background: #fafbfc;
        border-radius: 8px;
        padding: 18px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
    }
    
    .btn-review {
        background: #f59e0b;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 22px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-review:hover {
        background: #d97706;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .empty-state i {
        font-size: 4rem;
        color: #cbd5e0;
        margin-bottom: 20px;
    }
    
    .empty-state h4 {
        color: #2C3E50;
        font-weight: 700;
        margin-bottom: 15px;
    }
    
    .btn-empty {
        background: #FF6B9D;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 35px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-block;
        text-decoration: none;
    }
    
    .btn-empty:hover {
        background: #FF4081;
        box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);
        color: white;
    }
    
    .btn-empty i {
        font-size: 1rem;
    }
    
    .rate {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-start;
        gap: 5px;
    }
    
    .rate input { display: none; }
    
    .rate label {
        cursor: pointer;
        font-size: 2rem;
        color: #cbd5e0;
    }
    
    .rate label:hover,
    .rate label:hover ~ label,
    .rate input:checked ~ label {
        color: #fbbf24;
    }
    
    .rate label:before { content: '★'; }
</style>

<div class="orders-container">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-receipt me-2"></i>Lịch sử đơn hàng</h1>
            <p class="mb-0 opacity-90">Theo dõi và quản lý các đơn hàng của bạn</p>
        </div>

        <!-- Status filter bar -->
        <div class="mb-4">
            <div class="d-flex gap-2 flex-wrap align-items-center">
                <span class="text-muted me-2">Lọc theo trạng thái:</span>
                @php
                    $allStatuses = ['Tất cả', 'Chờ xác nhận', 'Đang xử lý', 'Đã giao', 'Hoàn thành', 'Đã hủy'];
                @endphp
                @foreach($allStatuses as $s)
                    <button type="button" class="btn btn-outline-primary btn-sm order-filter-btn" data-status="{{ $s }}">{{ $s }}</button>
                @endforeach
            </div>
        </div>

            @if(count($orders) > 0)
                <script>
                    document.addEventListener('DOMContentLoaded', function(){
                        const buttons = document.querySelectorAll('.order-filter-btn');
                        const cards = Array.from(document.querySelectorAll('.order-card'));
                        const setActive = (btn) => {
                            buttons.forEach(b => b.classList.remove('active'));
                            btn.classList.add('active');
                        };

                        const normalize = (s) => (s || '').toString().trim();

                        buttons.forEach(btn => {
                            btn.addEventListener('click', function(){
                                const status = this.dataset.status;
                                setActive(this);
                                if (status === 'Tất cả') {
                                    cards.forEach(c => c.style.display = '');
                                    return;
                                }
                                cards.forEach(c => {
                                    const s = normalize(c.dataset.status);
                                    if (s === status) c.style.display = '';
                                    else c.style.display = 'none';
                                });
                            });
                        });

                        // activate 'Tất cả' by default
                        const defaultBtn = Array.from(buttons).find(b => b.dataset.status === 'Tất cả');
                        if (defaultBtn) setActive(defaultBtn);
                    });
                </script>
            @foreach($orders as $order)
            <div class="order-card" data-status="{{ $order->TrangThaiDonHang ?? 'Không xác định' }}">
                <div class="order-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="order-id">
                                <i class="fas fa-shopping-bag me-2"></i>Đơn hàng #{{ $order->DonHangID }}
                            </h5>
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i>{{ date('d/m/Y H:i', strtotime($order->NgayDat)) }}
                            </small>
                        </div>
                        <div class="col-md-6 text-md-end mt-3 mt-md-0">
                            <h6 class="mb-2" style="color: #43e97b; font-weight: 700; font-size: 1.3rem;">
                                {{ number_format($order->TongTien, 0, ',', '.') }}đ
                            </h6>
                            @php
                                $status = $order->TrangThaiDonHang ?? '';
                                $statusClass = 'status-pending';
                                $statusIcon = '<i class="fas fa-clock me-1"></i>';
                                $statusText = $status;
                                if ($status === 'Chờ xác nhận') {
                                    $statusClass = 'status-pending';
                                    $statusIcon = '<i class="fas fa-clock me-1"></i>';
                                } elseif ($status === 'Đang xử lý') {
                                    $statusClass = 'status-processing';
                                    $statusIcon = '<i class="fas fa-spinner me-1"></i>';
                                } elseif ($status === 'Đã giao') {
                                    $statusClass = 'status-completed';
                                    $statusIcon = '<i class="fas fa-truck me-1"></i>';
                                } elseif ($status === 'Hoàn thành') {
                                    $statusClass = 'status-completed';
                                    $statusIcon = '<i class="fas fa-check-circle me-1"></i>';
                                } elseif ($status === 'Đã hủy') {
                                    $statusClass = 'status-cancelled';
                                    $statusIcon = '<i class="fas fa-times-circle me-1"></i>';
                                }
                            @endphp

                            <span class="status-badge {{ $statusClass }}">{!! $statusIcon !!} {{ $statusText }}</span>
                        </div>
                    </div>
                </div>

                <div class="order-body">
                    <div class="row">
                        <div class="col-lg-7">
                            <h6 class="mb-3" style="font-weight: 700;">
                                <i class="fas fa-box me-2"></i>Sản phẩm
                            </h6>
                            @foreach($order->chitietdonhang as $item)
                            <div class="product-item">
                                @if($item->product->HinhAnhURL)
                                    <img src="{{ asset('storage/' . $item->product->HinhAnhURL) }}" class="product-image" alt="{{ $item->product->Ten }}">
                                @else
                                    <div class="product-image d-flex align-items-center justify-content-center" 
                                         style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                                        <i class="fas fa-box fa-2x text-white"></i>
                                    </div>
                                @endif
                                <div class="flex-grow-1">
                                    <h6 class="mb-1" style="font-weight: 600;">{{ $item->product->Ten }}</h6>
                                    <small class="text-muted">
                                        {{ $item->SoLuong }} x {{ number_format($item->GiaBan, 0, ',', '.') }}đ
                                        @if($item->GiamGia > 0)
                                        <span style="background: #48bb78; color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.75rem;">
                                            -{{ number_format($item->GiamGia, 0, ',', '.') }}đ
                                        </span>
                                        @endif
                                    </small>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="col-lg-5">
                            <div class="info-section">
                                <h6 style="font-weight: 700; margin-bottom: 10px;">
                                    <i class="fas fa-map-marker-alt me-2"></i>Địa chỉ giao hàng
                                </h6>
                                <p class="mb-0">{{ $order->DiaChiGiaoHang }}</p>
                            </div>

                            @if($order->GhiChuKhachHang)
                            <div class="info-section">
                                <h6 style="font-weight: 700; margin-bottom: 10px;">
                                    <i class="fas fa-comment-alt me-2"></i>Ghi chú khách hàng
                                </h6>
                                <p class="mb-0">{{ $order->GhiChuKhachHang }}</p>
                            </div>
                            @endif

                            <div class="info-section">
                                <h6 style="font-weight: 700; margin-bottom: 10px;">
                                    <i class="fas fa-credit-card me-2"></i>Phương thức thanh toán
                                </h6>
                                <p class="mb-0">{{ $order->PhuongThucTT }}</p>
                            </div>

                            @if($order->thanhtoan)
                            <div class="info-section">
                                <h6 style="font-weight: 700; margin-bottom: 10px;">
                                    <i class="fas fa-money-check-alt me-2"></i>Thông tin thanh toán
                                </h6>
                                <p class="mb-0">
                                    Đã thanh toán: {{ number_format($order->thanhtoan->SoTienTT, 0, ',', '.') }}đ<br>
                                    Ngày: {{ date('d/m/Y H:i', strtotime($order->thanhtoan->NgayThanhToan)) }}<br>
                                    Hình thức: {{ $order->thanhtoan->HinhThucTT }}
                                </p>
                            </div>
                            @endif

                            @if($order->nhanvienxuly)
                            <div class="info-section">
                                <h6 style="font-weight: 700; margin-bottom: 10px;">
                                    <i class="fas fa-user-tie me-2"></i>Người lập phiếu
                                </h6>
                                <p class="mb-0">
                                    <strong>Họ tên:</strong> {{ $order->nhanvienxuly->HoTen ?? '—' }}<br>
                                    @if($order->nhanvienxuly->taikhoan)
                                        <strong>Email:</strong> {{ $order->nhanvienxuly->taikhoan->Email ?? '—' }}
                                    @endif
                                </p>
                            </div>
                            @endif

                            @if($order->TrangThaiDonHang == 'Hoàn thành')
                                @if(!empty($order->reviews_sent) && $order->reviews_sent)
                                    <button type="button" class="btn btn-outline-secondary w-100 mb-2" data-bs-toggle="modal"
                                        data-bs-target="#ratingModal{{ $order->DonHangID }}">
                                        <i class="fas fa-eye me-2"></i>Xem đánh giá đã gửi
                                    </button>
                                @else
                                    <button type="button" class="btn btn-review w-100 mb-2" data-bs-toggle="modal"
                                        data-bs-target="#ratingModal{{ $order->DonHangID }}">
                                        <i class="fas fa-star me-2"></i>Đánh giá sản phẩm
                                    </button>
                                @endif
                            <a href="{{ route('orders.print', $order->DonHangID) }}" class="btn btn-success w-100" target="_blank" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 12px; padding: 12px 24px; font-weight: 600; transition: all 0.3s ease;">
                                <i class="fas fa-print me-2"></i>In hóa đơn
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>


            <!-- Rating Modal -->
            <div class="modal fade" id="ratingModal{{ $order->DonHangID }}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" style="border: none; border-radius: 15px; overflow: hidden;">
                        <div class="modal-header" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; border: none; padding: 25px 30px;">
                            <h5 class="modal-title" style="font-weight: 700;">
                                <i class="fas fa-star me-2"></i>Đánh giá sản phẩm
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body" style="padding: 30px;">
                            @if(!empty($order->reviews_sent) && $order->reviews_sent)
                                {{-- Show submitted reviews (read-only) --}}
                                @foreach($order->reviews as $rev)
                                    <div style="background: #f7fafc; border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                                        <div class="d-flex align-items-center mb-3">
                                            @php
                                                $prod = \App\Models\DichVuSanPham::find($rev->DV_SPID);
                                            @endphp
                                            @if(!empty($prod) && $prod->HinhAnhURL)
                                                <img src="{{ asset('storage/' . $prod->HinhAnhURL) }}" style="width:60px;height:60px;border-radius:10px;object-fit:cover;" alt="{{ $prod->Ten }}">
                                            @else
                                                <div style="width:60px;height:60px;border-radius:10px;background:linear-gradient(135deg,#43e97b,#38f9d7);display:flex;align-items:center;justify-content:center;">
                                                    <i class="fas fa-box text-white fa-lg"></i>
                                                </div>
                                            @endif
                                            <h6 class="ms-3 mb-0" style="font-weight:600;color:#2d3748;">{{ optional($prod)->Ten ?? 'Sản phẩm' }}</h6>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Đánh giá:</strong>
                                            @for($i=0;$i<5;$i++)
                                                @if($i < $rev->SoSao)
                                                    <i class="fas fa-star text-warning"></i>
                                                @else
                                                    <i class="far fa-star text-muted"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <div>
                                            <p class="mb-0">{{ $rev->BinhLuan }}</p>
                                        </div>
                                        <div class="text-end mt-2"><small class="text-muted">{{ date('d/m/Y H:i', strtotime($rev->NgayDanhGia)) }}</small></div>
                                    </div>
                                @endforeach
                            @else
                                <form action="{{ route('reviews.store') }}" method="POST" class="rating-form">
                                    @csrf
                                    <input type="hidden" name="order_id" value="{{ $order->DonHangID }}">

                                    @foreach($order->chitietdonhang as $item)
                                    <div style="background: #f7fafc; border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                                        <div class="d-flex align-items-center mb-3">
                                            @if($item->product->HinhAnhURL)
                                                <img src="{{ asset('storage/' . $item->product->HinhAnhURL) }}" 
                                                     style="width: 60px; height: 60px; border-radius: 10px; object-fit: cover;" 
                                                     alt="{{ $item->product->Ten }}">
                                            @else
                                                <div style="width: 60px; height: 60px; border-radius: 10px; background: linear-gradient(135deg, #43e97b, #38f9d7); display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-box text-white fa-lg"></i>
                                                </div>
                                            @endif
                                            <h6 class="ms-3 mb-0" style="font-weight: 600; color: #2d3748;">{{ $item->product->Ten }}</h6>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label" style="font-weight: 600; color: #2d3748; margin-bottom: 10px;">
                                                <i class="fas fa-star me-1" style="color: #ffc700;"></i>Đánh giá của bạn
                                            </label>
                                            <div class="rate">
                                                @for($i = 5; $i >= 1; $i--)
                                                @php $starId = 'star' . $i . '-' . $item->product->DV_SPID . '-' . $order->DonHangID; @endphp
                                                <input type="radio" id="{{ $starId }}"
                                                    name="rating[{{ $item->product->DV_SPID }}]" value="{{ $i }}">
                                                <label for="{{ $starId }}" title="{{ $i }} sao"></label>
                                                @endfor
                                            </div>
                                        </div>

                                        <div class="mb-0">
                                            <label class="form-label" style="font-weight: 600; color: #2d3748;">
                                                <i class="fas fa-comment-dots me-1"></i>Nhận xét
                                            </label>
                                            <textarea class="form-control" name="comment[{{ $item->product->DV_SPID }}]" rows="3"
                                                      placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm..."
                                                      style="border: 2px solid #e2e8f0; border-radius: 10px; resize: none; transition: all 0.3s;"
                                                      onfocus="this.style.borderColor='#43e97b'; this.style.boxShadow='0 0 0 3px rgba(67, 233, 123, 0.1)'"
                                                      onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'"></textarea>
                                        </div>
                                    </div>
                                    @endforeach

                                    <div class="text-end pt-3">
                                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal"
                                                style="border-radius: 10px; padding: 10px 25px;">
                                            <i class="fas fa-times me-1"></i>Hủy
                                        </button>
                                        <button type="submit" class="btn" 
                                                style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); 
                                                       color: white; border: none; border-radius: 10px; padding: 10px 25px;
                                                       font-weight: 600; transition: all 0.3s;"
                                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 5px 15px rgba(67, 233, 123, 0.3)'"
                                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                                            <i class="fas fa-paper-plane me-2"></i>Gửi đánh giá
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="empty-state">
                <i class="fas fa-shopping-bag"></i>
                <h4>Chưa có đơn hàng nào</h4>
                <p>Bạn chưa có đơn hàng nào. Hãy khám phá các sản phẩm tuyệt vời của chúng tôi!</p>
                <a href="{{ route('home') }}" class="btn btn-empty">
                    <i class="fas fa-shopping-cart me-2"></i>Bắt đầu mua sắm
                </a>
            </div>
        @endif
    </div>
</div>

<style>
    .rate {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
    }

    .rate:not(:checked)>input {
        position: absolute;
        visibility: hidden;
    }

    .rate:not(:checked)>label {
        float: right;
        width: 30px;
        padding: 0 5px;
        overflow: hidden;
        white-space: nowrap;
        cursor: pointer;
        font-size: 20px;
        color: #ccc;
    }

    .rate:not(:checked)>label:before {
        content: '★ ';
    }

    .rate>input:checked~label {
        color: #ffc700;
    }

    .rate:not(:checked)>label:hover,
    .rate:not(:checked)>label:hover~label {
        color: #ffc700;
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Helper: ensure SweetAlert2 (Swal) is available, otherwise load from CDN
    function ensureSwal() {
        if (window.Swal) return Promise.resolve(window.Swal);
        return new Promise((resolve) => {
            const s = document.createElement('script');
            s.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
            s.onload = () => resolve(window.Swal);
            s.onerror = () => {
                console.warn('Failed to load SweetAlert2. Falling back to alert()');
                resolve(null);
            };
            document.head.appendChild(s);
        });
    }

    async function showSwal(type, title, text, opts = {}) {
        const swal = await ensureSwal();
        if (swal) {
            return swal.fire(Object.assign({ icon: type, title: title, text: text }, opts));
        }
        // fallback
        alert((title ? title + '\n' : '') + (text || ''));
        return null;
    }

    // Handle rating form submit via AJAX to /api/v1/reviews (one request per product)
    document.querySelectorAll('.rating-form').forEach(function(form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const orderInput = form.querySelector('input[name="order_id"]');
            const orderId = orderInput ? orderInput.value : null;
            if (!orderId) {
                await showSwal('error', 'Lỗi', 'Không tìm thấy thông tin đơn hàng');
                return;
            }

            // collect rating groups
            const radios = Array.from(form.querySelectorAll('input[type="radio"][name^="rating"]'));
            const names = Array.from(new Set(radios.map(r => r.name)));
            const missing = [];
            const reviews = [];

            names.forEach(function(name) {
                const checked = form.querySelector('input[name="' + name + '"]:checked');
                // extract DV_SPID from name like rating[123]
                const m = name.match(/rating\[(\d+)\]/);
                const dv = m ? m[1] : null;
                const commentEl = form.querySelector('textarea[name="comment[' + dv + ']"]');
                const comment = commentEl ? commentEl.value.trim() : null;
                if (!checked) {
                    missing.push(dv);
                } else if (dv) {
                    reviews.push({
                        DV_SPID: parseInt(dv),
                        DonHangID: parseInt(orderId),
                        SoSao: parseInt(checked.value),
                        BinhLuan: comment
                    });
                }
            });

            if (missing.length > 0) {
                // friendly message and scroll
                await showSwal('warning', 'Thiếu thông tin', 'Vui lòng chọn số sao cho tất cả sản phẩm trước khi gửi.');
                const firstMissing = missing[0];
                const el = form.querySelector('input[name="rating[' + firstMissing + ']"]');
                if (el) el.scrollIntoView({behavior: 'smooth', block: 'center'});
                return;
            }

            if (reviews.length === 0) {
                await showSwal('info', 'Không có đánh giá', 'Không có đánh giá để gửi');
                return;
            }

            // disable form buttons while submitting
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) { submitBtn.disabled = true; }

            try {
                const meta = document.querySelector('meta[name="csrf-token"]');
                const csrf = meta ? meta.getAttribute('content') : null;
                if (!csrf) {
                    await showSwal('error', 'CSRF token missing', 'Thiếu CSRF token trên trang. Vui lòng làm mới trang hoặc kiểm tra layout.');
                    return;
                }

                for (const payload of reviews) {
                    const res = await fetch('/api/v1/reviews', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify(payload)
                    });

                    const data = await res.json().catch(() => null);
                    if (!res.ok) {
                        // prefer server message if available
                        const msg = (data && data.message) ? data.message : (data && data.errors ? JSON.stringify(data.errors) : 'Lỗi khi gửi đánh giá');
                        throw new Error(msg);
                    }
                }

                // success: close modal
                const modalEl = form.closest('.modal');
                if (modalEl) {
                    const m = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                    m.hide();
                }
                await showSwal('success', 'Thành công', 'Gửi đánh giá thành công. Cảm ơn bạn!', { timer: 1600, showConfirmButton: false });
                window.location.reload();
            } catch (err) {
                console.error('Review submit error', err);
                await showSwal('error', 'Lỗi khi gửi đánh giá', err.message || 'Có lỗi xảy ra khi gửi đánh giá');
            } finally {
                if (submitBtn) { submitBtn.disabled = false; }
            }
        });
    });
});
</script>

@endsection