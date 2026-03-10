@extends('layouts.app')

@section('content')
<style>
    .payment-container {
        padding: 60px 0;
        min-height: 70vh;
    }
    
    .failed-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        padding: 50px;
        text-align: center;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .failed-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        animation: shakeIn 0.6s ease-out;
    }
    
    .failed-icon i {
        font-size: 3rem;
        color: white;
    }
    
    @keyframes shakeIn {
        0%, 100% {
            transform: translateX(0);
        }
        10%, 30%, 50%, 70%, 90% {
            transform: translateX(-10px);
        }
        20%, 40%, 60%, 80% {
            transform: translateX(10px);
        }
    }
    
    .failed-title {
        font-size: 2rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 15px;
    }
    
    .failed-message {
        color: #718096;
        font-size: 1.1rem;
        margin-bottom: 30px;
    }
    
    .error-info {
        background: #fff5f5;
        border: 1px solid #feb2b2;
        border-radius: 15px;
        padding: 20px;
        margin: 30px 0;
    }
    
    .error-code {
        color: #c53030;
        font-weight: 600;
        font-size: 1rem;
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
    
    .btn-danger-gradient {
        background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 15px 40px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        margin: 10px;
    }
    
    .btn-danger-gradient:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(245, 101, 101, 0.4);
        color: white;
    }
    
    .btn-secondary-outline {
        background: white;
        color: #718096;
        border: 2px solid #cbd5e0;
        border-radius: 12px;
        padding: 15px 40px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        margin: 10px;
    }
    
    .btn-secondary-outline:hover {
        background: #f7fafc;
        border-color: #a0aec0;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
</style>

<div class="payment-container">
    <div class="container">
        <div class="failed-card">
            <div class="failed-icon">
                <i class="fas fa-times"></i>
            </div>
            
            <h1 class="failed-title">Thanh toán thất bại</h1>
            <p class="failed-message">
                Rất tiếc, thanh toán của bạn không thành công. 
                Vui lòng thử lại hoặc chọn phương thức thanh toán khác.
            </p>
            
            <div class="error-info">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <span class="error-code">
                    @php
                        $errorMessages = [
                            '07' => 'Giao dịch bị nghi ngờ (liên quan tới lừa đảo, giao dịch bất thường)',
                            '09' => 'Thẻ/Tài khoản của khách hàng chưa đăng ký dịch vụ InternetBanking tại ngân hàng',
                            '10' => 'Khách hàng xác thực thông tin thẻ/tài khoản không đúng quá 3 lần',
                            '11' => 'Đã hết hạn chờ thanh toán. Xin quý khách vui lòng thực hiện lại giao dịch',
                            '12' => 'Thẻ/Tài khoản của khách hàng bị khóa',
                            '13' => 'Quý khách nhập sai mật khẩu xác thực giao dịch (OTP)',
                            '24' => 'Khách hàng hủy giao dịch',
                            '51' => 'Tài khoản của quý khách không đủ số dư để thực hiện giao dịch',
                            '65' => 'Tài khoản của Quý khách đã vượt quá hạn mức giao dịch trong ngày',
                            '75' => 'Ngân hàng thanh toán đang bảo trì',
                            '79' => 'KH nhập sai mật khẩu thanh toán quá số lần quy định',
                            'amount_mismatch' => 'Số tiền thanh toán không khớp',
                            'order_not_found' => 'Không tìm thấy đơn hàng',
                            'invalid_signature' => 'Chữ ký không hợp lệ',
                            'system_error' => 'Lỗi hệ thống',
                            'update_failed' => 'Không thể cập nhật trạng thái đơn hàng',
                            'unknown' => 'Lỗi không xác định'
                        ];
                        
                        $errorMsg = $errorMessages[$errorCode] ?? 'Lỗi thanh toán: ' . $errorCode;
                    @endphp
                    {{ $errorMsg }}
                </span>
            </div>
            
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
                        <i class="fas fa-money-bill-wave me-2"></i>Tổng tiền
                    </span>
                    <span class="order-info-value">{{ number_format($order->TongTien, 0, ',', '.') }}đ</span>
                </div>
                <div class="order-info-row">
                    <span class="order-info-label">
                        <i class="fas fa-truck me-2"></i>Trạng thái đơn hàng
                    </span>
                    <span class="order-info-value text-warning">
                        <i class="fas fa-clock me-1"></i>Chờ thanh toán
                    </span>
                </div>
            </div>
            
            <div class="mt-4">
                <button onclick="retryPayment({{ $order->DonHangID }})" class="btn btn-danger-gradient">
                    <i class="fas fa-redo me-2"></i>Thanh toán lại
                </button>
                <a href="{{ route('orders') }}" class="btn btn-secondary-outline">
                    <i class="fas fa-list me-2"></i>Xem đơn hàng
                </a>
            </div>
            @else
            <div class="mt-4">
                <a href="{{ route('home') }}" class="btn btn-secondary-outline">
                    <i class="fas fa-home me-2"></i>Về trang chủ
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Show error notification
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Thanh toán thất bại',
                text: 'Vui lòng thử lại hoặc chọn phương thức thanh toán khác.',
                confirmButtonText: 'Đã hiểu',
                confirmButtonColor: '#f56565'
            });
        }
    });
    
    // Retry payment function
    async function retryPayment(orderId) {
        if (!orderId) {
            Swal.fire({
                icon: 'error',
                title: 'Lỗi',
                text: 'Không tìm thấy mã đơn hàng',
                confirmButtonColor: '#f56565'
            });
            return;
        }
        
        try {
            Swal.fire({
                title: 'Đang xử lý...',
                text: 'Vui lòng đợi',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            const response = await fetch('/api/v1/payment/retry', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    order_id: orderId
                })
            });
            
            const result = await response.json();
            
            if (result.code === '00' && result.data) {
                // Redirect to VNPay
                window.location.href = result.data;
            } else {
                throw new Error(result.message || 'Không thể khởi tạo thanh toán');
            }
        } catch (error) {
            console.error('Retry payment error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Lỗi',
                text: error.message || 'Không thể thực hiện thanh toán lại',
                confirmButtonColor: '#f56565'
            });
        }
    }
</script>
@endsection
