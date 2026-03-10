@extends('layouts.app')

@section('content')
<style>
    .pets-container {
        padding: 40px 0;
        min-height: 70vh;
        background: #FFF8F3;
    }
    
    .page-header {
        background: white;
        color: #2C3E50;
        border-radius: 12px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .page-header h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 8px;
        color: #2C3E50;
    }
    
    .page-header h1 i {
        color: #FF6B9D;
    }
    
    .page-header p {
        color: #7F8C8D;
    }
    
    .btn-add-pet {
        background: #FF6B9D;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 28px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-add-pet:hover {
        background: #FF4081;
        box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);
        color: white;
    }
    
    .btn-add-pet i {
        font-size: 1rem;
    }
    
    .pet-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
    }
    
    .pet-card:hover {
        border-color: #FF6B9D;
        box-shadow: 0 4px 12px rgba(255, 107, 157, 0.15);
    }
    
    .pet-card-header {
        background: #fafbfc;
        color: #2C3E50;
        padding: 25px;
        text-align: center;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .pet-avatar {
        width: 100px;
        height: 100px;
        background: white;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 15px;
        border: 3px solid #FF6B9D;
        overflow: hidden;
    }
    
    .pet-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .pet-name {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 5px;
        color: #2C3E50;
    }
    
    .pet-type {
        color: #7F8C8D;
        font-size: 0.9rem;
    }
    
    .pet-card-body {
        padding: 25px;
    }
    
    .pet-info-item {
        display: flex;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .pet-info-item:last-child {
        border-bottom: none;
    }
    
    .pet-info-icon {
        width: 32px;
        height: 32px;
        background: #FF6B9D;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-right: 15px;
        font-size: 0.9rem;
    }
    
    .pet-info-label {
        font-weight: 600;
        color: #7F8C8D;
        font-size: 0.85rem;
        margin-bottom: 2px;
    }
    
    .pet-info-value {
        color: #2C3E50;
        font-weight: 500;
    }
    
    .pet-note {
        background: #fafbfc;
        border-left: 3px solid #FF6B9D;
        padding: 15px;
        border-radius: 8px;
        margin-top: 15px;
        font-size: 0.9rem;
        color: #4a5568;
        border: 1px solid #e2e8f0;
    }
    
    .pet-actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }
    
    .btn-edit {
        flex: 1;
        background: #FF6B9D;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-edit:hover {
        background: #FF4081;
        box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);
        color: white;
    }
    
    .btn-delete {
        flex: 1;
        background: white;
        color: #e53e3e;
        border: 1px solid #fc8181;
        border-radius: 8px;
        padding: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-delete:hover {
        background: #e53e3e;
        color: white;
        border-color: #e53e3e;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .empty-state i {
        font-size: 4rem;
        color: #cbd5e0;
        margin-bottom: 20px;
    }
    
    .empty-state h3 {
        color: #2C3E50;
        font-weight: 600;
        margin-bottom: 15px;
    }
    
    .alert-modern {
        border: none;
        border-radius: 8px;
        padding: 15px 20px;
        margin-bottom: 20px;
    }
    
    .age-badge {
        background: rgba(255, 107, 157, 0.1);
        color: #FF6B9D;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
        margin-top: 5px;
    }
</style>

<div class="pets-container">
    <div class="container">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-paw me-2"></i>Thú cưng của tôi</h1>
                    <p class="mb-0 opacity-90">Quản lý và chăm sóc những người bạn bốn chân</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('pets.create') }}" class="btn btn-add-pet">
                        <i class="fas fa-plus me-2"></i>Thêm thú cưng
                    </a>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-modern">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        <div class="row">
            @forelse($pets as $pet)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="pet-card">
                    <div class="pet-card-header">
                        <div class="pet-avatar">
                            @if($pet->AnhDaiDienURL)
                                <img src="{{ asset($pet->AnhDaiDienURL) }}" alt="{{ $pet->TenThuCung }}" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div style="display: none; width: 100%; height: 100%; align-items: center; justify-content: center;">
                                    @if($pet->giongloai->LoaiThuCung == 'Chó')
                                        <i class="fas fa-dog" style="font-size:40px;color:#FF6B9D"></i>
                                    @else
                                        <i class="fas fa-cat" style="font-size:40px;color:#FF6B9D"></i>
                                    @endif
                                </div>
                            @else
                                @if($pet->giongloai->LoaiThuCung == 'Chó')
                                    <i class="fas fa-dog" style="font-size:40px;color:#FF6B9D"></i>
                                @else
                                    <i class="fas fa-cat" style="font-size:40px;color:#FF6B9D"></i>
                                @endif
                            @endif
                        </div>
                        <h5 class="pet-name">{{ $pet->TenThuCung }}</h5>
                        <p class="pet-type mb-0">
                            <i class="fas fa-heart me-1"></i>{{ $pet->giongloai->TenGiongLoai }}
                        </p>
                    </div>
                    
                    <div class="pet-card-body">
                        <div class="pet-info-item">
                            <div class="pet-info-icon">
                                <i class="fas fa-paw"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="pet-info-label">Loại thú cưng</div>
                                <div class="pet-info-value">{{ $pet->giongloai->LoaiThuCung }}</div>
                            </div>
                        </div>
                        
                        <div class="pet-info-item">
                            <div class="pet-info-icon">
                                @php
                                    $gender = $pet->GioiTinh ?? null;
                                @endphp
                                @if($gender && (mb_stripos($gender, 'Đực') !== false || mb_stripos($gender, 'Duc') !== false))
                                    <i class="fas fa-mars"></i>
                                @elseif($gender && (mb_stripos($gender, 'Cái') !== false || mb_stripos($gender, 'Cai') !== false))
                                    <i class="fas fa-venus"></i>
                                @else
                                    <i class="fas fa-venus-mars"></i>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <div class="pet-info-label">Giới tính</div>
                                <div class="pet-info-value">{{ $pet->GioiTinh ?: 'Chưa cập nhật' }}</div>
                            </div>
                        </div>
                        
                        <div class="pet-info-item">
                            <div class="pet-info-icon">
                                <i class="fas fa-birthday-cake"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="pet-info-label">Ngày sinh</div>
                                @if($pet->NgaySinh)
                                    @php
                                        $birthDate = \Carbon\Carbon::parse($pet->NgaySinh);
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
                                        } elseif($years > 0) {
                                            $ageText = $years . ' tuổi' . ($months > 0 ? " $months tháng" : "");
                                        } elseif($months > 0) {
                                            $ageText = "$months tháng";
                                        } else {
                                            $ageText = 'Dưới 1 tháng';
                                        }
                                    @endphp
                                    <div class="pet-info-value d-flex align-items-center">
                                        <span>{{ date('d/m/Y', strtotime($pet->NgaySinh)) }}</span>
                                        <span class="age-badge ms-3">{{ $ageText }}</span>
                                    </div>
                                @else
                                    <div class="pet-info-value">Chưa cập nhật</div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="pet-info-item">
                            <div class="pet-info-icon">
                                <i class="fas fa-palette"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="pet-info-label">Màu lông</div>
                                <div class="pet-info-value">{{ $pet->MauLong ?: 'Chưa cập nhật' }}</div>
                            </div>
                        </div>

                        <div class="pet-info-item">
                            <div class="pet-info-icon">
                                <i class="fas fa-weight-hanging"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="pet-info-label">Cân nặng</div>
                                <div class="pet-info-value">
                                    @if(isset($pet->CanNang) && $pet->CanNang !== null && $pet->CanNang !== '')
                                        {{ $pet->CanNang }} kg
                                    @else
                                        Chưa cập nhật
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="pet-info-item">
                            <div class="pet-info-icon">
                                <i class="fas fa-notes-medical"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="pet-info-label">Bệnh án</div>
                                <div class="pet-info-value">
                                    @if(isset($pet->benhan_count) && $pet->benhan_count > 0)
                                        <a href="{{ route('pets.benh-an.index', $pet->ThuCungID) }}">{{ $pet->benhan_count }} bệnh án</a>
                                    @else
                                        Chưa có
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="pet-info-item">
                            <div class="pet-info-icon">
                                <i class="fas fa-syringe"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="pet-info-label">Lịch tiêm phòng</div>
                                <div class="pet-info-value">
                                    @php
                                        // defensive checks: different backends may provide different count keys or relations
                                        $vacCount = 0;
                                        if (isset($pet->lichtiem_count)) $vacCount = $pet->lichtiem_count;
                                        elseif (isset($pet->lich_tiem_count)) $vacCount = $pet->lich_tiem_count;
                                        elseif (isset($pet->lich_tiemphong_count)) $vacCount = $pet->lich_tiemphong_count;
                                        elseif (isset($pet->lichtiemphong_count)) $vacCount = $pet->lichtiemphong_count;
                                        elseif (isset($pet->lichs) && is_array($pet->lichs)) $vacCount = count($pet->lichs);
                                        elseif (isset($pet->lichtiem) && is_array($pet->lichtiem)) $vacCount = count($pet->lichtiem);
                                        elseif (isset($pet->lichtiemphong) && is_array($pet->lichtiemphong)) $vacCount = count($pet->lichtiemphong);
                                    @endphp

                                    @if($vacCount > 0)
                                        <a href="{{ url('/pets/' . $pet->ThuCungID . '/vaccination-schedules') }}">{{ $vacCount }} lịch tiêm</a>
                                    @else
                                        Chưa có
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="pet-note">
                            <i class="fas fa-sticky-note me-2"></i>
                            <strong>Ghi chú:</strong> {{ $pet->GhiChu ?: 'Chưa có' }}
                        </div>
                        
                        <div class="pet-actions">
                            <a href="{{ route('pets.edit', $pet->ThuCungID) }}" class="btn btn-edit">
                                <i class="fas fa-edit me-1"></i>Sửa
                            </a>
                            <form action="{{ route('pets.destroy', $pet->ThuCungID) }}" method="POST" class="flex-fill pet-delete-form" data-pet-name="{{ $pet->TenThuCung }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete w-100 confirm-delete-btn">
                                    <i class="fas fa-trash me-1"></i>Xóa
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="empty-state">
                    <i class="fas fa-dog"></i>
                    <h3>Chưa có thú cưng nào</h3>
                    <p class="text-muted mb-0">Hãy thêm thú cưng đầu tiên của bạn để chúng tôi có thể chăm sóc tốt hơn!</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('.pet-delete-form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const petName = this.dataset.petName || 'thú cưng';
            Swal.fire({
                title: 'Xác nhận xóa',
                text: `Bạn có chắc muốn xóa ${petName}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Có, xóa',
                cancelButtonText: 'Hủy',
                confirmButtonColor: '#FF6B9D'
            }).then(result => {
                if (result.isConfirmed) {
                    // submit the form programmatically
                    form.submit();
                }
            });
        });
    });
});
</script>
@endpush
@endsection