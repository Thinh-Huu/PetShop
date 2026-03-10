@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary mb-3">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Đơn hàng #{{ $order->DonHangID }}</h4>
            <span class="badge bg-info">
                {{ date('d/m/Y H:i', strtotime($order->NgayDat)) }}
            </span>
        </div>

        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Thông tin khách hàng</h5>
                    <p class="mb-1"><strong>Họ tên:</strong> {{ $order->khachhang->HoTen ?? '—' }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $order->khachhang->taikhoan->Email ?? '—' }}</p>
                    <p class="mb-1"><strong>Số điện thoại:</strong> {{ $order->khachhang->SoDienThoai ?? '—' }}</p>
                    <p><strong>Địa chỉ giao hàng:</strong> {{ $order->DiaChiGiaoHang }}</p>
                </div>
                <div class="col-md-6">
                    @php
                        $nhanVienXuLy = $order->nhanvienxuly;
                    @endphp
                    <h5>Người lập phiếu</h5>
                    @if($order->NhanVienXuLyID && $nhanVienXuLy)
                        <p class="mb-1"><strong>Họ tên:</strong> {{ $nhanVienXuLy->HoTen ?? '—' }}</p>
                        <p class="mb-1"><strong>Email:</strong> {{ $nhanVienXuLy->taikhoan->Email ?? '—' }}</p>
                        <p class="mb-2"><strong>Số điện thoại:</strong> {{ $nhanVienXuLy->taikhoan->SoDienThoai ?? '—' }}</p>
                    @elseif($order->NhanVienXuLyID)
                        <p class="mb-1 text-muted">Không tìm thấy thông tin nhân viên (ID: {{ $order->NhanVienXuLyID }})</p>
                    @else
                        <p class="mb-1 text-muted">Chưa có thông tin người lập phiếu</p>
                    @endif
                    <h5>Trạng thái đơn hàng</h5>
                    <form action="{{ route('admin.orders.update', $order->DonHangID) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <select name="TrangThaiDonHang" class="form-select w-auto d-inline-block">
                            @php
                                $currentStatus = $order->TrangThaiDonHang;
                                // Map numeric to text for comparison
                                $statusMap = [
                                    1 => 'Chờ xác nhận',
                                    2 => 'Đang xử lý',
                                    3 => 'Hoàn thành',
                                    4 => 'Đã hủy',
                                    'Chờ xác nhận' => 'Chờ xác nhận',
                                    'Đang xử lý' => 'Đang xử lý',
                                    'Hoàn thành' => 'Hoàn thành',
                                    'Đã hủy' => 'Đã hủy'
                                ];
                                $currentStatusText = is_numeric($currentStatus) ? ($statusMap[$currentStatus] ?? $currentStatus) : ($currentStatus ?? 'Chờ xác nhận');
                            @endphp
                            <option value="Chờ xác nhận" {{ $currentStatusText == 'Chờ xác nhận' ? 'selected' : '' }}>Chờ xác nhận</option>
                            <option value="Đang xử lý" {{ $currentStatusText == 'Đang xử lý' ? 'selected' : '' }}>Đang xử lý</option>
                            <option value="Đã giao" {{ $currentStatusText == 'Đã giao' ? 'selected' : '' }}>Đã giao</option>
                            <option value="Hoàn thành" {{ $currentStatusText == 'Hoàn thành' ? 'selected' : '' }}>Hoàn thành</option>
                            <option value="Đã hủy" {{ $currentStatusText == 'Đã hủy' ? 'selected' : '' }}>Đã hủy</option>
                        </select>
                        <button type="submit" class="btn btn-primary ms-2">Cập nhật</button>
                    </form>
                </div>
            </div>

            <h5>Chi tiết đơn hàng</h5>
            <table class="table table-bordered align-middle mt-3">
                <thead>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th>Giá bán</th>
                        <th>Số lượng</th>
                        <th>Giảm giá</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->chitietdonhang as $item)
                        <tr>
                            <td>{{ $item->sanpham->Ten ?? '—' }}</td>
                            <td>{{ number_format($item->GiaBan, 0, ',', '.') }}đ</td>
                            <td>{{ $item->SoLuong }}</td>
                            <td>{{ number_format($item->GiamGia, 0, ',', '.') }}đ</td>
                            <td>{{ number_format(($item->GiaBan - $item->GiamGia) * $item->SoLuong, 0, ',', '.') }}đ</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="4" class="text-end">Tổng tiền</td>
                        <td>{{ number_format($order->TongTien, 0, ',', '.') }}đ</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection