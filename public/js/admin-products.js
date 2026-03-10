/**
 * Admin Products Management - Load and manage via API
 */

const ProductsManager = {
    currentPage: 1,
    perPage: 15,
    searchQuery: '',
    categoryFilter: '',
    orderFilter: 'newest',
    initialCategory: '',
    typeFilter: '',
    categories: [],
    
    /**
     * Initialize
     */
    async init() {
        // Read initial category from URL (?category=ID) so that links can preselect filters
        try {
            this.initialCategory = new URLSearchParams(window.location.search).get('category') || '';
        } catch (e) {
            this.initialCategory = '';
        }

        // Load categories first so we can preselect the category filter if provided
        await this.loadCategories();

        if (this.initialCategory) {
            this.categoryFilter = this.initialCategory;
            const sel = document.getElementById('filter-category');
            if (sel) sel.value = this.initialCategory;
        }

        this.setupEventListeners();
        this.loadProducts();
    },
    
    /**
     * Setup event listeners
     */
    setupEventListeners() {
        // Search input
        const searchInput = document.getElementById('search-products');
        if (searchInput) {
            searchInput.addEventListener('input', debounce((e) => {
                this.searchQuery = e.target.value;
                this.currentPage = 1;
                this.loadProducts();
            }, 500));
        }
        
        // Category filter
        const categoryFilter = document.getElementById('filter-category');
        if (categoryFilter) {
            categoryFilter.addEventListener('change', (e) => {
                this.categoryFilter = e.target.value;
                this.currentPage = 1;
                this.loadProducts();
            });
        }
        
        // Type filter
        const typeFilter = document.getElementById('filter-type');
        if (typeFilter) {
            typeFilter.addEventListener('change', (e) => {
                this.typeFilter = e.target.value;
                this.currentPage = 1;
                this.loadProducts();
            });
        }

        // Order filter (newest/oldest)
        const orderFilter = document.getElementById('filter-order');
        if (orderFilter) {
            orderFilter.value = this.orderFilter || 'newest';
            orderFilter.addEventListener('change', (e) => {
                this.orderFilter = e.target.value;
                this.currentPage = 1;
                this.loadProducts();
            });
        }
        
        // Pagination clicks
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('page-link') && e.target.dataset.page) {
                e.preventDefault();
                this.currentPage = parseInt(e.target.dataset.page);
                this.loadProducts();
            }
        });
    },
    
    /**
     * Load categories for filter
     */
    async loadCategories() {
        try {
            const response = await apiGet('/admin/products/categories');
            if (response.success) {
                this.categories = response.data;
                this.renderCategoryFilter();
                // If initialCategory was set before categories loaded, try to preselect now
                if (this.initialCategory) {
                    this.categoryFilter = this.initialCategory;
                    const sel = document.getElementById('filter-category');
                    if (sel) sel.value = this.initialCategory;
                }
                return;
            }
        } catch (error) {
            console.error('Error loading categories:', error);
        }
    },
    
    /**
     * Render category filter dropdown
     */
    renderCategoryFilter() {
        const select = document.getElementById('filter-category');
        if (!select || this.categories.length === 0) return;
        
        let html = '<option value="">Tất cả loại</option>';
        this.categories.forEach(cat => {
            html += `<option value="${cat.LoaiDV_SPID}">${cat.TenLoai}</option>`;
        });
        select.innerHTML = html;
        // If an initial category is provided via URL, set it
        if (this.initialCategory) {
            select.value = this.initialCategory;
        }
    },
    
    /**
     * Load products list
     */
    async loadProducts() {
        const container = document.getElementById('products-table-container');
        if (!container) return;
        
        showLoading(container);
        
        try {
            const params = {
                page: this.currentPage,
                per_page: this.perPage
            };
            
            if (this.searchQuery) params.search = this.searchQuery;
            if (this.categoryFilter) params.category_id = this.categoryFilter;
            if (this.typeFilter) params.type = this.typeFilter;
            // Ordering: newest (id desc) or oldest (id asc)
            if (this.orderFilter) params.order = this.orderFilter;
            
            const response = await apiGet('/admin/products', params);
            
            if (response.success) {
                this.renderProductsTable(response.data, response.pagination);
            }
        } catch (error) {
            console.error('Error loading products:', error);
            showError(container, 'Không thể tải danh sách sản phẩm/dịch vụ');
        }
    },
    
    /**
     * Render products table
     */
    renderProductsTable(products, pagination) {
        const container = document.getElementById('products-table-container');
        if (!container) return;
        
        if (products.length === 0) {
            container.innerHTML = '<div class="alert alert-info">Không tìm thấy sản phẩm/dịch vụ nào</div>';
            return;
        }
        
        let html = '<div class="table-responsive"><table class="table table-bordered table-hover">';
        html += '<thead class="table-light"><tr>';
        html += '<th style="width: 40px">#</th>';
        html += '<th style="width: 100px">Hình ảnh</th>';
        html += '<th>Tên</th>';
        html += '<th style="width: 110px">Loại hình</th>';
        html += '<th style="width: 180px">Danh mục</th>';
        html += '<th style="width: 130px">Giá bán</th>';
        html += '<th style="width: 110px">Đơn vị tính</th>';
        html += '<th style="width: 100px">Tồn kho</th>';
        html += '<th style="width: 200px">Thao tác</th>';
        html += '</tr></thead><tbody>';
        
        products.forEach(product => {
            // Render image or an icon placeholder when missing
            let imageHtml = '';
            if (product.HinhAnhURL) {
                const url = String(product.HinhAnhURL || '');
                const src = (url.startsWith('http://') || url.startsWith('https://') || url.startsWith('/')) ? url : `/storage/${url}`;
                imageHtml = `<img src="${src}" alt="${(product.Ten||'') }" class="img-thumbnail" style="max-width: 60px; max-height: 60px; object-fit: cover;">`;
            } else {
                imageHtml = `<div class="d-flex align-items-center justify-content-center" style="width:60px;height:60px;border-radius:6px;background-color:#f5f5f5;border:2px solid #e0e0e0;"><i class="fas fa-paw" style="font-size:24px;color:#9e9e9e;"></i></div>`;
            }
            
            const loaiHinh = product.LoaiHinh == 1 
                ? '<span class="badge bg-info">Dịch vụ</span>'
                : '<span class="badge bg-success">Sản phẩm</span>';
            
            const soLuongTon = product.tonkho ? product.tonkho.SoLuongTon : 0;
            const tonKhoClass = soLuongTon > 10 ? 'text-success' : (soLuongTon > 0 ? 'text-warning' : 'text-danger');
            
            html += '<tr>';
            html += `<td>${product.DV_SPID}</td>`;
            html += `<td>${imageHtml}</td>`;
            html += `<td><strong>${product.Ten}</strong><br><small class="text-muted">${product.MaDV_SP}</small></td>`;
            html += `<td>${loaiHinh}</td>`;
            html += `<td>${product.loai ? product.loai.TenLoai : '-'}</td>`;
            html += `<td><strong>${formatCurrency(product.GiaBan)}</strong></td>`;
            html += `<td>${product.DonViTinh || '-'}</td>`;
            html += `<td class="${tonKhoClass}"><strong>${soLuongTon}</strong></td>`;
            html += `<td>
                <button class="btn btn-sm btn-warning" onclick="window.location.href='/admin/products/${product.DV_SPID}/edit'">
                    <i class="fas fa-edit"></i> Sửa
                </button>
                <button class="btn btn-sm btn-danger" onclick="ProductsManager.deleteProduct(${product.DV_SPID})">
                    <i class="fas fa-trash"></i>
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
     * Show create product modal
     */
    showCreateModal() {
        const modalHtml = this.getProductModalHTML('create', null);
        this.showModal(modalHtml);
        this.setupFormSubmit('create');
    },
    
    /**
     * Edit product
     */
    async editProduct(productId) {
        try {
            const response = await apiGet(`/admin/products/${productId}`);
            
            if (response.success) {
                const modalHtml = this.getProductModalHTML('edit', response.data);
                this.showModal(modalHtml);
                this.setupFormSubmit('edit', productId);
            }
        } catch (error) {
            console.error('Error loading product:', error);
            showErrorMessage('Không thể tải thông tin sản phẩm/dịch vụ');
        }
    },
    
    /**
     * Delete product
     */
    async deleteProduct(productId) {
        try {
            if (typeof Swal === 'undefined') {
                // Fallback: native confirm when SweetAlert2 is not available
                if (!confirm('Bạn có chắc chắn muốn xóa sản phẩm/dịch vụ này?')) return;
            } else {
                const confirmResult = await Swal.fire({
                    title: 'Xác nhận xoá',
                    text: 'Bạn có chắc chắn muốn xóa sản phẩm/dịch vụ này? Hành động không thể hoàn tác.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Có, xóa',
                    cancelButtonText: 'Hủy',
                    reverseButtons: true
                });

                if (!confirmResult.isConfirmed) return;
            }

            const response = await apiDelete(`/admin/products/${productId}`);

            if (response && response.success) {
                // Use global helper which already prefers SweetAlert2 when available
                showSuccessMessage(response.message || 'Xóa thành công');
                this.loadProducts();
            }
        } catch (error) {
            console.error('Error deleting product:', error);
            const msg = (error && error.message) ? error.message : 'Không thể xóa sản phẩm/dịch vụ';
            // Prefer server-provided message when available
            if (error && error.data && error.data.message) {
                showErrorMessage(error.data.message);
            } else {
                showErrorMessage(msg);
            }
        }
    },
    
    /**
     * Get product modal HTML
     */
    getProductModalHTML(mode, product) {
        const title = mode === 'create' ? 'Thêm sản phẩm/dịch vụ mới' : 'Cập nhật sản phẩm/dịch vụ';
        const loaiHinh = product ? (product.LoaiHinh == 1 ? 'Dich vu' : 'San pham') : 'San pham';
        
        return `
            <div class="modal fade" id="productModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">${title}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="productForm" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Loại hình <span class="text-danger">*</span></label>
                                        <select class="form-select" name="LoaiHinh" required>
                                            <option value="San pham" ${loaiHinh === 'San pham' ? 'selected' : ''}>Sản phẩm</option>
                                            <option value="Dich vu" ${loaiHinh === 'Dich vu' ? 'selected' : ''}>Dịch vụ</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Danh mục <span class="text-danger">*</span></label>
                                        <select class="form-select" name="LoaiDV_SPID" required>
                                            <option value="">-- Chọn danh mục --</option>
                                            ${this.categories.map(cat => 
                                                `<option value="${cat.LoaiDV_SPID}" ${product?.LoaiDV_SPID == cat.LoaiDV_SPID ? 'selected' : ''}>
                                                    ${cat.TenLoai}
                                                </option>`
                                            ).join('')}
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Tên sản phẩm/dịch vụ <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="Ten" value="${product?.Ten || ''}" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Mô tả</label>
                                    <textarea class="form-control" name="MoTa" rows="3">${product?.MoTa || ''}</textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Giá bán <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="GiaBan" value="${product?.GiaBan || ''}" min="0" step="1000" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Số lượng tồn kho</label>
                                        <input type="number" class="form-control" name="SoLuongTon" value="${product?.tonkho?.SoLuongTon || 0}" min="0">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Hình ảnh</label>
                                    <input type="file" class="form-control" name="HinhAnh" accept="image/*" id="productImage">
                                    ${product?.HinhAnhURL ? `
                                        <div class="mt-2">
                                            <img src="/storage/${product.HinhAnhURL}" class="img-thumbnail" style="max-width: 150px;">
                                        </div>
                                    ` : ''}
                                    <small class="text-muted">Định dạng: JPG, PNG, GIF. Tối đa 2MB</small>
                                </div>
                                
                                <div id="vaccine-fields" style="display: none;">
                                    <hr>
                                    <h6 class="mb-3">Thông tin Vaccine</h6>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Nước sản xuất</label>
                                            <input type="text" class="form-control" name="NuocSanXuat" value="${product?.vacxin?.NuocSanXuat || ''}">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Thời hạn sử dụng</label>
                                            <input type="date" class="form-control" name="ThoiHanSuDung" value="${product?.vacxin?.ThoiHanSuDung || ''}">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="button" class="btn btn-primary" id="submitProductForm">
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
        const existingModal = document.getElementById('productModal');
        if (existingModal) {
            existingModal.remove();
        }
        
        // Add new modal
        document.body.insertAdjacentHTML('beforeend', html);
        const modal = new bootstrap.Modal(document.getElementById('productModal'));
        modal.show();
        
        // Setup category change listener for vaccine detection
        const categorySelect = document.querySelector('#productModal select[name="LoaiDV_SPID"]');
        if (categorySelect) {
            categorySelect.addEventListener('change', () => {
                this.checkVaccineCategory();
            });
            // Check on load
            this.checkVaccineCategory();
        }
    },
    
    /**
     * Check if selected category is vaccine-related
     */
    checkVaccineCategory() {
        const categorySelect = document.querySelector('#productModal select[name="LoaiDV_SPID"]');
        const vaccineFields = document.getElementById('vaccine-fields');
        
        if (!categorySelect || !vaccineFields) return;
        
        const selectedCategoryId = categorySelect.value;
        const category = this.categories.find(c => c.LoaiDV_SPID == selectedCategoryId);
        
        if (category) {
            const isVaccine = category.TenLoai.toLowerCase().includes('vaccine') ||
                            category.TenLoai.toLowerCase().includes('vac') ||
                            category.TenLoai.toLowerCase().includes('tiêm');
            
            vaccineFields.style.display = isVaccine ? 'block' : 'none';
            
            // Set required attribute for vaccine fields
            const vaccineInputs = vaccineFields.querySelectorAll('input');
            vaccineInputs.forEach(input => {
                input.required = isVaccine;
            });
        }
    },
    
    /**
     * Setup form submit
     */
    setupFormSubmit(mode, productId = null) {
        const submitBtn = document.getElementById('submitProductForm');
        const form = document.getElementById('productForm');
        
        if (!submitBtn || !form) return;
        
        submitBtn.addEventListener('click', async () => {
            clearFormErrors(form);
            
            // Get form data
            const formData = new FormData(form);
            
            // Submit
            try {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang lưu...';
                
                const response = mode === 'create' 
                    ? await apiUpload('/admin/products', formData)
                    : await apiUpload(`/admin/products/${productId}`, formData);
                
                if (response.success) {
                    showSuccessMessage(mode === 'create' ? 'Thêm sản phẩm/dịch vụ thành công' : 'Cập nhật thành công');
                    bootstrap.Modal.getInstance(document.getElementById('productModal')).hide();
                    this.loadProducts();
                }
            } catch (error) {
                console.error('Error saving product:', error);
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
    if (document.getElementById('products-table-container')) {
        ProductsManager.init();
    }
});
