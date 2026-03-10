@extends('layouts.app')

@section('content')
<style>
    .contact-hero {
        background: linear-gradient(135deg, #FFE5EC 0%, #FFF8F3 100%);
        padding: 100px 0 80px;
        margin-bottom: 60px;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
        border: 2px solid #FFD4E5;
    }
    
    .contact-hero::before {
        content: '\f2bb';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        font-size: 300px;
        top: -80px;
        right: -50px;
        opacity: 0.08;
        transform: rotate(-15deg);
    }
    
    .contact-hero h1 {
        font-size: 3rem;
        font-weight: 800;
        color: #FF6B9D;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
    }
    
    .contact-hero p {
        font-size: 1.2rem;
        color: #7F8C8D;
        max-width: 700px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }
    
    .section-title {
        font-size: 2.2rem;
        font-weight: 700;
        color: #2C3E50;
        margin-bottom: 40px;
        position: relative;
        padding-bottom: 15px;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #FF6B9D, #FFA8C5);
        border-radius: 2px;
    }
    
    .contact-card {
        background: white;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        height: 100%;
        border: 2px solid #FFE5EC;
    }
    
    .info-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 30px;
        padding: 20px;
        background: #FFF8F3;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    
    .info-item:hover {
        background: #FFE5EC;
        transform: translateX(5px);
    }
    
    .info-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #FF6B9D, #FFA8C5);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        color: white;
        flex-shrink: 0;
        margin-right: 20px;
        box-shadow: 0 4px 10px rgba(255, 107, 157, 0.3);
    }
    
    .info-content h4 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #2C3E50;
        margin-bottom: 8px;
    }
    
    .info-content p {
        color: #7F8C8D;
        margin-bottom: 0;
        line-height: 1.6;
    }
    
    .contact-form {
        background: white;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 2px solid #FFE5EC;
    }
    
    .form-label {
        font-weight: 600;
        color: #2C3E50;
        margin-bottom: 10px;
    }
    
    .form-control, .form-select {
        border: 2px solid #FFE5EC;
        border-radius: 10px;
        padding: 12px 18px;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #FF6B9D;
        box-shadow: 0 0 0 0.2rem rgba(255, 107, 157, 0.15);
    }
    
    .btn-submit {
        background: linear-gradient(90deg, #FF6B9D, #FFA8C5);
        color: white;
        padding: 14px 40px;
        border-radius: 50px;
        border: none;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(255, 107, 157, 0.3);
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 107, 157, 0.4);
    }
    
    .map-container {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin-top: 60px;
        border: 2px solid #FFE5EC;
    }
    
    .map-container iframe {
        width: 100%;
        height: 450px;
        border: none;
    }
    
    .working-hours {
        background: linear-gradient(135deg, #FFF8F3 0%, #FFE5EC 100%);
        border-radius: 15px;
        padding: 30px;
        margin-top: 30px;
    }
    
    .working-hours h5 {
        color: #FF6B9D;
        font-weight: 700;
        margin-bottom: 20px;
    }
    
    .hours-item {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255, 107, 157, 0.1);
    }
    
    .hours-item:last-child {
        border-bottom: none;
    }
    
    .hours-day {
        font-weight: 600;
        color: #2C3E50;
    }
    
    .hours-time {
        color: #7F8C8D;
    }
    
    @media (max-width: 768px) {
        .contact-hero h1 {
            font-size: 2rem;
        }
        
        .contact-hero p {
            font-size: 1rem;
        }
        
        .section-title {
            font-size: 1.8rem;
        }
        
        .contact-card, .contact-form {
            padding: 30px 20px;
        }
    }
</style>

<div class="container">
    <!-- Hero Section -->
    <div class="contact-hero text-center">
        <h1><i class="fas fa-envelope me-2"></i> Liên hệ với chúng tôi</h1>
        <p>Chúng tôi luôn sẵn sàng lắng nghe và hỗ trợ bạn</p>
    </div>

    <div class="row g-4 mb-5">
        <!-- Contact Information -->
        <div class="col-lg-5">
            <div class="contact-card">
                <h2 class="section-title">Thông tin liên hệ</h2>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="info-content">
                        <h4>Địa chỉ</h4>
                        <p>140 Lê Trọng Tấn, Phường Tây Thạnh, Quận Tân Phú, TP. Hồ Chí Minh</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="info-content">
                        <h4>Điện thoại</h4>
                        <p>Hotline: (84) 1234-5678<br>
                           Hỗ trợ 24/7: (84) 9876-5432</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-content">
                        <h4>Email</h4>
                        <p>Tổng đài: info@petshop.com<br>
                           Hỗ trợ: support@petshop.com</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="fab fa-facebook"></i>
                    </div>
                    <div class="info-content">
                        <h4>Mạng xã hội</h4>
                        <p>Facebook: fb.com/petshop<br>
                           Instagram: @petshop_official</p>
                    </div>
                </div>

                <div class="working-hours">
                    <h5><i class="fas fa-clock me-2"></i> Giờ làm việc</h5>
                    <div class="hours-item">
                        <span class="hours-day">Thứ 2 - Thứ 6</span>
                        <span class="hours-time">8:00 - 18:00</span>
                    </div>
                    <div class="hours-item">
                        <span class="hours-day">Thứ 7</span>
                        <span class="hours-time">8:00 - 17:00</span>
                    </div>
                    <div class="hours-item">
                        <span class="hours-day">Chủ nhật</span>
                        <span class="hours-time">9:00 - 16:00</span>
                    </div>
                    <div class="hours-item">
                        <span class="hours-day">Cấp cứu</span>
                        <span class="hours-time" style="color: #FF6B9D; font-weight: 600;">24/7</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="contact-form">
                <h2 class="section-title">Gửi tin nhắn cho chúng tôi</h2>
                
                <form id="contactForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ auth()->check() && auth()->user()->khachhang ? auth()->user()->khachhang->HoTen : (auth()->check() && auth()->user()->nhanvien ? auth()->user()->nhanvien->HoTen : '') }}" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="phone" name="phone" value="{{ auth()->check() ? auth()->user()->SoDienThoai : '' }}" required>
                        </div>
                        
                        <div class="col-12">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ auth()->check() ? auth()->user()->Email : '' }}" required>
                        </div>
                        
                        <div class="col-12">
                            <label for="subject" class="form-label">Chủ đề <span class="text-danger">*</span></label>
                            <select class="form-select" id="subject" name="subject" required>
                                <option value="">Chọn chủ đề</option>
                                <option value="appointment">Đặt lịch khám</option>
                                <option value="service">Tư vấn dịch vụ</option>
                                <option value="product">Sản phẩm</option>
                                <option value="complaint">Khiếu nại</option>
                                <option value="other">Khác</option>
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <label for="message" class="form-label">Nội dung <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
                        </div>
                        
                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-paper-plane me-2"></i>Gửi tin nhắn
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Map -->
    <div class="map-container">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.1953939973094!2d106.62567931533382!3d10.800667161638178!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752be27d8b4f4d%3A0x92dcba2950430867!2zMTQwIEzDqiBUcuG7jW5nIFThuqVuLCBUw6J5IFRo4bqhbmgsIFTDom4gUGjDuiwgVGjDoG5oIHBo4buRIEjhu5MgQ2jDrSBNaW5oLCBWaeG7h3QgTmFt!5e0!3m2!1svi!2s!4v1637000000000!5m2!1svi!2s"
            loading="lazy">
        </iframe>
    </div>
</div>

<script>
    document.getElementById('contactForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const form = this;
        const submitBtn = form.querySelector('button[type="submit"]');
        const btnText = submitBtn.innerHTML;
        
        // Disable submit button
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang gửi...';
        
        // Get form data
        const formData = new FormData(form);
        
        try {
            const response = await fetch('{{ route("contact.store") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (response.ok && data.success) {
                // Show success message
                Swal.fire({
                    icon: 'success',
                    title: 'Gửi thành công!',
                    text: data.message,
                    confirmButtonText: 'Đóng',
                    confirmButtonColor: '#FF6B9D'
                });
                
                // Reset form
                form.reset();
            } else {
                // Show error message
                let errorMessage = data.message || 'Có lỗi xảy ra. Vui lòng thử lại.';
                
                // Display validation errors if any
                if (data.errors) {
                    const errorList = Object.values(data.errors).flat();
                    errorMessage = errorList.join('<br>');
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi',
                    html: errorMessage,
                    confirmButtonText: 'Đóng',
                    confirmButtonColor: '#FF6B9D'
                });
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Lỗi',
                text: 'Không thể kết nối đến máy chủ. Vui lòng thử lại sau.',
                confirmButtonText: 'Đóng',
                confirmButtonColor: '#FF6B9D'
            });
        } finally {
            // Re-enable submit button
            submitBtn.disabled = false;
            submitBtn.innerHTML = btnText;
        }
    });
</script>
@endsection

