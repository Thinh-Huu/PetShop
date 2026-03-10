@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="fas fa-paw me-2"></i>Quản lý thú cưng</h3>
        <a href="{{ route('admin.pets.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Thêm thú cưng
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6 mb-2">
                    <input type="text" id="pets-search" class="form-control" placeholder="Tìm theo tên, chủ hoặc giống...">
                </div>
                <div class="col-md-6 text-end mb-2">
                    <!-- reserved for future filters (breed/status) -->
                </div>
            </div>

            <div id="pets-table-container">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th style="width: 80px;">Ảnh</th>
                            <th>Tên thú cưng</th>
                            <th>Chủ sở hữu</th>
                            <th>Giống</th>
                            <th>Màu lông</th>
                            <th>Giới tính</th>
                            <th>Ngày sinh</th>
                            <th>Cân nặng (kg)</th>
                            <th>Ghi chú</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody id="pets-tbody">
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <nav id="pets-pagination" class="mt-3"></nav>
            </div>
        </div>
    </div>
</div>

<!-- API helpers and admin pets list client -->
<script src="{{ asset('js/api-utils.js') }}"></script>
<script src="{{ asset('js/admin-pets-list.js') }}"></script>
@endsection