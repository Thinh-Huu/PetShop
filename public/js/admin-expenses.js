// admin-expenses.js
// AJAX-driven expenses list for admin with instant search/filter and pagination

document.addEventListener('DOMContentLoaded', function () {
    const root = document.getElementById('expenses-table-container');
    if (!root) return;

    const searchInput = document.getElementById('expenses-search');
    const typeSelect = document.getElementById('expenses-type');
    const dateFromInput = document.getElementById('expenses-date-from');
    const dateToInput = document.getElementById('expenses-date-to');
    const totalExpenseEl = document.getElementById('total-expense-amount');

    let currentPage = 1;
    let perPage = 15;
    let currentSearch = '';
    let currentType = '';
    let currentDateFrom = '';
    let currentDateTo = '';

    function renderLoader() {
        root.innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i><p class="mt-2">Đang tải...</p></div>';
    }

    function renderError(msg) {
        root.innerHTML = `<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> ${msg}</div>`;
    }

    function getBadgeColor(type) {
        const colors = {
            'Lương': 'primary',
            'Nhập hàng': 'success',
            'Điện nước': 'info',
            'Tiện ích': 'info',
            'Bảo trì': 'warning',
            'Sửa chữa': 'warning',
            'Quảng cáo': 'purple',
            'Marketing': 'purple',
            'Vệ sinh': 'secondary',
            'Thuê mặt bằng': 'secondary',
            'Khác': 'secondary'
        };
        return colors[type] || 'secondary';
    }

    function generateRows(items) {
        if (!Array.isArray(items) || items.length === 0) {
            return '<div class="alert alert-info">Không có chi phí nào.</div>';
        }

        let html = '';
        html += '<div class="table-responsive">';
        html += '<table class="table table-hover align-middle">';
        html += '<thead class="table-light"><tr>' +
            '<th>Ngày</th>' +
            '<th>Loại</th>' +
            '<th>Tên chi phí</th>' +
            '<th>Số tiền</th>' +
            '<th>Người thực hiện</th>' +
            '<th>Nhân viên</th>' +
            '<th>File</th>' +
            '<th>Thao tác</th>' +
            '</tr></thead>';
        html += '<tbody>';

        items.forEach(exp => {
            const badgeColor = getBadgeColor(exp.LoaiChiPhi);
            const date = exp.NgayChiPhi ? formatDate(exp.NgayChiPhi) : '';
            const amount = exp.SoTien ? formatCurrency(exp.SoTien) : '0đ';
            const description = exp.MoTa ? (exp.MoTa.length > 50 ? exp.MoTa.substring(0, 50) + '...' : exp.MoTa) : '';
            
            html += '<tr>';
            html += `<td>${date}</td>`;
            html += `<td><span class="badge bg-${badgeColor}">${exp.LoaiChiPhi || '-'}</span></td>`;
            html += `<td><strong>${exp.TenChiPhi || '-'}</strong>${description ? '<br><small class="text-muted">' + description + '</small>' : ''}</td>`;
            html += `<td><strong class="text-danger">${amount}</strong></td>`;
            html += `<td>${exp.NguoiThucHien || '-'}</td>`;
            html += `<td>${exp.NhanVienHoTen || '-'}</td>`;
            html += `<td>${exp.FileDinhKem ? '<a href="/storage/' + exp.FileDinhKem + '" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-file-download"></i></a>' : '-'}</td>`;
            html += `<td>`;
            html += `<a href="/admin/expenses/${exp.ChiPhiID}/edit" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i></a>`;
            html += `<button class="btn btn-sm btn-danger btn-delete" data-id="${exp.ChiPhiID}"><i class="fas fa-trash"></i></button>`;
            html += `</td>`;
            html += '</tr>';
        });

        html += '</tbody></table></div>';
        return html;
    }

    function renderPagination(pagination) {
        if (!pagination || pagination.last_page <= 1) return '';
        return generatePaginationHTML(pagination);
    }

    async function loadExpenses(page = 1) {
        currentPage = page;
        renderLoader();
        try {
            const params = { page: page, per_page: perPage };
            if (currentSearch) params.search = currentSearch;
            if (currentType) params.type = currentType;
            if (currentDateFrom) params.date_from = currentDateFrom;
            if (currentDateTo) params.date_to = currentDateTo;

            const res = await apiGet('/admin/expenses', params);
            const items = (res.data || []);
            const pagination = res.pagination || null;
            const totalExpense = res.total_expense || 0;

            let html = generateRows(items);
            html += renderPagination(pagination);

            root.innerHTML = html;

            // Update total expense
            if (totalExpenseEl) {
                totalExpenseEl.textContent = formatCurrency(totalExpense);
            }

            // Attach delete handlers
            root.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', async function () {
                    const id = this.dataset.id;
                    if (typeof Swal !== 'undefined') {
                        const result = await Swal.fire({
                            title: 'Xóa chi phí?',
                            text: 'Hành động này sẽ xóa vĩnh viễn bản ghi.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Xóa',
                            cancelButtonText: 'Hủy',
                            confirmButtonColor: '#d33'
                        });
                        if (!result.isConfirmed) return;
                    } else {
                        if (!confirm('Xóa chi phí?')) return;
                    }

                    try {
                        await apiDelete(`/admin/expenses/${id}`);
                        showSuccessMessage('Xóa thành công');
                        loadExpenses(currentPage);
                    } catch (err) {
                        showErrorMessage(err.message || 'Không thể xóa chi phí');
                    }
                });
            });

            // Wire pagination clicks
            handlePagination((p) => loadExpenses(p), '#expenses-table-container');
        } catch (err) {
            console.error(err);
            renderError(err.message || 'Không thể tải danh sách chi phí');
        }
    }

    // Wire filters
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function () {
            currentSearch = this.value.trim();
            loadExpenses(1);
        }, 400));
    }

    if (typeSelect) {
        typeSelect.addEventListener('change', function () {
            currentType = this.value;
            loadExpenses(1);
        });
    }

    if (dateFromInput) {
        dateFromInput.addEventListener('change', function () {
            currentDateFrom = this.value;
            loadExpenses(1);
        });
    }

    if (dateToInput) {
        dateToInput.addEventListener('change', function () {
            currentDateTo = this.value;
            loadExpenses(1);
        });
    }

    // Initial load
    loadExpenses(1);
});

