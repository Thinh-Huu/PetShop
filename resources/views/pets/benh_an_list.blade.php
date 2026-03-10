@extends('layouts.app')

@php use Illuminate\Support\Str; @endphp

@section('content')
<style>
    .medical-records-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
    }
    
    .pet-info-badge {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        padding: 0.5rem 1.2rem;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
    }
    
    .record-card {
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: all 0.3s ease;
        background: white;
        height: 100%;
    }
    
    .record-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 35px rgba(102, 126, 234, 0.2);
    }
    
    .record-card-body {
        padding: 1.8rem;
    }
    
    .record-id {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .record-id-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 8px;
        font-size: 0.9rem;
    }
    
    .record-meta {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1rem;
        font-size: 0.9rem;
    }
    
    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        color: #64748b;
    }
    
    .meta-item i {
        color: #94a3b8;
    }
    
    .doctor-badge {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    
    .status-badge {
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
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
    
    .record-excerpt {
        color: #475569;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 1rem;
    }
    
    .record-footer {
        border-top: 1px solid #e2e8f0;
        padding-top: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .view-detail-btn {
        color: #667eea;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
    }
    
    .view-detail-btn:hover {
        color: #764ba2;
        gap: 0.8rem;
    }
    
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    
    .empty-state i {
        font-size: 4rem;
        color: #cbd5e1;
        margin-bottom: 1.5rem;
    }
    
    .empty-state h5 {
        color: #64748b;
        margin-bottom: 0.5rem;
    }
    
    .empty-state p {
        color: #94a3b8;
    }
</style>

<div class="container py-4">
    <div class="medical-records-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="mb-2 fw-bold">
                    <i class="fas fa-notes-medical me-2"></i>
                    Hồ Sơ Bệnh Án
                </h2>
                <div class="pet-info-badge">
                    <i class="fas fa-paw"></i>
                    <span><strong>{{ $pet->TenThuCung }}</strong> · {{ $pet->giongloai?->TenGiongLoai ?? 'Chưa rõ giống' }}</span>
                </div>
            </div>
            <a href="{{ route('pets.index') }}" class="btn btn-light btn-lg">
                <i class="fas fa-arrow-left me-2"></i>Quay lại
            </a>
        </div>
    </div>

    @if($benhans->isEmpty())
        <div class="empty-state">
            <i class="fas fa-folder-open"></i>
            <h5>Chưa có bệnh án</h5>
            <p class="mb-0">{{ $pet->TenThuCung }} chưa có bệnh án nào được ghi nhận.</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($benhans as $ba)
            <div class="col-lg-6">
                <div class="record-card">
                    <div class="record-card-body">
                        <div class="record-id">
                            <i class="fas fa-file-medical text-primary"></i>
                            <span>Bệnh án #{{ $ba->BenhAnID }}</span>
                        </div>
                        
                        <div class="record-meta">
                            <div class="meta-item">
                                <i class="fas fa-calendar"></i>
                                <span>{{ $ba->NgayKham ? date('d/m/Y', strtotime($ba->NgayKham)) : 'Chưa rõ ngày' }}</span>
                            </div>
                            <div class="doctor-badge">
                                <i class="fas fa-user-md"></i>
                                {{ $ba->nhanvien?->HoTen ?? 'Chưa phân công' }}
                            </div>
                            @if($ba->TrangThai)
                            <div class="status-badge status-{{ Str::slug($ba->TrangThai) }}">
                                <i class="fas fa-circle" style="font-size: 0.5rem;"></i>
                                {{ $ba->TrangThai }}
                            </div>
                            @endif
                        </div>
                        
                        @if($ba->ChanDoanSoBo)
                        <div class="mb-2">
                            <small class="text-muted d-block mb-1"><i class="fas fa-stethoscope me-1"></i>Chẩn đoán sơ bộ</small>
                            <div class="fw-semibold text-dark">{{ $ba->ChanDoanSoBo }}</div>
                        </div>
                        @endif
                        
                        @if($ba->TrieuChung)
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1"><i class="fas fa-notes-medical me-1"></i>Triệu chứng</small>
                            <div class="record-excerpt">{{ $ba->TrieuChung }}</div>
                        </div>
                        @endif
                        
                        <div class="record-footer">
                            <div class="d-flex gap-2 flex-wrap">
                                @if($ba->chuandoan && $ba->chuandoan->count() > 0)
                                <span class="badge bg-success"><i class="fas fa-diagnoses me-1"></i>{{ $ba->chuandoan->count() }} chuẩn đoán</span>
                                @endif
                                @if($ba->donthuoc && $ba->donthuoc->count() > 0)
                                <span class="badge bg-info"><i class="fas fa-pills me-1"></i>{{ $ba->donthuoc->count() }} đơn thuốc</span>
                                @endif
                                @if($ba->ketquaxetnghiem && $ba->ketquaxetnghiem->count() > 0)
                                <span class="badge bg-warning"><i class="fas fa-flask me-1"></i>{{ $ba->ketquaxetnghiem->count() }} xét nghiệm</span>
                                @endif
                                @if($ba->lichtaikham && $ba->lichtaikham->count() > 0)
                                <span class="badge bg-danger"><i class="fas fa-calendar-check me-1"></i>{{ $ba->lichtaikham->count() }} tái khám</span>
                                @endif
                            </div>
                            <a href="{{ route('benh-an.show', $ba->BenhAnID) }}" class="view-detail-btn">
                                Xem chi tiết
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
