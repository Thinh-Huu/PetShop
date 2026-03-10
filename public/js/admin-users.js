/**
 * Admin Users Management - Load and manage via API
 */

const UsersManager = {
    currentPage: 1,
    perPage: 20,
    searchQuery: '',
    roleFilter: '', // Role filter

    /**
     * Initialize
     */
    async init() {
        await this.loadRolesForFilter();
        this.loadUsers();
        this.setupEventListeners();
    },

    /**
     * Setup event listeners
     */
    setupEventListeners() {
        // Search input
        const searchInput = document.getElementById('search-users');
        if (searchInput) {
            searchInput.addEventListener('input', debounce((e) => {
                this.searchQuery = e.target.value;
                this.currentPage = 1;
                this.loadUsers();
            }, 500));
        }

        // Role filter
        const roleFilter = document.getElementById('filter-role');
        if (roleFilter) {
            roleFilter.addEventListener('change', (e) => {
                this.roleFilter = e.target.value;
                this.currentPage = 1;
                this.loadUsers();
            });
        }

        // Pagination clicks
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('page-link') && e.target.dataset.page) {
                e.preventDefault();
                this.currentPage = parseInt(e.target.dataset.page);
                this.loadUsers();
            }
        });
    },

    /**
     * Load users list
     */
    async loadUsers() {
        const container = document.getElementById('users-table-container');
        if (!container) return;

        showLoading(container);

        try {
            const params = {
                page: this.currentPage,
                per_page: this.perPage
            };

            if (this.searchQuery && this.searchQuery.trim()) {
                params.search = this.searchQuery.trim();
            }

            if (this.roleFilter && this.roleFilter !== '') {
                params.role = this.roleFilter;
            }

            const response = await apiGet('/admin/users', params);

            if (response.success) {
                this.renderUsersTable(response.data, response.pagination);
            } else {
                const errorMsg = response.message || 'Không thể tải danh sách người dùng';
                showError(container, errorMsg);
                console.error('API Error:', response);
            }
        } catch (error) {
            console.error('Error loading users:', error);
            const errorMsg = error.message || error.response?.data?.message || 'Không thể tải danh sách người dùng';
            showError(container, errorMsg);
        }
    },


    /**
     * Get badge class based on role name
     */
    getRoleBadgeClass(roleName) {
        if (roleName.includes('Admin') || roleName.includes('Quản trị')) {
            return 'bg-danger'; // Red for admin
        } else if (roleName.includes('Nhân viên') || roleName.includes('Staff')) {
            return 'bg-primary'; // Blue for staff/employee
        } else if (roleName.includes('Khách hàng') || roleName.includes('Customer')) {
            return 'bg-success'; // Green for customer
        }
        return 'bg-secondary'; // Gray for others
    },

    /**
     * Render users table
     */
    renderUsersTable(users, pagination) {
        const container = document.getElementById('users-table-container');
        if (!container) return;

        if (users.length === 0) {
            container.innerHTML = '<div class="alert alert-info">Không tìm thấy người dùng nào</div>';
            return;
        }

        let html = '<div class="table-responsive"><table class="table table-bordered table-hover">';
        html += '<thead><tr>';
        html += '<th>#</th>';
        html += '<th>Email</th>';
        html += '<th>SĐT</th>';
        html += '<th>Họ tên</th>';
        html += '<th>Vai trò</th>';
        html += '<th>Thao tác</th>';
        html += '</tr></thead><tbody>';

        users.forEach(user => {
            const userName = user.nhanvien ? user.nhanvien.HoTen :
                (user.khachhang ? user.khachhang.HoTen : 'N/A');

            const roles = user.vaitros && user.vaitros.length > 0
                ? user.vaitros.map(function(r) {
                    const badgeClass = this.getRoleBadgeClass(r.TenVaiTro);
                    return '<span class="badge ' + badgeClass + '">' + escapeHtml(r.TenVaiTro) + '</span>';
                }.bind(this)).join(' ')
                : '<span class="text-muted">-</span>';

            html += '<tr>';
            html += '<td>' + user.TaiKhoanID + '</td>';
            html += '<td>' + (user.Email || '-') + '</td>';
            html += '<td>' + (user.SoDienThoai || '-') + '</td>';
            html += '<td><strong>' + escapeHtml(userName) + '</strong></td>';
            html += '<td>' + roles + '</td>';
            html += '<td>';
            html += '<button class="btn btn-sm btn-warning" onclick="UsersManager.editUser(' + user.TaiKhoanID + ')">';
            html += '<i class="fas fa-edit"></i> Sửa';
            html += '</button>';
            html += '<button class="btn btn-sm btn-danger" onclick="UsersManager.deleteUser(' + user.TaiKhoanID + ')">';
            html += '<i class="fas fa-trash"></i> Xóa';
            html += '</button>';
            html += '</td>';
            html += '</tr>';
        });

        html += '</tbody></table></div>';

        // Add pagination
        if (pagination.last_page > 1) {
            html += generatePaginationHTML(pagination);
        }

        container.innerHTML = html;
    },


    /**
     * Show create user modal
     */
    showCreateModal() {
        this.loadRoles().then(roles => {
            const modalHtml = this.getUserModalHTML('create', null, roles);
            this.showModal(modalHtml);
            this.setupFormSubmit('create');
        });
    },

    /**
     * Edit user
     */
    async editUser(userId) {
        try {
            const [userResponse, rolesResponse] = await Promise.all([
                apiGet(`/admin/users/${userId}`),
                apiGet('/admin/users/roles')
            ]);

            if (userResponse.success && rolesResponse.success) {
                const modalHtml = this.getUserModalHTML('edit', userResponse.data, rolesResponse.data);
                this.showModal(modalHtml);
                this.setupFormSubmit('edit', userId);
            }
        } catch (error) {
            console.error('Error loading user:', error);
            showErrorMessage('Không thể tải thông tin người dùng');
        }
    },

    /**
     * Delete user
     */
    async deleteUser(userId) {
        const result = await Swal.fire({
            title: 'Xác nhận xóa',
            text: 'Bạn có chắc chắn muốn xóa người dùng này? Tất cả dữ liệu liên quan (nhân viên, khách hàng, thú cưng, bệnh án, lịch tiêm) sẽ bị xóa vĩnh viễn.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Có, xóa',
            cancelButtonText: 'Hủy',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d'
        });

        if (!result.isConfirmed) {
            return;
        }

        try {
            // Create a hidden form and submit it (to use web route, not API)
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/users/${userId}`;
            form.style.display = 'none';

            // CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = getCsrfToken();
            form.appendChild(csrfInput);

            // Method spoofing for DELETE
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);

            document.body.appendChild(form);
            form.submit();
        } catch (error) {
            console.error('Error deleting user:', error);
            Swal.fire({
                title: 'Lỗi',
                text: error.message || 'Không thể xóa người dùng',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    },

    /**
     * Load roles list
     */
    async loadRoles() {
        try {
            const response = await apiGet('/admin/users/roles');
            return response.success ? response.data : [];
        } catch (error) {
            console.error('Error loading roles:', error);
            return [];
        }
    },

    /**
     * Load roles for filter dropdown
     */
    async loadRolesForFilter() {
        try {
            const roles = await this.loadRoles();
            const roleFilter = document.getElementById('filter-role');
            if (roleFilter && roles.length > 0) {
                // Clear existing options except the first one
                roleFilter.innerHTML = '<option value="">-- Tất cả vai trò --</option>';
                
                // Add role options
                roles.forEach(role => {
                    const option = document.createElement('option');
                    option.value = role.VaiTroID;
                    option.textContent = role.TenVaiTro;
                    roleFilter.appendChild(option);
                });
            }
        } catch (error) {
            console.error('Error loading roles for filter:', error);
        }
    },

    /**
     * Get user modal HTML
     */
    getUserModalHTML(mode, user, roles) {
        const title = mode === 'create' ? 'Thêm người dùng mới' : 'Cập nhật người dùng';
        const userRoles = user && user.vaitros ? user.vaitros.map(function(r) { return r.VaiTroID; }) : [];
        
        // Build avatar HTML if editing
        let avatarHTML = '';
        if (mode === 'edit' && user) {
            const editUserInitial = user.nhanvien?.HoTen 
                ? escapeHtml(user.nhanvien.HoTen.charAt(0).toUpperCase()) 
                : (user.khachhang?.HoTen ? escapeHtml(user.khachhang.HoTen.charAt(0).toUpperCase()) : '?');
            avatarHTML = '<div class="mb-3 text-center">' +
                '<div style="width:100px;height:100px;border-radius:50%;background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);display:flex;align-items:center;justify-content:center;color:white;font-weight:bold;font-size:2.5rem;margin:0 auto;">' +
                editUserInitial +
                '</div>' +
                '<small class="text-muted d-block mt-2">Ảnh đại diện</small>' +
                '</div>';
        }
        
        // Build password label
        const passwordLabel = mode === 'edit' 
            ? 'Mật khẩu (để trống nếu không đổi)' 
            : 'Mật khẩu <span class="text-danger">*</span>';
        const passwordRequired = mode === 'create' ? 'required' : '';
        
        // Build role options
        let roleOptionsHTML = '<option value="">-- Chọn vai trò --</option>';
        roles.forEach(function(role) {
            const isSelected = userRoles.includes(role.VaiTroID) ? 'selected' : '';
            roleOptionsHTML += '<option value="' + role.VaiTroID + '" ' + isSelected + '>' + escapeHtml(role.TenVaiTro) + '</option>';
        });

        return '<div class="modal fade" id="userModal" tabindex="-1">' +
            '<div class="modal-dialog">' +
            '<div class="modal-content">' +
            '<div class="modal-header">' +
            '<h5 class="modal-title">' + escapeHtml(title) + '</h5>' +
            '<button type="button" class="btn-close" data-bs-dismiss="modal"></button>' +
            '</div>' +
            '<div class="modal-body">' +
            '<form id="userForm">' +
            avatarHTML +
            '<div class="mb-3">' +
            '<label class="form-label">Email <span class="text-danger">*</span></label>' +
            '<input type="email" class="form-control" name="Email" value="' + escapeHtml(user?.Email || '') + '" required>' +
            '</div>' +
            '<div class="mb-3">' +
            '<label class="form-label">' + passwordLabel + '</label>' +
            '<input type="password" class="form-control" name="MatKhau" ' + passwordRequired + ' minlength="6">' +
            '</div>' +
            '<div class="mb-3">' +
            '<label class="form-label">Họ tên <span class="text-danger">*</span></label>' +
            '<input type="text" class="form-control" name="HoTen" value="' + escapeHtml(user?.nhanvien?.HoTen || '') + '" required>' +
            '</div>' +
            '<div class="mb-3">' +
            '<label class="form-label">Số điện thoại</label>' +
            '<input type="text" class="form-control" name="SoDienThoai" value="' + escapeHtml(user?.SoDienThoai || '') + '">' +
            '</div>' +
            '<div class="mb-3">' +
            '<label class="form-label">Địa chỉ</label>' +
            '<textarea class="form-control" name="DiaChi" rows="2">' + escapeHtml(user?.nhanvien?.DiaChi || '') + '</textarea>' +
            '</div>' +
            '<div class="mb-3">' +
            '<label class="form-label">Vai trò <span class="text-danger">*</span></label>' +
            '<select class="form-select" name="roles[]" required>' +
            roleOptionsHTML +
            '</select>' +
            '</div>' +
            '</form>' +
            '</div>' +
            '<div class="modal-footer">' +
            '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>' +
            '<button type="button" class="btn btn-primary" id="submitUserForm">Lưu</button>' +
            '</div>' +
            '</div>' +
            '</div>' +
            '</div>';
    },

    /**
     * Show modal
     */
    showModal(html) {
        // Remove existing modal
        const existingModal = document.getElementById('userModal');
        if (existingModal) {
            existingModal.remove();
        }

        // Add new modal
        document.body.insertAdjacentHTML('beforeend', html);
        const modal = new bootstrap.Modal(document.getElementById('userModal'));
        modal.show();
    },

    /**
     * Setup form submit
     */
    setupFormSubmit(mode, userId = null) {
        const submitBtn = document.getElementById('submitUserForm');
        const form = document.getElementById('userForm');

        if (!submitBtn || !form) return;

        submitBtn.addEventListener('click', async () => {
            clearFormErrors(form);

            // Get form data
            const formData = new FormData(form);
            const data = {};

            // Convert FormData to object
            formData.forEach((value, key) => {
                if (key.endsWith('[]')) {
                    const cleanKey = key.slice(0, -2);
                    if (!data[cleanKey]) data[cleanKey] = [];
                    // Convert role IDs to integers
                    const parsedValue = cleanKey === 'roles' ? parseInt(value, 10) : value;
                    data[cleanKey].push(parsedValue);
                } else {
                    data[key] = value;
                }
            });

            // Convert single role value to array for backend compatibility
            if (data.roles && !Array.isArray(data.roles)) {
                data.roles = [parseInt(data.roles, 10)];
            }

            // Submit
            try {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang lưu...';

                const response = mode === 'create'
                    ? await apiPost('/admin/users', data)
                    : await apiPut(`/admin/users/${userId}`, data);

                if (response.success) {
                    showSuccessMessage(mode === 'create' ? 'Thêm người dùng thành công' : 'Cập nhật thành công');
                    bootstrap.Modal.getInstance(document.getElementById('userModal')).hide();
                    this.loadUsers();
                }
            } catch (error) {
                console.error('Error saving user:', error);
                if (error.errors) {
                    displayFormErrors(form, error.errors);
                } else {
                    showErrorMessage(error.message || 'Có lỗi xảy ra');
                }
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Lưu';
            }
        });
    }
};

// Helper function to escape HTML
function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('users-table-container')) {
        UsersManager.init();
    }
});
