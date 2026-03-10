document.addEventListener('DOMContentLoaded', () => {
    const appointmentId = window.__APPOINTMENT_ID;
    if (!appointmentId) return;

    const statusForm = document.getElementById('appointment-status-form');
    const statusSelect = document.getElementById('appointment-status-select');
    const deleteBtn = document.getElementById('appointment-delete-btn');

    async function updateStatus(e) {
        e.preventDefault();
        if (!statusSelect) return;
        const newStatus = statusSelect.value;
        try {
            // Call the admin API updateStatus route which expects 'TrangThaiLich'
            // This maps to: PUT /api/v1/admin/appointments/{id}/status
            const resp = await apiPut(`/admin/appointments/${appointmentId}/status`, { TrangThaiLich: newStatus });
            // Use Swal-aware helper
            showSuccessMessage(resp.message || 'Đã cập nhật trạng thái');
            // After updating, redirect back to the admin appointments list so the admin sees the updated list
            setTimeout(() => {
                window.location.href = '/admin/appointments';
            }, 1200);
            // update badge in page if present
            const badge = document.querySelector('.card .badge');
            if (badge) {
                const colorMap = {
                    'Chờ xác nhận': 'warning',
                    'Đã xác nhận': 'info',
                    'Hoàn thành': 'success',
                    'Đã hủy': 'danger'
                };
                const color = colorMap[newStatus] || 'secondary';
                badge.textContent = newStatus;
                badge.className = `badge bg-${color} fs-6`;
            }
        } catch (err) {
            console.error('Update status error', err);
            if (err.errors) {
                displayFormErrors(statusForm, err.errors);
            } else {
                showErrorMessage(err.message || 'Không thể cập nhật trạng thái');
            }
        }
    }

    async function deleteAppointment(e) {
        e.preventDefault();
        // Use Swal if available for confirmation
        if (typeof Swal !== 'undefined') {
            const result = await Swal.fire({
                title: 'Xác nhận xóa',
                text: 'Bạn có chắc muốn xóa lịch hẹn này? Hành động này không thể hoàn tác.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Có, xóa',
                cancelButtonText: 'Hủy',
                reverseButtons: true
            });
            if (!result.isConfirmed) return;
        } else {
            if (!confirm('Bạn có chắc muốn xóa lịch hẹn này?')) return;
        }

        try {
            const resp = await apiDelete(`/admin/appointments/${appointmentId}`);
            showSuccessMessage(resp.message || 'Đã xóa lịch hẹn');
            // redirect back to index
            window.location.href = '/admin/appointments';
        } catch (err) {
            console.error('Delete error', err);
            showErrorMessage(err.message || 'Không thể xóa lịch hẹn');
        }
    }

    if (statusForm) statusForm.addEventListener('submit', updateStatus);
    if (deleteBtn) deleteBtn.addEventListener('click', deleteAppointment);
});
