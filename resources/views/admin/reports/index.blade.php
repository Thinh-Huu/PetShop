@extends('layouts.admin')
@section('content')
<div class="page-header mb-4">
    <h3><i class="fas fa-chart-line me-2"></i> Báo cáo doanh thu</h3>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-bold">Loại báo cáo</label>
                <select name="type" class="form-select" onchange="this.form.submit()">
                    <option value="day" {{ $type == 'day' ? 'selected' : '' }}>Theo ngày</option>
                    <option value="week" {{ $type == 'week' ? 'selected' : '' }}>Theo tuần</option>
                    <option value="month" {{ $type == 'month' ? 'selected' : '' }}>Theo tháng</option>
                    <option value="quarter" {{ $type == 'quarter' ? 'selected' : '' }}>Theo quý</option>
                </select>
            </div>
            
            <div class="col-md-3">
                <label class="form-label fw-bold">Từ ngày</label>
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            
            <div class="col-md-3">
                <label class="form-label fw-bold">Đến ngày</label>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            
            <div class="col-md-3">
                <label class="form-label fw-bold">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i>Lọc
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-table me-2"></i>Kết quả báo cáo
        </h5>
        <div>
            <a href="{{ route('admin.reports.export', ['type' => $type, 'start_date' => $startDate, 'end_date' => $endDate, 'format' => 'word']) }}" 
               class="btn btn-info btn-sm text-white">
                <i class="fas fa-file-word me-1"></i>Xuất Word
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Thời gian:</strong>
            {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : '' }}
            đến
            {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : '' }} |
            <strong>Tổng doanh thu:</strong> <span class="text-danger fw-bold">{{ number_format($totalRevenue, 0, ',', '.') }}đ</span>
        </div>
        
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-primary">
                    <tr>
                        <th width="30%">Thời gian</th>
                        <th width="40%">Doanh thu</th>
                        <th width="30%">Tỷ lệ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                    <tr>
                        <td><strong>{{ $d->label }}</strong></td>
                        <td class="text-end">
                            <span class="badge bg-success fs-6">
                                {{ number_format($d->total, 0, ',', '.') }}đ
                            </span>
                        </td>
                        <td>
                            @php
                                $percentage = $totalRevenue > 0 ? ($d->total / $totalRevenue) * 100 : 0;
                                $percentageFormatted = number_format($percentage, 1);
                                $widthStyle = 'width: ' . $percentage . '%;';
                            @endphp
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-info" role="progressbar" 
                                     data-width="{{ $percentage }}"
                                     aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                                    {{ $percentageFormatted }}%
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            <i class="fas fa-inbox fa-3x mb-2"></i>
                            <p>Không có dữ liệu trong khoảng thời gian này</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($data->count() > 0)
                <tfoot class="table-secondary">
                    <tr>
                        <th>TỔNG CỘNG</th>
                        <th class="text-end">
                            <span class="badge bg-danger fs-6">
                                {{ number_format($totalRevenue, 0, ',', '.') }}đ
                            </span>
                        </th>
                        <th>100%</th>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

<style>
.page-header h3 {
    color: #2c3e50;
    font-weight: 700;
}

.card {
    border: none;
    border-radius: 10px;
}

.card-header {
    border-radius: 10px 10px 0 0 !important;
}

.table th {
    font-weight: 600;
}

.progress {
    border-radius: 10px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var progressBars = document.querySelectorAll('.progress-bar[data-width]');
    progressBars.forEach(function(bar) {
        var width = bar.getAttribute('data-width');
        if (width) {
            bar.style.width = width + '%';
        }
    });
});
</script>
@endsection