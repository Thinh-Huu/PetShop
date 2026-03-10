@extends('layouts.app')

@section('content')
<style>
    .medical-record-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
    }
    
    .record-id-display {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }
    
    .header-actions {
        display: flex;
        gap: 0.75rem;
    }
    
    .info-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        padding: 1.75rem;
        margin-bottom: 1.5rem;
        border: none;
    }
    
    .info-card-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .info-card-header h5 {
        margin: 0;
        font-weight: 700;
        color: #1e293b;
        font-size: 1.25rem;
    }
    
    .info-card-header i {
        font-size: 1.5rem;
    }
    
    .info-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .info-item {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .info-label {
        font-size: 0.875rem;
        color: #64748b;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .info-value {
        font-size: 1rem;
        color: #1e293b;
        font-weight: 500;
    }
    
    .info-value-large {
        padding: 1rem;
        background: #f8fafc;
        border-radius: 8px;
        border-left: 4px solid #667eea;
        line-height: 1.6;
    }
    
    .status-badge {
        padding: 0.5rem 1.25rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .status-dang-dieu-tri {
        background: #fef3c7;
        color: #92400e;
    }
    
    .status-da-khoi {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-can-theo-doi {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .status-tai-kham {
        background: #fce7f3;
        color: #9f1239;
    }
    
    .section-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        padding: 0;
        margin-bottom: 1.5rem;
        overflow: hidden;
    }
    
    .section-header {
        padding: 1.5rem;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .section-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin: 0;
        font-weight: 700;
        color: #1e293b;
        font-size: 1.1rem;
    }
    
    .section-title i {
        font-size: 1.3rem;
    }
    
    .section-body {
        padding: 1.5rem;
    }
    
    .diagnosis-item, .prescription-item, .test-item, .followup-item {
        padding: 1.25rem;
        background: #f8fafc;
        border-radius: 12px;
        margin-bottom: 1rem;
        border-left: 4px solid #667eea;
        transition: all 0.3s ease;
    }
    
    .diagnosis-item:hover, .prescription-item:hover, .test-item:hover, .followup-item:hover {
        transform: translateX(8px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.15);
    }
    
    .diagnosis-item {
        border-left-color: #10b981;
    }
    
    .prescription-item {
        border-left-color: #3b82f6;
    }
    
    .test-item {
        border-left-color: #f59e0b;
    }
    
    .followup-item {
        border-left-color: #ef4444;
    }
    
    .item-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 0.75rem;
    }
    
    .item-title {
        font-weight: 700;
        color: #1e293b;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }
    
    .item-meta {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        font-size: 0.875rem;
        color: #64748b;
        margin-bottom: 0.75rem;
    }
    
    .item-meta-badge {
        background: white;
        padding: 0.35rem 0.75rem;
        border-radius: 6px;
        font-weight: 600;
    }
    
    .item-description {
        color: #475569;
        line-height: 1.6;
    }
    
    .empty-section {
        text-align: center;
        padding: 3rem 2rem;
        color: #94a3b8;
    }
    
    .empty-section i {
        font-size: 3rem;
        margin-bottom: 1rem;
        color: #cbd5e1;
    }
    
    .pet-info-box {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
    }
    
    .pet-info-box h6 {
        margin-bottom: 1rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .pet-info-item {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .pet-info-item:last-child {
        border-bottom: none;
    }
    
    .file-download-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: #667eea;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .file-download-btn:hover {
        background: #764ba2;
        color: white;
        transform: translateY(-2px);
    }
</style>

<div class="container py-4">
    <!-- Header -->
    <div class="medical-record-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="record-id-display">
                    <i class="fas fa-file-medical me-2"></i>
                    Bệnh án #{{ $benhAn->BenhAnID }}
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <span style="opacity: 0.9;">
                        <i class="fas fa-calendar me-1"></i>
                        {{ $benhAn->NgayKham ? date('d/m/Y', strtotime($benhAn->NgayKham)) : 'Chưa rõ ngày' }}
                    </span>
                </div>
            </div>
            <div class="header-actions">
                <a href="{{ route('pets.benh-an.index', $benhAn->ThuCungID) }}" class="btn btn-light btn-lg">
                    <i class="fas fa-arrow-left me-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Thông tin bệnh án -->
            <div class="info-card">
                <div class="info-card-header">
                    <i class="fas fa-info-circle text-primary"></i>
                    <h5>Thông tin bệnh án</h5>
                </div>
                
                <div class="info-row">
                    <div class="info-item">
                        <div class="info-label">
                            <i class="fas fa-hashtag"></i>
                            Mã bệnh án
                        </div>
                        <div class="info-value">#{{ $benhAn->BenhAnID }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">
                            <i class="fas fa-calendar-alt"></i>
                            Ngày khám
                        </div>
                        <div class="info-value">{{ $benhAn->NgayKham ? date('d/m/Y', strtotime($benhAn->NgayKham)) : 'Chưa rõ' }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">
                            <i class="fas fa-user-md"></i>
                            Bác sĩ điều trị
                        </div>
                        <div class="info-value">{{ $benhAn->nhanvien?->HoTen ?? 'Chưa phân công' }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">
                            <i class="fas fa-flag"></i>
                            Trạng thái
                        </div>
                        <div class="info-value">
                            @if($benhAn->TrangThai)
                            <span class="status-badge status-{{ Str::slug($benhAn->TrangThai) }}">
                                <i class="fas fa-circle" style="font-size: 0.5rem;"></i>
                                {{ $benhAn->TrangThai }}
                            </span>
                            @else
                            Chưa rõ
                            @endif
                        </div>
                    </div>
                </div>
                
                @if($benhAn->TrieuChung)
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-notes-medical"></i>
                        Triệu chứng
                    </div>
                    <div class="info-value-large">{{ $benhAn->TrieuChung }}</div><br>
                </div>
                @endif
                
                @if($benhAn->ChanDoanSoBo)
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-stethoscope"></i>
                        Chẩn đoán sơ bộ
                    </div>
                    <div class="info-value-large">{{ $benhAn->ChanDoanSoBo }}</div>
                </div>
                @endif
                
                @if($benhAn->GhiChu)
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-sticky-note"></i>
                        Ghi chú
                    </div>
                    <div class="info-value-large">{{ $benhAn->GhiChu }}</div>
                </div>
                @endif
            </div>

            <!-- Chẩn đoán chi tiết -->
            <div class="section-card">
                <div class="section-header">
                    <h5 class="section-title">
                        <i class="fas fa-diagnoses text-success"></i>
                        Chẩn đoán chi tiết
                    </h5>
                    @if($benhAn->chuandoan && $benhAn->chuandoan->isNotEmpty())
                    <span class="badge bg-success">{{ $benhAn->chuandoan->count() }} kết quả</span>
                    @endif
                </div>
                <div class="section-body">
                    @if($benhAn->chuandoan && $benhAn->chuandoan->isNotEmpty())
                        @foreach($benhAn->chuandoan as $cd)
                        <div class="diagnosis-item">
                            <div class="item-header">
                                <div>
                                    <div class="item-title">{{ $cd->TenBenh ?? 'Chẩn đoán' }}</div>
                                    <div class="item-meta">
                                        @if($cd->NgayChuanDoan)
                                        <span class="item-meta-badge">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ date('d/m/Y', strtotime($cd->NgayChuanDoan)) }}
                                        </span>
                                        @endif
                                        @if($cd->MucDoNghiemTrong)
                                        <span class="item-meta-badge">
                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                            {{ $cd->MucDoNghiemTrong }}
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if($cd->MoTa)
                            <div class="item-description">{{ $cd->MoTa }}</div>
                            @endif
                        </div>
                        @endforeach
                    @else
                        <div class="empty-section">
                            <i class="fas fa-diagnoses"></i>
                            <p class="mb-0">Chưa có chẩn đoán chi tiết</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Đơn thuốc -->
            <div class="section-card">
                <div class="section-header">
                    <h5 class="section-title">
                        <i class="fas fa-pills text-info"></i>
                        Đơn thuốc
                    </h5>
                    @if($benhAn->donthuoc && $benhAn->donthuoc->isNotEmpty())
                    <span class="badge bg-info">{{ $benhAn->donthuoc->count() }} loại thuốc</span>
                    @endif
                </div>
                <div class="section-body">
                    @if($benhAn->donthuoc && $benhAn->donthuoc->isNotEmpty())
                        @foreach($benhAn->donthuoc as $dt)
                        <div class="prescription-item">
                            <div class="item-title">{{ $dt->TenThuoc ?? 'Thuốc' }}</div>
                            <div class="item-meta">
                                @if($dt->LieuLuong)
                                <span class="item-meta-badge">
                                    <i class="fas fa-prescription-bottle me-1"></i>
                                    Liều lượng: {{ $dt->LieuLuong }}
                                </span>
                                @endif
                                @if($dt->SoLuong)
                                <span class="item-meta-badge">
                                    <i class="fas fa-sort-numeric-up me-1"></i>
                                    Số lượng: {{ $dt->SoLuong }}
                                </span>
                                @endif
                            </div>
                            @if($dt->CachDung)
                            <div class="mb-2">
                                <strong class="text-muted d-block mb-1">Cách dùng:</strong>
                                <div class="item-description">{{ $dt->CachDung }}</div>
                            </div>
                            @endif
                            @if($dt->GhiChu)
                            <div>
                                <strong class="text-muted d-block mb-1">Ghi chú:</strong>
                                <div class="item-description">{{ $dt->GhiChu }}</div>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    @else
                        <div class="empty-section">
                            <i class="fas fa-pills"></i>
                            <p class="mb-0">Chưa có đơn thuốc</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Kết quả xét nghiệm -->
            <div class="section-card">
                <div class="section-header">
                    <h5 class="section-title">
                        <i class="fas fa-flask text-warning"></i>
                        Kết quả xét nghiệm
                    </h5>
                    @if($benhAn->ketquaxetnghiem && $benhAn->ketquaxetnghiem->isNotEmpty())
                    <span class="badge bg-warning">{{ $benhAn->ketquaxetnghiem->count() }} kết quả</span>
                    @endif
                </div>
                <div class="section-body">
                    @if($benhAn->ketquaxetnghiem && $benhAn->ketquaxetnghiem->isNotEmpty())
                        @foreach($benhAn->ketquaxetnghiem as $kq)
                        <div class="test-item">
                            <div class="item-header">
                                <div>
                                    <div class="item-title">{{ $kq->LoaiXetNghiem ?? 'Xét nghiệm' }}</div>
                                    @if($kq->NgayXetNghiem)
                                    <div class="item-meta">
                                        <span class="item-meta-badge">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ date('d/m/Y', strtotime($kq->NgayXetNghiem)) }}
                                        </span>
                                    </div>
                                    @endif
                                </div>
                                @if($kq->FileDinhKem)
                                <a href="{{ asset('storage/' . $kq->FileDinhKem) }}" target="_blank" class="file-download-btn">
                                    <i class="fas fa-download"></i>
                                    Tải file
                                </a>
                                @endif
                            </div>
                            @if($kq->KetQua)
                            <div class="item-description">{{ $kq->KetQua }}</div>
                            @endif
                        </div>
                        @endforeach
                    @else
                        <div class="empty-section">
                            <i class="fas fa-flask"></i>
                            <p class="mb-0">Chưa có kết quả xét nghiệm</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Lịch tái khám -->
            <div class="section-card">
                <div class="section-header">
                    <h5 class="section-title">
                        <i class="fas fa-calendar-check text-danger"></i>
                        Lịch tái khám
                    </h5>
                    @if($benhAn->lichtaikham && $benhAn->lichtaikham->isNotEmpty())
                    <span class="badge bg-danger">{{ $benhAn->lichtaikham->count() }} lịch hẹn</span>
                    @endif
                </div>
                <div class="section-body">
                    @if($benhAn->lichtaikham && $benhAn->lichtaikham->isNotEmpty())
                        @foreach($benhAn->lichtaikham as $lt)
                        <div class="followup-item">
                            <div class="item-meta">
                                @if($lt->NgayHen)
                                <span class="item-meta-badge">
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    {{ date('d/m/Y H:i', strtotime($lt->NgayHen)) }}
                                </span>
                                @endif
                                @if($lt->TrangThai)
                                <span class="status-badge status-{{ Str::slug($lt->TrangThai) }}">
                                    <i class="fas fa-circle" style="font-size: 0.5rem;"></i>
                                    {{ $lt->TrangThai }}
                                </span>
                                @endif
                            </div>
                            @if($lt->LyDoTaiKham)
                            <div class="mb-2">
                                <strong class="text-muted d-block mb-1">Lý do tái khám:</strong>
                                <div class="item-description">{{ $lt->LyDoTaiKham }}</div>
                            </div>
                            @endif
                            @if($lt->GhiChu)
                            <div>
                                <strong class="text-muted d-block mb-1">Ghi chú:</strong>
                                <div class="item-description">{{ $lt->GhiChu }}</div>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    @else
                        <div class="empty-section">
                            <i class="fas fa-calendar-check"></i>
                            <p class="mb-0">Chưa có lịch tái khám</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Thông tin thú cưng -->
            <div class="pet-info-box">
                <h6>
                    <i class="fas fa-paw"></i>
                    Thông tin thú cưng
                </h6>
                @if($benhAn->thucung)
                <div class="text-center mb-3">
                    <div class="pet-avatar" style="width: 180px; height: 180px; background: white; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; border: 3px solid #FF6B9D; overflow: hidden; margin: 0 auto;">
                        @if($benhAn->thucung->AnhDaiDienURL)
                            <img src="{{ asset($benhAn->thucung->AnhDaiDienURL) }}" alt="{{ $benhAn->thucung->TenThuCung }}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div style="display: none; width: 100%; height: 100%; align-items: center; justify-content: center;">
                                @if($benhAn->thucung->giongloai && $benhAn->thucung->giongloai->LoaiThuCung == 'Chó')
                                    <i class="fas fa-dog" style="font-size:100px;color:#FF6B9D"></i>
                                @else
                                    <i class="fas fa-cat" style="font-size:100px;color:#FF6B9D"></i>
                                @endif
                            </div>
                        @else
                            @if($benhAn->thucung->giongloai && $benhAn->thucung->giongloai->LoaiThuCung == 'Chó')
                                <i class="fas fa-dog" style="font-size:100px;color:#FF6B9D"></i>
                            @else
                                <i class="fas fa-cat" style="font-size:100px;color:#FF6B9D"></i>
                            @endif
                        @endif
                    </div>
                </div>
                @endif
                <div class="pet-info-item">
                    <span>Tên:</span>
                    <strong>{{ $benhAn->thucung?->TenThuCung ?? 'Không rõ' }}</strong>
                </div>
                <div class="pet-info-item">
                    <span>Giống loài:</span>
                    <strong>{{ $benhAn->thucung?->giongloai?->TenGiongLoai ?? 'Không rõ' }}</strong>
                </div>
                @if($benhAn->thucung && isset($benhAn->thucung->GioiTinh))
                <div class="pet-info-item">
                    <span>Giới tính:</span>
                    <strong>
                        {{ $benhAn->thucung->GioiTinh == 'M' ? 'Đực' : ($benhAn->thucung->GioiTinh == 'F' ? 'Cái' : $benhAn->thucung->GioiTinh) }}
                    </strong>
                </div>
                @endif
                @if($benhAn->thucung && isset($benhAn->thucung->CanNang))
                <div class="pet-info-item">
                    <span>Cân nặng:</span>
                    <strong>{{ $benhAn->thucung->CanNang !== null ? number_format($benhAn->thucung->CanNang, 1) . ' kg' : '—' }}</strong>
                </div>
                @endif
                @if($benhAn->thucung && $benhAn->thucung->NgaySinh)
                <div class="pet-info-item">
                    <span>Ngày sinh:</span>
                    <strong>{{ date('d/m/Y', strtotime($benhAn->thucung->NgaySinh)) }}</strong>
                </div>
                @endif
                @if($benhAn->thucung && $benhAn->thucung->CanNang)
                <div class="pet-info-item">
                    <span>Cân nặng:</span>
                    <strong>{{ number_format($benhAn->thucung->CanNang, 1) }} kg</strong>
                </div>
                @endif
            </div>

            <!-- Thống kê nhanh -->
            <div class="info-card">
                <div class="info-card-header">
                    <i class="fas fa-chart-pie text-primary"></i>
                    <h5>Thống kê</h5>
                </div>
                <div class="row text-center g-3">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded">
                            <i class="fas fa-diagnoses fa-2x text-success mb-2"></i>
                            <h4 class="mb-0">{{ $benhAn->chuandoan?->count() ?? 0 }}</h4>
                            <small class="text-muted">Chẩn đoán</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded">
                            <i class="fas fa-pills fa-2x text-info mb-2"></i>
                            <h4 class="mb-0">{{ $benhAn->donthuoc?->count() ?? 0 }}</h4>
                            <small class="text-muted">Đơn thuốc</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded">
                            <i class="fas fa-flask fa-2x text-warning mb-2"></i>
                            <h4 class="mb-0">{{ $benhAn->ketquaxetnghiem?->count() ?? 0 }}</h4>
                            <small class="text-muted">Xét nghiệm</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded">
                            <i class="fas fa-calendar-check fa-2x text-danger mb-2"></i>
                            <h4 class="mb-0">{{ $benhAn->lichtaikham?->count() ?? 0 }}</h4>
                            <small class="text-muted">Tái khám</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
