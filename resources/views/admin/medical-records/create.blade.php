@extends('layouts.admin')

@section('title', 'Tạo Bệnh Án Mới')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">
                <i class="fas fa-file-medical" style="color: #FF6B9D;"></i>
                Tạo Bệnh Án Mới
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.medical-records.index') }}">Hồ sơ sức khỏe</a></li>
                    <li class="breadcrumb-item active">Tạo mới</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form id="medical-form" action="{{ route('admin.medical-records.store') }}" method="POST">
                        @csrf

                        <!-- Chọn Thú Cưng -->
                        <div class="mb-4">
                            <label for="ThuCungID" class="form-label fw-bold">
                                <i class="fas fa-paw" style="color: #FF6B9D;"></i> Thú Cưng <span class="text-danger">*</span>
                            </label>
                            @if($thucung)
                                <div class="alert alert-info">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="fas fa-paw fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1">{{ $thucung->TenThuCung }}</h6>
                                            <small>
                                                <strong>Giống loài:</strong> {{ $thucung->giongloai->TenGiongLoai ?? 'N/A' }}<br>
                                                <strong>Chủ nhân:</strong> {{ $thucung->khachhang->HoTen ?? 'N/A' }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="ThuCungID" value="{{ $thucung->ThuCungID }}">
                            @else
                                <select name="ThuCungID" id="ThuCungID" class="form-select @error('ThuCungID') is-invalid @enderror" required>
                                    <option value="">-- Chọn thú cưng --</option>
                                    @foreach($thucungs as $tc)
                                        <option value="{{ $tc->ThuCungID }}">
                                            {{ $tc->TenThuCung }} - {{ $tc->khachhang->HoTen ?? 'N/A' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ThuCungID')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <!-- Ngày Khám -->
                        <div class="mb-3">
                            <label for="NgayKham" class="form-label fw-bold">
                                <i class="fas fa-calendar" style="color: #FF6B9D;"></i> Ngày Khám <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="NgayKham" id="NgayKham" class="form-control @error('NgayKham') is-invalid @enderror" value="{{ old('NgayKham', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                            @error('NgayKham')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Bác Sĩ -->
                        <div class="mb-3">
                            <label for="NhanVienID" class="form-label fw-bold">
                                <i class="fas fa-user-md" style="color: #FF6B9D;"></i> Bác Sĩ Điều Trị
                            </label>
                            @if($isDoctor && $currentDoctor)
                                <!-- Bác sĩ thì tự động hiện tên và không cho đổi -->
                                <input type="text" class="form-control" value="{{ $currentDoctor->HoTen }}" readonly style="background-color: #f8f9fa;">
                                <input type="hidden" name="NhanVienID" value="{{ $currentDoctor->NhanVienID }}">
                                <small class="text-muted"><i class="fas fa-info-circle"></i> Tự động gán bác sĩ điều trị là bạn</small>
                            @else
                                <!-- Admin thì có thể chọn bác sĩ -->
                                <select name="NhanVienID" id="NhanVienID" class="form-select @error('NhanVienID') is-invalid @enderror">
                                    <option value="">-- Chọn bác sĩ --</option>
                                    @foreach($nhanviens as $nv)
                                        <option value="{{ $nv->NhanVienID }}" {{ old('NhanVienID') == $nv->NhanVienID ? 'selected' : '' }}>
                                            {{ $nv->HoTen }}
                                        </option>
                                    @endforeach
                                </select>
                            @endif
                            @error('NhanVienID')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Triệu Chứng -->
                        <div class="mb-3">
                            <label for="TrieuChung" class="form-label fw-bold">
                                <i class="fas fa-stethoscope" style="color: #FF6B9D;"></i> Triệu Chứng
                            </label>
                            <textarea name="TrieuChung" id="TrieuChung" rows="4" class="form-control @error('TrieuChung') is-invalid @enderror" placeholder="Mô tả triệu chứng của thú cưng...">{{ old('TrieuChung') }}</textarea>
                            @error('TrieuChung')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Chuẩn Đoán Sơ Bộ -->
                        <div class="mb-3">
                            <label for="ChanDoanSoBo" class="form-label fw-bold">
                                <i class="fas fa-notes-medical" style="color: #FF6B9D;"></i> Chuẩn Đoán Sơ Bộ
                            </label>
                            <textarea name="ChanDoanSoBo" id="ChanDoanSoBo" rows="4" class="form-control @error('ChanDoanSoBo') is-invalid @enderror" placeholder="Chuẩn đoán ban đầu...">{{ old('ChanDoanSoBo') }}</textarea>
                            @error('ChanDoanSoBo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Ghi Chú -->
                        <div class="mb-3">
                            <label for="GhiChu" class="form-label fw-bold">
                                <i class="fas fa-sticky-note" style="color: #FF6B9D;"></i> Ghi Chú
                            </label>
                            <textarea name="GhiChu" id="GhiChu" rows="3" class="form-control @error('GhiChu') is-invalid @enderror" placeholder="Ghi chú khác...">{{ old('GhiChu') }}</textarea>
                            @error('GhiChu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Trạng Thái -->
                        <div class="mb-4">
                            <label for="TrangThai" class="form-label fw-bold">
                                <i class="fas fa-info-circle" style="color: #FF6B9D;"></i> Trạng Thái <span class="text-danger">*</span>
                            </label>
                            <select name="TrangThai" id="TrangThai" class="form-select @error('TrangThai') is-invalid @enderror" required>
                                <option value="Đang điều trị" {{ old('TrangThai') == 'Đang điều trị' ? 'selected' : '' }}>Đang điều trị</option>
                                <option value="Đã khỏi" {{ old('TrangThai') == 'Đã khỏi' ? 'selected' : '' }}>Đã khỏi</option>
                                <option value="Cần theo dõi" {{ old('TrangThai') == 'Cần theo dõi' ? 'selected' : '' }}>Cần theo dõi</option>
                                <option value="Tái khám" {{ old('TrangThai') == 'Tái khám' ? 'selected' : '' }}>Tái khám</option>
                            </select>
                            @error('TrangThai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Lưu Bệnh Án
                            </button>
                            <a href="{{ route('admin.medical-records.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Hủy
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="col-lg-4">
            <div class="card bg-light">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-info-circle" style="color: #FF6B9D;"></i> Hướng Dẫn
                    </h5>
                    <ul class="mb-0">
                        <li>Chọn thú cưng cần khám</li>
                        <li>Nhập ngày khám và chọn bác sĩ điều trị</li>
                        <li>Mô tả triệu chứng và chuẩn đoán sơ bộ</li>
                        <li>Chọn trạng thái phù hợp</li>
                        <li>Sau khi tạo, bạn có thể thêm chuẩn đoán chi tiết, đơn thuốc, và kết quả xét nghiệm</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    box-shadow: 0 0 15px rgba(0,0,0,0.05);
}

.form-label {
    font-size: 0.95rem;
}

.alert-info {
    background: linear-gradient(135deg, #D6EAF8 0%, #AED6F1 100%);
    border: none;
}
</style>
@push('scripts')
    <script src="{{ asset('js/api-utils.js') }}"></script>
    <script src="{{ asset('js/admin-medical-records-form.js') }}"></script>
@endpush

@endsection
