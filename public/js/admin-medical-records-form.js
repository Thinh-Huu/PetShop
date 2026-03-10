document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('medical-form');
    if (!form) return;

    // Ensure date input cannot select past dates (client-side safeguard)
    const ngayKhamInput = document.getElementById('NgayKham');
    if (ngayKhamInput) {
        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const dd = String(today.getDate()).padStart(2, '0');
        const todayStr = `${yyyy}-${mm}-${dd}`;
        // Set min attribute (will be ignored if server wants past dates for edits)
        try { ngayKhamInput.setAttribute('min', todayStr); } catch (e) {}
    }

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        // Clear any previous errors
        displayFormErrors(form, {});

        // Collect form data
        const formData = {};
        const elements = Array.from(form.elements).filter(el => el.name);
        elements.forEach(el => {
            if (el.type === 'checkbox') {
                formData[el.name] = el.checked ? el.value : '';
            } else if (el.type === 'radio') {
                if (el.checked) formData[el.name] = el.value;
            } else {
                formData[el.name] = el.value;
            }
        });

        // Basic client-side validation (required fields)
        const clientErrors = validateForm(form);
        // Validate NgayKham is not in the past
        if (ngayKhamInput && ngayKhamInput.value) {
            const selected = new Date(ngayKhamInput.value + 'T00:00:00');
            const today = new Date();
            today.setHours(0,0,0,0);
            if (selected < today) {
                clientErrors['NgayKham'] = 'Ngày khám không được ở quá khứ.';
            }
        }
        if (Object.keys(clientErrors).length) {
            displayFormErrors(form, clientErrors);
            return;
        }

        // Determine whether this is create or update
        const medicalId = form.getAttribute('data-medical-id');

            // Confirm with SweetAlert before sending
            if (typeof Swal !== 'undefined') {
                const title = medicalId ? 'Xác nhận cập nhật bệnh án' : 'Xác nhận tạo bệnh án';
                const confirmRes = await Swal.fire({
                    title: title,
                    text: medicalId ? 'Bạn có chắc chắn muốn lưu thay đổi cho bệnh án này?' : 'Bạn có chắc chắn muốn tạo bệnh án mới?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Có, lưu',
                    cancelButtonText: 'Hủy'
                });
                if (!confirmRes.isConfirmed) return;
            }

            try {
                if (medicalId) {
                    // Update
                    const res = await apiPut(`/admin/medical-records/${medicalId}`, formData);
                    showSuccessMessage('Cập nhật bệnh án thành công');
                    // Redirect to the show page
                    window.location.href = `/admin/medical-records/${medicalId}`;
                } else {
                    // Create
                    const res = await apiPost('/admin/medical-records', formData);
                    showSuccessMessage('Tạo bệnh án thành công');
                    // If API returned the created id, navigate to its detail page, otherwise go to index
                    const createdId = res && res.data && (res.data.BenhAnID || res.data.id);
                    if (createdId) {
                        window.location.href = `/admin/medical-records/${createdId}`;
                    } else {
                        window.location.href = '/admin/medical-records';
                    }
                }
        } catch (err) {
            // If validation errors from server
            if (err && err.status === 422 && err.errors) {
                displayFormErrors(form, err.errors);
                return;
            }

            // Generic error
            console.error(err);
            const message = err && err.message ? err.message : 'Lỗi khi lưu dữ liệu';
            showErrorMessage(message);
        }
    });
});
