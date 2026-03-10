@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-tags" style="color: var(--primary-color);"></i>
        Thêm chương trình khuyến mãi
    </h1>
    <div class="page-breadcrumb">
        <a href="{{ route('layouts.admin') }}"><i class="fas fa-home"></i> Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('admin.promotions.index') }}">Khuyến mãi</a>
        <i class="fas fa-chevron-right"></i>
        <span>Thêm mới</span>
    </div>
</div>

<div class="content-card">
    <form method="POST" action="{{ route('admin.promotions.store') }}">
        @csrf

        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-barcode" style="color: #FF6B9D;"></i> Mã khuyến mãi <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="MaKhuyenMai" class="form-control @error('MaKhuyenMai') is-invalid @enderror" 
                           value="{{ old('MaKhuyenMai') }}" required 
                           placeholder="Ví dụ: SUMMER2025, WELCOME50">
                    @error('MaKhuyenMai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-gift" style="color: #FF6B9D;"></i> Tên chương trình <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="TenChuongTrinh" class="form-control @error('TenChuongTrinh') is-invalid @enderror" 
                           value="{{ old('TenChuongTrinh') }}" required 
                           placeholder="Ví dụ: Giảm giá mùa hè, Khuyến mãi Black Friday...">
                    @error('TenChuongTrinh')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-percent" style="color: #FF6B9D;"></i> Phần trăm giảm giá (%) <span class="text-danger">*</span>
                    </label>
                    <input type="number" name="PhanTramGiamGia" class="form-control @error('PhanTramGiamGia') is-invalid @enderror" 
                           value="{{ old('PhanTramGiamGia') }}" required min="5" max="100" step="1"
                           placeholder="5 - 100" oninput="this.value=this.value.replace(/[^0-9]/g,''); if(this.value) this.value = Math.max(5, Math.min(100, parseInt(this.value)));">
                    @error('PhanTramGiamGia')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> Nhập số nguyên từ 5 đến 100
                    </small>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-calendar-alt" style="color: #FF6B9D;"></i> Ngày bắt đầu <span class="text-danger">*</span>
                        </label>
                        <input type="datetime-local" name="NgayBatDau" class="form-control @error('NgayBatDau') is-invalid @enderror" 
                               value="{{ old('NgayBatDau') }}" required>
                        @error('NgayBatDau')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-calendar-check" style="color: #FF6B9D;"></i> Ngày kết thúc <span class="text-danger">*</span>
                        </label>
                        <input type="datetime-local" name="NgayKetThuc" class="form-control @error('NgayKetThuc') is-invalid @enderror" 
                               value="{{ old('NgayKetThuc') }}" required>
                        @error('NgayKetThuc')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="fas fa-exclamation-triangle"></i> Phải sau ngày bắt đầu
                        </small>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-toggle-on" style="color: #FF6B9D;"></i> Trạng thái
                    </label>
                    <select name="TrangThai" class="form-select">
                        <option value="1" {{ old('TrangThai', 1) == 1 ? 'selected' : '' }}>Hoạt động</option>
                        <option value="0" {{ old('TrangThai') == 0 ? 'selected' : '' }}>Tạm dừng</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-user text-primary"></i> Nhân viên tạo
                    </label>
                    @php $currentNv = Auth::user()->nhanvien ?? null; @endphp
                    @if($currentNv)
                        <input type="hidden" name="NhanVienID" value="{{ $currentNv->NhanVienID }}">
                        <input type="text" class="form-control" value="{{ $currentNv->HoTen }}" readonly>
                    @else
                        <select name="NhanVienID" class="form-select">
                            <option value="">-- Chọn nhân viên --</option>
                            @foreach($nhanviens as $nv)
                                <option value="{{ $nv->NhanVienID }}" {{ old('NhanVienID') == $nv->NhanVienID ? 'selected' : '' }}>
                                    {{ $nv->HoTen }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-box text-primary"></i> Áp dụng cho sản phẩm/dịch vụ
                    </label>
                    @error('products')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    <div class="mb-2">
                        <input type="text" id="productSearch" class="form-control" 
                               placeholder="Tìm kiếm sản phẩm/dịch vụ..." 
                               onkeyup="filterProducts()">
                    </div>
                    <div class="border rounded p-3" id="productsList" style="max-height: 300px; overflow-y: auto;">
                        @if($products->isEmpty())
                            <p class="text-muted">Chưa có sản phẩm nào</p>
                        @else
                            @foreach($products as $product)
                                <div class="form-check mb-2 product-item" data-name="{{ strtolower($product->Ten) }}" data-type="{{ $product->LoaiHinh == 1 ? 'dịch vụ' : 'sản phẩm' }}">
                                    <input class="form-check-input" type="checkbox" name="products[]" 
                                           value="{{ $product->DV_SPID }}" id="product_{{ $product->DV_SPID }}"
                                           {{ in_array($product->DV_SPID, old('products', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="product_{{ $product->DV_SPID }}">
                                        <strong>{{ $product->Ten }}</strong>
                                        <span class="text-muted">- {{ number_format($product->GiaBan) }}₫</span>
                                        @if($product->LoaiHinh == 1)
                                            <span class="badge bg-info">Dịch vụ</span>
                                        @else
                                            <span class="badge bg-success">Sản phẩm</span>
                                        @endif
                                    </label>
                                </div>
                            @endforeach
                        @endif
                    </div>
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> Chọn các sản phẩm/dịch vụ áp dụng khuyến mãi này. Mỗi sản phẩm chỉ có thể trong một khuyến mãi.
                    </small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="alert alert-info">
                    <i class="fas fa-lightbulb"></i>
                    <strong>Hướng dẫn:</strong>
                    <ul class="mb-0 mt-2" style="font-size: 0.9rem;">
                        <li>Tên chương trình ngắn gọn, thu hút</li>
                        <li>Tỷ lệ giảm từ 0% đến 100%</li>
                        <li>Thời gian phải hợp lý</li>
                        <li>Có thể giới hạn giảm tối đa</li>
                    </ul>
                </div>

                <div class="alert alert-success">
                    <i class="fas fa-calculator"></i>
                    <strong>Ví dụ tính giảm:</strong>
                    <p class="mb-0 mt-2" style="font-size: 0.9rem;">
                        <strong>Đơn hàng:</strong> 1.000.000đ<br>
                        <strong>Giảm 20%:</strong> 200.000đ<br>
                        <strong>Giá sau khi giảm:</strong> 800.000đ
                    </p>
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-bell"></i>
                    <strong>Lưu ý:</strong>
                    <p class="mb-0 mt-2" style="font-size: 0.9rem;">
                        Sau khi tạo, khuyến mãi sẽ tự động áp dụng trong thời gian hiệu lực.
                    </p>
                </div>
            </div>
        </div>

        <hr>

        <div class="text-end">
            <a href="{{ route('admin.promotions.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Hủy
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Lưu khuyến mãi
            </button>
        </div>
    </form>
</div>

<script>
function filterProducts() {
    const searchTerm = document.getElementById('productSearch').value.toLowerCase();
    const productItems = document.querySelectorAll('.product-item');
    
    productItems.forEach(item => {
        const productName = item.getAttribute('data-name');
        const productType = item.getAttribute('data-type');
        const matchesSearch = productName.includes(searchTerm) || productType.includes(searchTerm);
        
        if (matchesSearch || searchTerm === '') {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>
@endsection
