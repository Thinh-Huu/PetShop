/**
 * Admin Customers Management - API Version
 */

let currentPage = 1;
let searchQuery = '';

// Debounce helper
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// XSS-safe escaper used when inserting raw JSON into the DOM for debugging
function escapeHtml(str) {
    if (!str && str !== 0) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

// Show loading indicator
function showLoading(element) {
    if (element) {
        element.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p class="mt-2">Đang tải...</p>
                </td>
            </tr>
        `;
    }
}

// Initialize when DOM loaded
document.addEventListener('DOMContentLoaded', function() {
    loadStatistics();
    loadCustomers();
    setupEventListeners();
});

// Setup event listeners
function setupEventListeners() {
    // Search with debounce
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function(e) {
            searchQuery = e.target.value.trim();
            currentPage = 1;
            loadCustomers();
        }, 500));
    }
    
    // Edit form submit
    const editForm = document.getElementById('editCustomerForm');
    if (editForm) {
        editForm.addEventListener('submit', handleEditSubmit);
    }
}

// Load statistics
async function loadStatistics() {
    try {
        const data = await apiGet('/api/v1/admin/customers/statistics');
        
        if (data && data.success) {
            const stats = data.data || {};
            // Use safe defaults to avoid runtime errors if keys are missing
            updateStatCard('totalCustomers', Number.parseInt(stats.total) || 0);
            updateStatCard('newThisMonth', Number.parseInt(stats.new_this_month) || 0);
            updateStatCard('withOrders', Number.parseInt(stats.with_orders) || 0);
            updateStatCard('withPets', Number.parseInt(stats.with_pets) || 0);
            updateStatCard('activeCustomers', Number.parseInt(stats.active) || 0);
        } else {
            // If API returned an error-like payload, clear stats to 0
            updateStatCard('totalCustomers', 0);
            updateStatCard('newThisMonth', 0);
            updateStatCard('withOrders', 0);
            updateStatCard('withPets', 0);
            updateStatCard('activeCustomers', 0);
            console.warn('Statistics API did not return success:', data);
        }
    } catch (error) {
        console.error('Error loading statistics:', error);
        // Defensive fallback: show zeros so cards don't stay as '-'
        updateStatCard('totalCustomers', 0);
        updateStatCard('newThisMonth', 0);
        updateStatCard('withOrders', 0);
        updateStatCard('withPets', 0);
        updateStatCard('activeCustomers', 0);
    }
}

// Update stat card
function updateStatCard(id, value) {
    const element = document.getElementById(id);
    if (element) {
        element.textContent = value.toLocaleString();
    }
}

// Load customers list
async function loadCustomers() {
    const tableBody = document.getElementById('customersTableBody');
    if (!tableBody) return;
    
    showLoading(tableBody);
    
    try {
        const params = {
            page: currentPage,
            per_page: 15,
            search: searchQuery
        };
        
        const data = await apiGet('/api/v1/admin/customers', params);
        
        if (data.success) {
            renderCustomersTable(data.data);
            updatePagination(data.pagination);
        } else {
            showError(tableBody, data.message);
        }
    } catch (error) {
        showError(tableBody, 'Không thể tải danh sách khách hàng');
        console.error('Error loading customers:', error);
    }
}

// Render customers table
function renderCustomersTable(customers) {
    const tableBody = document.getElementById('customersTableBody');
    
    if (customers.length === 0) {
        tableBody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center py-4">
                    <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                    <p class="mt-2 mb-0">Không tìm thấy khách hàng</p>
                </td>
            </tr>
        `;
        return;
    }
    
    tableBody.innerHTML = customers.map(customer => {
        const hoTen = escapeHtml(customer.HoTen || '');
        const email = customer.taikhoan ? escapeHtml(customer.taikhoan.Email || '') : '';
        const diaChi = escapeHtml(customer.DiaChi || '-');
        return `
        <tr>
            <td>${customer.KhachHangID}</td>
            <td class="text-truncate-cell" title="${hoTen}${email ? ' - ' + email : ''}">
                <strong>${hoTen}</strong>
                ${email ? `<br><small class="text-muted">${email}</small>` : ''}
            </td>
            <td>${customer.SoDienThoai || customer.taikhoan?.SoDienThoai || '-'}</td>
            <td class="text-truncate-cell" title="${diaChi}">
                <small>${diaChi}</small>
            </td>
            <td class="text-center">
                <span class="badge bg-info">${customer.total_pets || 0}</span>
            </td>
            <td class="text-center">
                <span class="badge bg-primary">${customer.total_orders || 0}</span>
            </td>
            <td class="text-end">
                <strong>${formatCurrency(customer.total_spent || 0)}</strong>
            </td>
            <td>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-info" onclick="viewCustomer(${customer.KhachHangID})" title="Xem chi tiết" aria-label="Xem chi tiết">
                        <i class="fas fa-eye" aria-hidden="true"></i>
                    </button>
                    <button class="btn btn-warning" onclick="editCustomer(${customer.KhachHangID})" title="Chỉnh sửa" aria-label="Chỉnh sửa">
                        <i class="fas fa-edit" aria-hidden="true"></i>
                    </button>
                    <button class="btn btn-danger" onclick="deleteCustomer(${customer.KhachHangID})" title="Xóa" aria-label="Xóa">
                        <i class="fas fa-trash" aria-hidden="true"></i>
                    </button>
                </div>
            </td>
        </tr>
    `;
    }).join('');
}

// Update pagination
function updatePagination(pagination) {
    const container = document.getElementById('paginationContainer');
    if (!container) return;
    
    container.innerHTML = generatePaginationHTML(pagination, (page) => {
        currentPage = page;
        loadCustomers();
    });
}

// View customer details
async function viewCustomer(id) {
    try {
        const data = await apiGet(`/api/v1/admin/customers/${id}`);
        
        if (data.success) {
            showCustomerModal(data.data);
        } else {
            const msg = data.message || 'Không thể tải thông tin khách hàng';
            Swal.fire('Lỗi', msg, 'error');
        }
    } catch (error) {
        // Try to extract a meaningful message from the thrown error object
        const msg = (error && (error.message || (error.data && error.data.message))) || 'Không thể tải thông tin khách hàng';
        Swal.fire('Lỗi', msg, 'error');
        console.error('Error loading customer:', error);
    }
}

// Show customer modal
function showCustomerModal(customer) {
    const modal = new bootstrap.Modal(document.getElementById('viewCustomerModal'));
    
    // Basic info
    document.getElementById('viewCustomerName').textContent = customer.HoTen;
    document.getElementById('viewCustomerEmail').textContent = customer.taikhoan?.Email || '-';
    document.getElementById('viewCustomerPhone').textContent = customer.SoDienThoai || customer.taikhoan?.SoDienThoai || '-';
    document.getElementById('viewCustomerAddress').textContent = customer.DiaChi || '-';
    document.getElementById('viewCustomerShippingAddress').textContent = customer.DiaChiGiaoHang || '-';
    
    // Update avatar
    const avatarEl = document.getElementById('viewCustomerAvatar');
    if (avatarEl) {
        const avatarUrl = customer.AnhDaiDienURL || customer.taikhoan?.AnhDaiDienURL || '';
        if (avatarUrl) {
            avatarEl.innerHTML = `<img src="${escapeHtml(avatarUrl)}" alt="avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;" onerror="this.onerror=null; this.outerHTML='<i class=\\'fas fa-user\\'></i>';">`;
        } else {
            const initial = customer.HoTen ? customer.HoTen.charAt(0).toUpperCase() : '?';
            avatarEl.innerHTML = initial;
            avatarEl.style.fontSize = '22px';
        }
    }
    // Join date removed from modal by design
    
    // Statistics
    document.getElementById('viewTotalPets').textContent = customer.total_pets || 0;
    document.getElementById('viewTotalOrders').textContent = customer.total_orders || 0;
    document.getElementById('viewTotalSpent').textContent = formatCurrency(customer.total_spent || 0);
    document.getElementById('viewTotalAppointments').textContent = customer.total_appointments || 0;
    
    // Pets list
    const petsTable = document.getElementById('viewCustomerPets');
    if (customer.thucungs && customer.thucungs.length > 0) {
        petsTable.innerHTML = customer.thucungs.map(pet => `
            <tr>
                <td>${pet.TenThuCung || '-'}</td>
                <td>${pet.giongloai?.TenGiongLoai || '-'}</td>
                <td>${pet.GioiTinh || '-'}</td>
                <td>${getAgeFromDate(pet.NgaySinh) || '-'}</td>
            </tr>
        `).join('');
    } else {
        petsTable.innerHTML = '<tr><td colspan="4" class="text-center">Chưa có thú cưng</td></tr>';
    }
    
    // Orders list
    const ordersTable = document.getElementById('viewCustomerOrders');
    if (customer.donhangs && customer.donhangs.length > 0) {
        // Show all orders (newest first) — frontend no longer truncates to 5
        ordersTable.innerHTML = customer.donhangs.map(order => `
            <tr>
                <td>${order.DonHangID}</td>
                <td>${formatDate(order.NgayDat)}</td>
                <td>${formatCurrency(order.TongTien)}</td>
                <td>
                    <span class="badge ${getStatusBadgeClass(order.TrangThaiText || order.TrangThaiDonHang)}">
                        ${order.TrangThaiText || order.TrangThaiDonHang}
                    </span>
                </td>
            </tr>
        `).join('');
    } else {
        ordersTable.innerHTML = '<tr><td colspan="4" class="text-center">Chưa có đơn hàng</td></tr>';
    }

    // Appointments list (datlich)
    const appointmentsTable = document.getElementById('viewCustomerAppointments');
    if (appointmentsTable) {
        try {
            // Coerce datlich to an array in case backend returns an object or keyed collection
            const datlichRaw = customer.datlich || [];
            const datlich = Array.isArray(datlichRaw) ? datlichRaw : Object.values(datlichRaw);

            console.debug('[admin-customers] datlich length for customer', customer.KhachHangID, datlich.length);

            if (datlich && datlich.length > 0) {
                // Build rows defensively supporting alternate key names
                const rows = datlich.slice(0, 10).map(app => {
                    const id = app.DatLichID || app.DatLichId || app.id || '';
                    const time = app.ThoiGianHen || app.ThoiGian || app.time || '';
                    const serviceName = (app.dichvu && (app.dichvu.TenDichVu || app.dichvu.ten)) ? (app.dichvu.TenDichVu || app.dichvu.ten) : (app.LoaiDatLich || app.loaiDatLich || '-');
                    const status = app.TrangThaiLich || app.trangThaiLich || app.status || '-';

                    return `
                        <tr data-id="${id}" class="appointment-row" style="cursor:pointer">
                            <td>${id}</td>
                            <td>${formatDate(time)}</td>
                            <td>${serviceName}</td>
                            <td><span class="badge ${getAppointmentBadgeClass(status)}">${status}</span></td>
                        </tr>
                    `;
                }).join('');

                if (rows && rows.trim().length > 0) {
                    appointmentsTable.innerHTML = rows;
                } else {
                    // Fallback: show raw JSON to help debugging
                    appointmentsTable.innerHTML = `<tr><td colspan="4" class="text-start"><pre style="white-space:pre-wrap;">${escapeHtml(JSON.stringify(datlich, null, 2))}</pre></td></tr>`;
                }

                // Attach click handlers to navigate to appointment detail page
                appointmentsTable.querySelectorAll('tr[data-id]').forEach(tr => {
                    tr.addEventListener('click', () => {
                        const id = tr.getAttribute('data-id');
                        if (id) window.location.href = `/admin/appointments/${id}`;
                    });
                });
            } else {
                appointmentsTable.innerHTML = '<tr><td colspan="4" class="text-center">Chưa có lịch hẹn</td></tr>';
            }
        } catch (err) {
            console.error('Error rendering appointments for customer', customer.KhachHangID, err);
            appointmentsTable.innerHTML = '<tr><td colspan="4" class="text-center">Lỗi khi tải lịch hẹn</td></tr>';
        }
    }
    
    modal.show();
    // Load vaccination schedules for this customer (by customer id)
    loadCustomerVaccinations(customer.KhachHangID);
}

// Load vaccination schedules for a given customer and render into the customer modal
async function loadCustomerVaccinations(customerId) {
    const tbody = document.getElementById('viewCustomerVaccinations');
    if (!tbody) return;

    // show loading row
    tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3"><i class="fas fa-spinner fa-spin"></i> Đang tải...</td></tr>';

    try {
        const res = await apiGet('/api/v1/admin/vaccination-schedules', { customer_id: customerId, per_page: 100 });
        let items = [];
        if (res && res.success) {
            if (Array.isArray(res.data)) items = res.data;
            else if (res.data && Array.isArray(res.data.data)) items = res.data.data;
            else if (res.data && Array.isArray(res.data.items)) items = res.data.items;
            else if (res.data && Array.isArray(res.data)) items = res.data;
        }

        if (!items || items.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3">Chưa có lịch tiêm</td></tr>';
            return;
        }

        const rows = items.map(sch => {
            const pet = sch.thucung || sch.pet || {};
            const petName = pet.TenThuCung || pet.Ten || '-';
            const vaccine = (sch.vacxin && sch.vacxin.dichvu && sch.vacxin.dichvu.Ten) ? sch.vacxin.dichvu.Ten : (sch.vacxin && (sch.vacxin.Ten || sch.vacxin.TenVacXin) ? (sch.vacxin.Ten || sch.vacxin.TenVacXin) : '-');
            const planned = sch.NgayTiemDuKien || sch.ThoiDiemTiem || '';
            const actual = sch.NgayTiemThucTe || '';
            const status = sch.TrangThai || '-';
            const id = sch.LichTiemID || sch.LichID || sch.id || '';

            const statusBadge = (status === 'Đã tiêm') ? '<span class="badge bg-success">Đã tiêm</span>' : (status === 'Chưa tiêm' ? '<span class="badge bg-warning text-dark">Chưa tiêm</span>' : (status === 'Đã hủy' ? '<span class="badge bg-danger">Đã hủy</span>' : `<span class="badge bg-secondary">${escapeHtml(status)}</span>`));

            return `
                <tr>
                    <td>${escapeHtml(petName)}</td>
                    <td>${escapeHtml(vaccine)}</td>
                    <td>${planned ? escapeHtml(formatDate(planned)) : '-'}</td>
                    <td>${actual ? escapeHtml(formatDate(actual)) : '-'}</td>
                    <td>${statusBadge}</td>
                    <td class="text-end">
                        <a href="/admin/vaccination-schedules/${id}/edit?from=customer_modal&customer_id=${customerId}" 
                           class="btn btn-sm btn-outline-primary"
                           onclick="event.preventDefault(); const url = this.href; const modalEl = document.getElementById('viewCustomerModal'); const modal = modalEl ? bootstrap.Modal.getInstance(modalEl) : null; if (modal) { modal.hide(); setTimeout(() => { window.location.href = url; }, 300); } else { window.location.href = url; } return false;">
                            Chi tiết
                        </a>
                    </td>
                </tr>
            `;
        }).join('');

        tbody.innerHTML = rows;
    } catch (err) {
        console.error('Error loading customer vaccinations', err);
        tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3">Lỗi khi tải lịch tiêm</td></tr>';
    }
}

// Appointment badge class
function getAppointmentBadgeClass(status) {
    const classes = {
        'Chờ xác nhận': 'bg-warning',
        'Đã xác nhận': 'bg-info',
        'Hoàn thành': 'bg-success',
        'Đã hủy': 'bg-danger'
    };
    return classes[status] || 'bg-secondary';
}

// Get status badge class
function getStatusBadgeClass(status) {
    const classes = {
        'Chờ xử lý': 'bg-warning',
        'Đang xử lý': 'bg-info',
        'Đang giao': 'bg-primary',
        'Hoàn thành': 'bg-success',
        'Đã hủy': 'bg-danger'
    };
    return classes[status] || 'bg-secondary';
}

// Compute age in years from a date string (YYYY-MM-DD or ISO)
function getAgeFromDate(dateString) {
    if (!dateString) return null;
    const d = new Date(dateString);
    if (isNaN(d)) return null;
    const now = new Date();
    let age = now.getFullYear() - d.getFullYear();
    const m = now.getMonth() - d.getMonth();
    if (m < 0 || (m === 0 && now.getDate() < d.getDate())) {
        age--;
    }
    return age >= 0 ? age : null;
}

// Edit customer
async function editCustomer(id) {
    try {
        const data = await apiGet(`/api/v1/admin/customers/${id}`);
        
        if (data.success) {
            showEditModal(data.data);
        } else {
            const msg = data.message || 'Không thể tải thông tin khách hàng';
            Swal.fire('Lỗi', msg, 'error');
        }
    } catch (error) {
        const msg = (error && (error.message || (error.data && error.data.message))) || 'Không thể tải thông tin khách hàng';
        Swal.fire('Lỗi', msg, 'error');
        console.error('Error loading customer:', error);
    }
}

// Show edit modal
function showEditModal(customer) {
    document.getElementById('editCustomerId').value = customer.KhachHangID;
    document.getElementById('editHoTen').value = customer.HoTen;
    // Some API responses store phone on the customer root or under `taikhoan`.
    document.getElementById('editSoDienThoai').value = customer.SoDienThoai || customer.taikhoan?.SoDienThoai || '';
    document.getElementById('editDiaChi').value = customer.DiaChi || '';
    document.getElementById('editDiaChiGiaoHang').value = customer.DiaChiGiaoHang || '';
    
    // Pass the actual form element to clearFormErrors
    const editFormEl = document.getElementById('editCustomerForm');
    clearFormErrors(editFormEl);
    
    const modal = new bootstrap.Modal(document.getElementById('editCustomerModal'));
    modal.show();
}

// Handle edit form submit
async function handleEditSubmit(e) {
    e.preventDefault();
    
    const customerId = document.getElementById('editCustomerId').value;
    const formData = {
        HoTen: document.getElementById('editHoTen').value.trim(),
        SoDienThoai: document.getElementById('editSoDienThoai').value.trim(),
        DiaChi: document.getElementById('editDiaChi').value.trim(),
        DiaChiGiaoHang: document.getElementById('editDiaChiGiaoHang').value.trim()
    };
    
    // Validate
    const editFormEl2 = document.getElementById('editCustomerForm');
    clearFormErrors(editFormEl2);

    // Simple inline validation for this form
    const errors = {};
    if (!formData.HoTen || formData.HoTen.length < 2) {
        errors.HoTen = 'Họ tên phải ít nhất 2 ký tự';
    }

    if (Object.keys(errors).length > 0) {
        displayFormErrors(editFormEl2, errors);
        return;
    }
    
    try {
        const data = await apiPut(`/api/v1/admin/customers/${customerId}`, formData);
        
        if (data.success) {
            Swal.fire('Thành công', 'Cập nhật khách hàng thành công', 'success');
            bootstrap.Modal.getInstance(document.getElementById('editCustomerModal')).hide();
            loadCustomers();
            loadStatistics();
        } else {
            if (data.errors) {
                displayFormErrors(editFormEl2, data.errors);
            } else {
                Swal.fire('Lỗi', data.message, 'error');
            }
        }
    } catch (error) {
        Swal.fire('Lỗi', 'Không thể cập nhật khách hàng', 'error');
        console.error('Error updating customer:', error);
    }
}

// Delete customer
async function deleteCustomer(id) {
    const result = await Swal.fire({
        title: 'Xác nhận xóa?',
        text: 'Bạn có chắc chắn muốn xóa khách hàng này?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Xóa',
        cancelButtonText: 'Hủy'
    });
    
    if (result.isConfirmed) {
        try {
            const data = await apiDelete(`/api/v1/admin/customers/${id}`);
            
            if (data.success) {
                Swal.fire('Thành công', 'Xóa khách hàng thành công', 'success');
                loadCustomers();
                loadStatistics();
            } else {
                Swal.fire('Lỗi', data.message, 'error');
            }
        } catch (error) {
            Swal.fire('Lỗi', 'Không thể xóa khách hàng', 'error');
            console.error('Error deleting customer:', error);
        }
    }
}
