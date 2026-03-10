@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-calendar-alt me-2"></i>Quản Lý Đặt Lịch</h2>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.appointments.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="Chờ xác nhận" {{ request('status') == 'Chờ xác nhận' ? 'selected' : '' }}>Chờ xác nhận</option>
                        <option value="Đã xác nhận" {{ request('status') == 'Đã xác nhận' ? 'selected' : '' }}>Đã xác nhận</option>
                        <option value="Hoàn thành" {{ request('status') == 'Hoàn thành' ? 'selected' : '' }}>Hoàn thành</option>
                        <option value="Đã hủy" {{ request('status') == 'Đã hủy' ? 'selected' : '' }}>Đã hủy</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Loại dịch vụ</label>
                    <select name="type" id="filter-service-type" class="form-select">
                        <option value="">Tất cả</option>
                        <!-- Populated dynamically via JS from API: only service-type products (LoaiHinh=1) -->
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tìm kiếm khách hàng</label>
                    <input type="text" name="search" class="form-control" placeholder="Tên khách hàng..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end"></div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-scrollable">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Khách hàng</th>
                            <th>Thú cưng</th>
                            <th>Loại dịch vụ</th>
                            <th>Thời gian</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="appointments-tbody">
                        <tr><td colspan="7" class="text-center text-muted py-4">Đang tải...</td></tr>
                    </tbody>
                </table>
            </div>

            <div id="appointments-pagination" class="mt-3"></div>
        </div>
    </div>

    @push('scripts')
        <script src="/js/api-utils.js"></script>
        <script src="/js/admin-appointments-list.js"></script>
    @endpush

</div>
@endsection
