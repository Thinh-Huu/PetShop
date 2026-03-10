@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-edit" style="color: var(--primary-color);"></i>
        Chỉnh sửa vaccine
    </h1>
    <div class="page-breadcrumb">
        <a href="{{ route('layouts.admin') }}"><i class="fas fa-home"></i> Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('admin.vaccines.index') }}">Vaccine</a>
        <i class="fas fa-chevron-right"></i>
        <span>Chỉnh sửa: {{ $vaccine->dichvu->Ten ?? 'N/A' }}</span>
    </div>
</div>

<div class="content-card">
    <form method="POST" action="{{ route('admin.vaccines.update', $vaccine->VacXinID) }}">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-box" style="color: #FF6B9D;"></i> Sản phẩm vaccine <span class="text-danger">*</span>
                    </label>
                    <select name="DV_SPID" class="form-select @error('DV_SPID') is-invalid @enderror" required>
                        <option value="">-- Chọn sản phẩm vaccine --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->DV_SPID }}" 
                                {{ old('DV_SPID', $vaccine->DV_SPID) == $product->DV_SPID ? 'selected' : '' }}>
                                {{ $product->Ten }} - {{ number_format($product->GiaBan) }}đ
                            </option>
                        @endforeach
                    </select>
                    @error('DV_SPID')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-globe" style="color: #FF6B9D;"></i> Nước sản xuất <span class="text-danger">*</span>
                    </label>
                    <select name="NuocSanXuat" class="form-select @error('NuocSanXuat') is-invalid @enderror" required>
                        <option value="">-- Chọn quốc gia --</option>
                        <option value="Afghanistan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Afghanistan' ? 'selected' : '' }}>Afghanistan</option>
                        <option value="Albania" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Albania' ? 'selected' : '' }}>Albania</option>
                        <option value="Algeria" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Algeria' ? 'selected' : '' }}>Algeria</option>
                        <option value="Andorra" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Andorra' ? 'selected' : '' }}>Andorra</option>
                        <option value="Angola" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Angola' ? 'selected' : '' }}>Angola</option>
                        <option value="Argentina" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Argentina' ? 'selected' : '' }}>Argentina</option>
                        <option value="Armenia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Armenia' ? 'selected' : '' }}>Armenia</option>
                        <option value="Úc" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Úc' ? 'selected' : '' }}>Úc</option>
                        <option value="Áo" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Áo' ? 'selected' : '' }}>Áo</option>
                        <option value="Azerbaijan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Azerbaijan' ? 'selected' : '' }}>Azerbaijan</option>
                        <option value="Bahamas" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Bahamas' ? 'selected' : '' }}>Bahamas</option>
                        <option value="Bahrain" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Bahrain' ? 'selected' : '' }}>Bahrain</option>
                        <option value="Bangladesh" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Bangladesh' ? 'selected' : '' }}>Bangladesh</option>
                        <option value="Barbados" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Barbados' ? 'selected' : '' }}>Barbados</option>
                        <option value="Belarus" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Belarus' ? 'selected' : '' }}>Belarus</option>
                        <option value="Bỉ" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Bỉ' ? 'selected' : '' }}>Bỉ</option>
                        <option value="Belize" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Belize' ? 'selected' : '' }}>Belize</option>
                        <option value="Benin" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Benin' ? 'selected' : '' }}>Benin</option>
                        <option value="Bhutan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Bhutan' ? 'selected' : '' }}>Bhutan</option>
                        <option value="Bolivia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Bolivia' ? 'selected' : '' }}>Bolivia</option>
                        <option value="Bosnia và Herzegovina" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Bosnia và Herzegovina' ? 'selected' : '' }}>Bosnia và Herzegovina</option>
                        <option value="Botswana" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Botswana' ? 'selected' : '' }}>Botswana</option>
                        <option value="Brazil" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Brazil' ? 'selected' : '' }}>Brazil</option>
                        <option value="Brunei" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Brunei' ? 'selected' : '' }}>Brunei</option>
                        <option value="Bulgaria" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Bulgaria' ? 'selected' : '' }}>Bulgaria</option>
                        <option value="Burkina Faso" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Burkina Faso' ? 'selected' : '' }}>Burkina Faso</option>
                        <option value="Burundi" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Burundi' ? 'selected' : '' }}>Burundi</option>
                        <option value="Campuchia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Campuchia' ? 'selected' : '' }}>Campuchia</option>
                        <option value="Cameroon" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Cameroon' ? 'selected' : '' }}>Cameroon</option>
                        <option value="Canada" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Canada' ? 'selected' : '' }}>Canada</option>
                        <option value="Cape Verde" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Cape Verde' ? 'selected' : '' }}>Cape Verde</option>
                        <option value="Cộng hòa Trung Phi" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Cộng hòa Trung Phi' ? 'selected' : '' }}>Cộng hòa Trung Phi</option>
                        <option value="Chad" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Chad' ? 'selected' : '' }}>Chad</option>
                        <option value="Chile" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Chile' ? 'selected' : '' }}>Chile</option>
                        <option value="Trung Quốc" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Trung Quốc' ? 'selected' : '' }}>Trung Quốc</option>
                        <option value="Colombia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Colombia' ? 'selected' : '' }}>Colombia</option>
                        <option value="Comoros" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Comoros' ? 'selected' : '' }}>Comoros</option>
                        <option value="Congo" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Congo' ? 'selected' : '' }}>Congo</option>
                        <option value="Costa Rica" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Costa Rica' ? 'selected' : '' }}>Costa Rica</option>
                        <option value="Croatia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Croatia' ? 'selected' : '' }}>Croatia</option>
                        <option value="Cuba" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Cuba' ? 'selected' : '' }}>Cuba</option>
                        <option value="Síp" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Síp' ? 'selected' : '' }}>Síp</option>
                        <option value="Cộng hòa Séc" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Cộng hòa Séc' ? 'selected' : '' }}>Cộng hòa Séc</option>
                        <option value="Đan Mạch" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Đan Mạch' ? 'selected' : '' }}>Đan Mạch</option>
                        <option value="Djibouti" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Djibouti' ? 'selected' : '' }}>Djibouti</option>
                        <option value="Dominica" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Dominica' ? 'selected' : '' }}>Dominica</option>
                        <option value="Cộng hòa Dominica" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Cộng hòa Dominica' ? 'selected' : '' }}>Cộng hòa Dominica</option>
                        <option value="Ecuador" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Ecuador' ? 'selected' : '' }}>Ecuador</option>
                        <option value="Ai Cập" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Ai Cập' ? 'selected' : '' }}>Ai Cập</option>
                        <option value="El Salvador" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'El Salvador' ? 'selected' : '' }}>El Salvador</option>
                        <option value="Guinea Xích Đạo" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Guinea Xích Đạo' ? 'selected' : '' }}>Guinea Xích Đạo</option>
                        <option value="Eritrea" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Eritrea' ? 'selected' : '' }}>Eritrea</option>
                        <option value="Estonia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Estonia' ? 'selected' : '' }}>Estonia</option>
                        <option value="Ethiopia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Ethiopia' ? 'selected' : '' }}>Ethiopia</option>
                        <option value="Fiji" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Fiji' ? 'selected' : '' }}>Fiji</option>
                        <option value="Phần Lan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Phần Lan' ? 'selected' : '' }}>Phần Lan</option>
                        <option value="Pháp" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Pháp' ? 'selected' : '' }}>Pháp</option>
                        <option value="Gabon" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Gabon' ? 'selected' : '' }}>Gabon</option>
                        <option value="Gambia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Gambia' ? 'selected' : '' }}>Gambia</option>
                        <option value="Georgia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Georgia' ? 'selected' : '' }}>Georgia</option>
                        <option value="Đức" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Đức' ? 'selected' : '' }}>Đức</option>
                        <option value="Ghana" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Ghana' ? 'selected' : '' }}>Ghana</option>
                        <option value="Hy Lạp" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Hy Lạp' ? 'selected' : '' }}>Hy Lạp</option>
                        <option value="Grenada" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Grenada' ? 'selected' : '' }}>Grenada</option>
                        <option value="Guatemala" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Guatemala' ? 'selected' : '' }}>Guatemala</option>
                        <option value="Guinea" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Guinea' ? 'selected' : '' }}>Guinea</option>
                        <option value="Guinea-Bissau" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Guinea-Bissau' ? 'selected' : '' }}>Guinea-Bissau</option>
                        <option value="Guyana" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Guyana' ? 'selected' : '' }}>Guyana</option>
                        <option value="Haiti" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Haiti' ? 'selected' : '' }}>Haiti</option>
                        <option value="Honduras" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Honduras' ? 'selected' : '' }}>Honduras</option>
                        <option value="Hungary" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Hungary' ? 'selected' : '' }}>Hungary</option>
                        <option value="Iceland" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Iceland' ? 'selected' : '' }}>Iceland</option>
                        <option value="Ấn Độ" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Ấn Độ' ? 'selected' : '' }}>Ấn Độ</option>
                        <option value="Indonesia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                        <option value="Iran" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Iran' ? 'selected' : '' }}>Iran</option>
                        <option value="Iraq" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Iraq' ? 'selected' : '' }}>Iraq</option>
                        <option value="Ireland" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Ireland' ? 'selected' : '' }}>Ireland</option>
                        <option value="Israel" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Israel' ? 'selected' : '' }}>Israel</option>
                        <option value="Ý" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Ý' ? 'selected' : '' }}>Ý</option>
                        <option value="Jamaica" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Jamaica' ? 'selected' : '' }}>Jamaica</option>
                        <option value="Nhật Bản" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Nhật Bản' ? 'selected' : '' }}>Nhật Bản</option>
                        <option value="Jordan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Jordan' ? 'selected' : '' }}>Jordan</option>
                        <option value="Kazakhstan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Kazakhstan' ? 'selected' : '' }}>Kazakhstan</option>
                        <option value="Kenya" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Kenya' ? 'selected' : '' }}>Kenya</option>
                        <option value="Kiribati" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Kiribati' ? 'selected' : '' }}>Kiribati</option>
                        <option value="Bắc Triều Tiên" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Bắc Triều Tiên' ? 'selected' : '' }}>Bắc Triều Tiên</option>
                        <option value="Hàn Quốc" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Hàn Quốc' ? 'selected' : '' }}>Hàn Quốc</option>
                        <option value="Kuwait" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Kuwait' ? 'selected' : '' }}>Kuwait</option>
                        <option value="Kyrgyzstan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Kyrgyzstan' ? 'selected' : '' }}>Kyrgyzstan</option>
                        <option value="Lào" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Lào' ? 'selected' : '' }}>Lào</option>
                        <option value="Latvia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Latvia' ? 'selected' : '' }}>Latvia</option>
                        <option value="Lebanon" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Lebanon' ? 'selected' : '' }}>Lebanon</option>
                        <option value="Lesotho" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Lesotho' ? 'selected' : '' }}>Lesotho</option>
                        <option value="Liberia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Liberia' ? 'selected' : '' }}>Liberia</option>
                        <option value="Libya" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Libya' ? 'selected' : '' }}>Libya</option>
                        <option value="Liechtenstein" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Liechtenstein' ? 'selected' : '' }}>Liechtenstein</option>
                        <option value="Lithuania" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Lithuania' ? 'selected' : '' }}>Lithuania</option>
                        <option value="Luxembourg" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Luxembourg' ? 'selected' : '' }}>Luxembourg</option>
                        <option value="Macedonia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Macedonia' ? 'selected' : '' }}>Macedonia</option>
                        <option value="Madagascar" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Madagascar' ? 'selected' : '' }}>Madagascar</option>
                        <option value="Malawi" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Malawi' ? 'selected' : '' }}>Malawi</option>
                        <option value="Malaysia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Malaysia' ? 'selected' : '' }}>Malaysia</option>
                        <option value="Maldives" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Maldives' ? 'selected' : '' }}>Maldives</option>
                        <option value="Mali" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Mali' ? 'selected' : '' }}>Mali</option>
                        <option value="Malta" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Malta' ? 'selected' : '' }}>Malta</option>
                        <option value="Marshall Islands" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Marshall Islands' ? 'selected' : '' }}>Marshall Islands</option>
                        <option value="Mauritania" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Mauritania' ? 'selected' : '' }}>Mauritania</option>
                        <option value="Mauritius" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Mauritius' ? 'selected' : '' }}>Mauritius</option>
                        <option value="Mexico" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Mexico' ? 'selected' : '' }}>Mexico</option>
                        <option value="Micronesia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Micronesia' ? 'selected' : '' }}>Micronesia</option>
                        <option value="Moldova" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Moldova' ? 'selected' : '' }}>Moldova</option>
                        <option value="Monaco" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Monaco' ? 'selected' : '' }}>Monaco</option>
                        <option value="Mông Cổ" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Mông Cổ' ? 'selected' : '' }}>Mông Cổ</option>
                        <option value="Montenegro" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Montenegro' ? 'selected' : '' }}>Montenegro</option>
                        <option value="Morocco" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Morocco' ? 'selected' : '' }}>Morocco</option>
                        <option value="Mozambique" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Mozambique' ? 'selected' : '' }}>Mozambique</option>
                        <option value="Myanmar" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Myanmar' ? 'selected' : '' }}>Myanmar</option>
                        <option value="Namibia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Namibia' ? 'selected' : '' }}>Namibia</option>
                        <option value="Nauru" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Nauru' ? 'selected' : '' }}>Nauru</option>
                        <option value="Nepal" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Nepal' ? 'selected' : '' }}>Nepal</option>
                        <option value="Hà Lan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Hà Lan' ? 'selected' : '' }}>Hà Lan</option>
                        <option value="New Zealand" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'New Zealand' ? 'selected' : '' }}>New Zealand</option>
                        <option value="Nicaragua" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Nicaragua' ? 'selected' : '' }}>Nicaragua</option>
                        <option value="Niger" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Niger' ? 'selected' : '' }}>Niger</option>
                        <option value="Nigeria" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Nigeria' ? 'selected' : '' }}>Nigeria</option>
                        <option value="Na Uy" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Na Uy' ? 'selected' : '' }}>Na Uy</option>
                        <option value="Oman" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Oman' ? 'selected' : '' }}>Oman</option>
                        <option value="Pakistan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Pakistan' ? 'selected' : '' }}>Pakistan</option>
                        <option value="Palau" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Palau' ? 'selected' : '' }}>Palau</option>
                        <option value="Panama" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Panama' ? 'selected' : '' }}>Panama</option>
                        <option value="Papua New Guinea" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Papua New Guinea' ? 'selected' : '' }}>Papua New Guinea</option>
                        <option value="Paraguay" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Paraguay' ? 'selected' : '' }}>Paraguay</option>
                        <option value="Peru" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Peru' ? 'selected' : '' }}>Peru</option>
                        <option value="Philippines" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Philippines' ? 'selected' : '' }}>Philippines</option>
                        <option value="Ba Lan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Ba Lan' ? 'selected' : '' }}>Ba Lan</option>
                        <option value="Bồ Đào Nha" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Bồ Đào Nha' ? 'selected' : '' }}>Bồ Đào Nha</option>
                        <option value="Qatar" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Qatar' ? 'selected' : '' }}>Qatar</option>
                        <option value="Romania" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Romania' ? 'selected' : '' }}>Romania</option>
                        <option value="Nga" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Nga' ? 'selected' : '' }}>Nga</option>
                        <option value="Rwanda" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Rwanda' ? 'selected' : '' }}>Rwanda</option>
                        <option value="Saint Kitts và Nevis" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Saint Kitts và Nevis' ? 'selected' : '' }}>Saint Kitts và Nevis</option>
                        <option value="Saint Lucia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Saint Lucia' ? 'selected' : '' }}>Saint Lucia</option>
                        <option value="Samoa" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Samoa' ? 'selected' : '' }}>Samoa</option>
                        <option value="San Marino" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'San Marino' ? 'selected' : '' }}>San Marino</option>
                        <option value="Saudi Arabia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Saudi Arabia' ? 'selected' : '' }}>Saudi Arabia</option>
                        <option value="Senegal" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Senegal' ? 'selected' : '' }}>Senegal</option>
                        <option value="Serbia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Serbia' ? 'selected' : '' }}>Serbia</option>
                        <option value="Seychelles" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Seychelles' ? 'selected' : '' }}>Seychelles</option>
                        <option value="Sierra Leone" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Sierra Leone' ? 'selected' : '' }}>Sierra Leone</option>
                        <option value="Singapore" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Singapore' ? 'selected' : '' }}>Singapore</option>
                        <option value="Slovakia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Slovakia' ? 'selected' : '' }}>Slovakia</option>
                        <option value="Slovenia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Slovenia' ? 'selected' : '' }}>Slovenia</option>
                        <option value="Quần đảo Solomon" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Quần đảo Solomon' ? 'selected' : '' }}>Quần đảo Solomon</option>
                        <option value="Somalia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Somalia' ? 'selected' : '' }}>Somalia</option>
                        <option value="Nam Phi" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Nam Phi' ? 'selected' : '' }}>Nam Phi</option>
                        <option value="Nam Sudan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Nam Sudan' ? 'selected' : '' }}>Nam Sudan</option>
                        <option value="Tây Ban Nha" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Tây Ban Nha' ? 'selected' : '' }}>Tây Ban Nha</option>
                        <option value="Sri Lanka" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Sri Lanka' ? 'selected' : '' }}>Sri Lanka</option>
                        <option value="Sudan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Sudan' ? 'selected' : '' }}>Sudan</option>
                        <option value="Suriname" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Suriname' ? 'selected' : '' }}>Suriname</option>
                        <option value="Swaziland" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Swaziland' ? 'selected' : '' }}>Swaziland</option>
                        <option value="Thụy Điển" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Thụy Điển' ? 'selected' : '' }}>Thụy Điển</option>
                        <option value="Thụy Sĩ" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Thụy Sĩ' ? 'selected' : '' }}>Thụy Sĩ</option>
                        <option value="Syria" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Syria' ? 'selected' : '' }}>Syria</option>
                        <option value="Đài Loan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Đài Loan' ? 'selected' : '' }}>Đài Loan</option>
                        <option value="Tajikistan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Tajikistan' ? 'selected' : '' }}>Tajikistan</option>
                        <option value="Tanzania" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Tanzania' ? 'selected' : '' }}>Tanzania</option>
                        <option value="Thái Lan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Thái Lan' ? 'selected' : '' }}>Thái Lan</option>
                        <option value="Timor-Leste" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Timor-Leste' ? 'selected' : '' }}>Timor-Leste</option>
                        <option value="Togo" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Togo' ? 'selected' : '' }}>Togo</option>
                        <option value="Tonga" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Tonga' ? 'selected' : '' }}>Tonga</option>
                        <option value="Trinidad và Tobago" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Trinidad và Tobago' ? 'selected' : '' }}>Trinidad và Tobago</option>
                        <option value="Tunisia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Tunisia' ? 'selected' : '' }}>Tunisia</option>
                        <option value="Thổ Nhĩ Kỳ" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Thổ Nhĩ Kỳ' ? 'selected' : '' }}>Thổ Nhĩ Kỳ</option>
                        <option value="Turkmenistan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Turkmenistan' ? 'selected' : '' }}>Turkmenistan</option>
                        <option value="Tuvalu" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Tuvalu' ? 'selected' : '' }}>Tuvalu</option>
                        <option value="Uganda" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Uganda' ? 'selected' : '' }}>Uganda</option>
                        <option value="Ukraine" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Ukraine' ? 'selected' : '' }}>Ukraine</option>
                        <option value="Các Tiểu vương quốc Ả Rập Thống nhất" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Các Tiểu vương quốc Ả Rập Thống nhất' ? 'selected' : '' }}>Các Tiểu vương quốc Ả Rập Thống nhất</option>
                        <option value="Vương quốc Anh" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Vương quốc Anh' ? 'selected' : '' }}>Vương quốc Anh</option>
                        <option value="Hoa Kỳ" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Hoa Kỳ' ? 'selected' : '' }}>Hoa Kỳ</option>
                        <option value="Uruguay" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Uruguay' ? 'selected' : '' }}>Uruguay</option>
                        <option value="Uzbekistan" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Uzbekistan' ? 'selected' : '' }}>Uzbekistan</option>
                        <option value="Vanuatu" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Vanuatu' ? 'selected' : '' }}>Vanuatu</option>
                        <option value="Vatican" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Vatican' ? 'selected' : '' }}>Vatican</option>
                        <option value="Venezuela" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Venezuela' ? 'selected' : '' }}>Venezuela</option>
                        <option value="Việt Nam" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Việt Nam' ? 'selected' : '' }}>Việt Nam</option>
                        <option value="Yemen" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Yemen' ? 'selected' : '' }}>Yemen</option>
                        <option value="Zambia" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Zambia' ? 'selected' : '' }}>Zambia</option>
                        <option value="Zimbabwe" {{ old('NuocSanXuat', $vaccine->NuocSanXuat) == 'Zimbabwe' ? 'selected' : '' }}>Zimbabwe</option>
                    </select>
                    @error('NuocSanXuat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> Quốc gia sản xuất vaccine
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-calendar-alt" style="color: #FF6B9D;"></i> Thời hạn sử dụng <span class="text-danger">*</span>
                    </label>
                    <input type="date" name="ThoiHanSuDung" class="form-control @error('ThoiHanSuDung') is-invalid @enderror" 
                           value="{{ old('ThoiHanSuDung', $vaccine->ThoiHanSuDung) }}" required>
                    @error('ThoiHanSuDung')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @php
                        $today = now();
                        $expiry = $vaccine->ThoiHanSuDung ? \Carbon\Carbon::parse($vaccine->ThoiHanSuDung) : null;
                        $daysLeft = $expiry ? (int) $today->diffInDays($expiry, false) : null;
                    @endphp
                    @if($daysLeft !== null)
                        @if($daysLeft < 0)
                            <small class="text-danger">
                                <i class="fas fa-times-circle"></i> Vaccine đã hết hạn {{ abs($daysLeft) }} ngày
                            </small>
                        @elseif($daysLeft <= 30)
                            <small class="text-warning">
                                <i class="fas fa-exclamation-triangle"></i> Còn {{ $daysLeft }} ngày nữa hết hạn
                            </small>
                        @else
                            <small class="text-success">
                                <i class="fas fa-check-circle"></i> Còn {{ $daysLeft }} ngày sử dụng
                            </small>
                        @endif
                    @endif
                </div>
            </div>

            <div class="col-md-4">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <strong>Thông tin:</strong>
                    <ul class="mb-0 mt-2" style="font-size: 0.9rem;">
                        <li><strong>ID:</strong> {{ $vaccine->VacXinID }}</li>
                        <li><strong>Sản phẩm:</strong> {{ $vaccine->dichvu->Ten ?? 'N/A' }}</li>
                        <li><strong>Mã SP:</strong> {{ $vaccine->dichvu->MaDV_SP ?? 'N/A' }}</li>
                    </ul>
                </div>

                @if($daysLeft !== null && $daysLeft < 0)
                <div class="alert alert-danger">
                    <i class="fas fa-ban"></i>
                    <strong>Vaccine hết hạn!</strong>
                    <p class="mb-0 mt-2" style="font-size: 0.9rem;">
                        Không nên sử dụng vaccine này. Vui lòng cập nhật lô hàng mới hoặc xóa.
                    </p>
                </div>
                @elseif($daysLeft !== null && $daysLeft <= 30)
                <div class="alert alert-warning">
                    <i class="fas fa-clock"></i>
                    <strong>Sắp hết hạn!</strong>
                    <p class="mb-0 mt-2" style="font-size: 0.9rem;">
                        Còn {{ $daysLeft }} ngày. Chuẩn bị lô vaccine mới.
                    </p>
                </div>
                @else
                <div class="alert alert-success">
                    <i class="fas fa-check"></i>
                    <strong>Vaccine còn hạn</strong>
                    <p class="mb-0 mt-2" style="font-size: 0.9rem;">
                        Có thể sử dụng cho lịch tiêm phòng.
                    </p>
                </div>
                @endif
            </div>
        </div>

        <hr>

        <div class="d-flex justify-content-between align-items-center">
            <div>
                <button type="button" class="btn btn-danger" onclick="deleteVaccine()">
                    <i class="fas fa-trash"></i> Xóa vaccine
                </button>
            </div>

            <div>
                <a href="{{ route('admin.vaccines.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Hủy
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Cập nhật
                </button>
            </div>
        </div>
    </form>

    <form id="deleteForm" method="POST" action="{{ route('admin.vaccines.destroy', $vaccine->VacXinID) }}" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</div>

<script>
function deleteVaccine() {
    if (confirm('Bạn có chắc muốn xóa vaccine này?\n\nHành động này không thể hoàn tác!')) {
        document.getElementById('deleteForm').submit();
    }
}
</script>
@endsection
