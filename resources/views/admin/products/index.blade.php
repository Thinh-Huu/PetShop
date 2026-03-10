@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="fas fa-box"></i> Quản lý sản phẩm / dịch vụ</h3>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Thêm mới
        </a>
    </div>
    
    <div class="card shadow-sm">
        <div class="card-body">
            <!-- Filters -->
            <div class="row mb-3">
                <div class="col-md-4 mb-2">
                    <input type="text" id="search-products" class="form-control" placeholder="Tìm kiếm sản phẩm/dịch vụ...">
                </div>
                <div class="col-md-3 mb-2">
                    <select id="filter-category" class="form-select">
                        <option value="">Tất cả danh mục</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <select id="filter-type" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="San pham">Sản phẩm</option>
                        <option value="Dich vu">Dịch vụ</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <select id="filter-order" class="form-select">
                        <option value="newest">Mới nhất</option>
                        <option value="oldest">Cũ nhất</option>
                    </select>
                </div>
            </div>
            
            <!-- Products Table -->
            <div id="products-table-container">
                <div class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p class="mt-2">Đang tải...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/api-utils.js') }}"></script>
<script src="{{ asset('js/admin-products.js') }}"></script>
@endsection
