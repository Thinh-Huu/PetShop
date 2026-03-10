/**
 * Admin Appointments List - fetch and render via admin API
 */
document.addEventListener('DOMContentLoaded', () => {
    const tbody = document.getElementById('appointments-tbody');
    const paginationContainer = document.getElementById('appointments-pagination');

    const statusSelect = document.querySelector('select[name="status"]');
    const typeSelect = document.querySelector('select[name="type"]');
    const searchInput = document.querySelector('input[name="search"]');

    let currentSearch = '';

    async function loadAppointments(page = 1) {
        if (!tbody) return;
        try {
            showLoading(tbody);
            const params = {
                page,
                per_page: 15,
                search: currentSearch,
                status: statusSelect ? statusSelect.value : '',
                type: typeSelect ? typeSelect.value : ''
            };

            const resp = await apiGet('/admin/appointments', params);
            // API returns { success: true, data: [...], pagination: {...} }
            const rows = resp.data || resp.data || [];
            const pagination = resp.pagination || {};

            renderRows(rows);
            renderPagination(pagination);
        } catch (err) {
            console.error('Load appointments error', err);
            showError(tbody, err.message || 'Không thể tải lịch hẹn');
        }
    }

    function resolveOwner(appt) {
        if (!appt) return 'N/A';
        if (appt.khachhang) {
            return (appt.khachhang.taikhoan && (appt.khachhang.taikhoan.HoTen || appt.khachhang.taikhoan.Email))
                || appt.khachhang.HoTen
                || appt.khachhang.Email
                || 'N/A';
        }
        return 'N/A';
    }

    function renderRows(rows) {
        if (!rows || rows.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-3">Không có lịch hẹn</td></tr>';
            return;
        }

        tbody.innerHTML = rows.map(a => {
            const id = a.DatLichID || a.id || '';
            const owner = escapeHtml(resolveOwner(a));
            const petName = escapeHtml(a.thucung ? (a.thucung.TenThuCung || '') : '');
            const service = escapeHtml(a.dichvu ? (a.dichvu.Ten || a.LoaiDatLich || '') : (a.LoaiDatLich || ''));
            const time = a.ThoiGianHen ? formatDate(a.ThoiGianHen, 'datetime') : '-';
            // Use TrangThaiLich (correct column name)
            const statusRaw = a.TrangThaiLich || a.TrangThai || '';
            const status = escapeHtml(statusRaw);

            const statusColor = {
                'Chờ xác nhận': 'warning',
                'Đã xác nhận': 'info',
                'Hoàn thành': 'success',
                'Đã hủy': 'danger'
            }[statusRaw] || 'secondary';

            return `
                <tr>
                    <td>#${id}</td>
                    <td class="text-truncate-cell" title="${owner}">${owner}</td>
                    <td class="text-truncate-cell" title="${petName}">${petName}</td>
                    <td><span class="badge bg-info">${service}</span></td>
                    <td>${time}</td>
                    <td><span class="badge bg-${statusColor}">${status}</span></td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="/admin/appointments/${id}" class="btn btn-sm btn-outline-primary" title="Chi tiết"><i class="fas fa-eye"></i></a>
                            <a href="/admin/appointments/${id}" class="btn btn-sm btn-outline-warning" title="Sửa"><i class="fas fa-edit"></i></a>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function renderPagination(pg) {
        if (!paginationContainer) return;
        if (!pg || !pg.last_page) {
            paginationContainer.innerHTML = '';
            return;
        }

        paginationContainer.innerHTML = generatePaginationHTML({
            current_page: pg.current_page || pg.currentPage || 1,
            last_page: pg.last_page || pg.lastPage || 1
        });

        // hook up page links
        paginationContainer.querySelectorAll('.page-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const page = link.dataset.page;
                if (page) loadAppointments(Number(page));
            });
        });
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    // Load service-type products (LoaiHinh=1) into the type filter dropdown
    async function loadServiceTypes() {
        if (!typeSelect) return;
        try {
            // Fetch products filtered by type='Dich vu' (services only)
            const resp = await apiGet('/admin/products', { type: 'Dich vu', per_page: 200 });
            const services = resp.data || [];
            services.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.DV_SPID;
                opt.textContent = s.Ten || `#${s.DV_SPID}`;
                typeSelect.appendChild(opt);
            });
        } catch (err) {
            console.error('Could not load service types', err);
        }
    }

    if (searchInput) {
        const deb = debounce(e => {
            currentSearch = e.target.value.trim();
            loadAppointments(1);
        }, 350);
        searchInput.addEventListener('input', deb);
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', () => loadAppointments(1));
    }

    if (typeSelect) {
        typeSelect.addEventListener('change', () => loadAppointments(1));
    }

    // initial load
    loadServiceTypes().then(() => loadAppointments(1));
});
