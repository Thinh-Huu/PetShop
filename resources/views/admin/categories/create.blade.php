@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-th-large" style="color: var(--primary-color);"></i>
        Thêm danh mục mới
    </h1>
    <div class="page-breadcrumb">
        <a href="{{ route('layouts.admin') }}"><i class="fas fa-home"></i> Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('admin.categories.index') }}">Danh mục</a>
        <i class="fas fa-chevron-right"></i>
        <span>Thêm mới</span>
    </div>
</div>

<div class="content-card">
    <form id="categoryForm">
        @csrf

        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-tag" style="color: #FF6B9D;"></i> Tên danh mục <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="TenLoai" id="TenLoai" class="form-control" 
                           required placeholder="Ví dụ: Thức ăn cho chó, Dịch vụ spa...">
                    <div class="invalid-feedback"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-align-left" style="color: #FF6B9D;"></i> Mô tả
                    </label>
                    <textarea name="MoTa" id="MoTa" class="form-control" rows="5" 
                              placeholder="Mô tả chi tiết về danh mục này..."></textarea>
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> Mô tả sẽ giúp khách hàng hiểu rõ hơn về loại sản phẩm/dịch vụ
                    </small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="alert alert-info">
                    <i class="fas fa-lightbulb"></i>
                    <strong>Gợi ý danh mục:</strong>
                    <ul class="mb-0 mt-2" style="font-size: 0.9rem;">
                        <li>Thức ăn cho chó</li>
                        <li>Thức ăn cho mèo</li>
                        <li>Phụ kiện thú cưng</li>
                        <li>Dịch vụ spa & grooming</li>
                        <li>Vaccine & y tế</li>
                        <li>Đồ chơi thú cưng</li>
                    </ul>
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <small>
                        <strong>Lưu ý:</strong> Sau khi tạo danh mục, bạn có thể thêm sản phẩm/dịch vụ vào danh mục này.
                    </small>
                </div>
            </div>
        </div>

        <hr>

        <div class="text-end">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Hủy
            </a>
            <button type="submit" id="submitBtn" class="btn btn-primary">
                <i class="fas fa-save"></i> Lưu danh mục
            </button>
        </div>
    </form>
</div>

<script src="{{ asset('js/api-utils.js') }}"></script>
<script>
document.getElementById('categoryForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submitBtn');
    const originalHtml = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang lưu...';
    
    // Clear previous errors
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
    
    try {
        const formData = {
            TenLoai: document.getElementById('TenLoai').value.trim(),
            MoTa: document.getElementById('MoTa').value.trim()
        };
        
        const response = await apiPost('/api/v1/admin/categories', formData);
        
        if (response.success) {
            // Use SweetAlert2 for success feedback
            Swal.fire({
                icon: 'success',
                title: 'Thành công!',
                text: 'Đã tạo danh mục mới',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                window.location.href = '{{ route("admin.categories.index") }}';
            });
        }
    } catch (error) {
        console.error('Error:', error);
        
        // Handle validation errors
        if (error.errors) {
            for (let field in error.errors) {
                const input = document.getElementById(field);
                if (input) {
                    input.classList.add('is-invalid');
                    const feedback = input.nextElementSibling;
                    if (feedback && feedback.classList.contains('invalid-feedback')) {
                        feedback.textContent = error.errors[field][0];
                    }
                }
            }
        }
        
        // Show error with SweetAlert2
        Swal.fire({
            icon: 'error',
            title: 'Lỗi!',
            text: error.message || 'Không thể tạo danh mục'
        });
        
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalHtml;
    }
});
</script>
@endsection
