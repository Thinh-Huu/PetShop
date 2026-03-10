/**
 * Services Listing - API Handler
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
    loadServices();
});

// Setup event listeners
function setupEventListeners() {
    // Search input with debounce
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function(e) {
            currentFilters.search = e.target.value.trim();
            currentPage = 1;
            loadServices();
        }, 500));
    }
    
    // Category filter
    const categoryFilter = document.getElementById('categoryFilter');
    if (categoryFilter) {
        categoryFilter.addEventListener('change', function(e) {
            currentFilters.category = e.target.value;
            currentPage = 1;
            loadServices();
        });
    }
    
    // Price filters
    const priceMin = document.getElementById('priceMin');
    const priceMax = document.getElementById('priceMax');
    
    if (priceMin) {
        priceMin.addEventListener('change', function(e) {
            currentFilters.price_min = e.target.value;
            currentPage = 1;
            loadServices();
        });
    }
    
    if (priceMax) {
        priceMax.addEventListener('change', function(e) {
            currentFilters.price_max = e.target.value;
            currentPage = 1;
            loadServices();
        });
    }
    
    // Sort options
    const sortRadios = document.querySelectorAll('input[name="sort"]');
    sortRadios.forEach(radio => {
        radio.addEventListener('change', function(e) {
            currentFilters.sort = e.target.value;
            currentPage = 1;
            loadServices();
        });
    });
    
    // Reset button
    const resetBtn = document.getElementById('resetBtn');
    if (resetBtn) {
        resetBtn.addEventListener('click', resetFilters);
    }
}

// Load services list
async function loadServices() {
    console.log('[DEBUG] loadServices() called');
    const container = document.getElementById('servicesContainer');
    const loadingOverlay = document.getElementById('loadingOverlay');
    
    console.log('[DEBUG] Container element:', container);
    console.log('[DEBUG] Loading overlay element:', loadingOverlay);
    
    if (!container) {
        console.error('[ERROR] servicesContainer element not found!');
        return;
    }
    
    // Show loading
    if (loadingOverlay) loadingOverlay.style.display = 'flex';
    
    try {
        const params = {
            page: currentPage,
            per_page: 12,
            LoaiHinh: 1, // Services only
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
            console.log('[DEBUG] Services data:', data.data.data);
            renderServices(data.data.data);
            renderPagination(data.data);
        } else {
            console.error('[ERROR] API returned success=false:', data.message);
            showError(container, data.message);
        }
    } catch (error) {
        console.error('[ERROR] Exception in loadServices:', error);
        showError(container, 'Không thể tải danh sách dịch vụ: ' + error.message);
    } finally {
        if (loadingOverlay) loadingOverlay.style.display = 'none';
    }
}

// Render services
function renderServices(services) {
    const container = document.getElementById('servicesContainer');
    
    if (!services || services.length === 0) {
        container.innerHTML = `
            <div style="grid-column: 1/-1; background: white; border-radius: 12px; padding: 60px 20px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <p class="h5 text-muted">Không tìm thấy dịch vụ phù hợp</p>
                <button onclick="resetFilters()" class="btn mt-3" style="background: #FF6B9D; color: white; border-radius: 8px; padding: 10px 25px; font-weight: 600;">
                    <i class="fas fa-redo me-2"></i> Xóa bộ lọc
                </button>
            </div>
        `;
        return;
    }
    
    container.innerHTML = services.map(service => {
        const imgSrc = service.HinhAnhURL ? '/storage/' + service.HinhAnhURL : '';
        const categoryName = service.loai?.TenLoai || 'Dịch vụ';
        const description = service.MoTa ? (service.MoTa.length > 100 ? service.MoTa.substr(0, 100) + '...' : service.MoTa) : 'Chưa có mô tả';
        
        // Get promotion data
        const hasDiscount = service.has_discount || false;
        const discountPercent = service.discount_percent || 0;
        const originalPrice = service.original_price || service.GiaBan;
        const finalPrice = service.final_price || service.GiaBan;
        
        return `
            <div class="card h-100" style="border: none; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.08); transition: all 0.3s ease; background: white;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 8px 25px rgba(255, 107, 157, 0.2)';" onmouseout="this.style.transform=''; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.08)';">
                <div class="position-relative" style="overflow: hidden; height: 240px; background: ${imgSrc ? '#f7fafc' : 'linear-gradient(135deg, #FFE5EC 0%, #FFF8F3 100%)'}; display: flex; align-items: center; justify-content: center;">
                    ${imgSrc ? `
                        <img src="${imgSrc}" style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: cover; transition: transform 0.3s ease;" alt="${service.Ten}" onerror="this.style.display='none'">
                        <div style="position:absolute; left:10px; top:10px; z-index:6; display:flex; flex-direction:column; gap:6px;">
                            <span class="badge" style="background: #FBC02D; color: white; font-weight:700; padding: 6px 12px; border-radius: 6px;" title="${service.review_count || 0} đánh giá">
                                ${typeof service.avg_rating !== 'undefined' ? service.avg_rating : '0.0'} <i class="fas fa-star ms-1"></i>
                            </span>
                            ${hasDiscount ? `
                                <span class="badge" style="background: #FF4081; color: white; font-weight:700; padding: 6px 12px; border-radius: 6px;">
                                    -${Math.round(discountPercent)}%
                                </span>
                            ` : ''}
                        </div>
                    ` : `
                        <i class="fas fa-heartbeat" style="font-size: 3.5rem; color: #FF6B9D; opacity: 0.3;"></i>
                    `}
                    <span class="position-absolute top-0 end-0 m-2 badge" style="background: #FF6B9D; color: white; padding: 6px 12px; border-radius: 6px; font-size: 0.75rem;">${categoryName}</span>
                </div>
                <div class="card-body d-flex flex-column" style="padding: 20px;">
                    <h5 class="card-title" style="font-size: 1.1rem; font-weight: 600; color: #2C3E50; margin-bottom: 12px;">${service.Ten}</h5>
                    <p class="card-text text-muted flex-grow-1" style="font-size: 0.9rem; line-height: 1.6; color: #7F8C8D;">${description}</p>
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3" style="border-top: 1px solid #e2e8f0; min-height: 60px;">
                        <div style="display: flex; flex-direction: column; justify-content: center;">
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Giá dịch vụ</small>
                            ${hasDiscount ? `
                                <span class="d-block text-muted" style="font-size: 0.9rem; text-decoration: line-through;">${formatCurrency(originalPrice)}</span>
                                <span class="h5 mb-0" style="color: #FF6B9D; font-weight: 700;">${formatCurrency(finalPrice)}</span>
                            ` : `
                                <span class="h5 mb-0" style="color: #FF6B9D; font-weight: 700;">${formatCurrency(originalPrice)}</span>
                            `}
                        </div>
                        <a href="/services/${service.DV_SPID}" 
                           class="btn btn-sm" 
                           style="background: #FF6B9D; color: white; border: none; border-radius: 20px; padding: 8px 20px; font-weight: 600; transition: all 0.3s ease;"
                           onmouseover="this.style.background='#FF4081'; this.style.transform='translateY(-2px)';"
                           onmouseout="this.style.background='#FF6B9D'; this.style.transform=''">
                            Xem chi tiết <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

// Render pagination
function renderPagination(pagination) {
    const container = document.getElementById('paginationContainer');
    if (!container) return;
    
    const { current_page, last_page, from, to, total } = pagination;
    
    if (last_page <= 1) {
        container.innerHTML = `<p class="text-center text-muted">Hiển thị ${from} - ${to} trong tổng số ${total} dịch vụ</p>`;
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
    html += `<p class="text-center text-muted mt-2">Hiển thị ${from} - ${to} trong tổng số ${total} dịch vụ</p>`;
    
    container.innerHTML = html;
}

// Change page
function changePage(page) {
    currentPage = page;
    loadServices();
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
    
    loadServices();
}

// Show error message
function showError(container, message) {
    container.innerHTML = `
        <div class="col-12 text-center py-5">
            <i class="fas fa-exclamation-triangle fa-4x text-warning mb-3"></i>
            <p class="h5 text-muted">${message}</p>
            <button onclick="loadServices()" class="btn btn-primary mt-3">
                <i class="fas fa-redo me-2"></i> Thử lại
            </button>
        </div>
    `;
}
