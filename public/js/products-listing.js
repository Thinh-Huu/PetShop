/**
 * Products Listing - API Handler
 */

let currentPage = 1;
let currentFilters = {
    search: '',
    category: '',
    price_min: '',
    price_max: '',
    sort: 'latest'
};

// Initialize when DOM loaded
document.addEventListener('DOMContentLoaded', function() {
    // If a category is provided in the URL (?category=ID), preapply it to the filters
    try {
        const urlCategory = new URLSearchParams(window.location.search).get('category');
        if (urlCategory) {
            currentFilters.category = urlCategory;
            const catEl = document.getElementById('categoryFilter');
            if (catEl) catEl.value = urlCategory;
        }
    } catch (e) {
        console.warn('Could not parse category from URL', e);
    }

    setupEventListeners();
    loadProducts();
});

// Setup event listeners
function setupEventListeners() {
    // Search input with debounce
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function(e) {
            currentFilters.search = e.target.value.trim();
            currentPage = 1;
            loadProducts();
        }, 500));
    }
    
    // Category filter
    const categoryFilter = document.getElementById('categoryFilter');
    if (categoryFilter) {
        categoryFilter.addEventListener('change', function(e) {
            currentFilters.category = e.target.value;
            currentPage = 1;
            loadProducts();
        });
    }
    
    // Price filters
    const priceMin = document.getElementById('priceMin');
    const priceMax = document.getElementById('priceMax');
    
    if (priceMin) {
        priceMin.addEventListener('change', function(e) {
            currentFilters.price_min = e.target.value;
            currentPage = 1;
            loadProducts();
        });
    }
    
    if (priceMax) {
        priceMax.addEventListener('change', function(e) {
            currentFilters.price_max = e.target.value;
            currentPage = 1;
            loadProducts();
        });
    }
    
    // Sort options
    const sortRadios = document.querySelectorAll('input[name="sort"]');
    sortRadios.forEach(radio => {
        radio.addEventListener('change', function(e) {
            currentFilters.sort = e.target.value;
            currentPage = 1;
            loadProducts();
        });
    });
    
    // Reset button
    const resetBtn = document.getElementById('resetBtn');
    if (resetBtn) {
        resetBtn.addEventListener('click', resetFilters);
    }
}

// Load products list
async function loadProducts() {
    console.log('[DEBUG] loadProducts() called');
    const container = document.getElementById('productsContainer');
    const loadingOverlay = document.getElementById('loadingOverlay');
    
    console.log('[DEBUG] Container element:', container);
    console.log('[DEBUG] Loading overlay element:', loadingOverlay);
    
    if (!container) {
        console.error('[ERROR] productsContainer element not found!');
        return;
    }
    
    // Show loading
    if (loadingOverlay) loadingOverlay.style.display = 'flex';
    
    try {
        const params = {
            page: currentPage,
            per_page: 12,
            LoaiHinh: 2, // Products only
            search: currentFilters.search,
            LoaiDV_SPID: currentFilters.category,
            min_price: currentFilters.price_min,
            max_price: currentFilters.price_max
        };
        
        // Apply sorting
        switch (currentFilters.sort) {
            case 'price_asc':
                params.sort_by = 'GiaBan';
                params.sort_order = 'asc';
                break;
            case 'price_desc':
                params.sort_by = 'GiaBan';
                params.sort_order = 'desc';
                break;
            case 'name_asc':
                params.sort_by = 'Ten';
                params.sort_order = 'asc';
                break;
            case 'name_desc':
                params.sort_by = 'Ten';
                params.sort_order = 'desc';
                break;
            default: // latest
                params.sort_by = 'DV_SPID';
                params.sort_order = 'desc';
        }
        
        console.log('[DEBUG] API params:', params);
        const data = await apiGet('/api/v1/services-products', params);
        console.log('[DEBUG] API response:', data);
        
        if (data.success) {
            console.log('[DEBUG] Products data:', data.data.data);
            renderProducts(data.data.data);
            renderPagination(data.data);
        } else {
            console.error('[ERROR] API returned success=false:', data.message);
            showError(container, data.message);
        }
    } catch (error) {
        console.error('[ERROR] Exception in loadProducts:', error);
        showError(container, 'Không thể tải danh sách sản phẩm: ' + error.message);
    } finally {
        if (loadingOverlay) loadingOverlay.style.display = 'none';
    }
}

// Render products
function renderProducts(products) {
    const container = document.getElementById('productsContainer');
    
    if (!products || products.length === 0) {
        container.innerHTML = `
            <div style="grid-column: 1/-1; background: white; border-radius: 12px; padding: 60px 20px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <p class="h5 text-muted">Không tìm thấy sản phẩm phù hợp</p>
                <button onclick="resetFilters()" class="btn mt-3" style="background: #FF6B9D; color: white; border-radius: 8px; padding: 10px 25px; font-weight: 600;">
                    <i class="fas fa-redo me-2"></i> Xóa bộ lọc
                </button>
            </div>
        `;
        return;
    }
    
    container.innerHTML = products.map(product => {
        const imgSrc = product.HinhAnhURL ? '/storage/' + product.HinhAnhURL : '';
        const categoryName = product.loai?.TenLoai || 'Sản phẩm';
        const description = product.MoTa ? (product.MoTa.length > 100 ? product.MoTa.substr(0, 100) + '...' : product.MoTa) : 'Chưa có mô tả';
        
        // Get promotion data
        const hasDiscount = product.has_discount || false;
        const discountPercent = product.discount_percent || 0;
        const originalPrice = product.original_price || product.GiaBan;
        const finalPrice = product.final_price || product.GiaBan;
        
        return `
            <div class="card h-100" style="border: none; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.08); transition: all 0.3s ease; background: white;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 8px 25px rgba(255, 107, 157, 0.2)';" onmouseout="this.style.transform=''; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.08)';">
                <div style="position: relative; height: 240px; overflow: hidden; background: ${imgSrc ? '#f7fafc' : '#f5f5f5'}; border: ${imgSrc ? 'none' : '2px solid #e0e0e0'}; display: flex; align-items: center; justify-content: center;">
                    ${imgSrc ? `
                        <img src="${imgSrc}" 
                             alt="${product.Ten}"
                             style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: cover; transition: transform 0.3s ease;"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div style="display:none; position:absolute; width:100%; height:100%; align-items:center; justify-content:center; background-color:#f5f5f5; border:2px solid #e0e0e0;">
                            <i class="fas fa-paw" style="font-size: 60px; color: #9e9e9e;"></i>
                        </div>
                    ` : `
                        <i class="fas fa-paw" style="font-size: 60px; color: #9e9e9e;"></i>
                    `}
                    <div style="position:absolute; left:10px; top:10px; z-index:6; display:flex; flex-direction:column; gap:6px;">
                        <span class="badge" style="background: #FBC02D; color: white; font-weight:700; padding: 6px 12px; border-radius: 6px;" title="${product.review_count || 0} đánh giá">
                            ${typeof product.avg_rating !== 'undefined' ? product.avg_rating : '0.0'} <i class="fas fa-star ms-1"></i>
                        </span>
                        ${hasDiscount ? `
                            <span class="badge" style="background: #FF4081; color: white; font-weight:700; padding: 6px 12px; border-radius: 6px;">
                                -${Math.round(discountPercent)}%
                            </span>
                        ` : ''}
                    </div>
                    <div style="position: absolute; top: 10px; right: 10px;">
                        <span class="badge" style="background: #FF6B9D; color: white; padding: 6px 12px; border-radius: 6px; font-size: 0.75rem;">${categoryName}</span>
                    </div>
                </div>
                <div class="card-body d-flex flex-column" style="padding: 20px;">
                    <h5 class="card-title mb-2" style="color: #2C3E50; font-weight: 600; font-size: 1.1rem;">${product.Ten}</h5>
                    <p class="card-text text-muted flex-grow-1" style="font-size: 0.9rem; line-height: 1.6; color: #7F8C8D;">${description}</p>

                    <!-- Price and quick actions row -->
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3" style="border-top: 1px solid #e2e8f0;">
                        <div style="min-height: 60px; display: flex; flex-direction: column; justify-content: center;">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Giá sản phẩm</small>
                            ${hasDiscount ? `
                                <span class="d-block text-muted" style="font-size: 0.9rem; text-decoration: line-through;">${formatCurrency(originalPrice)}</span>
                                <span class="h5 mb-0" style="color: #FF6B9D; font-weight: 700;">${formatCurrency(finalPrice)}</span>
                            ` : `
                                <span class="h5 mb-0" style="color: #FF6B9D; font-weight: 700;">${formatCurrency(originalPrice)}</span>
                            `}
                        </div>
                        <div>
                            <a href="/products/${product.DV_SPID}" 
                               class="btn btn-sm me-1" 
                               style="background: #e2e8f0; color: #2C3E50; border: none; border-radius: 20px; padding: 8px 15px; font-weight: 600; transition: all 0.3s ease;"
                               onmouseover="this.style.background='#cbd5e0'"
                               onmouseout="this.style.background='#e2e8f0'">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Separate row for Add button to prevent layout shift; button spans card width -->
                    <div class="mt-3" style="display:block;">
                        <button onclick="addToCart(${product.DV_SPID})" 
                                class="btn btn-sm w-100" 
                                style="width:100%; background: #FF6B9D; color: white; border: none; border-radius: 20px; padding: 10px 15px; font-weight: 600; transition: all 0.18s ease;"
                                onmouseover="this.style.background='#FF4081'; this.style.transform='translateY(-1px)'"
                                onmouseout="this.style.background='#FF6B9D'; this.style.transform='translateY(0)'">
                            <i class="fas fa-cart-plus me-1"></i>Thêm
                        </button>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

// Add to cart
async function addToCart(productId) {
    // Redirect guests to login
    if (typeof window.isLoggedIn !== 'undefined' && !window.isLoggedIn) {
        window.location.href = window.loginUrl || '/login';
        return;
    }
    const button = document.querySelector(`button[onclick="addToCart(${productId})"]`);
    const originalHtml = button ? button.innerHTML : null;
    if (button) {
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang thêm...';
    }

    try {
        const response = await apiPost('/api/v1/cart/items', {
            dv_spid: productId,
            quantity: 1
        });

        if (response.success) {
            // Update cart count immediately (real-time)
            await updateCartCount();

            // Only animate the button — no global toast/alert
            if (button) {
                button.innerHTML = '<i class="fas fa-check"></i> Đã thêm!';
                button.classList.remove('btn-danger');
                button.classList.add('btn-success');
                setTimeout(() => {
                    if (button) {
                        button.innerHTML = originalHtml;
                        button.classList.remove('btn-success');
                        button.classList.add('btn-danger');
                        button.disabled = false;
                    }
                }, 1500);
            }
        } else {
            throw new Error(response.message || 'Không thể thêm vào giỏ hàng');
        }
    } catch (error) {
        console.error('Error adding to cart:', error);
        if (button) {
            button.innerHTML = originalHtml;
            button.disabled = false;
        }
        // If server returned authentication redirect, follow it
        if (error && error.status === 401 && error.data && error.data.redirect) {
            window.location.href = error.data.redirect;
            return;
        }

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Lỗi!',
                text: error.message,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        } else {
            alert(error.message || 'Không thể thêm vào giỏ hàng');
        }
    }
}

// Render pagination
function renderPagination(pagination) {
    const container = document.getElementById('paginationContainer');
    if (!container) return;
    
    const { current_page, last_page, from, to, total } = pagination;
    
    if (last_page <= 1) {
        container.innerHTML = `<p class="text-center text-muted">Hiển thị ${from} - ${to} trong tổng số ${total} sản phẩm</p>`;
        return;
    }
    
    let html = '<nav aria-label="Page navigation"><ul class="pagination justify-content-center">';
    
    // Previous button
    html += `
        <li class="page-item ${current_page === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="changePage(${current_page - 1}); return false;">
                <i class="fas fa-chevron-left"></i>
            </a>
        </li>
    `;
    
    // Page numbers
    for (let i = 1; i <= last_page; i++) {
        if (i === 1 || i === last_page || (i >= current_page - 2 && i <= current_page + 2)) {
            html += `
                <li class="page-item ${i === current_page ? 'active' : ''}">
                    <a class="page-link" href="#" onclick="changePage(${i}); return false;">${i}</a>
                </li>
            `;
        } else if (i === current_page - 3 || i === current_page + 3) {
            html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }
    
    // Next button
    html += `
        <li class="page-item ${current_page === last_page ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="changePage(${current_page + 1}); return false;">
                <i class="fas fa-chevron-right"></i>
            </a>
        </li>
    `;
    
    html += '</ul></nav>';
    html += `<p class="text-center text-muted mt-2">Hiển thị ${from} - ${to} trong tổng số ${total} sản phẩm</p>`;
    
    container.innerHTML = html;
}

// Change page
function changePage(page) {
    currentPage = page;
    loadProducts();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Reset filters
function resetFilters() {
    currentFilters = {
        search: '',
        category: '',
        price_min: '',
        price_max: '',
        sort: 'latest'
    };
    currentPage = 1;
    
    // Reset form inputs
    document.getElementById('searchInput').value = '';
    document.getElementById('categoryFilter').value = '';
    document.getElementById('priceMin').value = '';
    document.getElementById('priceMax').value = '';
    document.getElementById('sort_latest').checked = true;
    
    loadProducts();
}

// Show error message
function showError(container, message) {
    container.innerHTML = `
        <div class="col-12 text-center py-5">
            <i class="fas fa-exclamation-triangle fa-4x text-warning mb-3"></i>
            <p class="h5 text-muted">${message}</p>
            <button onclick="loadProducts()" class="btn btn-danger mt-3">
                <i class="fas fa-redo me-2"></i> Thử lại
            </button>
        </div>
    `;
}

// Update cart count badge in navbar
async function updateCartCount() {
    try {
        const response = await apiGet('/api/v1/cart/count');
        if (response.success) {
            const badge = document.querySelector('.cart-count-badge');
            if (badge) {
                badge.textContent = response.count;
                badge.style.display = response.count > 0 ? 'flex' : 'none';
            }
        }
    } catch (error) {
        console.error('Error updating cart count:', error);
    }
}
