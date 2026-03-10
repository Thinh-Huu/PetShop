@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="fas fa-folder-open"></i> Quản lý loại dịch vụ</h3>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Thêm loại
        </a>
    </div>
    
    <div class="card shadow-sm">
        <div class="card-body">
            <!-- Search -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="text" id="search-categories" class="form-control" placeholder="Tìm kiếm loại dịch vụ...">
                </div>
            </div>
            
            <!-- Categories Table -->
            <div id="categories-table-container">
                <div class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p class="mt-2">Đang tải...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/api-utils.js') }}"></script>
<script src="{{ asset('js/admin-categories.js') }}"></script>
@endsection
