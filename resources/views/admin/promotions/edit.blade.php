@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-edit" style="color: var(--primary-color);"></i>
        Chỉnh sửa khuyến mãi
    </h1>
    <div class="page-breadcrumb">
        <a href="{{ route('layouts.admin') }}"><i class="fas fa-home"></i> Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('admin.promotions.index') }}">Khuyến mãi</a>
        <i class="fas fa-chevron-right"></i>
        <span>Chỉnh sửa: {{ $promotion->TenChuongTrinh }}</span>
    </div>
</div>

<div class="content-card">
    <form method="POST" action="{{ route('admin.promotions.update', $promotion->KhuyenMaiID) }}">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-barcode" style="color: #FF6B9D;"></i> Mã khuyến mãi <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="MaKhuyenMai" class="form-control @error('MaKhuyenMai') is-invalid @enderror" 
                           value="{{ old('MaKhuyenMai', $promotion->MaKhuyenMai) }}" required>
                    @error('MaKhuyenMai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-gift" style="color: #FF6B9D;"></i> Tên chương trình <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="TenChuongTrinh" class="form-control @error('TenChuongTrinh') is-invalid @enderror" 
                           value="{{ old('TenChuongTrinh', $promotion->TenChuongTrinh) }}" required>
                    @error('TenChuongTrinh')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-percent" style="color: #FF6B9D;"></i> Phần trăm giảm giá (%) <span class="text-danger">*</span>
                    </label>
                    @php
                        $oldPt = old('PhanTramGiamGia');
                        if ($oldPt !== null && $oldPt !== '') {
                            $ptVal = is_numeric($oldPt) ? rtrim(rtrim(sprintf('%.2f', $oldPt), '0'), '.') : $oldPt;
                        } else {
                            $ptRaw = $promotion->PhanTramGiamGia ?? null;
                            $ptVal = is_numeric($ptRaw) ? rtrim(rtrim(sprintf('%.2f', $ptRaw), '0'), '.') : ($ptRaw ?? '');
                        }
                    @endphp
                          <input type="number" name="PhanTramGiamGia" class="form-control @error('PhanTramGiamGia') is-invalid @enderror" 
                              value="{{ $ptVal }}" required min="5" max="100" step="1" oninput="this.value=this.value.replace(/[^0-9]/g,''); if(this.value) this.value = Math.max(5, Math.min(100, parseInt(this.value)));">
                    @error('PhanTramGiamGia')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-calendar-alt" style="color: #FF6B9D;"></i> Ngày bắt đầu <span class="text-danger">*</span>
                        </label>
                        <input type="datetime-local" name="NgayBatDau" class="form-control @error('NgayBatDau') is-invalid @enderror" 
                               value="{{ old('NgayBatDau', $promotion->NgayBatDau ? \Carbon\Carbon::parse($promotion->NgayBatDau)->format('Y-m-d\TH:i') : '') }}" required>
                        @error('NgayBatDau')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-calendar-check" style="color: #FF6B9D;"></i> Ngày kết thúc <span class="text-danger">*</span>
                        </label>
                        <input type="datetime-local" name="NgayKetThuc" class="form-control @error('NgayKetThuc') is-invalid @enderror" 
                               value="{{ old('NgayKetThuc', $promotion->NgayKetThuc ? \Carbon\Carbon::parse($promotion->NgayKetThuc)->format('Y-m-d\TH:i') : '') }}" required>
                        @error('NgayKetThuc')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-toggle-on" style="color: #FF6B9D;"></i> Trạng thái
                    </label>
                    @php
                        $now = \Carbon\Carbon::now();
                        $ngayBatDau = $promotion->NgayBatDau ? \Carbon\Carbon::parse($promotion->NgayBatDau) : null;
                        $ngayKetThuc = $promotion->NgayKetThuc ? \Carbon\Carbon::parse($promotion->NgayKetThuc) : null;
                        $currentStatus = old('TrangThai', $promotion->TrangThai);
                        
                        // Auto-determine status if not manually set
                        if ($ngayBatDau && $ngayKetThuc) {
                            if ($ngayKetThuc->lt($now)) {
                                $autoStatus = 3; // Đã kết thúc
                            } elseif ($ngayBatDau->gt($now)) {
                                $autoStatus = 2; // Sắp diễn ra
                            } else {
                                $autoStatus = 1; // Đang hoạt động
                            }
                        } else {
                            $autoStatus = $currentStatus;
                        }
                    @endphp
                    <select name="TrangThai" class="form-select" id="statusSelect">
                        <option value="1" {{ $currentStatus == 1 ? 'selected' : '' }}>Đang hoạt động</option>
                        <option value="2" {{ $currentStatus == 2 ? 'selected' : '' }}>Sắp diễn ra</option>
                        <option value="3" {{ $currentStatus == 3 ? 'selected' : '' }}>Đã kết thúc</option>
                        <option value="0" {{ $currentStatus == 0 ? 'selected' : '' }}>Tạm dừng</option>
                    </select>
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> 
                        @if($ngayBatDau && $ngayKetThuc)
                            @if($ngayKetThuc->lt($now))
                                Trạng thái tự động: <strong>Đã kết thúc</strong> (ngày kết thúc đã qua)
                            @elseif($ngayBatDau->gt($now))
                                Trạng thái tự động: <strong>Sắp diễn ra</strong> (chưa đến ngày bắt đầu)
                            @else
                                Trạng thái tự động: <strong>Đang hoạt động</strong> (trong thời gian hiệu lực)
                            @endif
                        @endif
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-user text-primary"></i> Nhân viên tạo
                    </label>
                    @php $creator = $promotion->nhanvien ?? null; @endphp
                    @if($creator)
                        <input type="hidden" name="NhanVienID" value="{{ $creator->NhanVienID }}">
                        <input type="text" class="form-control" value="{{ $creator->HoTen }}" readonly>
                    @else
                        <input type="hidden" name="NhanVienID" value="{{ $promotion->NhanVienID }}">
                        <input type="text" class="form-control" value="Không xác định (ID: {{ $promotion->NhanVienID }})" readonly>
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
                        @php
                            $selectedProducts = old('products', $promotion->sanphams->pluck('DV_SPID')->toArray());
                        @endphp
                        @if($products->isEmpty())
                            <p class="text-muted">Chưa có sản phẩm nào</p>
                        @else
                            @foreach($products as $product)
                                <div class="form-check mb-2 product-item" data-name="{{ strtolower($product->Ten) }}" data-type="{{ $product->LoaiHinh == 1 ? 'dịch vụ' : 'sản phẩm' }}">
                                    <input class="form-check-input" type="checkbox" name="products[]" 
                                           value="{{ $product->DV_SPID }}" id="product_{{ $product->DV_SPID }}"
                                           {{ in_array($product->DV_SPID, $selectedProducts) ? 'checked' : '' }}>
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
                    @if($promotion->sanphams->count() > 0)
                        <div class="alert alert-info mt-2 mb-0">
                            <small>
                                <strong>Hiện đang áp dụng cho:</strong> {{ $promotion->sanphams->count() }} sản phẩm
                            </small>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-md-4">
                @php
                    $now = now();
                    $start = $promotion->NgayBatDau ? \Carbon\Carbon::parse($promotion->NgayBatDau) : null;
                    $end = $promotion->NgayKetThuc ? \Carbon\Carbon::parse($promotion->NgayKetThuc) : null;
                    
                    $status = 'unknown';
                    if ($start && $end) {
                        if ($now->lt($start)) {
                            $status = 'upcoming';
                        } elseif ($now->between($start, $end)) {
                            $status = 'active';
                        } else {
                            $status = 'expired';
                        }
                    }
                @endphp

                @if($status == 'active')
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <strong>Đang hoạt động</strong>
                    <p class="mb-0 mt-2" style="font-size: 0.9rem;">
                        Chương trình đang áp dụng cho đơn hàng.
                    </p>
                </div>
                @elseif($status == 'upcoming')
                <div class="alert alert-warning">
                    <i class="fas fa-clock"></i>
                    <strong>Sắp diễn ra</strong>
                    <p class="mb-0 mt-2" style="font-size: 0.9rem;">
                        Chương trình sẽ bắt đầu vào {{ $start->format('d/m/Y H:i') }}
                    </p>
                </div>
                @elseif($status == 'expired')
                <div class="alert alert-danger">
                    <i class="fas fa-times-circle"></i>
                    <strong>Đã kết thúc</strong>
                    <p class="mb-0 mt-2" style="font-size: 0.9rem;">
                        Chương trình đã hết hạn. Cập nhật thời gian để kích hoạt lại.
                    </p>
                </div>
                @endif

                <div class="alert alert-secondary">
                    <i class="fas fa-calculator"></i>
                    <strong>Tính toán giảm giá:</strong>
                    <p class="mb-0 mt-2" style="font-size: 0.9rem;">
                        <strong>Tỷ lệ:</strong>
                        @php
                            $pt = $promotion->PhanTramGiamGia ?? null;
                            $ptDisplay = is_numeric($pt) ? rtrim(rtrim(sprintf('%.2f', $pt), '0'), '.') : '-';
                        @endphp
                        {{ $ptDisplay }}%<br>
                        @if(isset($promotion->GiaTriGiamToiDa) && $promotion->GiaTriGiamToiDa)
                        <strong>Giảm tối đa:</strong> {{ number_format($promotion->GiaTriGiamToiDa) }}đ
                        @else
                        <strong>Giảm tối đa:</strong> Không giới hạn
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <hr>

        <div class="d-flex justify-content-between align-items-center">
            <div>
                <button type="button" class="btn btn-danger" onclick="deletePromotion()">
                    <i class="fas fa-trash"></i> Xóa chương trình
                </button>
            </div>

            <div>
                <a href="{{ route('admin.promotions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Hủy
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Cập nhật
                </button>
            </div>
        </div>
    </form>

    <form id="deleteForm" method="POST" action="{{ route('admin.promotions.destroy', $promotion->KhuyenMaiID) }}" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</div>

<script>
function deletePromotion() {
    if (confirm('Bạn có chắc muốn xóa chương trình "{{ $promotion->TenChuongTrinh }}"?\n\nHành động này không thể hoàn tác!')) {
        document.getElementById('deleteForm').submit();
    }
}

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
