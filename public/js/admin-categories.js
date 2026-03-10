/**
 * Admin Categories Management - Load and manage via API
 */

const CategoriesManager = {
    currentPage: 1,
    perPage: 20,
    searchQuery: '',
    
    /**
     * Initialize
     */
    init() {
        this.loadCategories();
        this.setupEventListeners();
    },
    
    /**
     * Setup event listeners
     */
    setupEventListeners() {
        // Search input
        const searchInput = document.getElementById('search-categories');
        if (searchInput) {
            searchInput.addEventListener('input', debounce((e) => {
                this.searchQuery = e.target.value;
                this.currentPage = 1;
                this.loadCategories();
            }, 500));
        }
        
        // Pagination clicks
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('page-link') && e.target.dataset.page) {
                e.preventDefault();
                this.currentPage = parseInt(e.target.dataset.page);
                this.loadCategories();
            }
        });
    },
    
    /**
     * Load categories list
     */
    async loadCategories() {
        const container = document.getElementById('categories-table-container');
        if (!container) return;
        
        showLoading(container);
        
        try {
            const params = {
                page: this.currentPage,
                per_page: this.perPage
            };
            
            if (this.searchQuery) {
                params.search = this.searchQuery;
            }
            
            const response = await apiGet('/admin/categories', params);
            
            if (response.success) {
                this.renderCategoriesTable(response.data, response.pagination);
            }
        } catch (error) {
            console.error('Error loading categories:', error);
            showError(container, 'Không thể tải danh sách loại dịch vụ');
        }
    },
    
    /**
     * Render categories table
     */
    renderCategoriesTable(categories, pagination) {
        const container = document.getElementById('categories-table-container');
        if (!container) return;
        
        if (categories.length === 0) {
            container.innerHTML = '<div class="alert alert-info">Không tìm thấy loại dịch vụ nào</div>';
            return;
        }
        
        let html = '<div class="table-responsive"><table class="table table-bordered table-hover">';
        html += '<thead class="table-light"><tr>';
        html += '<th style="width: 80px">#</th>';
        html += '<th>Tên loại</th>';
        html += '<th>Mô tả</th>';
        html += '<th style="width: 120px">Số SP/DV</th>';
        html += '<th style="width: 200px">Thao tác</th>';
        html += '</tr></thead><tbody>';
        
        categories.forEach(category => {
            html += '<tr>';
            html += `<td>${category.LoaiDV_SPID}</td>`;
            html += `<td><strong>${category.TenLoai}</strong></td>`;
            html += `<td>${category.MoTa || '<span class="text-muted">-</span>'}</td>`;
            html += `<td class="text-center"><span class="badge bg-info">${category.dichvusanpham_count || 0}</span></td>`;
            html += `<td>
                <button class="btn btn-sm btn-warning" onclick="window.location.href='/admin/categories/${category.LoaiDV_SPID}/edit'">
                    <i class="fas fa-edit"></i> Sửa
                </button>
                <button class="btn btn-sm btn-danger" onclick="CategoriesManager.deleteCategory(${category.LoaiDV_SPID})">
                    <i class="fas fa-trash"></i> Xóa
                </button>
            </td>`;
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
     * Show create category modal
     */
    showCreateModal() {
        const modalHtml = this.getCategoryModalHTML('create', null);
        this.showModal(modalHtml);
        this.setupFormSubmit('create');
    },
    
    /**
     * Edit category
     */
    async editCategory(categoryId) {
        try {
            const response = await apiGet(`/admin/categories/${categoryId}`);
            
            if (response.success) {
                const modalHtml = this.getCategoryModalHTML('edit', response.data);
                this.showModal(modalHtml);
                this.setupFormSubmit('edit', categoryId);
            }
        } catch (error) {
            console.error('Error loading category:', error);
            showErrorMessage('Không thể tải thông tin loại dịch vụ');
        }
    },
    
    /**
     * Delete category
     */
    async deleteCategory(categoryId) {
        // Use SweetAlert2 confirmation modal instead of native confirm
        const result = await Swal.fire({
            icon: 'warning',
            title: 'Xác nhận xóa',
            text: 'Bạn có chắc chắn muốn xóa loại dịch vụ này? Hành động này không thể hoàn tác!',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Xóa',
            cancelButtonText: 'Hủy'
        });

        if (!result.isConfirmed) return;

        try {
            const response = await apiDelete(`/admin/categories/${categoryId}`);

            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Đã xóa',
                    text: 'Xóa loại dịch vụ thành công',
                    timer: 1500,
                    showConfirmButton: false
                });
                this.loadCategories();
            }
        } catch (error) {
            console.error('Error deleting category:', error);
            Swal.fire({
                icon: 'error',
                title: 'Lỗi',
                text: error.message || 'Không thể xóa loại dịch vụ'
            });
        }
    },
    
    /**
     * Get category modal HTML
     */
    getCategoryModalHTML(mode, category) {
        const title = mode === 'create' ? 'Thêm loại dịch vụ mới' : 'Cập nhật loại dịch vụ';
        
        return `
            <div class="modal fade" id="categoryModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">${title}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="categoryForm">
                                <div class="mb-3">
                                    <label class="form-label">Tên loại <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="TenLoai" value="${category?.TenLoai || ''}" required>
                                    <small class="form-text text-muted">Ví dụ: Dịch vụ khám bệnh, Thức ăn chó, Phụ kiện mèo...</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Mô tả</label>
                                    <textarea class="form-control" name="MoTa" rows="3">${category?.MoTa || ''}</textarea>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="button" class="btn btn-primary" id="submitCategoryForm">
                                <i class="fas fa-save"></i> Lưu
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    },
    
    /**
     * Show modal
     */
    showModal(html) {
        // Remove existing modal
        const existingModal = document.getElementById('categoryModal');
        if (existingModal) {
            existingModal.remove();
        }
        
        // Add new modal
        document.body.insertAdjacentHTML('beforeend', html);
        const modal = new bootstrap.Modal(document.getElementById('categoryModal'));
        modal.show();
    },
    
    /**
     * Setup form submit
     */
    setupFormSubmit(mode, categoryId = null) {
        const submitBtn = document.getElementById('submitCategoryForm');
        const form = document.getElementById('categoryForm');
        
        if (!submitBtn || !form) return;
        
        submitBtn.addEventListener('click', async () => {
            clearFormErrors(form);
            
            // Get form data
            const formData = new FormData(form);
            const data = Object.fromEntries(formData);
            
            // Submit
            try {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang lưu...';
                
                const response = mode === 'create' 
                    ? await apiPost('/admin/categories', data)
                    : await apiPut(`/admin/categories/${categoryId}`, data);
                
                if (response.success) {
                    showSuccessMessage(mode === 'create' ? 'Thêm loại dịch vụ thành công' : 'Cập nhật thành công');
                    bootstrap.Modal.getInstance(document.getElementById('categoryModal')).hide();
                    this.loadCategories();
                }
            } catch (error) {
                console.error('Error saving category:', error);
                if (error.errors) {
                    displayFormErrors(form, error.errors);
                } else {
                    showErrorMessage(error.message || 'Có lỗi xảy ra');
                }
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-save"></i> Lưu';
            }
        });
    }
};

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('categories-table-container')) {
        CategoriesManager.init();
    }
});
