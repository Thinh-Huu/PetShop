@extends('layouts.admin')

@section('title', 'Đổi mật khẩu')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <h1><i class="fas fa-key"></i> Đổi mật khẩu</h1>
        <p>Cập nhật mật khẩu đăng nhập của bạn</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card" style="border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(135, 206, 235, 0.15);">
                <div class="card-header" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-light)); color: white; border-radius: 15px 15px 0 0; padding: 25px;">
                    <h5 class="mb-0"><i class="fas fa-lock me-2"></i>Thay đổi mật khẩu</h5>
                </div>
                <div class="card-body" style="padding: 30px;">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" style="border-radius: 12px; border: none;">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 12px; border: none;">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 12px; border: none;">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Có lỗi xảy ra:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.change-password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label" style="font-weight: 600; color: var(--text-primary);">
                                <i class="fas fa-lock me-2" style="color: var(--primary-color);"></i>Mật khẩu hiện tại
                            </label>
                            <div class="input-group">
                                <input type="password" 
                                       class="form-control @error('current_password') is-invalid @enderror" 
                                       id="current_password"
                                       name="current_password" 
                                       style="border-radius: 10px 0 0 10px; border: 2px solid #E8F4F8; padding: 12px;"
                                       required>
                                <button class="btn" type="button" onclick="togglePassword('current_password', this)" 
                                        style="border: 2px solid #E8F4F8; border-left: none; border-radius: 0 10px 10px 0; background: white;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <div class="text-danger mt-1"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label" style="font-weight: 600; color: var(--text-primary);">
                                <i class="fas fa-key me-2" style="color: var(--primary-color);"></i>Mật khẩu mới
                            </label>
                            <div class="input-group">
                                <input type="password" 
                                       class="form-control @error('new_password') is-invalid @enderror" 
                                       id="new_password"
                                       name="new_password" 
                                       style="border-radius: 10px 0 0 10px; border: 2px solid #E8F4F8; padding: 12px;"
                                       required>
                                <button class="btn" type="button" onclick="togglePassword('new_password', this)" 
                                        style="border: 2px solid #E8F4F8; border-left: none; border-radius: 0 10px 10px 0; background: white;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted"><i class="fas fa-info-circle me-1"></i>Tối thiểu 6 ký tự</small>
                            @error('new_password')
                                <div class="text-danger mt-1"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label" style="font-weight: 600; color: var(--text-primary);">
                                <i class="fas fa-check-circle me-2" style="color: var(--primary-color);"></i>Xác nhận mật khẩu mới
                            </label>
                            <div class="input-group">
                                <input type="password" 
                                       class="form-control" 
                                       id="new_password_confirmation"
                                       name="new_password_confirmation" 
                                       style="border-radius: 10px 0 0 10px; border: 2px solid #E8F4F8; padding: 12px;"
                                       required>
                                <button class="btn" type="button" onclick="togglePassword('new_password_confirmation', this)" 
                                        style="border: 2px solid #E8F4F8; border-left: none; border-radius: 0 10px 10px 0; background: white;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3" style="border-top: 2px solid #E8F4F8;">
                            <a href="{{ route('admin.profile') }}" class="btn" style="background: #f8f9fa; color: var(--text-primary); border: none; border-radius: 10px; padding: 10px 25px; font-weight: 600;">
                                <i class="fas fa-arrow-left me-2"></i>Quay lại
                            </a>
                            <button type="submit" class="btn" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); color: white; border: none; border-radius: 10px; padding: 10px 30px; font-weight: 600; box-shadow: 0 4px 15px rgba(135, 206, 235, 0.3);">
                                <i class="fas fa-save me-2"></i>Đổi mật khẩu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId, button) {
    const field = document.getElementById(fieldId);
    const icon = button.querySelector('i');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
@endsection
