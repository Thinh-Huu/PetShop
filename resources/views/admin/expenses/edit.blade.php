@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('layouts.admin') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.expenses.index') }}">Chi phí</a></li>
            <li class="breadcrumb-item active">Chỉnh sửa</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <div class="card shadow-sm" style="border: none; border-radius: 15px; background: linear-gradient(135deg, #FFB6C1 0%, #FF6B9D 100%);">
                <div class="card-body py-4">
                    <h3 class="text-white mb-0">
                        <i class="fas fa-edit me-2"></i>Chỉnh sửa Chi phí
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <div class="card shadow-sm" style="border: none; border-radius: 12px;">
                <div class="card-body p-4">
                    <form action="{{ route('admin.expenses.update', $expense->ChiPhiID) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Loại chi phí -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Loại chi phí <span class="text-danger">*</span></label>
                                <select name="LoaiChiPhi" class="form-select @error('LoaiChiPhi') is-invalid @enderror" required>
                                    <option value="">-- Chọn loại --</option>
                                    <option value="Lương" {{ old('LoaiChiPhi', $expense->LoaiChiPhi) == 'Lương' ? 'selected' : '' }}>Lương</option>
                                    <option value="Nhập hàng" {{ old('LoaiChiPhi', $expense->LoaiChiPhi) == 'Nhập hàng' ? 'selected' : '' }}>Nhập hàng</option>
                                    <option value="Điện nước" {{ old('LoaiChiPhi', $expense->LoaiChiPhi) == 'Điện nước' ? 'selected' : '' }}>Điện nước</option>
                                    <option value="Bảo trì" {{ old('LoaiChiPhi', $expense->LoaiChiPhi) == 'Bảo trì' ? 'selected' : '' }}>Bảo trì</option>
                                    <option value="Quảng cáo" {{ old('LoaiChiPhi', $expense->LoaiChiPhi) == 'Quảng cáo' ? 'selected' : '' }}>Quảng cáo</option>
                                    <option value="Khác" {{ old('LoaiChiPhi', $expense->LoaiChiPhi) == 'Khác' ? 'selected' : '' }}>Khác</option>
                                </select>
                                @error('LoaiChiPhi')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tên chi phí -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tên chi phí <span class="text-danger">*</span></label>
                                <input type="text" name="TenChiPhi" class="form-control @error('TenChiPhi') is-invalid @enderror" 
                                       value="{{ old('TenChiPhi', $expense->TenChiPhi) }}" placeholder="VD: Thanh toán tiền điện tháng 1" required>
                                @error('TenChiPhi')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Số tiền -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Số tiền <span class="text-danger">*</span></label>
                                <input type="number" name="SoTien" class="form-control @error('SoTien') is-invalid @enderror" 
                                       value="{{ old('SoTien', $expense->SoTien) }}" placeholder="VD: 5000000" min="0" step="1000" required>
                                @error('SoTien')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Ngày chi phí -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Ngày chi phí <span class="text-danger">*</span></label>
                                <input type="date" name="NgayChiPhi" class="form-control @error('NgayChiPhi') is-invalid @enderror" 
                                       value="{{ old('NgayChiPhi', $expense->NgayChiPhi->format('Y-m-d')) }}" required>
                                @error('NgayChiPhi')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Nhân viên -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Nhân viên phụ trách</label>
                                <select name="NhanVienID" class="form-select @error('NhanVienID') is-invalid @enderror">
                                    <option value="">-- Không chọn --</option>
                                    @foreach($nhanviens as $nv)
                                    <option value="{{ $nv->NhanVienID }}" {{ old('NhanVienID', $expense->NhanVienID) == $nv->NhanVienID ? 'selected' : '' }}>
                                        {{ $nv->HoTen }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('NhanVienID')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Người thực hiện -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Người thực hiện</label>
                                <input type="text" name="NguoiThucHien" class="form-control @error('NguoiThucHien') is-invalid @enderror" 
                                       value="{{ old('NguoiThucHien', $expense->NguoiThucHien) }}" placeholder="VD: Công ty TNHH ABC">
                                @error('NguoiThucHien')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Mô tả -->
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Mô tả</label>
                                <textarea name="MoTa" rows="3" class="form-control @error('MoTa') is-invalid @enderror" 
                                          placeholder="Nhập mô tả chi tiết...">{{ old('MoTa', $expense->MoTa) }}</textarea>
                                @error('MoTa')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- File đính kèm hiện tại -->
                            @if($expense->FileDinhKem)
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">File hiện tại</label>
                                <div class="alert alert-info d-flex align-items-center justify-content-between">
                                    <div>
                                        <i class="fas fa-file-alt me-2"></i>
                                        <a href="{{ asset('storage/' . $expense->FileDinhKem) }}" target="_blank" class="text-decoration-none">
                                            Xem file đính kèm
                                        </a>
                                    </div>
                                    <a href="{{ asset('storage/' . $expense->FileDinhKem) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-download"></i> Tải xuống
                                    </a>
                                </div>
                            </div>
                            @endif

                            <!-- File đính kèm mới -->
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">
                                    @if($expense->FileDinhKem)
                                    Thay đổi file (để trống nếu không muốn thay đổi)
                                    @else
                                    File đính kèm (Hóa đơn/Chứng từ)
                                    @endif
                                </label>
                                <input type="file" name="FileDinhKem" class="form-control @error('FileDinhKem') is-invalid @enderror" 
                                       accept="application/pdf,image/jpeg,image/jpg,image/png">
                                <small class="text-muted">Định dạng: PDF, JPG, PNG. Dung lượng tối đa: 5MB</small>
                                @error('FileDinhKem')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-save me-2"></i>Cập nhật Chi phí
                            </button>
                            <a href="{{ route('admin.expenses.index') }}" class="btn btn-secondary btn-lg px-4">
                                <i class="fas fa-times me-2"></i>Hủy
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
