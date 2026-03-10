@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <div class="card shadow-sm" style="border: none; border-radius: 15px; background: linear-gradient(135deg, #FF6B9D 0%, #FF8FB3 100%);">
                <div class="card-body py-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="text-white mb-1"><i class="fas fa-chart-line me-2"></i>Dashboard Tổng Quan</h3>
                            <p class="text-white-50 mb-0">Xin chào, {{ Auth::user()->TenDangNhap }}!</p>
                        </div>
                        <div class="text-white text-end">
                            <h5 class="mb-0"><i class="far fa-calendar-alt me-2"></i>{{ \Carbon\Carbon::now()->format('d/m/Y') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100" style="border: none; border-radius: 12px; background: linear-gradient(135deg, #FF6B9D 0%, #FF8FB3 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small mb-1">Tổng Doanh Thu</div>
                            <div class="h4 text-white mb-0" id="total-revenue"><i class="fas fa-spinner fa-spin"></i></div>
                        </div>
                        <div class="text-white" style="font-size: 2.5rem; opacity: 0.5;"><i class="fas fa-dollar-sign"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100" style="border: none; border-radius: 12px; background: linear-gradient(135deg, #FFB6C1 0%, #FF6B9D 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small mb-1">Tổng Chi Phí</div>
                            <div class="h4 text-white mb-0" id="total-expenses"><i class="fas fa-spinner fa-spin"></i></div>
                        </div>
                        <div class="text-white" style="font-size: 2.5rem; opacity: 0.5;"><i class="fas fa-money-bill-wave"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100" style="border: none; border-radius: 12px; background: linear-gradient(135deg, #FF8FB3 0%, #FFB6C1 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small mb-1">Lợi Nhuận</div>
                            <div class="h4 text-white mb-0" id="total-profit"><i class="fas fa-spinner fa-spin"></i></div>
                        </div>
                        <div class="text-white" style="font-size: 2.5rem; opacity: 0.5;"><i class="fas fa-chart-line"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100" style="border: none; border-radius: 12px; background: linear-gradient(135deg, #FF6B9D 0%, #FFA07A 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small mb-1">Tổng Đơn Hàng</div>
                            <div class="h4 text-white mb-0" id="total-orders"><i class="fas fa-spinner fa-spin"></i></div>
                        </div>
                        <div class="text-white" style="font-size: 2.5rem; opacity: 0.5;"><i class="fas fa-shopping-cart"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Secondary Stats -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100" style="border: none; border-radius: 12px;">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-3x mb-3" style="color: #FF6B9D;"></i>
                    <h3 class="mb-1" id="total-customers"><i class="fas fa-spinner fa-spin"></i></h3>
                    <p class="text-muted mb-0">Khách Hàng</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100" style="border: none; border-radius: 12px;">
                <div class="card-body text-center">
                    <i class="fas fa-paw fa-3x mb-3" style="color: #FF6B9D;"></i>
                    <h3 class="mb-1" id="total-pets"><i class="fas fa-spinner fa-spin"></i></h3>
                    <p class="text-muted mb-0">Thú Cưng</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100" style="border: none; border-radius: 12px;">
                <div class="card-body text-center">
                    <i class="fas fa-box fa-3x mb-3" style="color: #FF6B9D;"></i>
                    <h3 class="mb-1" id="total-products"><i class="fas fa-spinner fa-spin"></i></h3>
                    <p class="text-muted mb-0">Sản Phẩm</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100" style="border: none; border-radius: 12px;">
                <div class="card-body text-center">
                    <i class="fas fa-percentage fa-3x mb-3" style="color: #FF6B9D;"></i>
                    <h3 class="mb-1" id="profit-margin"><i class="fas fa-spinner fa-spin"></i></h3>
                    <p class="text-muted mb-0">Tỷ Lệ Lợi Nhuận</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row 1 -->
    <div class="row mb-4">
        <div class="col-xl-8 mb-4">
            <div class="card shadow-sm h-100" style="border: none; border-radius: 12px;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2" style="color: #FF6B9D;"></i>Doanh Thu & Chi Phí 12 Tháng</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueExpenseChart" height="80"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-4 mb-4">
            <div class="card shadow-sm h-100" style="border: none; border-radius: 12px;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2" style="color: #FF6B9D;"></i>Trạng Thái Đơn Hàng</h5>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="orderStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row 2 -->
    <div class="row mb-4">
        <div class="col-xl-4 mb-4">
            <div class="card shadow-sm h-100" style="border: none; border-radius: 12px;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2" style="color: #FF6B9D;"></i>Chi Phí Theo Loại</h5>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="expenseTypeChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-8 mb-4">
            <div class="card shadow-sm h-100" style="border: none; border-radius: 12px;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0"><i class="fas fa-star me-2" style="color: #FF6B9D;"></i>Top 5 Sản Phẩm Bán Chạy</h5>
                </div>
                <div class="card-body">
                    <canvas id="topProductsChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row 3 -->
    <div class="row mb-4">
        <div class="col-xl-6 mb-4">
            <div class="card shadow-sm h-100" style="border: none; border-radius: 12px;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2" style="color: #FF6B9D;"></i>Doanh Thu 7 Ngày Gần Nhất</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueByDayChart" height="80"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-6 mb-4">
            <div class="card shadow-sm h-100" style="border: none; border-radius: 12px;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0"><i class="fas fa-user-plus me-2" style="color: #FF6B9D;"></i>Khách Hàng Mới 12 Tháng</h5>
                </div>
                <div class="card-body">
                    <canvas id="newCustomersChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/api-utils.js') }}"></script>
<script src="{{ asset('js/admin-dashboard.js') }}"></script>
@endsection
