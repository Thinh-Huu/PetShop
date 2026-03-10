// admin-inventories.js
// Loads inventory data from admin API and renders table with pagination

document.addEventListener('DOMContentLoaded', function () {
    const root = document.getElementById('inventories-table-root');
    const searchInput = document.getElementById('search-inventories');
    const categorySelect = document.getElementById('filter-category');
    const stockSelect = document.getElementById('filter-stock');
    const perPageSelect = null; // per-page removed; stock filter replaces it
    let perPage = 15;
    let currentPage = 1;
    let currentSearch = '';
    let currentCategory = '';
    let currentStock = '';

    // Small helper to escape text for safe insertion into HTML attributes
    function escapeHtml(unsafe) {
        if (unsafe === null || unsafe === undefined) return '';
        return String(unsafe)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;')
            .replace(/`/g, '&#x60;');
    }

    function renderLoader() {
        root.innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i><p class="mt-2">Đang tải...</p></div>';
    }

    function renderError(msg) {
        root.innerHTML = `<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> ${msg}</div>`;
    }

    async function loadInventories(page = 1) {
        currentPage = page;
        window.currentInventoryPage = page; // Store in window for access from modal script
        perPage = parseInt(perPageSelect ? perPageSelect.value : perPage, 10) || perPage;
        renderLoader();
        try {
            const params = { page: page, per_page: perPage };
            if (currentSearch) params.search = currentSearch;
            if (currentCategory) params.category_id = currentCategory;
            if (currentStock) params.stock_filter = currentStock;

            console.debug('Loading inventories with params:', params);
            const res = await apiGet('/admin/inventories', params);
            console.debug('Inventories API response:', res);
            renderTable(res.data, res.pagination);
            attachFormHandlers();
            handlePagination((p) => loadInventories(p), '#inventories-table-root');
            
            // Restore scroll position after render
            const savedScrollPosition = sessionStorage.getItem('inventoryScrollPosition');
            if (savedScrollPosition) {
                // Wait a bit longer to ensure DOM is fully rendered
                setTimeout(() => {
                    const scrollPos = parseInt(savedScrollPosition, 10);
                    window.scrollTo({
                        top: scrollPos,
                        behavior: 'auto' // Use 'auto' instead of 'smooth' for instant restore
                    });
                    sessionStorage.removeItem('inventoryScrollPosition');
                }, 200);
            }
            
            // Note: Don't show low stock modal after each update
            // Modal will only show on page load/reload
        } catch (err) {
            console.error(err);
            renderError(err.message || 'Không thể tải dữ liệu tồn kho');
        }
    }
    
    // Function to check and show low stock modal after reload
    async function checkAndShowLowStockModal() {
        try {
            // Fetch low stock products from server (web route, not API)
            const response = await fetch('/admin/inventories/low-stock', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!response.ok) {
                console.error('Failed to fetch low stock:', response.status);
                return;
            }
            const lowStockRes = await response.json();
            if (lowStockRes && lowStockRes.data && Array.isArray(lowStockRes.data) && lowStockRes.data.length > 0) {
                // Update modal content using function from page script
                if (typeof window.updateLowStockModalContent === 'function') {
                    window.updateLowStockModalContent(lowStockRes.data, lowStockRes.threshold || 10);
                }
                // Show modal
                const modalEl = document.getElementById('lowStockModal');
                if (modalEl) {
                    let bsModal = bootstrap.Modal.getInstance(modalEl);
                    if (!bsModal) {
                        bsModal = new bootstrap.Modal(modalEl);
                    }
                    // Only show if not already shown
                    if (!modalEl.classList.contains('show')) {
                        bsModal.show();
                    }
                }
            }
        } catch (err) {
            console.error('Failed to check low stock:', err);
        }
    }
    
    // Expose functions to window for access from modal script
    window.loadInventories = loadInventories;
    window.checkAndShowLowStockModal = checkAndShowLowStockModal;

    function renderTable(items, pagination) {
        if (!Array.isArray(items) || items.length === 0) {
            root.innerHTML = '<div class="alert alert-info">Không có bản ghi tồn kho.</div>';
            return;
        }

        let html = '';
        html += '<div class="table-responsive">';
        html += '<table class="table table-hover align-middle">';
        html += '<thead class="table-light"><tr>' +
            '<th style="width:80px">#</th>' +
            '<th>Tên sản phẩm</th>' +
            '<th style="width:180px">Loại</th>' +
            '<th style="width:120px">Tồn kho</th>' +
            '<th style="width:160px">Hành động</th>' +
            '</tr></thead>';
        html += '<tbody>';

        items.forEach(it => {
            const qtyClass = it.SoLuongTon > 10 ? 'text-success' : (it.SoLuongTon > 0 ? 'text-danger' : 'text-danger');
            const loaiHinh = it.LoaiHinh !== null ? parseInt(it.LoaiHinh, 10) : 0;
            const isService = loaiHinh === 1;
            const categoryName = (it.TenLoai || '').toLowerCase();
            const isVaccineCategory = categoryName.includes('vaccine') || categoryName.includes('vắc xin') || categoryName.includes('tiêm') || categoryName.includes('tiem');
            
            // Debug logging for vaccine items
            if (isService && categoryName.includes('vaccine') || categoryName.includes('tiêm')) {
                console.debug('Vaccine item detected:', {
                    id: it.DV_SPID,
                    name: it.Ten,
                    loaiHinh: loaiHinh,
                    categoryName: categoryName,
                    originalTenLoai: it.TenLoai,
                    isVaccineCategory: isVaccineCategory
                });
            }
            
            // Decision logic:
            // 1. Sản phẩm (LoaiHinh != 1) → Allow editing
            // 2. Dịch vụ (LoaiHinh == 1) → Don't allow editing
            // 3. Dịch vụ tiêm vaccine (LoaiHinh == 1 AND vaccine category) → Allow editing
            const allowEdit = !isService || isVaccineCategory;
            
            html += `<tr>`;
            html += `<td>${it.DV_SPID}</td>`;
            html += `<td>${it.Ten || 'N/A'}</td>`;
            html += `<td>${it.TenLoai || 'N/A'}</td>`;
            html += `<td><strong class="${qtyClass}">${it.SoLuongTon}</strong></td>`;
            html += `<td>`;
            
            if (allowEdit) {
                html += `<form data-id="${it.DV_SPID}" data-loaihinh="${loaiHinh}" data-isvaccine="${isVaccineCategory ? '1' : '0'}" class="d-flex align-items-center inventory-update-form">`;
                html += `<input type="number" name="SoLuongTon" value="${it.SoLuongTon}" min="0" class="form-control w-50 me-2" data-original="${it.SoLuongTon}"/>`;
                html += `<button type="submit" class="btn btn-sm btn-primary">Lưu</button>`;
                html += `</form>`;
            } else {
                html += `<div class="text-muted">Không thể thay đổi tồn kho cho Dịch vụ</div>`;
            }
            
            html += `</td>`;
            html += `</tr>`;
        });

        html += '</tbody></table></div>';

        // Pagination HTML
        html += generatePaginationHTML(pagination);

        root.innerHTML = html;
    }

    function attachFormHandlers() {
        const forms = root.querySelectorAll('.inventory-update-form');
        forms.forEach(form => {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                const id = this.dataset.id;
                const loaihinh = parseInt(this.dataset.loaihinh, 10);
                const isVaccine = this.dataset.isvaccine === '1';
                
                // Debug: log all form data attributes
                console.debug('Form submit attempt:', {
                    id: id,
                    loaihinh: loaihinh,
                    isVaccineString: this.dataset.isvaccine,
                    isVaccine: isVaccine,
                    allDataset: this.dataset
                });
                
                // Double-check: only allow if it's a product OR a vaccine service
                const isService = loaihinh === 1;
                if (isService && !isVaccine) {
                    console.debug('Inventory update blocked - Service without vaccine:', { id, loaihinh, isVaccine });
                    showErrorMessage('Không thể thay đổi tồn kho cho Dịch vụ.');
                    return;
                }
                
                console.debug('Update allowed, proceeding...', { id, loaihinh, isVaccine });
                
                const input = this.querySelector('input[name="SoLuongTon"]');
                const original = input.dataset.original;
                const value = input.value;

                const productName = this.closest('tr').querySelector('td:nth-child(2)').textContent.trim();

                if (typeof Swal !== 'undefined') {
                    const result = await Swal.fire({
                        title: 'Xác nhận cập nhật tồn kho',
                        html: `
                            <div class="text-start">
                                <p><strong>Sản phẩm:</strong> ${productName}</p>
                                <p><strong>Tồn kho hiện tại:</strong> ${original}</p>
                                <p><strong>Tồn kho mới:</strong> ${value}</p>
                            </div>
                        `,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Xác nhận',
                        cancelButtonText: 'Hủy'
                    });

                    if (!result.isConfirmed) return;
                } else {
                    if (!confirm(`Xác nhận cập nhật tồn kho?\n\nSản phẩm: ${productName}\nTồn kho hiện tại: ${original}\nTồn kho mới: ${value}`)) return;
                }

                try {
                    const payload = { SoLuongTon: parseInt(value, 10) };
                    await apiPut(`/api/v1/admin/inventories/${id}`, payload);
                    showSuccessMessage('Cập nhật tồn kho thành công');
                    
                    // Save current scroll position and page before reload
                    const scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
                    sessionStorage.setItem('inventoryScrollPosition', scrollPosition.toString());
                    sessionStorage.setItem('inventoryCurrentPage', currentPage.toString());
                    sessionStorage.setItem('inventorySearch', currentSearch);
                    sessionStorage.setItem('inventoryCategory', currentCategory);
                    sessionStorage.setItem('inventoryStock', currentStock);
                    
                    // Reload inventories to refresh data
                    loadInventories(currentPage);
                } catch (err) {
                    console.error(err);
                    showErrorMessage(err.message || 'Không thể cập nhật tồn kho');
                }
            });
        });
    }

    // Load categories for filter
    async function loadCategories() {
        try {
            const res = await apiGet('/admin/products/categories', { per_page: 200 });
            const items = res.data || [];
            items.forEach(it => {
                const opt = document.createElement('option');
                opt.value = it.LoaiDV_SPID;
                opt.textContent = it.TenLoai || it.Ten || `#${it.LoaiDV_SPID}`;
                categorySelect.appendChild(opt);
            });
        } catch (err) {
            console.error('Could not load categories', err);
        }
    }

    // Wire filters
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function (e) {
            currentSearch = this.value.trim();
            loadInventories(1);
        }, 400));
    }

    if (categorySelect) {
        categorySelect.addEventListener('change', function () {
            currentCategory = this.value;
            loadInventories(1);
        });
    }

    if (stockSelect) {
        stockSelect.addEventListener('change', function () {
            currentStock = this.value;
            loadInventories(1);
        });
    }

    // Reset filters button
    const resetBtn = document.getElementById('reset-inventory-filters');
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (searchInput) {
                searchInput.value = '';
                currentSearch = '';
            }
            if (categorySelect) {
                categorySelect.value = '';
                currentCategory = '';
            }
            if (stockSelect) {
                stockSelect.value = '';
                currentStock = '';
            }
            loadInventories(1);
        });
    }

    // Restore saved state on page load
    const savedPage = sessionStorage.getItem('inventoryCurrentPage');
    const savedSearch = sessionStorage.getItem('inventorySearch');
    const savedCategory = sessionStorage.getItem('inventoryCategory');
    const savedStock = sessionStorage.getItem('inventoryStock');
    
    if (savedSearch && searchInput) {
        searchInput.value = savedSearch;
        currentSearch = savedSearch;
    }
    if (savedCategory && categorySelect) {
        categorySelect.value = savedCategory;
        currentCategory = savedCategory;
    }
    if (savedStock && stockSelect) {
        stockSelect.value = savedStock;
        currentStock = savedStock;
    }
    
    const pageToLoad = savedPage ? parseInt(savedPage, 10) : 1;
    if (savedPage) {
        sessionStorage.removeItem('inventoryCurrentPage');
        sessionStorage.removeItem('inventorySearch');
        sessionStorage.removeItem('inventoryCategory');
        sessionStorage.removeItem('inventoryStock');
    }
    
    loadCategories().then(() => {
        loadInventories(pageToLoad);
        // Only check and show low stock modal on initial page load, not after updates
        // Check if this is a fresh page load (not a reload after update)
        const isInitialLoad = !sessionStorage.getItem('inventoryScrollPosition');
        if (isInitialLoad) {
            checkAndShowLowStockModal();
        }
    });
});
