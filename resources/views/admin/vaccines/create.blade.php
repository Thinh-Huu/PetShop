@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-syringe" style="color: var(--primary-color);"></i>
        Thêm vaccine mới
    </h1>
    <div class="page-breadcrumb">
        <a href="{{ route('layouts.admin') }}"><i class="fas fa-home"></i> Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('admin.vaccines.index') }}">Vaccine</a>
        <i class="fas fa-chevron-right"></i>
        <span>Thêm mới</span>
    </div>
</div>

<div class="content-card">
    <form method="POST" action="{{ route('admin.vaccines.store') }}">
        @csrf

        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-box" style="color: #FF6B9D;"></i> Sản phẩm vaccine <span class="text-danger">*</span>
                    </label>
                    <select name="DV_SPID" class="form-select @error('DV_SPID') is-invalid @enderror" required>
                        <option value="">-- Chọn sản phẩm vaccine --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->DV_SPID }}" {{ old('DV_SPID') == $product->DV_SPID ? 'selected' : '' }}>
                                {{ $product->Ten }} - {{ number_format($product->GiaBan) }}đ
                            </option>
                        @endforeach
                    </select>
                    @error('DV_SPID')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> Chọn sản phẩm từ danh mục vaccine
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-globe" style="color: #FF6B9D;"></i> Nước sản xuất <span class="text-danger">*</span>
                    </label>
                    <select name="NuocSanXuat" class="form-select @error('NuocSanXuat') is-invalid @enderror" required>
                        <option value="">-- Chọn quốc gia --</option>
                        <option value="Afghanistan" {{ old('NuocSanXuat') == 'Afghanistan' ? 'selected' : '' }}>Afghanistan</option>
                        <option value="Albania" {{ old('NuocSanXuat') == 'Albania' ? 'selected' : '' }}>Albania</option>
                        <option value="Algeria" {{ old('NuocSanXuat') == 'Algeria' ? 'selected' : '' }}>Algeria</option>
                        <option value="Andorra" {{ old('NuocSanXuat') == 'Andorra' ? 'selected' : '' }}>Andorra</option>
                        <option value="Angola" {{ old('NuocSanXuat') == 'Angola' ? 'selected' : '' }}>Angola</option>
                        <option value="Argentina" {{ old('NuocSanXuat') == 'Argentina' ? 'selected' : '' }}>Argentina</option>
                        <option value="Armenia" {{ old('NuocSanXuat') == 'Armenia' ? 'selected' : '' }}>Armenia</option>
                        <option value="Úc" {{ old('NuocSanXuat') == 'Úc' ? 'selected' : '' }}>Úc</option>
                        <option value="Áo" {{ old('NuocSanXuat') == 'Áo' ? 'selected' : '' }}>Áo</option>
                        <option value="Azerbaijan" {{ old('NuocSanXuat') == 'Azerbaijan' ? 'selected' : '' }}>Azerbaijan</option>
                        <option value="Bahamas" {{ old('NuocSanXuat') == 'Bahamas' ? 'selected' : '' }}>Bahamas</option>
                        <option value="Bahrain" {{ old('NuocSanXuat') == 'Bahrain' ? 'selected' : '' }}>Bahrain</option>
                        <option value="Bangladesh" {{ old('NuocSanXuat') == 'Bangladesh' ? 'selected' : '' }}>Bangladesh</option>
                        <option value="Barbados" {{ old('NuocSanXuat') == 'Barbados' ? 'selected' : '' }}>Barbados</option>
                        <option value="Belarus" {{ old('NuocSanXuat') == 'Belarus' ? 'selected' : '' }}>Belarus</option>
                        <option value="Bỉ" {{ old('NuocSanXuat') == 'Bỉ' ? 'selected' : '' }}>Bỉ</option>
                        <option value="Belize" {{ old('NuocSanXuat') == 'Belize' ? 'selected' : '' }}>Belize</option>
                        <option value="Benin" {{ old('NuocSanXuat') == 'Benin' ? 'selected' : '' }}>Benin</option>
                        <option value="Bhutan" {{ old('NuocSanXuat') == 'Bhutan' ? 'selected' : '' }}>Bhutan</option>
                        <option value="Bolivia" {{ old('NuocSanXuat') == 'Bolivia' ? 'selected' : '' }}>Bolivia</option>
                        <option value="Bosnia và Herzegovina" {{ old('NuocSanXuat') == 'Bosnia và Herzegovina' ? 'selected' : '' }}>Bosnia và Herzegovina</option>
                        <option value="Botswana" {{ old('NuocSanXuat') == 'Botswana' ? 'selected' : '' }}>Botswana</option>
                        <option value="Brazil" {{ old('NuocSanXuat') == 'Brazil' ? 'selected' : '' }}>Brazil</option>
                        <option value="Brunei" {{ old('NuocSanXuat') == 'Brunei' ? 'selected' : '' }}>Brunei</option>
                        <option value="Bulgaria" {{ old('NuocSanXuat') == 'Bulgaria' ? 'selected' : '' }}>Bulgaria</option>
                        <option value="Burkina Faso" {{ old('NuocSanXuat') == 'Burkina Faso' ? 'selected' : '' }}>Burkina Faso</option>
                        <option value="Burundi" {{ old('NuocSanXuat') == 'Burundi' ? 'selected' : '' }}>Burundi</option>
                        <option value="Campuchia" {{ old('NuocSanXuat') == 'Campuchia' ? 'selected' : '' }}>Campuchia</option>
                        <option value="Cameroon" {{ old('NuocSanXuat') == 'Cameroon' ? 'selected' : '' }}>Cameroon</option>
                        <option value="Canada" {{ old('NuocSanXuat') == 'Canada' ? 'selected' : '' }}>Canada</option>
                        <option value="Cape Verde" {{ old('NuocSanXuat') == 'Cape Verde' ? 'selected' : '' }}>Cape Verde</option>
                        <option value="Cộng hòa Trung Phi" {{ old('NuocSanXuat') == 'Cộng hòa Trung Phi' ? 'selected' : '' }}>Cộng hòa Trung Phi</option>
                        <option value="Chad" {{ old('NuocSanXuat') == 'Chad' ? 'selected' : '' }}>Chad</option>
                        <option value="Chile" {{ old('NuocSanXuat') == 'Chile' ? 'selected' : '' }}>Chile</option>
                        <option value="Trung Quốc" {{ old('NuocSanXuat') == 'Trung Quốc' ? 'selected' : '' }}>Trung Quốc</option>
                        <option value="Colombia" {{ old('NuocSanXuat') == 'Colombia' ? 'selected' : '' }}>Colombia</option>
                        <option value="Comoros" {{ old('NuocSanXuat') == 'Comoros' ? 'selected' : '' }}>Comoros</option>
                        <option value="Congo" {{ old('NuocSanXuat') == 'Congo' ? 'selected' : '' }}>Congo</option>
                        <option value="Costa Rica" {{ old('NuocSanXuat') == 'Costa Rica' ? 'selected' : '' }}>Costa Rica</option>
                        <option value="Croatia" {{ old('NuocSanXuat') == 'Croatia' ? 'selected' : '' }}>Croatia</option>
                        <option value="Cuba" {{ old('NuocSanXuat') == 'Cuba' ? 'selected' : '' }}>Cuba</option>
                        <option value="Síp" {{ old('NuocSanXuat') == 'Síp' ? 'selected' : '' }}>Síp</option>
                        <option value="Cộng hòa Séc" {{ old('NuocSanXuat') == 'Cộng hòa Séc' ? 'selected' : '' }}>Cộng hòa Séc</option>
                        <option value="Đan Mạch" {{ old('NuocSanXuat') == 'Đan Mạch' ? 'selected' : '' }}>Đan Mạch</option>
                        <option value="Djibouti" {{ old('NuocSanXuat') == 'Djibouti' ? 'selected' : '' }}>Djibouti</option>
                        <option value="Dominica" {{ old('NuocSanXuat') == 'Dominica' ? 'selected' : '' }}>Dominica</option>
                        <option value="Cộng hòa Dominica" {{ old('NuocSanXuat') == 'Cộng hòa Dominica' ? 'selected' : '' }}>Cộng hòa Dominica</option>
                        <option value="Ecuador" {{ old('NuocSanXuat') == 'Ecuador' ? 'selected' : '' }}>Ecuador</option>
                        <option value="Ai Cập" {{ old('NuocSanXuat') == 'Ai Cập' ? 'selected' : '' }}>Ai Cập</option>
                        <option value="El Salvador" {{ old('NuocSanXuat') == 'El Salvador' ? 'selected' : '' }}>El Salvador</option>
                        <option value="Guinea Xích Đạo" {{ old('NuocSanXuat') == 'Guinea Xích Đạo' ? 'selected' : '' }}>Guinea Xích Đạo</option>
                        <option value="Eritrea" {{ old('NuocSanXuat') == 'Eritrea' ? 'selected' : '' }}>Eritrea</option>
                        <option value="Estonia" {{ old('NuocSanXuat') == 'Estonia' ? 'selected' : '' }}>Estonia</option>
                        <option value="Ethiopia" {{ old('NuocSanXuat') == 'Ethiopia' ? 'selected' : '' }}>Ethiopia</option>
                        <option value="Fiji" {{ old('NuocSanXuat') == 'Fiji' ? 'selected' : '' }}>Fiji</option>
                        <option value="Phần Lan" {{ old('NuocSanXuat') == 'Phần Lan' ? 'selected' : '' }}>Phần Lan</option>
                        <option value="Pháp" {{ old('NuocSanXuat') == 'Pháp' ? 'selected' : '' }}>Pháp</option>
                        <option value="Gabon" {{ old('NuocSanXuat') == 'Gabon' ? 'selected' : '' }}>Gabon</option>
                        <option value="Gambia" {{ old('NuocSanXuat') == 'Gambia' ? 'selected' : '' }}>Gambia</option>
                        <option value="Georgia" {{ old('NuocSanXuat') == 'Georgia' ? 'selected' : '' }}>Georgia</option>
                        <option value="Đức" {{ old('NuocSanXuat') == 'Đức' ? 'selected' : '' }}>Đức</option>
                        <option value="Ghana" {{ old('NuocSanXuat') == 'Ghana' ? 'selected' : '' }}>Ghana</option>
                        <option value="Hy Lạp" {{ old('NuocSanXuat') == 'Hy Lạp' ? 'selected' : '' }}>Hy Lạp</option>
                        <option value="Grenada" {{ old('NuocSanXuat') == 'Grenada' ? 'selected' : '' }}>Grenada</option>
                        <option value="Guatemala" {{ old('NuocSanXuat') == 'Guatemala' ? 'selected' : '' }}>Guatemala</option>
                        <option value="Guinea" {{ old('NuocSanXuat') == 'Guinea' ? 'selected' : '' }}>Guinea</option>
                        <option value="Guinea-Bissau" {{ old('NuocSanXuat') == 'Guinea-Bissau' ? 'selected' : '' }}>Guinea-Bissau</option>
                        <option value="Guyana" {{ old('NuocSanXuat') == 'Guyana' ? 'selected' : '' }}>Guyana</option>
                        <option value="Haiti" {{ old('NuocSanXuat') == 'Haiti' ? 'selected' : '' }}>Haiti</option>
                        <option value="Honduras" {{ old('NuocSanXuat') == 'Honduras' ? 'selected' : '' }}>Honduras</option>
                        <option value="Hungary" {{ old('NuocSanXuat') == 'Hungary' ? 'selected' : '' }}>Hungary</option>
                        <option value="Iceland" {{ old('NuocSanXuat') == 'Iceland' ? 'selected' : '' }}>Iceland</option>
                        <option value="Ấn Độ" {{ old('NuocSanXuat') == 'Ấn Độ' ? 'selected' : '' }}>Ấn Độ</option>
                        <option value="Indonesia" {{ old('NuocSanXuat') == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                        <option value="Iran" {{ old('NuocSanXuat') == 'Iran' ? 'selected' : '' }}>Iran</option>
                        <option value="Iraq" {{ old('NuocSanXuat') == 'Iraq' ? 'selected' : '' }}>Iraq</option>
                        <option value="Ireland" {{ old('NuocSanXuat') == 'Ireland' ? 'selected' : '' }}>Ireland</option>
                        <option value="Israel" {{ old('NuocSanXuat') == 'Israel' ? 'selected' : '' }}>Israel</option>
                        <option value="Ý" {{ old('NuocSanXuat') == 'Ý' ? 'selected' : '' }}>Ý</option>
                        <option value="Jamaica" {{ old('NuocSanXuat') == 'Jamaica' ? 'selected' : '' }}>Jamaica</option>
                        <option value="Nhật Bản" {{ old('NuocSanXuat') == 'Nhật Bản' ? 'selected' : '' }}>Nhật Bản</option>
                        <option value="Jordan" {{ old('NuocSanXuat') == 'Jordan' ? 'selected' : '' }}>Jordan</option>
                        <option value="Kazakhstan" {{ old('NuocSanXuat') == 'Kazakhstan' ? 'selected' : '' }}>Kazakhstan</option>
                        <option value="Kenya" {{ old('NuocSanXuat') == 'Kenya' ? 'selected' : '' }}>Kenya</option>
                        <option value="Kiribati" {{ old('NuocSanXuat') == 'Kiribati' ? 'selected' : '' }}>Kiribati</option>
                        <option value="Bắc Triều Tiên" {{ old('NuocSanXuat') == 'Bắc Triều Tiên' ? 'selected' : '' }}>Bắc Triều Tiên</option>
                        <option value="Hàn Quốc" {{ old('NuocSanXuat') == 'Hàn Quốc' ? 'selected' : '' }}>Hàn Quốc</option>
                        <option value="Kuwait" {{ old('NuocSanXuat') == 'Kuwait' ? 'selected' : '' }}>Kuwait</option>
                        <option value="Kyrgyzstan" {{ old('NuocSanXuat') == 'Kyrgyzstan' ? 'selected' : '' }}>Kyrgyzstan</option>
                        <option value="Lào" {{ old('NuocSanXuat') == 'Lào' ? 'selected' : '' }}>Lào</option>
                        <option value="Latvia" {{ old('NuocSanXuat') == 'Latvia' ? 'selected' : '' }}>Latvia</option>
                        <option value="Lebanon" {{ old('NuocSanXuat') == 'Lebanon' ? 'selected' : '' }}>Lebanon</option>
                        <option value="Lesotho" {{ old('NuocSanXuat') == 'Lesotho' ? 'selected' : '' }}>Lesotho</option>
                        <option value="Liberia" {{ old('NuocSanXuat') == 'Liberia' ? 'selected' : '' }}>Liberia</option>
                        <option value="Libya" {{ old('NuocSanXuat') == 'Libya' ? 'selected' : '' }}>Libya</option>
                        <option value="Liechtenstein" {{ old('NuocSanXuat') == 'Liechtenstein' ? 'selected' : '' }}>Liechtenstein</option>
                        <option value="Lithuania" {{ old('NuocSanXuat') == 'Lithuania' ? 'selected' : '' }}>Lithuania</option>
                        <option value="Luxembourg" {{ old('NuocSanXuat') == 'Luxembourg' ? 'selected' : '' }}>Luxembourg</option>
                        <option value="Macedonia" {{ old('NuocSanXuat') == 'Macedonia' ? 'selected' : '' }}>Macedonia</option>
                        <option value="Madagascar" {{ old('NuocSanXuat') == 'Madagascar' ? 'selected' : '' }}>Madagascar</option>
                        <option value="Malawi" {{ old('NuocSanXuat') == 'Malawi' ? 'selected' : '' }}>Malawi</option>
                        <option value="Malaysia" {{ old('NuocSanXuat') == 'Malaysia' ? 'selected' : '' }}>Malaysia</option>
                        <option value="Maldives" {{ old('NuocSanXuat') == 'Maldives' ? 'selected' : '' }}>Maldives</option>
                        <option value="Mali" {{ old('NuocSanXuat') == 'Mali' ? 'selected' : '' }}>Mali</option>
                        <option value="Malta" {{ old('NuocSanXuat') == 'Malta' ? 'selected' : '' }}>Malta</option>
                        <option value="Marshall Islands" {{ old('NuocSanXuat') == 'Marshall Islands' ? 'selected' : '' }}>Marshall Islands</option>
                        <option value="Mauritania" {{ old('NuocSanXuat') == 'Mauritania' ? 'selected' : '' }}>Mauritania</option>
                        <option value="Mauritius" {{ old('NuocSanXuat') == 'Mauritius' ? 'selected' : '' }}>Mauritius</option>
                        <option value="Mexico" {{ old('NuocSanXuat') == 'Mexico' ? 'selected' : '' }}>Mexico</option>
                        <option value="Micronesia" {{ old('NuocSanXuat') == 'Micronesia' ? 'selected' : '' }}>Micronesia</option>
                        <option value="Moldova" {{ old('NuocSanXuat') == 'Moldova' ? 'selected' : '' }}>Moldova</option>
                        <option value="Monaco" {{ old('NuocSanXuat') == 'Monaco' ? 'selected' : '' }}>Monaco</option>
                        <option value="Mông Cổ" {{ old('NuocSanXuat') == 'Mông Cổ' ? 'selected' : '' }}>Mông Cổ</option>
                        <option value="Montenegro" {{ old('NuocSanXuat') == 'Montenegro' ? 'selected' : '' }}>Montenegro</option>
                        <option value="Morocco" {{ old('NuocSanXuat') == 'Morocco' ? 'selected' : '' }}>Morocco</option>
                        <option value="Mozambique" {{ old('NuocSanXuat') == 'Mozambique' ? 'selected' : '' }}>Mozambique</option>
                        <option value="Myanmar" {{ old('NuocSanXuat') == 'Myanmar' ? 'selected' : '' }}>Myanmar</option>
                        <option value="Namibia" {{ old('NuocSanXuat') == 'Namibia' ? 'selected' : '' }}>Namibia</option>
                        <option value="Nauru" {{ old('NuocSanXuat') == 'Nauru' ? 'selected' : '' }}>Nauru</option>
                        <option value="Nepal" {{ old('NuocSanXuat') == 'Nepal' ? 'selected' : '' }}>Nepal</option>
                        <option value="Hà Lan" {{ old('NuocSanXuat') == 'Hà Lan' ? 'selected' : '' }}>Hà Lan</option>
                        <option value="New Zealand" {{ old('NuocSanXuat') == 'New Zealand' ? 'selected' : '' }}>New Zealand</option>
                        <option value="Nicaragua" {{ old('NuocSanXuat') == 'Nicaragua' ? 'selected' : '' }}>Nicaragua</option>
                        <option value="Niger" {{ old('NuocSanXuat') == 'Niger' ? 'selected' : '' }}>Niger</option>
                        <option value="Nigeria" {{ old('NuocSanXuat') == 'Nigeria' ? 'selected' : '' }}>Nigeria</option>
                        <option value="Na Uy" {{ old('NuocSanXuat') == 'Na Uy' ? 'selected' : '' }}>Na Uy</option>
                        <option value="Oman" {{ old('NuocSanXuat') == 'Oman' ? 'selected' : '' }}>Oman</option>
                        <option value="Pakistan" {{ old('NuocSanXuat') == 'Pakistan' ? 'selected' : '' }}>Pakistan</option>
                        <option value="Palau" {{ old('NuocSanXuat') == 'Palau' ? 'selected' : '' }}>Palau</option>
                        <option value="Panama" {{ old('NuocSanXuat') == 'Panama' ? 'selected' : '' }}>Panama</option>
                        <option value="Papua New Guinea" {{ old('NuocSanXuat') == 'Papua New Guinea' ? 'selected' : '' }}>Papua New Guinea</option>
                        <option value="Paraguay" {{ old('NuocSanXuat') == 'Paraguay' ? 'selected' : '' }}>Paraguay</option>
                        <option value="Peru" {{ old('NuocSanXuat') == 'Peru' ? 'selected' : '' }}>Peru</option>
                        <option value="Philippines" {{ old('NuocSanXuat') == 'Philippines' ? 'selected' : '' }}>Philippines</option>
                        <option value="Ba Lan" {{ old('NuocSanXuat') == 'Ba Lan' ? 'selected' : '' }}>Ba Lan</option>
                        <option value="Bồ Đào Nha" {{ old('NuocSanXuat') == 'Bồ Đào Nha' ? 'selected' : '' }}>Bồ Đào Nha</option>
                        <option value="Qatar" {{ old('NuocSanXuat') == 'Qatar' ? 'selected' : '' }}>Qatar</option>
                        <option value="Romania" {{ old('NuocSanXuat') == 'Romania' ? 'selected' : '' }}>Romania</option>
                        <option value="Nga" {{ old('NuocSanXuat') == 'Nga' ? 'selected' : '' }}>Nga</option>
                        <option value="Rwanda" {{ old('NuocSanXuat') == 'Rwanda' ? 'selected' : '' }}>Rwanda</option>
                        <option value="Saint Kitts và Nevis" {{ old('NuocSanXuat') == 'Saint Kitts và Nevis' ? 'selected' : '' }}>Saint Kitts và Nevis</option>
                        <option value="Saint Lucia" {{ old('NuocSanXuat') == 'Saint Lucia' ? 'selected' : '' }}>Saint Lucia</option>
                        <option value="Samoa" {{ old('NuocSanXuat') == 'Samoa' ? 'selected' : '' }}>Samoa</option>
                        <option value="San Marino" {{ old('NuocSanXuat') == 'San Marino' ? 'selected' : '' }}>San Marino</option>
                        <option value="Saudi Arabia" {{ old('NuocSanXuat') == 'Saudi Arabia' ? 'selected' : '' }}>Saudi Arabia</option>
                        <option value="Senegal" {{ old('NuocSanXuat') == 'Senegal' ? 'selected' : '' }}>Senegal</option>
                        <option value="Serbia" {{ old('NuocSanXuat') == 'Serbia' ? 'selected' : '' }}>Serbia</option>
                        <option value="Seychelles" {{ old('NuocSanXuat') == 'Seychelles' ? 'selected' : '' }}>Seychelles</option>
                        <option value="Sierra Leone" {{ old('NuocSanXuat') == 'Sierra Leone' ? 'selected' : '' }}>Sierra Leone</option>
                        <option value="Singapore" {{ old('NuocSanXuat') == 'Singapore' ? 'selected' : '' }}>Singapore</option>
                        <option value="Slovakia" {{ old('NuocSanXuat') == 'Slovakia' ? 'selected' : '' }}>Slovakia</option>
                        <option value="Slovenia" {{ old('NuocSanXuat') == 'Slovenia' ? 'selected' : '' }}>Slovenia</option>
                        <option value="Quần đảo Solomon" {{ old('NuocSanXuat') == 'Quần đảo Solomon' ? 'selected' : '' }}>Quần đảo Solomon</option>
                        <option value="Somalia" {{ old('NuocSanXuat') == 'Somalia' ? 'selected' : '' }}>Somalia</option>
                        <option value="Nam Phi" {{ old('NuocSanXuat') == 'Nam Phi' ? 'selected' : '' }}>Nam Phi</option>
                        <option value="Nam Sudan" {{ old('NuocSanXuat') == 'Nam Sudan' ? 'selected' : '' }}>Nam Sudan</option>
                        <option value="Tây Ban Nha" {{ old('NuocSanXuat') == 'Tây Ban Nha' ? 'selected' : '' }}>Tây Ban Nha</option>
                        <option value="Sri Lanka" {{ old('NuocSanXuat') == 'Sri Lanka' ? 'selected' : '' }}>Sri Lanka</option>
                        <option value="Sudan" {{ old('NuocSanXuat') == 'Sudan' ? 'selected' : '' }}>Sudan</option>
                        <option value="Suriname" {{ old('NuocSanXuat') == 'Suriname' ? 'selected' : '' }}>Suriname</option>
                        <option value="Swaziland" {{ old('NuocSanXuat') == 'Swaziland' ? 'selected' : '' }}>Swaziland</option>
                        <option value="Thụy Điển" {{ old('NuocSanXuat') == 'Thụy Điển' ? 'selected' : '' }}>Thụy Điển</option>
                        <option value="Thụy Sĩ" {{ old('NuocSanXuat') == 'Thụy Sĩ' ? 'selected' : '' }}>Thụy Sĩ</option>
                        <option value="Syria" {{ old('NuocSanXuat') == 'Syria' ? 'selected' : '' }}>Syria</option>
                        <option value="Đài Loan" {{ old('NuocSanXuat') == 'Đài Loan' ? 'selected' : '' }}>Đài Loan</option>
                        <option value="Tajikistan" {{ old('NuocSanXuat') == 'Tajikistan' ? 'selected' : '' }}>Tajikistan</option>
                        <option value="Tanzania" {{ old('NuocSanXuat') == 'Tanzania' ? 'selected' : '' }}>Tanzania</option>
                        <option value="Thái Lan" {{ old('NuocSanXuat') == 'Thái Lan' ? 'selected' : '' }}>Thái Lan</option>
                        <option value="Timor-Leste" {{ old('NuocSanXuat') == 'Timor-Leste' ? 'selected' : '' }}>Timor-Leste</option>
                        <option value="Togo" {{ old('NuocSanXuat') == 'Togo' ? 'selected' : '' }}>Togo</option>
                        <option value="Tonga" {{ old('NuocSanXuat') == 'Tonga' ? 'selected' : '' }}>Tonga</option>
                        <option value="Trinidad và Tobago" {{ old('NuocSanXuat') == 'Trinidad và Tobago' ? 'selected' : '' }}>Trinidad và Tobago</option>
                        <option value="Tunisia" {{ old('NuocSanXuat') == 'Tunisia' ? 'selected' : '' }}>Tunisia</option>
                        <option value="Thổ Nhĩ Kỳ" {{ old('NuocSanXuat') == 'Thổ Nhĩ Kỳ' ? 'selected' : '' }}>Thổ Nhĩ Kỳ</option>
                        <option value="Turkmenistan" {{ old('NuocSanXuat') == 'Turkmenistan' ? 'selected' : '' }}>Turkmenistan</option>
                        <option value="Tuvalu" {{ old('NuocSanXuat') == 'Tuvalu' ? 'selected' : '' }}>Tuvalu</option>
                        <option value="Uganda" {{ old('NuocSanXuat') == 'Uganda' ? 'selected' : '' }}>Uganda</option>
                        <option value="Ukraine" {{ old('NuocSanXuat') == 'Ukraine' ? 'selected' : '' }}>Ukraine</option>
                        <option value="Các Tiểu vương quốc Ả Rập Thống nhất" {{ old('NuocSanXuat') == 'Các Tiểu vương quốc Ả Rập Thống nhất' ? 'selected' : '' }}>Các Tiểu vương quốc Ả Rập Thống nhất</option>
                        <option value="Vương quốc Anh" {{ old('NuocSanXuat') == 'Vương quốc Anh' ? 'selected' : '' }}>Vương quốc Anh</option>
                        <option value="Hoa Kỳ" {{ old('NuocSanXuat') == 'Hoa Kỳ' ? 'selected' : '' }}>Hoa Kỳ</option>
                        <option value="Uruguay" {{ old('NuocSanXuat') == 'Uruguay' ? 'selected' : '' }}>Uruguay</option>
                        <option value="Uzbekistan" {{ old('NuocSanXuat') == 'Uzbekistan' ? 'selected' : '' }}>Uzbekistan</option>
                        <option value="Vanuatu" {{ old('NuocSanXuat') == 'Vanuatu' ? 'selected' : '' }}>Vanuatu</option>
                        <option value="Vatican" {{ old('NuocSanXuat') == 'Vatican' ? 'selected' : '' }}>Vatican</option>
                        <option value="Venezuela" {{ old('NuocSanXuat') == 'Venezuela' ? 'selected' : '' }}>Venezuela</option>
                        <option value="Việt Nam" {{ old('NuocSanXuat') == 'Việt Nam' ? 'selected' : '' }}>Việt Nam</option>
                        <option value="Yemen" {{ old('NuocSanXuat') == 'Yemen' ? 'selected' : '' }}>Yemen</option>
                        <option value="Zambia" {{ old('NuocSanXuat') == 'Zambia' ? 'selected' : '' }}>Zambia</option>
                        <option value="Zimbabwe" {{ old('NuocSanXuat') == 'Zimbabwe' ? 'selected' : '' }}>Zimbabwe</option>
                    </select>
                    @error('NuocSanXuat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> Chọn nước sản xuất vaccine
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-calendar-alt text-primary"></i> Thời hạn sử dụng <span class="text-danger">*</span>
                    </label>
                    <input type="date" name="ThoiHanSuDung" class="form-control @error('ThoiHanSuDung') is-invalid @enderror" 
                           value="{{ old('ThoiHanSuDung') }}" required>
                    @error('ThoiHanSuDung')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        <i class="fas fa-exclamation-triangle"></i> Hệ thống sẽ cảnh báo khi vaccine sắp hết hạn
                    </small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="alert alert-info">
                    <i class="fas fa-lightbulb"></i>
                    <strong>Lưu ý quan trọng:</strong>
                    <ul class="mb-0 mt-2" style="font-size: 0.9rem;">
                        <li>Kiểm tra kỹ thông tin trước khi lưu</li>
                        <li>Thời hạn sử dụng phải chính xác</li>
                        <li>Nước sản xuất ghi đầy đủ</li>
                        <li>Liên kết với sản phẩm vaccine đúng</li>
                    </ul>
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-bell"></i>
                    <strong>Cảnh báo hết hạn:</strong>
                    <p class="mb-0 mt-2" style="font-size: 0.9rem;">
                        Hệ thống sẽ tự động cảnh báo khi vaccine còn 30 ngày là hết hạn.
                    </p>
                </div>

                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <strong>Sau khi tạo:</strong>
                    <p class="mb-0 mt-2" style="font-size: 0.9rem;">
                        Vaccine có thể được sử dụng trong lịch tiêm phòng cho thú cưng.
                    </p>
                </div>
            </div>
        </div>

        <hr>

        <div class="text-end">
            <a href="{{ route('admin.vaccines.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Hủy
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Lưu vaccine
            </button>
        </div>
    </form>
</div>
@endsection
