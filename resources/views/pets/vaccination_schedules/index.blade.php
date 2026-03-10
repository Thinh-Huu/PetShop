@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Header Section -->
    <div class="mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('pets.index') }}" class="btn btn-light btn-sm me-3">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="flex-grow-1">
                <div class="d-flex align-items-center gap-3">
                    <div class="pet-avatar-wrapper">
                        @if($pet->AnhDaiDienURL)
                            <img src="{{ asset($pet->AnhDaiDienURL) }}" alt="{{ $pet->TenThuCung }}" class="pet-avatar">
                        @else
                            <div class="pet-avatar pet-avatar-placeholder">
                                <i class="fas fa-paw"></i>
                            </div>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <h2 class="mb-1 h4">Lịch tiêm phòng của {{ $pet->TenThuCung }}</h2>
                        <div class="text-muted">
                            <i class="fas fa-dog me-1"></i>{{ optional($pet->giongloai)->TenGiongLoai ?? 'Không rõ giống' }}
                            @if($pet->NgaySinh)
                                <span class="ms-3"><i class="fas fa-calendar me-1"></i>{{ date('d/m/Y', strtotime($pet->NgaySinh)) }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="stats-card">
                        <div class="stats-value">{{ count($schedules) }}</div>
                        <div class="stats-label">Lịch tiêm</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($schedules->isEmpty())
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="fas fa-syringe fa-3x text-muted opacity-50"></i>
                    </div>
                    <h5 class="text-muted">Chưa có lịch tiêm</h5>
                    <p class="text-muted mb-0">Thú cưng này chưa có lịch tiêm phòng nào.</p>
                </div>
            @else
                <div>
                    <table class="table table-hover mb-0 vaccination-table">
                        <thead>
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Vacxin</th>
                                <th>Ngày dự kiến</th>
                                <th>Ngày thực tế</th>
                                <th>Trạng thái</th>
                                <th class="pe-4">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($schedules as $i => $sch)
                            <tr>
                                <td class="ps-4 text-muted fw-medium">{{ $i + 1 }}</td>
                                <td>
                                    <div class="vaccine-name">{{ optional($sch->vacxin->dichvu)->Ten ?? (isset($sch->VacXinID) ? 'Vacxin #' . $sch->VacXinID : '—') }}</div>
                                    @if(optional($sch->vacxin)->NuocSanXuat)
                                        <div class="vaccine-meta">
                                            {{ optional($sch->vacxin)->NuocSanXuat }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($sch->NgayTiemDuKien)
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-calendar-day me-2 text-primary"></i>
                                            <span>{{ date('d/m/Y', strtotime($sch->NgayTiemDuKien)) }}</span>
                                        </div>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($sch->NgayTiemThucTe)
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-check-circle me-2 text-success"></i>
                                            <span>{{ date('d/m/Y', strtotime($sch->NgayTiemThucTe)) }}</span>
                                        </div>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $status = trim($sch->TrangThai ?? '');
                                    @endphp
                                    @if(strtolower($status) === 'đã tiêm' || strtolower($status) === 'da tiem')
                                        <span class="status-badge status-completed"><i class="fas fa-check-circle me-1"></i>{{ $sch->TrangThai }}</span>
                                    @elseif(str_contains(strtolower($status), 'chưa') || strtolower($status) === '')
                                        <span class="status-badge status-pending"><i class="fas fa-clock me-1"></i>{{ $sch->TrangThai ?: 'Chưa tiêm' }}</span>
                                    @else
                                        <span class="status-badge status-info"><i class="fas fa-info-circle me-1"></i>{{ $sch->TrangThai }}</span>
                                    @endif
                                </td>
                                <td class="pe-4">
                                    <a href="{{ route('pets.vaccination-schedules.show', $sch->LichTiemID) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye me-1"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.pet-avatar-wrapper {
    position: relative;
}
.pet-avatar {
    width: 80px;
    height: 80px;
    border-radius: 12px;
    object-fit: cover;
    border: 3px solid #FF6B9D;
    box-shadow: 0 4px 18px rgba(255,107,157,0.12);
}
.pet-avatar-placeholder {
    background: #FF6B9D;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 32px;
}
.stats-card {
    background: #FF6B9D;
    border-radius: 12px;
    padding: 16px 24px;
    text-align: center;
    color: white;
    box-shadow: 0 6px 18px rgba(255,107,157,0.14);
}
.stats-value {
    font-size: 28px;
    font-weight: 700;
    line-height: 1;
}
.stats-label {
    font-size: 13px;
    opacity: 0.9;
    margin-top: 4px;
}
    .vaccination-table {
    font-size: 14px;
    width: 100%;
    table-layout: auto;
}
    .vaccination-table td, .vaccination-table th {
    white-space: normal;
    word-break: break-word;
}
.vaccination-table thead {
    background: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
}
.vaccination-table thead th {
    font-weight: 600;
    color: #495057;
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 0.5px;
    padding: 16px 12px;
    border: none;
}
.vaccination-table tbody tr {
    transition: all 0.2s ease;
}
.vaccination-table tbody tr:hover {
    background-color: #fff5f8;
    transform: translateX(2px);
}
.vaccination-table tbody td {
    padding: 16px 12px;
    vertical-align: middle;
    border-bottom: 1px solid #f0f0f0;
}
.vaccine-name {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 2px;
}
.vaccine-meta {
    font-size: 12px;
    color: #718096;
}
.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}
.status-completed {
    background-color: #d4edda;
    color: #155724;
}
.status-pending {
    background-color: #fff3cd;
    color: #856404;
}
.status-info {
    background-color: #d1ecf1;
    color: #0c5460;
}
.btn-outline-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(255,107,157,0.12);
}
</style>
@endsection
