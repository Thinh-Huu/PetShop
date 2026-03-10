@forelse($products as $product)
<div class="col-lg-4 col-md-6 mb-4">
            <div class="card product-card h-100">
        @if($product->HinhAnhURL)
        <div style="overflow: hidden; position: relative;">
            @php
                $avgRating = isset($product->avg_rating) ? $product->avg_rating : (float) number_format($product->danhgias()->where('TrangThaiDuyet',1)->avg('SoSao') ?? 0, 1);
                $reviewCount = isset($product->review_count) ? $product->review_count : (int) $product->danhgias()->where('TrangThaiDuyet',1)->count();
            @endphp
            <div style="position: absolute; left: 8px; top: 8px; z-index: 5;">
                <span class="badge bg-warning text-dark rounded-pill" style="font-weight:700; padding:6px 8px;" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $reviewCount }} đánh giá" aria-label="Điểm đánh giá">
                    <strong style="font-size:0.9rem;">{{ $avgRating }}</strong>
                    <i class="fas fa-star ms-1" style="font-size:0.9rem;"></i>
                </span>
            </div>
            <img src="{{ asset('storage/' . $product->HinhAnhURL) }}" class="card-img-top" alt="{{ $product->Ten }}" style="height: 250px; object-fit: cover;">
        </div>
        @else
        <div style="height: 250px; background-color: #f5f5f5; display: flex; align-items: center; justify-content: center; position: relative; border: 2px solid #e0e0e0;">
            @php
                $avgRating = isset($product->avg_rating) ? $product->avg_rating : (float) number_format($product->danhgias()->where('TrangThaiDuyet',1)->avg('SoSao') ?? 0, 1);
                $reviewCount = isset($product->review_count) ? $product->review_count : (int) $product->danhgias()->where('TrangThaiDuyet',1)->count();
            @endphp
            <div style="position: absolute; left: 8px; top: 8px; z-index: 5;">
                <span class="badge bg-warning text-dark rounded-pill" style="font-weight:700; padding:6px 8px;" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $reviewCount }} đánh giá" aria-label="Điểm đánh giá">
                    <strong style="font-size:0.9rem;">{{ $avgRating }}</strong>
                    <i class="fas fa-star ms-1" style="font-size:0.9rem;"></i>
                </span>
            </div>
            <i class="fas fa-paw" style="font-size: 60px; color: #9e9e9e;"></i>
        </div>
        @endif
        <div class="card-body d-flex flex-column">
            <h5 class="card-title">{{ $product->Ten }}</h5>
            <p class="card-text flex-grow-1">{{ Str::limit($product->MoTa, 100) }}</p>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="price-badge">{{ number_format($product->GiaBan, 0, ',', '.') }}đ</span>
                <div class="d-flex gap-2">
                    <a href="{{ route('products.show', $product->DV_SPID) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-eye me-1"></i> Xem
                    </a>
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="DV_SPID" value="{{ $product->DV_SPID }}">
                        <input type="hidden" name="qty" value="1">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-shopping-cart me-1"></i> Thêm giỏ
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@empty
<div class="col-12 text-center py-5">
    <i class="fas fa-shopping-bag fa-4x text-muted mb-3"></i>
    <p class="text-muted">Không tìm thấy sản phẩm nào</p>
</div>
@endforelse

<script>
    // Initialize Bootstrap tooltips for rating badges inside product cards.
    (function() {
        function initTooltips() {
            try {
                var els = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                if (!els || els.length === 0) return;
                els.forEach(function(el) {
                    if (el._tooltip) return;
                    try {
                        var t = new bootstrap.Tooltip(el);
                        el._tooltip = t;
                    } catch (e) {
                        // bootstrap not loaded or other error
                    }
                });
            } catch (err) {
                console.warn('Tooltip init skipped:', err);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initTooltips);
        } else {
            // DOM already ready
            initTooltips();
        }
    })();
</script>
