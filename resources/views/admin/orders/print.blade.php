<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hóa Đơn #{{ $order->DonHangID }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            /* Use a font stack with known Vietnamese support on Windows and modern systems */
            font-family: 'Segoe UI', Tahoma, 'Noto Sans', Roboto, Arial, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            padding: 20px;
        }

        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border: 1px solid #ddd;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #4CAF50;
        }

        .header h1 {
            color: #4CAF50;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            margin: 5px 0;
        }

        .invoice-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .invoice-info div {
            flex: 1;
        }

        .invoice-info h3 {
            font-size: 16px;
            margin-bottom: 10px;
            color: #4CAF50;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 5px;
        }

        .invoice-info p {
            margin: 5px 0;
        }

        .invoice-info strong {
            display: inline-block;
            width: 120px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        table thead {
            background-color: #4CAF50;
            color: white;
        }

        table th,
        table td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        table th {
            font-weight: bold;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tbody tr:hover {
            background-color: #f1f1f1;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .totals {
            float: right;
            width: 350px;
        }

        .totals table {
            margin-bottom: 10px;
        }

        .totals td {
            padding: 8px;
            border: none;
        }

        .totals .total-row {
            font-size: 20px;
            font-weight: bold;
            background-color: #4CAF50;
            color: white;
            padding: 15px 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .totals .total-row td {
            font-size: 20px;
            font-weight: bold;
        }

        .footer {
            clear: both;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #ddd;
            text-align: center;
        }

        .footer p {
            margin: 5px 0;
            color: #666;
        }

        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 60px;
        }

        .signature div {
            text-align: center;
            flex: 1;
        }

        .signature strong {
            display: block;
            margin-bottom: 80px;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 12px;
        }

        .status-1 {
            background-color: #FFC107;
            color: white;
        }

        .status-2 {
            background-color: #2196F3;
            color: white;
        }

        .status-3 {
            background-color: #4CAF50;
            color: white;
        }

        .status-4 {
            background-color: #F44336;
            color: white;
        }

        @media print {
            body {
                padding: 0;
            }

            .invoice-container {
                border: none;
                padding: 20px;
            }

            .no-print {
                display: none;
            }
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .print-button:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>
    <button class="print-button no-print" onclick="window.print()">
        <i class="fas fa-print"></i> In Hóa Đơn
    </button>

    <div class="invoice-container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-paw"></i> PET SHOP</h1>
            <p><strong>Địa chỉ:</strong> 140 Lê Trọng Tấn, Phường Tây Thạnh, TP.HCM</p>
            <p><strong>Điện thoại:</strong> (84)1234-5678 | <strong>Email:</strong> info@petshop.com</p>
        </div>

        <!-- Invoice Info -->
        <div class="invoice-info">
            <div>
                <h3>Thông Tin Đơn Hàng</h3>
                <p><strong>Mã đơn hàng:</strong> #{{ $order->DonHangID }}</p>
                <p><strong>Ngày đặt:</strong> {{ \Carbon\Carbon::parse($order->NgayDat)->format('d/m/Y H:i') }}</p>
                <p>
                    <strong>Trạng thái:</strong>
                    @php
                    $statusText = $order->TrangThaiText ?? $order->TrangThaiDonHang;
                    @endphp
                    @if($statusText === 'Chờ xác nhận')
                    <span class="status-badge status-1">Chờ xác nhận</span>
                    @elseif($statusText === 'Đang xử lý')
                    <span class="status-badge status-2">Đang xử lý</span>
                    @elseif($statusText === 'Đã giao')
                    <span class="status-badge status-2">Đã giao</span>
                    @elseif($statusText === 'Hoàn thành')
                    <span class="status-badge status-3">Hoàn thành</span>
                    @elseif($statusText === 'Đã hủy')
                    <span class="status-badge status-4">Đã hủy</span>
                    @else
                    <span class="status-badge status-4">{{ $statusText }}</span>
                    @endif
                </p>
            </div>

            <div>
                <h3>Thông Tin Khách Hàng</h3>
                <p><strong>Họ tên:</strong> {{ $order->khachhang->HoTen ?? 'N/A' }}</p>
                @if($order->khachhang && $order->khachhang->taikhoan)
                <p><strong>Điện thoại:</strong> {{ $order->khachhang->taikhoan->SoDienThoai ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ $order->khachhang->taikhoan->Email ?? 'N/A' }}</p>
                @endif
                <p><strong>Địa chỉ:</strong> {{ $order->DiaChiGiaoHang ?? 'N/A' }}</p>
            </div>
        </div>

        <!-- Order Items Table -->
        <h3 style="margin-bottom: 15px; color: #4CAF50;">Chi Tiết Đơn Hàng</h3>
        @php $calculatedSubtotal = 0; @endphp
        <table>
            <thead>
                <tr>
                    <th class="text-center" width="5%">STT</th>
                    <th width="35%">Sản phẩm / Dịch vụ</th>
                    <th class="text-center" width="10%">Số lượng</th>
                    <th class="text-right" width="15%">Giá gốc</th>
                    <th class="text-right" width="15%">Giá sau khi giảm</th>
                    <th class="text-right" width="20%">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->chitietdonhang as $index => $item)
                @php
                // `GiaBan` in DB is stored as the unit price AFTER discount.
                // `GiamGia` is stored as the absolute discount amount per unit.
                $unitAfterDiscount = $item->GiaBan ?? 0;
                $discount = $item->GiamGia ?? 0;
                // Reconstruct original price from discounted unit + discount
                $original = $unitAfterDiscount + $discount;
                $discountedUnit = max(0, $unitAfterDiscount);
                $lineTotal = $discountedUnit * ($item->SoLuong ?? 0);
                $calculatedSubtotal += $lineTotal;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->sanpham->Ten ?? 'N/A' }}</td>
                    <td class="text-center">{{ $item->SoLuong }}</td>
                    <td class="text-right">{{ number_format($original, 0, ',', '.') }} ₫</td>
                    <td class="text-right">{{ number_format($discountedUnit, 0, ',', '.') }} ₫</td>
                    <td class="text-right">{{ number_format($lineTotal, 0, ',', '.') }} ₫</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals">
            <table>
                <tr>
                    <td><strong>Tạm tính:</strong></td>
                    <td class="text-right">{{ number_format($calculatedSubtotal, 0, ',', '.') }} ₫</td>
                </tr>
                @if(($order->PhiVanChuyen ?? 0) > 0)
                <tr>
                    <td><strong>Phí vận chuyển:</strong></td>
                    <td class="text-right">{{ number_format($order->PhiVanChuyen, 0, ',', '.') }} ₫</td>
                </tr>
                @endif
                <tr class="total-row">
                    <td><strong>TỔNG CỘNG:</strong></td>
                    <td class="text-right"><strong>{{ number_format($calculatedSubtotal + ($order->PhiVanChuyen ?? 0), 0, ',', '.') }} ₫</strong></td>
                </tr>
            </table>
        </div>

        <div style="clear: both;"></div>

        <!-- Payment Info -->
        @if($order->thanhtoan)
        <div style="margin-top: 30px; padding: 15px; background-color: #f9f9f9; border-left: 4px solid #4CAF50;">
            <h4 style="margin-bottom: 10px; color: #4CAF50;">Thông Tin Thanh Toán</h4>
            <p><strong>Phương thức:</strong> {{ $order->thanhtoan->PhuongThucThanhToan ?? 'Chưa thanh toán' }}</p>
            <p><strong>Trạng thái:</strong>
                @if($order->thanhtoan->TrangThaiThanhToan == 1)
                <span style="color: #4CAF50; font-weight: bold;"><i class="fas fa-check-circle"></i> Đã thanh toán</span>
                @else
                <span style="color: #F44336; font-weight: bold;"><i class="fas fa-times-circle"></i> Chưa thanh toán</span>
                @endif
            </p>
            @if($order->thanhtoan->NgayThanhToan)
            <p><strong>Ngày thanh toán:</strong> {{ \Carbon\Carbon::parse($order->thanhtoan->NgayThanhToan)->format('d/m/Y H:i') }}</p>
            @endif
        </div>
        @endif

        <!-- Signature -->
        <div class="signature">
            <div>
                <strong>Khách hàng</strong>
                <p>(Ký và ghi rõ họ tên)</p>
                <br>
                <p>{{ $order->khachhang->HoTen ?? '..............................' }}</p>
            </div>
            <div>
                <strong>Người lập phiếu</strong>
                <p>(Ký và ghi rõ họ tên)</p>
                <br>
                <p>{{ $order->nhanvienxuly->HoTen ?? '..............................' }}</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Cảm ơn quý khách đã sử dụng dịch vụ của chúng tôi!</strong></p>
            <p>Mọi thắc mắc xin vui lòng liên hệ: (84)1234-5678 hoặc info@petshop.com</p>
            <p style="font-size: 12px; color: #999; margin-top: 10px;">
                Hóa đơn được in lúc: {{ now()->format('d/m/Y H:i:s') }}
            </p>
        </div>
    </div>

    <script>
        // Auto print when page loads (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>

</html>