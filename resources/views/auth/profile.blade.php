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
        background: #FF6B9D;
        color: white;
        padding: 40px;
        text-align: center;
    }
    
    .profile-avatar {
        width: 100px;
        height: 100px;
        background: white;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 700;
        color: #FF6B9D;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.12);
        border: 4px solid rgba(255,107,157,0.12);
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
    
    .form-floating > .form-control,
    .form-floating > .form-control:disabled {
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        padding: 1rem 0.75rem;
        height: calc(3.5rem + 2px);
        background: white;
    }
    
    .form-floating > .form-control:disabled {
        background: #f7fafc;
        cursor: not-allowed;
    }
    
    .form-floating > .form-control:focus {
        border-color: #FF6B9D;
        box-shadow: 0 0 0 0.2rem rgba(255,107,157,0.12);
    }
    
    .form-floating > label {
        padding: 1rem 0.75rem;
    }
    
    .form-floating > textarea.form-control {
        height: auto;
        min-height: 120px;
    }
    
    .btn-save {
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
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(255,107,157,0.22);
    }
    
    .btn-change-password {
        border-radius: 12px;
        padding: 15px;
        font-weight: 600;
        font-size: 1.1rem;
        border: 2px solid #FF6B9D;
        color: #FF6B9D;
        background: white;
        width: 100%;
        transition: all 0.3s ease;
    }
    
    .btn-change-password:hover {
        background: #FF6B9D;
        color: white;
        transform: translateY(-2px);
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
    
    .info-badge {
        display: inline-block;
        padding: 8px 20px;
        background: rgba(255, 255, 255, 0.3);
        color: white;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 700;
        margin-top: 10px;
        border: 2px solid rgba(255, 255, 255, 0.5);
    }
</style>

<div class="profile-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="profile-card">
                    <div class="profile-header">
                        <div class="profile-avatar">
                            {{ strtoupper(substr($khachHang->HoTen ?? $nhanVien->HoTen ?? $user->Email, 0, 1)) }}
                        </div>
                        <h2>{{ $khachHang->HoTen ?? $nhanVien->HoTen ?? 'Người dùng' }}</h2>
                        <p><i class="fas fa-envelope me-2"></i>{{ $user->Email }}</p>
                        <span class="info-badge">
                            <i class="fas fa-user-shield me-1"></i>
                            {{ $khachHang ? 'Khách hàng' : ($nhanVien ? 'Nhân viên' : 'Người dùng') }}
                        </span>
                    </div>

                    <div class="profile-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-modern">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-modern">
                                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="text" 
                                               class="form-control @error('HoTen') is-invalid @enderror" 
                                               id="HoTen" 
                                               name="HoTen" 
                                               placeholder="Họ và tên"
                                               value="{{ old('HoTen', $khachHang->HoTen ?? $nhanVien->HoTen ?? '') }}" 
                                               required>
                                        <label for="HoTen">
                                            <i class="fas fa-user me-2"></i>Họ và tên
                                        </label>
                                    </div>
                                    @error('HoTen')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <input type="tel" 
                                               class="form-control @error('SoDienThoai') is-invalid @enderror" 
                                               id="SoDienThoai" 
                                               name="SoDienThoai"
                                               placeholder="Số điện thoại"
                                               value="{{ old('SoDienThoai', $user->SoDienThoai ?? '') }}">
                                        <label for="SoDienThoai">
                                            <i class="fas fa-phone me-2"></i>Số điện thoại
                                        </label>
                                    </div>
                                    @error('SoDienThoai')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 mb-4">
                                    <div class="form-floating">
                                        <input type="email" 
                                               class="form-control" 
                                               id="email"
                                               value="{{ $user->Email }}" 
                                               disabled
                                               style="padding-top: 2.25rem;">
                                        <label for="email">
                                            <i class="fas fa-envelope me-2"></i>Email
                                        </label>
                                    </div>
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>Email không thể thay đổi
                                    </small>
                                </div>
                            </div>

                            @if($khachHang)
                            <div class="mb-4">
                                <div class="form-floating">
                                    <textarea class="form-control @error('DiaChiGiaoHang') is-invalid @enderror" 
                                              id="DiaChiGiaoHang" 
                                              name="DiaChiGiaoHang"
                                              placeholder="Địa chỉ giao hàng">{{ old('DiaChiGiaoHang', $khachHang->DiaChiGiaoHang ?? '') }}</textarea>
                                    <label for="DiaChiGiaoHang">
                                        <i class="fas fa-map-marker-alt me-2"></i>Địa chỉ giao hàng
                                    </label>
                                </div>
                                @error('DiaChiGiaoHang')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            @endif

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <button type="submit" class="btn btn-save">
                                        <i class="fas fa-save me-2"></i> Lưu thay đổi
                                    </button>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <a href="{{ route('change-password') }}" class="btn btn-change-password">
                                        <i class="fas fa-key me-2"></i> Đổi mật khẩu
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
