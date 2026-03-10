
// Base API URL
const API_BASE_URL = '/api/v1';

/**
 * Get CSRF token from meta tag
 */
function getCsrfToken() {
    const token = document.querySelector('meta[name="csrf-token"]');
    return token ? token.getAttribute('content') : '';
}

/**
 * Generic API call function
 * @param {string} endpoint - API endpoint (without base URL)
 * @param {object} options - Fetch options
 * @returns {Promise}
 */
async function apiCall(endpoint, options = {}) {
    // If endpoint already has full path starting with /api, use it directly
    // Otherwise, prepend API_BASE_URL
    const url = endpoint.startsWith('/api') || endpoint.startsWith('http') 
        ? endpoint 
        : `${API_BASE_URL}${endpoint}`;
    
    const defaultOptions = {
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin'
    };

    const mergedOptions = {
        ...defaultOptions,
        ...options,
        headers: {
            ...defaultOptions.headers,
            ...options.headers
        }
    };

    try {
        const response = await fetch(url, mergedOptions);

        // Read response as text first to handle empty bodies (e.g., 204 No Content)
        const text = await response.text();
        let data = null;

        if (text) {
            try {
                data = JSON.parse(text);
            } catch (e) {
                // If response isn't valid JSON, keep raw text in data for error messages
                data = text;
            }
        }

        if (!response.ok) {
            throw {
                status: response.status,
                message: (data && data.message) ? data.message : (typeof data === 'string' && data) ? data : 'An error occurred',
                errors: (data && data.errors) ? data.errors : null,
                data: data
            };
        }

        return data;
    } catch (error) {
        console.error('API Error:', error);
        throw error;
    }
}

/**
 * GET request
 * @param {string} endpoint - API endpoint
 * @param {object} params - Query parameters
 * @returns {Promise}
 */
async function apiGet(endpoint, params = {}) {
    // Filter out empty/null/undefined values
    const filteredParams = Object.entries(params).reduce((acc, [key, value]) => {
        // Keep the value if it's not null, undefined, or empty string
        if (value !== null && value !== undefined && value !== '') {
            acc[key] = value;
        }
        return acc;
    }, {});
    
    const queryString = new URLSearchParams(filteredParams).toString();
    const url = queryString ? `${endpoint}?${queryString}` : endpoint;
    
    return apiCall(url, {
        method: 'GET'
    });
}

/**
 * POST request
 * @param {string} endpoint - API endpoint
 * @param {object} data - Request body
 * @returns {Promise}
 */
async function apiPost(endpoint, data = {}) {
    return apiCall(endpoint, {
        method: 'POST',
        body: JSON.stringify(data)
    });
}

/**
 * PUT request
 * @param {string} endpoint - API endpoint
 * @param {object} data - Request body
 * @returns {Promise}
 */
async function apiPut(endpoint, data = {}) {
    return apiCall(endpoint, {
        method: 'PUT',
        body: JSON.stringify(data)
    });
}

/**
 * DELETE request
 * @param {string} endpoint - API endpoint
 * @param {object} data - Optional request body
 * @returns {Promise}
 */
async function apiDelete(endpoint, data = null) {
    const options = {
        method: 'DELETE'
    };
    
    // Add body if data is provided
    if (data) {
        options.body = JSON.stringify(data);
    }
    
    return apiCall(endpoint, options);
}

/**
 * Upload file with FormData
 * @param {string} endpoint - API endpoint
 * @param {FormData} formData - Form data with files
 * @returns {Promise}
 */
async function apiUpload(endpoint, formData) {
    const url = endpoint.startsWith('http') ? endpoint : `${API_BASE_URL}${endpoint}`;
    
    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(),
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData,
            credentials: 'same-origin'
        });

        const data = await response.json();

        if (!response.ok) {
            throw {
                status: response.status,
                message: data.message || 'Upload failed',
                errors: data.errors || null,
                data: data
            };
        }

        return data;
    } catch (error) {
        console.error('Upload Error:', error);
        throw error;
    }
}

/**
 * Show loading indicator
 * @param {string|HTMLElement} target - Target element or selector
 */
function showLoading(target) {
    const element = typeof target === 'string' ? document.querySelector(target) : target;
    if (element) {
        element.innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i><p class="mt-2">Đang tải...</p></div>';
    }
}

/**
 * Show error message
 * @param {string|HTMLElement} target - Target element or selector
 * @param {string} message - Error message
 */
function showError(target, message) {
    const element = typeof target === 'string' ? document.querySelector(target) : target;
    if (element) {
        element.innerHTML = `<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> ${message}</div>`;
    }
}

/**
 * Show success message using toast/alert
 * @param {string} message - Success message
 */
function showSuccessMessage(message) {
    // Check if SweetAlert2 is available
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'success',
            title: 'Thành công!',
            text: message,
            timer: 3000,
            showConfirmButton: false
        });
    } else {
        alert(message);
    }
}

/**
 * Show error message using toast/alert
 * @param {string} message - Error message
 */
function showErrorMessage(message) {
    // Check if SweetAlert2 is available
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'error',
            title: 'Lỗi!',
            text: message
        });
    } else {
        alert(message);
    }
}

/**
 * Format currency (VND)
 * @param {number} amount - Amount to format
 * @returns {string}
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND'
    }).format(amount);
}

/**
 * Format date
 * @param {string} dateString - Date string
 * @param {string} format - Format type ('short', 'long', 'datetime')
 * @returns {string}
 */
function formatDate(dateString, format = 'short') {
    if (!dateString) return '';
    
    const date = new Date(dateString);
    
    switch(format) {
        case 'short':
            return date.toLocaleDateString('vi-VN');
        case 'long':
            return date.toLocaleDateString('vi-VN', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        case 'datetime':
            return date.toLocaleString('vi-VN');
        default:
            return date.toLocaleDateString('vi-VN');
    }
}

/**
 * Debounce function for search inputs
 * @param {Function} func - Function to debounce
 * @param {number} delay - Delay in milliseconds
 * @returns {Function}
 */
function debounce(func, delay = 300) {
    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), delay);
    };
}

/**
 * Handle pagination click
 * @param {Function} loadDataFunc - Function to load data
 * @param {string} containerSelector - Pagination container selector
 */
function handlePagination(loadDataFunc, containerSelector) {
    const container = document.querySelector(containerSelector);
    if (container) {
        container.addEventListener('click', (e) => {
            if (e.target.classList.contains('page-link')) {
                e.preventDefault();
                const page = e.target.dataset.page;
                if (page) {
                    loadDataFunc(page);
                }
            }
        });
    }
}

/**
 * Generate pagination HTML
 * @param {object} paginationData - Pagination data from API
 * @returns {string}
 */
function generatePaginationHTML(paginationData) {
    if (!paginationData || paginationData.last_page <= 1) {
        return '';
    }

    let html = '<nav><ul class="pagination justify-content-center">';
    
    // Previous button
    if (paginationData.current_page > 1) {
        html += `<li class="page-item">
            <a class="page-link" href="#" data-page="${paginationData.current_page - 1}">
                <i class="fas fa-chevron-left"></i>
            </a>
        </li>`;
    }
    
    // Page numbers
    for (let i = 1; i <= paginationData.last_page; i++) {
        if (i === paginationData.current_page) {
            html += `<li class="page-item active"><span class="page-link">${i}</span></li>`;
        } else if (
            i === 1 || 
            i === paginationData.last_page || 
            (i >= paginationData.current_page - 2 && i <= paginationData.current_page + 2)
        ) {
            html += `<li class="page-item">
                <a class="page-link" href="#" data-page="${i}">${i}</a>
            </li>`;
        } else if (
            i === paginationData.current_page - 3 || 
            i === paginationData.current_page + 3
        ) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
    }
    
    // Next button
    if (paginationData.current_page < paginationData.last_page) {
        html += `<li class="page-item">
            <a class="page-link" href="#" data-page="${paginationData.current_page + 1}">
                <i class="fas fa-chevron-right"></i>
            </a>
        </li>`;
    }
    
    html += '</ul></nav>';
    return html;
}

/**
 * Validate form and return errors
 * @param {HTMLFormElement} form - Form element
 * @returns {object} - Validation errors
 */
function validateForm(form) {
    const errors = {};
    const inputs = form.querySelectorAll('[required]');
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            errors[input.name] = 'Trường này là bắt buộc';
        }
    });
    
    return errors;
}

/**
 * Display validation errors on form
 * @param {HTMLFormElement} form - Form element
 * @param {object} errors - Validation errors
 */
function displayFormErrors(form, errors) {
    // Clear previous errors
    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
    
    // Display new errors
    for (const [field, messages] of Object.entries(errors)) {
        const input = form.querySelector(`[name="${field}"]`);
        if (input) {
            input.classList.add('is-invalid');
            const errorDiv = document.createElement('div');
            errorDiv.className = 'invalid-feedback d-block';
            errorDiv.textContent = Array.isArray(messages) ? messages[0] : messages;
            input.parentElement.appendChild(errorDiv);
        }
    }
}

/**
 * Clear form errors
 * @param {HTMLFormElement} form - Form element
 */
function clearFormErrors(form) {
    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
}
