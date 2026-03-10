@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="fas fa-users"></i> Quản lý người dùng</h3>
        <button class="btn btn-primary" onclick="UsersManager.showCreateModal()">
            <i class="fas fa-plus"></i> Thêm tài khoản
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <!-- Search & Filters -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="text" id="search-users" class="form-control" placeholder="Tìm kiếm theo email, SĐT, họ tên...">
                </div>
                <div class="col-md-3">
                    <select id="filter-role" class="form-select">
                        <option value="">-- Tất cả vai trò --</option>
                    </select>
                </div>
            </div>

            <!-- Users Table -->
            <div id="users-table-container">
                <div class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p class="mt-2">Đang tải...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/api-utils.js') }}"></script>
<script src="{{ asset('js/admin-users.js') }}"></script>
@endsection