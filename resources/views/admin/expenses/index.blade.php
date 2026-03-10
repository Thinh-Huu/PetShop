@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Header with gradient -->
    <div class="row mb-4">
        <div class="col">
            <div class="card shadow-sm" style="border: none; border-radius: 15px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body py-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="text-white mb-1">
                                <i class="fas fa-money-bill-wave me-2"></i>Quản lý Chi phí
                            </h3>
                            <p class="text-white-50 mb-0">Theo dõi và quản lý các khoản chi tiêu</p>
                        </div>
                        <a href="{{ route('admin.expenses.create') }}" class="btn btn-light btn-lg shadow-sm">
                            <i class="fas fa-plus me-2"></i>Thêm Chi phí
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card shadow-sm mb-4" style="border: none; border-radius: 12px;">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Từ ngày</label>
                    <input type="date" id="expenses-date-from" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Đến ngày</label>
                    <input type="date" id="expenses-date-to" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Loại chi phí</label>
                    <select id="expenses-type" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="Lương">Lương</option>
                        <option value="Nhập hàng">Nhập hàng</option>
                        <option value="Điện nước">Điện nước</option>
                        <option value="Tiện ích">Tiện ích</option>
                        <option value="Bảo trì">Bảo trì</option>
                        <option value="Sửa chữa">Sửa chữa</option>
                        <option value="Quảng cáo">Quảng cáo</option>
                        <option value="Marketing">Marketing</option>
                        <option value="Vệ sinh">Vệ sinh</option>
                        <option value="Thuê mặt bằng">Thuê mặt bằng</option>
                        <option value="Khác">Khác</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tìm kiếm</label>
                    <input type="text" id="expenses-search" class="form-control" placeholder="Tên chi phí...">
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Card -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm text-center" style="border: none; border-radius: 12px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body py-4">
                    <div class="mb-2">
                        <i class="fas fa-calculator fa-3x text-white"></i>
                    </div>
                    <h5 class="text-white mb-1">Tổng chi phí</h5>
                    <h3 class="text-white mb-0" id="total-expense-amount">-</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Expense Table -->
    <div class="card shadow-sm" style="border: none; border-radius: 12px;">
        <div class="card-body">
            <div id="expenses-table-container">
                <div class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p class="mt-2">Đang tải...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-purple {
        background-color: #667eea !important;
    }
</style>

<script src="{{ asset('js/api-utils.js') }}"></script>
<script src="{{ asset('js/admin-expenses.js') }}"></script>
@endsection
