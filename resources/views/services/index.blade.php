@extends('layouts.app')

@section('title', 'Dịch vụ chăm sóc thú cưng')

@section('content')
<style>
    .services-page {
        background: #FFF8F3;
        min-height: 100vh;
        padding: 40px 0;
    }
    
    .page-header {
        background: white;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .page-header h1 {
        font-size: 2rem;
        font-weight: 700;
        color: #2C3E50;
        margin-bottom: 8px;
    }
    
    .page-header h1 i {
        color: #FF6B9D;
    }
    
    .filter-sidebar {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        position: sticky;
        top: 20px;
        max-height: calc(100vh - 100px);
        overflow-y: auto;
    }
    
    .filter-section {
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .filter-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .filter-title {
        font-size: 1rem;
        font-weight: 700;
        color: #2C3E50;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .filter-title i {
        color: #FF6B9D;
        font-size: 0.9rem;
    }
    
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e0;
        padding: 10px 14px;
        font-size: 0.95rem;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #FF6B9D;
        box-shadow: 0 0 0 3px rgba(255, 107, 157, 0.1);
    }
    
    .btn-group .btn {
        font-size: 0.85rem;
        padding: 8px 12px;
        border-radius: 6px;
    }
    
    .btn-outline-primary {
        border-color: #FF6B9D;
        color: #FF6B9D;
    }
    
    .btn-outline-primary:hover,
    .btn-outline-primary.active,
    .btn-check:checked + .btn-outline-primary {
        background: #FF6B9D;
        border-color: #FF6B9D;
        color: white;
    }
    
    .btn-reset {
        background: #FF6B9D;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        width: 100%;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-reset:hover {
        background: #FF4081;
        box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);
    }
    
    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }
    
    .loading-container {
        background: white;
        border-radius: 12px;
        padding: 60px 20px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
</style>

<div class="services-page">
    <div class="container">
        <div class="page-header">
            <h1>
                <i class="fas fa-heartbeat"></i> Dịch vụ chăm sóc thú cưng
            </h1>
            <p class="text-muted mb-0">Các dịch vụ chuyên nghiệp với đội ngũ bác sĩ thú y giàu kinh nghiệm</p>
        </div>

        <div class="row">
            <!-- Sidebar Filter -->
            <div class="col-lg-3 mb-4">
                <div class="filter-sidebar">
                    <!-- Search -->
                    <div class="filter-section">
                        <div class="filter-title">
                            <i class="fas fa-search"></i>
                            Tìm kiếm
                        </div>
                        <input type="text" id="searchInput" class="form-control" placeholder="Nhập tên dịch vụ...">
                    </div>

                    <!-- Category -->
                    <div class="filter-section">
                        <div class="filter-title">
                            <i class="fas fa-folder"></i>
                            Danh mục
                        </div>
                        <select id="categoryFilter" class="form-select">
                            <option value="">Tất cả danh mục</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->LoaiDV_SPID }}">{{ $cat->TenLoai }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div class="filter-section">
                        <div class="filter-title">
                            <i class="fas fa-dollar-sign"></i>
                            Khoảng giá
                        </div>
                        <div class="mb-2">
                            <label class="form-label" style="font-size: 0.85rem; color: #7F8C8D;">Từ</label>
                            <input type="number" id="priceMin" class="form-control" placeholder="0đ">
                        </div>
                        <div>
                            <label class="form-label" style="font-size: 0.85rem; color: #7F8C8D;">Đến</label>
                            <input type="number" id="priceMax" class="form-control" placeholder="1,000,000đ">
                        </div>
                    </div>

                    <!-- Sort -->
                    <div class="filter-section">
                        <div class="filter-title">
                            <i class="fas fa-sort"></i>
                            Sắp xếp
                        </div>
                        <div class="d-grid gap-2">
                            <input type="radio" class="btn-check" name="sort" id="sort_latest" value="latest" checked>
                            <label class="btn btn-outline-primary" for="sort_latest">
                                <i class="fas fa-clock me-1"></i> Mới nhất
                            </label>
                            
                            <input type="radio" class="btn-check" name="sort" id="sort_price_asc" value="price_asc">
                            <label class="btn btn-outline-primary" for="sort_price_asc">
                                <i class="fas fa-arrow-up me-1"></i> Giá tăng dần
                            </label>
                            
                            <input type="radio" class="btn-check" name="sort" id="sort_price_desc" value="price_desc">
                            <label class="btn btn-outline-primary" for="sort_price_desc">
                                <i class="fas fa-arrow-down me-1"></i> Giá giảm dần
                            </label>
                            
                            <input type="radio" class="btn-check" name="sort" id="sort_name_asc" value="name_asc">
                            <label class="btn btn-outline-primary" for="sort_name_asc">
                                <i class="fas fa-sort-alpha-down me-1"></i> Tên A-Z
                            </label>
                            
                            <input type="radio" class="btn-check" name="sort" id="sort_name_desc" value="name_desc">
                            <label class="btn btn-outline-primary" for="sort_name_desc">
                                <i class="fas fa-sort-alpha-up me-1"></i> Tên Z-A
                            </label>
                        </div>
                    </div>

                    <!-- Reset Button -->
                    <button type="button" id="resetBtn" class="btn btn-reset">
                        <i class="fas fa-redo me-2"></i> Đặt lại bộ lọc
                    </button>
                </div>
            </div>

            <!-- Services Grid -->
            <div class="col-lg-9">
                <div id="loadingOverlay" style="display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);z-index:9999;">
                    <div class="spinner-border" style="color: #FF6B9D;" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

                <div class="services-grid" id="servicesContainer">
                    <div class="loading-container" style="grid-column: 1/-1;">
                        <div class="spinner-border" style="color: #FF6B9D;"></div>
                        <p class="text-muted mt-3 mb-0">Đang tải dịch vụ...</p>
                    </div>
                </div>

                <div class="mt-4" id="paginationContainer"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/services-listing.js') }}"></script>
@endpush
