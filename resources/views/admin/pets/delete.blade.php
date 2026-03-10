@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-trash" style="color: var(--danger-color);"></i>
        Xác nhận xóa thú cưng
    </h1>
    <div class="page-breadcrumb">
        <a href="{{ route('layouts.admin') }}"><i class="fas fa-home"></i> Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('admin.pets.index') }}">Thú cưng</a>
        <i class="fas fa-chevron-right"></i>
        <span>Xóa: {{ $pet->TenThuCung }}</span>
    </div>
</div>

<div class="content-card">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-danger">
                <div class="card-body">
                    <h5 class="card-title text-danger"><i class="fas fa-exclamation-triangle"></i> Xác nhận xóa thú cưng</h5>
                    <p class="card-text">Bạn sắp xóa thú cưng sau. Hành động này không thể hoàn tác.</p>

                    <ul class="list-group mb-3">
                        <li class="list-group-item"><strong>ID:</strong> {{ $pet->ThuCungID }}</li>
                        <li class="list-group-item"><strong>Tên:</strong> {{ $pet->TenThuCung }}</li>
                        <li class="list-group-item"><strong>Giống:</strong> {{ optional($pet->giongloai)->TenGiongLoai ?? 'N/A' }}</li>
                        <li class="list-group-item"><strong>Chủ:</strong> {{ $pet->khachhang && $pet->khachhang->taikhoan ? ($pet->khachhang->taikhoan->HoTen ?? $pet->khachhang->taikhoan->Email) : 'N/A' }}</li>
                    </ul>

                    <div class="mb-3">
                        <label class="form-label">Lý do (tùy chọn)</label>
                        <textarea id="delete-reason" class="form-control" rows="2" placeholder="Ghi chú ngắn về lý do xóa (ví dụ: trùng dữ liệu, khách hàng yêu cầu...) "></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.pets.index') }}" class="btn btn-outline-secondary btn-lg d-flex align-items-center">
                            <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Hủy
                        </a>

                        <button id="confirm-delete-btn" data-pet-id="{{ $pet->ThuCungID }}" class="btn btn-danger btn-lg">
                            <i class="fas fa-trash"></i> Xác nhận xóa
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- API helpers and admin pets client -->
<script src="{{ asset('js/api-utils.js') }}"></script>
<script src="{{ asset('js/admin-pets.js') }}"></script>
@endsection
