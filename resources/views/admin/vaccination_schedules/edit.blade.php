@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Chỉnh sửa lịch tiêm phòng</h4>
                </div>
                <div class="card-body">
                    {{-- Display validation errors --}}
                    @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h5><i class="fas fa-exclamation-triangle"></i> Có lỗi xảy ra:</h5>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <form action="{{ route('admin.vaccination-schedules.update', $schedule->LichTiemID) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="pet" class="form-label">Thú cưng <span class="text-danger">*</span></label>
                            <select name="ThuCungID" id="pet" class="form-select @error('ThuCungID') is-invalid @enderror" required>
                                <option value="">-- Chọn thú cưng --</option>
                                @foreach($pets as $pet)
                                <option value="{{ $pet->ThuCungID }}"
                                    {{ (old('ThuCungID', $schedule->ThuCungID) == $pet->ThuCungID) ? 'selected' : '' }}>
                                    {{ $pet->TenThuCung }} - {{ $pet->giongloai->TenGiongLoai ?? '' }} ({{ $pet->khachhang->HoTen ?? '' }})
                                </option>
                                @endforeach
                            </select>
                            @error('ThuCungID')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="vaccine" class="form-label">Vaccine <span class="text-danger">*</span></label>
                            <select name="VacXinID" id="vaccine" class="form-select @error('VacXinID') is-invalid @enderror" required>
                                <option value="">-- Chọn vaccine --</option>
                                @foreach($vaccines as $vaccine)
                                <option value="{{ $vaccine->VacXinID }}"
                                    {{ (old('VacXinID', $schedule->VacXinID) == $vaccine->VacXinID) ? 'selected' : '' }}>
                                    {{ $vaccine->dichvu->Ten ?? 'N/A' }} - {{ $vaccine->NuocSanXuat }}
                                </option>
                                @endforeach
                            </select>
                            @error('VacXinID')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="ngay_du_kien" class="form-label">Ngày tiêm dự kiến <span class="text-danger">*</span></label>
                            {{-- Disabled visible input for UX; use hidden input to submit the value --}}
                            <input type="date" name="_disabled_NgayTiemDuKien" id="ngay_du_kien"
                                class="form-control @error('NgayTiemDuKien') is-invalid @enderror"
                                value="{{ old('NgayTiemDuKien', optional($schedule->NgayTiemDuKien)->format('Y-m-d')) }}"
                                disabled>
                            <input type="hidden" name="NgayTiemDuKien" id="ngay_du_kien_hidden" value="{{ old('NgayTiemDuKien', optional($schedule->NgayTiemDuKien)->format('Y-m-d')) }}">
                            @error('NgayTiemDuKien')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="ngay_tiem" class="form-label">Ngày tiêm thực tế</label>
                            @php
                            $existingActualDate = old('NgayTiemThucTe', optional($schedule->NgayTiemThucTe)->format('Y-m-d'));
                            // Allow existing date OR today
                            $minDate = $existingActualDate ? min($existingActualDate, date('Y-m-d')) : date('Y-m-d');
                            $maxDate = date('Y-m-d');
                            @endphp
                            <input type="date" name="NgayTiemThucTe" id="ngay_tiem"
                                class="form-control @error('NgayTiemThucTe') is-invalid @enderror"
                                value="{{ $existingActualDate }}"
                                min="{{ $minDate }}"
                                max="{{ $maxDate }}">
                            @error('NgayTiemThucTe')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Có thể giữ nguyên ngày cũ hoặc chọn ngày hôm nay</small>
                        </div>

                        <div class="mb-3">
                            <label for="trang_thai" class="form-label">Trạng thái <span class="text-danger">*</span></label>
                            <select name="_disabled_trang_thai" id="trang_thai" class="form-select @error('TrangThai') is-invalid @enderror" disabled>
                                <option value="Chưa tiêm" {{ old('TrangThai', $schedule->TrangThai) == 'Chưa tiêm' ? 'selected' : '' }}>Chưa tiêm</option>
                                <option value="Đã tiêm" {{ old('TrangThai', $schedule->TrangThai) == 'Đã tiêm' ? 'selected' : '' }}>Đã tiêm</option>
                                <option value="Đã hủy" {{ old('TrangThai', $schedule->TrangThai) == 'Đã hủy' ? 'selected' : '' }}>Đã hủy</option>
                            </select>
                            {{-- Hidden input carries the actual value since disabled fields are not submitted --}}
                            <input type="hidden" name="TrangThai" id="trang_thai_hidden" value="{{ old('TrangThai', $schedule->TrangThai) }}">
                            @error('TrangThai')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="note" class="form-label">Ghi chú</label>
                            <textarea name="GhiChu" id="note" rows="3"
                                class="form-control @error('GhiChu') is-invalid @enderror"
                                placeholder="Ghi chú thêm về lịch tiêm...">{{ old('GhiChu', $schedule->GhiChu) }}</textarea>
                            @error('GhiChu')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            @if(request('from') === 'customer_modal' && request('customer_id'))
                            <button type="button" onclick="window.history.back();" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Quay lại
                            </button>
                            @else
                            <a href="{{ route('admin.vaccination-schedules.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Quay lại
                            </a>
                            @endif
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Cập nhật
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function() {
        const actualDate = document.getElementById('ngay_tiem');
        const statusSelect = document.getElementById('trang_thai');
        const statusHidden = document.getElementById('trang_thai_hidden');
        const form = document.querySelector('form');

        if (!actualDate || !statusSelect || !statusHidden || !form) return;

        // Store the initial/existing value when page loads
        const initialActualDate = actualDate.value;

        function syncStatusFromDate() {
            const val = actualDate.value && actualDate.value.trim();

            if (val) {
                statusSelect.value = 'Đã tiêm';
                statusHidden.value = 'Đã tiêm';
            } else {
                if (statusHidden.value === 'Đã tiêm') {
                    statusSelect.value = 'Chưa tiêm';
                    statusHidden.value = 'Chưa tiêm';
                } else {
                    statusSelect.value = statusHidden.value || 'Chưa tiêm';
                }
            }
        }

        // When user clicks on the date input and it's empty, set today as default
        actualDate.addEventListener('focus', function() {
            if (!this.value) {
                const today = new Date().toISOString().split('T')[0];
                this.value = today;
                syncStatusFromDate();
            }
        });

        actualDate.addEventListener('change', syncStatusFromDate);
        document.addEventListener('DOMContentLoaded', syncStatusFromDate);
    })();
</script>
@endpush