@forelse($services as $service)
<div class="col-lg-4 col-md-6 mb-4">
    <div class="card service-card h-100">
        @if($service->HinhAnhURL)
        <div style="overflow: hidden;">
            <img src="{{ asset('storage/' . $service->HinhAnhURL) }}" class="card-img-top" alt="{{ $service->Ten }}" style="height: 250px; object-fit: cover;">
        </div>
        @else
        <div style="height: 250px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-stethoscope fa-5x text-white opacity-50"></i>
        </div>
        @endif
        <div class="card-body d-flex flex-column">
            <h5 class="card-title">{{ $service->Ten }}</h5>
            <p class="card-text flex-grow-1">{{ Str::limit($service->MoTa, 100) }}</p>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="price-badge">{{ number_format($service->GiaBan, 0, ',', '.') }}đ</span>
                <a href="{{ route('services.show', $service->DV_SPID) }}" class="btn btn-primary">
                    Chi tiết <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@empty
<div class="col-12 text-center py-5">
    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
    <p class="text-muted">Không tìm thấy dịch vụ nào</p>
</div>
@endforelse
