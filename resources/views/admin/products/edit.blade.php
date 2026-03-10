@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-edit" style="color: var(--primary-color);"></i>
        Chỉnh sửa sản phẩm / dịch vụ
    </h1>
    <div class="page-breadcrumb">
        <a href="{{ route('layouts.admin') }}"><i class="fas fa-home"></i> Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('admin.products.index') }}">Sản phẩm</a>
        <i class="fas fa-chevron-right"></i>
        <span>Chỉnh sửa</span>
    </div>
</div>

<div class="content-card">
    <form id="editProductForm" enctype="multipart/form-data">
        @csrf
        <input type="hidden" id="productId" value="{{ $product->DV_SPID }}">

        <div class="row">
            <div class="col-md-8">
                <div class="alert alert-info mb-3">
                    <i class="fas fa-barcode"></i> <strong>Mã sản phẩm:</strong> {{ $product->MaDV_SP }}
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-layer-group" style="color: #FF6B9D;"></i> Loại hình <span class="text-danger">*</span>
                    </label>
                    @php
                        $loaiHinhValue = old('LoaiHinh', $product->LoaiHinh == 1 ? 'Dich vu' : 'San pham');
                    @endphp
                    <select name="LoaiHinh" class="form-select @error('LoaiHinh') is-invalid @enderror" required>
                        <option value="">-- Chọn loại hình --</option>
                        <option value="San pham" {{ $loaiHinhValue == 'San pham' ? 'selected' : '' }}>Sản phẩm</option>
                        <option value="Dich vu" {{ $loaiHinhValue == 'Dich vu' ? 'selected' : '' }}>Dịch vụ</option>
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
                           value="{{ old('Ten', $product->Ten) }}" required>
                    @error('Ten')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-align-left" style="color: #FF6B9D;"></i> Mô tả
                    </label>
                    <textarea name="MoTa" class="form-control" rows="4">{{ old('MoTa', $product->MoTa) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-dollar-sign" style="color: #FF6B9D;"></i> Giá bán <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" name="GiaBan" class="form-control @error('GiaBan') is-invalid @enderror" 
                                       value="{{ old('GiaBan', $product->GiaBan) }}" required min="0" step="1000">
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
                                    <option value="{{ $cat->LoaiDV_SPID }}" 
                                            {{ old('LoaiDV_SPID', $product->LoaiDV_SPID) == $cat->LoaiDV_SPID ? 'selected' : '' }}>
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
                                <i class="fas fa-boxes" style="color: #FF6B9D;"></i> Số lượng tồn kho
                            </label>
                            <input type="number" name="SoLuongTon" class="form-control" 
                                   value="{{ old('SoLuongTon', $product->tonkho->SoLuongTon ?? 0) }}" min="0" readonly>
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> Cập nhật tồn kho tại <a href="{{ route('admin.inventories.index') }}">Quản lý tồn kho</a>
                            </small>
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
                                       value="{{ old('DonViTinh', $product->DonViTinh ?? '') }}" placeholder="ví dụ: hộp, chai, liều">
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
                                <option value="{{ $country }}" {{ old('NuocSanXuat', $product->vacxin->NuocSanXuat ?? '') == $country ? 'selected' : '' }}>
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
                   value="{{ old('ThoiHanSuDung', isset($product->vacxin) && !empty($product->vacxin->ThoiHanSuDung) ? \Carbon\Carbon::parse($product->vacxin->ThoiHanSuDung)->format('Y-m-d') : '') }}"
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
                   value="{{ old('NgaySanXuat', isset($product->vacxin) && !empty($product->vacxin->NgaySanXuat) ? \Carbon\Carbon::parse($product->vacxin->NgaySanXuat)->format('Y-m-d') : '') }}">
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
                        <img id="preview" src="{{ $product->HinhAnhURL ? asset('storage/'.$product->HinhAnhURL) : '' }}" alt="{{ $product->Ten }}" 
                             style="max-width: 100%; max-height: 300px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: block;" 
                             onerror="this.onerror=null; removeImage();">
                        <button type="button" id="removeImageBtn" class="btn btn-danger btn-sm position-absolute" style="top: 10px; right: 10px; border-radius: 50%; width: 35px; height: 35px; padding: 0; display: flex; align-items: center; justify-content: center;" onclick="removeImage()" title="Xóa ảnh">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    @php
                        $placeholderClass = $product->HinhAnhURL ? 'd-none' : 'd-flex';
                    @endphp
                    <div id="imagePlaceholder" class="mt-3 text-center {{ $placeholderClass }} align-items-center justify-content-center" style="width: 100%; height: 300px; background-color: #f5f5f5; border-radius: 10px; border: 2px solid #e0e0e0;">
                        <i class="fas fa-paw" style="font-size: 80px; color: #9e9e9e;"></i>
                    </div>
                    <input type="hidden" name="remove_image" id="removeImageFlag" value="0">
                    <script>
                        // Initialize display on page load - run immediately
                        (function() {
                            const placeholder = document.getElementById('imagePlaceholder');
                            const preview = document.getElementById('preview');
                            const container = document.getElementById('imagePreview');
                            
                            // If there's an existing image, hide placeholder and show preview
                            if (preview && preview.src && preview.src.trim() !== '' && !preview.src.includes('data:image')) {
                                if (placeholder) {
                                    placeholder.classList.remove('d-flex');
                                    placeholder.classList.add('d-none');
                                    placeholder.style.visibility = 'hidden';
                                }
                                if (container) {
                                    container.style.display = 'block';
                                }
                                preview.style.display = 'block';
                            } else if (placeholder && (!preview || !preview.src || preview.src.trim() === '')) {
                                placeholder.classList.remove('d-none');
                                placeholder.classList.add('d-flex');
                                placeholder.style.visibility = 'visible';
                                if (container) container.style.display = 'none';
                            }
                        })();
                    </script>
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
                <i class="fas fa-save"></i> Cập nhật
            </button>
        </div>
    </form>
</div>

<script src="{{ asset('js/api-utils.js') }}"></script>
<script src="{{ asset('js/admin-product-form.js') }}"></script>
@endsection
