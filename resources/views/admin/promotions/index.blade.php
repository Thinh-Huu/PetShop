@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-tags" style="color: var(--primary-color);"></i>
        Quản lý khuyến mãi
    </h1>
    <div class="page-breadcrumb">
        <a href="{{ route('layouts.admin') }}"><i class="fas fa-home"></i> Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <span>Khuyến mãi</span>
    </div>
</div>

<!-- Filter & Search Card -->
<div class="content-card mb-3">
    <div class="card-body">
        <form id="filterForm" class="row g-3">
            <!-- Tìm kiếm -->
            <div class="col-md-3">
                <label class="form-label fw-bold">
                    <i class="fas fa-search text-primary"></i> Tìm kiếm
                </label>
                <input type="text" name="search" id="searchInput" class="form-control" 
                       placeholder="Mã KM, tên chương trình..." value="{{ request('search') }}">
            </div>

            <!-- Trạng thái -->
            <div class="col-md-2">
                <label class="form-label fw-bold">
                    <i class="fas fa-info-circle text-success"></i> Trạng thái
                </label>
                <select name="status" id="statusFilter" class="form-select">
                    <option value="">Tất cả</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Đang diễn ra</option>
                    <option value="upcoming" {{ request('status') == 'upcoming' ? 'selected' : '' }}>Sắp diễn ra</option>
                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Đã kết thúc</option>
                    <option value="paused" {{ request('status') == 'paused' ? 'selected' : '' }}>Tạm dừng</option>
                </select>
            </div>

            <!-- Giảm giá từ -->
            <div class="col-md-2">
                <label class="form-label fw-bold">
                    <i class="fas fa-percent text-warning"></i> Giảm giá từ
                </label>
                <input type="number" name="discount_min" id="discountMin" class="form-control" 
                       placeholder="0%" value="{{ request('discount_min') }}" min="0" max="100">
            </div>

            <!-- Giảm giá đến -->
            <div class="col-md-2">
                <label class="form-label fw-bold">Đến</label>
                <input type="number" name="discount_max" id="discountMax" class="form-control" 
                       placeholder="100%" value="{{ request('discount_max') }}" min="0" max="100">
            </div>

            <!-- Reset -->
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" id="resetBtn" class="btn btn-secondary w-100" title="Xóa bộ lọc">
                    <i class="fas fa-redo"></i>
                </button>
            </div>

            <!-- Tạo mới - chỉ hiển thị cho Admin (VaiTroID=1) và Nhân viên (VaiTroID=3) -->
            @php $roleId = Auth::user()->phanquyen->VaiTroID ?? null; @endphp
            @if($roleId == 1 || $roleId == 3)
            <div class="col-md-2 d-flex align-items-end">
                <a href="{{ route('admin.promotions.create') }}" class="btn btn-primary w-100">
                    <i class="fas fa-plus"></i> Tạo mới
                </a>
            </div>
            @endif
        </form>

        <!-- Sắp xếp (dropdown like other pages) -->
        <div class="row mt-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">
                    <i class="fas fa-sort text-info"></i> Sắp xếp theo
                </label>
                @php $currentSort = request('sort', 'latest'); @endphp
                <select id="sortSelect" name="sort" class="form-select">
                    <option value="latest" {{ $currentSort == 'latest' ? 'selected' : '' }}>Mới nhất</option>
                    <option value="oldest" {{ $currentSort == 'oldest' ? 'selected' : '' }}>Cũ nhất</option>
                    <option value="discount_desc" {{ $currentSort == 'discount_desc' ? 'selected' : '' }}>Giảm giá cao</option>
                    <option value="discount_asc" {{ $currentSort == 'discount_asc' ? 'selected' : '' }}>Giảm giá thấp</option>
                    <option value="name_asc" {{ $currentSort == 'name_asc' ? 'selected' : '' }}>Tên A-Z</option>
                    <option value="name_desc" {{ $currentSort == 'name_desc' ? 'selected' : '' }}>Tên Z-A</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" style="display: none;" class="loading-overlay">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

<div class="content-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">
                <i class="fas fa-list"></i> Danh sách chương trình khuyến mãi
            </h5>
            <small class="text-muted">Tổng: <span id="promotions-total">0</span> chương trình</small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="5%">#</th>
                    <th width="15%">Mã KM</th>
                    <th width="20%">Tên chương trình</th>
                    <th width="8%">Giảm giá</th>
                    <th width="12%">Thời gian</th>
                    <th width="12%">Nhân viên</th>
                    <th width="15%">Sản phẩm áp dụng</th>
                    <th width="8%">Trạng thái</th>
                    <th width="5%">Thao tác</th>
                </tr>
            </thead>
            <tbody id="promotions-tbody">
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">Đang tải dữ liệu...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div id="promotions-pagination" class="p-3"></div>
</div>

<!-- Expired promotions modal (shown on page load if there are expired promotions) -->
@php
    $expiredList = isset($expiredPromotions) ? $expiredPromotions->map(function($p){
        return [
            'id' => $p->KhuyenMaiID,
            'code' => $p->MaKhuyenMai ?? ($p->MaKM ?? ''),
            'name' => $p->TenChuongTrinh ?? ($p->TenKM ?? ''),
            'end' => $p->NgayKetThuc ?? null,
        ];
    })->toArray() : [];
@endphp

<div class="modal fade" id="expiredPromotionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle"></i> Cảnh báo: Mã khuyến mãi đã hết hạn
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if(count($expiredList) === 0)
                    <p class="text-muted">Không có mã khuyến mãi nào cần cảnh báo.</p>
                @else
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle"></i> 
                        Có <strong>{{ count($expiredList) }}</strong> mã khuyến mãi đã hết hạn. Vui lòng kiểm tra và cập nhật trạng thái.
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="15%">Mã KM</th>
                                    <th width="40%">Tên chương trình</th>
                                    <th width="20%">Ngày kết thúc</th>
                                    <th width="15%" class="text-center">Trạng thái</th>
                                    <th width="10%" class="text-center">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($expiredList as $ep)
                                <tr>
                                    <td><code>{{ $ep['code'] }}</code></td>
                                    <td><strong>{{ $ep['name'] }}</strong></td>
                                    <td>
                                        @if($ep['end'])
                                            {{ \Carbon\Carbon::parse($ep['end'])->format('d/m/Y') }}
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-danger">Đã hết hạn</span>
                                    </td>
                                    <td class="text-center">
                                        <a href="/admin/promotions/{{ $ep['id'] }}/edit" class="btn btn-sm btn-primary" title="Chỉnh sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<style>
.loading-overlay {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 9999;
}
</style>

<!-- Hidden data container for expired promotions list -->
<script type="application/json" id="expiredPromotionsData">
@json($expiredList ?? [])
</script>

@push('scripts')
    <!-- api-utils provides apiGet/apiPost/apiDelete and helpers used by client lists -->
    <script src="/js/api-utils.js"></script>
    <script src="/js/admin-promotions-list.js"></script>
    <script>
        // Copy promotion code function
        function copyPromoCode(element, code) {
            if (!code) return;
            
            // Get the icon element
            const icon = element.querySelector('i') || (element.tagName === 'I' ? element : null);
            if (!icon) return;
            
            // Store original classes
            const originalClasses = icon.className;
            
            // Copy to clipboard
            navigator.clipboard.writeText(code).then(function() {
                // Visual feedback - change icon to check
                icon.className = originalClasses.replace('fa-copy', 'fa-check');
                icon.classList.add('copied');
                
                // Show tooltip or notification
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Đã copy!',
                        text: 'Mã khuyến mãi: ' + code,
                        timer: 2000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                }
                
                // Reset icon after 2 seconds
                setTimeout(function() {
                    icon.className = originalClasses;
                    icon.classList.remove('copied');
                }, 2000);
            }).catch(function(err) {
                console.error('Failed to copy:', err);
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = code;
                textArea.style.position = 'fixed';
                textArea.style.opacity = '0';
                document.body.appendChild(textArea);
                textArea.select();
                try {
                    document.execCommand('copy');
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Đã copy!',
                            text: 'Mã khuyến mãi: ' + code,
                            timer: 2000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    }
                } catch (err) {
                    console.error('Fallback copy failed:', err);
                    alert('Không thể copy mã khuyến mãi');
                }
                document.body.removeChild(textArea);
            });
        }
        
        // Handle copy buttons in dynamically loaded content
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('copy-btn') || e.target.closest('.copy-btn')) {
                const btn = e.target.closest('.copy-btn') || e.target;
                const code = btn.getAttribute('data-code');
                if (code) {
                    copyPromoCode(btn, code);
                }
            }
        });
    </script>
    <script>
        (function(){
            document.addEventListener('DOMContentLoaded', function(){
                try {
                    var dataEl = document.getElementById('expiredPromotionsData');
                    if (dataEl) {
                        var expiredText = dataEl.textContent || dataEl.innerText;
                        if (expiredText && expiredText.trim() !== '') {
                            try {
                                var expired = JSON.parse(expiredText);
                                console.log('Expired promotions data:', expired);
                                if (Array.isArray(expired) && expired.length > 0) {
                                    var modalEl = document.getElementById('expiredPromotionsModal');
                                    if (modalEl) {
                                        var bsModal = new bootstrap.Modal(modalEl);
                                        bsModal.show();
                                        console.log('Expired promotions modal shown');
                                    } else {
                                        console.error('Expired promotions modal element not found');
                                    }
                                } else {
                                    console.log('No expired promotions found');
                                }
                            } catch (parseError) {
                                console.error('JSON parse error:', parseError, 'Raw data:', expiredText);
                            }
                        } else {
                            console.log('No expired promotions data found');
                        }
                    } else {
                        console.error('Expired promotions data element not found');
                    }
                } catch (e) {
                    console.error('Failed to show expired promotions modal', e);
                }
            });
        })();
    </script>
@endpush

@endsection