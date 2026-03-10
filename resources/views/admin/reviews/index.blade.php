@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="fas fa-star"></i> Quản lý đánh giá</h3>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4 mb-2">
                    <input type="text" id="search-reviews" class="form-control" placeholder="Tìm kiếm sản phẩm, người đánh giá hoặc nội dung...">
                </div>
                <div class="col-md-3 mb-2">
                    <select id="filter-status" class="form-select">
                        <option value="">Tất cả trạng thái</option>
                        <option value="approved">Đã duyệt</option>
                        <option value="pending">Đang chờ</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <select id="filter-rating" class="form-select">
                        <option value="">Tất cả sao</option>
                        <option value="5">5 sao</option>
                        <option value="4">4 sao</option>
                        <option value="3">3 sao</option>
                        <option value="2">2 sao</option>
                        <option value="1">1 sao</option>
                    </select>
                </div>
            </div>

            <div id="reviews-table-container">
                <div class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p class="mt-2">Đang tải...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/api-utils.js') }}"></script>
<script src="{{ asset('js/admin-reviews.js') }}"></script>
@endsection