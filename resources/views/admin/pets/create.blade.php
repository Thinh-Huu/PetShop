@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-paw" style="color: var(--primary-color);"></i>
        Thêm thú cưng mới
    </h1>
    <div class="page-breadcrumb">
        <a href="{{ route('layouts.admin') }}"><i class="fas fa-home"></i> Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('admin.pets.index') }}">Thú cưng</a>
        <i class="fas fa-chevron-right"></i>
        <span>Thêm mới</span>
    </div>
</div>

<div class="content-card">
    <form id="pet-form" method="POST" action="{{ route('admin.pets.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-md-8">
                <h5 class="mb-3" style="color: #FF6B9D;">
                    <i class="fas fa-info-circle"></i> Thông tin cơ bản
                </h5>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-paw" style="color: #FF6B9D;"></i> Tên thú cưng <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="TenThuCung" class="form-control @error('TenThuCung') is-invalid @enderror"
                        value="{{ old('TenThuCung') }}" required placeholder="Ví dụ: Milo, Lucy, Max...">
                    @error('TenThuCung')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-dog" style="color: #FF6B9D;"></i> Giống loại <span class="text-danger">*</span>
                        </label>
                        <select name="GiongLoaiID" class="form-select @error('GiongLoaiID') is-invalid @enderror" required>
                            <option value="">-- Chọn giống loại --</option>
                            @foreach($breeds as $breed)
                            <option value="{{ $breed->GiongLoaiID }}" {{ old('GiongLoaiID') == $breed->GiongLoaiID ? 'selected' : '' }}>
                                {{ $breed->TenGiong ?? $breed->TenGiongLoai ?? 'N/A' }} ({{ $breed->LoaiThuCung ?? '' }})
                            </option>
                            @endforeach
                        </select>
                        @error('GiongLoaiID')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-user" style="color: #FF6B9D;"></i> Chủ sở hữu <span class="text-danger">*</span>
                        </label>
                        <select name="KhachHangID" class="form-select @error('KhachHangID') is-invalid @enderror" required>
                            <option value="">-- Chọn khách hàng --</option>
                            @foreach($owners as $owner)
                            <option value="{{ $owner->KhachHangID }}" {{ old('KhachHangID') == $owner->KhachHangID ? 'selected' : '' }}>
                                {{ optional($owner->taikhoan)->HoTen ?? optional($owner->taikhoan)->Email ?? $owner->HoTen ?? 'N/A' }}
                            </option>
                            @endforeach
                        </select>
                        @error('KhachHangID')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-birthday-cake" style="color: #FF6B9D;"></i> Ngày sinh
                        </label>
                        <input type="date" name="NgaySinh" class="form-control" value="{{ old('NgaySinh') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-palette" style="color: #FF6B9D;"></i> Màu lông
                        </label>
                        <input type="text" name="MauLong" class="form-control" value="{{ old('MauLong') }}"
                            placeholder="Ví dụ: Vàng, Trắng, Đen...">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-weight-hanging" style="color: #FF6B9D;"></i> Cân nặng (kg)
                        </label>
                        <input type="number" name="CanNang" step="0.1" min="0.1" max="50" class="form-control @error('CanNang') is-invalid @enderror"
                            value="{{ old('CanNang') }}" placeholder="Ví dụ: 4.5">
                        @error('CanNang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3"></div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-venus-mars" style="color: #FF6B9D;"></i> Giới tính <span class="text-danger">*</span>
                        </label>
                        <select name="GioiTinh" class="form-select @error('GioiTinh') is-invalid @enderror" required>
                            <option value="">-- Chọn giới tính --</option>
                            <option value="Đực" {{ old('GioiTinh') == 'Đực' ? 'selected' : '' }}>Đực</option>
                            <option value="Cái" {{ old('GioiTinh') == 'Cái' ? 'selected' : '' }}>Cái</option>
                        </select>
                        @error('GioiTinh') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-image" style="color: #FF6B9D;"></i> Ảnh đại diện (file)
                        </label>
                        <div id="pet-avatar-preview" class="mb-2" style="min-height: 120px;">
                            <div id="avatar-placeholder" class="d-flex align-items-center justify-content-center" 
                                 style="height:120px;width:120px;background:#f0f0f0;border-radius:8px;border:2px dashed #dee2e6;">
                                <i class="fas fa-paw" style="color:#FF6B9D;font-size:40px;"></i>
                            </div>
                        </div>
                        <input type="file" name="AnhDaiDien" id="pet-avatar-input" accept="image/*" class="form-control @error('AnhDaiDien') is-invalid @enderror">
                        <input type="hidden" name="remove_avatar" id="remove-avatar-flag" value="0">
                        @error('AnhDaiDien') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-notes-medical" style="color: #FF6B9D;"></i> Ghi chú sức khỏe
                    </label>
                    <textarea name="GhiChu" class="form-control" rows="3"
                        placeholder="Lịch sử bệnh, dị ứng, thông tin y tế khác...">{{ old('GhiChu') }}</textarea>
                </div>
            </div>

            <div class="col-md-4">
                <div class="alert alert-info">
                    <i class="fas fa-lightbulb"></i>
                    <strong>Hướng dẫn:</strong>
                    <ul class="mb-0 mt-2 ps-3" style="font-size: 0.9rem;">
                        <li>Điền đầy đủ thông tin thú cưng</li>
                        <li>Chọn đúng giống loại và chủ</li>
                        <li>Ghi rõ lịch sử y tế nếu có</li>
                        <li>Ngày sinh giúp tính tuổi chính xác</li>
                    </ul>
                </div>

                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <strong>Sau khi thêm:</strong>
                    <ul class="mb-0 mt-2 ps-3" style="font-size: 0.9rem;">
                        <li>Lập lịch tiêm phòng</li>
                        <li>Theo dõi sức khỏe</li>
                        <li>Đặt lịch khám/spa</li>
                        <li>Quản lý hồ sơ y tế</li>
                    </ul>
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Lưu ý:</strong>
                    <p class="mb-0 mt-2" style="font-size: 0.9rem;">
                        Thông tin chính xác giúp chăm sóc thú cưng tốt hơn.
                    </p>
                </div>
            </div>
        </div>

        <hr>

        <div class="text-end">
            <a href="{{ route('admin.pets.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Hủy
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Lưu thú cưng
            </button>
        </div>
    </form>
</div>

<!-- jQuery (required for Select2) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
// Initialize Select2 for breed and owner selection
document.addEventListener('DOMContentLoaded', function() {
    if (typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
        jQuery('select[name="GiongLoaiID"]').select2({
            placeholder: '-- Chọn giống loại --',
            allowClear: true,
            width: '100%',
            language: {
                noResults: function() {
                    return "Không tìm thấy kết quả";
                },
                searching: function() {
                    return "Đang tìm kiếm...";
                }
            }
        });
        
        jQuery('select[name="KhachHangID"]').select2({
            placeholder: '-- Chọn khách hàng --',
            allowClear: true,
            width: '100%',
            language: {
                noResults: function() {
                    return "Không tìm thấy kết quả";
                },
                searching: function() {
                    return "Đang tìm kiếm...";
                }
            }
        });
    }
});
</script>

<!-- API helpers and admin pets client -->
<script src="{{ asset('js/api-utils.js') }}"></script>
<script src="{{ asset('js/admin-pets.js') }}"></script>

<script>
// Handle pet avatar preview and removal for create form
document.addEventListener('DOMContentLoaded', function() {
    const avatarInput = document.getElementById('pet-avatar-input');
    const avatarPreview = document.getElementById('pet-avatar-preview');
    const removeAvatarFlag = document.getElementById('remove-avatar-flag');
    const avatarPlaceholder = document.getElementById('avatar-placeholder');

    if (avatarInput) {
        avatarInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    let previewHtml = '<div class="position-relative d-inline-block">' +
                        '<img src="' + e.target.result + '" alt="preview" ' +
                        'style="height:120px;width:120px;object-fit:cover;border-radius:8px;border:2px solid #dee2e6;display:block;">' +
                        '<button type="button" id="remove-avatar-btn" class="btn btn-sm btn-danger position-absolute" ' +
                        'style="top:5px;right:5px;" title="Xóa ảnh">' +
                        '<i class="fas fa-times"></i>' +
                        '</button>' +
                        '</div>';
                    avatarPreview.innerHTML = previewHtml;
                    const newRemoveBtn = document.getElementById('remove-avatar-btn');
                    if (newRemoveBtn) {
                        newRemoveBtn.addEventListener('click', removeAvatar);
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }

    function removeAvatar() {
        if (confirm('Bạn có chắc chắn muốn xóa ảnh này?')) {
            if (avatarInput) {
                avatarInput.value = '';
            }
            if (removeAvatarFlag) {
                removeAvatarFlag.value = '1';
            }
            avatarPreview.innerHTML = '<div id="avatar-placeholder" class="d-flex align-items-center justify-content-center" ' +
                'style="height:120px;width:120px;background:#f0f0f0;border-radius:8px;border:2px dashed #dee2e6;">' +
                '<i class="fas fa-paw" style="color:#FF6B9D;font-size:40px;"></i>' +
                '</div>';
        }
    }
});
</script>
@endsection