/**
 * Cart Management Script for Pet Shop
 * Handles loading and displaying cart data via API
 */

// Helper: try multiple possible property names and return the first non-empty value
function getFirst(obj, keys) {
    if (!obj || !keys || !Array.isArray(keys)) return null;
    for (let k of keys) {
        if (Object.prototype.hasOwnProperty.call(obj, k)) {
            const v = obj[k];
            if (v !== undefined && v !== null && v !== '') return v;
        }
    }
    return null;
}

// Helper: try to get a numeric value from multiple keys
function getNumber(obj, keys) {
    const v = getFirst(obj, keys);
    if (v === null || v === undefined) return null;
    if (typeof v === 'number') return v;
    const n = Number(v);
    return isNaN(n) ? null : n;
}

// Safe Swal wrappers: fallback to window.confirm / alert when Swal is not loaded
async function safeConfirm(options) {
    if (typeof Swal !== 'undefined') {
        return await Swal.fire(options);
    }
    // Build a simple confirm dialog fallback
    const title = options && options.title ? options.title : 'Xác nhận';
    const text = options && (options.text || options.html) ? (options.text || options.html) : '';
    const ok = window.confirm(title + (text ? '\n\n' + text : ''));
    return { isConfirmed: ok };
}

function safeAlert(options) {
    if (typeof Swal !== 'undefined') {
        return Swal.fire(options);
    }
    // Simple alert fallback (non-blocking)
    const title = (options && options.title) ? options.title : '';
    const text = (options && (options.text || options.html)) ? (options.text || options.html) : '';
    // Use built-in alert for fallback
    try {
        alert((title ? title + '\n\n' : '') + text);
    } catch (e) {}
}


/**
 * Load cart data from API
 */
async function loadCart() {
    const loadingEl = document.getElementById('cartLoading');
    const contentEl = document.getElementById('cartContent');

    try {
        // Fetch detailed cart data with promotions
        const response = await apiGet('/api/v1/cart', { detailed: 'true' });
        
        if (response.success) {
            renderCart(response.data);
            loadingEl.style.display = 'none';
            contentEl.style.display = 'block';
        } else {
            throw new Error(response.message || 'Không thể tải giỏ hàng');
        }
    } catch (error) {
        console.error('Load cart error:', error);
        loadingEl.style.display = 'none';
        contentEl.innerHTML = `
            <div class="alert alert-danger alert-modern">
                <i class="fas fa-exclamation-circle me-2"></i>Không thể tải giỏ hàng: ${error.message}
            </div>
        `;
        contentEl.style.display = 'block';
    }
}

/**
 * Render cart items and summary
 */
function renderCart(cartData) {
    const contentEl = document.getElementById('cartContent');
    
    // Empty cart state
    if (!cartData.items || cartData.items.length === 0) {
        contentEl.innerHTML = `
            <div class="cart-card">
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>Giỏ hàng của bạn đang trống</h3>
                    <p class="text-muted mb-4">Hãy thêm sản phẩm vào giỏ hàng để tiếp tục mua sắm</p>
                    <a href="/products" class="btn btn-shop">
                        <i class="fas fa-shopping-bag me-2"></i>Tiếp tục mua sắm
                    </a>
                </div>
            </div>
        `;
        return;
    }
    // Render cart items (defensive, compute prices)
    console.debug('[cart] Rendering', cartData.items.length, 'items');
    const itemsHtml = cartData.items.map((item, index) => {
        // If API returns item with nested `product` use it, otherwise treat item itself as the product object
        const product = item.product || item || {};
        if (!item.product) {
            console.warn('[cart] item missing product:', item);
        }
        const loai = product.loai || {};
        const tonkho = product.tonkho || {};
        const promotion = item.promotion || {};
        
        // Get stock quantity from API response
        const stockQuantity = item.SoLuongTon || tonkho.SoLuongTon || 0;
        
        // Debug: check if promotion exists and has fields
        const hasPromotion = item.promotion !== null && item.promotion !== undefined;
        if (hasPromotion) {
            console.debug('[cart] Item has promotion:', {
                productName: product.Ten,
                promotion: promotion,
                PhanTramGiamGia: promotion.PhanTramGiamGia || getNumber(item, ['PhanTramGiamGia'])
            });
        }
        
        const imageUrl = product.HinhAnhURL ? `/storage/${product.HinhAnhURL}` : null;

        // Normalize product name/category/price across possible API field names
        const productName = getFirst(product, ['Ten','TenSanPham','TenSP','TenDV','Name','name']) || 'Sản phẩm';
        const categoryName = getFirst(product, ['LoaiDichVu','TenLoai','Ten','name']) || 'Chưa phân loại';
        const unitFromProduct = getNumber(product, ['GiaBan','Gia','price','DonGia','gia']) || 0;

        // Unit prices (fallbacks)
        // item may contain price fields directly (e.g., GiaKhuyenMai, ThanhTien) — prefer explicit item fields if present
        const unitOriginal = (typeof item.originalPrice === 'number' ? item.originalPrice : (getNumber(item, ['GiaBan','Gia','GiaKhuyenMai','GiaBanV2']) || unitFromProduct));
        
        // Get discount percentage from promotion or item
        const discountPercent = promotion.PhanTramGiamGia || getNumber(item, ['PhanTramGiamGia']) || 0;
        const unitDiscounted = (typeof item.discountedPrice === 'number' ? item.discountedPrice : 
            (hasPromotion && discountPercent > 0 ? Math.round(unitOriginal * (1 - (discountPercent / 100))) : unitOriginal));

        console.debug('[cart] Price calculation:', {
            productName,
            unitOriginal,
            discountPercent,
            unitDiscounted,
            hasPromotion
        });

        // Totals
        const qty = (typeof item.SoLuong === 'number' ? item.SoLuong : (item.SoLuong ? Number(item.SoLuong) : (product.SoLuong || 1)));
        const totalOriginal = (typeof item.totalOriginal === 'number') ? item.totalOriginal : (unitOriginal * qty);
        const totalDiscounted = (typeof item.totalDiscounted === 'number') ? item.totalDiscounted : (unitDiscounted * qty);

        return `
            <div class="cart-item ${index < cartData.items.length - 1 ? 'mb-3' : ''}">
                <div class="row align-items-center">
                    <div class="col-md-2 col-3">
                        ${imageUrl ? `
                            <img src="${imageUrl}" class="product-image" alt="${productName}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="product-image d-none align-items-center justify-content-center" 
                                 style="background-color: #f5f5f5; border: 2px solid #e0e0e0;">
                                <i class="fas fa-paw" style="font-size: 32px; color: #9e9e9e;"></i>
                            </div>
                        ` : `
                            <div class="product-image d-flex align-items-center justify-content-center" 
                                 style="background-color: #f5f5f5; border: 2px solid #e0e0e0;">
                                <i class="fas fa-paw" style="font-size: 32px; color: #9e9e9e;"></i>
                            </div>
                        `}
                    </div>
                    <div class="col-md-4 col-9">
                        <h5 class="product-name">${productName}</h5>
                        <p class="product-category mb-0">
                            <i class="fas fa-tag me-1"></i>${categoryName}
                        </p>
                        ${hasPromotion && discountPercent > 0 ? `
                            <div class="mt-1">
                                <span class="badge bg-danger">
                                    <i class="fas fa-gift me-1"></i>${promotion.TenChuongTrinh || 'Khuyến mãi'}: -${Math.round(discountPercent)}%
                                </span>
                            </div>
                            <small class="text-muted d-block">
                                Giá gốc: <del>${formatCurrency(unitOriginal)}</del>
                            </small>
                            <small class="text-danger fw-bold">
                                Giá KM: ${formatCurrency(unitDiscounted)} / sản phẩm
                            </small>
                        ` : `
                            <small class="text-muted">
                                ${formatCurrency(unitOriginal)} / sản phẩm
                            </small>
                        `}
                    </div>
                    <div class="col-md-2 col-4 mt-3 mt-md-0">
                        <input type="number" 
                               value="${qty}"
                               class="form-control quantity-input" 
                               min="1"
                               max="${stockQuantity}"
                               data-product-id="${product.DV_SPID || ''}"
                               data-stock="${stockQuantity}"
                               data-product-name="${productName}">
                        <small class="text-muted d-block mt-1">
                            Còn ${stockQuantity} trong kho
                        </small>
                    </div>
                    <div class="col-md-2 col-4 text-center mt-3 mt-md-0">
                        ${hasPromotion ? `
                            <div>
                                <small class="text-muted"><del>${formatCurrency(totalOriginal)}</del></small>
                            </div>
                            <span class="item-price text-danger">
                                ${formatCurrency(totalDiscounted)}
                            </span>
                        ` : `
                            <span class="item-price">
                                ${formatCurrency(unitOriginal * qty)}
                            </span>
                        `}
                    </div>
                    <div class="col-md-2 col-4 text-end mt-3 mt-md-0">
                        <button class="btn btn-remove" data-product-id="${product.DV_SPID || ''}">
                            <i class="fas fa-trash me-1"></i>Xóa
                        </button>
                    </div>
                </div>
            </div>
        `;
    }).join('');

    const userAddress = cartData.userAddress || '';

    // Render full cart with summary
    contentEl.innerHTML = `
        <div class="row">
            <div class="col-lg-8">
                <div class="cart-card">
                    ${itemsHtml}
                </div>
            </div>
            <div class="col-lg-4">
                <div class="summary-card">
                    <h5 class="summary-title">
                        <i class="fas fa-receipt me-2"></i>Tổng đơn hàng
                    </h5>

                    <div class="summary-row">
                        <span>Tạm tính (<span id="itemCount">${cartData.items.length}</span> sản phẩm)</span>
                        <span id="subtotal">${formatCurrency(cartData.subtotal)}</span>
                    </div>

                    <div id="discountRow" ${cartData.discount > 0 ? '' : 'style="display: none;"'}>
                        <div class="summary-row">
                            <span>
                                <span class="discount-badge">
                                    <i class="fas fa-gift me-1"></i>Giảm giá
                                </span>
                            </span>
                            <span id="discount">-${formatCurrency(cartData.discount)}</span>
                        </div>
                    </div>

                    <div class="summary-row summary-total">
                        <span>Tổng cộng</span>
                        <span id="total">${formatCurrency(cartData.total)}</span>
                    </div>

                    <hr style="border-color: rgba(255,255,255,0.2); margin: 25px 0;">

                    <form id="checkoutForm">
                        <div class="mb-3">
                            <label class="form-label" style="font-weight: 600;">
                                <i class="fas fa-map-marker-alt me-2"></i>Địa chỉ giao hàng
                            </label>
                            <textarea class="form-control form-control-modern" 
                                      id="DiaChiGiaoHang" 
                                      name="DiaChiGiaoHang" 
                                      rows="3" 
                                      placeholder="Nhập địa chỉ nhận hàng..."
                                      required>${userAddress}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" style="font-weight: 600;">
                                <i class="fas fa-credit-card me-2"></i>Phương thức thanh toán
                            </label>
                            <select class="form-select form-select-modern" 
                                    id="PhuongThucTT" 
                                    name="PhuongThucTT" 
                                    required>
                                <option value="COD">💵 Tiền mặt khi nhận hàng</option>
                                <option value="VNPay">🏦 VNPay</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-checkout">
                            <i class="fas fa-check-circle me-2"></i>Tiến hành thanh toán
                        </button>
                    </form>
                </div>
            </div>
        </div>
    `;

    // Attach event listeners
    attachEventListeners();
}

/**
 * Attach event listeners to cart elements
 */
function attachEventListeners() {
    // Quantity inputs
    const quantityInputs = document.querySelectorAll('.quantity-input');
    quantityInputs.forEach(input => {
        // Validate on input (real-time)
        input.addEventListener('input', function() {
            const qty = parseInt(this.value);
            const stock = parseInt(this.dataset.stock);
            const productName = this.dataset.productName;
            
            // Visual feedback if exceeds stock
            if (qty > stock) {
                this.classList.add('is-invalid');
                // Show warning in the small text below
                const smallText = this.nextElementSibling;
                if (smallText && smallText.tagName === 'SMALL') {
                    smallText.textContent = `⚠️ Chỉ còn ${stock} trong kho!`;
                    smallText.classList.remove('text-muted');
                    smallText.classList.add('text-danger', 'fw-bold');
                }
            } else {
                this.classList.remove('is-invalid');
                const smallText = this.nextElementSibling;
                if (smallText && smallText.tagName === 'SMALL') {
                    smallText.textContent = `Còn ${stock} trong kho`;
                    smallText.classList.remove('text-danger', 'fw-bold');
                    smallText.classList.add('text-muted');
                }
            }
        });
        
        // Update cart on change (after validation)
        input.addEventListener('change', function() {
            updateCartItem(this);
        });
    });

    // Remove buttons
    const removeButtons = document.querySelectorAll('.btn-remove');
    removeButtons.forEach(button => {
        const pid = button.dataset.productId;
        // If productId is missing, disable the button and show a tooltip/handler
        if (!pid) {
            try {
                button.classList.add('disabled');
                button.setAttribute('title', 'Sản phẩm không hợp lệ');
            } catch (e) {}
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                safeAlert({
                    icon: 'warning',
                    title: 'Sản phẩm không hợp lệ',
                    text: 'Không thể thao tác với mục này vì dữ liệu sản phẩm bị thiếu.',
                    confirmButtonText: 'Đã hiểu'
                });
            });
            return;
        }

        button.addEventListener('click', function() {
            const productId = this.dataset.productId;
            removeCartItem(productId);
        });
    });

    // Checkout form
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', handleCheckout);
    }
}

/**
 * Handle checkout form submission
 */
async function handleCheckout(e) {
    e.preventDefault();

    const form = e.target;
    const quantityInputs = document.querySelectorAll('.quantity-input');
    let errors = [];

    // Validate stock
    quantityInputs.forEach(input => {
        const qty = parseInt(input.value);
        const stock = parseInt(input.dataset.stock);
        const productName = input.dataset.productName;

        if (qty > stock) {
            errors.push(`Sản phẩm "${productName}" chỉ còn ${stock} trong kho, bạn đang chọn ${qty}`);
        }
    });

    if (errors.length > 0) {
        safeAlert({
            icon: 'error',
            title: 'Không đủ hàng trong kho',
            html: errors.join('<br>'),
            confirmButtonText: 'Đã hiểu'
        });
        return;
    }

    // Get form data
    const formData = {
        DiaChiGiaoHang: document.getElementById('DiaChiGiaoHang').value,
        PhuongThucTT: document.getElementById('PhuongThucTT').value
    };

    // Include the final total (Tổng cộng) in the request payload.
    // Read from the summary total element (formatted), strip non-digits to get numeric VND amount.
    try {
        const totalEl = document.getElementById('total');
        if (totalEl) {
            const raw = totalEl.textContent || totalEl.innerText || '';
            const numeric = Number((raw || '').toString().replace(/[^0-9]/g, '')) || 0;
            // send as 'total' and 'amount' keys to be compatible with various backends
            formData.total = numeric;
            formData.amount = numeric;
        }
    } catch (e) {
        console.warn('[cart] unable to parse total amount for checkout payload', e);
    }

    // Show loading
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Đang xử lý...',
            text: 'Vui lòng đợi',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }

    try {
        // Call API to create order
        const response = await apiPost('/api/v1/orders', formData);

        if (response.success) {
            // Check payment method
            if (response.payment_method === 'COD') {
                // COD - show success and redirect to orders
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Đặt hàng thành công!',
                        text: `Mã đơn hàng: #${response.order_id}`,
                        confirmButtonText: 'Xem đơn hàng',
                        confirmButtonColor: '#48bb78'
                    }).then(() => {
                        window.location.href = '/orders';
                    });
                } else {
                    alert('Đặt hàng thành công! Mã đơn hàng: #' + response.order_id);
                    window.location.href = '/orders';
                }
            } else if (response.payment_method === 'VNPay' && response.redirect_to_payment) {
                // VNPay - redirect to payment gateway
                // Use the server-calculated amount for VNPay to avoid amount mismatch
                const vnpayPayload = {
                    order_id: response.order_id,
                    amount: response.amount
                };

                const paymentResponse = await apiPost('/api/v1/payment/vnpay', vnpayPayload);

                if (paymentResponse.code === '00' && paymentResponse.data) {
                    // Redirect to VNPay
                    window.location.href = paymentResponse.data;
                } else {
                    throw new Error('Không thể khởi tạo thanh toán VNPay');
                }
            } else {
                throw new Error('Phương thức thanh toán không được hỗ trợ');
            }
        } else {
            throw new Error(response.message || 'Không thể tạo đơn hàng');
        }
    } catch (error) {
        console.error('Checkout error:', error);
        
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Lỗi thanh toán',
                text: error.message || 'Đã có lỗi xảy ra khi xử lý đơn hàng',
                confirmButtonText: 'Đã hiểu',
                confirmButtonColor: '#f56565'
            });
        } else {
            alert('Lỗi thanh toán: ' + (error.message || 'Đã có lỗi xảy ra'));
        }
    }
}

/**
 * Update cart item quantity
 */
async function updateCartItem(input) {
    const productId = input.dataset.productId;
    const qty = parseInt(input.value);
    const stock = parseInt(input.dataset.stock);
    const productName = input.dataset.productName;

    // Validate stock
    if (qty > stock) {
        safeAlert({
            icon: 'warning',
            title: 'Không đủ hàng trong kho',
            text: `Sản phẩm "${productName}" chỉ còn ${stock} trong kho`,
            confirmButtonText: 'Đã hiểu'
        });
        input.value = stock;
        return;
    }

    if (qty < 1) {
        input.value = 1;
        return;
    }

    input.disabled = true;

    try {
        const response = await apiPut('/api/v1/cart/items', {
            dv_spid: productId,
            quantity: qty
        });

        if (response.success) {
            // Update summary
            updateSummary(response.data.subtotal, response.data.discount, response.data.total);
            
            // Update item price in the list
            const cartItem = input.closest('.cart-item');
            const priceCell = cartItem.querySelector('.col-md-2.col-4.text-center');
            
            if (priceCell) {
                const item = response.data.items.find(i => (i.product && i.product.DV_SPID) == productId);
                if (item) {
                    if (item.promotion) {
                        priceCell.innerHTML = `
                            <div>
                                <small class="text-muted"><del>${formatCurrency(item.totalOriginal || (item.originalPrice || 0))}</del></small>
                            </div>
                            <span class="item-price text-danger">
                                ${formatCurrency(item.totalDiscounted || (item.discountedPrice || 0))}
                            </span>
                        `;
                    } else {
                        const unit = getNumber(item.product || {}, ['GiaBan','Gia','price','DonGia','gia']) || item.originalPrice || 0;
                        const newPriceEl = priceCell.querySelector('.item-price');
                        if (newPriceEl) {
                            newPriceEl.textContent = formatCurrency(unit * (item.SoLuong || 1));
                        } else {
                            priceCell.innerHTML = `<span class="item-price">${formatCurrency(unit * (item.SoLuong || 1))}</span>`;
                        }
                    }
                }
            }

            // Update navbar cart count
            updateCartCount();
        } else {
            throw new Error(response.message || 'Không thể cập nhật giỏ hàng');
        }
    } catch (error) {
        console.error('Update cart error:', error);
        if (error && error.status === 401 && error.data && error.data.redirect) {
            window.location.href = error.data.redirect;
            return;
        }
        showError(error.message);
    } finally {
        input.disabled = false;
    }
}

/**
 * Remove item from cart
 */
async function removeCartItem(productId) {
    if (!productId) {
        console.warn('[cart] removeCartItem called with empty productId');
        safeAlert({
            icon: 'error',
            title: 'Không thể xóa',
            text: 'Sản phẩm không hợp lệ hoặc đã bị thay đổi.',
            confirmButtonText: 'Đã hiểu'
        });
        return;
    }
    const result = await safeConfirm({
        title: 'Xác nhận xóa',
        text: 'Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Xóa',
        cancelButtonText: 'Hủy'
    });

    if (result.isConfirmed) {
        try {
            const response = await apiDelete(`/api/v1/cart/items/${productId}`, {
                dv_spid: productId
            });

            if (response.success) {
                safeAlert({
                    icon: 'success',
                    title: 'Đã xóa!',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
                });

                // Reload cart
                await loadCart();
                
                // Update navbar cart count
                updateCartCount();
            } else {
                throw new Error(response.message || 'Không thể xóa sản phẩm');
            }
        } catch (error) {
            console.error('Remove cart error:', error);
            // Use safeAlert instead of showError for better error handling
            if (error && error.status === 401 && error.data && error.data.redirect) {
                window.location.href = error.data.redirect;
                return;
            }
            safeAlert({
                icon: 'error',
                title: 'Lỗi!',
                text: error.message || 'Không thể xóa sản phẩm',
                confirmButtonText: 'Đã hiểu'
            });
        }
    }
}

/**
 * Clear entire cart
 */
async function clearCart() {
    const result = await safeConfirm({
        title: 'Xác nhận xóa giỏ hàng',
        text: 'Bạn có chắc muốn xóa toàn bộ giỏ hàng?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Xóa tất cả',
        cancelButtonText: 'Hủy'
    });

    if (result.isConfirmed) {
        try {
            const response = await apiDelete('/api/v1/cart/clear');

            if (response.success) {
                safeAlert({
                    icon: 'success',
                    title: 'Đã xóa giỏ hàng!',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
                });

                // Reload cart
                await loadCart();
                
                // Update navbar cart count
                updateCartCount();
            } else {
                throw new Error(response.message || 'Không thể xóa giỏ hàng');
            }
        } catch (error) {
            console.error('Clear cart error:', error);
            if (error && error.status === 401 && error.data && error.data.redirect) {
                window.location.href = error.data.redirect;
                return;
            }
            showError(error.message);
        }
    }
}

/**
 * Update cart summary display
 */
function updateSummary(subtotal, discount, total) {
    const subtotalEl = document.getElementById('subtotal');
    const discountEl = document.getElementById('discount');
    const discountRowEl = document.getElementById('discountRow');
    const totalEl = document.getElementById('total');

    if (subtotalEl) {
        subtotalEl.textContent = formatCurrency(subtotal);
    }

    if (discount > 0) {
        if (discountEl) {
            discountEl.textContent = `-${formatCurrency(discount)}`;
        }
        if (discountRowEl) {
            discountRowEl.style.display = 'block';
        }
    } else {
        if (discountRowEl) {
            discountRowEl.style.display = 'none';
        }
    }

    if (totalEl) {
        totalEl.textContent = formatCurrency(total);
    }
}

/**
 * Update cart count in navbar
 */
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
        console.error('Update cart count error:', error);
    }
}
