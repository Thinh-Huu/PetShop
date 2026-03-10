@extends('layouts.admin')

@section('content')
<style>
    /* Show approx 5 rows for recent orders and allow scrolling to view older ones */
    .recent-orders-scroll {
        max-height: 320px; /* about 5-6 rows depending on row height */
        overflow-y: auto;
    }
    .recent-orders-scroll table {
        margin-bottom: 0; /* avoid extra spacing */
    }
    /* Optional: nicer thin scrollbar for modern browsers */
    .recent-orders-scroll::-webkit-scrollbar { width: 8px; }
    .recent-orders-scroll::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.15); border-radius: 4px; }
</style>
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted mb-2">Tổng khách hàng</h6>
                <h3 id="totalCustomers">-</h3>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted mb-2">Mới tháng này</h6>
                <h3 id="newThisMonth">-</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted mb-2">Đã mua hàng</h6>
                <h3 id="withOrders">-</h3>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted mb-2">Có thú cưng</h6>
                <h3 id="withPets">-</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted mb-2">Hoạt động (3 tháng)</h6>
                <h3 id="activeCustomers">-</h3>
            </div>
        </div>
    </div>
</div>

<!-- Search and Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">👥 Danh sách khách hàng</h5>
        <div class="d-flex">
            <input type="text" id="searchInput" class="form-control" placeholder="Tìm theo tên, SĐT, email..." style="width: 300px;">
        </div>
    </div>
    <div class="card-body">
        <div class="table-scrollable">
            <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Họ tên</th>
                    <th>SĐT</th>
                    <th>Địa chỉ</th>
                    <th class="text-center">Thú cưng</th>
                    <th class="text-center">Đơn hàng</th>
                    <th class="text-end">Tổng chi</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody id="customersTableBody">
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
        </div>
        
        <!-- Pagination -->
        <nav id="paginationContainer"></nav>
    </div>
</div>

<!-- View Customer Modal -->
<div class="modal fade" id="viewCustomerModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header border-0">
                <div class="d-flex align-items-center">
                    <div id="viewCustomerAvatar" class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width:56px;height:56px;font-size:22px;font-weight:bold;">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="ms-3">
                        <h5 id="viewCustomerName" class="mb-0">&nbsp;</h5>
                        <div class="small text-muted" id="viewCustomerEmail">&nbsp;</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Left: Summary / Contact -->
                    <div class="col-lg-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h6 class="card-title">Thông tin liên hệ</h6>
                                <p class="mb-1"><strong>Số điện thoại:</strong><br><span id="viewCustomerPhone">-</span></p>
                                <p class="mb-1"><strong>Địa chỉ:</strong><br><span id="viewCustomerAddress">-</span></p>
                                <p class="mb-1"><strong>Địa chỉ giao hàng:</strong><br><span id="viewCustomerShippingAddress">-</span></p>

                                <hr>
                                <div class="d-grid gap-2">
                                    <div class="d-flex justify-content-between">
                                        <small class="text-muted">Thú cưng</small>
                                        <strong id="viewTotalPets">-</strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <small class="text-muted">Đơn hàng</small>
                                        <strong id="viewTotalOrders">-</strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <small class="text-muted">Tổng chi</small>
                                        <strong id="viewTotalSpent">-</strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <small class="text-muted">Lịch hẹn</small>
                                        <strong id="viewTotalAppointments">-</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Pets and Orders -->
                    <div class="col-lg-8">
                        <ul class="nav nav-tabs" id="viewCustomerTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pets-tab" data-bs-toggle="tab" data-bs-target="#pets" type="button" role="tab">Thú cưng</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab">Đơn hàng gần đây</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="appointments-tab" data-bs-toggle="tab" data-bs-target="#appointments" type="button" role="tab">Lịch hẹn</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="vaccinations-tab" data-bs-toggle="tab" data-bs-target="#vaccinations" type="button" role="tab">Lịch tiêm</button>
                            </li>
                        </ul>
                        <div class="tab-content border border-top-0 p-3" id="viewCustomerTabsContent">
                            <div class="tab-pane fade show active" id="pets" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>Tên</th>
                                                <th>Giống</th>
                                                <th>Giới tính</th>
                                                <th>Tuổi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="viewCustomerPets">
                                            <tr><td colspan="4" class="text-center py-3">Đang tải...</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="orders" role="tabpanel">
                                <div class="recent-orders-scroll">
                                    <div class="table-responsive">
                                        <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Ngày</th>
                                                <th>Tổng tiền</th>
                                                <th>Trạng thái</th>
                                            </tr>
                                        </thead>
                                        <tbody id="viewCustomerOrders">
                                            <tr><td colspan="4" class="text-center py-3">Đang tải...</td></tr>
                                        </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="appointments" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Thời gian</th>
                                                <th>Dịch vụ / Loại</th>
                                                <th>Trạng thái</th>
                                            </tr>
                                        </thead>
                                        <tbody id="viewCustomerAppointments">
                                            <tr><td colspan="4" class="text-center py-3">Đang tải...</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="vaccinations" role="tabpanel">
                                <div class="recent-orders-scroll">
                                    <div class="table-responsive">
                                        <table class="table table-sm mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Thú cưng</th>
                                                    <th>Vắc-xin</th>
                                                    <th>Ngày dự kiến</th>
                                                    <th>Ngày tiêm</th>
                                                    <th>Trạng thái</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody id="viewCustomerVaccinations">
                                                <tr><td colspan="6" class="text-center py-3">Đang tải...</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Customer Modal -->
<div class="modal fade" id="editCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Chỉnh sửa khách hàng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editCustomerForm">
                <div class="modal-body">
                    <input type="hidden" id="editCustomerId">
                    
                    <div class="mb-3">
                        <label class="form-label">Họ tên <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="editHoTen" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" class="form-control" id="editSoDienThoai">
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Địa chỉ</label>
                        <textarea class="form-control" id="editDiaChi" rows="2"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Địa chỉ giao hàng</label>
                        <textarea class="form-control" id="editDiaChiGiaoHang" rows="2"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api-utils.js') }}"></script>
<script src="{{ asset('js/admin-customers.js') }}"></script>
@endpush