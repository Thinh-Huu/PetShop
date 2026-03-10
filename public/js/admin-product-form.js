/**
 * Admin Product Form - Create/Edit Handler
 */

// Preview image when selected
function previewImage(event) {
    const container = document.getElementById('imagePreview');
    const placeholder = document.getElementById('imagePlaceholder');
    const removeFlag = document.getElementById('removeImageFlag');
    
    if (!event.target.files || !event.target.files[0]) {
        // If no file selected, hide preview and show placeholder
        const preview = document.getElementById('preview');
        if (preview) preview.style.display = 'none';
        if (container) container.style.display = 'none';
        if (placeholder) {
            placeholder.classList.remove('d-none');
            placeholder.classList.add('d-flex');
            placeholder.style.visibility = 'visible';
        }
        if (removeFlag) removeFlag.value = '0';
        return;
    }
    
    // Reset remove flag when new image is selected
    if (removeFlag) {
        removeFlag.value = '0';
    }
    
    const reader = new FileReader();
    reader.onload = function() {
        // Hide placeholder FIRST before showing preview
        if (placeholder) {
            placeholder.classList.remove('d-flex');
            placeholder.classList.add('d-none');
            placeholder.style.visibility = 'hidden';
        }
        
        let preview = document.getElementById('preview');
        
        // Create img element if it doesn't exist
        if (!preview) {
            preview = document.createElement('img');
            preview.id = 'preview';
            preview.alt = 'Preview';
            preview.style.cssText = 'max-width: 100%; max-height: 300px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: block;';
            preview.onerror = function() {
                removeImage();
            };
            if (container) {
                // Insert before remove button
                const removeBtn = container.querySelector('#removeImageBtn');
                if (removeBtn) {
                    container.insertBefore(preview, removeBtn);
                } else {
                    container.appendChild(preview);
                }
            }
        }
        
        // Update image source and show preview
        if (preview) {
            preview.src = reader.result;
            preview.style.display = 'block';
        }
        
        // Show container
        if (container) {
            container.style.display = 'block';
        }
        
        // Double-check placeholder is hidden (in case of timing issues)
        setTimeout(function() {
            if (placeholder) {
                placeholder.classList.remove('d-flex');
                placeholder.classList.add('d-none');
                placeholder.style.visibility = 'hidden';
            }
        }, 10);
    };
    
    reader.readAsDataURL(event.target.files[0]);
}

// Function to remove image (exposed globally for onclick)
window.removeImage = function() {
    const preview = document.getElementById('preview');
    const container = document.getElementById('imagePreview');
    const placeholder = document.getElementById('imagePlaceholder');
    const imageInput = document.getElementById('imageInput');
    const removeFlag = document.getElementById('removeImageFlag');
    
    // Clear file input
    if (imageInput) {
        imageInput.value = '';
    }
    
    // Hide preview, show placeholder
    if (preview) {
        preview.src = '';
        preview.style.display = 'none';
    }
    if (container) {
        container.style.display = 'none';
    }
    if (placeholder) {
        placeholder.classList.remove('d-none');
        placeholder.classList.add('d-flex');
        placeholder.style.visibility = 'visible';
    }
    
    // Set flag to remove image on save
    if (removeFlag) {
        removeFlag.value = '1';
    }
};

// Toggle vaccine fields based on category selection
document.addEventListener('DOMContentLoaded', function() {
    const categorySelect = document.querySelector('select[name="LoaiDV_SPID"]');
    const vaccineFields = document.getElementById('vaccineFields');
    const vaccineRequiredInputs = document.querySelectorAll('.vaccine-required');
    const loaiHinhSelect = document.querySelector('select[name="LoaiHinh"]');
    const inventoryField = document.getElementById('inventoryField');
    const donViInput = document.querySelector('input[name="DonViTinh"]');
    const thoiHanInput = document.getElementById('ThoiHanSuDung');
    const ngaySanXuatInput = document.getElementById('NgaySanXuat');
    
    if (categorySelect && vaccineFields) {
        categorySelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const categoryName = selectedOption.text.toLowerCase();
            
            // Determine if this category is a vaccine-type (used in multiple places)
            const isVaccineCategory = categoryName.includes('vaccine') || categoryName.includes('vắc xin') || categoryName.includes('vac xin') || categoryName.includes('tiêm') || categoryName.includes('tiem');

            // Show vaccine fields if category contains "vaccine" or "vắc xin"
            if (isVaccineCategory) {
                vaccineFields.style.display = 'block';
                // Make vaccine fields required
                document.getElementById('NuocSanXuat')?.setAttribute('required', 'required');
                document.getElementById('ThoiHanSuDung')?.setAttribute('required', 'required');
            } else {
                vaccineFields.style.display = 'none';
                // Remove required attribute
                document.getElementById('NuocSanXuat')?.removeAttribute('required');
                document.getElementById('ThoiHanSuDung')?.removeAttribute('required');
            }
            // adjust NgaySanXuat max based on ThoiHanSuDung if present
            if (thoiHanInput && ngaySanXuatInput) {
                if (thoiHanInput.value) {
                    ngaySanXuatInput.max = thoiHanInput.value;
                } else {
                    ngaySanXuatInput.removeAttribute('max');
                }
            }
            // Special case: if LoaiHinh is 'Dich vu' we normally hide inventory, but
            // show it again when the chosen category is a vaccine-type category.
            if (inventoryField && loaiHinhSelect) {
                const loaiHinhVal = loaiHinhSelect.value;
                if (loaiHinhVal === 'Dich vu') {
                    inventoryField.style.display = isVaccineCategory ? '' : 'none';
                }
            }
            // DonViTinh: disable for services; if vaccine-type service then auto-set to 'Lọ'
            if (donViInput && loaiHinhSelect) {
                const loaiHinhVal = loaiHinhSelect.value;
                if (loaiHinhVal === 'Dich vu') {
                    if (isVaccineCategory) {
                        donViInput.value = 'Lọ';
                        donViInput.setAttribute('value', 'Lọ');
                        donViInput.placeholder = 'Lọ';
                    } else {
                        donViInput.value = '';
                        donViInput.removeAttribute('value');
                        donViInput.placeholder = '';
                    }
                    donViInput.setAttribute('disabled', 'disabled');
                    donViInput.classList.remove('is-invalid');
                } else {
                    donViInput.removeAttribute('disabled');
                }
            }
        });
        // Trigger initial evaluation on page load
        categorySelect.dispatchEvent(new Event('change'));
    }

    // Hide inventory when LoaiHinh == 'Dich vu'
    if (loaiHinhSelect && inventoryField) {
        const toggleInventory = () => {
            const val = loaiHinhSelect.value;
            if (val === 'Dich vu') {
                // If category currently selected is a vaccine category, show inventory
                const selectedOption = document.querySelector('select[name="LoaiDV_SPID"]')?.options?.[document.querySelector('select[name="LoaiDV_SPID"]')?.selectedIndex];
                const categoryName = selectedOption ? (selectedOption.text || '').toLowerCase() : '';
                const isVaccineCategory = categoryName.includes('vaccine') || categoryName.includes('vắc xin') || categoryName.includes('tiêm vaccine') || categoryName.includes('vac xin') || categoryName.includes('tiem vaccine');
                inventoryField.style.display = isVaccineCategory ? '' : 'none';
                // Manage DonViTinh according to current selection
                if (donViInput) {
                    if (isVaccineCategory) {
                        donViInput.value = 'Lọ';
                        donViInput.setAttribute('value', 'Lọ');
                        donViInput.placeholder = 'Lọ';
                    } else {
                        donViInput.value = '';
                        donViInput.removeAttribute('value');
                        donViInput.placeholder = '';
                    }
                    donViInput.setAttribute('disabled', 'disabled');
                    donViInput.classList.remove('is-invalid');
                }
            } else {
                inventoryField.style.display = '';
                if (donViInput) {
                    donViInput.removeAttribute('disabled');
                }
            }
        };

        loaiHinhSelect.addEventListener('change', toggleInventory);
        // initial toggle
        toggleInventory();
    }

    // When ThoiHanSuDung changes, set NgaySanXuat.max
    if (thoiHanInput && ngaySanXuatInput) {
        thoiHanInput.addEventListener('change', function() {
            if (this.value) {
                ngaySanXuatInput.max = this.value;
                // If existing NgaySanXuat is after new ThoiHanSuDung, clear it
                if (ngaySanXuatInput.value && ngaySanXuatInput.value > this.value) {
                    ngaySanXuatInput.value = '';
                }
            } else {
                ngaySanXuatInput.removeAttribute('max');
            }
        });
    }
});

// Handle CREATE form submission
if (document.getElementById('createProductForm')) {
    document.getElementById('createProductForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submitBtn');
        const originalHtml = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang lưu...';
        
        // Clear previous errors
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
        
        try {
            // Client-side validations for vaccine dates
            const thoiHan = document.getElementById('ThoiHanSuDung');
            const ngaySX = document.getElementById('NgaySanXuat');
            const todayStr = new Date().toISOString().slice(0,10);
            if (thoiHan && thoiHan.value) {
                if (thoiHan.value < todayStr) {
                    Swal.fire({ icon: 'error', title: 'Lỗi', text: 'Thời hạn sử dụng không được là ngày trong quá khứ.' });
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                    return;
                }
            }
            if (thoiHan && ngaySX && thoiHan.value && ngaySX.value) {
                if (ngaySX.value > thoiHan.value) {
                    Swal.fire({ icon: 'error', title: 'Lỗi', text: 'Ngày sản xuất không được sau thời hạn sử dụng.' });
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                    return;
                }
            }

            // Create FormData for file upload
            const formData = new FormData(this);
            
            // Use fetch for FormData (apiPost doesn't support FormData)
            const response = await fetch('/api/v1/admin/products', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (response.ok && data.success) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công!',
                        text: 'Đã tạo sản phẩm/dịch vụ mới',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '/admin/products';
                    });
                } else {
                    alert('Đã tạo sản phẩm/dịch vụ mới');
                    window.location.href = '/admin/products';
                }
            } else {
                throw data;
            }
        } catch (error) {
            console.error('Error:', error);
            
            // Handle validation errors
            if (error.errors) {
                for (let field in error.errors) {
                    const input = document.querySelector(`[name="${field}"]`);
                    if (input) {
                        input.classList.add('is-invalid');
                        let feedback = input.nextElementSibling;
                        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                            feedback = input.parentElement.querySelector('.invalid-feedback');
                        }
                        if (feedback && feedback.classList.contains('invalid-feedback')) {
                            feedback.textContent = error.errors[field][0];
                            feedback.style.display = 'block';
                        }
                    }
                }
            }
            
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: error.message || 'Không thể tạo sản phẩm/dịch vụ'
                });
            } else {
                alert('Lỗi: ' + (error.message || 'Không thể tạo sản phẩm/dịch vụ'));
            }
            
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHtml;
        }
    });
}

// Handle EDIT form submission
if (document.getElementById('editProductForm')) {
    document.getElementById('editProductForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submitBtn');
        const originalHtml = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang cập nhật...';
        
        // Clear previous errors
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
        
        try {
            const productId = document.getElementById('productId').value;
            // Client-side validations for vaccine dates (edit)
            const thoiHan2 = document.getElementById('ThoiHanSuDung');
            const ngaySX2 = document.getElementById('NgaySanXuat');
            const todayStr2 = new Date().toISOString().slice(0,10);
            if (thoiHan2 && thoiHan2.value) {
                if (thoiHan2.value < todayStr2) {
                    Swal.fire({ icon: 'error', title: 'Lỗi', text: 'Thời hạn sử dụng không được là ngày trong quá khứ.' });
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                    return;
                }
            }
            if (thoiHan2 && ngaySX2 && thoiHan2.value && ngaySX2.value) {
                if (ngaySX2.value > thoiHan2.value) {
                    Swal.fire({ icon: 'error', title: 'Lỗi', text: 'Ngày sản xuất không được sau thời hạn sử dụng.' });
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                    return;
                }
            }
            const formData = new FormData(this);
            
            // Add _method for Laravel PUT request
            formData.append('_method', 'PUT');
            
            // Use fetch for FormData
            const response = await fetch(`/api/v1/admin/products/${productId}`, {
                method: 'POST', // Use POST with _method=PUT for FormData
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (response.ok && data.success) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công!',
                        text: 'Đã cập nhật sản phẩm/dịch vụ',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '/admin/products';
                    });
                } else {
                    alert('Đã cập nhật sản phẩm/dịch vụ');
                    window.location.href = '/admin/products';
                }
            } else {
                throw data;
            }
        } catch (error) {
            console.error('Error:', error);
            
            // Handle validation errors
            if (error.errors) {
                for (let field in error.errors) {
                    const input = document.querySelector(`[name="${field}"]`);
                    if (input) {
                        input.classList.add('is-invalid');
                        let feedback = input.nextElementSibling;
                        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                            feedback = input.parentElement.querySelector('.invalid-feedback');
                        }
                        if (feedback && feedback.classList.contains('invalid-feedback')) {
                            feedback.textContent = error.errors[field][0];
                            feedback.style.display = 'block';
                        }
                    }
                }
            }
            
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: error.message || 'Không thể cập nhật sản phẩm/dịch vụ'
                });
            } else {
                alert('Lỗi: ' + (error.message || 'Không thể cập nhật sản phẩm/dịch vụ'));
            }
            
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHtml;
        }
    });
}

// Handle DELETE
async function deleteProduct() {
    const productId = document.getElementById('productId')?.value;
    if (!productId) return;
    
    const confirmDelete = typeof Swal !== 'undefined' 
        ? await Swal.fire({
            icon: 'warning',
            title: 'Xác nhận xóa',
            text: 'Bạn có chắc muốn xóa sản phẩm/dịch vụ này? Hành động này không thể hoàn tác!',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Xóa',
            cancelButtonText: 'Hủy'
        }).then(result => result.isConfirmed)
        : confirm('Bạn có chắc muốn xóa sản phẩm/dịch vụ này?\n\nHành động này không thể hoàn tác!');
    
    if (!confirmDelete) return;
    
    try {
        const response = await apiDelete(`/api/v1/admin/products/${productId}`);
        
        if (response.success) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Đã xóa!',
                    text: 'Sản phẩm/dịch vụ đã được xóa',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = '/admin/products';
                });
            } else {
                alert('Đã xóa sản phẩm/dịch vụ');
                window.location.href = '/admin/products';
            }
        }
    } catch (error) {
        console.error('Error:', error);
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Lỗi!',
                text: error.message || 'Không thể xóa sản phẩm/dịch vụ'
            });
        } else {
            alert('Lỗi: ' + (error.message || 'Không thể xóa sản phẩm/dịch vụ'));
        }
    }
}
