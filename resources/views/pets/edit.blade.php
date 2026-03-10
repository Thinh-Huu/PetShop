@extends('layouts.app')

@section('title', 'Sửa thông tin thú cưng')

@section('content')
<style>
    .pet-form-container {
        padding: 40px 0;
        min-height: 70vh;
        background: #FFF8F3;
    }
    
    .form-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    .form-header {
        background: #FF6B9D;
        color: white;
        padding: 40px;
        text-align: center;
    }
    
    .form-header h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .form-header p {
        opacity: 0.9;
        margin-bottom: 0;
        font-size: 1.1rem;
    }
    
    .form-header i {
        font-size: 3rem;
        margin-bottom: 15px;
        display: block;
    }
    
    .form-body {
        padding: 40px;
    }
    
    .form-floating {
        margin-bottom: 25px;
    }
    
    .form-floating > .form-control,
    .form-floating > .form-select {
        height: 60px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    
    .form-floating > .form-control:focus,
    .form-floating > .form-select:focus {
        border-color: #FF6B9D;
        box-shadow: 0 0 0 3px rgba(255,107,157,0.08);
    }
    
    .form-floating > label {
        color: #718096;
        padding: 1.2rem 1rem;
    }
    
    .form-floating textarea.form-control {
        height: 120px !important;
        padding-top: 1.625rem;
    }
    
    .input-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #FF6B9D;
        font-size: 1.2rem;
        z-index: 4;
    }
    
    .form-floating.with-icon > .form-control,
    .form-floating.with-icon > .form-select {
        padding-left: 45px;
        padding-right: 2.5rem;
    }
    
    .form-floating.with-icon > label {
        padding-left: 45px;
    }
    
    /* Fix alignment for select with icon */
    .form-floating.with-icon > .form-select {
        background-position: right 0.75rem center;
        padding-right: 2.5rem;
    }
    
    /* Ensure Select2 works properly with icon */
    .form-floating.with-icon .select2-container--default .select2-selection--single {
        height: 60px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding-left: 45px;
    }
    
    .form-floating.with-icon .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 0;
        padding-right: 20px;
        line-height: 80px;
        display: flex;
        align-items: flex-end;
        padding-bottom: 8px;
    }
    
    .form-floating.with-icon .select2-container--default .select2-selection--single .select2-selection__arrow {
        right: 30px;
        height: 60px;
    }
    
    .form-floating.with-icon .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #FF6B9D;
        box-shadow: 0 0 0 3px rgba(255,107,157,0.08);
    }
    
    .btn-back {
        background: #eaeaea;
        color: #2d3748;
        border: none;
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-back:hover {
        background: #cbd5e0;
        color: #1a202c;
        transform: translateY(-2px);
    }
    
    .btn-submit {
        background: #FF6B9D;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 12px 40px;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s ease;
    }
    
    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(255,107,157,0.18);
        color: white;
    }
    
    .alert-modern {
        border: none;
        border-radius: 12px;
        padding: 15px 20px;
        margin-bottom: 25px;
    }
    
    .invalid-feedback {
        font-size: 0.875rem;
        margin-top: 5px;
    }
    /* Force readable text/background for breed select and its options where global CSS may override colors */
    select[name="GiongLoaiID"], select[name="GiongLoaiID"] option {
        color: #000 !important;
        background-color: #fff !important;
    }
</style>

<div class="pet-form-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="form-card">
                    <div class="form-header">
                        <i class="fas fa-paw"></i>
                        <h2>Sửa thông tin thú cưng</h2>
                        <p>Cập nhật thông tin cho {{ $pet->TenThuCung }}</p>
                    </div>

                    <div class="form-body">
                        @if($errors->any())
                            <div class="alert alert-danger alert-modern">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <strong>Vui lòng kiểm tra lại thông tin!</strong>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('pets.update', $pet->ThuCungID) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Avatar Upload -->
                        <div class="text-center mb-4">
                            <div class="avatar-upload-container" style="position: relative; display: inline-block; width: 150px; height: 150px;">
                                <img id="avatarPreview"
                                    src="{{ $pet->AnhDaiDienURL ? asset($pet->AnhDaiDienURL) : asset('images/default-pet.png') }}"
                                        alt="Pet Avatar"
                                        @if(!$pet->AnhDaiDienURL) style="display: none;" @else style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid #FF6B9D; box-shadow: 0 5px 15px rgba(0,0,0,0.12); position: relative; z-index: 1;" @endif
                                    onerror="this.onerror=null; this.style.display='none'; var placeholder = document.getElementById('avatarPlaceholder'); if(placeholder) placeholder.style.display='flex'; var removeBtn = document.getElementById('removeAvatarBtn'); if(removeBtn) removeBtn.style.display='none';">
                                <div id="avatarPlaceholder" @if($pet->AnhDaiDienURL) style="display: none; width: 150px; height: 150px; border-radius: 50%; background: #FF6B9D; align-items: center; justify-content: center; border: 4px solid #FF6B9D; box-shadow: 0 5px 15px rgba(0,0,0,0.12); position: absolute; top: 0; left: 0; z-index: 1;" @else style="display: flex; width: 150px; height: 150px; border-radius: 50%; background: #FF6B9D; align-items: center; justify-content: center; border: 4px solid #FF6B9D; box-shadow: 0 5px 15px rgba(0,0,0,0.12); position: absolute; top: 0; left: 0; z-index: 1;" @endif>
                                    <i class="fas fa-paw" style="font-size: 60px; color: white;"></i>
                                </div>
                                <label for="Avatar" style="position: absolute; bottom: 5px; right: 5px; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 3px 10px rgba(0,0,0,0.3); z-index: 10;">
                                    <i class="fas fa-camera"></i>
                                </label>
                                @if($pet->AnhDaiDienURL)
                                <button type="button" id="removeAvatarBtn" style="position: absolute; top: 5px; right: 5px; background: #dc3545; color: white; border: none; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.3); z-index: 10;" title="Xóa ảnh">
                                    <i class="fas fa-times"></i>
                                </button>
                                @endif
                                <input type="file"
                                    class="d-none @error('Avatar') is-invalid @enderror"
                                    id="Avatar"
                                    name="Avatar"
                                    accept="image/*"
                                    onchange="previewAvatar(this)">
                                <input type="hidden" name="remove_avatar" id="removeAvatarFlag" value="0">
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> Nhấn vào biểu tượng máy ảnh để thay đổi ảnh
                                </small>
                            </div>
                            @error('Avatar')
                            <div class="invalid-feedback d-block">
                                <strong>{{ $message }}</strong>
                            </div>
                            @enderror
                        </div>

                            <div class="form-floating with-icon">
                                <i class="fas fa-tag input-icon"></i>
                                <input type="text" 
                                       class="form-control @error('TenThuCung') is-invalid @enderror"
                                       id="TenThuCung" 
                                       name="TenThuCung" 
                                       value="{{ old('TenThuCung', $pet->TenThuCung) }}" 
                                       placeholder="Tên thú cưng"
                                       required>
                                <label for="TenThuCung">Tên thú cưng</label>
                                @error('TenThuCung')
                                <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="form-floating with-icon">
                                <i class="fas fa-dna input-icon"></i>
                                <select class="form-select @error('GiongLoaiID') is-invalid @enderror"
                                        id="GiongLoaiID" 
                                        name="GiongLoaiID" 
                                        required>
                                    <option value="">-- Chọn giống loài --</option>
                                    @foreach($breeds as $breed)
                                    <option value="{{ $breed->GiongLoaiID }}"
                                        {{ old('GiongLoaiID', $pet->GiongLoaiID) == $breed->GiongLoaiID ? 'selected' : '' }}>
                                        {{ $breed->TenGiongLoai }} ({{ $breed->LoaiThuCung }})
                                    </option>
                                    @endforeach
                                </select>
                                <label for="GiongLoaiID">Giống loài</label>
                                @error('GiongLoaiID')
                                <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="form-floating with-icon">
                                <i class="fas fa-birthday-cake input-icon"></i>
                                <input type="date" 
                                    class="form-control @error('NgaySinh') is-invalid @enderror"
                                    id="NgaySinh" 
                                    name="NgaySinh" 
                                    value="{{ old('NgaySinh', $pet->NgaySinh ? $pet->NgaySinh->format('Y-m-d') : '') }}"
                                    max="{{ date('Y-m-d') }}"
                                    placeholder="Ngày sinh">
                                <label for="NgaySinh">Ngày sinh</label>
                                @error('NgaySinh')
                                <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="form-floating with-icon">
                                <i class="fas fa-weight-hanging input-icon"></i>
                                <input type="number"
                                       step="0.1"
                                       min="0.1"
                                       max="50"
                                       class="form-control @error('CanNang') is-invalid @enderror"
                                       id="CanNang"
                                       name="CanNang"
                                       value="{{ old('CanNang', $pet->CanNang) }}"
                                       placeholder="Cân nặng (kg)">
                                <label for="CanNang">Cân nặng (kg)</label>
                                @error('CanNang')
                                <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="form-floating with-icon">
                                <i class="fas fa-venus-mars input-icon"></i>
                                <select name="GioiTinh" id="GioiTinh" class="form-select @error('GioiTinh') is-invalid @enderror">
                                    <option value="">-- Chọn giới tính --</option>
                                    <option value="Đực" {{ old('GioiTinh', $pet->GioiTinh) == 'Đực' ? 'selected' : '' }}>Đực</option>
                                    <option value="Cái" {{ old('GioiTinh', $pet->GioiTinh) == 'Cái' ? 'selected' : '' }}>Cái</option>
                                </select>
                                <label for="GioiTinh">Giới tính</label>
                                @error('GioiTinh')
                                <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="form-floating with-icon">
                                <i class="fas fa-palette input-icon"></i>
                                <input type="text" 
                                       class="form-control @error('MauLong') is-invalid @enderror"
                                       id="MauLong" 
                                       name="MauLong" 
                                       value="{{ old('MauLong', $pet->MauLong) }}"
                                       placeholder="Màu lông">
                                <label for="MauLong">Màu lông</label>
                                @error('MauLong')
                                <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="form-floating with-icon">
                                <i class="fas fa-sticky-note input-icon" style="top: 30px;"></i>
                                <textarea class="form-control @error('GhiChu') is-invalid @enderror"
                                          id="GhiChu" 
                                          name="GhiChu" 
                                          placeholder="Ghi chú"
                                          style="resize: none;">{{ old('GhiChu', $pet->GhiChu) }}</textarea>
                                <label for="GhiChu">Ghi chú (sức khỏe, thói quen...)</label>
                                @error('GhiChu')
                                <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-3">
                                <a href="{{ route('pets.index') }}" class="btn btn-back">
                                    <i class="fas fa-arrow-left me-2"></i>Quay lại
                                </a>
                                <button type="submit" class="btn btn-submit">
                                    <i class="fas fa-check-circle me-2"></i>Cập nhật thông tin
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const preview = document.getElementById('avatarPreview');
            const placeholder = document.getElementById('avatarPlaceholder');
            const removeBtn = document.getElementById('removeAvatarBtn');
            preview.src = e.target.result;
            preview.style.display = 'block';
            if (placeholder) placeholder.style.display = 'none';
            if (removeBtn) removeBtn.style.display = 'flex';
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Remove avatar function
document.addEventListener('DOMContentLoaded', function() {
    const removeBtn = document.getElementById('removeAvatarBtn');
    const avatarInput = document.getElementById('Avatar');
    const removeFlag = document.getElementById('removeAvatarFlag');
    const preview = document.getElementById('avatarPreview');
    const placeholder = document.getElementById('avatarPlaceholder');
    
    if (removeBtn) {
        removeBtn.addEventListener('click', function() {
            if (confirm('Bạn có chắc chắn muốn xóa ảnh này?')) {
                if (avatarInput) avatarInput.value = '';
                if (removeFlag) removeFlag.value = '1';
                if (preview) preview.style.display = 'none';
                if (placeholder) placeholder.style.display = 'flex';
                removeBtn.style.display = 'none';
            }
        });
    }
});
</script>

<!-- jQuery (required for Select2) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
// Initialize Select2 for breed selection
document.addEventListener('DOMContentLoaded', function() {
    if (typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
        jQuery('#GiongLoaiID').select2({
            placeholder: '-- Chọn giống loài --',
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
@endsection