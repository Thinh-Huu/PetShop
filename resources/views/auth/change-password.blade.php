@extends('layouts.app')

@section('content')
<style>
    .profile-container {
        padding: 40px 0;
        min-height: 70vh;
    }
    
    .profile-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    .profile-header {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
        padding: 30px;
        text-align: center;
    }
    
    .profile-header h2 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .profile-header p {
        opacity: 0.9;
        margin-bottom: 0;
    }
    
    .profile-body {
        padding: 40px;
    }
    
    .form-floating > .form-control {
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        padding: 1rem 0.75rem;
        height: calc(3.5rem + 2px);
    }
    
    .form-floating > .form-control:focus {
        border-color: #43e97b;
        box-shadow: 0 0 0 0.2rem rgba(67, 233, 123, 0.25);
    }
    
    .form-floating > label {
        padding: 1rem 0.75rem;
    }
    
    .btn-save {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        border: none;
        border-radius: 12px;
        padding: 15px 30px;
        font-weight: 600;
        font-size: 1.1rem;
        color: white;
        transition: all 0.3s ease;
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(67, 233, 123, 0.4);
    }
    
    .btn-back {
        border-radius: 12px;
        padding: 15px 30px;
        font-weight: 600;
        font-size: 1.1rem;
        border: 2px solid #e2e8f0;
        color: #718096;
        background: white;
        transition: all 0.3s ease;
    }
    
    .btn-back:hover {
        border-color: #cbd5e0;
        background: #f7fafc;
        color: #2d3748;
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
    
    .password-strength {
        margin-top: 10px;
        height: 4px;
        background: #e2e8f0;
        border-radius: 2px;
        overflow: hidden;
    }
    
    .password-strength-bar {
        height: 100%;
        width: 0;
        transition: all 0.3s ease;
    }
    
    .strength-weak {
        width: 33%;
        background: #f56565;
    }
    
    .strength-medium {
        width: 66%;
        background: #ed8936;
    }
    
    .strength-strong {
        width: 100%;
        background: #48bb78;
    }
    
    .password-requirements {
        margin-top: 10px;
        font-size: 0.85rem;
        color: #718096;
    }
    
    .password-requirements li {
        margin-bottom: 5px;
    }
    
    .password-requirements .valid {
        color: #48bb78;
    }
    
    .input-group-icon {
        position: relative;
    }
    
    .toggle-password {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #cbd5e0;
        z-index: 10;
        transition: color 0.3s ease;
    }
    
    .toggle-password:hover {
        color: #43e97b;
    }
</style>

<div class="profile-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="profile-card">
                    <div class="profile-header">
                        <i class="fas fa-key fa-3x mb-3"></i>
                        <h2>Đổi mật khẩu</h2>
                        <p>Bảo mật tài khoản của bạn</p>
                    </div>

                    <div class="profile-body">
                        @if (session('success'))
                            <div class="alert alert-success alert-modern">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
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

                        <form id="changePasswordForm" method="POST" action="{{ route('change-password') }}">
                            @csrf
                            
                            <div class="mb-4 input-group-icon">
                                <div class="form-floating">
                                    <input type="password" 
                                           class="form-control @error('MatKhauCu') is-invalid @enderror" 
                                           id="old_password" 
                                           name="MatKhauCu"
                                           placeholder="Mật khẩu cũ"
                                           required 
                                           autofocus>
                                    <label for="old_password">
                                        <i class="fas fa-lock me-2"></i>Mật khẩu cũ
                                    </label>
                                </div>
                                <i class="fas fa-eye toggle-password" onclick="togglePassword('old_password', this)"></i>
                                @error('MatKhauCu')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4 input-group-icon">
                                <div class="form-floating">
                                    <input type="password" 
                                           class="form-control @error('MatKhauMoi') is-invalid @enderror" 
                                           id="new_password" 
                                           name="MatKhauMoi"
                                           placeholder="Mật khẩu mới"
                                           required
                                           oninput="checkPasswordStrength(this.value)">
                                    <label for="new_password">
                                        <i class="fas fa-key me-2"></i>Mật khẩu mới
                                    </label>
                                </div>
                                <i class="fas fa-eye toggle-password" onclick="togglePassword('new_password', this)"></i>
                                @error('MatKhauMoi')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="password-strength">
                                    <div class="password-strength-bar" id="strength-bar"></div>
                                </div>
                                <ul class="password-requirements">
                                    <li id="length-check"><i class="fas fa-circle me-1"></i> Ít nhất 6 ký tự</li>
                                    <li id="uppercase-check"><i class="fas fa-circle me-1"></i> Có chữ hoa</li>
                                    <li id="number-check"><i class="fas fa-circle me-1"></i> Có số</li>
                                </ul>
                            </div>

                            <div class="mb-4 input-group-icon">
                                <div class="form-floating">
                                    <input type="password" 
                                           class="form-control" 
                                           id="confirm_password" 
                                           name="MatKhauMoi_confirmation"
                                           placeholder="Xác nhận mật khẩu mới"
                                           required>
                                    <label for="confirm_password">
                                        <i class="fas fa-check-double me-2"></i>Xác nhận mật khẩu mới
                                    </label>
                                </div>
                                <i class="fas fa-eye toggle-password" onclick="togglePassword('confirm_password', this)"></i>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-save">
                                    <i class="fas fa-save me-2"></i>Đổi mật khẩu
                                </button>
                                <a href="{{ route('profile') }}" class="btn btn-back">
                                    <i class="fas fa-arrow-left me-2"></i>Quay lại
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
    function togglePassword(fieldId, icon) {
        const field = document.getElementById(fieldId);
        const type = field.getAttribute('type') === 'password' ? 'text' : 'password';
        field.setAttribute('type', type);
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
    }
    
    function checkPasswordStrength(password) {
        const strengthBar = document.getElementById('strength-bar');
        const lengthCheck = document.getElementById('length-check');
        const uppercaseCheck = document.getElementById('uppercase-check');
        const numberCheck = document.getElementById('number-check');
        
        // Check requirements
        const hasLength = password.length >= 6;
        const hasUppercase = /[A-Z]/.test(password);
        const hasNumber = /[0-9]/.test(password);
        
        // Update check marks
        lengthCheck.className = hasLength ? 'valid' : '';
        uppercaseCheck.className = hasUppercase ? 'valid' : '';
        numberCheck.className = hasNumber ? 'valid' : '';
        
        // Calculate strength
        let strength = 0;
        if (hasLength) strength++;
        if (hasUppercase) strength++;
        if (hasNumber) strength++;
        
        // Update strength bar
        strengthBar.className = 'password-strength-bar';
        if (strength === 1) {
            strengthBar.classList.add('strength-weak');
        } else if (strength === 2) {
            strengthBar.classList.add('strength-medium');
        } else if (strength === 3) {
            strengthBar.classList.add('strength-strong');
        }
    }

    // Intercept form submit to send OTP and show OTP UI
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('changePasswordForm');
        if (!form) return;

        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const oldPassword = document.getElementById('old_password').value;
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            const errorDiv = document.querySelector('.alert-danger') || document.createElement('div');
            const successDiv = document.querySelector('.alert-success') || document.createElement('div');

            if (newPassword !== confirmPassword) {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi',
                    text: 'Mật khẩu xác nhận không khớp'
                });
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang xử lý...';

            try {
                const resp = await fetch('/change-password/send-otp', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ MatKhauCu: oldPassword, MatKhauMoi: newPassword, MatKhauMoi_confirmation: confirmPassword })
                });

                const data = await resp.json();
                if (!resp.ok) {
                    if (data.errors) {
                        const msgs = Object.values(data.errors).flat().join(', ');
                        throw new Error(msgs);
                    }
                    throw new Error(data.message || 'Gửi OTP thất bại');
                }

                if (data.need_otp) {
                    // Replace form content with OTP inputs
                    const container = document.querySelector('.profile-body');
                    container.scrollIntoView({ behavior: 'smooth' });
                    const userEmail = '{{ $userEmail ?? "" }}';
                    form.innerHTML = `
                        <div class="mb-3">
                            <h5>Nhập mã xác thực (OTP)</h5>
                            <p class="text-muted">Mã OTP đã được gửi tới email <strong>${userEmail}</strong>. Vui lòng kiểm tra hộp thư và nhập mã 6 chữ số.</p>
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
                            <button id="verifyOtpBtn" class="btn btn-save w-100">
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
                            <a href="/change-password" id="backToChange">Quay lại</a>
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
                    let countdown = 60;
                    let countdownTimer;
                    let hasAttempted = false;

                    function startCountdown() {
                        countdown = 60;
                        document.getElementById('resendOtpBtn').classList.add('d-none');
                        document.getElementById('otp-countdown').classList.remove('d-none');
                        document.getElementById('otp-countdown').textContent = `Gửi lại mã sau ${countdown}s`;

                        clearInterval(countdownTimer);
                        countdownTimer = setInterval(() => {
                            countdown--;
                            document.getElementById('otp-countdown').textContent = `Gửi lại mã sau ${countdown}s`;
                            if (countdown <= 0) {
                                clearInterval(countdownTimer);
                                document.getElementById('otp-countdown').classList.add('d-none');
                                document.getElementById('resendOtpBtn').classList.remove('d-none');
                            }
                        }, 1000);
                    }

                    // Start countdown initially
                    startCountdown();

                    // Resend OTP button
                    document.getElementById('resendOtpBtn').addEventListener('click', async (e) => {
                        e.preventDefault();
                        const resendBtn = e.target;
                        resendBtn.disabled = true;
                        resendBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang gửi...';

                        try {
                            const resp = await fetch('/change-password/send-otp', {
                                method: 'POST',
                                credentials: 'same-origin',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                },
                                body: JSON.stringify({ MatKhauCu: oldPassword, MatKhauMoi: newPassword, MatKhauMoi_confirmation: confirmPassword })
                            });
                            const data = await resp.json();
                            if (!resp.ok) {
                                throw new Error(data.message || 'Không thể gửi lại mã OTP');
                            }
                            Swal.fire({ icon: 'success', title: 'Thành công', text: 'Đã gửi lại mã OTP. Vui lòng kiểm tra email.' });
                            startCountdown();
                        } catch (err) {
                            Swal.fire({ icon: 'error', title: 'Lỗi', text: err.message || 'Gửi lại mã OTP thất bại' });
                        } finally {
                            resendBtn.disabled = false;
                            resendBtn.innerHTML = '<i class="fas fa-redo me-1"></i>Gửi lại mã OTP';
                        }
                    });

                    document.getElementById('verifyOtpBtn').addEventListener('click', async (ev) => {
                        ev.preventDefault();
                        const verifyBtn = ev.target;
                        const code = inputs.map(i => i.value).join('');
                        if (code.length !== 6) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Lỗi',
                                text: 'Vui lòng nhập đủ 6 chữ số mã OTP.'
                            });
                            return;
                        }

                        verifyBtn.disabled = true;
                        verifyBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang xác thực...';

                        try {
                            const vresp = await fetch('/change-password/verify-otp', {
                                method: 'POST',
                                credentials: 'same-origin',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                },
                                body: JSON.stringify({ code })
                            });

                            const vdata = await vresp.json();
                            if (!vresp.ok) {
                                hasAttempted = true;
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
                            document.getElementById('otp-resend-section').classList.add('d-none');

                            // success — redirect to login (user is logged out server-side)
                            await new Promise(resolve => setTimeout(resolve, 800));
                            Swal.fire({
                                icon: 'success',
                                title: 'Thành công',
                                text: 'Đổi mật khẩu thành công. Vui lòng đăng nhập lại.'
                            }).then(() => {
                                window.location.href = '/login';
                            });
                        } catch (err) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Lỗi',
                                text: err.message || 'Xác thực thất bại'
                            });
                            verifyBtn.disabled = false;
                            verifyBtn.innerHTML = '<i class="fas fa-check me-2"></i>Xác nhận mã';
                            // Show resend button if not already shown
                            if (hasAttempted && countdown <= 0) {
                                document.getElementById('otp-countdown').classList.add('d-none');
                                document.getElementById('resendOtpBtn').classList.remove('d-none');
                            }
                        }
                    });

                    document.getElementById('backToChange').addEventListener('click', (ev) => {
                        ev.preventDefault();
                        window.location.reload();
                    });

                    return;
                }

                // Fallback: if no OTP required, show success
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công',
                    text: 'Đổi mật khẩu thành công'
                }).then(() => {
                    window.location.href = '/login';
                });

            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi',
                    text: err.message || 'Gửi OTP thất bại'
                });
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    });
</script>
@endpush
@endsection
