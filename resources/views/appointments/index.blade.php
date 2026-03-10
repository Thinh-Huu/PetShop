@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="page-header-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2><i class="fas fa-calendar-check me-2"></i>Lịch Hẹn Của Tôi</h2>
                <p class="text-muted mb-0">Quản lý các lịch hẹn khám bệnh cho thú cưng</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>Đặt Lịch Mới
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($appointments->count() > 0)
        <div class="row">
            @foreach($appointments as $appointment)
            <div class="col-md-6 mb-4">
                <div class="card appointment-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="card-title">
                                <i class="fas fa-paw me-2 text-primary"></i>
                                {{ $appointment->thucung->TenThuCung ?? 'N/A' }}
                            </h5>
                            @php
                                $statusColors = [
                                    'Chờ xác nhận' => 'warning',
                                    'Đã xác nhận' => 'info',
                                    'Hoàn thành' => 'success',
                                    'Đã hủy' => 'danger'
                                ];
                                $statusColor = $statusColors[$appointment->TrangThaiLich] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusColor }}">
                                {{ $appointment->TrangThaiLich }}
                            </span>
                        </div>

                        <div class="appointment-info">
                            <p class="mb-2">
                                <i class="fas fa-stethoscope me-2 text-muted"></i>
                                <strong>Loại dịch vụ:</strong> {{ $appointment->LoaiDatLich }}
                            </p>
                            <p class="mb-2">
                                <i class="fas fa-clock me-2 text-muted"></i>
                                <strong>Thời gian:</strong> 
                                {{ \Carbon\Carbon::parse($appointment->ThoiGianHen)->format('d/m/Y H:i') }}
                            </p>
                            @if($appointment->GhiChu)
                            <p class="mb-2">
                                <i class="fas fa-note-sticky me-2 text-muted"></i>
                                <strong>Ghi chú:</strong> {{ $appointment->GhiChu }}
                            </p>
                            @endif
                        </div>

                        <div class="mt-3 d-flex gap-2">
                            <a href="{{ route('appointments.show', $appointment->DatLichID) }}" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye me-1"></i>Chi tiết
                            </a>
                            
                            @if($appointment->TrangThaiLich !== 'Hoàn thành' && $appointment->TrangThaiLich !== 'Đã hủy')
                            <form action="{{ route('appointments.cancel', $appointment->DatLichID) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Bạn có chắc muốn hủy lịch hẹn này?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-times me-1"></i>Hủy lịch
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $appointments->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
            <h4>Chưa có lịch hẹn nào</h4>
            <p class="text-muted">Đặt lịch khám bệnh cho thú cưng của bạn ngay</p>
            <a href="{{ route('appointments.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Đặt Lịch Ngay
            </a>
        </div>
    @endif
</div>

<style>
.container.my-5 {
    background: #FFF8F3;
    padding: 40px 20px;
    border-radius: 12px;
}

.page-header-section {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

.page-header-section h2 {
    color: #2C3E50;
    font-weight: 700;
    margin-bottom: 8px;
}

.page-header-section h2 i {
    color: #FF6B9D;
}

.appointment-card {
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
    background: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.appointment-card:hover {
    border-color: #FF6B9D;
    box-shadow: 0 4px 12px rgba(255, 107, 157, 0.15);
}

.appointment-card .card-title {
    color: #2C3E50;
    font-weight: 600;
}

.appointment-card .card-title i {
    color: #FF6B9D;
}

.appointment-info p {
    color: #4a5568;
    font-size: 0.95rem;
}

.appointment-info strong {
    color: #2C3E50;
}

.badge {
    padding: 6px 14px;
    font-weight: 600;
    border-radius: 6px;
}

.btn-outline-primary {
    border-color: #FF6B9D;
    color: #FF6B9D;
}

.btn-outline-primary:hover {
    background: #FF6B9D;
    border-color: #FF6B9D;
    color: white;
}

.btn-outline-danger {
    border-color: #e53e3e;
    color: #e53e3e;
}

.btn-outline-danger:hover {
    background: #e53e3e;
    border-color: #e53e3e;
    color: white;
}

.alert {
    border-radius: 8px;
    border: none;
}

.text-center.py-5 {
    background: white;
    border-radius: 12px;
    padding: 60px 20px !important;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
</style>
@endsection
