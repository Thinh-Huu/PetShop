@extends('layouts.admin')

@section('title', 'Chỉnh Sửa Bệnh Án')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">
                <i class="fas fa-edit text-warning"></i>
                Chỉnh Sửa Bệnh Án #{{ $benhan->BenhAnID }}
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.medical-records.index') }}">Hồ sơ sức khỏe</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.medical-records.show', $benhan->BenhAnID) }}">Chi tiết</a></li>
                    <li class="breadcrumb-item active">Chỉnh sửa</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('admin.medical-records.show', $benhan->BenhAnID) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form id="medical-form" data-medical-id="{{ $benhan->BenhAnID }}" action="{{ route('admin.medical-records.update', $benhan->BenhAnID) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Thông Tin Thú Cưng (Không thể thay đổi) -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-paw" style="color: #FF6B9D;"></i> Thú Cưng
                            </label>
                            <div class="alert alert-secondary">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <div class="pet-avatar" style="width: 80px; height: 80px; background: white; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; border: 2px solid #FF6B9D; overflow: hidden;">
                                            @if($benhan->thucung->AnhDaiDienURL)
                                                <img src="{{ asset($benhan->thucung->AnhDaiDienURL) }}" alt="{{ $benhan->thucung->TenThuCung }}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                <div style="display: none; width: 100%; height: 100%; align-items: center; justify-content: center; background: white;">
                                                    @if($benhan->thucung->giongloai && $benhan->thucung->giongloai->LoaiThuCung == 'Chó')
                                                        <i class="fas fa-dog" style="font-size:50px;color:#FF6B9D"></i>
                                                    @else
                                                        <i class="fas fa-cat" style="font-size:50px;color:#FF6B9D"></i>
                                                    @endif
                                                </div>
                                            @else
                                                @if($benhan->thucung->giongloai && $benhan->thucung->giongloai->LoaiThuCung == 'Chó')
                                                    <i class="fas fa-dog" style="font-size:50px;color:#FF6B9D"></i>
                                                @else
                                                    <i class="fas fa-cat" style="font-size:50px;color:#FF6B9D"></i>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">{{ $benhan->thucung->TenThuCung }}</h6>
                                        <small>
                                            <strong>Giống loài:</strong> {{ $benhan->thucung->giongloai->TenGiongLoai ?? 'N/A' }}<br>
                                            <strong>Chủ nhân:</strong> {{ $benhan->thucung->khachhang->HoTen ?? 'N/A' }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ngày Khám -->
                        <div class="mb-3">
                            <label for="NgayKham" class="form-label fw-bold">
                                <i class="fas fa-calendar" style="color: #FF6B9D;"></i> Ngày Khám <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="NgayKham" id="NgayKham" class="form-control @error('NgayKham') is-invalid @enderror" value="{{ old('NgayKham', $benhan->NgayKham) }}" required>
                            @error('NgayKham')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Bác Sĩ -->
                        <div class="mb-3">
                            <label for="NhanVienID" class="form-label fw-bold">
                                <i class="fas fa-user-md" style="color: #FF6B9D;"></i> Bác Sĩ Điều Trị
                            </label>
                            <select name="NhanVienID" id="NhanVienID" class="form-select @error('NhanVienID') is-invalid @enderror">
                                <option value="">-- Chọn bác sĩ --</option>
                                @foreach($nhanviens as $nv)
                                    <option value="{{ $nv->NhanVienID }}" {{ old('NhanVienID', $benhan->NhanVienID) == $nv->NhanVienID ? 'selected' : '' }}>
                                        {{ $nv->HoTen }}
                                    </option>
                                @endforeach
                            </select>
                            @error('NhanVienID')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Triệu Chứng -->
                        <div class="mb-3">
                            <label for="TrieuChung" class="form-label fw-bold">
                                <i class="fas fa-stethoscope" style="color: #FF6B9D;"></i> Triệu Chứng
                            </label>
                            <textarea name="TrieuChung" id="TrieuChung" rows="4" class="form-control @error('TrieuChung') is-invalid @enderror" placeholder="Mô tả triệu chứng của thú cưng...">{{ old('TrieuChung', $benhan->TrieuChung) }}</textarea>
                            @error('TrieuChung')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Chuẩn Đoán Sơ Bộ -->
                        <div class="mb-3">
                            <label for="ChanDoanSoBo" class="form-label fw-bold">
                                <i class="fas fa-notes-medical" style="color: #FF6B9D;"></i> Chuẩn Đoán Sơ Bộ
                            </label>
                            <textarea name="ChanDoanSoBo" id="ChanDoanSoBo" rows="4" class="form-control @error('ChanDoanSoBo') is-invalid @enderror" placeholder="Chuẩn đoán ban đầu...">{{ old('ChanDoanSoBo', $benhan->ChanDoanSoBo) }}</textarea>
                            @error('ChanDoanSoBo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Ghi Chú -->
                        <div class="mb-3">
                            <label for="GhiChu" class="form-label fw-bold">
                                <i class="fas fa-sticky-note text-primary"></i> Ghi Chú
                            </label>
                            <textarea name="GhiChu" id="GhiChu" rows="3" class="form-control @error('GhiChu') is-invalid @enderror" placeholder="Ghi chú khác...">{{ old('GhiChu', $benhan->GhiChu) }}</textarea>
                            @error('GhiChu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Trạng Thái -->
                        <div class="mb-4">
                            <label for="TrangThai" class="form-label fw-bold">
                                <i class="fas fa-info-circle text-primary"></i> Trạng Thái <span class="text-danger">*</span>
                            </label>
                            <select name="TrangThai" id="TrangThai" class="form-select @error('TrangThai') is-invalid @enderror" required>
                                <option value="Đang điều trị" {{ old('TrangThai', $benhan->TrangThai) == 'Đang điều trị' ? 'selected' : '' }}>Đang điều trị</option>
                                <option value="Đã khỏi" {{ old('TrangThai', $benhan->TrangThai) == 'Đã khỏi' ? 'selected' : '' }}>Đã khỏi</option>
                                <option value="Cần theo dõi" {{ old('TrangThai', $benhan->TrangThai) == 'Cần theo dõi' ? 'selected' : '' }}>Cần theo dõi</option>
                                <option value="Tái khám" {{ old('TrangThai', $benhan->TrangThai) == 'Tái khám' ? 'selected' : '' }}>Tái khám</option>
                            </select>
                            @error('TrangThai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Lưu Thay Đổi
                            </button>
                            <a href="{{ route('admin.medical-records.show', $benhan->BenhAnID) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Hủy
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card bg-light">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-info-circle text-primary"></i> Thông Tin
                    </h5>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <strong>Mã bệnh án:</strong> #{{ $benhan->BenhAnID }}
                        </li>
                        <li class="mb-2">
                            <strong>Ngày tạo:</strong> {{ $benhan->created_at->format('d/m/Y H:i') }}
                        </li>
                        <li>
                            <strong>Cập nhật lần cuối:</strong> {{ $benhan->updated_at->format('d/m/Y H:i') }}
                        </li>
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
            </style>

            @push('scripts')
                <script src="{{ asset('js/api-utils.js') }}"></script>
                <script src="{{ asset('js/admin-medical-records-form.js') }}"></script>
            @endpush
            @endsection
