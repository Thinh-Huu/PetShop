@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-syringe" style="color: var(--primary-color);"></i> Quản lý lịch tiêm phòng cho thú cưng</h3>
    <a href="{{ route('admin.vaccination-schedules.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Thêm lịch tiêm phòng
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6 mb-2">
                <input type="text" id="search-schedules" class="form-control" placeholder="Tìm theo tên giống loài hoặc vắc-xin...">
            </div>
            <div class="col-md-3 mb-2">
                <input type="date" id="filter-date" class="form-control" placeholder="Chọn ngày dự kiến">
            </div>
            <div class="col-md-3 mb-2">
                <select id="filter-status" class="form-select">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="Chưa tiêm">Chưa tiêm</option>
                    <option value="Đã tiêm">Đã tiêm</option>
                    <option value="Đã hủy">Đã hủy</option>
                </select>
            </div>
        </div>

        <!-- Table container populated by JS -->
        <div id="vaccination-schedules-table-container">
            <div class="text-center py-4">
                <i class="fas fa-spinner fa-spin fa-2x"></i>
                <p class="mt-2">Đang tải...</p>
            </div>
        </div>
    </div>
</div>

<!-- The Add modal was removed so Add opens the dedicated create page -->

@push('scripts')
    <script src="{{ asset('js/api-utils.js') }}"></script>
    <script src="{{ asset('js/admin-vaccination-schedules.js') }}"></script>
@endpush

@endsection
