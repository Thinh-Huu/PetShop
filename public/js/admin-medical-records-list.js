/**
 * Admin Medical Records List - fetch and render via admin API
 */
document.addEventListener('DOMContentLoaded', () => {
    const tbody = document.getElementById('medical-tbody');
    const paginationContainer = document.getElementById('medical-pagination');
    const searchInput = document.getElementById('medical-search');
    const statusSelect = document.getElementById('medical-status');
    const dateFrom = document.getElementById('medical-date-from');
    const dateTo = document.getElementById('medical-date-to');
    const resetBtn = document.getElementById('medical-reset');

    let currentQuery = '';

    async function loadRecords(page = 1) {
        if (!tbody) return;
        try {
            showLoading(tbody);
            const params = { page, q: currentQuery };
            const resp = await apiGet('/admin/medical-records', params);
            const data = resp.data || resp;
            renderRecords(data);
            renderPagination(data);
        } catch (err) {
            console.error('Load medical records error', err);
            showError(tbody, err.message || 'Không thể tải hồ sơ');
        }
    }

    function renderRecords(paginated) {
        const rows = paginated.data || paginated;
        if (!rows || rows.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-3">Không có hồ sơ nào</td></tr>';
            return;
        }

        tbody.innerHTML = rows.map(b => {
            // Owner may be nested: thucung.khachhang.taikhoan.HoTen or older structure thucung.khachhang.HoTen
            // use computed owner_name if available (set by API), otherwise fall back to nested lookups
            const owner = b.owner_name || ((b.thucung && b.thucung.khachhang)
                ? (b.thucung.khachhang.taikhoan && (b.thucung.khachhang.taikhoan.HoTen || b.thucung.khachhang.taikhoan.Email))
                    || b.thucung.khachhang.HoTen
                    || b.thucung.khachhang.Email
                    || 'N/A'
                : 'N/A');
            const petName = b.thucung ? (b.thucung.TenThuCung || 'N/A') : 'N/A';
            const doctor = b.nhanvien ? (b.nhanvien.HoTen || 'Chưa phân công') : 'Chưa phân công';
            const date = b.NgayKham ? formatDate(b.NgayKham, 'short') : '-';
            const symptoms = (b.TrieuChung || '').length > 50 ? escapeHtml((b.TrieuChung || '').slice(0, 47)) + '...' : escapeHtml(b.TrieuChung || '');
            const status = escapeHtml(b.TrangThai || '');

            // map status to badge color
            const statusColor = {
                'Đang điều trị': 'warning',
                'Đã khỏi': 'success',
                'Cần theo dõi': 'info',
                'Tái khám': 'danger'
            }[b.TrangThai] || 'secondary';

            return `
                <tr>
                    <td><strong>#${b.BenhAnID}</strong></td>
                    <td>${date}</td>
                    <td class="text-truncate-cell" title="${escapeHtml(petName)}"><strong>${escapeHtml(petName)}</strong><br><small class="text-muted">${escapeHtml(b.thucung?.giongloai?.TenGiongLoai || b.thucung?.giongloai?.TenGiong || '')}</small></td>
                    <td class="text-truncate-cell" title="${escapeHtml(owner)}">${escapeHtml(owner)}</td>
                    <td class="text-truncate-cell" title="${escapeHtml(doctor)}">${escapeHtml(doctor)}</td>
                    <td class="text-truncate-cell" title="${escapeHtml(b.TrieuChung || '')}"><small>${symptoms}</small></td>
                    <td><span class="badge bg-${statusColor}">${status}</span></td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="/admin/medical-records/${b.BenhAnID}" class="btn btn-sm btn-info" title="Xem chi tiết"><i class="fas fa-eye"></i></a>
                            <a href="/admin/medical-records/${b.BenhAnID}/edit" class="btn btn-sm btn-warning" title="Chỉnh sửa"><i class="fas fa-edit"></i></a>
                            <a href="/admin/medical-records/${b.BenhAnID}/print" class="btn btn-sm btn-secondary" target="_blank" title="In"><i class="fas fa-print"></i></a>
                            <button type="button" class="btn btn-sm btn-danger btn-delete-record" data-id="${b.BenhAnID}" title="Xóa"><i class="fas fa-trash"></i></button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function renderPagination(paginated) {
        const pg = paginated;
        if (!paginationContainer) return;
        if (typeof generatePaginationHTML === 'function' && pg && pg.last_page) {
            paginationContainer.innerHTML = generatePaginationHTML({
                current_page: pg.current_page || pg.currentPage || 1,
                last_page: pg.last_page || pg.lastPage || 1
            });
            paginationContainer.querySelectorAll('.page-link').forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const page = link.dataset.page;
                    if (page) loadRecords(Number(page));
                });
            });
        } else {
            paginationContainer.innerHTML = '';
        }
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    if (searchInput) {
        const debounced = debounce((e) => {
            currentQuery = e.target.value.trim();
            loadRecords(1);
        }, 350);
        searchInput.addEventListener('input', debounced);
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', () => loadRecords(1));
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (searchInput) searchInput.value = '';
            if (statusSelect) statusSelect.value = '';
            if (dateFrom) dateFrom.value = '';
            if (dateTo) dateTo.value = '';
            currentQuery = '';
            loadRecords(1);
        });
    }

    loadRecords(1);

    // Delegate delete button clicks - use SweetAlert confirmation then API delete
    if (tbody) {
        tbody.addEventListener('click', async function(e){
            const btn = e.target.closest('.btn-delete-record');
            if (!btn) return;
            const id = btn.dataset.id;
            if (!id) return;

            if (typeof Swal !== 'undefined') {
                const result = await Swal.fire({
                    title: 'Xác nhận xóa',
                    text: `Bạn có chắc chắn muốn xóa bệnh án #${id}? Tất cả dữ liệu liên quan sẽ bị xóa.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Có, xóa',
                    cancelButtonText: 'Hủy'
                });
                if (!result.isConfirmed) return;
            } else {
                if (!confirm(`Bạn có chắc chắn muốn xóa bệnh án #${id}?`)) return;
            }

            try {
                await apiDelete(`/admin/medical-records/${id}`);
                showSuccessMessage('Xóa bệnh án thành công');
                // reload current page data
                loadRecords(1);
            } catch (err) {
                console.error(err);
                showError(tbody, err.message || 'Không thể xóa bệnh án');
            }
        });
    }
});
