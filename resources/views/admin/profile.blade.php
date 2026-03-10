@extends('layouts.admin')

@section('title', 'Thông tin tài khoản')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <h1><i class="fas fa-user-cog"></i> Thông tin tài khoản</h1>
        <p>Quản lý thông tin cá nhân của bạn</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card" style="border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(135, 206, 235, 0.15);">
                <div class="card-header" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-light)); color: white; border-radius: 15px 15px 0 0; padding: 25px;">
                    <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i>Thông tin cá nhân</h5>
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

                    <form method="POST" action="{{ route('admin.profile.update') }}" id="profileForm">
                        @csrf
                        @method('PUT')

                        @php
                            $isStaff = Auth::user()->phanquyen?->VaiTroID == 2 || Auth::user()->phanquyen?->VaiTroID == 3; // Bác sĩ hoặc Nhân viên
                        @endphp

                        @if($isStaff)
                        <div class="alert alert-info" style="border-radius: 12px; border-left: 4px solid #3498db;">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Lưu ý:</strong> Bác sĩ và Nhân viên chỉ có thể xem thông tin, không thể chỉnh sửa. Vui lòng liên hệ Admin để thay đổi thông tin.
                        </div>
                        @endif

                        <div class="mb-4">
                            <label class="form-label" style="font-weight: 600; color: var(--text-primary);">
                                <i class="fas fa-user me-2" style="color: var(--primary-color);"></i>Họ và tên
                            </label>
                            <input type="text" 
                                   class="form-control @error('HoTen') is-invalid @enderror" 
                                   name="HoTen" 
                                   value="{{ old('HoTen', $nhanVien->HoTen ?? '') }}"
                                   style="border-radius: 10px; border: 2px solid #E8F4F8; padding: 12px; {{ $isStaff ? 'background: #f8f9fa;' : '' }}"
                                   {{ $isStaff ? 'readonly' : 'required' }}>
                            @error('HoTen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label" style="font-weight: 600; color: var(--text-primary);">
                                <i class="fas fa-envelope me-2" style="color: var(--primary-color);"></i>Email
                            </label>
                            <input type="email" 
                                   class="form-control" 
                                   value="{{ $user->Email }}"
                                   style="border-radius: 10px; border: 2px solid #E8F4F8; padding: 12px; background: #f8f9fa;"
                                   disabled>
                            <small class="text-muted"><i class="fas fa-info-circle me-1"></i>Email không thể thay đổi</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" style="font-weight: 600; color: var(--text-primary);">
                                <i class="fas fa-phone me-2" style="color: var(--primary-color);"></i>Số điện thoại
                            </label>
                            <input type="text" 
                                   class="form-control @error('SoDienThoai') is-invalid @enderror" 
                                   name="SoDienThoai" 
                                   value="{{ old('SoDienThoai', $user->SoDienThoai ?? '') }}"
                                   style="border-radius: 10px; border: 2px solid #E8F4F8; padding: 12px; {{ $isStaff ? 'background: #f8f9fa;' : '' }}"
                                   {{ $isStaff ? 'readonly' : '' }}>
                            @error('SoDienThoai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label" style="font-weight: 600; color: var(--text-primary);">
                                <i class="fas fa-shield-alt me-2" style="color: var(--primary-color);"></i>Vai trò
                            </label>
                            <div>
                                @if($user->vaitros && $user->vaitros->count() > 0)
                                    @foreach($user->vaitros as $role)
                                        <span class="badge" style="background: var(--primary-color); color: white; padding: 8px 15px; border-radius: 20px; font-size: 0.9rem; margin-right: 5px;">
                                            <i class="fas fa-user-tag me-1"></i>{{ $role->TenVaiTro }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="badge bg-secondary" style="padding: 8px 15px; border-radius: 20px;">Chưa có vai trò</span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3" style="border-top: 2px solid #E8F4F8;">
                            @if(!$isStaff)
                            <a href="{{ route('admin.change-password') }}" class="btn" style="background: #FFE5E5; color: #E74C3C; border: none; border-radius: 10px; padding: 10px 25px; font-weight: 600;">
                                <i class="fas fa-key me-2"></i>Đổi mật khẩu
                            </a>
                            <button type="submit" class="btn" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); color: white; border: none; border-radius: 10px; padding: 10px 30px; font-weight: 600; box-shadow: 0 4px 15px rgba(135, 206, 235, 0.3);">
                                <i class="fas fa-save me-2"></i>Lưu thay đổi
                            </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
