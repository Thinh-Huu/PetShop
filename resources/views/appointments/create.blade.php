@extends('layouts.app')

@section('content')
<div class="appointment-create-page">
    <div class="container py-5">
        <!-- Page Header -->
        <div class="page-header text-center mb-5">
            <div class="header-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <h1 class="page-title">Đặt Lịch Khám</h1>
            <p class="page-subtitle">Chăm sóc sức khỏe toàn diện cho thú cưng của bạn</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Alert Messages -->
                @if(session('error'))
                    <div class="alert alert-danger alert-modern alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($pets->count() == 0)
                    <div class="no-pets-card">
                        <div class="no-pets-icon">
                            <i class="fas fa-paw"></i>
                        </div>
                        <h4>Chưa có thú cưng</h4>
                        <p>Bạn cần thêm thông tin thú cưng trước khi đặt lịch khám</p>
                        <a href="{{ route('pets.create') }}" class="btn btn-add-pet">
                            <i class="fas fa-plus me-2"></i>Thêm Thú Cưng Ngay
                        </a>
                    </div>
                @else
                <!-- Appointment Form Card -->
                <div class="appointment-form-card">
                    <form action="{{ route('appointments.store') }}" method="POST" id="appointmentForm">
                        @csrf

                        {{-- Server-side validation summary --}}
                        @if($errors->any())
                            <div class="alert alert-danger alert-modern">
                                <strong><i class="fas fa-exclamation-triangle me-2"></i>Vui lòng sửa các lỗi sau:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if(session('success'))
                            <div class="alert alert-success alert-modern alert-dismissible fade show">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Pet Selection -->
                        <div class="form-section">
                            <div class="section-header">
                                <div class="section-icon">
                                    <i class="fas fa-paw"></i>
                                </div>
                                <div class="section-info">
                                    <h5 class="section-title">Chọn Thú Cưng</h5>
                                    <p class="section-desc">Chọn thú cưng cần khám bệnh</p>
                                </div>
                            </div>
                            <select name="ThuCungID" class="form-select-modern @error('ThuCungID') is-invalid @enderror" required>
                                <option value="">-- Chọn thú cưng của bạn --</option>
                                @foreach($pets as $pet)
                                <option value="{{ $pet->ThuCungID }}" {{ old('ThuCungID') == $pet->ThuCungID ? 'selected' : '' }}>
                                    {{ $pet->TenThuCung }}
                                </option>
                                @endforeach
                            </select>
                            @error('ThuCungID')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Service Selection -->
                        <div class="form-section">
                            <div class="section-header">
                                <div class="section-icon">
                                    <i class="fas fa-stethoscope"></i>
                                </div>
                                <div class="section-info">
                                    <h5 class="section-title">Loại Dịch Vụ</h5>
                                    <p class="section-desc">Nhập hoặc chọn dịch vụ cần sử dụng</p>
                                </div>
                            </div>
                            <div class="position-relative">
                                <div class="input-with-icon">
                                    <input type="text" 
                                           name="LoaiDatLich" 
                                           id="LoaiDatLichInput"
                                           class="form-input-modern @error('LoaiDatLich') is-invalid @enderror"
                                           placeholder="Bắt đầu nhập tên dịch vụ (Ví dụ: Khám tổng quát, Tiêm phòng...)" 
                                           autocomplete="off"
                                           value="{{ old('LoaiDatLich', request('service')) }}"
                                           required>
                                    <button type="button" class="input-action-btn" id="svcToggleBtn" title="Hiển thị danh sách dịch vụ">
                                        <i class="fas fa-chevron-down"></i>
                                    </button>
                                </div>
                                <div id="svcSuggestions" class="suggestions-dropdown" style="display:none;"></div>
                                <div class="form-hint">
                                    <i class="fas fa-lightbulb me-1"></i>
                                    Gợi ý: Nhập tên dịch vụ hoặc nhấn nút mũi tên để xem danh sách đầy đủ
                                </div>
                            </div>
                            @error('LoaiDatLich')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Date & Time Selection -->
                        <div class="form-section">
                            <div class="section-header">
                                <div class="section-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div class="section-info">
                                    <h5 class="section-title">Chọn Thời Gian</h5>
                                    <p class="section-desc">Chọn ngày và giờ phù hợp với lịch của bạn</p>
                                </div>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="input-label">
                                        <i class="fas fa-calendar me-2"></i>Ngày Hẹn
                                    </label>
                                    <input type="date" 
                                           id="ngayHen"
                                           name="NgayHen" 
                                           class="form-input-modern @error('ThoiGianHen') is-invalid @enderror"
                                           value="{{ old('NgayHen', now()->addDays(1)->format('Y-m-d')) }}"
                                           min="{{ now()->addDays(1)->format('Y-m-d') }}"
                                           required>
                                </div>
                                <div class="col-md-6">
                                    <label class="input-label">
                                        <i class="fas fa-clock me-2"></i>Giờ Hẹn
                                    </label>
                                    <input type="time" 
                                           id="gioHen"
                                           name="GioHen" 
                                           class="form-input-modern @error('ThoiGianHen') is-invalid @enderror"
                                           value="{{ old('GioHen', '09:00') }}"
                                           min="09:00"
                                           max="20:30"
                                           step="900"
                                           required>
                                </div>
                            </div>
                            <input type="hidden" name="ThoiGianHen" id="ThoiGianHen" value="{{ old('ThoiGianHen') }}">
                            <div class="form-hint mt-2">
                                <i class="fas fa-info-circle me-1"></i>
                                Giờ làm việc: 9:00 sáng - 20:30 tối
                            </div>
                            @error('ThoiGianHen')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div class="form-section">
                            <div class="section-header">
                                <div class="section-icon">
                                    <i class="fas fa-sticky-note"></i>
                                </div>
                                <div class="section-info">
                                    <h5 class="section-title">Ghi Chú</h5>
                                    <p class="section-desc">Thông tin bổ sung về tình trạng thú cưng</p>
                                </div>
                            </div>
                            <textarea name="GhiChu" 
                                      class="form-textarea-modern @error('GhiChu') is-invalid @enderror" 
                                      rows="5"
                                      placeholder="Mô tả triệu chứng, tình trạng sức khỏe hoặc yêu cầu đặc biệt của thú cưng...">{{ old('GhiChu') }}</textarea>
                            @error('GhiChu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Important Notes -->
                        <div class="info-box">
                            <div class="info-box-header">
                                <i class="fas fa-lightbulb me-2"></i>
                                <strong>Lưu ý quan trọng</strong>
                            </div>
                            <ul class="info-list">
                                <li>
                                    <i class="fas fa-check-circle"></i>
                                    <span>Giờ có thể đặt lịch: <strong>9:00 - 20:30</strong></span>
                                </li>
                                <li>
                                    <i class="fas fa-check-circle"></i>
                                    <span>Đặt lịch tối thiểu trước 1 ngày</span>
                                </li>
                                <li>
                                    <i class="fas fa-check-circle"></i>
                                    <span>Mang theo sổ tiêm phòng (nếu có)</span>
                                </li>
                                <li>
                                    <i class="fas fa-check-circle"></i>
                                    <span>Chuẩn bị thông tin về triệu chứng bệnh</span>
                                </li>
                                <li>
                                    <i class="fas fa-check-circle"></i>
                                    <span>Chúng tôi sẽ liên hệ xác nhận trong 24h</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Action Buttons -->
                        <div class="form-actions">
                            <a href="{{ route('appointments.index') }}" class="btn-secondary-modern">
                                <i class="fas fa-arrow-left me-2"></i>Quay lại
                            </a>
                            <button type="submit" class="btn-primary-modern" id="submitBtn">
                                <i class="fas fa-check-circle me-2"></i>Xác Nhận Đặt Lịch
                            </button>
                        </div>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
/* === Pet Shop Appointment Page Styles === */
.appointment-create-page {
    background: #FFF8F3;
    min-height: 100vh;
    padding-bottom: 40px;
}

.page-header {
    margin-top: 20px;
}

.header-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    background: #FF6B9D;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 15px rgba(255, 107, 157, 0.3);
}

.header-icon i {
    font-size: 38px;
    color: white;
}

.page-title {
    font-size: 38px;
    font-weight: 800;
    color: #2C3E50;
    margin-bottom: 10px;
}

.page-subtitle {
    font-size: 16px;
    color: #7F8C8D;
    font-weight: 400;
}

/* Alert Modern */
.alert-modern {
    border-radius: 12px;
    border: none;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    padding: 15px 20px;
    font-weight: 500;
}

/* No Pets Card */
.no-pets-card {
    background: white;
    border-radius: 20px;
    padding: 60px 40px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.no-pets-icon {
    width: 100px;
    height: 100px;
    margin: 0 auto 25px;
    background: #FFD700;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.no-pets-icon i {
    font-size: 45px;
    color: white;
}

.no-pets-card h4 {
    font-size: 24px;
    font-weight: 700;
    color: #2C3E50;
    margin-bottom: 12px;
}

.no-pets-card p {
    font-size: 16px;
    color: #7F8C8D;
    margin-bottom: 25px;
}

.btn-add-pet {
    display: inline-block;
    padding: 14px 35px;
    background: #90EE90;
    color: white;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    box-shadow: 0 4px 15px rgba(144, 238, 144, 0.3);
    transition: all 0.3s ease;
}

.btn-add-pet:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(144, 238, 144, 0.4);
    background: #7fd87f;
    color: white;
}

/* Appointment Form Card */
.appointment-form-card {
    background: white;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 2px solid #FFE4E1;
}

/* Form Sections */
.form-section {
    margin-bottom: 35px;
    padding-bottom: 35px;
    border-bottom: 2px solid #FFF0F5;
}

.form-section:last-of-type {
    border-bottom: none;
}

.section-header {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
}

.section-icon {
    width: 50px;
    height: 50px;
    background: #FF6B9D;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-right: 15px;
}

.section-icon i {
    font-size: 22px;
    color: white;
}

.section-info {
    flex-grow: 1;
}

.section-title {
    font-size: 18px;
    font-weight: 700;
    color: #2C3E50;
    margin: 0;
    line-height: 1.3;
}

.section-desc {
    font-size: 14px;
    color: #7F8C8D;
    margin: 2px 0 0 0;
}

/* Form Inputs */
.form-select-modern,
.form-input-modern,
.form-textarea-modern {
    border-radius: 12px;
    border: 2px solid #FFE4E1;
    padding: 14px 20px;
    font-size: 15px;
    color: #2C3E50;
    transition: all 0.3s ease;
    width: 100%;
}

.form-select-modern:focus,
.form-input-modern:focus,
.form-textarea-modern:focus {
    border-color: #FF6B9D;
    box-shadow: 0 0 0 4px rgba(255, 107, 157, 0.1);
    outline: none;
}

.form-select-modern.is-invalid,
.form-input-modern.is-invalid,
.form-textarea-modern.is-invalid {
    border-color: #f56565;
}

/* Input with Icon */
.input-with-icon {
    position: relative;
    display: flex;
    align-items: center;
}

.input-with-icon .form-input-modern {
    padding-right: 55px;
}

.input-action-btn {
    position: absolute;
    right: 5px;
    top: 50%;
    transform: translateY(-50%);
    width: 40px;
    height: 40px;
    border-radius: 8px;
    border: none;
    background: #FF6B9D;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.input-action-btn:hover {
    transform: translateY(-50%) scale(1.05);
    box-shadow: 0 4px 12px rgba(255, 107, 157, 0.4);
    background: #ff5a8d;
}

/* Suggestions Dropdown */
.suggestions-dropdown {
    position: absolute;
    top: calc(100% + 5px);
    left: 0;
    right: 0;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    z-index: 1000;
    max-height: 300px;
    overflow-y: auto;
    border: 2px solid #FFE4E1;
}

.suggestions-dropdown .suggestion-item {
    padding: 14px 20px;
    cursor: pointer;
    transition: all 0.2s ease;
    border-bottom: 1px solid #FFF0F5;
    background: white;
    border: none;
    width: 100%;
    text-align: left;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.suggestions-dropdown .suggestion-item:hover,
.suggestions-dropdown .suggestion-item.active {
    background: #FFF8F3;
    color: #FF6B9D;
}

.suggestions-dropdown .suggestion-item:last-child {
    border-bottom: none;
}

/* Form Hint */
.form-hint {
    font-size: 13px;
    color: #718096;
    margin-top: 8px;
    font-style: italic;
}

/* Input Label */
.input-label {
    font-size: 15px;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 10px;
    display: block;
}

/* Info Box */
.info-box {
    background: #FFF0F5;
    border-radius: 15px;
    padding: 25px 30px;
    margin-top: 30px;
    border-left: 5px solid #FF6B9D;
}

.info-box-header {
    font-size: 16px;
    font-weight: 700;
    color: #2C3E50;
    margin-bottom: 15px;
}

.info-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.info-list li {
    display: flex;
    align-items: flex-start;
    margin-bottom: 12px;
    color: #2C3E50;
    font-size: 14px;
}

.info-list li:last-child {
    margin-bottom: 0;
}

.info-list li i {
    color: #90EE90;
    font-size: 16px;
    margin-right: 12px;
    margin-top: 2px;
    flex-shrink: 0;
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    margin-top: 40px;
    padding-top: 30px;
    border-top: 2px solid #FFF0F5;
}

.btn-primary-modern,
.btn-secondary-modern {
    padding: 14px 35px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 16px;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.btn-primary-modern {
    background: #FF6B9D;
    color: white;
    box-shadow: 0 4px 15px rgba(255, 107, 157, 0.3);
}

.btn-primary-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 107, 157, 0.4);
    background: #ff5a8d;
    color: white;
}

.btn-secondary-modern {
    background: white;
    color: #7F8C8D;
    border: 2px solid #FFE4E1;
}

.btn-secondary-modern:hover {
    background: #FFF8F3;
    border-color: #FF6B9D;
    transform: translateY(-2px);
    color: #2C3E50;
}

/* Responsive */
@media (max-width: 768px) {
    .appointment-form-card {
        padding: 25px 20px;
    }
    
    .page-title {
        font-size: 28px;
    }
    
    .page-subtitle {
        font-size: 14px;
    }
    
    .header-icon {
        width: 65px;
        height: 65px;
    }
    
    .header-icon i {
        font-size: 30px;
    }
    
    .section-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .section-icon {
        margin-bottom: 12px;
    }
    
    .form-actions {
        flex-direction: column-reverse;
    }
    
    .btn-primary-modern,
    .btn-secondary-modern {
        width: 100%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ngayHen = document.getElementById('ngayHen');
    const gioHen = document.getElementById('gioHen');
    const thoiGianHen = document.getElementById('ThoiGianHen');
    const submitBtn = document.getElementById('submitBtn');
    
    // Hàm kết hợp ngày và giờ
    function updateThoiGianHen() {
        if (ngayHen.value && gioHen.value) {
            thoiGianHen.value = ngayHen.value + ' ' + gioHen.value + ':00';
        }
    }
    
    // Hàm kiểm tra giờ làm việc
    function validateWorkingHours() {
        const [hours, minutes] = gioHen.value.split(':').map(Number);
        const timeInMinutes = hours * 60 + minutes;
        const openTime = 9 * 60;
        const closeTime = 20 * 60 + 30;
        
        if (timeInMinutes < openTime || timeInMinutes > closeTime) {
            gioHen.setCustomValidity('Giờ hẹn phải trong khoảng 9:00 - 20:30');
            return false;
        } else {
            gioHen.setCustomValidity('');
            return true;
        }
    }
    
    ngayHen.addEventListener('change', updateThoiGianHen);
    gioHen.addEventListener('change', function() {
        validateWorkingHours();
        updateThoiGianHen();
    });
    
    gioHen.addEventListener('input', validateWorkingHours);
    
    document.getElementById('appointmentForm').addEventListener('submit', function(e) {
        updateThoiGianHen();
        
        if (!validateWorkingHours()) {
            e.preventDefault();
            alert('Vui lòng chọn giờ trong khung giờ làm việc: 9:00 - 20:30');
            return false;
        }
        
        const selectedDate = new Date(ngayHen.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate <= today) {
            e.preventDefault();
            alert('Vui lòng chọn ngày hẹn ít nhất sau 1 ngày!');
            return false;
        }
    });
    
    updateThoiGianHen();

    // Autocomplete for services
    const servicesData = {!! json_encode(isset($serviceList) ? $serviceList : []) !!};
    const svcInput = document.getElementById('LoaiDatLichInput');
    const suggestions = document.getElementById('svcSuggestions');

    function formatPrice(p) {
        if (!p && p !== 0) return '';
        return Number(p).toLocaleString('vi-VN') + 'đ';
    }

    function renderSuggestions(list) {
        if (!list.length) {
            suggestions.style.display = 'none';
            suggestions.innerHTML = '';
            return;
        }
        suggestions.innerHTML = '';
        list.forEach(item => {
            const el = document.createElement('button');
            el.type = 'button';
            el.className = 'suggestion-item';
            el.innerHTML = `<div><strong>${escapeHtml(item.Ten)}</strong></div><small class="text-muted">${item.GiaBan ? formatPrice(item.GiaBan) : ''}</small>`;
            el.addEventListener('click', function() {
                svcInput.value = item.Ten;
                suggestions.style.display = 'none';
            });
            suggestions.appendChild(el);
        });
        suggestions.style.display = 'block';
    }

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, function(m) {
            return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[m];
        });
    }

    if (svcInput) {
        svcInput.addEventListener('input', function() {
            const q = this.value.trim().toLowerCase();
            if (!q) {
                suggestions.style.display = 'none';
                return;
            }
            const matches = servicesData.filter(s => s.Ten.toLowerCase().includes(q)).slice(0, 10);
            renderSuggestions(matches);
        });

        svcInput.addEventListener('blur', function() {
            setTimeout(() => { suggestions.style.display = 'none'; }, 200);
        });

        let idx = -1;
        svcInput.addEventListener('keydown', function(e) {
            const items = suggestions.querySelectorAll('.suggestion-item');
            if (!items.length) return;
            
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                idx = Math.min(idx + 1, items.length - 1);
                items.forEach(i => i.classList.remove('active'));
                items[idx].classList.add('active');
                items[idx].scrollIntoView({block:'nearest'});
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                idx = Math.max(idx - 1, 0);
                items.forEach(i => i.classList.remove('active'));
                items[idx].classList.add('active');
                items[idx].scrollIntoView({block:'nearest'});
            } else if (e.key === 'Enter') {
                if (idx >= 0 && items[idx]) {
                    e.preventDefault();
                    items[idx].click();
                    idx = -1;
                }
            } else {
                idx = -1;
            }
        });
    }

    const svcToggleBtn = document.getElementById('svcToggleBtn');
    if (svcToggleBtn) {
        svcToggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (suggestions.style.display === 'block' && suggestions.dataset.full === '1') {
                suggestions.style.display = 'none';
                suggestions.dataset.full = '0';
                return;
            }
            renderSuggestions(servicesData);
            suggestions.dataset.full = '1';
            svcInput.focus();
        });
        
        svcToggleBtn.addEventListener('mousedown', function(e) {
            e.preventDefault();
        });
    }

    // If server-side validation errors exist, focus the first invalid field
    const hasServerErrors = {{ $errors->any() ? 'true' : 'false' }};
    if (hasServerErrors) {
        setTimeout(() => {
            const firstInvalid = document.querySelector('.is-invalid');
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                try { firstInvalid.focus(); } catch(e) { /* ignore */ }
            }
        }, 200);
    }
});
</script>
@endsection