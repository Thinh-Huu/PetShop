// Home Page API Loader
document.addEventListener("DOMContentLoaded", function() {
    loadHomeData();
});

async function loadHomeData() {
    try {
        const data = await apiGet("/api/v1/home");
        if (data.success) {
            renderServices(data.data.services);
            renderProducts(data.data.products);
        } else {
            console.error("Failed to load home data:", data.message);
            showErrorMessage("services-container");
            showErrorMessage("products-container");
        }
    } catch (error) {
        console.error("Error loading home data:", error);
        showErrorMessage("services-container");
        showErrorMessage("products-container");
    }
}

function showErrorMessage(containerId) {
    const container = document.getElementById(containerId);
    if (container) {
        container.innerHTML = `
            <div class="col-12 text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                <p class="text-muted">Không thể tải dữ liệu. Vui lòng thử lại sau.</p>
            </div>
        `;
    }
}

function renderServices(services) {
    const container = document.getElementById("services-container");
    if (!container) return;
    
    if (!services || services.length === 0) {
        container.innerHTML = `
            <div class="col-12 text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <p class="text-muted">Chưa có dịch vụ nào</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = services.map(service => {
        const imageUrl = service.HinhAnhURL ? '/storage/' + service.HinhAnhURL : '';
        const description = service.MoTa ? service.MoTa.substring(0, 100) + '...' : 'Không có mô tả';
        
        // Get promotion data
        const hasDiscount = service.has_discount || false;
        const discountPercent = service.discount_percent || 0;
        const originalPrice = service.original_price || service.GiaBan;
        const finalPrice = service.final_price || service.GiaBan;
        
        return `
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100" style="border: none; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.08); transition: all 0.3s ease; background: white;" 
                     onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 8px 25px rgba(255, 107, 157, 0.2)';" 
                     onmouseout="this.style.transform=''; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.08)';">
                    <div style="position: relative; height: 240px; overflow: hidden; background: ${imageUrl ? '#f7fafc' : 'linear-gradient(135deg, #FFE5EC 0%, #FFF8F3 100%)'}; display: flex; align-items: center; justify-content: center;">
                        ${imageUrl ? `
                            <img src="${imageUrl}" 
                                 class="card-img-top" 
                                 alt="${service.Ten}"
                                 style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: cover; transition: transform 0.3s ease;"
                                 onerror="this.style.display='none'">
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
                    </div>
                    <div class="card-body d-flex flex-column" style="padding: 20px;">
                        <h5 class="card-title mb-2" style="color: #2C3E50; font-weight: 600; font-size: 1.1rem;">${service.Ten}</h5>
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
            </div>
        `;
    }).join("");
}

function renderProducts(products) {
    const container = document.getElementById("products-container");
    if (!container) return;
    
    if (!products || products.length === 0) {
        container.innerHTML = `
            <div class="col-12 text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <p class="text-muted">Chưa có sản phẩm nào</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = products.map(product => {
        const imageUrl = product.HinhAnhURL ? '/storage/' + product.HinhAnhURL : '';
        const description = product.MoTa ? product.MoTa.substring(0, 100) + '...' : 'Không có mô tả';
        
        // Get promotion data
        const hasDiscount = product.has_discount || false;
        const discountPercent = product.discount_percent || 0;
        const originalPrice = product.original_price || product.GiaBan;
        const finalPrice = product.final_price || product.GiaBan;
        
        return `
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100" style="border: none; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.08); transition: all 0.3s ease; background: white;" 
                     onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 8px 25px rgba(255, 107, 157, 0.2)';" 
                     onmouseout="this.style.transform=''; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.08)';">
                    <div style="position: relative; height: 240px; overflow: hidden; background: ${imageUrl ? '#f7fafc' : 'linear-gradient(135deg, #FFE5EC 0%, #FFF8F3 100%)'}; display: flex; align-items: center; justify-content: center;">
                        ${imageUrl ? `
                            <img src="${imageUrl}" 
                                 class="card-img-top" 
                                 alt="${product.Ten}"
                                 style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: cover; transition: transform 0.3s ease;"
                                 onerror="this.style.display='none'">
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
                        ` : `
                            <i class="fas fa-gift" style="font-size: 3.5rem; color: #FF6B9D; opacity: 0.3;"></i>
                        `}
                    </div>
                    <div class="card-body d-flex flex-column" style="padding: 20px;">
                        <h5 class="card-title mb-2" style="color: #2C3E50; font-weight: 600; font-size: 1.1rem;">${product.Ten}</h5>
                        <p class="card-text text-muted flex-grow-1" style="font-size: 0.9rem; line-height: 1.6; color: #7F8C8D;">${description}</p>
                        
                        <!-- Price and actions row -->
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
                        
                        <!-- Full-width Add button -->
                        <div class="mt-3" style="display:block;">
                            <button onclick="addToCart(${product.DV_SPID}, '${product.Ten}')" 
                                    class="btn btn-sm w-100"
                                    data-product-id="${product.DV_SPID}"
                                    style="width:100%; background: #FF6B9D; color: white; border: none; border-radius: 20px; padding: 10px 15px; font-weight: 600; transition: all 0.18s ease;"
                                    onmouseover="this.style.background='#FF4081'; this.style.transform='translateY(-1px)'"
                                    onmouseout="this.style.background='#FF6B9D'; this.style.transform='translateY(0)'">
                                <i class="fas fa-cart-plus me-1"></i>Thêm
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }).join("");
}

async function addToCart(productId, productName) {
    // If user is not logged in, redirect to login page immediately
    if (typeof window.isLoggedIn !== 'undefined' && !window.isLoggedIn) {
        window.location.href = window.loginUrl || '/login';
        return;
    }
    const button = document.querySelector(`button[data-product-id="${productId}"]`);
    if (!button) return;
    
    const originalHtml = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang thêm...';
    
    try {
        const response = await apiPost("/api/v1/cart/items", {
            dv_spid: productId,
            quantity: 1
        });
        
        if (response.success) {
            // Update cart count in navbar
            updateCartCount();
            
            // Show success message
            button.innerHTML = '<i class="fas fa-check"></i> Đã thêm!';
            button.classList.remove('btn-success');
            button.classList.add('btn-primary');
            
            // Success — only show button animation (no global alert/toast)
            
            // Reset button after 2 seconds
            setTimeout(() => {
                button.innerHTML = originalHtml;
                button.classList.remove('btn-primary');
                button.classList.add('btn-success');
                button.disabled = false;
            }, 2000);
        } else {
            throw new Error(response.message || 'Không thể thêm vào giỏ hàng');
        }
    } catch (error) {
        console.error('Error adding to cart:', error);
        button.innerHTML = originalHtml;
        button.disabled = false;
        // If server replied with auth redirect, follow it
        if (error && error.status === 401 && error.data && error.data.redirect) {
            window.location.href = error.data.redirect;
            return;
        }

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Lỗi!',
                text: error.message || 'Không thể thêm vào giỏ hàng',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        } else {
            alert('Lỗi: ' + (error.message || 'Không thể thêm vào giỏ hàng'));
        }
    }
}

async function updateCartCount() {
    try {
        const response = await apiGet("/api/v1/cart/count");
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
