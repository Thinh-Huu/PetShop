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
    
    .input-group-icon {
        position: relative;
    }
    
    .input-group-icon .toggle-password {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #FF6B9D;
        z-index: 10;
        cursor: pointer;
        font-size: 1.1rem;
    }
    
    .input-group-icon .toggle-password:hover {
        color: #FF4B84;
    }
    
    .btn-login {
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
    
    .btn-login:hover {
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
    
    .register-link {
        text-align: center;
        margin-top: 20px;
    }
    
    .register-link a {
        color: #FF6B9D;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .register-link a:hover {
        color: #FF4B84;
        text-decoration: underline;
    }
    
    .custom-checkbox {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .custom-checkbox input[type="checkbox"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }
    
    .alert-modern {
        border: none;
        border-radius: 12px;
        padding: 15px 20px;
        margin-bottom: 20px;
    }
    
    .alert-success {
        background: #d4edda;
        color: #155724;
    }
    
    .alert-danger {
        background: #f8d7da;
        color: #721c24;
    }
</style>

<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="auth-card">
                    <div class="auth-header">
                        <i class="fas fa-paw fa-3x mb-3"></i>
                        <h2>Chào mừng trở lại!</h2>
                        <p>Đăng nhập để tiếp tục sử dụng dịch vụ</p>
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
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form id="loginForm" method="POST" action="{{ route('login') }}">
                            @csrf
                            @if(request()->has('redirect'))
                                <input type="hidden" name="redirect" value="{{ request('redirect') }}">
                            @endif
                            
                            <div class="mb-4">
                                <div class="form-floating">
                                    <input type="email" 
                                           class="form-control @error('Email') is-invalid @enderror" 
                                           id="email" 
                                           name="Email" 
                                           value="{{ old('Email', $rememberedEmail ?? '') }}" 
                                           placeholder="Email"
                                           required 
                                           autofocus>
                                    <label for="email">
                                        <i class="fas fa-envelope me-2"></i>Email
                                    </label>
                                </div>
                                @error('Email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4 input-group-icon">
                                <div class="form-floating">
                                    <input type="password" 
                                           class="form-control @error('MatKhau') is-invalid @enderror" 
                                           id="password" 
                                           name="MatKhau"
                                           placeholder="Mật khẩu"
                                           required
                                           style="padding-right: 45px;">
                                    <label for="password">
                                        <i class="fas fa-lock me-2"></i>Mật khẩu
                                    </label>
                                </div>
                                <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                                @error('MatKhau')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <div class="custom-checkbox">
                                    <input type="checkbox" 
                                           class="form-check-input" 
                                           id="remember" 
                                           name="remember"
                                           value="on"
                                           {{ isset($hasRememberCookie) && $hasRememberCookie ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">
                                        Ghi nhớ đăng nhập
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-login">
                                <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập
                            </button>

                            <div class="divider">
                                <span>HOẶC</span>
                            </div>

                            <div class="register-link">
                                Chưa có tài khoản? 
                                <a href="{{ route('register') }}">
                                    Đăng ký ngay <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                            <div class="text-center mt-3">
                                <a href="#" id="forgotPasswordLink">Quên mật khẩu?</a>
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
    // Check if user just registered
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('registered') === '1') {
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-success alert-modern';
        alertDiv.innerHTML = '<i class="fas fa-check-circle me-2"></i>Đăng ký thành công! Vui lòng đăng nhập.';
        
        const authBody = document.querySelector('.auth-body');
        authBody.insertBefore(alertDiv, authBody.firstChild);
        
        // Clear email and password fields
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const rememberCheckbox = document.getElementById('remember');
        
        if (emailInput) emailInput.value = '';
        if (passwordInput) passwordInput.value = '';
        if (rememberCheckbox) rememberCheckbox.checked = false;
        
        // Clear localStorage
        localStorage.removeItem('remembered_email');
        localStorage.removeItem('remembered_password');
        
        // Remove the parameter from URL
        window.history.replaceState({}, document.title, window.location.pathname);
    }

    // Toggle password visibility
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    
    togglePassword.addEventListener('click', function() {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        
        // Toggle icon
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
    
    // Xử lý đăng nhập qua web form (không dùng API)
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        // Lưu email và mật khẩu vào localStorage nếu "Ghi nhớ đăng nhập" được chọn
        const rememberCheckbox = document.getElementById('remember');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        
        if (rememberCheckbox && rememberCheckbox.checked) {
            // Lưu email và mật khẩu vào localStorage
            localStorage.setItem('remembered_email', emailInput.value);
            localStorage.setItem('remembered_password', passwordInput.value);
        } else {
            // Xóa dữ liệu đã lưu nếu không chọn remember
            localStorage.removeItem('remembered_email');
            localStorage.removeItem('remembered_password');
        }
        
        // Không cần preventDefault - để form submit bình thường
        // Laravel sẽ xử lý redirect sau khi login thành công
    });
    
    // Tự động điền email và mật khẩu từ localStorage khi trang load
    window.addEventListener('DOMContentLoaded', function() {
        const rememberedEmail = localStorage.getItem('remembered_email');
        const rememberedPassword = localStorage.getItem('remembered_password');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const rememberCheckbox = document.getElementById('remember');
        
        if (rememberedEmail && emailInput) {
            emailInput.value = rememberedEmail;
        }
        
        if (rememberedPassword && passwordInput) {
            passwordInput.value = rememberedPassword;
        }
        
        // Check checkbox nếu có dữ liệu đã lưu
        if ((rememberedEmail || rememberedPassword) && rememberCheckbox) {
            rememberCheckbox.checked = true;
        }
    });

    // Forgot-password flow on the same page
    document.getElementById('forgotPasswordLink').addEventListener('click', function(ev) {
        ev.preventDefault();

        const form = document.getElementById('loginForm');
        const emailField = document.getElementById('email');
        const initialEmail = emailField.value || '';

        // Replace form with forgot-password flow that contains three sections (email -> otp -> reset)
        form.innerHTML = `
            @csrf
            <div id="fp_email_group" class="mb-3">
                <div class="form-floating">
                    <input type="email" id="fp_email" name="Email" class="form-control" placeholder="Email" value="${initialEmail}" required>
                    <label for="fp_email"><i class="fas fa-envelope me-2"></i>Email nhận mã</label>
                </div>
            </div>
            <div id="fp_send_group" class="mb-3">
                <button id="fpSendBtn" class="btn btn-login w-100">Gửi mã OTP</button>
            </div>

            <div id="fp_otp_group" class="mb-3" style="display:none;">
                <div id="fpContent"></div>
            </div>

            <div id="fp_reset_group" class="mb-3" style="display:none;"></div>

            <div class="text-center mt-2"><a href="/login" id="fpCancel">Quay lại</a></div>
        `;

        document.getElementById('fpSendBtn').addEventListener('click', async function(e) {
            e.preventDefault();
            const email = document.getElementById('fp_email').value;
            if (!email) {
                Swal.fire({ icon: 'warning', title: 'Lỗi', text: 'Vui lòng nhập email' });
                return;
            }

            const sendBtn = this;
            sendBtn.disabled = true;
            sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang gửi...';

            try {
                const resp = await fetch('/forgot-password/send-otp', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ Email: email })
                });

                const data = await resp.json();
                if (!resp.ok) {
                    if (data.errors) {
                        const msgs = Object.values(data.errors).flat().join(', ');
                        throw new Error(msgs);
                    }
                    throw new Error(data.message || 'Gửi mã thất bại');
                }

                if (data.need_otp) {
                    // Hide email input and send button, show OTP group
                    document.getElementById('fp_email_group').style.display = 'none';
                    document.getElementById('fp_send_group').style.display = 'none';
                    const otpGroup = document.getElementById('fp_otp_group');
                    const container = document.getElementById('fpContent');
                    otpGroup.style.display = '';
                    container.innerHTML = `
                        <div class="mb-3">
                            <h5>Nhập mã xác thực (OTP)</h5>
                            <p class="text-muted">Mã OTP đã được gửi tới email <strong>${email}</strong>. Vui lòng kiểm tra hộp thư và nhập mã 6 chữ số.</p>
                        </div>
                        <div id="fp-otp-inputs" class="d-flex justify-content-between mb-2" style="gap:8px;">
                            <input inputmode="numeric" maxlength="1" class="form-control text-center" style="width:54px;" />
                            <input inputmode="numeric" maxlength="1" class="form-control text-center" style="width:54px;" />
                            <input inputmode="numeric" maxlength="1" class="form-control text-center" style="width:54px;" />
                            <input inputmode="numeric" maxlength="1" class="form-control text-center" style="width:54px;" />
                            <input inputmode="numeric" maxlength="1" class="form-control text-center" style="width:54px;" />
                            <input inputmode="numeric" maxlength="1" class="form-control text-center" style="width:54px;" />
                        </div>
                        <div class="text-end mb-3">
                            <button type="button" id="fpClearOtpBtn" class="btn btn-link btn-sm p-0 text-muted" style="font-size: 0.875rem;">
                                <i class="fas fa-times me-1"></i>Xóa tất cả
                            </button>
                        </div>
                        <div class="mb-2">
                            <button id="fpVerifyBtn" class="btn btn-login w-100">
                                <i class="fas fa-check me-2"></i>Xác nhận mã
                            </button>
                        </div>
                        <div id="fp-otp-resend-section" class="text-center mt-3">
                            <span id="fp-otp-countdown" class="text-muted"></span>
                            <button id="fpResendOtpBtn" class="btn btn-link p-0 align-baseline d-none" type="button">
                                <i class="fas fa-redo me-1"></i>Gửi lại mã OTP
                            </button>
                        </div>
                    `;

                    const inputs = Array.from(document.querySelectorAll('#fp-otp-inputs input'));
                    
                    // Clear all OTP inputs
                    document.getElementById('fpClearOtpBtn').addEventListener('click', () => {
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
                            document.getElementById('fpVerifyBtn')?.click();
                        } else {
                            inputs[digits.length]?.focus();
                        }
                    });
                    
                    inputs.forEach((input, idx) => {
                        input.addEventListener('input', (ev) => {
                            const val = ev.target.value.replace(/[^0-9]/g, '');
                            ev.target.value = val;
                            if (val && idx < inputs.length - 1) inputs[idx + 1].focus();
                        });
                        input.addEventListener('keydown', (ev) => {
                            if (ev.key === 'Backspace' && !ev.target.value && idx > 0) {
                                inputs[idx - 1].focus();
                            }
                        });
                    });

                    // Countdown for resend OTP
                    let fpCountdown = 60;
                    let fpCountdownTimer;
                    let fpHasAttempted = false;

                    function fpStartCountdown() {
                        fpCountdown = 60;
                        document.getElementById('fpResendOtpBtn').classList.add('d-none');
                        document.getElementById('fp-otp-countdown').classList.remove('d-none');
                        document.getElementById('fp-otp-countdown').textContent = `Gửi lại mã sau ${fpCountdown}s`;

                        clearInterval(fpCountdownTimer);
                        fpCountdownTimer = setInterval(() => {
                            fpCountdown--;
                            document.getElementById('fp-otp-countdown').textContent = `Gửi lại mã sau ${fpCountdown}s`;
                            if (fpCountdown <= 0) {
                                clearInterval(fpCountdownTimer);
                                document.getElementById('fp-otp-countdown').classList.add('d-none');
                                document.getElementById('fpResendOtpBtn').classList.remove('d-none');
                            }
                        }, 1000);
                    }

                    // Start countdown initially
                    fpStartCountdown();

                    // Resend OTP button
                    document.getElementById('fpResendOtpBtn').addEventListener('click', async (e) => {
                        e.preventDefault();
                        const resendBtn = e.target;
                        resendBtn.disabled = true;
                        resendBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang gửi...';

                        try {
                            const resp = await fetch('/forgot-password/send-otp', {
                                method: 'POST',
                                credentials: 'same-origin',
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
                            fpStartCountdown();
                        } catch (err) {
                            Swal.fire({ icon: 'error', title: 'Lỗi', text: err.message || 'Gửi lại mã OTP thất bại' });
                        } finally {
                            resendBtn.disabled = false;
                            resendBtn.innerHTML = '<i class="fas fa-redo me-1"></i>Gửi lại mã OTP';
                        }
                    });

                    document.getElementById('fpVerifyBtn').addEventListener('click', async (ev) => {
                        ev.preventDefault();
                        const verifyBtn = ev.target;
                        const code = inputs.map(i => i.value).join('');
                        if (code.length !== 6) {
                            Swal.fire({ icon: 'warning', title: 'Lỗi', text: 'Vui lòng nhập đủ 6 chữ số mã OTP.' });
                            return;
                        }

                        verifyBtn.disabled = true;
                        verifyBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang xác thực...';

                        try {
                            const vresp = await fetch('/forgot-password/verify-otp', {
                                method: 'POST',
                                credentials: 'same-origin',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                },
                                body: JSON.stringify({ Email: email, code })
                            });

                            const vdata = await vresp.json();
                            if (!vresp.ok) {
                                fpHasAttempted = true;
                                if (vdata.errors) {
                                    const msgs = Object.values(vdata.errors).flat().join(', ');
                                    throw new Error(msgs);
                                }
                                throw new Error(vdata.message || 'Xác thực thất bại');
                            }

                            // Success: disable inputs and show verified status
                            inputs.forEach(input => {
                                input.disabled = true;
                                input.style.backgroundColor = '#e6ffe6';
                            });
                            verifyBtn.disabled = true;
                            verifyBtn.innerHTML = '<i class="fas fa-check-circle me-2"></i>Đã xác thực';
                            document.getElementById('fp-otp-resend-section').classList.add('d-none');

                            // hide otp group and show reset group
                            await new Promise(resolve => setTimeout(resolve, 800));
                            document.getElementById('fp_otp_group').style.display = 'none';
                            const resetGroup = document.getElementById('fp_reset_group');
                            resetGroup.style.display = '';
                            resetGroup.innerHTML = `
                                <div class="mb-3">
                                    <div class="form-floating">
                                        <input type="password" id="fp_new_password" name="MatKhau" class="form-control" placeholder="Mật khẩu mới" required>
                                        <label for="fp_new_password">Mật khẩu mới</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-floating">
                                        <input type="password" id="fp_confirm_password" name="MatKhau_confirmation" class="form-control" placeholder="Xác nhận mật khẩu mới" required>
                                        <label for="fp_confirm_password">Xác nhận mật khẩu mới</label>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <button id="fpResetBtn" class="btn btn-login w-100">Đặt lại mật khẩu</button>
                                </div>
                            `;

                            document.getElementById('fpResetBtn').addEventListener('click', async (ev2) => {
                                ev2.preventDefault();
                                const p1 = document.getElementById('fp_new_password').value;
                                const p2 = document.getElementById('fp_confirm_password').value;
                                if (p1 !== p2) {
                                    Swal.fire({ icon: 'error', title: 'Lỗi', text: 'Mật khẩu xác nhận không khớp' });
                                    return;
                                }

                                try {
                                    const rresp = await fetch('/forgot-password/reset', {
                                        method: 'POST',
                                        credentials: 'same-origin',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'Accept': 'application/json',
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                        },
                                        body: JSON.stringify({ Email: email, MatKhau: p1, MatKhau_confirmation: p2 })
                                    });

                                    const rdata = await rresp.json();
                                    if (!rresp.ok) {
                                        if (rdata.errors) {
                                            const msgs = Object.values(rdata.errors).flat().join(', ');
                                            throw new Error(msgs);
                                        }
                                        throw new Error(rdata.message || 'Đặt lại thất bại');
                                    }

                                    Swal.fire({ icon: 'success', title: 'Thành công', text: 'Đặt lại mật khẩu thành công. Vui lòng đăng nhập.' }).then(() => {
                                        window.location.href = '/login';
                                    });
                                } catch (err) {
                                    Swal.fire({ icon: 'error', title: 'Lỗi', text: err.message || 'Đặt lại mật khẩu thất bại' });
                                }
                            });

                        } catch (err) {
                            Swal.fire({ icon: 'error', title: 'Lỗi', text: err.message || 'Xác thực thất bại' });
                            verifyBtn.disabled = false;
                            verifyBtn.innerHTML = '<i class="fas fa-check me-2"></i>Xác nhận mã';
                            // Show resend button if not already shown
                            if (fpHasAttempted && fpCountdown <= 0) {
                                document.getElementById('fp-otp-countdown').classList.add('d-none');
                                document.getElementById('fpResendOtpBtn').classList.remove('d-none');
                            }
                        }
                    });

                    return;
                }

                throw new Error('Không thể gửi mã OTP');
            } catch (err) {
                Swal.fire({ icon: 'error', title: 'Lỗi', text: err.message || 'Gửi mã thất bại' });
                this.disabled = false;
                this.innerHTML = 'Gửi mã OTP';
            }
        });

        document.getElementById('fpCancel').addEventListener('click', function(ev) {
            ev.preventDefault();
            // Restore original login form
            const authHeader = document.querySelector('.auth-header');
            if (authHeader) {
                authHeader.innerHTML = `
                    <h2>Đăng nhập</h2>
                    <p>Chào mừng bạn trở lại</p>
                `;
            }
            window.location.reload();
        });
    });
</script>
@endpush
@endsection