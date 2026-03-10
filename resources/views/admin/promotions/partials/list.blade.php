@forelse($promotions as $promo)
<tr>
    <td class="fw-bold text-primary">#{{ $promo->KhuyenMaiID }}</td>
    <td>
        <div class="d-flex align-items-center">
            <span class="badge text-truncate-cell" style="background-color: #6366f1; color: white; font-size: 0.85rem; padding: 6px 12px; max-width: 200px;" title="{{ $promo->MaKhuyenMai }}">
                {{ $promo->MaKhuyenMai }}
            </span>
            <i class="fas fa-copy copy-btn ms-2" 
               data-code="{{ $promo->MaKhuyenMai }}" 
               title="Copy mã khuyến mãi"
               onclick="copyPromoCode(this, '{{ $promo->MaKhuyenMai }}')"></i>
        </div>
    </td>
    <td>
        <strong>{{ $promo->TenChuongTrinh }}</strong>
    </td>
    <td>
        <span class="badge bg-danger fs-6">
            <i class="fas fa-percentage"></i> {{ $promo->PhanTramGiamGia }}%
        </span>
    </td>
    <td>
        <small class="d-block">
            <i class="fas fa-calendar-alt text-success"></i>
            {{ \Carbon\Carbon::parse($promo->NgayBatDau)->format('d/m/Y H:i') }}
        </small>
        <small class="d-block">
            <i class="fas fa-calendar-check text-danger"></i>
            {{ \Carbon\Carbon::parse($promo->NgayKetThuc)->format('d/m/Y H:i') }}
        </small>
    </td>
    <td>
        @if($promo->nhanvien)
        <small>
            <i class="fas fa-user-tie text-info"></i>
            {{ $promo->nhanvien->HoTen }}
        </small>
        @else
        <small class="text-muted">
            <i class="fas fa-minus"></i> Chưa gán
        </small>
        @endif
    </td>
    <td>
        @if($promo->sanphams->count() > 0)
        <span class="badge bg-info">
            <i class="fas fa-box"></i> {{ $promo->sanphams->count() }} sản phẩm
        </span>
        <button type="button" class="btn btn-link btn-sm p-0 ms-1"
            data-bs-toggle="modal" data-bs-target="#productsModal{{ $promo->KhuyenMaiID }}">
            <i class="fas fa-eye"></i>
        </button>

        <!-- Modal hiển thị sản phẩm -->
        <div class="modal fade" id="productsModal{{ $promo->KhuyenMaiID }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-box"></i> Sản phẩm áp dụng - {{ $promo->MaKhuyenMai }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <ul class="list-group">
                            @foreach($promo->sanphams as $sp)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $sp->Ten }}
                                <span class="badge bg-primary">{{ number_format($sp->GiaBan) }}₫</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @else
        <span class="badge bg-secondary">
            <i class="fas fa-infinity"></i> Tất cả
        </span>
        @endif
    </td>
    <td>
        @php
        $now = \Carbon\Carbon::now();
        $start = \Carbon\Carbon::parse($promo->NgayBatDau);
        $end = \Carbon\Carbon::parse($promo->NgayKetThuc);

        // Determine status based on TrangThai in DB and dates
        // Convert to integer to ensure proper comparison
        $status = (int) ($promo->TrangThai ?? 1);

        // Initialize displayStatus
        $displayStatus = 'unknown';

        // If status is 0 (Tạm dừng), always show paused
        if ($status == 0) {
        $displayStatus = 'paused';
        }
        // Otherwise, calculate from dates (regardless of DB status to ensure accuracy)
        else {
        if ($end->lt($now)) {
        // Expired - ngày kết thúc đã qua
        $displayStatus = 'expired';
        } elseif ($start->gt($now)) {
        // Upcoming - chưa đến ngày bắt đầu
        $displayStatus = 'upcoming';
        } else {
        // Active - trong thời gian hiệu lực
        $displayStatus = 'active';
        }
        }
        @endphp

        @if($displayStatus === 'paused')
        <span class="badge bg-secondary">
            <i class="fas fa-pause-circle"></i> Tạm dừng
        </span>
        @elseif($displayStatus === 'upcoming')
        <span class="badge bg-warning">
            <i class="fas fa-clock"></i> Sắp diễn ra
        </span>
        @elseif($displayStatus === 'active')
        <span class="badge bg-success">
            <i class="fas fa-check-circle"></i> Đang diễn ra
        </span>
        @elseif($displayStatus === 'expired')
        <span class="badge bg-danger">
            <i class="fas fa-times-circle"></i> Đã kết thúc
        </span>
        @else
        <span class="badge bg-secondary">
            <i class="fas fa-question-circle"></i> Không xác định
        </span>
        @endif
    </td>
    <td>
        @if(Auth::user()->phanquyen?->VaiTroID != 2)
        <div class="btn-group" role="group">
            <a href="{{ route('admin.promotions.edit', $promo->KhuyenMaiID) }}"
                class="btn btn-sm btn-outline-primary" title="Sửa">
                <i class="fas fa-edit"></i>
            </a>
            <button type="button" class="btn btn-sm btn-outline-danger delete-promotion-btn"
                data-promotion-id="{{ $promo->KhuyenMaiID }}" title="Xóa">
                <i class="fas fa-trash"></i>
            </button>
        </div>

        <form id="delete-form-{{ $promo->KhuyenMaiID }}"
            action="{{ route('admin.promotions.destroy', $promo->KhuyenMaiID) }}"
            method="POST" class="d-none">
            @csrf
            @method('DELETE')
        </form>
        @else
        <span class="badge bg-secondary">
            <i class="fas fa-eye"></i> Chỉ xem
        </span>
        @endif
    </td>
</tr>
@push('scripts')
<script>
    // Handle delete button clicks for server-rendered rows
    document.addEventListener('DOMContentLoaded', function() {
        document.addEventListener('click', function(e) {
            if (e.target.closest('.delete-promotion-btn')) {
                e.preventDefault();
                const btn = e.target.closest('.delete-promotion-btn');
                const promotionId = btn.getAttribute('data-promotion-id');
                if (promotionId && typeof confirmDelete === 'function') {
                    confirmDelete(parseInt(promotionId));
                }
            }
        });
    });
</script>
@endpush
@empty
<tr>
    <td colspan="9" class="text-center py-5">
        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
        <p class="text-muted">Không tìm thấy chương trình khuyến mãi nào</p>
    </td>
</tr>
@endforelse