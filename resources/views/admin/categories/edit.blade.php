@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-edit" style="color: var(--primary-color);"></i>
        Chỉnh sửa danh mục
    </h1>
    <div class="page-breadcrumb">
        <a href="{{ route('layouts.admin') }}"><i class="fas fa-home"></i> Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('admin.categories.index') }}">Danh mục</a>
        <i class="fas fa-chevron-right"></i>
        <span>Chỉnh sửa: {{ $category->TenLoai }}</span>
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
                           value="{{ $category->TenLoai }}" required>
                    <div class="invalid-feedback"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-align-left" style="color: #FF6B9D;"></i> Mô tả
                    </label>
                    <textarea name="MoTa" id="MoTa" class="form-control" rows="5">{{ $category->MoTa }}</textarea>
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> Mô tả sẽ giúp khách hàng hiểu rõ hơn về loại sản phẩm/dịch vụ
                    </small>
                </div>
            </div>

            <div class="col-md-4">
                @if($category->dichvus && $category->dichvus->count() > 0)
                <div class="alert alert-success">
                    <i class="fas fa-box"></i>
                    <strong>Sản phẩm/Dịch vụ:</strong>
                    <p class="mb-0 mt-2">
                        Danh mục này có <strong>{{ $category->dichvus->count() }}</strong> sản phẩm/dịch vụ.
                    </p>
                    <small>
                        <a href="{{ route('admin.products.index', ['category' => $category->LoaiDV_SPID]) }}" class="text-decoration-none">
                            <i class="fas fa-arrow-right"></i> Xem danh sách
                        </a>
                    </small>
                </div>
                @else
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-circle"></i>
                    <small>
                        Danh mục này chưa có sản phẩm/dịch vụ nào.
                    </small>
                </div>
                @endif
            </div>
        </div>

        <hr>

        <div class="d-flex justify-content-between align-items-center">
            <div>
                @if($category->dichvus && $category->dichvus->count() > 0)
                <button type="button" class="btn btn-danger" disabled title="Không thể xóa danh mục có sản phẩm">
                    <i class="fas fa-trash"></i> Không thể xóa
                </button>
                @else
                <button type="button" class="btn btn-danger" onclick="deleteCategory()">
                    <i class="fas fa-trash"></i> Xóa danh mục
                </button>
                @endif
            </div>

            <div>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Hủy
                </a>
                <button type="submit" id="submitBtn" class="btn btn-primary">
                    <i class="fas fa-save"></i> Cập nhật
                </button>
            </div>
        </div>
    </form>
</div>

<script src="{{ asset('js/api-utils.js') }}"></script>
<script>
const categoryId = {{ $category->LoaiDV_SPID }};
const hasProducts = {{ $category->dichvus && $category->dichvus->count() > 0 ? 'true' : 'false' }};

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
        
        const response = await apiPut(`/api/v1/admin/categories/${categoryId}`, formData);
        
        if (response.success) {
            Swal.fire({
                icon: 'success',
                title: 'Thành công!',
                text: 'Đã cập nhật danh mục',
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
        
        Swal.fire({
            icon: 'error',
            title: 'Lỗi!',
            text: error.message || 'Không thể cập nhật danh mục'
        });
        
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalHtml;
    }
});

async function deleteCategory() {
    if (hasProducts) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Không thể xóa',
                text: 'Danh mục có sản phẩm/dịch vụ. Vui lòng xóa hoặc chuyển sản phẩm trước.'
            });
        } else {
            alert('Không thể xóa danh mục có sản phẩm/dịch vụ');
        }
        return;
    }
    
    const result = await Swal.fire({
        icon: 'warning',
        title: 'Xác nhận xóa',
        text: 'Bạn có chắc muốn xóa danh mục này? Hành động này không thể hoàn tác!',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Xóa',
        cancelButtonText: 'Hủy'
    });

    if (!result.isConfirmed) return;
    
    try {
        const response = await apiDelete(`/api/v1/admin/categories/${categoryId}`);
        
        if (response.success) {
            Swal.fire({
                icon: 'success',
                title: 'Đã xóa!',
                text: 'Danh mục đã được xóa',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                window.location.href = '{{ route("admin.categories.index") }}';
            });
        }
    } catch (error) {
        console.error('Error:', error);
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Lỗi!',
                text: error.message || 'Không thể xóa danh mục'
            });
        } else {
            alert('Lỗi: ' + (error.message || 'Không thể xóa danh mục'));
        }
    }
}
</script>
@endsection
