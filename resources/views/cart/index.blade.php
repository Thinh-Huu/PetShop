@extends('layouts.app')

@section('content')
<style>
    .cart-container {
        padding: 40px 0;
        min-height: 70vh;
        background: #FFF8F3;
    }
    
    .page-header {
        margin-bottom: 40px;
        text-align: center;
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: #2C3E50;
        margin-bottom: 8px;
    }
    
    .page-title i {
        color: #FF6B9D;
    }
    
    .cart-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 25px;
        margin-bottom: 20px;
    }
    
    .cart-item {
        padding: 20px;
        border-radius: 10px;
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
        background: #fafbfc;
        margin-bottom: 15px;
    }
    
    .cart-item:hover {
        border-color: #FF6B9D;
        box-shadow: 0 4px 12px rgba(255, 107, 157, 0.15);
    }
    
    .product-image {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 8px;
    }
    
    .product-name {
        font-size: 1.1rem;
        font-weight: 600;
        color: #2C3E50;
        margin-bottom: 5px;
    }
    
    .product-category {
        color: #7F8C8D;
        font-size: 0.9rem;
    }
    
    .quantity-input {
        border-radius: 8px;
        border: 1px solid #cbd5e0;
        text-align: center;
        font-weight: 600;
        width: 80px;
        padding: 8px;
    }
    
    .quantity-input:focus {
        border-color: #FF6B9D;
        box-shadow: 0 0 0 3px rgba(255, 107, 157, 0.1);
        outline: none;
    }
    
    .item-price {
        font-size: 1.2rem;
        font-weight: 700;
        color: #FF6B9D;
    }
    
    .btn-remove {
        background: white;
        color: #e53e3e;
        border: 1px solid #fc8181;
        border-radius: 8px;
        padding: 8px 15px;
        transition: all 0.3s ease;
    }
    
    .btn-remove:hover {
        background: #e53e3e;
        color: white;
        border-color: #e53e3e;
    }
    
    .summary-card {
        background: white;
        border: 2px solid #FF6B9D;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        position: sticky;
        top: 20px;
    }
    
    .summary-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e2e8f0;
        color: #2C3E50;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        font-size: 1rem;
        color: #7F8C8D;
    }
    
    .summary-total {
        font-size: 1.4rem;
        font-weight: 700;
        padding-top: 15px;
        border-top: 2px solid #e2e8f0;
        color: #FF6B9D;
    }
    
    .form-control-modern {
        border-radius: 8px;
        border: 1px solid #cbd5e0;
        background: white;
        color: #1a202c;
        padding: 12px;
    }
    
    .form-control-modern::placeholder {
        color: #a0aec0;
    }
    
    .form-control-modern:focus {
        border-color: #FF6B9D;
        box-shadow: 0 0 0 3px rgba(255, 107, 157, 0.1);
        outline: none;
    }
    
    .form-select-modern {
        border-radius: 8px;
        border: 1px solid #cbd5e0;
        background: white;
        color: #2C3E50;
        padding: 12px;
    }
    
    .form-select-modern option {
        background: white;
        color: #2C3E50;
    }
    
    .form-select-modern:focus {
        border-color: #FF6B9D;
        box-shadow: 0 0 0 3px rgba(255, 107, 157, 0.1);
        outline: none;
    }
    
    .btn-checkout {
        background: #FF6B9D;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 15px;
        font-weight: 700;
        font-size: 1.1rem;
        width: 100%;
        transition: all 0.3s ease;
    }
    
    .btn-checkout:hover {
        background: #FF4081;
        box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);
    }
    
    .empty-cart {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .empty-cart i {
        font-size: 4rem;
        color: #cbd5e0;
        margin-bottom: 20px;
    }
    
    .empty-cart h3 {
        color: #2C3E50;
        font-weight: 600;
        margin-bottom: 15px;
    }
    
    .btn-shop {
        background: #FF6B9D;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 35px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-shop:hover {
        background: #FF4081;
        box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);
        color: white;
    }
    
    .btn-shop i {
        font-size: 1rem;
    }
    
    .alert-modern {
        border: none;
        border-radius: 8px;
        padding: 15px 20px;
        margin-bottom: 20px;
    }
    
    .discount-badge {
        background: #48bb78;
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
    }
</style>

<div class="cart-container">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-shopping-cart me-2"></i>Giỏ hàng của tôi
            </h1>
            <p class="text-muted">Quản lý sản phẩm và hoàn tất đơn hàng</p>
        </div>

        <!-- Loading state -->
        <div id="cartLoading" class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Đang tải...</span>
            </div>
        </div>

        <!-- Cart content (will be loaded via API) -->
        <div id="cartContent" style="display: none;"></div>
    </div>
</div>

<script src="{{ asset('js/cart-manager.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load cart data when page loads
    if (typeof loadCart === 'function') {
        loadCart();
    }
});
</script>

@endsection