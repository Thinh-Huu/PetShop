@extends('layouts.app')

@section('content')
<style>
    .payment-container {
        padding: 60px 0;
        min-height: 70vh;
    }
    
    .success-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        padding: 50px;
        text-align: center;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .success-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        animation: scaleIn 0.5s ease-out;
    }
    
    .success-icon i {
        font-size: 3rem;
        color: white;
    }
    
    @keyframes scaleIn {
        from {
            transform: scale(0);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }
    
    .success-title {
        font-size: 2rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 15px;
    }
    
    .success-message {
        color: #718096;
        font-size: 1.1rem;
        margin-bottom: 30px;
    }
    
    .order-info {
        background: #f7fafc;
        border-radius: 15px;
        padding: 25px;
        margin: 30px 0;
        text-align: left;
    }
    
    .order-info-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .order-info-row:last-child {
        border-bottom: none;
    }
    
    .order-info-label {
        font-weight: 600;
        color: #4a5568;
    }
    
    .order-info-value {
        color: #2d3748;
        font-weight: 500;
    }
    
    .btn-primary-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 15px 40px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        margin: 10px;
    }
    
    .btn-primary-gradient:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .btn-secondary-gradient {
        background: white;
        color: #667eea;
        border: 2px solid #667eea;
        border-radius: 12px;
        padding: 15px 40px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        margin: 10px;
    }
    
    .btn-secondary-gradient:hover {
        background: #f7fafc;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.2);
    }
</style>

<div class="payment-container">
    <div class="container">
        <div class="success-card">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            
            <h1 class="success-title">Thanh toán thành công!</h1>
            <p class="success-message">
                Cảm ơn bạn đã tin tưởng sử dụng dịch vụ của chúng tôi. 
                Đơn hàng của bạn đã được xác nhận và đang được xử lý.
            </p>
            
            @if($order)
            <div class="order-info">
                <div class="order-info-row">
                    <span class="order-info-label">
                        <i class="fas fa-receipt me-2"></i>Mã đơn hàng
                    </span>
                    <span class="order-info-value">#{{ $order->DonHangID }}</span>
                </div>
                <div class="order-info-row">
                    <span class="order-info-label">
                        <i class="fas fa-calendar me-2"></i>Ngày đặt
                    </span>
                    <span class="order-info-value">{{ \Carbon\Carbon::parse($order->NgayDat)->format('d/m/Y H:i') }}</span>
                </div>
                <div class="order-info-row">
                    <span class="order-info-label">
                        <i class="fas fa-money-bill-wave me-2"></i>Tổng tiền
                    </span>
                    <span class="order-info-value">{{ number_format($order->TongTien, 0, ',', '.') }}đ</span>
                </div>
                @if($order->thanhtoan)
                <div class="order-info-row">
                    <span class="order-info-label">
                        <i class="fas fa-credit-card me-2"></i>Phương thức thanh toán
                    </span>
                    <span class="order-info-value">{{ $order->thanhtoan->PhuongThucThanhToan }}</span>
                </div>
                @endif
                <div class="order-info-row">
                    <span class="order-info-label">
                        <i class="fas fa-truck me-2"></i>Trạng thái
                    </span>
                    <span class="order-info-value text-success">
                        <i class="fas fa-check-circle me-1"></i>Đang xử lý
                    </span>
                </div>
            </div>
            @endif
            
            <div class="mt-4">
                <a href="{{ route('orders') }}" class="btn btn-primary-gradient">
                    <i class="fas fa-list me-2"></i>Xem đơn hàng của tôi
                </a>
                <a href="{{ route('home') }}" class="btn btn-secondary-gradient">
                    <i class="fas fa-home me-2"></i>Về trang chủ
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    // Play success sound (optional)
    document.addEventListener('DOMContentLoaded', function() {
        // Show success notification using Swal if available
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Thanh toán thành công!',
                text: 'Đơn hàng của bạn đang được xử lý.',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
</script>
@endsection
