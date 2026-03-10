@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-user-edit" style="color: var(--primary-color);"></i>
        Chỉnh sửa nhân viên
    </h1>
    <div class="page-breadcrumb">
        <a href="{{ route('layouts.admin') }}"><i class="fas fa-home"></i> Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('admin.users.index') }}">Nhân viên</a>
        <i class="fas fa-chevron-right"></i>
        <span>Chỉnh sửa: {{ $user->Email }}</span>
    </div>
</div>

<div class="content-card">
    <form method="POST" action="{{ route('admin.users.update', $user->TaiKhoanID) }}">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-8">
                <h5 class="mb-3" style="color: #FF6B9D;">
                    <i class="fas fa-id-card"></i> Thông tin cá nhân
                </h5>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-user" style="color: #FF6B9D;"></i> Họ và tên
                    </label>
                    <input type="text" name="HoTen" class="form-control @error('HoTen') is-invalid @enderror" 
                           value="{{ old('HoTen', $user->nhanvien->HoTen ?? '') }}" placeholder="Nguyễn Văn A">
                    @error('HoTen')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-envelope" style="color: #FF6B9D;"></i> Email
                        </label>
                        <input type="email" class="form-control" value="{{ $user->Email }}" disabled>
                        <small class="text-muted">
                            <i class="fas fa-lock"></i> Email không thể thay đổi (dùng để đăng nhập)
                        </small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-phone" style="color: #FF6B9D;"></i> Số điện thoại
                        </label>
                        <input type="tel" name="SoDienThoai" class="form-control" 
                               value="{{ old('SoDienThoai', $user->SoDienThoai) }}" placeholder="0912345678">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-map-marker-alt" style="color: #FF6B9D;"></i> Địa chỉ
                    </label>
                    <textarea name="DiaChi" class="form-control" rows="2">{{ old('DiaChi', $user->nhanvien->DiaChi ?? '') }}</textarea>
                </div>

                <hr class="my-4">

                <h5 class="mb-3" style="color: #FF6B9D;">
                    <i class="fas fa-lock"></i> Đổi mật khẩu
                </h5>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <small>Chỉ điền thông tin bên dưới nếu muốn đổi mật khẩu. Để trống nếu không thay đổi.</small>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-key" style="color: #FF6B9D;"></i> Mật khẩu mới
                        </label>
                        <input type="password" name="MatKhau" class="form-control @error('MatKhau') is-invalid @enderror" 
                               minlength="6" placeholder="Tối thiểu 6 ký tự (để trống nếu không đổi)">
                        @error('MatKhau')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-key" style="color: #FF6B9D;"></i> Xác nhận mật khẩu mới
                        </label>
                        <input type="password" name="MatKhau_confirmation" class="form-control" 
                               minlength="6" placeholder="Nhập lại mật khẩu mới">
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
                        @php
                            $userRoleIds = $user->vaitros ? $user->vaitros->pluck('VaiTroID')->toArray() : [];
                        @endphp
                        @foreach($roles as $role)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="roles[]" 
                                   value="{{ $role->VaiTroID }}" id="role{{ $role->VaiTroID }}"
                                   {{ in_array($role->VaiTroID, old('roles', $userRoleIds)) ? 'checked' : '' }}>
                            <label class="form-check-label" for="role{{ $role->VaiTroID }}">
                                <strong>{{ $role->TenVaiTro }}</strong>
                                @if($role->MoTa)
                                <br><small class="text-muted">{{ $role->MoTa }}</small>
                                @endif
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-toggle-on text-primary"></i> Trạng thái
                    </label>
                    <select name="TrangThai" class="form-select">
                        <option value="1" {{ old('TrangThai', $user->TrangThai) == 1 ? 'selected' : '' }}>
                            <i class="fas fa-check-circle"></i> Hoạt động
                        </option>
                        <option value="0" {{ old('TrangThai', $user->TrangThai) == 0 ? 'selected' : '' }}>
                            <i class="fas fa-ban"></i> Bị khóa
                        </option>
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <strong>Thông tin tài khoản:</strong>
                    <ul class="mb-0 mt-2" style="font-size: 0.9rem;">
                        <li><strong>ID:</strong> {{ $user->TaiKhoanID }}</li>
                        <li><strong>Email:</strong> {{ $user->Email }}</li>
                        <li><strong>Tạo lúc:</strong> {{ $user->created_at ? $user->created_at->format('d/m/Y H:i') : 'N/A' }}</li>
                        <li><strong>Cập nhật:</strong> {{ $user->updated_at ? $user->updated_at->format('d/m/Y H:i') : 'N/A' }}</li>
                        <li><strong>Trạng thái:</strong> 
                            @if($user->TrangThai == 1)
                                <span class="badge bg-success">Hoạt động</span>
                            @else
                                <span class="badge bg-danger">Bị khóa</span>
                            @endif
                        </li>
                    </ul>
                </div>

                @if($user->vaitros && $user->vaitros->count() > 0)
                <div class="alert alert-success">
                    <i class="fas fa-user-shield"></i>
                    <strong>Vai trò hiện tại:</strong>
                    <ul class="mb-0 mt-2" style="font-size: 0.9rem;">
                        @foreach($user->vaitros as $role)
                        <li>{{ $role->TenVaiTro }}</li>
                        @endforeach
                    </ul>
                </div>
                @else
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <small>Chưa có vai trò nào được gán.</small>
                </div>
                @endif

                <div class="alert alert-warning">
                    <i class="fas fa-shield-alt"></i>
                    <strong>Bảo mật:</strong>
                    <p class="mb-0 mt-2" style="font-size: 0.9rem;">
                        Nếu khóa tài khoản, nhân viên sẽ không thể đăng nhập.
                    </p>
                </div>
            </div>
        </div>

        <hr>

        <div class="d-flex justify-content-between align-items-center">
            <div>
                <button type="button" class="btn btn-danger" onclick="deleteUser()">
                    <i class="fas fa-trash"></i> Xóa tài khoản
                </button>
            </div>

            <div>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Hủy
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Cập nhật
                </button>
            </div>
        </div>
    </form>

    <form id="deleteForm" method="POST" action="{{ route('admin.users.destroy', $user->TaiKhoanID) }}" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</div>

<script>
function deleteUser() {
    if (confirm('Bạn có chắc muốn xóa tài khoản "{{ $user->Email }}"?\n\nHành động này không thể hoàn tác!')) {
        document.getElementById('deleteForm').submit();
    }
}
</script>
@endsection
