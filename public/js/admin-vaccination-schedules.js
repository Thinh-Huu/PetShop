/*
 * Admin Vaccination Schedules - JS-driven list using API
 */

const VaccinationSchedulesManager = {
    currentPage: 1,
    perPage: 15,
    searchQuery: '',
    filterDate: '',
    filterStatus: '',

    init() {
        const searchInput = document.getElementById('search-schedules');
        if (searchInput) {
            searchInput.addEventListener('input', debounce((e) => {
                this.searchQuery = e.target.value;
                this.currentPage = 1;
                this.loadSchedules();
            }, 400));
        }

        const btnSearch = document.getElementById('btn-search-schedules');
        if (btnSearch) {
            btnSearch.addEventListener('click', (e) => {
                e.preventDefault();
                const val = document.getElementById('search-schedules').value;
                this.searchQuery = val;
                this.currentPage = 1;
                this.loadSchedules();
            });
        }

        // Filters: date and status
        const dateFilter = document.getElementById('filter-date');
        if (dateFilter) {
            dateFilter.addEventListener('change', (e) => {
                this.filterDate = e.target.value || '';
                this.currentPage = 1;
                this.loadSchedules();
            });
        }

        const statusFilter = document.getElementById('filter-status');
        if (statusFilter) {
            statusFilter.addEventListener('change', (e) => {
                this.filterStatus = e.target.value || '';
                this.currentPage = 1;
                this.loadSchedules();
            });
        }

        // Pagination handler - delegate to api-utils handlePagination via container clicks
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('page-link') && e.target.dataset.page) {
                e.preventDefault();
                const page = parseInt(e.target.dataset.page);
                if (!isNaN(page)) {
                    this.currentPage = page;
                    this.loadSchedules();
                }
            }
        });

        // Initial load
        this.loadSchedules();

        // Load form select options (vaccines, breeds if available via server)
        this.loadFormOptions();
    },

    async loadFormOptions() {
        // Populate vaccine select via admin API if present
        const vaccineSel = document.getElementById('select-vaccine');
        if (vaccineSel && typeof apiGet === 'function') {
            try {
                const res = await apiGet('/admin/vaccines', { per_page: 100 });
                if (res && res.success && Array.isArray(res.data)) {
                    // clear existing (except placeholder)
                    vaccineSel.innerHTML = '<option value="">-- Chọn vắc-xin --</option>';
                    res.data.forEach(v => {
                        const name = (v.dichvu && v.dichvu.Ten) ? v.dichvu.Ten : (`Vaccine #${v.VacXinID}`);
                        const opt = document.createElement('option');
                        opt.value = v.VacXinID;
                        opt.textContent = name;
                        vaccineSel.appendChild(opt);
                    });
                }
            } catch (err) {
                console.warn('Could not load vaccines for select:', err);
            }
        }
        // Breeds: some controllers pass $breeds server-side; if you want client-side loading
        // we can add an API endpoint to return breeds and populate #select-breed similarly.
    },

    async loadSchedules() {
        const container = document.getElementById('vaccination-schedules-table-container');
        if (!container) return;

        showLoading(container);

        try {
            const params = {
                page: this.currentPage,
                per_page: this.perPage
            };
            if (this.searchQuery) params.search = this.searchQuery;
            if (this.filterDate) params.date = this.filterDate;
            if (this.filterStatus) params.status = this.filterStatus;

            const res = await apiGet('/admin/vaccination-schedules', params);
            if (res && res.success) {
                // Support two response shapes:
                // 1) { success: true, data: [items], pagination: {...} }
                // 2) { success: true, data: { data: [...], current_page, last_page, ... } }
                let items = [];
                let pagination = null;

                if (Array.isArray(res.data)) {
                    items = res.data;
                    pagination = res.pagination || null;
                } else if (res.data && Array.isArray(res.data.data)) {
                    items = res.data.data;
                    pagination = {
                        current_page: res.data.current_page || res.data.currentPage || 1,
                        last_page: res.data.last_page || res.data.lastPage || 1,
                        per_page: res.data.per_page || res.data.perPage || (params.per_page || this.perPage),
                        total: res.data.total || 0,
                        from: res.data.from || null,
                        to: res.data.to || null
                    };
                } else if (res.data && Array.isArray(res.data.items)) {
                    items = res.data.items;
                    pagination = res.pagination || null;
                } else if (res.data) {
                    // fallback: if data is a single paginator-like object
                    if (Array.isArray(res.data)) items = res.data;
                    else if (Array.isArray(res.data.data)) items = res.data.data;
                }

                this.renderSchedulesTable(items, pagination);
            } else {
                const msg = res && res.message ? res.message : 'Không thể tải lịch tiêm phòng';
                showError(container, msg);
            }
        } catch (err) {
            console.error('Error loading vaccination schedules:', err);
            // Try to surface server message when available
            const message = err && err.message ? err.message : (err && err.data && err.data.message ? err.data.message : 'Lỗi khi tải dữ liệu');
            showError(container, message);
        }
    },

    renderSchedulesTable(items, pagination) {
        const container = document.getElementById('vaccination-schedules-table-container');
        if (!container) return;

        if (!items || items.length === 0) {
            container.innerHTML = `
                <div class="text-center py-4">
                    <i class="fas fa-inbox" style="font-size: 3rem; color: #ccc;"></i>
                    <p class="text-muted mt-2">Chưa có lịch tiêm phòng nào</p>
                </div>`;
            return;
        }

        let html = '<div class="table-responsive">';
        html += '<table class="table table-hover align-middle">';
        html += '<thead><tr>';
        html += '<th style="width:60px">#</th>';
        html += '<th>Thú cưng</th>';
        html += '<th>Chủ sở hữu</th>';
        html += '<th>Vắc-xin</th>';
        html += '<th>Ngày dự kiến</th>';
        html += '<th>Ngày tiêm</th>';
        html += '<th>Trạng thái</th>';
        html += '<th style="width:120px" class="text-center">Thao tác</th>';
        html += '</tr></thead><tbody>';

        items.forEach(item => {
            // primary key
            const pk = item.LichTiemID || item.LichID || item.id || '';

            // Pet and breed
            const pet = item.thucung || item.pet || null;
            const petName = pet ? (pet.TenThuCung || pet.Ten || '-') : '-';
            const breedName = pet && pet.giongloai ? (pet.giongloai.TenGiongLoai || '-') : '-';

            // Owner
            const owner = pet && pet.khachhang ? pet.khachhang : null;
            const ownerName = owner ? (owner.HoTen || owner.Ten || '-') : '-';
            const ownerPhone = owner ? (owner.SoDienThoai || owner.DienThoai || '') : '';

            // Vaccine
            const vac = item.vacxin || null;
            const vaccineName = vac && vac.dichvu ? (vac.dichvu.Ten || '-') : (vac && (vac.Ten || vac.TenVacXin) ? (vac.Ten || vac.TenVacXin) : '-');
            const vaccineCountry = vac ? (vac.NuocSanXuat || vac.NuocSX || '') : '';
            const vaccineDisplay = `${escapeHtml(vaccineName)}${vaccineCountry ? `<br><small class="text-muted">${escapeHtml(vaccineCountry)}</small>` : ''}`;

            // Dates
            const planned = item.NgayTiemDuKien || item.ThoiDiemTiem || null;
            const actual = item.NgayTiemThucTe || null;

            // Status
            const status = item.TrangThai || '-';
            let statusHtml = '';
            if (status === 'Đã tiêm') statusHtml = '<span class="badge bg-success">Đã tiêm</span>';
            else if (status === 'Chưa tiêm') statusHtml = '<span class="badge bg-warning text-dark">Chưa tiêm</span>';
            else if (status === 'Đã hủy') statusHtml = '<span class="badge bg-danger">Đã hủy</span>';
            else statusHtml = `<span class="badge bg-secondary">${escapeHtml(status)}</span>`;

            html += '<tr>';
            html += `<td>${escapeHtml(pk)}</td>`;
            html += `<td><strong>${escapeHtml(petName)}</strong><br><small class="text-muted">${escapeHtml(breedName)}</small></td>`;
            html += `<td>${escapeHtml(ownerName)}<br><small class="text-muted">${escapeHtml(ownerPhone)}</small></td>`;
            html += `<td>${vaccineDisplay}</td>`;
            html += `<td><span class="badge bg-info">${planned ? escapeHtml(formatDate(planned)) : '-'}</span></td>`;
            html += `<td>${actual ? `<span class="badge bg-success">${escapeHtml(formatDate(actual))}</span>` : '<span class="text-muted">-</span>'}</td>`;
            html += `<td>${statusHtml}</td>`;
            html += '<td class="text-center">';
            html += `<div class="btn-group btn-group-sm" role="group">`;
            if (status !== 'Đã hủy') {
                html += `<button class="btn btn-warning" title="Chỉnh sửa" aria-label="Chỉnh sửa" onclick="window.location.href='/admin/vaccination-schedules/${pk}/edit'">`;
                html += `<i class="fas fa-edit" aria-hidden="true"></i>`;
                html += `</button>`;
            }
            html += `</div>`;
            html += '</td>';
            html += '</tr>';
        });

        html += '</tbody></table></div>';

        if (typeof generatePaginationHTML === 'function' && pagination) {
            html += generatePaginationHTML(pagination);
        }

        container.innerHTML = html;
    }
};

// Simple HTML escape helper
function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

// Init on DOMContentLoaded
document.addEventListener('DOMContentLoaded', () => {
    if (typeof apiGet === 'function') {
        VaccinationSchedulesManager.init();
    }
});
