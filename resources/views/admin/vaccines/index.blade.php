@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="fas fa-syringe"></i> Quản lý vắc-xin</h3>
        <div>
            <!-- Add vaccine should create the product first -->
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Thêm vaccine
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form id="vaccines-filter-form" method="GET" action="{{ route('admin.vaccines.index') }}" class="row g-2 mb-3 align-items-center">
                <div class="col-md-4">
                    <input id="search-vaccines" name="search" value="{{ request('search') }}" type="text" class="form-control" placeholder="Tìm kiếm tên vắc-xin, mã hoặc nước SX...">
                </div>
                <div class="col-md-2">
                    <input id="date-from" name="date_from" value="{{ request('date_from') }}" type="date" class="form-control" placeholder="Từ ngày SX" />
                </div>
                <div class="col-md-2">
                    <input id="date-to" name="date_to" value="{{ request('date_to') }}" type="date" class="form-control" placeholder="Đến ngày SX" />
                </div>
                <div class="col-md-2">
                    <input id="price-min" name="price_min" value="{{ request('price_min') }}" type="number" min="0" step="1000" class="form-control" placeholder="Giá từ (₫)" />
                </div>
                <div class="col-md-2">
                    <input id="price-max" name="price_max" value="{{ request('price_max') }}" type="number" min="0" step="1000" class="form-control" placeholder="Đến (₫)" />
                </div>
            </form>

            <div id="vaccines-table-container">
                <div class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p class="mt-2">Đang tải...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Replace native confirm with SweetAlert2 if available for delete buttons
    document.querySelectorAll('.delete-vaccine-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            if (typeof Swal !== 'undefined') {
                e.preventDefault();
                Swal.fire({
                    title: 'Xóa vaccine?',
                    text: 'Hành động này sẽ xóa vĩnh viễn bản ghi.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Xóa',
                    cancelButtonText: 'Hủy',
                    confirmButtonColor: '#d33'
                }).then(result => {
                    if (result.isConfirmed) form.submit();
                });
            }
        });
    });

    const filterForm = document.getElementById('vaccines-filter-form');
    if (filterForm) {
        filterForm.addEventListener('submit', function (e) {
            e.preventDefault();
        });
    }
});
</script>

@endsection
<script src="{{ asset('js/api-utils.js') }}"></script>
<script src="{{ asset('js/admin-vaccines.js') }}"></script>