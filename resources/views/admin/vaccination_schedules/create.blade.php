@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Thêm lịch tiêm phòng mới</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.vaccination-schedules.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="pet" class="form-label">Thú cưng <span class="text-danger">*</span></label>
                            <select name="ThuCungID" id="pet" class="form-select @error('ThuCungID') is-invalid @enderror" required>
                                <option value="">-- Chọn thú cưng --</option>
                                @foreach($pets as $pet)
                                <option value="{{ $pet->ThuCungID }}" {{ old('ThuCungID') == $pet->ThuCungID ? 'selected' : '' }}>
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
                                <option value="{{ $vaccine->VacXinID }}" {{ old('VacXinID') == $vaccine->VacXinID ? 'selected' : '' }}>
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
                            <input type="date" name="NgayTiemDuKien" id="ngay_du_kien"
                                class="form-control @error('NgayTiemDuKien') is-invalid @enderror"
                                value="{{ old('NgayTiemDuKien', \Carbon\Carbon::today()->format('Y-m-d')) }}"
                                min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}"
                                required>
                            @error('NgayTiemDuKien')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Không được chọn ngày quá khứ</small>
                        </div>

                        <div class="mb-3">
                            <label for="ngay_tiem" class="form-label">Ngày tiêm thực tế</label>
                            <input type="date" name="NgayTiemThucTe" id="ngay_tiem"
                                class="form-control @error('NgayTiemThucTe') is-invalid @enderror"
                                value="{{ old('NgayTiemThucTe') }}">
                            @error('NgayTiemThucTe')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Để trống nếu chưa tiêm</small>
                        </div>

                        <div class="mb-3">
                            <label for="trang_thai" class="form-label">Trạng thái <span class="text-danger">*</span></label>
                            {{-- Visible select is disabled; hidden input carries the actual value --}}
                            <select name="_disabled_trang_thai" id="trang_thai" class="form-select @error('TrangThai') is-invalid @enderror" disabled>
                                <option value="Chưa tiêm" {{ old('TrangThai', 'Chưa tiêm') == 'Chưa tiêm' ? 'selected' : '' }}>Chưa tiêm</option>
                                <option value="Đã tiêm" {{ old('TrangThai') == 'Đã tiêm' ? 'selected' : '' }}>Đã tiêm</option>
                                <option value="Đã hủy" {{ old('TrangThai') == 'Đã hủy' ? 'selected' : '' }}>Đã hủy</option>
                            </select>
                            <input type="hidden" name="TrangThai" id="trang_thai_hidden" value="{{ old('TrangThai', 'Chưa tiêm') }}">
                            @error('TrangThai')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="note" class="form-label">Ghi chú</label>
                            <textarea name="GhiChu" id="note" rows="3"
                                class="form-control @error('GhiChu') is-invalid @enderror"
                                placeholder="Ghi chú thêm về lịch tiêm...">{{ old('GhiChu') }}</textarea>
                            @error('GhiChu')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.vaccination-schedules.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Quay lại
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Lưu lịch tiêm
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
        const form = document.querySelector('form');
        const plannedInput = document.getElementById('ngay_du_kien');
        const actualInput = document.getElementById('ngay_tiem');
        const statusSelect = document.getElementById('trang_thai');

        if (!form) return;

        function parseDateYMD(str) {
            if (!str) return null;
            const parts = str.split('-');
            if (parts.length !== 3) return null;
            const y = parseInt(parts[0], 10);
            const m = parseInt(parts[1], 10) - 1;
            const d = parseInt(parts[2], 10);
            return new Date(y, m, d);
        }

        function showClientError(msg) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Lỗi',
                    text: msg,
                    icon: 'error'
                });
            } else {
                alert(msg);
            }
        }

        const statusHidden = document.getElementById('trang_thai_hidden');
        if (actualInput && statusSelect && statusHidden) {
            actualInput.addEventListener('change', function() {
                const val = actualInput.value && actualInput.value.trim();
                const plannedVal = plannedInput ? plannedInput.value && plannedInput.value.trim() : null;
                if (val) {
                    const actualD = parseDateYMD(val);
                    const plannedD = parseDateYMD(plannedVal);
                    if (plannedD && actualD && actualD < plannedD) {
                        showClientError('Ngày tiêm thực tế phải cùng ngày hoặc sau ngày tiêm dự kiến.');
                        actualInput.value = '';
                        return;
                    }
                    // set status to Đã tiêm
                    statusSelect.value = 'Đã tiêm';
                    statusHidden.value = 'Đã tiêm';
                } else {
                    // if cleared, revert hidden to 'Chưa tiêm'
                    statusHidden.value = statusHidden.value === 'Đã tiêm' ? 'Chưa tiêm' : statusHidden.value;
                    statusSelect.value = statusHidden.value || 'Chưa tiêm';
                }
            });
        }

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const val = actualInput ? actualInput.value && actualInput.value.trim() : null;
            const plannedVal = plannedInput ? plannedInput.value && plannedInput.value.trim() : null;
            if (val && plannedVal) {
                const actualD = parseDateYMD(val);
                const plannedD = parseDateYMD(plannedVal);
                if (actualD && plannedD && actualD < plannedD) {
                    showClientError('Ngày tiêm thực tế phải cùng ngày hoặc sau ngày tiêm dự kiến. Vui lòng chỉnh lại.');
                    return false;
                }
            }

            const submitForm = function() {
                form.submit();
            };

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Xác nhận',
                    text: 'Bạn có chắc chắn lưu lịch tiêm này?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Có, lưu',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) submitForm();
                });
            } else {
                if (confirm('Bạn có chắc chắn lưu lịch tiêm này?')) submitForm();
            }

            return false;
        });
    })();
</script>
@endpush