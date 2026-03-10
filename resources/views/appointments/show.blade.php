@extends('layouts.app')

@section('content')
<div class="appointment-detail-page">
    <div class="container py-5">
        <div class="page-header text-center mb-4">
            <div class="header-icon small">
                <i class="fas fa-file-medical"></i>
            </div>
            <h2 class="page-title">Chi Tiết Lịch Hẹn</h2>
            <p class="page-subtitle">Thông tin chi tiết về lịch hẹn của bạn</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="detail-card">
                    <div class="detail-grid">
                        <div class="detail-left">
                            <div class="meta-item">
                                <div class="meta-label">Mã lịch hẹn</div>
                                <div class="meta-value">#{{ $appointment->DatLichID }}</div>
                            </div>

                            <div class="meta-item">
                                <div class="meta-label">Thú cưng</div>
                                <div class="meta-value">{{ $appointment->thucung->TenThuCung ?? '-' }}</div>
                            </div>

                            <div class="meta-item">
                                <div class="meta-label">Loại dịch vụ</div>
                                <div class="meta-value">{{ $appointment->LoaiDatLich }}</div>
                            </div>

                            @if($appointment->GhiChu)
                            <div class="note-box mt-3">
                                <div class="note-title"><i class="fas fa-sticky-note me-2"></i>Ghi chú</div>
                                <div class="note-content">{{ $appointment->GhiChu }}</div>
                            </div>
                            @endif
                        </div>

                        <div class="detail-right">
                            <div class="status-card">
                                <div class="status-row">
                                    <div class="status-label">Thời gian</div>
                                    <div class="status-value">{{ \Carbon\Carbon::parse($appointment->ThoiGianHen)->format('d/m/Y H:i') }}</div>
                                </div>

                                <div class="status-row">
                                    <div class="status-label">Trạng thái</div>
                                    @php
                                        $status = $appointment->TrangThaiLich;
                                        $badgeClass = 'badge-warning';
                                        if ($status == 'Hoàn thành') $badgeClass = 'badge-success';
                                        if ($status == 'Đã hủy') $badgeClass = 'badge-danger';
                                    @endphp
                                    <div class="status-value"><span class="status-badge {{ $badgeClass }}">{{ $status }}</span></div>
                                </div>

                                <div class="mt-4 d-flex gap-2 justify-content-end actions-row">
                                    <a href="{{ route('appointments.index') }}" class="btn-secondary-modern">
                                        <i class="fas fa-arrow-left me-2"></i>Quay lại
                                    </a>

                                    @if($appointment->TrangThaiLich !== 'Đã hủy' && $appointment->TrangThaiLich !== 'Hoàn thành')
                                        <form action="{{ route('appointments.cancel', $appointment->DatLichID) }}" method="POST" id="cancelForm" class="m-0">
                                            @csrf
                                            <button type="submit" class="btn-cancel-modern" id="cancelBtn">
                                                <i class="fas fa-times-circle me-2"></i>Hủy lịch
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Appointment detail styles - Pet Shop Theme */
.appointment-detail-page { background: #FFF8F3; min-height:60vh; padding-top: 30px; }
.page-header { text-align:center; margin-bottom:18px; }
.header-icon.small { width:64px;height:64px;margin:0 auto 12px;background:#FF6B9D;border-radius:12px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 15px rgba(255,107,157,0.3); }
.header-icon.small i { color:#fff; font-size:22px; }
.page-title { font-size:26px; font-weight:700; margin:0; color:#2C3E50; }
.page-subtitle { color:#7F8C8D; margin-top:6px; }
.detail-card { background:#fff; border-radius:16px; padding:26px; box-shadow:0 4px 20px rgba(0,0,0,0.08); border: 2px solid #FFE4E1; }
.detail-grid { display:flex; gap:30px; }
.detail-left { flex:1; }
.detail-right { width:320px; }
.meta-item { margin-bottom:18px; }
.meta-label { font-size:13px; color:#7F8C8D; font-weight:600; }
.meta-value { font-size:18px; color:#2C3E50; font-weight:700; margin-top:6px; }
.note-box { background:#FFF0F5; border-radius:10px; padding:12px 14px; border-left:4px solid #FF6B9D; }
.note-title { font-weight:700; color:#FF6B9D; margin-bottom:6px; }
.note-content { color:#2C3E50; }
.status-card { background:#fff; padding:18px; border-radius:12px; border:2px solid #FFE4E1; }
.status-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; }
.status-label { color:#7F8C8D; font-weight:600; }
.status-value { font-weight:700; color:#2C3E50; }
.status-badge { display:inline-block; padding:8px 12px; border-radius:999px; font-weight:700; }
.badge-success { background:#90EE90; color:#fff; }
.badge-danger { background:#ff4d4d; color:#fff; }
.badge-warning { background:#FFD700; color:#fff; }
.btn-primary-modern,
.btn-secondary-modern {
    padding: 10px 18px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 15px;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.3s ease;
}
.actions-row .btn-secondary-modern,
.btn-secondary-modern {
    background: #fff;
    color: #7F8C8D;
    border: 2px solid #FFE4E1;
}
.btn-secondary-modern:hover { background: #FFF8F3; border-color: #FF6B9D; transform: translateY(-2px); color: #2C3E50; }
.btn-cancel-modern { background: #ff4d4d; color: #fff; padding: 10px 18px; border-radius: 999px; border: none; font-weight: 700; transition: all 0.3s ease; }
.btn-cancel-modern:hover { background: #e03e3e; transform: translateY(-2px); }
@media (max-width: 992px) {
    .detail-grid { flex-direction:column; }
    .detail-right { width:100%; }
}
</style>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    const cancelForm = document.getElementById('cancelForm');
    const cancelBtn = document.getElementById('cancelBtn');
    if (cancelBtn && cancelForm) {
        // make the cancel button not submit by default
        cancelBtn.type = 'button';
        cancelBtn.addEventListener('click', function(e){
            e.preventDefault();
            Swal.fire({
                title: 'Xác nhận hủy lịch',
                text: 'Bạn có chắc muốn hủy lịch hẹn này? Hành động này có thể không thể hoàn tác.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Có, hủy ngay',
                cancelButtonText: 'Đóng',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // submit the form
                    cancelForm.submit();
                }
            });
        });
    }
});
</script>

@endsection
