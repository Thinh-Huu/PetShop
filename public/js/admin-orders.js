/**
 * Admin Orders Management - Load and manage via API
 */

// Simple XSS-safe escaper for values inserted as HTML (used by table rendering)
function escapeHtml(str) {
    if (!str && str !== 0) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

const OrdersManager = {
    currentPage: 1,
    perPage: 10,
    searchQuery: '',
    statusFilter: '',
    orderFilter: 'newest',

    /**
     * Initialize
     */
    init() {
        this.loadOrders();
        this.loadStatistics();
        this.setupEventListeners();
    },

    /**
     * Setup event listeners
     */
    setupEventListeners() {
        // Search input
        const searchInput = document.getElementById('search-orders');
        if (searchInput) {
            searchInput.addEventListener('input', debounce((e) => {
                this.searchQuery = e.target.value;
                this.currentPage = 1;
                this.loadOrders();
            }, 500));
        }

        // Status filter
        const statusFilter = document.getElementById('filter-status');
        if (statusFilter) {
            statusFilter.addEventListener('change', (e) => {
                this.statusFilter = e.target.value;
                this.currentPage = 1;
                this.loadOrders();
            });
        }

        // Order filter (newest/oldest)
        const orderFilter = document.getElementById('filter-order');
        if (orderFilter) {
            orderFilter.value = this.orderFilter || 'newest';
            orderFilter.addEventListener('change', (e) => {
                this.orderFilter = e.target.value;
                this.currentPage = 1;
                this.loadOrders();
            });
        }

        // Pagination clicks
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('page-link') && e.target.dataset.page) {
                e.preventDefault();
                this.currentPage = parseInt(e.target.dataset.page);
                this.loadOrders();
            }
        });
    },

    /**
     * Load statistics
     */
    async loadStatistics() {
        try {
            const response = await apiGet('/admin/orders/statistics');

            if (response.success) {
                this.renderStatistics(response.data);
            }
        } catch (error) {
            console.error('Error loading statistics:', error);
        }
    },

    /**
     * Render statistics cards
     */
    renderStatistics(stats) {
        const container = document.getElementById('order-statistics');
        if (!container) return;

        const html = `
            <div class="row g-3">
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-primary">${stats.total}</h3>
                            <small class="text-muted">Tổng đơn</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-warning">${stats.pending}</h3>
                            <small class="text-muted">Chờ xác nhận</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-info">${stats.processing}</h3>
                            <small class="text-muted">Đang xử lý</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-primary">${stats.shipped}</h3>
                            <small class="text-muted">Đã giao</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-success">${stats.completed}</h3>
                            <small class="text-muted">Hoàn thành</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h3 class="text-danger">${stats.cancelled}</h3>
                            <small class="text-muted">Đã hủy</small>
                        </div>
                    </div>
                </div>
            </div>
        `;

        container.innerHTML = html;
    },

    /**
     * Load orders list
     */
    async loadOrders() {
        const container = document.getElementById('orders-table-container');
        if (!container) return;

        showLoading(container);

        try {
            const params = {
                page: this.currentPage,
                per_page: this.perPage
            };

            if (this.searchQuery) params.search = this.searchQuery;
            if (this.statusFilter) params.status = this.statusFilter;
            if (this.orderFilter) params.order = this.orderFilter;

            const response = await apiGet('/admin/orders', params);

            if (response.success) {
                this.renderOrdersTable(response.data, response.pagination);
            }
        } catch (error) {
            console.error('Error loading orders:', error);
            showError(container, 'Không thể tải danh sách đơn hàng');
        }
    },

    /**
     * Render orders table
     */
    renderOrdersTable(orders, pagination) {
        const container = document.getElementById('orders-table-container');
        if (!container) return;

        if (orders.length === 0) {
            container.innerHTML = '<div class="alert alert-info">Không tìm thấy đơn hàng nào</div>';
            return;
        }

        let html = '<table class="table table-bordered table-hover align-middle">';
        html += '<thead class="table-light"><tr>';
        html += '<th style="width: 60px">#</th>';
        html += '<th>Khách hàng</th>';
        html += '<th>SĐT</th>';
        html += '<th style="width: 150px">Ngày đặt</th>';
        html += '<th style="width: 150px">Tổng tiền</th>';
        html += '<th>Phương thức TT</th>';
        html += '<th>Địa chỉ giao</th>';
        html += '<th>Ghi chú</th>';
        html += '<th style="width: 180px">Trạng thái</th>';
        html += '<th style="width: 150px">Thao tác</th>';
        html += '</tr></thead><tbody>';

        orders.forEach(order => {
            const customerName = order.khachhang?.HoTen || 'N/A';
            const customerPhone = order.khachhang?.taikhoan?.SoDienThoai || order.khachhang?.SoDienThoai || '';
            const ngayDat = formatDate(order.NgayDat, 'datetime');

            html += '<tr>';
            html += `<td><strong>#${order.DonHangID}</strong></td>`;
            html += `<td class="text-truncate-cell" title="${escapeHtml(customerName)}">${escapeHtml(customerName)}</td>`;
            html += `<td><small class="text-muted">${escapeHtml(customerPhone)}</small></td>`;
            html += `<td>${ngayDat}</td>`;
            html += `<td><strong>${formatCurrency(order.TongTien)}</strong></td>`;
            html += `<td class="text-truncate-cell" title="${escapeHtml(order.PhuongThucTT || (order.thanhtoan?.PhuongThucThanhToan || ''))}">${escapeHtml(order.PhuongThucTT || (order.thanhtoan?.PhuongThucThanhToan || ''))}</td>`;
            html += `<td class="text-truncate-cell" title="${escapeHtml(order.DiaChiGiaoHang || '')}">${escapeHtml(order.DiaChiGiaoHang || '')}</td>`;
            html += `<td class="text-truncate-cell" title="${escapeHtml(order.GhiChuKhachHang || '')}">${escapeHtml(order.GhiChuKhachHang || '')}</td>`;
            html += `<td>${this.getStatusBadge(order.TrangThaiText || order.TrangThaiDonHang)}</td>`;
            html += `<td>
                <button class="btn btn-sm btn-info" onclick="OrdersManager.viewOrder(${order.DonHangID})" title="Xem chi tiết">
                    <i class="fas fa-eye"></i>
                </button>
                <button class="btn btn-sm btn-warning" onclick="OrdersManager.changeStatus(${order.DonHangID}, '${order.TrangThaiText || order.TrangThaiDonHang}')" title="Đổi trạng thái">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-success" onclick="OrdersManager.printOrder(${order.DonHangID})" title="In hóa đơn">
                    <i class="fas fa-print"></i>
                </button>
            </td>`;
            html += '</tr>';
        });

        html += '</tbody></table>';

        // Add pagination
        if (pagination.last_page > 1) {
            html += generatePaginationHTML(pagination);
        }

        container.innerHTML = html;
    },

    /**
     * Get status badge HTML
     */
    getStatusBadge(status) {
        const statusConfig = {
            'Chờ xác nhận': 'bg-warning',
            'Đang xử lý': 'bg-info',
            'Đã giao': 'bg-primary',
            'Hoàn thành': 'bg-success',
            'Đã hủy': 'bg-danger'
        };

        const badgeClass = statusConfig[status] || 'bg-secondary';
        return `<span class="badge ${badgeClass}">${status}</span>`;
    },

    /**
     * View order details
     */
    async viewOrder(orderId) {
        try {
            const response = await apiGet(`/admin/orders/${orderId}`);

            if (response.success) {
                this.showOrderModal(response.data);
            }
        } catch (error) {
            console.error('Error loading order:', error);
            showErrorMessage('Không thể tải thông tin đơn hàng');
        }
    },

    /**
     * Show order details modal
     */
    showOrderModal(order) {
        let itemsHtml = '';
        let totalAmount = 0;

        if (order.chitietdonhang && order.chitietdonhang.length > 0) {
            order.chitietdonhang.forEach(item => {
                // ChiTietDonHang stores `GiaBan` as the unit price AFTER discount
                // and `GiamGia` as the absolute discount amount per unit.
                // Reconstruct original price as (unit after discount + discount).
                const unitAfterDiscount = item.GiaBan || item.DonGia || item.Gia || 0;
                const discount = item.GiamGia || 0;
                const originalPrice = Number(unitAfterDiscount) + Number(discount);
                const discountedUnit = Math.max(0, Number(unitAfterDiscount));
                const quantity = item.SoLuong || 0;
                const itemTotal = discountedUnit * quantity;
                totalAmount += itemTotal;

                itemsHtml += `
                    <tr>
                        <td>${item.sanpham?.Ten || 'N/A'}</td>
                        <td class="text-center">${quantity}</td>
                        <td class="text-end">${formatCurrency(originalPrice)}</td>
                        <td class="text-end">${formatCurrency(discountedUnit)}</td>
                        <td class="text-end"><strong>${formatCurrency(itemTotal)}</strong></td>
                    </tr>
                `;
            });
        }

        const modalHtml = `
            <div class="modal fade" id="orderDetailModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Chi tiết đơn hàng #${order.DonHangID}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6>Thông tin khách hàng</h6>
                                    <p class="mb-1"><strong>Họ tên:</strong> ${order.khachhang?.HoTen || 'N/A'}</p>
                                    <p class="mb-1"><strong>SĐT:</strong> ${order.khachhang?.taikhoan?.SoDienThoai || order.khachhang?.SoDienThoai || 'N/A'}</p>
                                    <p class="mb-1"><strong>Email:</strong> ${order.khachhang?.taikhoan?.Email || 'N/A'}</p>
                                    <p class="mb-1"><strong>Địa chỉ:</strong> ${order.DiaChiGiaoHang || order.khachhang?.DiaChiGiaoHang || 'N/A'}</p>
                                </div>
                                <div class="col-md-6">
                                    <h6>Thông tin đơn hàng</h6>
                                    <p class="mb-1"><strong>Mã đơn:</strong> #${order.DonHangID}</p>
                                    <p class="mb-1"><strong>Ngày đặt:</strong> ${formatDate(order.NgayDat, 'datetime')}</p>
                                    <p class="mb-1"><strong>Trạng thái:</strong> ${this.getStatusBadge(order.TrangThaiText || order.TrangThaiDonHang)}</p>
                                </div>
                            </div>
                            
                            <h6>Chi tiết sản phẩm/dịch vụ</h6>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Tên</th>
                                        <th width="100" class="text-center">Số lượng</th>
                                        <th width="150" class="text-end">Giá gốc</th>
                                        <th width="150" class="text-end">Giá sau khi giảm</th>
                                        <th width="150" class="text-end">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${itemsHtml}
                                </tbody>
                                <tfoot>
                                                        <tr>
                                                            <td colspan="4" class="text-end"><strong>Tổng cộng:</strong></td>
                                                            <td class="text-end"><strong class="text-primary">${formatCurrency(totalAmount)}</strong></td>
                                                        </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                            <button type="button" class="btn btn-success" onclick="OrdersManager.printOrder(${order.DonHangID})">
                                <i class="fas fa-print"></i> In hóa đơn
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Remove existing modal
        const existingModal = document.getElementById('orderDetailModal');
        if (existingModal) existingModal.remove();

        // Add and show modal
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        const modal = new bootstrap.Modal(document.getElementById('orderDetailModal'));
        modal.show();
    },

    /**
     * Change order status
     */
    async changeStatus(orderId, currentStatus) {
        const statuses = ['Chờ xác nhận', 'Đang xử lý', 'Đã giao', 'Hoàn thành', 'Đã hủy'];

        if (typeof Swal === 'undefined') {
            // Fallback without Swal
            const newStatus = prompt(`Nhập trạng thái mới (hiện tại: ${currentStatus}):\n\n` + statuses.map((s, i) => `${i + 1}. ${s}`).join('\n'));
            if (!newStatus) return;

            const statusIndex = parseInt(newStatus) - 1;
            const selectedStatus = statuses[statusIndex] || newStatus;

            if (!statuses.includes(selectedStatus)) {
                alert('Trạng thái không hợp lệ!');
                return;
            }

            try {
                const response = await apiPut(`/api/v1/admin/orders/${orderId}/status`, {
                    TrangThaiDonHang: selectedStatus
                });

                if (response.success) {
                    alert('Đã cập nhật trạng thái đơn hàng');
                    this.loadOrders();
                }
            } catch (error) {
                console.error('Error updating status:', error);
                alert('Lỗi: ' + (error.message || 'Không thể cập nhật trạng thái'));
            }
            return;
        }

        let optionsHtml = '';
        statuses.forEach(status => {
            optionsHtml += `<option value="${status}" ${status === currentStatus ? 'selected' : ''}>${status}</option>`;
        });

        const result = await Swal.fire({
            title: 'Thay đổi trạng thái đơn hàng',
            html: `
                <select id="newStatus" class="form-select">
                    ${optionsHtml}
                </select>
            `,
            showCancelButton: true,
            confirmButtonText: 'Cập nhật',
            cancelButtonText: 'Hủy',
            preConfirm: () => {
                return document.getElementById('newStatus').value;
            }
        });

        if (result.isConfirmed && result.value) {
            try {
                const response = await apiPut(`/admin/orders/${orderId}/status`, {
                    TrangThaiDonHang: result.value
                });

                if (response.success) {
                    showSuccessMessage('Cập nhật trạng thái thành công');
                    this.loadOrders();
                    this.loadStatistics();
                }
            } catch (error) {
                console.error('Error updating status:', error);
                showErrorMessage(error.message || 'Không thể cập nhật trạng thái');
            }
        }
    },

    /**
     * Print order
     */
    printOrder(orderId) {
        window.open(`/admin/orders/${orderId}/print`, '_blank');
    },

    /**
     * Delete order
     */
    async deleteOrder(orderId) {
        // Deletion disabled: this function kept as no-op to avoid accidental calls.
        console.warn('Orders deletion is disabled by policy. deleteOrder was called with', orderId);
    }
};

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('orders-table-container')) {
        OrdersManager.init();
    }
});
