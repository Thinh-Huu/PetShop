@extends('layouts.app')

@section('content')
<style>
    .auth-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        background: #FFF8F3;
        margin: -1rem -0.5rem;
        padding: 2rem 0.5rem;
        width: 100vw;
        max-width: 100%;
        overflow-x: hidden;
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
    }
    
    .auth-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        overflow: hidden;
    }
    
    .auth-header {
        background: #FF6B9D;
        color: white;
        padding: 40px;
        text-align: center;
    }
    
    .auth-header h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .auth-header p {
        opacity: 0.9;
        margin-bottom: 0;
    }
    
    .auth-body {
        padding: 40px;
    }
    
    .form-floating > .form-control {
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        padding: 1rem 0.75rem;
        height: calc(3.5rem + 2px);
    }
    
    .form-floating > .form-control:focus {
        border-color: #FF6B9D;
        box-shadow: 0 0 0 0.2rem rgba(255,107,157,0.18);
    }
    
    .form-floating > label {
        padding: 1rem 0.75rem;
    }
    
    .form-floating > textarea.form-control {
        height: auto;
        min-height: 100px;
    }
    
    .btn-register {
        background: #FF6B9D;
        border: none;
        border-radius: 12px;
        padding: 15px;
        font-weight: 600;
        font-size: 1.1rem;
        color: white;
        width: 100%;
        transition: all 0.3s ease;
    }
    
    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(255,107,157,0.25);
    }
    
    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 30px 0;
    }
    
    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .divider span {
        padding: 0 15px;
        color: #718096;
        font-size: 0.9rem;
    }
    
    .login-link {
        text-align: center;
        margin-top: 20px;
    }
    
    .login-link a {
        color: #FF6B9D;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .login-link a:hover {
        color: #FF4B84;
        text-decoration: underline;
    }
    
    .alert-modern {
        border: none;
        border-radius: 12px;
        padding: 15px 20px;
        margin-bottom: 20px;
    }
    
    .alert-danger {
        background: #f8d7da;
        color: #721c24;
    }
    
    .progress-indicator {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
    }
    
    .progress-step {
        flex: 1;
        text-align: center;
        padding: 10px;
        position: relative;
    }
    
    .progress-step::before {
        content: '';
        position: absolute;
        top: 15px;
        left: 50%;
        width: 100%;
        height: 2px;
        background: #e2e8f0;
        z-index: -1;
    }
    
    .progress-step:first-child::before {
        display: none;
    }
    
    .step-icon {
        width: 40px;
        height: 40px;
        background: #e2e8f0;
        color: #718096;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .progress-step.active .step-icon {
        background: #FF6B9D;
        color: white;
    }
</style>

<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <div class="auth-card">
                    <div class="auth-header">
                        <i class="fas fa-user-plus fa-3x mb-3"></i>
                        <h2>Tạo tài khoản mới</h2>
                        <p>Đăng ký để trải nghiệm dịch vụ tốt nhất cho thú cưng</p>
                    </div>

                    <div class="auth-body">
                        @if (session('success'))
                            <div class="alert alert-success alert-modern">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-modern">
                                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger alert-modern">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div id="error-message" class="alert alert-danger alert-modern d-none">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <span id="error-text"></span>
                        </div>

                        <div id="success-message" class="alert alert-success alert-modern d-none">
                            <i class="fas fa-check-circle me-2"></i>
                            <span id="success-text"></span>
                        </div>

                        <form id="registerForm" onsubmit="handleRegister(event)">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="text" 
                                               class="form-control" 
                                               id="fullname" 
                                               name="fullname" 
                                               placeholder="Họ và tên"
                                               required>
                                        <label for="fullname">
                                            <i class="fas fa-user me-2"></i>Họ và tên
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="email" 
                                               class="form-control" 
                                               id="email" 
                                               name="email" 
                                               placeholder="Email"
                                               required>
                                        <label for="email">
                                            <i class="fas fa-envelope me-2"></i>Email
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="tel" 
                                               class="form-control" 
                                               id="phone" 
                                               name="phone" 
                                               placeholder="Số điện thoại"
                                               required>
                                        <label for="phone">
                                            <i class="fas fa-phone me-2"></i>Số điện thoại
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <textarea class="form-control" 
                                                  id="address" 
                                                  name="address" 
                                                  placeholder="Địa chỉ"
                                                  style="height: 58px;"></textarea>
                                        <label for="address">
                                            <i class="fas fa-map-marker-alt me-2"></i>Địa chỉ giao hàng
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="password" 
                                               class="form-control" 
                                               id="password" 
                                               name="password" 
                                               placeholder="Mật khẩu"
                                               required>
                                        <label for="password">
                                            <i class="fas fa-lock me-2"></i>Mật khẩu
                                        </label>
                                    </div>
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>Tối thiểu 6 ký tự
                                    </small>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="password" 
                                               class="form-control" 
                                               id="password_confirmation" 
                                               name="password_confirmation" 
                                               placeholder="Xác nhận mật khẩu"
                                               required>
                                        <label for="password_confirmation">
                                            <i class="fas fa-lock me-2"></i>Xác nhận mật khẩu
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-register">
                                <i class="fas fa-user-check me-2"></i>Tạo tài khoản
                            </button>

                            <div class="divider">
                                <span>HOẶC</span>
                            </div>

                            <div class="login-link">
                                Đã có tài khoản? 
                                <a href="{{ route('login') }}">
                                    Đăng nhập ngay <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Helper to create OTP UI
    function showOtpForm(email) {
        let isVerified = false;
        let countdown = 60;
        let countdownTimer = null;
        let hasAttempted = false;
        
        const container = document.querySelector('.auth-body');
        const form = document.getElementById('registerForm');
        form.innerHTML = `
            <div class="mb-3">
                <h5>Nhập mã xác thực (OTP)</h5>
                <p class="text-muted">Mã OTP đã được gửi tới email <strong>${email}</strong>. Vui lòng kiểm tra hộp thư và nhập mã 6 chữ số.</p>
            </div>
            <div id="otp-inputs" class="d-flex justify-content-between mb-2" style="gap:8px;">
                <input inputmode="numeric" maxlength="1" class="form-control text-center" style="width:54px;" />
                <input inputmode="numeric" maxlength="1" class="form-control text-center" style="width:54px;" />
                <input inputmode="numeric" maxlength="1" class="form-control text-center" style="width:54px;" />
                <input inputmode="numeric" maxlength="1" class="form-control text-center" style="width:54px;" />
                <input inputmode="numeric" maxlength="1" class="form-control text-center" style="width:54px;" />
                <input inputmode="numeric" maxlength="1" class="form-control text-center" style="width:54px;" />
            </div>
            <div class="text-end mb-3">
                <button type="button" id="clearOtpBtn" class="btn btn-link btn-sm p-0 text-muted" style="font-size: 0.875rem;">
                    <i class="fas fa-times me-1"></i>Xóa tất cả
                </button>
            </div>
            <div class="mb-2">
                <button id="verifyOtpBtn" class="btn btn-register w-100">
                    <i class="fas fa-check me-2"></i>Xác nhận mã
                </button>
            </div>
            <div id="otp-resend-section" class="text-center mt-3">
                <span id="otp-countdown" class="text-muted"></span>
                <button id="resendOtpBtn" class="btn btn-link p-0 align-baseline d-none" type="button">
                    <i class="fas fa-redo me-1"></i>Gửi lại mã OTP
                </button>
            </div>
            <div class="text-center mt-2">
                <a href="/register" id="backToRegister">Quay lại đăng ký</a>
            </div>
        `;

        const inputs = Array.from(document.querySelectorAll('#otp-inputs input'));
        
        // Clear all OTP inputs
        document.getElementById('clearOtpBtn').addEventListener('click', () => {
            inputs.forEach(input => {
                input.value = '';
            });
            inputs[0].focus();
        });
        
        // Handle paste event on first input
        inputs[0].addEventListener('paste', (e) => {
            e.preventDefault();
            const pastedData = (e.clipboardData || window.clipboardData).getData('text');
            const digits = pastedData.replace(/[^0-9]/g, '').slice(0, 6);
            
            // Fill inputs with pasted digits
            digits.split('').forEach((digit, i) => {
                if (inputs[i]) {
                    inputs[i].value = digit;
                }
            });
            
            // Focus on last filled input or next empty
            const nextEmpty = inputs.findIndex((inp, i) => i >= digits.length && !inp.value);
            if (nextEmpty > 0) {
                inputs[nextEmpty].focus();
            } else if (digits.length === 6) {
                inputs[5].focus();
                // Auto verify if 6 digits
                document.getElementById('verifyOtpBtn')?.click();
            } else {
                inputs[digits.length]?.focus();
            }
        });
        
        inputs.forEach((input, idx) => {
            input.addEventListener('input', (e) => {
                const val = e.target.value.replace(/[^0-9]/g, '');
                e.target.value = val;
                if (val && idx < inputs.length - 1) inputs[idx + 1].focus();
            });
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !e.target.value && idx > 0) {
                    inputs[idx - 1].focus();
                }
            });
        });

        // Start countdown function
        function startCountdown() {
            countdown = 60;
            const countdownEl = document.getElementById('otp-countdown');
            const resendBtn = document.getElementById('resendOtpBtn');
            
            if (countdownTimer) clearInterval(countdownTimer);
            
            resendBtn.classList.add('d-none');
            countdownEl.classList.remove('d-none');
            
            countdownTimer = setInterval(() => {
                countdown--;
                if (countdown > 0) {
                    countdownEl.textContent = `Gửi lại mã sau ${countdown}s`;
                } else {
                    clearInterval(countdownTimer);
                    countdownEl.classList.add('d-none');
                    resendBtn.classList.remove('d-none');
                }
            }, 1000);
        }
        
        // Start countdown initially
        startCountdown();

        document.getElementById('verifyOtpBtn').addEventListener('click', async (ev) => {
            ev.preventDefault();
            
            // Don't allow verification if already verified
            if (isVerified) return;
            
            const code = inputs.map(i => i.value).join('');
            const errorDiv = document.getElementById('error-message');
            const errorText = document.getElementById('error-text');
            const successDiv = document.getElementById('success-message');
            const successText = document.getElementById('success-text');
            const verifyBtn = document.getElementById('verifyOtpBtn');
            errorDiv.classList.add('d-none');
            successDiv.classList.add('d-none');

            if (code.length !== 6) {
                errorText.textContent = 'Vui lòng nhập đủ 6 chữ số mã OTP.';
                errorDiv.classList.remove('d-none');
                return;
            }

            // Disable button and show loading
            verifyBtn.disabled = true;
            verifyBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang xác thực...';

            try {
                // Step 1: Verify OTP
                const resp = await fetch('/api/v1/auth/register/verify-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ Email: email, code })
                });

                const data = await resp.json();
                if (!resp.ok) {
                    if (data.errors) {
                        const msgs = Object.values(data.errors).flat().join(', ');
                        throw new Error(msgs);
                    }
                    throw new Error(data.message || 'Xác thực thất bại');
                }

                // Step 2: If OTP is verified, finalize registration
                if (data.success && data.need_confirmation) {
                    verifyBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang tạo tài khoản...';
                    
                    const finalizeResp = await fetch('/api/v1/auth/register/finalize', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ Email: email })
                    });

                    const finalizeData = await finalizeResp.json();
                    if (!finalizeResp.ok) {
                        throw new Error(finalizeData.message || 'Không thể tạo tài khoản');
                    }

                    // Mark as verified and disable inputs
                    isVerified = true;
                    inputs.forEach(input => {
                        input.disabled = true;
                        input.style.backgroundColor = '#e8f5e9';
                    });
                    verifyBtn.disabled = true;
                    verifyBtn.innerHTML = '<i class="fas fa-check-circle me-2"></i>Đã xác thực';
                    verifyBtn.classList.remove('btn-register');
                    verifyBtn.classList.add('btn-success');

                    successText.textContent = 'Đăng ký thành công! Chuyển hướng đến trang đăng nhập...';
                    successDiv.classList.remove('d-none');
                    setTimeout(() => window.location.href = '/login?registered=1', 1200);
                } else {
                    throw new Error('Phản hồi không hợp lệ từ server');
                }
            } catch (err) {
                // Re-enable button on error
                verifyBtn.disabled = false;
                verifyBtn.innerHTML = '<i class="fas fa-check me-2"></i>Xác nhận mã';
                
                // Clear OTP inputs
                inputs.forEach(input => input.value = '');
                inputs[0].focus();
                
                // Show error
                errorText.textContent = err.message || 'Xác thực thất bại';
                errorDiv.classList.remove('d-none');
                
                // Start countdown and show resend button after first wrong attempt
                if (!hasAttempted) {
                    hasAttempted = true;
                    // Show resend section if countdown is over
                    if (countdown <= 0) {
                        document.getElementById('otp-countdown').classList.add('d-none');
                        document.getElementById('resendOtpBtn').classList.remove('d-none');
                    }
                    startCountdown();
                }
            }
        });
        
        // Resend OTP handler
        document.getElementById('resendOtpBtn').addEventListener('click', async (e) => {
            e.preventDefault();
            
            // Don't allow resend if already verified
            if (isVerified) return;
            
            const resendBtn = e.target;
            resendBtn.disabled = true;
            resendBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang gửi...';

            try {
                const resp = await fetch('/api/v1/auth/register/resend-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ Email: email })
                });
                const data = await resp.json();
                if (!resp.ok) {
                    throw new Error(data.message || 'Không thể gửi lại mã OTP');
                }
                Swal.fire({ icon: 'success', title: 'Thành công', text: 'Đã gửi lại mã OTP. Vui lòng kiểm tra email.' });
                // Clear inputs
                inputs.forEach(input => input.value = '');
                inputs[0].focus();
                startCountdown();
            } catch (err) {
                Swal.fire({ icon: 'error', title: 'Lỗi', text: err.message || 'Gửi lại mã OTP thất bại' });
            } finally {
                resendBtn.disabled = false;
                resendBtn.innerHTML = '<i class="fas fa-redo me-1"></i>Gửi lại mã OTP';
            }
        });

        // Back link reloads page
        document.getElementById('backToRegister').addEventListener('click', (e) => {
            e.preventDefault();
            window.location.reload();
        });
    }

    async function handleRegister(event) {
        event.preventDefault();

        const form = event.target;
        const errorDiv = document.getElementById('error-message');
        const errorText = document.getElementById('error-text');
        const successDiv = document.getElementById('success-message');
        const successText = document.getElementById('success-text');
        
        // Hide all alerts
        errorDiv.classList.add('d-none');
        successDiv.classList.add('d-none');

        // Kiểm tra password confirmation
        if (form.password.value !== form.password_confirmation.value) {
            errorText.textContent = 'Mật khẩu xác nhận không khớp';
            errorDiv.classList.remove('d-none');
            errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        // Kiểm tra độ dài mật khẩu
        if (form.password.value.length < 6) {
            errorText.textContent = 'Mật khẩu phải có ít nhất 6 ký tự';
            errorDiv.classList.remove('d-none');
            errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        // Disable submit button
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang xử lý...';

        try {
            const response = await fetch('/api/v1/auth/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    Email: form.email.value,
                    SoDienThoai: form.phone.value,
                    MatKhau: form.password.value,
                    HoTen: form.fullname.value,
                    DiaChiGiaoHang: form.address.value
                })
            });

            const data = await response.json();

            if (!response.ok) {
                // Hiển thị lỗi validation chi tiết
                if (data.errors) {
                    const errorMessages = Object.values(data.errors).flat().join(', ');
                    throw new Error(errorMessages);
                }
                throw new Error(data.message || data.error || 'Đăng ký thất bại');
            }

            // If server requires OTP, show OTP UI
            if (data.need_otp) {
                showOtpForm(form.email.value);
                return;
            }

            // Hiển thị thông báo thành công
            successText.textContent = 'Đăng ký thành công! Đang chuyển đến trang đăng nhập...';
            successDiv.classList.remove('d-none');
            successDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });

            // Chờ 1.5 giây để người dùng đọc thông báo
            setTimeout(() => {
                window.location.href = '/login?registered=1';
            }, 1500);

        } catch (error) {
            console.error('Registration error:', error);
            errorText.textContent = error.message;
            errorDiv.classList.remove('d-none');
            errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Re-enable submit button
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    }
</script>
@endpush
@endsection