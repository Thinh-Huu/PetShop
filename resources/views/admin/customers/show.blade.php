@extends('layouts.admin')

@section('title', 'Chi Tiết Khách Hàng')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">
                <i class="fas fa-user-circle text-primary"></i>
                Chi Tiết Khách Hàng
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.customers.index') }}">Khách hàng</a></li>
                    <li class="breadcrumb-item active">{{ $customer->HoTen }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <div class="row">
        <!-- Left Column: Customer Info -->
        <div class="col-lg-4">
            <!-- Customer Profile Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user"></i> Thông Tin Cá Nhân</h5>
                </div>
                <div class="card-body text-center">
                    <div class="customer-avatar mb-3">
                        @if($customer->AnhDaiDienURL || ($customer->taikhoan && $customer->taikhoan->AnhDaiDienURL))
                            <img src="{{ asset($customer->AnhDaiDienURL ?? $customer->taikhoan->AnhDaiDienURL) }}" 
                                 alt="avatar" 
                                 style="width:100%;height:100%;object-fit:cover;border-radius:50%;"
                                 onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div style="display:none;width:100%;height:100%;align-items:center;justify-content:center;background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);color:white;font-weight:bold;font-size:2.5rem;">
                                {{ strtoupper(substr($customer->HoTen, 0, 1)) }}
                            </div>
                        @else
                            <div style="width:100%;height:100%;align-items:center;justify-content:center;background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);color:white;font-weight:bold;font-size:2.5rem;display:flex;">
                                {{ strtoupper(substr($customer->HoTen, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <h4 class="mb-2">{{ $customer->HoTen }}</h4>
                    <p class="text-muted mb-4">Mã KH: #{{ $customer->KhachHangID }}</p>

                    <ul class="list-unstyled text-start">
                        <li class="mb-3">
                            <i class="fas fa-envelope text-primary me-2"></i>
                            <strong>Email:</strong><br>
                            <span class="ms-4">{{ $customer->Email ?? 'Chưa cập nhật' }}</span>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-phone text-primary me-2"></i>
                            <strong>Số điện thoại:</strong><br>
                            <span class="ms-4">{{ $customer->SoDienThoai ?? 'Chưa cập nhật' }}</span>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-map-marker-alt text-primary me-2"></i>
                            <strong>Địa chỉ:</strong><br>
                            <span class="ms-4">{{ $customer->DiaChi ?? 'Chưa cập nhật' }}</span>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-birthday-cake text-primary me-2"></i>
                            <strong>Ngày sinh:</strong><br>
                            <span class="ms-4">{{ $customer->NgaySinh ? \Carbon\Carbon::parse($customer->NgaySinh)->format('d/m/Y') : 'Chưa cập nhật' }}</span>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-calendar-plus text-primary me-2"></i>
                            <strong>Ngày đăng ký:</strong><br>
                            <span class="ms-4">{{ $customer->created_at ? $customer->created_at->format('d/m/Y') : 'N/A' }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Statistics Card -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line"></i> Thống Kê</h5>
                </div>
                <div class="card-body">
                    <div class="stat-item">
                        <div class="stat-icon bg-primary">
                            <i class="fas fa-paw"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ $customer->thucungs->count() }}</h3>
                            <p>Thú cưng</p>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon bg-warning">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ $customer->donhangs->count() }}</h3>
                            <p>Đơn hàng</p>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon bg-success">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ number_format($customer->donhangs->sum('TongTien'), 0, ',', '.') }}đ</h3>
                            <p>Tổng chi tiêu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Pets & Orders -->
        <div class="col-lg-8">
            <!-- Pets List -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-paw"></i> Danh Sách Thú Cưng ({{ $customer->thucungs->count() }})</h5>
                    <a href="{{ route('admin.pets.create') }}?customer_id={{ $customer->KhachHangID }}" class="btn btn-light btn-sm">
                        <i class="fas fa-plus"></i> Thêm thú cưng
                    </a>
                </div>
                <div class="card-body">
                    @if($customer->thucungs->isEmpty())
                        <p class="text-muted text-center mb-0">Chưa có thú cưng nào</p>
                    @else
                        <div class="row">
                            @foreach($customer->thucungs as $pet)
                                <div class="col-md-6 mb-3">
                                    <div class="pet-card">
                                        <div class="pet-header">
                                            <div style="width:50px;height:50px;border-radius:8px;overflow:hidden;flex-shrink:0;">
                                                @if($pet->AnhDaiDienURL)
                                                    <img src="{{ asset($pet->AnhDaiDienURL) }}" 
                                                         alt="{{ $pet->TenThuCung }}" 
                                                         style="width:100%;height:100%;object-fit:cover;"
                                                         onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                    <div style="display:none;width:100%;height:100%;background:#f0f0f0;align-items:center;justify-content:center;">
                                                        <i class="fas fa-paw" style="color:#FF6B9D;font-size:24px;"></i>
                                                    </div>
                                                @else
                                                    <div style="width:100%;height:100%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;">
                                                        <i class="fas fa-paw" style="color:#FF6B9D;font-size:24px;"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $pet->TenThuCung }}</h6>
                                                <small class="text-muted">{{ $pet->giongloai->TenGiongLoai }}</small>
                                            </div>
                                        </div>
                                        <div class="pet-body">
                                            <small>
                                                <i class="fas fa-birthday-cake text-muted"></i>
                                                {{ $pet->NgaySinh ? \Carbon\Carbon::parse($pet->NgaySinh)->format('d/m/Y') : 'N/A' }}
                                            </small>
                                            @if($pet->NgaySinh)
                                                <small class="ms-2">
                                                    @php
                                                        $age = \Carbon\Carbon::parse($pet->NgaySinh)->diff(\Carbon\Carbon::now());
                                                        if ($age->y > 0) {
                                                            echo '(' . $age->y . ' tuổi)';
                                                        } elseif ($age->m > 0) {
                                                            echo '(' . $age->m . ' tháng)';
                                                        } else {
                                                            echo '(' . $age->d . ' ngày)';
                                                        }
                                                    @endphp
                                                </small>
                                            @endif
                                        </div>
                                        <div class="pet-footer">
                                            <a href="{{ route('admin.pets.show', $pet->ThuCungID) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i> Xem
                                            </a>
                                            <a href="{{ route('admin.medical-records.create', ['thucung_id' => $pet->ThuCungID]) }}" class="btn btn-sm btn-success">
                                                <i class="fas fa-file-medical"></i> Bệnh án
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Order History -->
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Lịch Sử Mua Hàng ({{ $customer->donhangs->count() }})</h5>
                </div>
                <div class="card-body">
                    @if($customer->donhangs->isEmpty())
                        <p class="text-muted text-center mb-0">Chưa có đơn hàng nào</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Mã ĐH</th>
                                        <th>Ngày Đặt</th>
                                        <th>Sản Phẩm</th>
                                        <th>Tổng Tiền</th>
                                        <th>Trạng Thái</th>
                                        <th>Hành Động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($customer->donhangs->sortByDesc('NgayDat') as $order)
                                        <tr>
                                            <td><strong>#{{ $order->DonHangID }}</strong></td>
                                            <td>{{ \Carbon\Carbon::parse($order->NgayDat)->format('d/m/Y H:i') }}</td>
                                            <td>
                                                @if($order->chitiet && $order->chitiet->count() > 0)
                                                    {{ $order->chitiet->count() }} sản phẩm
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td><strong>{{ number_format($order->TongTien, 0, ',', '.') }}đ</strong></td>
                                            <td>
                                                @php
                                                    $statusColors = [
                                                        'Chờ xử lý' => 'warning',
                                                        'Đang xử lý' => 'info',
                                                        'Hoàn thành' => 'success',
                                                        'Đã hủy' => 'danger'
                                                    ];
                                                    $color = $statusColors[$order->TrangThai] ?? 'secondary';
                                                @endphp
                                                <span class="badge bg-{{ $color }}">{{ $order->TrangThai }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.orders.show', $order->DonHangID) }}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Order Summary -->
                        <div class="alert alert-light mt-3">
                            <div class="row text-center">
                                <div class="col-md-4">
                                    <strong>Tổng đơn hàng:</strong><br>
                                    <span class="text-primary">{{ $customer->donhangs->count() }}</span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Tổng chi tiêu:</strong><br>
                                    <span class="text-success">{{ number_format($customer->donhangs->sum('TongTien'), 0, ',', '.') }}đ</span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Giá trị TB/đơn:</strong><br>
                                    <span class="text-info">
                                        {{ $customer->donhangs->count() > 0 ? number_format($customer->donhangs->avg('TongTien'), 0, ',', '.') : 0 }}đ
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    box-shadow: 0 0 15px rgba(0,0,0,0.05);
    margin-bottom: 1.5rem;
}

.customer-avatar {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    color: white;
    font-weight: bold;
    margin: 0 auto;
}

.stat-item {
    display: flex;
    align-items: center;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 10px;
    margin-bottom: 15px;
}

.stat-item:last-child {
    margin-bottom: 0;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    color: white;
    font-size: 1.5rem;
}

.stat-content h3 {
    margin: 0;
    font-size: 1.75rem;
    font-weight: bold;
    color: #333;
}

.stat-content p {
    margin: 0;
    color: #666;
    font-size: 0.9rem;
}

.pet-card {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.pet-card:hover {
    border-color: #667eea;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
}

.pet-header {
    padding: 15px;
    background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
    display: flex;
    align-items: center;
    gap: 10px;
}

.pet-body {
    padding: 10px 15px;
    background: white;
}

.pet-footer {
    padding: 10px 15px;
    background: #f8f9fa;
    display: flex;
    gap: 10px;
}

.table th {
    background: #f8f9fa;
    font-weight: 600;
    font-size: 0.875rem;
}
</style>
@endsection
