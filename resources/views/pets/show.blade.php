@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>{{ $pet->TenThuCung }}</h2>
        <div>
            <a href="{{ route('pets.edit', $pet->ThuCungID) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Chỉnh sửa
            </a>
            <a href="{{ route('pets.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12 text-center mb-4">
                    <div class="pet-avatar" style="width: 180px; height: 180px; background: white; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; border: 3px solid #FF6B9D; overflow: hidden; margin: 0 auto;">
                        @if($pet->AnhDaiDienURL)
                            <img src="{{ asset($pet->AnhDaiDienURL) }}" alt="{{ $pet->TenThuCung }}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div style="display: none; width: 100%; height: 100%; align-items: center; justify-content: center;">
                                @if($pet->giongloai->LoaiThuCung == 'Chó')
                                    <i class="fas fa-dog" style="font-size:100px;color:#FF6B9D"></i>
                                @else
                                    <i class="fas fa-cat" style="font-size:100px;color:#FF6B9D"></i>
                                @endif
                            </div>
                        @else
                            @if($pet->giongloai->LoaiThuCung == 'Chó')
                                <i class="fas fa-dog" style="font-size:100px;color:#FF6B9D"></i>
                            @else
                                <i class="fas fa-cat" style="font-size:100px;color:#FF6B9D"></i>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Thông tin cơ bản</h5>
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Tên thú cưng:</th>
                            <td>{{ $pet->TenThuCung }}</td>
                        </tr>
                        <tr>
                            <th>Giống loại:</th>
                            <td>{{ $pet->giongloai->TenGiongLoai }}</td>
                        </tr>
                        <tr>
                            <th>Loại:</th>
                            <td>{{ $pet->giongloai->LoaiThuCung }}</td>
                        </tr>
                        <tr>
                            <th>Ngày sinh:</th>
                            <td>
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
                                    {{ date('d/m/Y', strtotime($pet->NgaySinh)) }} ({{ $ageText }})
                                @else
                                    Chưa cập nhật
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Cân nặng:</th>
                            <td>{{ $pet->CanNang ? $pet->CanNang . ' kg' : 'Chưa cập nhật' }}</td>
                        </tr>
                        <tr>
                            <th>Giới tính:</th>
                            <td>{{ $pet->GioiTinh ?: 'Chưa cập nhật' }}</td>
                        </tr>
                        <tr>
                            <th>Màu lông:</th>
                            <td>{{ $pet->MauLong ?: 'Chưa cập nhật' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5 class="mb-3">Mô tả</h5>
                    <p>{{ $pet->MoTa ?: 'Chưa có mô tả' }}</p>

                    @if($pet->GhiChu)
                    <h5 class="mb-3 mt-4">Ghi chú</h5>
                    <p>{{ $pet->GhiChu }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <form action="{{ route('pets.destroy', $pet->ThuCungID) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Bạn có chắc muốn xóa thú cưng này?')">
                <i class="fas fa-trash"></i> Xóa thú cưng
            </button>
        </form>
    </div>
</div>
@endsection
