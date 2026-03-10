/**
 * Admin Pets - use RESTful API endpoints for create/update/delete
 */
document.addEventListener('DOMContentLoaded', () => {
    const petForm = document.getElementById('pet-form');
    if (petForm) {
        petForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);

            try {
                // If form has data-pet-id attribute, treat as update
                const petId = form.dataset.petId || null;

                // If a file was selected for AnhDaiDien, use multipart upload helper
                const fileInput = form.querySelector('input[name="AnhDaiDien"]');
                const hasFile = fileInput && fileInput.files && fileInput.files.length > 0;

                if (hasFile) {
                    // For update, use method spoofing (_method=PUT) because upload uses POST
                    if (petId) formData.append('_method', 'PUT');
                    const endpoint = petId ? `/admin/pets/${petId}` : '/admin/pets';
                    const resp = await apiUpload(endpoint, formData);
                    showSuccessMessage(resp.msg || (petId ? 'Cập nhật thành công' : 'Đã thêm thú cưng'));
                } else {
                    // No file -> build JSON payload but exclude file inputs (prevent sending AnhDaiDien as non-file)
                    const data = {};
                    const fields = form.querySelectorAll('input[name], select[name], textarea[name]');
                    fields.forEach(el => {
                        if (!el.name) return;
                        // Skip file inputs entirely
                        if (el.type === 'file') return;
                        // Handle checkboxes and radios
                        if (el.type === 'checkbox') {
                            data[el.name] = el.checked ? el.value : null;
                            return;
                        }
                        if (el.type === 'radio') {
                            // only set if checked
                            if (!el.checked) return;
                            data[el.name] = el.value;
                            return;
                        }
                        data[el.name] = el.value;
                    });

                    if (petId) {
                        const resp = await apiPut(`/admin/pets/${petId}`, data);
                        showSuccessMessage(resp.msg || 'Cập nhật thành công');
                    } else {
                        const resp = await apiPost('/admin/pets', data);
                        showSuccessMessage(resp.msg || 'Đã thêm thú cưng');
                    }
                }

                // Redirect back to admin pets index
                window.location.href = '/admin/pets';
            } catch (err) {
                console.error('Pet save error', err);
                // If server returned validation errors in `errors`, show them inline on the form
                if (err && err.errors && typeof displayFormErrors === 'function') {
                    // displayFormErrors will clear previous invalid states
                    displayFormErrors(form, err.errors);
                    // Also show a toast with the first message
                    const messages = Object.values(err.errors).flat();
                    showErrorMessage(messages[0] || 'Vui lòng kiểm tra các trường bắt buộc');
                } else if (err && err.errors) {
                    // fallback: join messages
                    const messages = Object.values(err.errors).flat();
                    showErrorMessage(messages.join('\n'));
                } else {
                    showErrorMessage(err.message || 'Lỗi khi lưu thú cưng');
                }
            }
        });
    }

    // Delete confirmation page button
    const confirmDeleteBtn = document.getElementById('confirm-delete-btn');
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', async (e) => {
            const petId = confirmDeleteBtn.dataset.petId;
            if (!petId) return;
                try {
                    // Use SweetAlert2 if available, otherwise fall back to native confirm
                    if (typeof Swal !== 'undefined') {
                        const result = await Swal.fire({
                            title: 'Xác nhận xóa',
                            text: 'Bạn có chắc chắn muốn xóa thú cưng này? Hành động không thể hoàn tác.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Có, xóa',
                            cancelButtonText: 'Hủy',
                            reverseButtons: true
                        });
                        if (!result.isConfirmed) return;
                    } else {
                        if (!confirm('Bạn có chắc chắn muốn xóa thú cưng này? Hành động không thể hoàn tác.')) return;
                    }

                    const resp = await apiDelete(`/admin/pets/${petId}`);
                    showSuccessMessage(resp.msg || 'Đã xóa thú cưng');
                    window.location.href = '/admin/pets';
                } catch (err) {
                    console.error('Delete error', err);
                    if (err && err.data && err.data.message) {
                        showErrorMessage(err.data.message);
                    } else {
                        showErrorMessage(err.message || 'Không thể xóa thú cưng');
                    }
                }
        });
    }
});
