<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bệnh Án #{{ $benhan->BenhAnID }} - {{ $benhan->thucung->TenThuCung }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media print {
            @page {
                size: A4;
                margin: 15mm;
            }
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
            .page-break {
                page-break-before: always;
            }
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #333;
            max-width: 210mm;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #667eea;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #667eea;
            margin: 0 0 10px;
            font-size: 28pt;
        }

        .header .clinic-info {
            font-size: 11pt;
            color: #666;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            background: #667eea;
            color: white;
            padding: 10px 15px;
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .info-item {
            padding: 10px;
            background: #f8f9fa;
            border-left: 4px solid #667eea;
        }

        .info-item strong {
            display: block;
            color: #667eea;
            margin-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th {
            background: #667eea;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }

        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        table tr:last-child td {
            border-bottom: none;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 10pt;
            font-weight: bold;
        }

        .badge-success { background: #28a745; color: white; }
        .badge-warning { background: #ffc107; color: #000; }
        .badge-danger { background: #dc3545; color: white; }
        .badge-info { background: #17a2b8; color: white; }
        .badge-secondary { background: #6c757d; color: white; }
        .badge-dark { background: #343a40; color: white; }

        .text-block {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10pt;
            color: #666;
            border-top: 2px solid #ddd;
            padding-top: 20px;
        }

        .signature-area {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 50px;
        }

        .signature-box {
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #333;
            margin-top: 60px;
            padding-top: 10px;
            font-weight: bold;
        }

        .print-button {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 14pt;
            border-radius: 5px;
            cursor: pointer;
            margin: 20px auto;
            display: block;
        }

        .print-button:hover {
            background: #5568d3;
        }
    </style>
</head>
<body>
    <button onclick="window.print()" class="print-button no-print">
        <i class="fas fa-print"></i> In Bệnh Án
    </button>

    <!-- Header -->
    <div class="header">
        <h1><i class="fas fa-hospital"></i> BỆNH ÁN THÚ CƯNG</h1>
        <div class="clinic-info">
            <strong>PET SHOP CLINIC</strong><br>
            Địa chỉ: 140 Lê Trọng Tấn, Phường Tây Thạnh, TP. HCM<br>
            Điện thoại: (84)1234-5678 | Email: info@petshop.com
        </div>
    </div>

    <!-- Thông Tin Bệnh Án -->
    <div class="section">
        <div class="section-title"><i class="fas fa-clipboard-list"></i> THÔNG TIN BỆNH ÁN</div>
        <div class="info-grid">
            <div class="info-item">
                <strong>Mã Bệnh Án</strong>
                #{{ $benhan->BenhAnID }}
            </div>
            <div class="info-item">
                <strong>Ngày Khám</strong>
                {{ \Carbon\Carbon::parse($benhan->NgayKham)->format('d/m/Y') }}
            </div>
            <div class="info-item">
                <strong>Bác Sĩ Điều Trị</strong>
                {{ $benhan->nhanvien->HoTen ?? 'Chưa phân công' }}
            </div>
            <div class="info-item">
                <strong>Trạng Thái</strong>
                @php
                    $statusColors = [
                        'Đang điều trị' => 'warning',
                        'Đã khỏi' => 'success',
                        'Cần theo dõi' => 'info',
                        'Tái khám' => 'danger'
                    ];
                    $color = $statusColors[$benhan->TrangThai] ?? 'secondary';
                @endphp
                <span class="badge badge-{{ $color }}">{{ $benhan->TrangThai }}</span>
            </div>
        </div>
    </div>

    <!-- Thông Tin Thú Cưng -->
    <div class="section">
        <div class="section-title"><i class="fas fa-paw"></i> THÔNG TIN THÚ CƯNG</div>
        <div class="info-grid">
            <div class="info-item">
                <strong>Tên Thú Cưng</strong>
                {{ $benhan->thucung->TenThuCung }}
            </div>
            <div class="info-item">
                <strong>Giống Loài</strong>
                {{ $benhan->thucung->giongloai->TenGiongLoai ?? 'N/A' }}
            </div>
            <div class="info-item">
                <strong>Ngày Sinh</strong>
                {{ $benhan->thucung->NgaySinh ? \Carbon\Carbon::parse($benhan->thucung->NgaySinh)->format('d/m/Y') : 'N/A' }}
            </div>
            <div class="info-item">
                <strong>Cân Nặng</strong>
                @if($benhan->thucung->CanNang)
                    {{ number_format($benhan->thucung->CanNang, 1) }} kg
                @else
                    Chưa cập nhật
                @endif
            </div>
        </div>
        
        <div class="info-item" style="grid-column: 1 / -1;">
            <strong>Chủ Nhân</strong>
            {{ $benhan->thucung->khachhang->HoTen ?? 'N/A' }}
            @if($benhan->thucung->khachhang && $benhan->thucung->khachhang->taikhoan)
                - SĐT: {{ $benhan->thucung->khachhang->taikhoan->SoDienThoai ?? 'N/A' }}
                - Email: {{ $benhan->thucung->khachhang->taikhoan->Email ?? 'N/A' }}
            @endif
        </div>
    </div>

    <!-- Triệu Chứng -->
    @if($benhan->TrieuChung)
    <div class="section">
        <div class="section-title"><i class="fas fa-stethoscope"></i> TRIỆU CHỨNG</div>
        <div class="text-block">
            {{ $benhan->TrieuChung }}
        </div>
    </div>
    @endif

    <!-- Chuẩn Đoán Sơ Bộ -->
    @if($benhan->ChanDoanSoBo)
    <div class="section">
        <div class="section-title"><i class="fas fa-notes-medical"></i> CHUẨN ĐOÁN SƠ BỘ</div>
        <div class="text-block">
            {{ $benhan->ChanDoanSoBo }}
        </div>
    </div>
    @endif

    <!-- Chuẩn Đoán Chi Tiết -->
    @if($benhan->chuandoan->isNotEmpty())
    <div class="section">
        <div class="section-title"><i class="fas fa-microscope"></i> CHUẨN ĐOÁN CHI TIẾT</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 15%;">Ngày</th>
                    <th style="width: 25%;">Tên Bệnh</th>
                    <th style="width: 15%;">Mức Độ</th>
                    <th style="width: 45%;">Mô Tả</th>
                </tr>
            </thead>
            <tbody>
                @foreach($benhan->chuandoan as $cd)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($cd->NgayChuanDoan)->format('d/m/Y') }}</td>
                    <td><strong>{{ $cd->TenBenh }}</strong></td>
                    <td>
                        @php
                            $severityColors = [
                                'Nhẹ' => 'info',
                                'Trung bình' => 'warning',
                                'Nặng' => 'danger',
                                'Nguy kịch' => 'dark'
                            ];
                            $color = $severityColors[$cd->MucDoNghiemTrong] ?? 'secondary';
                        @endphp
                        <span class="badge badge-{{ $color }}">{{ $cd->MucDoNghiemTrong }}</span>
                    </td>
                    <td>{{ $cd->MoTa }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Đơn Thuốc -->
    @if($benhan->donthuoc->isNotEmpty())
    <div class="section">
        <div class="section-title"><i class="fas fa-pills"></i> ĐƠN THUỐC</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 25%;">Tên Thuốc</th>
                    <th style="width: 20%;">Liều Lượng</th>
                    <th style="width: 10%;">Số Lượng</th>
                    <th style="width: 25%;">Cách Dùng</th>
                    <th style="width: 20%;">Ghi Chú</th>
                </tr>
            </thead>
            <tbody>
                @foreach($benhan->donthuoc as $dt)
                <tr>
                    <td><strong>{{ $dt->TenThuoc }}</strong></td>
                    <td>{{ $dt->LieuLuong }}</td>
                    <td>{{ $dt->SoLuong }}</td>
                    <td>{{ $dt->CachDung }}</td>
                    <td>{{ $dt->GhiChu }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Kết Quả Xét Nghiệm -->
    @if($benhan->ketquaxetnghiem->isNotEmpty())
    <div class="section page-break">
        <div class="section-title"><i class="fas fa-flask"></i> KẾT QUẢ XÉT NGHIỆM</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 15%;">Ngày XN</th>
                    <th style="width: 30%;">Loại Xét Nghiệm</th>
                    <th style="width: 55%;">Kết Quả</th>
                </tr>
            </thead>
            <tbody>
                @foreach($benhan->ketquaxetnghiem as $kq)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($kq->NgayXetNghiem)->format('d/m/Y') }}</td>
                    <td><strong>{{ $kq->LoaiXetNghiem }}</strong></td>
                    <td>{{ $kq->KetQua }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Lịch Tái Khám -->
    @if($benhan->lichtaikham->isNotEmpty())
    <div class="section">
        <div class="section-title"><i class="fas fa-calendar-check"></i> LỊCH TÁI KHÁM</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 20%;">Ngày Hẹn</th>
                    <th style="width: 40%;">Lý Do</th>
                    <th style="width: 15%;">Trạng Thái</th>
                    <th style="width: 25%;">Ghi Chú</th>
                </tr>
            </thead>
            <tbody>
                @foreach($benhan->lichtaikham as $ltk)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($ltk->NgayHen)->format('d/m/Y H:i') }}</td>
                    <td>{{ $ltk->LyDoTaiKham }}</td>
                    <td>
                        @php
                            $followUpColors = [
                                'Chờ xác nhận' => 'secondary',
                                'Đã xác nhận' => 'info',
                                'Hoàn thành' => 'success',
                                'Đã hủy' => 'danger'
                            ];
                            $color = $followUpColors[$ltk->TrangThai] ?? 'secondary';
                        @endphp
                        <span class="badge badge-{{ $color }}">{{ $ltk->TrangThai }}</span>
                    </td>
                    <td>{{ $ltk->GhiChu }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Ghi Chú -->
    @if($benhan->GhiChu)
    <div class="section">
        <div class="section-title"><i class="fas fa-sticky-note"></i> GHI CHÚ KHÁC</div>
        <div class="text-block">
            {{ $benhan->GhiChu }}
        </div>
    </div>
    @endif

    <!-- Chữ Ký -->
    <div class="signature-area">
        <div class="signature-box">
            <strong>Chủ Thú Cưng</strong>
            <div class="signature-line">
                {{ $benhan->thucung->khachhang->HoTen ?? '..............................' }}
            </div>
        </div>
        <div class="signature-box">
            <strong>Bác Sĩ Điều Trị</strong>
            <div class="signature-line">
                {{ $benhan->nhanvien->HoTen ?? '..............................' }}
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p><strong>PET SHOP CLINIC</strong> - Chăm sóc sức khỏe thú cưng chuyên nghiệp</p>
        <p>Bệnh án được in lúc: {{ \Carbon\Carbon::now()->format('H:i d/m/Y') }}</p>
    </div>
</body>
</html>
