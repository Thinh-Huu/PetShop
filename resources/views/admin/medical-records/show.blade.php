@extends('layouts.admin')

@section('title', 'Chi Tiết Bệnh Án')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">
                <i class="fas fa-file-medical-alt text-primary"></i>
                Bệnh Án #{{ $benhan->BenhAnID }}
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.medical-records.index') }}">Hồ sơ sức khỏe</a></li>
                    <li class="breadcrumb-item active">Chi tiết #{{ $benhan->BenhAnID }}</li>
                </ol>
            </nav>
        </div>
            <div class="btn-group">
            <a href="{{ route('admin.medical-records.edit', $benhan->BenhAnID) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Chỉnh sửa
            </a>
            <a href="{{ route('admin.medical-records.print', $benhan->BenhAnID) }}" class="btn btn-secondary" target="_blank">
                <i class="fas fa-print"></i> In
            </a>
            <button type="button" id="delete-record-btn" class="btn btn-danger">
                <i class="fas fa-trash"></i> Xóa
            </button>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Thông Tin Bệnh Án -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Thông Tin Bệnh Án</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong><i class="fas fa-calendar"></i> Ngày Khám:</strong><br>
                            <span class="ms-4">{{ \Carbon\Carbon::parse($benhan->NgayKham)->format('d/m/Y') }}</span>
                        </div>
                        <div class="col-md-6">
                            <strong><i class="fas fa-user-md"></i> Bác Sĩ Điều Trị:</strong><br>
                            <span class="ms-4">{{ $benhan->nhanvien->HoTen ?? 'Chưa phân công' }}</span>
                        </div>
                    </div>
                    
                    @if($benhan->TrieuChung)
                    <div class="mb-3">
                        <strong><i class="fas fa-stethoscope"></i> Triệu Chứng:</strong>
                        <div class="alert alert-light mt-2">{{ $benhan->TrieuChung }}</div>
                    </div>
                    @endif

                    @if($benhan->ChanDoanSoBo)
                    <div class="mb-3">
                        <strong><i class="fas fa-notes-medical"></i> Chuẩn Đoán Sơ Bộ:</strong>
                        <div class="alert alert-light mt-2">{{ $benhan->ChanDoanSoBo }}</div>
                    </div>
                    @endif

                    @if($benhan->GhiChu)
                    <div class="mb-3">
                        <strong><i class="fas fa-sticky-note"></i> Ghi Chú:</strong>
                        <div class="alert alert-light mt-2">{{ $benhan->GhiChu }}</div>
                    </div>
                    @endif

                    <div class="mb-0">
                        <strong><i class="fas fa-flag"></i> Trạng Thái:</strong>
                        @php
                            $statusColors = [
                                'Đang điều trị' => 'warning',
                                'Đã khỏi' => 'success',
                                'Cần theo dõi' => 'info',
                                'Tái khám' => 'danger'
                            ];
                            $color = $statusColors[$benhan->TrangThai] ?? 'secondary';
                        @endphp
                        <span class="badge bg-{{ $color }} ms-2">{{ $benhan->TrangThai }}</span>
                    </div>
                </div>
            </div>

            <!-- Chuẩn Đoán -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-diagnoses"></i> Chuẩn Đoán Chi Tiết</h5>
                    <button type="button" class="btn btn-light btn-sm add-diagnosis-btn" data-bs-toggle="modal" data-bs-target="#addDiagnosisModal">
                        <i class="fas fa-plus"></i> Thêm
                    </button>
                </div>
                <div class="card-body">
                    @if($benhan->chuandoan->isEmpty())
                        <p class="text-muted text-center mb-0">Chưa có chuẩn đoán chi tiết</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Ngày</th>
                                        <th>Tên Bệnh</th>
                                        <th>Mức Độ</th>
                                        <th>Mô Tả</th>
                                        <th>Hành Động</th>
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
                                                <span class="badge bg-{{ $color }}">{{ $cd->MucDoNghiemTrong }}</span>
                                            </td>
                                            <td>{{ Str::limit($cd->MoTa, 50) }}</td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-secondary edit-diagnosis-btn"
                                                    data-id="{{ $cd->ChuanDoanID }}"
                                                    data-tenbenh="{{ e($cd->TenBenh) }}"
                                                    data-mucdo="{{ $cd->MucDoNghiemTrong }}"
                                                    data-ngay="{{ $cd->NgayChuanDoan }}"
                                                    data-mota="{{ e($cd->MoTa) }}"
                                                >
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('admin.diagnosis.destroy', $cd->ChuanDoanID) }}" method="POST" class="d-inline delete-item-form" data-message="Xóa chuẩn đoán này?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Đơn Thuốc -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-pills"></i> Đơn Thuốc</h5>
                    <button type="button" class="btn btn-light btn-sm add-prescription-btn" data-bs-toggle="modal" data-bs-target="#addPrescriptionModal">
                        <i class="fas fa-plus"></i> Thêm
                    </button>
                </div>
                <div class="card-body">
                    @if($benhan->donthuoc->isEmpty())
                        <p class="text-muted text-center mb-0">Chưa có đơn thuốc</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Tên Thuốc</th>
                                        <th>Liều Lượng</th>
                                        <th>Cách Dùng</th>
                                        <th>Số Lượng</th>
                                        <th>Ghi Chú</th>
                                        <th>Hành Động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($benhan->donthuoc as $dt)
                                        <tr>
                                            <td><strong>{{ $dt->TenThuoc }}</strong></td>
                                            <td>{{ $dt->LieuLuong }}</td>
                                            <td>{{ Str::limit($dt->CachDung, 30) }}</td>
                                            <td>{{ $dt->SoLuong }}</td>
                                            <td>{{ Str::limit($dt->GhiChu, 30) }}</td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-secondary edit-prescription-btn"
                                                    data-id="{{ $dt->DonThuocID }}"
                                                    data-tenthuoc="{{ e($dt->TenThuoc) }}"
                                                    data-lieuluong="{{ e($dt->LieuLuong) }}"
                                                    data-cachdung="{{ e($dt->CachDung) }}"
                                                    data-soluong="{{ $dt->SoLuong }}"
                                                    data-ghichu="{{ e($dt->GhiChu) }}"
                                                >
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('admin.prescription.destroy', $dt->DonThuocID) }}" method="POST" class="d-inline delete-item-form" data-message="Xóa đơn thuốc này?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Kết Quả Xét Nghiệm -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-flask"></i> Kết Quả Xét Nghiệm</h5>
                    <button type="button" class="btn btn-light btn-sm add-testresult-btn" data-bs-toggle="modal" data-bs-target="#addTestResultModal">
                        <i class="fas fa-plus"></i> Thêm
                    </button>
                </div>
                <div class="card-body">
                    @if($benhan->ketquaxetnghiem->isEmpty())
                        <p class="text-muted text-center mb-0">Chưa có kết quả xét nghiệm</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Ngày XN</th>
                                        <th>Loại Xét Nghiệm</th>
                                        <th>Kết Quả</th>
                                        <th>File</th>
                                        <th>Hành Động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($benhan->ketquaxetnghiem as $kq)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($kq->NgayXetNghiem)->format('d/m/Y') }}</td>
                                            <td><strong>{{ $kq->LoaiXetNghiem }}</strong></td>
                                            <td>{{ Str::limit($kq->KetQua, 50) }}</td>
                                            <td>
                                                @if($kq->FileDinhKem)
                                                    <a href="{{ asset('storage/' . $kq->FileDinhKem) }}" target="_blank" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-file-download"></i> Tải
                                                    </a>
                                                @else
                                                    <span class="text-muted">Không có</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-secondary edit-testresult-btn"
                                                    data-id="{{ $kq->KetQuaXetNghiemID }}"
                                                    data-loai="{{ e($kq->LoaiXetNghiem) }}"
                                                    data-ngay="{{ $kq->NgayXetNghiem }}"
                                                    data-ketqua="{{ e($kq->KetQua) }}"
                                                >
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('admin.test-result.destroy', $kq->KetQuaXetNghiemID) }}" method="POST" class="d-inline delete-item-form" data-message="Xóa kết quả xét nghiệm này?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Lịch Tái Khám -->
            <div class="card mb-4">
                <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-calendar-check"></i> Lịch Tái Khám</h5>
                    <button type="button" class="btn btn-light btn-sm add-followup-btn" data-bs-toggle="modal" data-bs-target="#addFollowUpModal">
                        <i class="fas fa-plus"></i> Thêm
                    </button>
                </div>
                <div class="card-body">
                    @if($benhan->lichtaikham->isEmpty())
                        <p class="text-muted text-center mb-0">Chưa có lịch tái khám</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Ngày Hẹn</th>
                                        <th>Lý Do</th>
                                        <th>Trạng Thái</th>
                                        <th>Ghi Chú</th>
                                        <th>Hành Động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($benhan->lichtaikham as $ltk)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($ltk->NgayHen)->format('d/m/Y H:i') }}</td>
                                            <td>{{ Str::limit($ltk->LyDoTaiKham, 40) }}</td>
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
                                                <form action="{{ route('admin.follow-up.update-status', $ltk->LichTaiKhamID) }}" method="POST" class="d-inline followup-status-form">
                                                    @csrf
                                                    @method('PUT')
                                                    <select name="TrangThai" class="form-select form-select-sm followup-status-select">
                                                        <option value="Chờ xác nhận" {{ $ltk->TrangThai == 'Chờ xác nhận' ? 'selected' : '' }}>Chờ xác nhận</option>
                                                        <option value="Đã xác nhận" {{ $ltk->TrangThai == 'Đã xác nhận' ? 'selected' : '' }}>Đã xác nhận</option>
                                                        <option value="Hoàn thành" {{ $ltk->TrangThai == 'Hoàn thành' ? 'selected' : '' }}>Hoàn thành</option>
                                                        <option value="Đã hủy" {{ $ltk->TrangThai == 'Đã hủy' ? 'selected' : '' }}>Đã hủy</option>
                                                    </select>
                                                </form>
                                            </td>
                                            <td>{{ Str::limit($ltk->GhiChu, 30) }}</td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-secondary edit-followup-btn"
                                                    data-id="{{ $ltk->LichTaiKhamID }}"
                                                    data-ngayhen="{{ $ltk->NgayHen }}"
                                                    data-lydo="{{ e($ltk->LyDoTaiKham) }}"
                                                    data-trangthai="{{ $ltk->TrangThai }}"
                                                    data-ghichu="{{ e($ltk->GhiChu) }}"
                                                >
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('admin.follow-up.destroy', $ltk->LichTaiKhamID) }}" method="POST" class="d-inline delete-item-form" data-message="Xóa lịch tái khám này?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Thông Tin Thú Cưng -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-paw"></i> Thông Tin Thú Cưng</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="pet-avatar" style="width: 180px; height: 180px; background: white; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; border: 3px solid #FF6B9D; overflow: hidden; margin: 0 auto;">
                            @if($benhan->thucung->AnhDaiDienURL)
                                <img src="{{ asset($benhan->thucung->AnhDaiDienURL) }}" alt="{{ $benhan->thucung->TenThuCung }}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div style="display: none; width: 100%; height: 100%; align-items: center; justify-content: center;">
                                    @if($benhan->thucung->giongloai && $benhan->thucung->giongloai->LoaiThuCung == 'Chó')
                                        <i class="fas fa-dog" style="font-size:100px;color:#FF6B9D"></i>
                                    @else
                                        <i class="fas fa-cat" style="font-size:100px;color:#FF6B9D"></i>
                                    @endif
                                </div>
                            @else
                                @if($benhan->thucung->giongloai && $benhan->thucung->giongloai->LoaiThuCung == 'Chó')
                                    <i class="fas fa-dog" style="font-size:100px;color:#FF6B9D"></i>
                                @else
                                    <i class="fas fa-cat" style="font-size:100px;color:#FF6B9D"></i>
                                @endif
                            @endif
                        </div>
                        <h4 class="mt-2">{{ $benhan->thucung->TenThuCung }}</h4>
                    </div>
                    
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <strong><i class="fas fa-dna"></i> Giống loài:</strong><br>
                            <span class="ms-4">{{ $benhan->thucung->giongloai->TenGiongLoai ?? 'N/A' }}</span>
                        </li>
                        <li class="mb-2">
                            <strong><i class="fas fa-birthday-cake"></i> Ngày sinh:</strong><br>
                            <span class="ms-4">{{ $benhan->thucung->NgaySinh ? \Carbon\Carbon::parse($benhan->thucung->NgaySinh)->format('d/m/Y') : 'N/A' }}</span>
                        </li>
                        @if($benhan->thucung->NgaySinh)
                        <li class="mb-2">
                            <strong><i class="fas fa-clock"></i> Tuổi:</strong><br>
                            <span class="ms-4">
                                @php
                                    $now = \Carbon\Carbon::now();
                                    $birth = \Carbon\Carbon::parse($benhan->thucung->NgaySinh);
                                    $diff = $birth->diff($now);
                                    
                                    if ($diff->y > 0) {
                                        echo $diff->y . ' năm';
                                        if ($diff->m > 0) echo ' ' . $diff->m . ' tháng';
                                    } elseif ($diff->m > 0) {
                                        echo $diff->m . ' tháng';
                                        if ($diff->d > 0) echo ' ' . $diff->d . ' ngày';
                                    } else {
                                        echo $diff->d . ' ngày';
                                    }
                                @endphp
                            </span>
                        </li>
                        @endif
                        <li class="mb-2">
                            <strong><i class="fas fa-weight"></i> Cân nặng:</strong><br>
                            <span class="ms-4">
                                @if($benhan->thucung->CanNang)
                                    {{ number_format($benhan->thucung->CanNang, 1) }} kg
                                @else
                                    Chưa cập nhật
                                @endif
                            </span>
                        </li>
                        @if($benhan->thucung->GhiChu)
                        <li class="mb-0">
                            <strong><i class="fas fa-sticky-note"></i> Ghi chú:</strong><br>
                            <span class="ms-4">{{ $benhan->thucung->GhiChu }}</span>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>

            <!-- Thông Tin Chủ Nhân -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-user"></i> Thông Tin Chủ Nhân</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <strong><i class="fas fa-id-card"></i> Họ tên:</strong><br>
                            <span class="ms-4">{{ $benhan->thucung->khachhang->HoTen ?? 'N/A' }}</span>
                        </li>
                        @if($benhan->thucung->khachhang && $benhan->thucung->khachhang->taikhoan)
                        <li class="mb-2">
                            <strong><i class="fas fa-phone"></i> Số điện thoại:</strong><br>
                            <span class="ms-4">{{ $benhan->thucung->khachhang->taikhoan->SoDienThoai ?? 'N/A' }}</span>
                        </li>
                        <li class="mb-0">
                            <strong><i class="fas fa-envelope"></i> Email:</strong><br>
                            <span class="ms-4">{{ $benhan->thucung->khachhang->taikhoan->Email ?? 'N/A' }}</span>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>

            <!-- Thống Kê -->
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Thống Kê</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="stat-box">
                                <i class="fas fa-diagnoses fa-2x text-success mb-2"></i>
                                <h3>{{ $benhan->chuandoan->count() }}</h3>
                                <small>Chuẩn đoán</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="stat-box">
                                <i class="fas fa-pills fa-2x text-info mb-2"></i>
                                <h3>{{ $benhan->donthuoc->count() }}</h3>
                                <small>Đơn thuốc</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <i class="fas fa-flask fa-2x text-warning mb-2"></i>
                                <h3>{{ $benhan->ketquaxetnghiem->count() }}</h3>
                                <small>Xét nghiệm</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <i class="fas fa-calendar-check fa-2x text-danger mb-2"></i>
                                <h3>{{ $benhan->lichtaikham->count() }}</h3>
                                <small>Tái khám</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Thêm Chuẩn Đoán -->
<div class="modal fade" id="addDiagnosisModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="diagnosis-form" action="{{ route('admin.medical-records.diagnosis.store', $benhan->BenhAnID) }}" method="POST">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-diagnoses"></i> Thêm Chuẩn Đoán</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tên Bệnh <span class="text-danger">*</span></label>
                        <input type="text" name="TenBenh" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mức Độ Nghiêm Trọng <span class="text-danger">*</span></label>
                        <select name="MucDoNghiemTrong" id="diag-MucDo" class="form-select" required>
                            <option value="Nhẹ">Nhẹ</option>
                            <option value="Trung bình" selected>Trung bình</option>
                            <option value="Nặng">Nặng</option>
                            <option value="Nguy kịch">Nguy kịch</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ngày Chuẩn Đoán <span class="text-danger">*</span></label>
                        <input type="date" id="diag-NgayChuanDoan" name="NgayChuanDoan" class="form-control" value="{{ date('Y-m-d') }}" required readonly onkeydown="return false;" onfocus="this.blur();">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mô Tả</label>
                        <textarea name="MoTa" id="diag-MoTa" class="form-control" rows="4" placeholder="Mô tả chi tiết về bệnh..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success">Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Thêm Đơn Thuốc -->
<div class="modal fade" id="addPrescriptionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="prescription-form" action="{{ route('admin.medical-records.prescription.store', $benhan->BenhAnID) }}" method="POST">
                @csrf
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="fas fa-pills"></i> Thêm Đơn Thuốc</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tên Thuốc <span class="text-danger">*</span></label>
                        <input type="text" name="TenThuoc" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Liều Lượng <span class="text-danger">*</span></label>
                        <div class="d-flex align-items-center">
                            <input type="number" id="pres-LieuQty" class="form-control me-2" min="1" max="20" value="1" required>
                            <div class="input-group-text">viên/ngày</div>
                        </div>
                        <input type="hidden" name="LieuLuong" id="pres-LieuLuong-hidden" value="1 viên/ngày">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số Ngày (chỉ dùng để tính)</label>
                        <input type="number" id="pres-days" class="form-control" value="1" min="1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số Lượng (tổng số viên)</label>
                        <input type="number" name="SoLuong" id="pres-SoLuong" class="form-control" value="1" min="1" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cách Dùng</label>
                        <textarea name="CachDung" id="pres-CachDung" class="form-control" rows="3" placeholder="Hướng dẫn sử dụng thuốc..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ghi Chú</label>
                        <textarea name="GhiChu" id="pres-GhiChu" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-info">Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Thêm Kết Quả Xét Nghiệm -->
<div class="modal fade" id="addTestResultModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="testresult-form" action="{{ route('admin.medical-records.test-result.store', $benhan->BenhAnID) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title"><i class="fas fa-flask"></i> Thêm Kết Quả Xét Nghiệm</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Loại Xét Nghiệm <span class="text-danger">*</span></label>
                        <input type="text" name="LoaiXetNghiem" class="form-control" placeholder="VD: Xét nghiệm máu" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ngày Xét Nghiệm <span class="text-danger">*</span></label>
                        <input type="date" id="test-NgayXetNghiem" name="NgayXetNghiem" class="form-control" value="{{ date('Y-m-d') }}" required readonly onkeydown="return false;" onfocus="this.blur();">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kết Quả</label>
                        <textarea name="KetQua" id="test-KetQua" class="form-control" rows="4" placeholder="Chi tiết kết quả xét nghiệm..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File Đính Kèm</label>
                        <input type="file" name="FileDinhKem" id="test-File" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">Chấp nhận: PDF, JPG, PNG (Tối đa 5MB)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-warning">Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Thêm Lịch Tái Khám -->
<div class="modal fade" id="addFollowUpModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="followup-form" action="{{ route('admin.medical-records.follow-up.store', $benhan->BenhAnID) }}" method="POST">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-calendar-check"></i> Thêm Lịch Tái Khám</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Ngày Hẹn <span class="text-danger">*</span></label>
                        <input type="datetime-local" id="fu-NgayHen" name="NgayHen" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lý Do Tái Khám</label>
                        <textarea name="LyDoTaiKham" class="form-control" rows="3" placeholder="Lý do cần tái khám..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trạng Thái <span class="text-danger">*</span></label>
                        <select name="TrangThai" id="fu-TrangThai" class="form-select" required>
                            <option value="Chờ xác nhận" selected>Chờ xác nhận</option>
                            <option value="Đã xác nhận">Đã xác nhận</option>
                            <option value="Hoàn thành">Hoàn thành</option>
                            <option value="Đã hủy">Đã hủy</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ghi Chú</label>
                        <textarea name="GhiChu" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-danger">Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    // Diagnosis edit
    document.querySelectorAll('.edit-diagnosis-btn').forEach(btn => {
        btn.addEventListener('click', function(){
            const id = this.dataset.id;
            const ten = this.dataset.tenbenh || '';
            const mucdo = this.dataset.mucdo || 'Trung bình';
            const ngay = this.dataset.ngay || '';
            const mota = this.dataset.mota || '';

            const modal = new bootstrap.Modal(document.getElementById('addDiagnosisModal'));
            // set values
            document.querySelector('#diagnosis-form').action = `/admin/diagnosis/${id}`;
            // add method spoof if not present
            if (!document.querySelector('#diagnosis-form input[name="_method"]')) {
                const m = document.createElement('input'); m.type='hidden'; m.name='_method'; m.value='PUT';
                document.querySelector('#diagnosis-form').appendChild(m);
            }
            document.querySelector('#diagnosis-form input[name="TenBenh"]').value = ten;
            document.querySelector('#diag-MucDo').value = mucdo;
            // populate date: extract date part if datetime provided, keep readonly
            const diagDate = document.getElementById('diag-NgayChuanDoan');
            if (diagDate) {
                if (ngay) {
                    const datePart = (typeof ngay === 'string' && ngay.indexOf(' ') !== -1) ? ngay.split(' ')[0] : ngay;
                    diagDate.value = datePart;
                }
                // ensure readonly
                diagDate.setAttribute('readonly', 'readonly');
                diagDate.setAttribute('onkeydown', 'return false;');
                diagDate.setAttribute('onfocus', 'this.blur();');
            }
            document.querySelector('#diag-MoTa').value = mota;
            modal.show();
        });
    });

    // Reset diagnosis modal when clicking Add
    document.querySelectorAll('.add-diagnosis-btn').forEach(btn => {
        btn.addEventListener('click', function(){
            const form = document.getElementById('diagnosis-form');
            if (!form) return;
            // reset action to store
            form.action = `{{ route('admin.medical-records.diagnosis.store', $benhan->BenhAnID) }}`;
            // remove _method if exists
            const m = form.querySelector('input[name="_method"]');
            if (m) m.remove();
            // clear fields
            const ten = form.querySelector('input[name="TenBenh"]'); if (ten) ten.value = '';
            const muc = form.querySelector('#diag-MucDo'); if (muc) muc.value = 'Trung bình';
            const mota = form.querySelector('#diag-MoTa'); if (mota) mota.value = '';
            const diagDate = document.getElementById('diag-NgayChuanDoan');
            if (diagDate) {
                // set to today
                const today = new Date();
                const yyyy = today.getFullYear();
                const mm = String(today.getMonth()+1).padStart(2,'0');
                const dd = String(today.getDate()).padStart(2,'0');
                diagDate.value = `${yyyy}-${mm}-${dd}`;
                diagDate.setAttribute('readonly','readonly');
                diagDate.setAttribute('onkeydown','return false;');
                diagDate.setAttribute('onfocus','this.blur();');
            }
        });
    });

    // Prescription helpers
    function updatePrescriptionComputed() {
        const qtyEl = document.getElementById('pres-LieuQty');
        const daysEl = document.getElementById('pres-days');
        const totalEl = document.getElementById('pres-SoLuong');
        const hiddenLieu = document.getElementById('pres-LieuLuong-hidden');
        const qty = Math.max(1, Number(qtyEl ? qtyEl.value : 1));
        const days = Math.max(1, Number(daysEl ? daysEl.value : 1));
        const total = qty * days;
        if (totalEl) totalEl.value = total;
        if (hiddenLieu) hiddenLieu.value = `${qty} viên/ngày`;
    }

    // wire up change listeners for quantity and days
    const presQtyEl = document.getElementById('pres-LieuQty');
    const presDaysEl = document.getElementById('pres-days');
    if (presQtyEl) presQtyEl.addEventListener('change', updatePrescriptionComputed);
    if (presDaysEl) presDaysEl.addEventListener('change', updatePrescriptionComputed);

    // Reset prescription modal when clicking Add
    document.querySelectorAll('.add-prescription-btn').forEach(btn => {
        btn.addEventListener('click', function(){
            const form = document.getElementById('prescription-form');
            if (!form) return;
            form.action = `{{ route('admin.medical-records.prescription.store', $benhan->BenhAnID) }}`;
            const m = form.querySelector('input[name="_method"]'); if (m) m.remove();
            const ten = form.querySelector('input[name="TenThuoc"]'); if (ten) ten.value = '';
            if (presQtyEl) presQtyEl.value = 1;
            if (presDaysEl) presDaysEl.value = 1;
            updatePrescriptionComputed();
            const cach = document.getElementById('pres-CachDung'); if (cach) cach.value = '';
            const gh = document.getElementById('pres-GhiChu'); if (gh) gh.value = '';
        });
    });

    // Prescription edit
    document.querySelectorAll('.edit-prescription-btn').forEach(btn => {
        btn.addEventListener('click', function(){
            const id = this.dataset.id;
            const form = document.getElementById('prescription-form');
            if (!form) return;
            form.action = `/admin/prescription/${id}`;
            if (!form.querySelector('input[name="_method"]')) {
                const m = document.createElement('input'); m.type='hidden'; m.name='_method'; m.value='PUT';
                form.appendChild(m);
            }
            const ten = form.querySelector('input[name="TenThuoc"]'); if (ten) ten.value = this.dataset.tenthuoc || '';
            // parse LieuLuong like '1 viên/ngày' to extract qty
            const rawLieu = this.dataset.lieuluong || '';
            let parsedQty = 1;
            const match = String(rawLieu).match(/(\d+)/);
            if (match) parsedQty = Math.max(1, Number(match[1]));
            if (presQtyEl) presQtyEl.value = parsedQty;
            // determine days from existing soluong if possible
            const existingTotal = Number(this.dataset.soluong) || 0;
            let days = 1;
            if (existingTotal > 0 && parsedQty > 0) {
                days = Math.max(1, Math.round(existingTotal / parsedQty));
            }
            if (presDaysEl) presDaysEl.value = days;
            updatePrescriptionComputed();
            const cach = document.getElementById('pres-CachDung'); if (cach) cach.value = this.dataset.cachdung || '';
            const gh = document.getElementById('pres-GhiChu'); if (gh) gh.value = this.dataset.ghichu || '';
            new bootstrap.Modal(document.getElementById('addPrescriptionModal')).show();
        });
    });

    // Reset test-result modal when clicking Add
    document.querySelectorAll('.add-testresult-btn').forEach(btn => {
        btn.addEventListener('click', function(){
            const form = document.getElementById('testresult-form');
            if (!form) return;
            form.action = `{{ route('admin.medical-records.test-result.store', $benhan->BenhAnID) }}`;
            const m = form.querySelector('input[name="_method"]'); if (m) m.remove();
            const loai = form.querySelector('input[name="LoaiXetNghiem"]'); if (loai) loai.value = '';
            const ketqua = document.getElementById('test-KetQua'); if (ketqua) ketqua.value = '';
            const file = document.getElementById('test-File'); if (file) file.value = '';
            const dateEl = document.getElementById('test-NgayXetNghiem');
            if (dateEl) {
                const today = new Date();
                const yyyy = today.getFullYear();
                const mm = String(today.getMonth()+1).padStart(2,'0');
                const dd = String(today.getDate()).padStart(2,'0');
                dateEl.value = `${yyyy}-${mm}-${dd}`;
                dateEl.setAttribute('readonly','readonly');
                dateEl.setAttribute('onkeydown','return false;');
                dateEl.setAttribute('onfocus','this.blur();');
            }
        });
    });

    // Test result edit
    document.querySelectorAll('.edit-testresult-btn').forEach(btn => {
        btn.addEventListener('click', function(){
            const id = this.dataset.id;
            const form = document.getElementById('testresult-form');
            if (!form) return;
            form.action = `/admin/test-result/${id}`;
            if (!form.querySelector('input[name="_method"]')) {
                const m = document.createElement('input'); m.type='hidden'; m.name='_method'; m.value='PUT';
                form.appendChild(m);
            }
            const loai = form.querySelector('input[name="LoaiXetNghiem"]'); if (loai) loai.value = this.dataset.loai || '';
            const ketqua = document.getElementById('test-KetQua'); if (ketqua) ketqua.value = this.dataset.ketqua || '';
            // populate date: extract date part if datetime provided, keep readonly
            const dateEl = document.getElementById('test-NgayXetNghiem');
            if (dateEl) {
                const ngayRaw = this.dataset.ngay || '';
                const datePart = (typeof ngayRaw === 'string' && ngayRaw.indexOf(' ') !== -1) ? ngayRaw.split(' ')[0] : ngayRaw;
                if (datePart) dateEl.value = datePart;
                dateEl.setAttribute('readonly','readonly');
                dateEl.setAttribute('onkeydown','return false;');
                dateEl.setAttribute('onfocus','this.blur();');
            }
            // clear file input (editing: user may choose a new file)
            const file = document.getElementById('test-File'); if (file) file.value = '';
            new bootstrap.Modal(document.getElementById('addTestResultModal')).show();
        });
    });

    // Follow-up add: set default NgayHen = now + 7 days and min
    document.querySelectorAll('.add-followup-btn').forEach(btn => {
        btn.addEventListener('click', function(){
            const form = document.getElementById('followup-form');
            if (!form) return;
            form.action = `{{ route('admin.medical-records.follow-up.store', $benhan->BenhAnID) }}`;
            const m = form.querySelector('input[name="_method"]'); if (m) m.remove();
            const lydo = form.querySelector('textarea[name="LyDoTaiKham"]'); if (lydo) lydo.value = '';
            const gh = form.querySelector('textarea[name="GhiChu"]'); if (gh) gh.value = '';
            const sel = document.getElementById('fu-TrangThai'); if (sel) sel.value = 'Chờ xác nhận';
            const dateEl = document.getElementById('fu-NgayHen');
            if (dateEl) {
                const now = new Date();
                const minDate = new Date(now.getTime() + 7*24*60*60*1000);
                const yyyy = minDate.getFullYear();
                const mm = String(minDate.getMonth()+1).padStart(2,'0');
                const dd = String(minDate.getDate()).padStart(2,'0');
                const hh = String(minDate.getHours()).padStart(2,'0');
                const minStr = `${yyyy}-${mm}-${dd}T${hh}:${String(minDate.getMinutes()).padStart(2,'0')}`;
                dateEl.min = minStr;
                dateEl.value = minStr;
            }
        });
    });

    // Follow-up edit
    document.querySelectorAll('.edit-followup-btn').forEach(btn => {
        btn.addEventListener('click', function(){
            const id = this.dataset.id;
            const form = document.getElementById('followup-form');
            if (!form) return;
            form.action = `/admin/follow-up/${id}`;
            if (!form.querySelector('input[name="_method"]')) {
                const m = document.createElement('input'); m.type='hidden'; m.name='_method'; m.value='PUT';
                form.appendChild(m);
            }
            const dateEl = document.getElementById('fu-NgayHen');
            if (dateEl) {
                // set min to now + 7 days
                const now = new Date();
                const minDate = new Date(now.getTime() + 7*24*60*60*1000);
                const yyyy = minDate.getFullYear();
                const mm = String(minDate.getMonth()+1).padStart(2,'0');
                const dd = String(minDate.getDate()).padStart(2,'0');
                const hh = String(minDate.getHours()).padStart(2,'0');
                const minStr = `${yyyy}-${mm}-${dd}T${hh}:${String(minDate.getMinutes()).padStart(2,'0')}`;
                dateEl.min = minStr;

                const raw = this.dataset.ngayhen || '';
                const value = raw.indexOf(' ') !== -1 ? raw.replace(' ', 'T') : raw;
                if (value) dateEl.value = value;
            }
            const lydo = form.querySelector('textarea[name="LyDoTaiKham"]'); if (lydo) lydo.value = this.dataset.lydo || '';
            const sel = document.getElementById('fu-TrangThai'); if (sel) sel.value = this.dataset.trangthai || 'Chờ xác nhận';
            const gh = form.querySelector('textarea[name="GhiChu"]'); if (gh) gh.value = this.dataset.ghichu || '';
            new bootstrap.Modal(document.getElementById('addFollowUpModal')).show();
        });
    });

    // Intercept add/edit form submissions and show SweetAlert confirmation
    const confirmSave = async (form, label) => {
        const res = await Swal.fire({
            title: 'Xác nhận',
            text: `Bạn có chắc chắn muốn lưu ${label}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Có, lưu',
            cancelButtonText: 'Hủy'
        });
        if (res.isConfirmed) {
            form.submit();
        }
    };

    ['diagnosis-form','prescription-form','testresult-form','followup-form'].forEach(id => {
        const f = document.getElementById(id);
        if (!f) return;
        f.addEventListener('submit', function(e){
            e.preventDefault();
            // run prescription compute to ensure fields are synchronized
            if (id === 'prescription-form' && typeof updatePrescriptionComputed === 'function') {
                updatePrescriptionComputed();
            }

            // follow-up specific client-side validation: NgayHen must be at least now + 7 days
            if (id === 'followup-form') {
                const dateEl = document.getElementById('fu-NgayHen');
                if (dateEl) {
                    const val = dateEl.value;
                    const selected = val ? new Date(val) : null;
                    const now = new Date();
                    const minDate = new Date(now.getTime() + 7*24*60*60*1000);
                    if (!selected || selected.getTime() < minDate.getTime()) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Ngày hẹn không hợp lệ',
                            text: 'Ngày hẹn phải cách hiện tại ít nhất 7 ngày.'
                        });
                        return;
                    }
                }
            }

            // determine label by form id
            let lbl = 'thay đổi';
            if (id === 'diagnosis-form') lbl = 'chuẩn đoán';
            if (id === 'prescription-form') lbl = 'đơn thuốc';
            if (id === 'testresult-form') lbl = 'kết quả xét nghiệm';
            if (id === 'followup-form') lbl = 'lịch tái khám';
            confirmSave(f, lbl);
        });
    });

    // Delete confirmations using Swal
    document.querySelectorAll('.delete-item-form').forEach(form => {
        form.addEventListener('submit', function(e){
            e.preventDefault();
            const msg = this.dataset.message || 'Xóa mục này?';
            Swal.fire({
                title: 'Cảnh báo',
                text: msg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Có, xóa',
                cancelButtonText: 'Hủy'
            }).then(result => {
                if (result.isConfirmed) this.submit();
            });
        });
    });

    // Top-level delete button handled by SweetAlert
    const deleteRecordBtn = document.getElementById('delete-record-btn');
    if (deleteRecordBtn) {
        deleteRecordBtn.addEventListener('click', function(){
            Swal.fire({
                title: 'Xác nhận xóa bệnh án',
                text: 'Bạn có chắc chắn muốn xóa bệnh án này? Tất cả dữ liệu liên quan sẽ bị xóa.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Có, xóa',
                cancelButtonText: 'Hủy'
            }).then(result => {
                if (result.isConfirmed) document.getElementById('delete-form').submit();
            });
        });
    }

    // Follow-up status change confirmation
    document.querySelectorAll('.followup-status-form').forEach(form => {
        const select = form.querySelector('.followup-status-select');
        if (!select) return;
        // store initial value
        select.dataset.prev = select.value;
        select.addEventListener('change', function(){
            const newVal = this.value;
            Swal.fire({
                title: 'Xác nhận thay đổi trạng thái',
                text: `Bạn có chắc chắn muốn chuyển trạng thái sang "${newVal}"?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Có',
                cancelButtonText: 'Hủy'
            }).then(res => {
                if (res.isConfirmed) {
                    form.submit();
                } else {
                    // revert
                    this.value = this.dataset.prev;
                }
            });
        });
    });
});
</script>

<!-- Delete Form -->
<form id="delete-form" action="{{ route('admin.medical-records.destroy', $benhan->BenhAnID) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>

<!-- delete handled by SweetAlert in the main script -->

<style>
.card {
    border: none;
    box-shadow: 0 0 15px rgba(0,0,0,0.05);
    margin-bottom: 1.5rem;
}

.card-header {
    font-weight: 600;
    border-bottom: none;
}

.pet-avatar {
    width: 180px;
    height: 180px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    border: 3px solid #FF6B9D;
    overflow: hidden;
}

.stat-box {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 10px;
}

.stat-box h3 {
    margin: 10px 0 5px;
    font-weight: bold;
}

.table th {
    background: #f8f9fa;
    font-weight: 600;
    font-size: 0.875rem;
}

.alert-light {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
}

.modal-header {
    border-bottom: none;
}

.modal-footer {
    border-top: none;
}
</style>
@endsection
