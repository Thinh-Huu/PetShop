@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-box" style="color: var(--primary-color);"></i>
        Thêm sản phẩm / dịch vụ mới
    </h1>
    <div class="page-breadcrumb">
        <a href="{{ route('layouts.admin') }}"><i class="fas fa-home"></i> Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('admin.products.index') }}">Sản phẩm</a>
        <i class="fas fa-chevron-right"></i>
        <span>Thêm mới</span>
    </div>
</div>

<div class="content-card">
    <form id="createProductForm" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-layer-group" style="color: #FF6B9D;"></i> Loại hình <span class="text-danger">*</span>
                    </label>
                    <select name="LoaiHinh" class="form-select @error('LoaiHinh') is-invalid @enderror" required>
                        <option value="">-- Chọn loại hình --</option>
                        <option value="San pham" {{ old('LoaiHinh') == 'San pham' ? 'selected' : '' }}>Sản phẩm</option>
                        <option value="Dich vu" {{ old('LoaiHinh') == 'Dich vu' ? 'selected' : '' }}>Dịch vụ</option>
                    </select>
                    @error('LoaiHinh')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-tag" style="color: #FF6B9D;"></i> Tên sản phẩm/dịch vụ <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="Ten" class="form-control @error('Ten') is-invalid @enderror" 
                           value="{{ old('Ten') }}" required placeholder="Nhập tên sản phẩm/dịch vụ">
                    @error('Ten')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-align-left" style="color: #FF6B9D;"></i> Mô tả
                    </label>
                    <textarea name="MoTa" class="form-control" rows="4" placeholder="Mô tả chi tiết về sản phẩm/dịch vụ">{{ old('MoTa') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-dollar-sign" style="color: #FF6B9D;"></i> Giá bán <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" name="GiaBan" class="form-control @error('GiaBan') is-invalid @enderror" 
                                       value="{{ old('GiaBan') }}" required min="0" step="1000" placeholder="0">
                                <span class="input-group-text">₫</span>
                            </div>
                            @error('GiaBan')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-list" style="color: #FF6B9D;"></i> Loại <span class="text-danger">*</span>
                            </label>
                            <select name="LoaiDV_SPID" class="form-select @error('LoaiDV_SPID') is-invalid @enderror" required>
                                <option value="">-- Chọn loại --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->LoaiDV_SPID }}" {{ old('LoaiDV_SPID') == $cat->LoaiDV_SPID ? 'selected' : '' }}>
                                        {{ $cat->TenLoai }}
                                    </option>
                                @endforeach
                            </select>
                            @error('LoaiDV_SPID')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3" id="inventoryField">
                            <label class="form-label fw-bold">
                                <i class="fas fa-boxes" style="color: #FF6B9D;"></i> Số lượng tồn kho ban đầu
                            </label>
                            <input type="number" name="SoLuongTon" class="form-control" 
                                   value="{{ old('SoLuongTon', 0) }}" min="0" placeholder="0">
                        </div>
                    </div>
                </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-balance-scale" style="color: #FF6B9D;"></i> Đơn vị tính
                                </label>
                                <input type="text" name="DonViTinh" class="form-control @error('DonViTinh') is-invalid @enderror"
                                       value="{{ old('DonViTinh') }}" placeholder="ví dụ: hộp, chai, liều">
                                @error('DonViTinh')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                <!-- Thông tin Vaccine (chỉ hiện khi chọn loại Vaccine) -->
                <div id="vaccineFields" style="display: none;">
                    <hr>
                    <h5 class="mb-3"><i class="fas fa-syringe" style="color: #FF6B9D;"></i> Thông tin Vaccine</h5>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-globe" style="color: #FF6B9D;"></i> Nước sản xuất <span class="text-danger vaccine-required">*</span>
                        </label>
                        <select name="NuocSanXuat" id="NuocSanXuat" class="form-select @error('NuocSanXuat') is-invalid @enderror">
                            <option value="">-- Chọn quốc gia --</option>
                            @foreach(config('countries', []) as $country)
                                <option value="{{ $country }}" {{ old('NuocSanXuat') == $country ? 'selected' : '' }}>
                                    {{ $country }}
                                </option>
                            @endforeach
                        </select>
                        @error('NuocSanXuat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-calendar-alt" style="color: #FF6B9D;"></i> Thời hạn sử dụng <span class="text-danger vaccine-required">*</span>
                        </label>
                        <input type="date" name="ThoiHanSuDung" id="ThoiHanSuDung" 
                               class="form-control @error('ThoiHanSuDung') is-invalid @enderror" 
                               value="{{ old('ThoiHanSuDung') }}"
                               min="{{ date('Y-m-d') }}">
                        @error('ThoiHanSuDung')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-industry" style="color: #FF6B9D;"></i> Ngày sản xuất <span class="text-danger vaccine-required">*</span>
                        </label>
                        <input type="date" name="NgaySanXuat" id="NgaySanXuat"
                               class="form-control @error('NgaySanXuat') is-invalid @enderror"
                               value="{{ old('NgaySanXuat') }}">
                        @error('NgaySanXuat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-image text-primary"></i> Hình ảnh
                    </label>
                    <input type="file" name="HinhAnh" id="imageInput" class="form-control" accept="image/*" onchange="previewImage(event)">
                    <div id="imagePreview" class="mt-3 text-center position-relative" style="display: none;">
                        <img id="preview" src="" alt="Preview" style="max-width: 100%; max-height: 300px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: block;" onerror="this.onerror=null; removeImage();">
                        <button type="button" id="removeImageBtn" class="btn btn-danger btn-sm position-absolute" style="top: 10px; right: 10px; border-radius: 50%; width: 35px; height: 35px; padding: 0; display: flex; align-items: center; justify-content: center;" onclick="removeImage()" title="Xóa ảnh">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div id="imagePlaceholder" class="mt-3 text-center d-flex align-items-center justify-content-center" style="width: 100%; height: 300px; background-color: #f5f5f5; border-radius: 10px; border: 2px solid #e0e0e0;">
                        <i class="fas fa-paw" style="font-size: 80px; color: #9e9e9e;"></i>
                    </div>
                    <input type="hidden" name="remove_image" id="removeImageFlag" value="0">
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <small>
                        <strong>Lưu ý:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Các trường có dấu <span class="text-danger">*</span> là bắt buộc</li>
                            <li>Giá bán tính bằng VNĐ</li>
                            <li>Hình ảnh nên có kích thước 800x800px</li>
                        </ul>
                    </small>
                </div>
            </div>
        </div>

        <hr>

        <div class="text-end">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Hủy
            </a>
            <button type="submit" id="submitBtn" class="btn btn-primary">
                <i class="fas fa-save"></i> Lưu sản phẩm
            </button>
        </div>
    </form>
</div>

<script src="{{ asset('js/api-utils.js') }}"></script>
<script src="{{ asset('js/admin-product-form.js') }}"></script>
@endsection
