@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-user-plus" style="color: var(--primary-color);"></i>
        Thêm nhân viên mới
    </h1>
    <div class="page-breadcrumb">
        <a href="{{ route('layouts.admin') }}"><i class="fas fa-home"></i> Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('admin.users.index') }}">Nhân viên</a>
        <i class="fas fa-chevron-right"></i>
        <span>Thêm mới</span>
    </div>
</div>

<div class="content-card">
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <div class="row">
            <div class="col-md-8">
                <h5 class="mb-3" style="color: #FF6B9D;">
                    <i class="fas fa-id-card"></i> Thông tin cá nhân
                </h5>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-user" style="color: #FF6B9D;"></i> Họ và tên <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="HoTen" class="form-control @error('HoTen') is-invalid @enderror" 
                           value="{{ old('HoTen') }}" required placeholder="Nguyễn Văn A">
                    @error('HoTen')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-envelope" style="color: #FF6B9D;"></i> Email <span class="text-danger">*</span>
                        </label>
                        <input type="email" name="Email" class="form-control @error('Email') is-invalid @enderror" 
                               value="{{ old('Email') }}" required placeholder="email@example.com">
                        @error('Email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-phone" style="color: #FF6B9D;"></i> Số điện thoại
                        </label>
                        <input type="tel" name="SoDienThoai" class="form-control" 
                               value="{{ old('SoDienThoai') }}" placeholder="0912345678">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-map-marker-alt" style="color: #FF6B9D;"></i> Địa chỉ
                    </label>
                    <textarea name="DiaChi" class="form-control" rows="2" 
                              placeholder="123 Đường ABC, Quận XYZ, TP...">{{ old('DiaChi') }}</textarea>
                </div>

                <hr class="my-4">

                <h5 class="mb-3" style="color: #FF6B9D;">
                    <i class="fas fa-lock"></i> Bảo mật tài khoản
                </h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-key" style="color: #FF6B9D;"></i> Mật khẩu <span class="text-danger">*</span>
                        </label>
                        <input type="password" name="MatKhau" class="form-control @error('MatKhau') is-invalid @enderror" 
                               required minlength="6" placeholder="Tối thiểu 6 ký tự">
                        @error('MatKhau')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-key" style="color: #FF6B9D;"></i> Xác nhận mật khẩu <span class="text-danger">*</span>
                        </label>
                        <input type="password" name="MatKhau_confirmation" class="form-control" 
                               required minlength="6" placeholder="Nhập lại mật khẩu">
                    </div>
                </div>

                <hr class="my-4">

                <h5 class="mb-3 text-primary">
                    <i class="fas fa-shield-alt"></i> Phân quyền
                </h5>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-users-cog text-primary"></i> Vai trò
                    </label>
                    <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                        @foreach($roles as $role)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="roles[]" 
                                   value="{{ $role->VaiTroID }}" id="role{{ $role->VaiTroID }}"
                                   {{ is_array(old('roles')) && in_array($role->VaiTroID, old('roles')) ? 'checked' : '' }}>
                            <label class="form-check-label" for="role{{ $role->VaiTroID }}">
                                <strong>{{ $role->TenVaiTro }}</strong>
                                @if($role->MoTa)
                                <br><small class="text-muted">{{ $role->MoTa }}</small>
                                @endif
                            </label>
                        </div>
                        @endforeach
                    </div>
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> Chọn một hoặc nhiều vai trò cho nhân viên
                    </small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="alert alert-info">
                    <i class="fas fa-lightbulb"></i>
                    <strong>Hướng dẫn:</strong>
                    <ol class="mb-0 mt-2 ps-3" style="font-size: 0.9rem;">
                        <li>Điền đầy đủ thông tin cá nhân</li>
                        <li>Email phải duy nhất, không trùng</li>
                        <li>Mật khẩu tối thiểu 6 ký tự</li>
                        <li>Chọn vai trò phù hợp</li>
                    </ol>
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Lưu ý:</strong>
                    <ul class="mb-0 mt-2 ps-3" style="font-size: 0.9rem;">
                        <li>Email sẽ dùng để đăng nhập</li>
                        <li>Mật khẩu nên phức tạp, khó đoán</li>
                        <li>Vai trò quyết định quyền hạn</li>
                    </ul>
                </div>

                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <strong>Sau khi tạo:</strong>
                    <p class="mb-0 mt-2" style="font-size: 0.9rem;">
                        Nhân viên có thể đăng nhập và thực hiện công việc theo vai trò được gán.
                    </p>
                </div>
            </div>
        </div>

        <hr>

        <div class="text-end">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Hủy
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Lưu nhân viên
            </button>
        </div>
    </form>
</div>
@endsection
