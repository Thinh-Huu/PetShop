@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Header Section -->
    <div class="mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('pets.vaccination-schedules.index', optional($schedule->thucung)->ThuCungID ?? '') }}" class="btn btn-light btn-sm me-3">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="d-flex align-items-center gap-3 flex-grow-1">
                <div class="detail-avatar-wrapper">
                    @if(optional($schedule->thucung)->AnhDaiDienURL)
                        <img src="{{ asset(optional($schedule->thucung)->AnhDaiDienURL) }}" alt="{{ optional($schedule->thucung)->TenThuCung }}" class="detail-avatar">
                    @else
                        <div class="detail-avatar detail-avatar-placeholder">
                            <i class="fas fa-paw"></i>
                        </div>
                    @endif
                </div>
                <div>
                    <h2 class="mb-1 h4">Chi tiết lịch tiêm phòng</h2>
                    <div class="text-muted">
                        <i class="fas fa-dog me-1"></i>{{ optional($schedule->thucung)->TenThuCung ?? '—' }}
                        <span class="ms-2">•</span>
                        <span class="ms-2">{{ optional($schedule->thucung->giongloai)->TenGiongLoai ?? 'Không rõ giống' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Section -->
    <div class="row g-4">
        <!-- Main Info Card -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm detail-card">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="card-title mb-0"><i class="fas fa-syringe me-2 text-primary"></i>Thông tin lịch tiêm</h5>
                </div>
                <div class="card-body pt-3">
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label"><i class="fas fa-flask me-2"></i>Vaccine</div>
                            <div class="info-value fw-bold">{{ optional($schedule->vacxin->dichvu)->Ten ?? (isset($schedule->VacXinID) ? 'Vacxin #' . $schedule->VacXinID : '—') }}</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label"><i class="fas fa-calendar-day me-2"></i>Ngày tiêm dự kiến</div>
                            <div class="info-value">
                                @if($schedule->NgayTiemDuKien)
                                    <span class="date-display">{{ date('d/m/Y', strtotime($schedule->NgayTiemDuKien)) }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label"><i class="fas fa-check-circle me-2"></i>Ngày tiêm thực tế</div>
                            <div class="info-value">
                                @if($schedule->NgayTiemThucTe)
                                    <span class="date-display text-success">{{ date('d/m/Y', strtotime($schedule->NgayTiemThucTe)) }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label"><i class="fas fa-flag me-2"></i>Trạng thái</div>
                            <div class="info-value">
                                @php $st = trim($schedule->TrangThai ?? ''); @endphp
                                @if(strtolower($st) === 'đã tiêm' || strtolower($st) === 'da tiem')
                                    <span class="status-badge-detail status-completed"><i class="fas fa-check-circle me-1"></i>{{ $schedule->TrangThai }}</span>
                                @elseif(str_contains(strtolower($st), 'chưa') || $st === '')
                                    <span class="status-badge-detail status-pending"><i class="fas fa-clock me-1"></i>{{ $schedule->TrangThai ?: 'Chưa tiêm' }}</span>
                                @else
                                    <span class="status-badge-detail status-info"><i class="fas fa-info-circle me-1"></i>{{ $schedule->TrangThai }}</span>
                                @endif
                            </div>
                        </div>

                        @if($schedule->GhiChu)
                        <div class="info-item full-width">
                            <div class="info-label"><i class="fas fa-sticky-note me-2"></i>Ghi chú</div>
                            <div class="info-value">{{ $schedule->GhiChu }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Pet Info Card -->
            <div class="card border-0 shadow-sm sidebar-card mb-3">
                <div class="card-body">
                    <h6 class="sidebar-title"><i class="fas fa-dog me-2"></i>Thông tin thú cưng</h6>
                    <div class="pet-info-detail">
                        <div class="pet-name">{{ optional($schedule->thucung)->TenThuCung ?? '—' }}</div>
                        <div class="pet-breed">{{ optional($schedule->thucung->giongloai)->TenGiongLoai ?? '—' }}</div>
                        @if(optional($schedule->thucung)->NgaySinh)
                        <div class="pet-meta">
                            <i class="fas fa-birthday-cake me-1"></i>
                            {{ date('d/m/Y', strtotime(optional($schedule->thucung)->NgaySinh)) }}
                        </div>
                        @endif
                        @if(optional($schedule->thucung)->CanNang)
                        <div class="pet-meta">
                            <i class="fas fa-weight me-1"></i>
                            {{ optional($schedule->thucung)->CanNang }} kg
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Vaccine Info Card -->
            <div class="card border-0 shadow-sm sidebar-card mb-3">
                <div class="card-body">
                    <h6 class="sidebar-title"><i class="fas fa-flask me-2"></i>Chi tiết Vaccine</h6>
                    <div class="vaccine-info-detail">
                        @if(optional($schedule->vacxin)->NuocSanXuat)
                        <div class="vaccine-field">
                            <span class="field-label">Nhà sản xuất</span>
                            <span class="field-value">{{ optional($schedule->vacxin)->NuocSanXuat }}</span>
                        </div>
                        @endif
                        @if(optional($schedule->vacxin)->NgaySanXuat)
                        <div class="vaccine-field">
                            <span class="field-label">Ngày sản xuất</span>
                            <span class="field-value">{{ date('d/m/Y', strtotime(optional($schedule->vacxin)->NgaySanXuat)) }}</span>
                        </div>
                        @endif
                        @if(optional($schedule->vacxin)->ThoiHanSuDung)
                        <div class="vaccine-field">
                            <span class="field-label">Hạn sử dụng</span>
                            <span class="field-value">{{ date('d/m/Y', strtotime(optional($schedule->vacxin)->ThoiHanSuDung)) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Actions Card -->
            <div class="card border-0 shadow-sm sidebar-card">
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('pets.vaccination-schedules.index', optional($schedule->thucung)->ThuCungID ?? '') }}" class="btn btn-primary">
                            <i class="fas fa-list me-2"></i>Danh sách lịch
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.detail-avatar-wrapper {
    position: relative;
}
.detail-avatar {
    width: 72px;
    height: 72px;
    border-radius: 12px;
    object-fit: cover;
    border: 3px solid #FF6B9D;
    box-shadow: 0 4px 18px rgba(255,107,157,0.12);
}
.detail-avatar-placeholder {
    background: #FF6B9D;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 28px;
}
.detail-card {
    border-radius: 12px;
    overflow: hidden;
}
.detail-card .card-header {
    padding: 20px 24px 16px;
}
.detail-card .card-header .fa-syringe { color: #FF6B9D; }
.detail-card .card-body {
    padding: 20px 24px;
}
.info-grid {
    display: grid;
    gap: 20px;
}
.info-item {
    padding-bottom: 16px;
    border-bottom: 1px solid #f0f0f0;
}
.info-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}
.info-item.full-width {
    grid-column: 1 / -1;
}
.info-label {
    font-size: 13px;
    color: #718096;
    font-weight: 500;
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.info-value {
    font-size: 16px;
    color: #2d3748;
}
.date-display {
    font-weight: 500;
}
.status-badge-detail {
    display: inline-flex;
    align-items: center;
    padding: 8px 16px;
    border-radius: 24px;
    font-size: 13px;
    font-weight: 600;
}
.status-badge-detail.status-completed {
    background-color: #d4edda;
    color: #155724;
}
.status-badge-detail.status-pending {
    background-color: #fff3cd;
    color: #856404;
}
.status-badge-detail.status-info {
    background-color: #d1ecf1;
    color: #0c5460;
}
.sidebar-card {
    border-radius: 12px;
}
.sidebar-title {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 2px solid #f0f0f0;
}
.pet-info-detail {
    padding: 4px 0;
}
.pet-name {
    font-size: 18px;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 4px;
}
.pet-breed {
    font-size: 14px;
    color: #718096;
    margin-bottom: 8px;
}
.pet-meta {
    font-size: 13px;
    color: #718096;
    margin-top: 6px;
}
.vaccine-info-detail {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.vaccine-field {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 12px;
    background-color: #f8f9fa;
    border-radius: 6px;
}

.sidebar-card .btn-primary {
    background: #FF6B9D;
    border: none;
    color: white;
}
.sidebar-card .btn-primary:hover {
    box-shadow: 0 8px 24px rgba(255,107,157,0.12);
    transform: translateY(-3px);
}
.field-label {
    font-size: 13px;
    color: #718096;
    font-weight: 500;
}
.field-value {
    font-size: 13px;
    color: #2d3748;
    font-weight: 600;
}
</style>
@endsection
