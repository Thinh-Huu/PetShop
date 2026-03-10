// admin-vaccines.js
// AJAX-driven vaccines list for admin with instant search/filter and pagination

document.addEventListener('DOMContentLoaded', function () {
    const root = document.getElementById('vaccines-table-container');
    if (!root) return;

    const searchInput = document.getElementById('search-vaccines');
    const filterForm = document.getElementById('vaccines-filter-form');
    const dateFromInput = document.getElementById('date-from');
    const dateToInput = document.getElementById('date-to');
    const priceMinInput = document.getElementById('price-min');
    const priceMaxInput = document.getElementById('price-max');

    let currentPage = 1;
    let perPage = 15;
    let currentSearch = searchInput ? searchInput.value.trim() : '';
    let currentDateFrom = dateFromInput ? dateFromInput.value : '';
    let currentDateTo = dateToInput ? dateToInput.value : '';
    let currentPriceMin = priceMinInput ? priceMinInput.value : '';
    let currentPriceMax = priceMaxInput ? priceMaxInput.value : '';

    function renderLoader() {
        root.innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i><p class="mt-2">Đang tải...</p></div>';
    }

    function renderError(msg) {
        root.innerHTML = `<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> ${msg}</div>`;
    }

    function generateRows(items) {
        if (!Array.isArray(items) || items.length === 0) {
            return '<div class="alert alert-info">Không có vaccine nào.</div>';
        }

        let html = '';
        html += '<div class="table-responsive">';
        html += '<table class="table table-hover align-middle">';
        html += '<thead class="table-light"><tr>' +
            '<th style="width:80px">#</th>' +
            '<th>Tên vắc-xin</th>' +
            '<th style="width:140px">Nước SX</th>' +
            '<th style="width:120px">Ngày SX</th>' +
            '<th style="width:140px">Hạn sử dụng</th>' +
            '<th style="width:120px">Giá</th>' +
            '<th style="width:160px">Thao tác</th>' +
            '</tr></thead>';
        html += '<tbody>';

        items.forEach(v => {
            html += '<tr>';
            html += `<td>${v.VacXinID}</td>`;
            html += `<td>${v.Ten || 'N/A'}</td>`;
            html += `<td>${v.NuocSanXuat || ''}</td>`;
            html += `<td>${v.NgaySanXuat ? formatDate(v.NgaySanXuat) : ''}</td>`;
            html += `<td>${v.ThoiHanSuDung ? formatDate(v.ThoiHanSuDung) : ''}</td>`;
            html += `<td>${v.GiaBan ? formatCurrency(v.GiaBan) : '-'}</td>`;
            html += `<td>`;
            html += `<a href="/admin/vaccines/${v.VacXinID}/edit" class="btn btn-sm btn-warning me-1">Sửa</a>`;
            html += `<button class="btn btn-sm btn-danger btn-delete" data-id="${v.VacXinID}">Xóa</button>`;
            html += `</td>`;
            html += '</tr>';
        });

        html += '</tbody></table></div>';
        return html;
    }

    function renderPagination(pagination) {
        return generatePaginationHTML(pagination);
    }

    async function loadVaccines(page = 1) {
        currentPage = page;
        renderLoader();
        try {
            const params = { page: page, per_page: perPage };
            if (currentSearch) params.search = currentSearch;
            if (currentDateFrom) params.date_from = currentDateFrom;
            if (currentDateTo) params.date_to = currentDateTo;
            if (currentPriceMin) params.price_min = currentPriceMin;
            if (currentPriceMax) params.price_max = currentPriceMax;

            const res = await apiGet('/admin/vaccines', params);
            const items = (res.data || []);
            const pagination = res.pagination || null;

            let html = generateRows(items);
            html += renderPagination(pagination);

            root.innerHTML = html;

            // Attach delete handlers
            root.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', async function () {
                    const id = this.dataset.id;
                    if (typeof Swal !== 'undefined') {
                        const result = await Swal.fire({
                            title: 'Xóa vaccine?',
                            text: 'Hành động này sẽ xóa vĩnh viễn bản ghi.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Xóa',
                            cancelButtonText: 'Hủy',
                            confirmButtonColor: '#d33'
                        });
                        if (!result.isConfirmed) return;
                    } else {
                        if (!confirm('Xóa vaccine?')) return;
                    }

                    try {
                        await apiDelete(`/admin/vaccines/${id}`);
                        showSuccessMessage('Xóa thành công');
                        loadVaccines(currentPage);
                    } catch (err) {
                        showErrorMessage(err.message || 'Không thể xóa vaccine');
                    }
                });
            });

            // Wire pagination clicks
            handlePagination((p) => loadVaccines(p), '#vaccines-table-container');
        } catch (err) {
            console.error(err);
            renderError(err.message || 'Không thể tải danh sách vaccine');
        }
    }

    // Wire filters: search debounce and select change
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function () {
            currentSearch = this.value.trim();
            loadVaccines(1);
        }, 400));
    }

    if (dateFromInput) {
        dateFromInput.addEventListener('change', function () {
            currentDateFrom = this.value;
            loadVaccines(1);
        });
    }

    if (dateToInput) {
        dateToInput.addEventListener('change', function () {
            currentDateTo = this.value;
            loadVaccines(1);
        });
    }

    if (priceMinInput) {
        priceMinInput.addEventListener('input', debounce(function () {
            currentPriceMin = this.value;
            loadVaccines(1);
        }, 400));
    }

    if (priceMaxInput) {
        priceMaxInput.addEventListener('input', debounce(function () {
            currentPriceMax = this.value;
            loadVaccines(1);
        }, 400));
    }

    // Initial load
    loadVaccines(1);
});
