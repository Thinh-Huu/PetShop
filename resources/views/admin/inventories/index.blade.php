@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="fas fa-warehouse"></i> Quản lý tồn kho</h3>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-list"></i> Danh sách sản phẩm
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="text" id="search-inventories" class="form-control" placeholder="Tìm kiếm sản phẩm hoặc mã...">
                </div>
                <div class="col-md-3">
                    <select id="filter-category" class="form-select">
                        <option value="">-- Tất cả loại --</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select id="filter-stock" class="form-select">
                        <option value="">-- Tất cả tồn kho --</option>
                        <option value="zero">Hết hàng (0)</option>
                        <option value="low">Ít (1 - 5)</option>
                        <option value="medium">Trung bình (6 - 10)</option>
                        <option value="high">Nhiều (&gt; 10)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="button" id="reset-inventory-filters" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-redo"></i> Xóa bộ lọc
                    </button>
                </div>
            </div>

            <div id="inventories-table-container">
                <!-- JS will load the inventories table via API and render here -->
                <div id="inventories-table-root" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>

<!-- Low stock warning modal (shown on page load if there are products with low stock) -->
@php
    $lowStockList = [];
    if (isset($lowStockProducts) && $lowStockProducts->count() > 0) {
        $lowStockList = $lowStockProducts->map(function($item){
            if ($item->product) {
                return [
                    'id' => $item->DV_SPID,
                    'code' => $item->product->MaDV_SP ?? '',
                    'name' => $item->product->Ten ?? '',
                    'stock' => $item->SoLuongTon ?? 0,
                    'category' => $item->product->loai->TenLoai ?? '',
                ];
            }
            return null;
        })->filter()->values()->toArray();
    }
@endphp

<!-- Hidden data container for low stock list -->
<script type="application/json" id="lowStockData">
@json($lowStockList)
</script>

<div class="modal fade" id="lowStockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle"></i> Cảnh báo: Sản phẩm sắp hết hàng
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if(count($lowStockList) === 0)
                    <p class="text-muted">Không có sản phẩm nào cần cảnh báo.</p>
                @else
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle"></i> 
                        Có <strong>{{ count($lowStockList) }}</strong> sản phẩm có tồn kho dưới mức cảnh báo ({{ $lowStockThreshold ?? 10 }} sản phẩm). Vui lòng nhập thêm hàng.
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="10%">Mã SP</th>
                                    <th width="40%">Tên sản phẩm</th>
                                    <th width="20%">Loại</th>
                                    <th width="15%" class="text-center">Tồn kho</th>
                                    <th width="15%" class="text-center">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lowStockList as $item)
                                <tr>
                                    <td><code>{{ $item['code'] }}</code></td>
                                    <td><strong>{{ $item['name'] }}</strong></td>
                                    <td><span class="badge bg-secondary">{{ $item['category'] }}</span></td>
                                    <td class="text-center">
                                        @if($item['stock'] == 0)
                                            <span class="badge bg-danger">Hết hàng</span>
                                        @else
                                            <span class="badge bg-warning">{{ $item['stock'] }} sản phẩm</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <input type="number" 
                                               name="SoLuongTon" 
                                               data-product-id="{{ $item['id'] }}"
                                               value="{{ $item['stock'] }}" 
                                               min="0" 
                                               class="form-control form-control-sm stock-input-modal" 
                                               style="width: 100px; display: inline-block;">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" id="save-all-stock-modal" class="btn btn-primary">
                    <i class="fas fa-save"></i> Lưu tất cả
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/api-utils.js') }}"></script>
<script src="{{ asset('js/admin-inventories.js') }}"></script>

@push('scripts')
<script>
    (function(){
        document.addEventListener('DOMContentLoaded', function(){
            try {
                var dataEl = document.getElementById('lowStockData');
                if (dataEl) {
                    var stockListText = dataEl.textContent || dataEl.innerText;
                    if (stockListText && stockListText.trim() !== '') {
                        try {
                            var lowStockData = JSON.parse(stockListText);
                            console.log('Low stock data:', lowStockData);
                            if (Array.isArray(lowStockData) && lowStockData.length > 0) {
                                var modalEl = document.getElementById('lowStockModal');
                                if (modalEl) {
                                    var bsModal = new bootstrap.Modal(modalEl);
                                    bsModal.show();
                                    console.log('Low stock modal shown');
                                } else {
                                    console.error('Low stock modal element not found');
                                }
                            } else {
                                console.log('No low stock products found');
                            }
                        } catch (parseError) {
                            console.error('JSON parse error:', parseError, 'Raw data:', stockListText);
                        }
                    } else {
                        console.log('No stock list data found');
                    }
                } else {
                    console.error('Low stock data element not found');
                }
            } catch (e) {
                console.error('Failed to show low stock modal', e);
            }

            // Handle save all stock button in modal
            document.getElementById('save-all-stock-modal').addEventListener('click', async function() {
                var inputs = document.querySelectorAll('#lowStockModal .stock-input-modal');
                var updates = [];
                var hasError = false;
                
                // Collect all updates
                inputs.forEach(function(input) {
                    var productId = input.getAttribute('data-product-id');
                    var newStock = parseInt(input.value, 10);
                    
                    if (isNaN(newStock) || newStock < 0) {
                        hasError = true;
                        input.classList.add('is-invalid');
                        return;
                    }
                    
                    input.classList.remove('is-invalid');
                    updates.push({
                        id: productId,
                        stock: newStock
                    });
                });
                
                if (hasError) {
                    if (typeof showErrorMessage === 'function') {
                        showErrorMessage('Vui lòng kiểm tra lại số lượng tồn kho. Tất cả giá trị phải là số nguyên >= 0.');
                    } else {
                        alert('Vui lòng kiểm tra lại số lượng tồn kho. Tất cả giá trị phải là số nguyên >= 0.');
                    }
                    return;
                }
                
                // Confirm update
                var confirmMsg = 'Xác nhận cập nhật tồn kho cho ' + updates.length + ' sản phẩm?';
                var confirmed = false;
                
                if (typeof Swal !== 'undefined') {
                    var result = await Swal.fire({
                        title: 'Xác nhận cập nhật',
                        html: '<div class="text-start"><p>Bạn có chắc chắn muốn cập nhật tồn kho cho <strong>' + updates.length + '</strong> sản phẩm?</p></div>',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Xác nhận',
                        cancelButtonText: 'Hủy'
                    });
                    confirmed = result.isConfirmed;
                } else {
                    confirmed = confirm(confirmMsg);
                }
                
                if (!confirmed) return;
                
                // Disable button and show loading
                var saveBtn = this;
                var originalText = saveBtn.innerHTML;
                saveBtn.disabled = true;
                saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang lưu...';
                
                try {
                    // Update all products
                    var successCount = 0;
                    var errorCount = 0;
                    var errors = [];
                    
                    for (var i = 0; i < updates.length; i++) {
                        try {
                            var payload = { SoLuongTon: updates[i].stock };
                            if (typeof apiPut === 'function') {
                                await apiPut('/api/v1/admin/inventories/' + updates[i].id, payload);
                                successCount++;
                            } else {
                                // Fallback to web route
                                var formData = new FormData();
                                formData.append('SoLuongTon', updates[i].stock);
                                formData.append('_method', 'PUT');
                                var csrfToken = document.querySelector('meta[name="csrf-token"]');
                                if (csrfToken) {
                                    formData.append('_token', csrfToken.getAttribute('content'));
                                }
                                
                                var response = await fetch('/admin/inventories/' + updates[i].id, {
                                    method: 'POST',
                                    body: formData,
                                    headers: {
                                        'X-Requested-With': 'XMLHttpRequest'
                                    }
                                });
                                
                                if (!response.ok) {
                                    throw new Error('Cập nhật thất bại');
                                }
                                successCount++;
                            }
                        } catch (err) {
                            errorCount++;
                            errors.push('Sản phẩm ID: ' + updates[i].id);
                        }
                    }
                    
                    // Show result message
                    if (errorCount === 0) {
                        if (typeof showSuccessMessage === 'function') {
                            showSuccessMessage('Đã cập nhật tồn kho thành công cho ' + successCount + ' sản phẩm');
                        }
                        
                        // Reload main inventory table to reflect changes
                        if (typeof window.loadInventories === 'function') {
                            var scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
                            sessionStorage.setItem('inventoryScrollPosition', scrollPosition.toString());
                            var currentPage = window.currentInventoryPage || 1;
                            sessionStorage.setItem('inventoryCurrentPage', currentPage.toString());
                            window.loadInventories(currentPage);
                        }
                        
                        // Close modal
                        var modal = bootstrap.Modal.getInstance(document.getElementById('lowStockModal'));
                        if (modal) {
                            modal.hide();
                            // Remove backdrop manually
                            setTimeout(function() {
                                var backdrops = document.querySelectorAll('.modal-backdrop');
                                backdrops.forEach(function(backdrop) {
                                    backdrop.remove();
                                });
                                document.body.classList.remove('modal-open');
                                document.body.style.overflow = '';
                                document.body.style.paddingRight = '';
                            }, 300);
                        }
                    } else {
                        if (typeof showErrorMessage === 'function') {
                            showErrorMessage('Cập nhật thành công ' + successCount + ' sản phẩm. Lỗi ' + errorCount + ' sản phẩm: ' + errors.join(', '));
                        } else {
                            alert('Cập nhật thành công ' + successCount + ' sản phẩm. Lỗi ' + errorCount + ' sản phẩm.');
                        }
                    }
                } catch (err) {
                    console.error('Update stock error:', err);
                    if (typeof showErrorMessage === 'function') {
                        showErrorMessage(err.message || 'Không thể cập nhật tồn kho');
                    } else {
                        alert('Lỗi: ' + (err.message || 'Không thể cập nhật tồn kho'));
                    }
                } finally {
                    // Re-enable button
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = originalText;
                }
            });
            
            // Function to update modal content with new low stock data
            window.updateLowStockModalContent = function(lowStockData, threshold) {
                var tbody = document.querySelector('#lowStockModal tbody');
                var alertDiv = document.querySelector('#lowStockModal .alert-warning');
                var modal = document.getElementById('lowStockModal');
                
                if (!tbody) return;
                
                // Clear existing rows
                tbody.innerHTML = '';
                
                if (lowStockData.length === 0) {
                    // No more low stock items, close modal
                    var bsModal = bootstrap.Modal.getInstance(modal);
                    if (bsModal) {
                        bsModal.hide();
                        // Remove backdrop manually if it remains
                        setTimeout(function() {
                            var backdrops = document.querySelectorAll('.modal-backdrop');
                            backdrops.forEach(function(backdrop) {
                                backdrop.remove();
                            });
                            document.body.classList.remove('modal-open');
                            document.body.style.overflow = '';
                            document.body.style.paddingRight = '';
                        }, 300);
                    }
                    return;
                }
                
                // Add new rows
                lowStockData.forEach(function(item) {
                    var row = document.createElement('tr');
                    var stockBadge = item.stock === 0 
                        ? '<span class="badge bg-danger">Hết hàng</span>'
                        : '<span class="badge bg-warning">' + item.stock + ' sản phẩm</span>';
                    
                    row.innerHTML = 
                        '<td><code>' + (item.code || '') + '</code></td>' +
                        '<td><strong>' + (item.name || '') + '</strong></td>' +
                        '<td><span class="badge bg-secondary">' + (item.category || '') + '</span></td>' +
                        '<td class="text-center">' + stockBadge + '</td>' +
                        '<td class="text-center">' +
                            '<input type="number" ' +
                                   'name="SoLuongTon" ' +
                                   'data-product-id="' + item.id + '" ' +
                                   'value="' + item.stock + '" ' +
                                   'min="0" ' +
                                   'class="form-control form-control-sm stock-input-modal" ' +
                                   'style="width: 100px; display: inline-block;">' +
                        '</td>';
                    tbody.appendChild(row);
                });
                
                // Update alert
                if (alertDiv) {
                    alertDiv.innerHTML = '<i class="fas fa-info-circle"></i> Có <strong>' + lowStockData.length + '</strong> sản phẩm có tồn kho dưới mức cảnh báo (' + threshold + ' sản phẩm). Vui lòng nhập thêm hàng.';
                }
            }
        });
    })();
</script>
@endpush

@endsection