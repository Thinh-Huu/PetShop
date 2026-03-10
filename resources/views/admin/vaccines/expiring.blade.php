@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-exclamation-triangle text-warning"></i> Vaccine sắp hết hạn</h2>
        <div>
            <a href="{{ route('admin.vaccines.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại danh sách
            </a>
            <a href="{{ route('admin.vaccines.expired') }}" class="btn btn-danger">
                <i class="fas fa-times-circle"></i> Đã hết hạn ({{ $expiredCount }})
            </a>
        </div>
    </div>

    @if($vaccines->count() > 0)
        <div class="alert alert-warning">
            <i class="fas fa-bell"></i> Có <strong>{{ $vaccines->count() }}</strong> loại vaccine sẽ hết hạn trong vòng {{ $monthsBefore }} tháng tới!
        </div>
    @else
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> Không có vaccine nào sắp hết hạn trong {{ $monthsBefore }} tháng tới.
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.vaccines.expiring') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Cảnh báo trước</label>
                    <select name="months" class="form-select" onchange="this.form.submit()">
                        <option value="1" {{ $monthsBefore == 1 ? 'selected' : '' }}>1 tháng</option>
                        <option value="2" {{ $monthsBefore == 2 ? 'selected' : '' }}>2 tháng</option>
                        <option value="3" {{ $monthsBefore == 3 ? 'selected' : '' }}>3 tháng</option>
                        <option value="6" {{ $monthsBefore == 6 ? 'selected' : '' }}>6 tháng</option>
                    </select>
                </div>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-warning">
                        <tr>
                            <th>#</th>
                            <th>Tên vaccine</th>
                            <th>Nước sản xuất</th>
                            <th>Hạn sử dụng</th>
                            <th>Còn lại</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vaccines as $vaccine)
                        @php
                            $daysLeft = (int) now()->diffInDays($vaccine->ThoiHanSuDung, false);
                            $monthsLeft = round($daysLeft / 30, 1);
                        @endphp
                        <tr class="{{ $daysLeft < 30 ? 'table-danger' : ($daysLeft < 60 ? 'table-warning' : '') }}">
                            <td>{{ $vaccine->VacXinID }}</td>
                            <td>
                                <strong>{{ $vaccine->dichvu->Ten ?? 'N/A' }}</strong>
                                <br>
                                <small class="text-muted">Giá: {{ number_format($vaccine->dichvu->GiaBan ?? 0) }}đ</small>
                            </td>
                            <td>{{ $vaccine->NuocSanXuat }}</td>
                            <td>
                                <strong>{{ \Carbon\Carbon::parse($vaccine->ThoiHanSuDung)->format('d/m/Y') }}</strong>
                            </td>
                            <td>
                                @if($daysLeft < 30)
                                    <span class="badge bg-danger">{{ abs($daysLeft) }} ngày</span>
                                @elseif($daysLeft < 60)
                                    <span class="badge bg-warning">{{ abs($daysLeft) }} ngày</span>
                                @else
                                    <span class="badge bg-info">{{ $monthsLeft }} tháng</span>
                                @endif
                            </td>
                            <td>
                                @if($daysLeft < 30)
                                    <span class="badge bg-danger">Nguy hiểm</span>
                                @elseif($daysLeft < 60)
                                    <span class="badge bg-warning">Cảnh báo</span>
                                @else
                                    <span class="badge bg-info">Lưu ý</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.vaccines.edit', $vaccine->VacXinID) }}" 
                                   class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Sửa
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <p class="text-muted">Không có vaccine nào sắp hết hạn</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
