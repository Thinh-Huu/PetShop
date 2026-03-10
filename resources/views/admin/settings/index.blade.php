@extends('layouts.admin')

@section('title', 'Cài đặt hệ thống')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <div class="card shadow-sm" style="border: none; border-radius: 15px; background: linear-gradient(135deg, #FF6B9D 0%, #FF8FB3 100%);">
                <div class="card-body py-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="text-white mb-1"><i class="fas fa-cog me-2"></i>Cài đặt hệ thống</h3>
                            <p class="text-white-50 mb-0">Quản lý cài đặt nhắc nhở lịch hẹn</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm" style="border: none; border-radius: 12px;">
                <div class="card-header bg-white" style="border-bottom: 2px solid #FFE5EC; border-radius: 12px 12px 0 0;">
                    <h5 class="mb-0"><i class="fas fa-bell me-2" style="color: #FF6B9D;"></i>Cài đặt nhắc nhở</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-calendar-check me-2" style="color: #FF6B9D;"></i>
                                Thời gian nhắc nhở lịch dịch vụ
                            </label>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label for="appointment_reminder_hours" class="form-label small text-muted">Giờ</label>
                                    <div class="input-group">
                                        <input type="number" 
                                               class="form-control @error('appointment_reminder_hours') is-invalid @enderror" 
                                               id="appointment_reminder_hours"
                                               name="appointment_reminder_hours" 
                                               value="{{ $errors->any() ? old('appointment_reminder_hours', $settings['appointment']['hours']) : $settings['appointment']['hours'] }}"
                                               min="0" 
                                               max="168"
                                               required>
                                        <span class="input-group-text">giờ</span>
                                    </div>
                                    @error('appointment_reminder_hours')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="appointment_reminder_minutes" class="form-label small text-muted">Phút</label>
                                    <div class="input-group">
                                        <input type="number" 
                                               class="form-control @error('appointment_reminder_minutes') is-invalid @enderror" 
                                               id="appointment_reminder_minutes"
                                               name="appointment_reminder_minutes" 
                                               value="{{ $errors->any() ? old('appointment_reminder_minutes', $settings['appointment']['minutes']) : $settings['appointment']['minutes'] }}"
                                               min="0" 
                                               max="59"
                                               required>
                                        <span class="input-group-text">phút</span>
                                    </div>
                                    @error('appointment_reminder_minutes')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <small class="form-text text-muted mt-2 d-block">
                                <i class="fas fa-info-circle me-1"></i>
                                Thời gian gửi email nhắc nhở trước khi hẹn dịch vụ. 
                                <strong>Mặc định: 12 giờ 0 phút</strong>. 
                                Để test, có thể đặt: <strong>0 giờ 1 phút</strong> hoặc <strong>0 giờ 5 phút</strong>.
                            </small>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-syringe me-2" style="color: #FF6B9D;"></i>
                                Thời gian nhắc nhở lịch tiêm phòng
                            </label>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label for="vaccination_reminder_hours" class="form-label small text-muted">Giờ</label>
                                    <div class="input-group">
                                        <input type="number" 
                                               class="form-control @error('vaccination_reminder_hours') is-invalid @enderror" 
                                               id="vaccination_reminder_hours"
                                               name="vaccination_reminder_hours" 
                                               value="{{ $errors->any() ? old('vaccination_reminder_hours', $settings['vaccination']['hours']) : $settings['vaccination']['hours'] }}"
                                               min="0" 
                                               max="168"
                                               required>
                                        <span class="input-group-text">giờ</span>
                                    </div>
                                    @error('vaccination_reminder_hours')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="vaccination_reminder_minutes" class="form-label small text-muted">Phút</label>
                                    <div class="input-group">
                                        <input type="number" 
                                               class="form-control @error('vaccination_reminder_minutes') is-invalid @enderror" 
                                               id="vaccination_reminder_minutes"
                                               name="vaccination_reminder_minutes" 
                                               value="{{ $errors->any() ? old('vaccination_reminder_minutes', $settings['vaccination']['minutes']) : $settings['vaccination']['minutes'] }}"
                                               min="0" 
                                               max="59"
                                               required>
                                        <span class="input-group-text">phút</span>
                                    </div>
                                    @error('vaccination_reminder_minutes')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <small class="form-text text-muted mt-2 d-block">
                                <i class="fas fa-info-circle me-1"></i>
                                Thời gian gửi email nhắc nhở trước khi tiêm phòng. 
                                <strong>Mặc định: 12 giờ 0 phút</strong>. 
                                Để test, có thể đặt: <strong>0 giờ 1 phút</strong> hoặc <strong>0 giờ 5 phút</strong>.
                            </small>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <form action="{{ route('admin.settings.reset') }}" method="POST" class="d-inline">
                                @csrf
                            </form>
                            <div class="d-flex gap-2">
                                <a href="{{ route('layouts.admin') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Hủy
                                </a>
                                <button type="submit" class="btn" style="background: linear-gradient(135deg, #FF6B9D 0%, #FF8FB3 100%); color: white; border: none;">
                                    <i class="fas fa-save me-2"></i>Lưu cài đặt
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow-sm" style="border: none; border-radius: 12px; background: linear-gradient(135deg, #FFF8F3 0%, #FFE5EC 100%);">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="fas fa-lightbulb me-2" style="color: #FF6B9D;"></i>Hướng dẫn</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check-circle me-2" style="color: #28a745;"></i>
                            <small>Cả hai loại nhắc nhở đều mặc định là <strong>12 giờ 0 phút</strong> trước.</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle me-2" style="color: #28a745;"></i>
                            <small>Để test nhanh, có thể đặt <strong>0 giờ 1 phút</strong> hoặc <strong>0 giờ 5 phút</strong>.</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle me-2" style="color: #28a745;"></i>
                            <small>Giá trị tối đa: <strong>168 giờ 59 phút</strong> (7 ngày).</small>
                        </li>
                        <li class="mb-0">
                            <i class="fas fa-check-circle me-2" style="color: #28a745;"></i>
                            <small>Sau khi lưu, cài đặt sẽ có hiệu lực ngay lập tức.</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

