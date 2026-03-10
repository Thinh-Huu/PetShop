@extends('layouts.admin')

@section('title', 'Quản lý Hồ sơ Sức khỏe')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">
                <i class="fas fa-notes-medical text-primary"></i>
                Hồ sơ Sức khỏe Thú cưng
            </h2>
            <p class="text-muted mb-0">Quản lý bệnh án và hồ sơ khám chữa bệnh</p>
        </div>
        <a href="{{ route('admin.medical-records.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tạo Bệnh Án Mới
        </a>
    </div>

    <!-- Search and Filter (client-driven) -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Tìm kiếm</label>
                    <input id="medical-search" type="text" class="form-control" placeholder="Tên thú cưng, triệu chứng...">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Trạng thái</label>
                    <select id="medical-status" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="Đang điều trị">Đang điều trị</option>
                        <option value="Đã khỏi">Đã khỏi</option>
                        <option value="Cần theo dõi">Cần theo dõi</option>
                        <option value="Tái khám">Tái khám</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Từ ngày</label>
                    <input id="medical-date-from" type="date" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Đến ngày</label>
                    <input id="medical-date-to" type="date" class="form-control">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button id="medical-reset" class="btn btn-secondary me-2">Reset</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Medical Records Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-scrollable">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Ngày Khám</th>
                            <th>Thú Cưng</th>
                            <th>Chủ Nhân</th>
                            <th>Bác Sĩ</th>
                            <th>Triệu Chứng</th>
                            <th>Trạng Thái</th>
                            <th>Hành Động</th>
                        </tr>
                    </thead>
                    <tbody id="medical-tbody">
                        <!-- rows injected by JS -->
                    </tbody>
                </table>
            </div>

            <div id="medical-pagination" class="d-flex justify-content-center mt-4"></div>
        </div>
    </div>
</div>

<!-- API helpers and admin medical records list client -->
<script src="{{ asset('js/api-utils.js') }}"></script>
<script src="{{ asset('js/admin-medical-records-list.js') }}"></script>

<style>
.table th {
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-group .btn {
    padding: 0.25rem 0.5rem;
}

.card {
    border: none;
    box-shadow: 0 0 15px rgba(0,0,0,0.05);
}
</style>
@endsection
