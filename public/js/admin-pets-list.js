/**
 * Admin Pets List - fetch and render pets via RESTful admin API
 */
document.addEventListener('DOMContentLoaded', () => {
    const tbody = document.getElementById('pets-tbody');
    const paginationContainer = document.getElementById('pets-pagination');
    const searchInput = document.getElementById('pets-search');

    let currentQuery = '';

    async function loadPets(page = 1) {
        if (!tbody) return;
        try {
            showLoading(tbody);
            const resp = await apiGet('/admin/pets', { page, q: currentQuery });
            // resp expected to be a pagination object (current_page, data, last_page...)
            const data = resp.data || resp; // handle if API wraps under data
            renderPets(data);
            renderPagination(data);
        } catch (err) {
            console.error('Load pets error', err);
            showError(tbody, err.message || 'Không thể tải danh sách thú cưng');
        }
    }

    function renderPets(paginated) {
        const rows = paginated.data || paginated; // support both shapes
        if (!rows || rows.length === 0) {
            tbody.innerHTML = '<tr><td colspan="11" class="text-center text-muted py-3">Không có thú cưng nào</td></tr>';
            return;
        }

        tbody.innerHTML = rows.map(p => {
            const owner = p.owner_name || ((p.khachhang && p.khachhang.taikhoan) ? (p.khachhang.taikhoan.HoTen || p.khachhang.taikhoan.Email) : (p.khachhang ? (p.khachhang.HoTen || 'N/A') : 'N/A'));
            const breed = p.giongloai?.TenGiong || p.giongloai?.TenGiongLoai || 'N/A';
            const dob = p.NgaySinh ? formatDate(p.NgaySinh, 'short') : '-';
            const petType = p.giongloai?.LoaiThuCung || '';
            const petIcon = petType === 'Chó' ? 'fa-dog' : (petType === 'Mèo' ? 'fa-cat' : 'fa-paw');
            let avatarHtml = '';
            if (p.AnhDaiDienURL) {
                avatarHtml = `<img src="${escapeHtml(p.AnhDaiDienURL)}" alt="avatar" style="height:48px;width:48px;object-fit:cover;border-radius:6px;" onerror="this.onerror=null; this.style.display='none'; const placeholder = this.nextElementSibling; if(placeholder) placeholder.style.display='flex';">`;
                avatarHtml += `<div style="display:none; height:48px;width:48px;border-radius:6px;background:#f0f0f0;align-items:center;justify-content:center;"><i class="fas ${petIcon}" style="color:#FF6B9D;font-size:24px;"></i></div>`;
            } else {
                avatarHtml = `<div style="height:48px;width:48px;border-radius:6px;background:#f0f0f0;display:flex;align-items:center;justify-content:center;"><i class="fas ${petIcon}" style="color:#FF6B9D;font-size:24px;"></i></div>`;
            }
            const gender = p.GioiTinh || '-';
            const notes = escapeHtml(p.GhiChu || '');

            return `
                <tr>
                    <td>${p.ThuCungID}</td>
                    <td>${avatarHtml}</td>
                    <td>${escapeHtml(p.TenThuCung || '')}</td>
                    <td>${escapeHtml(owner)}</td>
                    <td>${escapeHtml(breed)}</td>
                    <td>${escapeHtml(p.MauLong || '')}</td>
                    <td>${escapeHtml(gender)}</td>
                    <td>${dob}</td>
                    <td>${p.CanNang ? (Number(p.CanNang).toFixed(1) + ' kg') : '-'}</td>
                    <td>${notes}</td>
                    <td>
                        <a href="/admin/pets/${p.ThuCungID}/edit" class="btn btn-sm btn-warning" aria-label="Sửa" title="Sửa">
                            <i class="fas fa-edit" aria-hidden="true"></i>
                        </a>
                        <a href="/admin/pets/${p.ThuCungID}/confirm-delete" class="btn btn-sm btn-danger" aria-label="Xóa" title="Xóa">
                            <i class="fas fa-trash" aria-hidden="true"></i>
                        </a>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function renderPagination(paginated) {
        const pg = paginated;
        if (!paginationContainer) return;
        // Use generatePaginationHTML helper if available and shape looks like Laravel paginator
        if (typeof generatePaginationHTML === 'function' && pg && pg.last_page) {
            paginationContainer.innerHTML = generatePaginationHTML({
                current_page: pg.current_page || pg.currentPage || 1,
                last_page: pg.last_page || pg.lastPage || 1
            });
            // attach click handler
            paginationContainer.querySelectorAll('.page-link').forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const page = link.dataset.page;
                    if (page) loadPets(Number(page));
                });
            });
        } else {
            paginationContainer.innerHTML = '';
        }
    }

    // Simple XSS-safe escaper for values inserted as HTML
    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // Search debounce
    if (searchInput) {
        const debounced = debounce((e) => {
            currentQuery = e.target.value.trim();
            loadPets(1);
        }, 350);
        searchInput.addEventListener('input', debounced);
    }

    // Initial load
    loadPets(1);
});
