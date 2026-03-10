/**
 * Admin Promotions List - fetch and render promotions via RESTful admin API
 * Uses apiGet helper from /js/api-utils.js
 */
document.addEventListener('DOMContentLoaded', () => {
    const tbody = document.getElementById('promotions-tbody');
    const pagination = document.getElementById('promotions-pagination');
    const totalEl = document.getElementById('promotions-total');

    // Filter inputs (reuse existing inputs by id)
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const discountMin = document.getElementById('discountMin');
    const discountMax = document.getElementById('discountMax');
    const sortRadios = document.querySelectorAll('input[name="sort"]');
    const sortSelect = document.getElementById('sortSelect');
    const resetBtn = document.getElementById('resetBtn');

    let currentQuery = {};

    function buildQuery(page = 1) {
        const q = {};
        if (searchInput && searchInput.value.trim()) q.q = searchInput.value.trim();
        if (statusFilter && statusFilter.value) q.status = statusFilter.value;
        if (discountMin && discountMin.value) q.discount_min = discountMin.value;
        if (discountMax && discountMax.value) q.discount_max = discountMax.value;
        // Prefer dropdown value when present (new UI); fallback to radios
        if (sortSelect && sortSelect.value) {
            if (sortSelect.value === 'latest') q.sort = 'id_desc';
            else if (sortSelect.value === 'oldest') q.sort = 'id_asc';
            else q.sort = sortSelect.value;
        } else {
            const selected = document.querySelector('input[name="sort"]:checked');
            if (selected) {
                if (selected.value === 'latest') q.sort = 'id_desc';
                else if (selected.value === 'oldest') q.sort = 'id_asc';
                else q.sort = selected.value;
            }
        }
        q.page = page;
        return q;
    }

    async function loadPromotions(page = 1) {
        if (!tbody) return;
        try {
            tbody.innerHTML = '<tr><td colspan="9" class="text-center py-4 text-muted">Đang tải dữ liệu...</td></tr>';
            const q = buildQuery(page);
            const resp = await apiGet('/admin/promotions', q);
            // AdminAPIController.promotions returns { status, message, data }
            const payload = resp.data || resp;

            // If payload looks like array (no pagination), normalize
            const items = Array.isArray(payload) ? payload : (payload.data || payload.items || payload);
            const meta = payload || {};

            renderRows(items);
            renderPagination(meta, page);
            if (totalEl) {
                const total = (meta.total !== undefined) ? meta.total : (Array.isArray(items) ? items.length : 0);
                totalEl.textContent = total;
            }
        } catch (err) {
            console.error('Load promotions error', err);
            if (tbody) tbody.innerHTML = '<tr><td colspan="9" class="text-center text-danger py-4">Lỗi khi tải dữ liệu</td></tr>';
        }
    }

    function renderRows(rows) {
        if (!rows || rows.length === 0) {
            tbody.innerHTML = '<tr><td colspan="9" class="text-center text-muted py-3">Không có chương trình khuyến mãi nào</td></tr>';
            return;
        }
        tbody.innerHTML = rows.map(p => {
            const id = p.KhuyenMaiID || p.id || '';
            const code = p.MaKhuyenMai || p.code || '';
            const name = p.TenChuongTrinh || p.TenKM || p.name || '';
            // Normalise discount display: show without unnecessary trailing zeros (e.g. 50 instead of 50.00)
            const rawDiscount = (p.PhanTramGiamGia !== undefined && p.PhanTramGiamGia !== null) ? p.PhanTramGiamGia : ((p.TyLeGiam !== undefined && p.TyLeGiam !== null) ? p.TyLeGiam : (p.discount !== undefined && p.discount !== null ? p.discount : null));
            let discount = '-';
            if (rawDiscount !== null && rawDiscount !== undefined && rawDiscount !== '') {
                // Use Number(...) to normalise strings like '50.00' -> 50, '12.50' -> 12.5
                const num = Number(rawDiscount);
                if (!isNaN(num)) discount = String(num) + '%';
            }
            const time = (p.NgayBatDau && p.NgayKetThuc) ? (formatDate(p.NgayBatDau, 'short') + ' — ' + formatDate(p.NgayKetThuc, 'short')) : (p.NgayBatDau ? formatDate(p.NgayBatDau, 'short') : '-');
            const staff = p.nhanvien?.HoTen || p.NhanVien?.HoTen || p.NhanVienID || '-';
            // Determine applied products count: prefer `sanphams` (API relation), fall back to `products` or `applied_count`
            const productsCountNum = Array.isArray(p.sanphams) ? p.sanphams.length : (Array.isArray(p.products) ? p.products.length : (p.applied_count ? Number(p.applied_count) : 0));
            const productsCount = productsCountNum > 0 ? productsCountNum : '-';
            const status = renderStatusBadge(p.calculatedStatus || p.TrangThai || p.status || null);

            // Actions: edit link and delete via form (fallback) — keep existing server routes for edit/delete page navigation
            const editUrl = '/admin/promotions/' + id + '/edit';
            const deleteFormId = 'delete-form-' + id;

            return `
                <tr>
                    <td class="fw-bold text-dark">${escapeHtml(id)}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <span class="badge text-truncate-cell" style="background-color: #6366f1; color: white; font-size: 0.85rem; padding: 6px 12px; max-width: 200px;" title="${escapeHtml(code)}">
                                ${escapeHtml(code)}
                            </span>
                            <i class="fas fa-copy copy-btn ms-2" 
                               data-code="${escapeHtml(code)}" 
                               title="Copy mã khuyến mãi"
                               onclick="copyPromoCode(this, '${escapeHtml(code)}')"></i>
                        </div>
                    </td>
                    <td>${escapeHtml(name)}</td>
                    <td>${escapeHtml(discount)}</td>
                    <td>${escapeHtml(time)}</td>
                    <td>${escapeHtml(staff)}</td>
                    <td>
                        <span class="badge bg-info">${escapeHtml(productsCount)}</span>
                        ${productsCountNum > 0 ? `<button class="btn btn-sm btn-link p-0 ms-1" onclick="viewProducts(${escapeJs(id)})" title="Xem chi tiết">
                            <i class="fas fa-eye text-primary"></i>
                        </button>` : ''}
                    </td>
                    <td>${status}</td>
                    <td class="text-nowrap">
                        <a href="${editUrl}" class="btn btn-sm btn-warning me-1" title="Sửa">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-sm btn-danger" onclick="confirmDelete(${escapeJs(id)})" title="Xóa">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function renderStatusBadge(status) {
        // accept numeric or string statuses; adapt to existing values: TrangThai 1=active,0=paused
        if (status === 1 || status === '1' || status === 'active') return '<span class="badge bg-success">Đang diễn ra</span>';
        if (status === 0 || status === '0' || status === 'paused') return '<span class="badge bg-secondary">Tạm dừng</span>';
        if (status === 'upcoming') return '<span class="badge bg-info">Sắp diễn ra</span>';
        if (status === 'expired') return '<span class="badge bg-danger">Đã kết thúc</span>';
        return '<span class="badge bg-light text-dark">Không xác định</span>';
    }

    function renderPagination(meta, currentPage) {
        if (!pagination) return;
        // If meta contains Laravel paginator fields
        const last = meta.last_page || meta.lastPage || meta.last || 1;
        const current = meta.current_page || meta.currentPage || currentPage || 1;
        if (typeof generatePaginationHTML === 'function') {
            pagination.innerHTML = generatePaginationHTML({ current_page: current, last_page: last });
            pagination.querySelectorAll('.page-link').forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const page = Number(link.dataset.page);
                    if (page) loadPromotions(page);
                });
            });
        } else {
            // simple previous/next
            pagination.innerHTML = `<div class="d-flex justify-content-center">
                <button class="btn btn-outline-secondary me-2" ${current <= 1 ? 'disabled' : ''} id="pg-prev">Prev</button>
                <span class="align-self-center">${current} / ${last}</span>
                <button class="btn btn-outline-secondary ms-2" ${current >= last ? 'disabled' : ''} id="pg-next">Next</button>
            </div>`;
            const prev = pagination.querySelector('#pg-prev');
            const next = pagination.querySelector('#pg-next');
            if (prev) prev.addEventListener('click', () => loadPromotions(current - 1));
            if (next) next.addEventListener('click', () => loadPromotions(current + 1));
        }
    }

    // small helpers
    function escapeHtml(s) { if (s === null || s === undefined) return ''; return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;'); }
    function escapeJs(s) { if (s === null || s === undefined) return ''; return Number(s); }
    function formatDate(dateStr, format = 'full') {
        if (!dateStr) return '-';
        const d = new Date(dateStr);
        if (isNaN(d.getTime())) return dateStr;
        const day = String(d.getDate()).padStart(2, '0');
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const year = d.getFullYear();
        return format === 'short' ? `${day}/${month}/${year}` : `${day}/${month}/${year} ${String(d.getHours()).padStart(2, '0')}:${String(d.getMinutes()).padStart(2, '0')}`;
    }

    // debounce
    function debounce(fn, ms) { let t; return (...a) => { clearTimeout(t); t = setTimeout(() => fn.apply(this, a), ms); }; }

    // attach filter handlers
    if (searchInput) searchInput.addEventListener('input', debounce(() => loadPromotions(1), 350));
    if (statusFilter) statusFilter.addEventListener('change', () => loadPromotions(1));
    if (discountMin) discountMin.addEventListener('change', () => loadPromotions(1));
    if (discountMax) discountMax.addEventListener('change', () => loadPromotions(1));
    if (sortRadios) sortRadios.forEach(r => r.addEventListener('change', () => loadPromotions(1)));
    if (sortSelect) sortSelect.addEventListener('change', () => loadPromotions(1));
    if (resetBtn) resetBtn.addEventListener('click', function () { 
        if (searchInput) searchInput.value = ''; 
        if (statusFilter) statusFilter.value = ''; 
        if (discountMin) discountMin.value = ''; 
        if (discountMax) discountMax.value = ''; 
        // Reset sort - use dropdown if available, otherwise try radio
        if (sortSelect) {
            sortSelect.value = 'latest';
        } else {
            var sortLatest = document.getElementById('sort_latest');
            if (sortLatest) sortLatest.checked = true;
        }
        loadPromotions(1); 
    });

    // delegate confirmDelete used by rendered rows (fallback uses existing server form behaviour)
    window.confirmDelete = async function (id) {
        try {
            // Load promotion to check status/date
            const resp = await apiGet(`/admin/promotions/${id}`);
            let promotion = resp;
            if (resp && typeof resp === 'object' && resp.data) promotion = resp.data;
            if (promotion && promotion.data) promotion = promotion.data;

            // Determine whether promotion is currently active: TrangThai == 1 and now between NgayBatDau and NgayKetThuc
            let isActive = false;
            try {
                const now = new Date();
                const started = promotion && promotion.NgayBatDau ? new Date(promotion.NgayBatDau) : null;
                const ended = promotion && promotion.NgayKetThuc ? new Date(promotion.NgayKetThuc) : null;
                const statusFlag = promotion && (promotion.TrangThai === 1 || promotion.TrangThai === '1' || promotion.TrangThai === true);
                if (statusFlag && started && ended && started <= now && ended >= now) {
                    isActive = true;
                }
            } catch (e) {
                // ignore parsing errors; treat as not active
                isActive = false;
            }

            if (isActive) {
                if (typeof Swal !== 'undefined') {
                    await Swal.fire({
                        icon: 'error',
                        title: 'Không thể xóa',
                        text: 'Chương trình khuyến mãi đang diễn ra, không thể xóa.'
                    });
                } else {
                    alert('Chương trình khuyến mãi đang diễn ra, không thể xóa.');
                }
                return;
            }

            // Not active — ask for confirmation then delete
            let confirmed = false;
            if (typeof Swal === 'undefined') {
                confirmed = confirm('Bạn có chắc chắn muốn xóa chương trình khuyến mãi này?\n\nLưu ý: Sẽ xóa luôn tất cả thông tin áp dụng sản phẩm liên quan.');
            } else {
                const result = await Swal.fire({
                    title: 'Xác nhận xóa',
                    text: 'Bạn có chắc chắn muốn xóa chương trình khuyến mãi này?\n\nLưu ý: Sẽ xóa luôn tất cả thông tin áp dụng sản phẩm liên quan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Xóa',
                    cancelButtonText: 'Hủy'
                });
                confirmed = result.isConfirmed;
            }

            if (!confirmed) return;

            await apiDelete(`/admin/promotions/${id}`);
            showSuccessMessage('Đã xóa chương trình');
            loadPromotions(1);
        } catch (err) {
            console.error(err);
            showErrorMessage(err?.message || 'Không thể xóa chương trình');
        }
    };

    // View products modal
    window.viewProducts = async function (id) {
        try {
            const resp = await apiGet(`/admin/promotions/${id}`);
            // Support multiple response shapes: {status,message,data}, or direct object
            let promotion = resp;
            if (resp && typeof resp === 'object' && resp.data) promotion = resp.data;
            if (promotion && promotion.data) promotion = promotion.data; // handle double-wrapped payloads

            const products = Array.isArray(promotion?.sanphams) ? promotion.sanphams : (Array.isArray(promotion?.products) ? promotion.products : []);

            // Build a nicer table layout for the modal
            let html = '<div class="table-responsive"><table class="table table-sm table-hover align-middle">';
            html += '<thead><tr><th width="5%">#</th><th width="60%">Sản phẩm</th><th class="text-center">Loại</th><th class="text-end">Giá</th></tr></thead><tbody>';

            if (!products || products.length === 0) {
                html += '<tr><td colspan="4" class="text-center text-muted py-3">Không có sản phẩm nào được áp dụng</td></tr>';
            } else {
                products.forEach((p, idx) => {
                    const name = p.Ten || p.TenSanPham || p.name || 'N/A';
                    const price = p.GiaBan || p.Gia || p.price || 0;
                    const loai = (p.loai && (p.loai.TenLoai || p.loai.TenLoai)) || p.LoaiDichVu || (p.loaidichvu && p.loaidichvu.TenLoai) || '—';
                    // Normalize image value: support array, JSON string, or plain string
                    let image = p.HinhAnhURL || p.hinhAnh || p.image || '';
                    if (Array.isArray(image) && image.length > 0) image = image[0];
                    if (typeof image === 'string' && image.startsWith('[')) {
                        try {
                            const arr = JSON.parse(image);
                            if (Array.isArray(arr) && arr.length > 0) image = arr[0];
                        } catch (e) {
                            // ignore JSON parse errors and keep original string
                        }
                    }

                    // Build src: if it's an absolute URL or root-relative, use as-is; otherwise prefix with /storage/
                    let imageSrc = '';
                    if (image) {
                        const urlStr = String(image);
                        if (urlStr.startsWith('http://') || urlStr.startsWith('https://') || urlStr.startsWith('/')) {
                            imageSrc = urlStr;
                        } else {
                            imageSrc = `/storage/${urlStr}`;
                        }
                    }

                    html += `<tr>
                            <td>${idx + 1}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    ${imageSrc ? `<img src="${escapeHtml(imageSrc)}" alt="${escapeHtml(name)}" style="width:48px;height:48px;object-fit:cover;border-radius:6px;margin-right:10px;">` : `<div style="width:48px;height:48px;background:#f1f3f5;border-radius:6px;margin-right:10px;display:flex;align-items:center;justify-content:center;color:#6c757d;"><i class="fas fa-image"></i></div>`}
                                    <div>
                                        <div class="fw-semibold">${escapeHtml(name)}</div>
                                        <div class="text-muted small">Mã: ${escapeHtml(p.MaDV_SP || p.MaDV || p.id || '')}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">${escapeHtml(loai)}</td>
                            <td class="text-end text-success fw-bold">${Number(price).toLocaleString('vi-VN')}đ</td>
                        </tr>`;
                });
            }

            html += '</tbody></table></div>';

            showModal('Sản phẩm áp dụng khuyến mãi', html);
        } catch (err) {
            console.error('Error loading products', err);
            showErrorMessage('Không thể tải danh sách sản phẩm');
        }
    };

    // Helper to show modal
    function showModal(title, content) {
        // Create modal if not exists
        let modal = document.getElementById('productsModal');
        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'productsModal';
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body"></div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }

        modal.querySelector('.modal-title').textContent = title;
        modal.querySelector('.modal-body').innerHTML = content;

        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
    }

    // initial load
    loadPromotions(1);
});
