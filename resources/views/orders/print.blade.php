<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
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
            /* Use a font stack with common system fonts that include Vietnamese glyphs */
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans', sans-serif;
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
            border-bottom: 3px solid #43e97b;
        }

        .header h1 {
            color: #43e97b;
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
            color: #43e97b;
            border-bottom: 2px solid #43e97b;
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
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
        }

        table th, table td {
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
            font-size: 18px;
            font-weight: bold;
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
            /* ensure total row uses the page font (and inherits the Vietnamese-capable stack) */
            font-family: inherit;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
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
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(67, 233, 123, 0.3);
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .print-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(67, 233, 123, 0.4);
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
                        $status = $order->TrangThaiDonHang ?? '';
                        $badgeClass = 'status-1';
                        $label = $status;
                        if ($status === 'Chờ xác nhận') {
                            $badgeClass = 'status-1';
                        } elseif ($status === 'Đang xử lý') {
                            $badgeClass = 'status-2';
                        } elseif ($status === 'Đã giao' || $status === 'Hoàn thành') {
                            $badgeClass = 'status-3';
                        } elseif ($status === 'Đã hủy') {
                            $badgeClass = 'status-4';
                        }
                    @endphp
                    <span class="status-badge {{ $badgeClass }}">{{ $label }}</span>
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
                @if($order->GhiChuKhachHang)
                    <p><strong>Ghi chú khách hàng:</strong> {{ $order->GhiChuKhachHang }}</p>
                @endif
            </div>
        </div>

        <!-- Order Items Table -->
        <h3 style="margin-bottom: 15px; color: #43e97b;">Chi Tiết Đơn Hàng</h3>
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
                        // `GiaBan` is stored as unit price AFTER discount; `GiamGia` is absolute
                        // discount amount per unit. Reconstruct original price so we display
                        // correct 'Giá gốc' and avoid double-discounting in the template.
                        $unitAfterDiscount = $item->GiaBan ?? 0;
                        $discount = $item->GiamGia ?? 0; // absolute discount per unit
                        $original = $unitAfterDiscount + $discount;
                        $discountedUnit = max(0, $unitAfterDiscount);
                        $lineTotal = $discountedUnit * ($item->SoLuong ?? 0);
                    @endphp
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item->product->Ten ?? $item->sanpham->Ten ?? 'N/A' }}</td>
                        <td class="text-center">{{ $item->SoLuong }}</td>
                        <td class="text-right">{{ number_format($original, 0, ',', '.') }} ₫</td>
                        <td class="text-right">{{ number_format($discountedUnit, 0, ',', '.') }} ₫</td>
                        <td class="text-right">{{ number_format($lineTotal, 0, ',', '.') }} ₫</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        @php
            // Compute subtotal from line items to ensure totals match displayed line totals
            $calculatedSubtotal = 0;
            if (!empty($order->chitietdonhang)) {
                foreach ($order->chitietdonhang as $item) {
                    $unitAfterDiscount = $item->GiaBan ?? 0;
                    $discount = $item->GiamGia ?? 0;
                    $discountedUnit = max(0, $unitAfterDiscount);
                    $quantity = $item->SoLuong ?? 0;
                    $calculatedSubtotal += $discountedUnit * $quantity;
                }
            }
        @endphp
        <div class="totals">
            <table>
                <tr>
                    <td><strong>Tạm tính:</strong></td>
                    <td class="text-right">{{ number_format($calculatedSubtotal, 0, ',', '.') }} ₫</td>
                </tr>
                @if(isset($order->PhiVanChuyen) && $order->PhiVanChuyen > 0)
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
        <div style="margin-top: 30px; padding: 15px; background: linear-gradient(135deg, rgba(67, 233, 123, 0.1) 0%, rgba(56, 249, 215, 0.1) 100%); border-left: 4px solid #43e97b; border-radius: 8px;">
            <h4 style="margin-bottom: 10px; color: #43e97b;">Thông Tin Thanh Toán</h4>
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
                Hóa đơn được in lúc: {{ \Carbon\Carbon::now('Asia/Ho_Chi_Minh')->format('d/m/Y H:i:s') }}
            </p>
        </div>
    </div>

    <script>
        // Auto print when page loads (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
