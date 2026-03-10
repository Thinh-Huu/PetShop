/**
 * Admin Reviews Manager - search & filter & approve/delete
 */

const ReviewsManager = {
    currentPage: 1,
    perPage: 15,
    searchQuery: '',
    statusFilter: '',
    ratingFilter: '',

    async init() {
        this.setupEventListeners();
        this.loadReviews();
    },

    setupEventListeners() {
        const searchInput = document.getElementById('search-reviews');
        if (searchInput) {
            searchInput.addEventListener('input', debounce((e) => {
                this.searchQuery = e.target.value;
                this.currentPage = 1;
                this.loadReviews();
            }, 400));
        }

        const statusSelect = document.getElementById('filter-status');
        if (statusSelect) {
            statusSelect.addEventListener('change', (e) => {
                this.statusFilter = e.target.value;
                this.currentPage = 1;
                this.loadReviews();
            });
        }

        const ratingSelect = document.getElementById('filter-rating');
        if (ratingSelect) {
            ratingSelect.addEventListener('change', (e) => {
                this.ratingFilter = e.target.value;
                this.currentPage = 1;
                this.loadReviews();
            });
        }

        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('page-link') && e.target.dataset.page) {
                e.preventDefault();
                this.currentPage = parseInt(e.target.dataset.page);
                this.loadReviews();
            }
        });
    },

    async loadReviews() {
        const container = document.getElementById('reviews-table-container');
        if (!container) return;
        showLoading(container);

        try {
            const params = {
                page: this.currentPage,
                per_page: this.perPage
            };
            if (this.searchQuery) params.search = this.searchQuery;
            if (this.statusFilter) params.status = this.statusFilter;
            if (this.ratingFilter) params.rating = this.ratingFilter;

            const res = await apiGet('/api/v1/admin/reviews', params);
            if (res && res.success) {
                this.renderReviewsTable(res.data, res.pagination);
            } else {
                showError(container, 'Không thể tải danh sách đánh giá');
            }
        } catch (err) {
            console.error('Error loading reviews', err);
            showError(container, 'Không có dữ liệu');
        }
    },

    renderReviewsTable(reviews, pagination) {
        const container = document.getElementById('reviews-table-container');
        if (!container) return;

        if (!reviews || reviews.length === 0) {
            container.innerHTML = '<div class="alert alert-info">Không tìm thấy đánh giá nào</div>';
            return;
        }

        let html = '<div class="table-responsive"><table class="table table-hover">';
        html += '<thead class="table-light"><tr>';
        html += '<th style="width:70px">#</th>';
        html += '<th>Sản phẩm</th>';
        html += '<th style="width:180px">Người đánh giá</th>';
        html += '<th style="width:120px">Sao</th>';
        html += '<th>Nội dung</th>';
        html += '<th style="width:140px">Ngày</th>';
        html += '<th style="width:120px">Trạng thái</th>';
        html += '<th style="width:180px">Hành động</th>';
        html += '</tr></thead><tbody>';

        reviews.forEach(r => {
            const content = r.BinhLuan ? (r.BinhLuan.length > 120 ? r.BinhLuan.substring(0,120) + '...' : r.BinhLuan) : '';
            const statusBadge = r.TrangThaiDuyet == 1 ? '<span class="badge bg-success">Đã duyệt</span>' : '<span class="badge bg-warning">Đang chờ</span>';
            let stars = '';
            for (let i=0;i<5;i++) {
                stars += i < r.SoSao ? '<i class="fas fa-star text-warning"></i>' : '<i class="far fa-star text-muted"></i>';
            }

            html += '<tr>';
            html += `<td>${r.DanhGiaID}</td>`;
            html += `<td><strong>${r.ProductName || '-'}'</strong><br><small class="text-muted">${r.MaDV_SP || ''}</small></td>`;
            html += `<td>${r.KhachHangName || 'Ẩn danh'}</td>`;
            html += `<td>${stars}</td>`;
            html += `<td>${content}</td>`;
            html += `<td>${formatDate(r.NgayDanhGia, 'datetime')}</td>`;
            html += `<td>${statusBadge}</td>`;
            html += `<td>`;
            if (r.TrangThaiDuyet == 0) {
                html += `<button class="btn btn-sm btn-success me-2" onclick="ReviewsManager.approveReview(${r.DanhGiaID})"><i class=\"fas fa-check\"></i> Duyệt</button>`;
            }
            html += `<button class="btn btn-sm btn-danger" onclick="ReviewsManager.deleteReview(${r.DanhGiaID})"><i class=\"fas fa-trash\"></i> Xóa</button>`;
            html += `</td>`;
            html += '</tr>';
        });

        html += '</tbody></table></div>';
        if (pagination && pagination.last_page > 1) {
            html += generatePaginationHTML(pagination);
        }

        container.innerHTML = html;
    },

    async deleteReview(id) {
        const result = await Swal.fire({
            title: 'Xóa đánh giá?',
            text: 'Bạn có chắc chắn muốn xóa đánh giá này? Thao tác này không thể hoàn tác.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-trash me-1"></i> Xóa',
            cancelButtonText: '<i class="fas fa-times me-1"></i> Hủy'
        });

        if (!result.isConfirmed) return;

        try {
            // call API delete; treat any successful response as success
            const res = await apiDelete(`/api/v1/admin/reviews/${id}`);
            // Prefer unified success toast (uses Swal if available)
            if (typeof showSuccessMessage === 'function') {
                showSuccessMessage('Đánh giá đã được xóa thành công');
            } else {
                await Swal.fire({ icon: 'success', title: 'Đã xóa!', text: 'Đánh giá đã được xóa thành công', timer: 1500, showConfirmButton: false });
            }
            // reload list to reflect deletion
            this.loadReviews();
        } catch (err) {
            console.error('Delete error', err);
            if (typeof showErrorMessage === 'function') {
                showErrorMessage(err.message || 'Không thể xóa đánh giá');
            } else {
                await Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: err.message || 'Không thể xóa đánh giá',
                    confirmButtonText: 'Đóng'
                });
            }
        }
    },

    async approveReview(id) {
        const result = await Swal.fire({
            title: 'Duyệt đánh giá?',
            text: 'Đánh giá này sẽ được hiển thị công khai trên trang sản phẩm.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-check me-1"></i> Duyệt',
            cancelButtonText: '<i class="fas fa-times me-1"></i> Hủy'
        });

        if (!result.isConfirmed) return;

        try {
            const res = await apiPost(`/api/v1/admin/reviews/${id}/approve`);
            if (res && (res.status === 'success' || res.success)) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Đã duyệt!',
                    text: 'Đánh giá đã được duyệt và hiển thị công khai',
                    timer: 1500,
                    showConfirmButton: false
                });
                this.loadReviews();
            }
        } catch (err) {
            console.error('Approve error', err);
            await Swal.fire({
                icon: 'error',
                title: 'Lỗi!',
                text: err.message || 'Không thể duyệt đánh giá',
                confirmButtonText: 'Đóng'
            });
        }
    }
};

// Auto init when DOM ready
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('reviews-table-container')) {
        ReviewsManager.init();
    }
});
