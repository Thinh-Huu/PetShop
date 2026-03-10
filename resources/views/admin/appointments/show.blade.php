@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-file-medical me-2"></i>Chi Tiết Lịch Hẹn #{{ $appointment->DatLichID }}</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary"><i class="fas fa-user me-2"></i>Thông Tin Khách Hàng</h5>
                            <table class="table table-sm">
                                <tr>
                                    <th style="width: 40%">Họ tên:</th>
                                    <td>{{ $appointment->khachhang->HoTen ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Số điện thoại:</th>
                                    <td>{{ $appointment->khachhang->taikhoan->SoDienThoai ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>{{ $appointment->khachhang->taikhoan->Email ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Địa chỉ:</th>
                                    <td>{{ $appointment->khachhang->DiaChiGiaoHang ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h5 class="text-primary"><i class="fas fa-paw me-2"></i>Thông Tin Thú Cưng</h5>
                            <table class="table table-sm">
                                <tr>
                                    <th style="width: 40%">Tên:</th>
                                    <td>{{ $appointment->thucung->TenThuCung ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Loại:</th>
                                    <td>{{ $appointment->thucung->giongloai->LoaiThuCung ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Giống:</th>
                                    <td>{{ $appointment->thucung->giongloai->TenGiongLoai ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Ngày sinh:</th>
                                    <td>
                                        @if($appointment->thucung && $appointment->thucung->NgaySinh)
                                            @php
                                                $birthDate = \Carbon\Carbon::parse($appointment->thucung->NgaySinh);
                                                $now = \Carbon\Carbon::now();
                                                $years = $now->year - $birthDate->year;
                                                $months = $now->month - $birthDate->month;
                                                
                                                if ($months < 0) {
                                                    $years--;
                                                    $months += 12;
                                                }
                                                
                                                $totalDays = $birthDate->diffInDays($now);
                                                
                                                if ($totalDays < 30) {
                                                    $ageText = 'Dưới 1 tháng';
                                                } elseif ($years > 0) {
                                                    $ageText = $years . ' tuổi' . ($months > 0 ? " $months tháng" : "");
                                                } elseif ($months > 0) {
                                                    $ageText = "$months tháng";
                                                } else {
                                                    $ageText = 'Dưới 1 tháng';
                                                }
                                            @endphp
                                            {{ \Carbon\Carbon::parse($appointment->thucung->NgaySinh)->format('d/m/Y') }}
                                            ({{ $ageText }})
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Màu lông:</th>
                                    <td>{{ $appointment->thucung->MauLong ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <h5 class="text-primary mb-3"><i class="fas fa-calendar-check me-2"></i>Thông Tin Lịch Hẹn</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 30%">Loại dịch vụ:</th>
                            <td><span class="badge bg-info fs-6">{{ $appointment->LoaiDatLich }}</span></td>
                        </tr>
                        <tr>
                            <th>Thời gian hẹn:</th>
                            <td class="fs-5 text-primary fw-bold">
                                <i class="fas fa-clock me-2"></i>
                                {{ \Carbon\Carbon::parse($appointment->ThoiGianHen)->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                        <tr>
                            <th>Trạng thái:</th>
                            <td>
                                @php
                                    $colors = [
                                        'Chờ xác nhận' => 'warning',
                                        'Đã xác nhận' => 'info',
                                        'Hoàn thành' => 'success',
                                        'Đã hủy' => 'danger'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $colors[$appointment->TrangThaiLich] ?? 'secondary' }} fs-6">
                                    {{ $appointment->TrangThaiLich }}
                                </span>
                            </td>
                        </tr>
                        @if($appointment->GhiChu)
                        <tr>
                            <th>Ghi chú từ khách hàng:</th>
                            <td>
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-note-sticky me-2"></i>{{ $appointment->GhiChu }}
                                </div>
                            </td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Cập Nhật Trạng Thái</h5>
                </div>
                <div class="card-body">
                    <form id="appointment-status-form">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Trạng thái mới</label>
                            <select name="TrangThai" id="appointment-status-select" class="form-select form-select-lg" required>
                                <option value="Chờ xác nhận" {{ $appointment->TrangThaiLich == 'Chờ xác nhận' ? 'selected' : '' }}>
                                    <i class="fas fa-clock me-1"></i> Chờ xác nhận
                                </option>
                                <option value="Đã xác nhận" {{ $appointment->TrangThaiLich == 'Đã xác nhận' ? 'selected' : '' }}>
                                    <i class="fas fa-check-circle me-1"></i> Đã xác nhận
                                </option>
                                <option value="Hoàn thành" {{ $appointment->TrangThaiLich == 'Hoàn thành' ? 'selected' : '' }}>
                                    <i class="fas fa-check-double me-1"></i> Hoàn thành
                                </option>
                                <option value="Đã hủy" {{ $appointment->TrangThaiLich == 'Đã hủy' ? 'selected' : '' }}>
                                    <i class="fas fa-times-circle me-1"></i> Đã hủy
                                </option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-warning w-100 btn-lg">
                            <i class="fas fa-save me-2"></i>Cập Nhật
                        </button>
                    </form>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body text-center">
                    <p class="text-muted mb-3">Hành động xóa đã bị vô hiệu hóa.</p>
                    <p class="small text-muted">Nếu bạn cần xóa lịch, liên hệ quản trị hệ thống hoặc thay đổi trạng thái thành "Đã hủy".</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="/js/api-utils.js"></script>
    <script src="/js/admin-appointments.js"></script>
    <script>
        // provide appointment id to the JS module
        (function() {
            var appointmentIdElement = document.querySelector('[data-appointment-id]');
            if (appointmentIdElement) {
                window.__APPOINTMENT_ID = parseInt(appointmentIdElement.getAttribute('data-appointment-id'), 10);
            }
        })();
    </script>
@endpush

@php
    $appointmentId = $appointment->DatLichID;
@endphp
<div data-appointment-id="{{ $appointmentId }}" style="display: none;"></div>
