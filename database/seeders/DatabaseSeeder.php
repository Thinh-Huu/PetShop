<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $this->command->info('🗑️ Clearing all tables...');

        // Truncate tables in reverse order (respecting FK constraints)
        // Tên bảng phải khớp chính xác với database (case-sensitive)
        DB::table('apdungkhuyenmai')->truncate();
        DB::table('hoadon')->truncate();
        DB::table('chitietdonhang')->truncate();
        DB::table('chi_phi')->truncate();
        DB::table('khuyenmai')->truncate();
        DB::table('donhang')->truncate();
        DB::table('tonkho')->truncate();
        DB::table('vacxin')->truncate();
        DB::table('dichvu_sanpham')->truncate();
        DB::table('thucung')->truncate();
        DB::table('khachhang')->truncate();
        DB::table('nhanvien')->truncate();
        DB::table('loaidichvu')->truncate();
        DB::table('giongloaithucung')->truncate();
        DB::table('phanquyen')->truncate();
        DB::table('vaitro')->truncate();
        DB::table('taikhoan')->truncate();

        // Reset AUTO_INCREMENT for tables with auto-increment IDs
        $this->command->info('🔄 Resetting AUTO_INCREMENT...');
        DB::statement('ALTER TABLE taikhoan AUTO_INCREMENT = 1');
        DB::statement('ALTER TABLE vaitro AUTO_INCREMENT = 1');
        DB::statement('ALTER TABLE nhanvien AUTO_INCREMENT = 1');
        DB::statement('ALTER TABLE khachhang AUTO_INCREMENT = 1');
        DB::statement('ALTER TABLE giongloaithucung AUTO_INCREMENT = 1');
        DB::statement('ALTER TABLE loaidichvu AUTO_INCREMENT = 1');
        DB::statement('ALTER TABLE dichvu_sanpham AUTO_INCREMENT = 1');
        DB::statement('ALTER TABLE thucung AUTO_INCREMENT = 1');
        DB::statement('ALTER TABLE donhang AUTO_INCREMENT = 1');
        DB::statement('ALTER TABLE khuyenmai AUTO_INCREMENT = 1');
        DB::statement('ALTER TABLE hoadon AUTO_INCREMENT = 1');
        DB::statement('ALTER TABLE chi_phi AUTO_INCREMENT = 1');
        DB::statement('ALTER TABLE vacxin AUTO_INCREMENT = 1');

        // Enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('📝 Starting seeding process...');

        // Seed in correct order
        $this->seedVaiTro();
        $this->seedTaiKhoan();
        $this->seedNhanVien();
        $this->seedKhachHang();
        $this->seedPhanQuyen();
        $this->seedGiongLoai();
        $this->seedLoaiDichVu();
        $this->seedDichVuSanPham();
        $this->seedTonKho();
        $this->seedVacXin();
        $this->seedThuCung();
        $this->seedDonHang();
        $this->seedChiTietDonHang();
        $this->seedHoaDon();
        $this->seedBenhAn();
        $this->seedKhuyenMai();
        $this->seedApDungKhuyenMai();
        $this->seedChiPhi();

        $this->command->info('✅ Seeding completed successfully!');
        $this->command->info('📊 Database ready with sample data!');
    }

    private function seedVaiTro()
    {
        DB::table('vaitro')->insert([
            ['VaiTroID' => 1, 'TenVaiTro' => 'Admin', 'MoTa' => 'Quản trị viên hệ thống'],
            ['VaiTroID' => 2, 'TenVaiTro' => 'Bác sĩ', 'MoTa' => 'Bác sĩ thú y'],
            ['VaiTroID' => 3, 'TenVaiTro' => 'Nhân viên', 'MoTa' => 'Nhân viên bán hàng'],
            ['VaiTroID' => 4, 'TenVaiTro' => 'Khách hàng', 'MoTa' => 'Khách hàng'],
        ]);
        $this->command->info('✓ VaiTro seeded');
    }

    private function seedTaiKhoan()
    {
        DB::table('taikhoan')->insert([
            // Admin account
            [
                'TaiKhoanID' => 1,
                'Email' => 'admin@petshop.com',
                'MatKhauHash' => Hash::make('password123'),
                'SoDienThoai' => '0901234567',
                'TrangThai' => 1,
                'NgayTao' => Carbon::now(),
            ],
            // Bác sĩ
            [
                'TaiKhoanID' => 2,
                'Email' => 'bacsi1@petshop.com',
                'MatKhauHash' => Hash::make('password123'),
                'SoDienThoai' => '0901234568',
                'TrangThai' => 1,
                'NgayTao' => Carbon::now(),
            ],
            // Nhân viên
            [
                'TaiKhoanID' => 3,
                'Email' => 'nhanvien1@petshop.com',
                'MatKhauHash' => Hash::make('password123'),
                'SoDienThoai' => '0901234569',
                'TrangThai' => 1,
                'NgayTao' => Carbon::now(),
            ],
            // Khách hàng
            [
                'TaiKhoanID' => 4,
                'Email' => 'khach1@gmail.com',
                'MatKhauHash' => Hash::make('password123'),
                'SoDienThoai' => '0987654321',
                'TrangThai' => 1,
                'NgayTao' => Carbon::now()->subMonths(6),
            ],
            [
                'TaiKhoanID' => 5,
                'Email' => 'khach2@gmail.com',
                'MatKhauHash' => Hash::make('password123'),
                'SoDienThoai' => '0987654322',
                'TrangThai' => 1,
                'NgayTao' => Carbon::now()->subMonths(3),
            ],
        ]);
        $this->command->info('✓ TaiKhoan seeded');
    }

    private function seedNhanVien()
    {
        DB::table('nhanvien')->insert([
            [
                'NhanVienID' => 1,
                'TaiKhoanID' => 1,
                'HoTen' => 'Nguyễn Văn Admin',
                'DiaChi' => '123 Đường ABC, Quận 1, TP.HCM',
                'NgaySinh' => '1990-01-01',
            ],
            [
                'NhanVienID' => 2,
                'TaiKhoanID' => 2,
                'HoTen' => 'Trần Thị Bác Sĩ',
                'DiaChi' => '456 Đường DEF, Quận 2, TP.HCM',
                'NgaySinh' => '1985-05-15',
            ],
            [
                'NhanVienID' => 3,
                'TaiKhoanID' => 3,
                'HoTen' => 'Lê Văn Nhân Viên',
                'DiaChi' => '789 Đường GHI, Quận 3, TP.HCM',
                'NgaySinh' => '1995-10-20',
            ],
        ]);
        $this->command->info('✓ NhanVien seeded');
    }

    private function seedKhachHang()
    {
        DB::table('khachhang')->insert([
            [
                'KhachHangID' => 1,
                'TaiKhoanID' => 4,
                'HoTen' => 'Phạm Thị Lan',
                'DiaChiGiaoHang' => '10 Đường Nguyễn Huệ, Quận 1, TP.HCM'
            ],
            [
                'KhachHangID' => 2,
                'TaiKhoanID' => 5,
                'HoTen' => 'Hoàng Văn Nam',
                'DiaChiGiaoHang' => '20 Đường Lê Lợi, Quận 3, TP.HCM'
            ],
        ]);
        $this->command->info('✓ KhachHang seeded');
    }

    private function seedPhanQuyen()
    {
        DB::table('phanquyen')->insert([
            ['TaiKhoanID' => 1, 'VaiTroID' => 1], // Admin
            ['TaiKhoanID' => 2, 'VaiTroID' => 2], // Bác sĩ
            ['TaiKhoanID' => 3, 'VaiTroID' => 3], // Nhân viên
            ['TaiKhoanID' => 4, 'VaiTroID' => 4], // Khách hàng
            ['TaiKhoanID' => 5, 'VaiTroID' => 4], // Khách hàng
        ]);
        $this->command->info('✓ PhanQuyen seeded');
    }

    private function seedGiongLoai()
    {
        // GiongLoaiID sẽ tự động tăng
        // Dựa vào SQL: table giongloaithucung có TenGiongLoai và LoaiThuCung
        DB::table('giongloaithucung')->insert([
            // Giống chó
            ['TenGiongLoai' => 'Golden Retriever', 'LoaiThuCung' => 'Chó'],
            ['TenGiongLoai' => 'Corgi', 'LoaiThuCung' => 'Chó'],
            ['TenGiongLoai' => 'Poodle', 'LoaiThuCung' => 'Chó'],
            ['TenGiongLoai' => 'Husky', 'LoaiThuCung' => 'Chó'],
            ['TenGiongLoai' => 'Chihuahua', 'LoaiThuCung' => 'Chó'],
            ['TenGiongLoai' => 'Pug', 'LoaiThuCung' => 'Chó'],
            ['TenGiongLoai' => 'Shiba Inu', 'LoaiThuCung' => 'Chó'],
            ['TenGiongLoai' => 'Bulldog', 'LoaiThuCung' => 'Chó'],

            // Giống mèo
            ['TenGiongLoai' => 'Mèo Ba Tư', 'LoaiThuCung' => 'Mèo'],
            ['TenGiongLoai' => 'Mèo Anh lông ngắn', 'LoaiThuCung' => 'Mèo'],
            ['TenGiongLoai' => 'Mèo Xiêm', 'LoaiThuCung' => 'Mèo'],
            ['TenGiongLoai' => 'Mèo Munchkin', 'LoaiThuCung' => 'Mèo'],
            ['TenGiongLoai' => 'Mèo Maine Coon', 'LoaiThuCung' => 'Mèo'],
            ['TenGiongLoai' => 'Mèo Bengal', 'LoaiThuCung' => 'Mèo'],
        ]);
        $this->command->info('✓ GiongLoai_ThuCung seeded');
    }

    private function seedLoaiDichVu()
    {
        DB::table('loaidichvu')->insert([
            ['LoaiDV_SPID' => 1, 'TenLoai' => 'Thức ăn', 'MoTa' => 'Thức ăn cho thú cưng'],
            ['LoaiDV_SPID' => 2, 'TenLoai' => 'Phụ kiện', 'MoTa' => 'Phụ kiện chăm sóc thú cưng'],
            ['LoaiDV_SPID' => 3, 'TenLoai' => 'Vaccine', 'MoTa' => 'Vaccine phòng bệnh'],
            ['LoaiDV_SPID' => 4, 'TenLoai' => 'Dịch vụ khám', 'MoTa' => 'Dịch vụ khám bệnh cho thú cưng'],
            ['LoaiDV_SPID' => 5, 'TenLoai' => 'Dịch vụ spa', 'MoTa' => 'Tắm rửa, cắt tỉa lông'],
        ]);
        $this->command->info('✓ LoaiDichVu seeded');
    }

    private function seedDichVuSanPham()
    {
        // DV_SPID sẽ tự động tăng
        // LoaiHinh: 1 = Dịch vụ, 2 = Sản phẩm (dựa vào SQL structure)
        DB::table('dichvu_sanpham')->insert([
            // Thức ăn (LoaiHinh = 2: Sản phẩm)
            ['MaDV_SP' => 'SP001', 'LoaiDV_SPID' => 1, 'Ten' => 'Royal Canin cho chó trưởng thành', 'MoTa' => 'Thức ăn khô cho chó lớn, bổ sung đầy đủ dinh dưỡng', 'GiaBan' => 450000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'SP002', 'LoaiDV_SPID' => 1, 'Ten' => 'Whiskas cho mèo mọi lứa tuổi', 'MoTa' => 'Thức ăn ướt cho mèo, vị cá ngừ', 'GiaBan' => 25000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'SP003', 'LoaiDV_SPID' => 1, 'Ten' => 'Pedigree cho chó con', 'MoTa' => 'Thức ăn cho chó dưới 1 tuổi, giúp phát triển toàn diện', 'GiaBan' => 380000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'SP004', 'LoaiDV_SPID' => 1, 'Ten' => 'Me-O cho mèo trưởng thành', 'MoTa' => 'Thức ăn khô cho mèo lớn, vị hải sản', 'GiaBan' => 95000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'SP005', 'LoaiDV_SPID' => 1, 'Ten' => 'SmartHeart cho chó nhỏ', 'MoTa' => 'Thức ăn dành cho chó giống nhỏ', 'GiaBan' => 120000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'SP006', 'LoaiDV_SPID' => 1, 'Ten' => 'Cat\'s Eye cho mèo con', 'MoTa' => 'Thức ăn mềm cho mèo dưới 12 tháng', 'GiaBan' => 75000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'SP007', 'LoaiDV_SPID' => 1, 'Ten' => 'Ganador cho chó giống lớn', 'MoTa' => 'Thức ăn cho chó giống lớn, protein cao', 'GiaBan' => 520000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'SP008', 'LoaiDV_SPID' => 1, 'Ten' => 'Royal Canin Kitten', 'MoTa' => 'Thức ăn cho mèo con 4-12 tháng', 'GiaBan' => 320000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],

            // Phụ kiện (LoaiHinh = 2: Sản phẩm)
            ['MaDV_SP' => 'SP009', 'LoaiDV_SPID' => 2, 'Ten' => 'Vòng cổ chó da thật', 'MoTa' => 'Vòng cổ bằng da cao cấp, size M', 'GiaBan' => 150000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'SP010', 'LoaiDV_SPID' => 2, 'Ten' => 'Lồng vận chuyển mèo', 'MoTa' => 'Lồng nhựa kích thước 50x35x30cm, có tay xách', 'GiaBan' => 320000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'SP011', 'LoaiDV_SPID' => 2, 'Ten' => 'Bát ăn inox đôi', 'MoTa' => 'Bát ăn uống 2 ngăn bằng inox 304', 'GiaBan' => 85000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'SP012', 'LoaiDV_SPID' => 2, 'Ten' => 'Dây dắt chó tự cuộn', 'MoTa' => 'Dây dắt tự động 5m, chịu lực 20kg', 'GiaBan' => 180000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'SP013', 'LoaiDV_SPID' => 2, 'Ten' => 'Nhà ngủ cho chó mèo', 'MoTa' => 'Nhà nệm mềm, size M 50x40cm', 'GiaBan' => 250000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'SP014', 'LoaiDV_SPID' => 2, 'Ten' => 'Cào móng cho mèo', 'MoTa' => 'Cột cào móng 60cm, bọc dây thừng', 'GiaBan' => 350000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'SP015', 'LoaiDV_SPID' => 2, 'Ten' => 'Áo ấm cho chó', 'MoTa' => 'Áo len cho chó, size S-M', 'GiaBan' => 120000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'SP016', 'LoaiDV_SPID' => 2, 'Ten' => 'Khay vệ sinh cho mèo', 'MoTa' => 'Khay nhựa có nắp lọc, size L', 'GiaBan' => 220000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],

            // Vaccine (LoaiHinh = 2: Sản phẩm)
            ['MaDV_SP' => 'VC001', 'LoaiDV_SPID' => 3, 'Ten' => 'Vaccine 5 bệnh cho chó', 'MoTa' => 'Vaccine phòng Care, Parvo, Hepatitis, Parainfluenza, Adenovirus', 'GiaBan' => 200000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'VC002', 'LoaiDV_SPID' => 3, 'Ten' => 'Vaccine dại cho chó mèo', 'MoTa' => 'Vaccine phòng bệnh dại, bảo vệ 1 năm', 'GiaBan' => 120000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'VC003', 'LoaiDV_SPID' => 3, 'Ten' => 'Vaccine 7 bệnh cho chó', 'MoTa' => 'Vaccine phòng 7 bệnh phổ biến ở chó', 'GiaBan' => 250000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'VC004', 'LoaiDV_SPID' => 3, 'Ten' => 'Vaccine 3 bệnh cho mèo', 'MoTa' => 'Vaccine phòng Calici, Herpes, Panleukopenia', 'GiaBan' => 180000, 'LoaiHinh' => 2, 'HinhAnhURL' => null],

            // Dịch vụ khám (LoaiHinh = 1: Dịch vụ)
            ['MaDV_SP' => 'DV001', 'LoaiDV_SPID' => 4, 'Ten' => 'Khám tổng quát', 'MoTa' => 'Dịch vụ khám sức khỏe tổng quát cho thú cưng', 'GiaBan' => 150000, 'LoaiHinh' => 1, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'DV002', 'LoaiDV_SPID' => 4, 'Ten' => 'Khám chuyên sâu', 'MoTa' => 'Khám và tư vấn chuyên sâu, xét nghiệm cơ bản', 'GiaBan' => 350000, 'LoaiHinh' => 1, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'DV003', 'LoaiDV_SPID' => 4, 'Ten' => 'Siêu âm', 'MoTa' => 'Dịch vụ siêu âm thai, nội tạng', 'GiaBan' => 500000, 'LoaiHinh' => 1, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'DV004', 'LoaiDV_SPID' => 4, 'Ten' => 'Xét nghiệm máu', 'MoTa' => 'Xét nghiệm công thức máu tổng quát', 'GiaBan' => 300000, 'LoaiHinh' => 1, 'HinhAnhURL' => null],

            // Dịch vụ spa (LoaiHinh = 1: Dịch vụ)
            ['MaDV_SP' => 'DV005', 'LoaiDV_SPID' => 5, 'Ten' => 'Tắm + Cắt tỉa lông chó nhỏ', 'MoTa' => 'Dành cho chó dưới 10kg, bao gồm tắm, sấy, cắt tỉa', 'GiaBan' => 180000, 'LoaiHinh' => 1, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'DV006', 'LoaiDV_SPID' => 5, 'Ten' => 'Tắm + Cắt tỉa lông chó lớn', 'MoTa' => 'Dành cho chó trên 10kg, bao gồm tắm, sấy, cắt tỉa', 'GiaBan' => 280000, 'LoaiHinh' => 1, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'DV007', 'LoaiDV_SPID' => 5, 'Ten' => 'Tắm cho mèo', 'MoTa' => 'Tắm, sấy khô, chải lông cho mèo', 'GiaBan' => 150000, 'LoaiHinh' => 1, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'DV008', 'LoaiDV_SPID' => 5, 'Ten' => 'Cắt móng + Vệ sinh tai', 'MoTa' => 'Dịch vụ cắt móng và vệ sinh tai cho chó mèo', 'GiaBan' => 80000, 'LoaiHinh' => 1, 'HinhAnhURL' => null],
            ['MaDV_SP' => 'DV009', 'LoaiDV_SPID' => 5, 'Ten' => 'Gói spa cao cấp', 'MoTa' => 'Tắm cao cấp, massage, spa thư giãn', 'GiaBan' => 450000, 'LoaiHinh' => 1, 'HinhAnhURL' => null],
        ]);
        $this->command->info('✓ DichVu_SanPham seeded');
    }

    private function seedTonKho()
    {
        // Chỉ thêm tồn kho cho sản phẩm, không phải dịch vụ
        // Không cần TonKhoID vì nó sẽ được quản lý bởi AUTO_INCREMENT
        DB::table('tonkho')->insert([
            // Thức ăn
            ['DV_SPID' => 1, 'SoLuongTon' => 50, 'ViTri' => 'Kệ A1'],
            ['DV_SPID' => 2, 'SoLuongTon' => 200, 'ViTri' => 'Kệ A2'],
            ['DV_SPID' => 3, 'SoLuongTon' => 30, 'ViTri' => 'Kệ A3'],
            ['DV_SPID' => 4, 'SoLuongTon' => 80, 'ViTri' => 'Kệ A4'],
            ['DV_SPID' => 5, 'SoLuongTon' => 45, 'ViTri' => 'Kệ A5'],
            ['DV_SPID' => 6, 'SoLuongTon' => 65, 'ViTri' => 'Kệ A6'],
            ['DV_SPID' => 7, 'SoLuongTon' => 25, 'ViTri' => 'Kệ A7'],
            ['DV_SPID' => 8, 'SoLuongTon' => 40, 'ViTri' => 'Kệ A8'],

            // Phụ kiện
            ['DV_SPID' => 9, 'SoLuongTon' => 35, 'ViTri' => 'Kệ B1'],
            ['DV_SPID' => 10, 'SoLuongTon' => 15, 'ViTri' => 'Kệ B2'],
            ['DV_SPID' => 11, 'SoLuongTon' => 60, 'ViTri' => 'Kệ B3'],
            ['DV_SPID' => 12, 'SoLuongTon' => 28, 'ViTri' => 'Kệ B4'],
            ['DV_SPID' => 13, 'SoLuongTon' => 22, 'ViTri' => 'Kệ B5'],
            ['DV_SPID' => 14, 'SoLuongTon' => 18, 'ViTri' => 'Kệ B6'],
            ['DV_SPID' => 15, 'SoLuongTon' => 55, 'ViTri' => 'Kệ B7'],
            ['DV_SPID' => 16, 'SoLuongTon' => 30, 'ViTri' => 'Kệ B8'],

            // Vaccine
            ['DV_SPID' => 17, 'SoLuongTon' => 25, 'ViTri' => 'Tủ lạnh C1'],
            ['DV_SPID' => 18, 'SoLuongTon' => 35, 'ViTri' => 'Tủ lạnh C2'],
            ['DV_SPID' => 19, 'SoLuongTon' => 20, 'ViTri' => 'Tủ lạnh C3'],
            ['DV_SPID' => 20, 'SoLuongTon' => 30, 'ViTri' => 'Tủ lạnh C4'],
        ]);
        $this->command->info('✓ TonKho seeded');
    }

    private function seedVacXin()
    {
        // Không cần VacXinID, sẽ được tự động tăng
        // Bảng vacxin có thêm cột NgaySanXuat date DEFAULT NULL
        DB::table('vacxin')->insert([
            ['DV_SPID' => 17, 'NuocSanXuat' => 'Mỹ', 'NgaySanXuat' => Carbon::now()->subMonths(6), 'ThoiHanSuDung' => Carbon::now()->addMonths(18)],
            ['DV_SPID' => 18, 'NuocSanXuat' => 'Pháp', 'NgaySanXuat' => Carbon::now()->subMonths(3), 'ThoiHanSuDung' => Carbon::now()->addMonths(21)],
            ['DV_SPID' => 19, 'NuocSanXuat' => 'Hà Lan', 'NgaySanXuat' => Carbon::now()->subMonths(9), 'ThoiHanSuDung' => Carbon::now()->addMonths(15)],
            ['DV_SPID' => 20, 'NuocSanXuat' => 'Nhật Bản', 'NgaySanXuat' => Carbon::now()->subYear(), 'ThoiHanSuDung' => Carbon::now()->addYear()],
        ]);
        $this->command->info('✓ VacXin seeded');
    }

    private function seedThuCung()
    {
        // ThuCungID sẽ tự động tăng
        // Bảng thucung có thêm cột GioiTinh varchar(10) DEFAULT NULL
        DB::table('thucung')->insert([
            [
                'KhachHangID' => 1,
                'GiongLoaiID' => 1, // Golden Retriever
                'TenThuCung' => 'Lucky',
                'NgaySinh' => '2021-05-15',
                'GioiTinh' => 'Đực',
                'MauLong' => 'Vàng',
                'GhiChu' => 'Chó khỏe mạnh, năng động',
            ],
            [
                'KhachHangID' => 1,
                'GiongLoaiID' => 10, // Mèo Anh lông ngắn
                'TenThuCung' => 'Miu',
                'NgaySinh' => '2022-03-20',
                'GioiTinh' => 'Cái',
                'MauLong' => 'Xám xanh',
                'GhiChu' => 'Mèo hiền lành',
            ],
            [
                'KhachHangID' => 2,
                'GiongLoaiID' => 2, // Corgi
                'TenThuCung' => 'Max',
                'NgaySinh' => '2020-11-10',
                'GioiTinh' => 'Đực',
                'MauLong' => 'Nâu trắng',
                'GhiChu' => 'Chó rất thích chơi',
            ],
            [
                'KhachHangID' => 2,
                'GiongLoaiID' => 11, // Mèo Xiêm
                'TenThuCung' => 'Luna',
                'NgaySinh' => '2023-01-05',
                'GioiTinh' => 'Cái',
                'MauLong' => 'Trắng kem',
                'GhiChu' => 'Mèo thích vận động',
            ],
            [
                'KhachHangID' => 1,
                'GiongLoaiID' => 3, // Poodle
                'TenThuCung' => 'Bella',
                'NgaySinh' => '2022-07-20',
                'GioiTinh' => 'Cái',
                'MauLong' => 'Trắng',
                'GhiChu' => 'Chó rất thông minh',
            ],
            [
                'KhachHangID' => 2,
                'GiongLoaiID' => 4, // Husky
                'TenThuCung' => 'Snow',
                'NgaySinh' => '2021-12-15',
                'GioiTinh' => 'Đực',
                'MauLong' => 'Xám trắng',
                'GhiChu' => 'Chó năng lượng cao',
            ],
            [
                'KhachHangID' => 1,
                'GiongLoaiID' => 9, // Mèo Ba Tư
                'TenThuCung' => 'Mimi',
                'NgaySinh' => '2020-08-30',
                'GioiTinh' => 'Cái',
                'MauLong' => 'Cam',
                'GhiChu' => 'Mèo ít vận động, thích ngủ',
            ],
            [
                'KhachHangID' => 2,
                'GiongLoaiID' => 5, // Chihuahua
                'TenThuCung' => 'Tiny',
                'NgaySinh' => '2023-04-10',
                'GioiTinh' => 'Cái',
                'MauLong' => 'Nâu',
                'GhiChu' => 'Chó nhỏ, dễ thương',
            ],
            [
                'KhachHangID' => 1,
                'GiongLoaiID' => 12, // Mèo Munchkin
                'TenThuCung' => 'Mochi',
                'NgaySinh' => '2022-11-25',
                'GioiTinh' => 'Đực',
                'MauLong' => 'Trắng đen',
                'GhiChu' => 'Mèo chân ngắn đáng yêu',
            ],
            [
                'KhachHangID' => 2,
                'GiongLoaiID' => 7, // Shiba Inu
                'TenThuCung' => 'Hachi',
                'NgaySinh' => '2021-09-18',
                'GioiTinh' => 'Đực',
                'MauLong' => 'Vàng đỏ',
                'GhiChu' => 'Chó trung thành, độc lập',
            ],
        ]);
        $this->command->info('✓ ThuCung seeded');
    }

    private function seedDonHang()
    {
        // DonHangID sẽ tự động tăng
        // TrangThaiDonHang: enum('Chờ xác nhận','Đang xử lý','Đã giao','Hoàn thành','Đã hủy')
        DB::table('donhang')->insert([
            [
                'KhachHangID' => 1,
                'NhanVienXuLyID' => 3,
                'NgayDat' => Carbon::now()->subDays(30),
                'TongTien' => 1185000,
                'TrangThaiDonHang' => 'Hoàn thành',
                'PhuongThucTT' => 'Tiền mặt',
                'DiaChiGiaoHang' => '10 Đường Nguyễn Huệ, Quận 1, TP.HCM',
                'GhiChuKhachHang' => null,
            ],
            [
                'KhachHangID' => 2,
                'NhanVienXuLyID' => 3,
                'NgayDat' => Carbon::now()->subDays(25),
                'TongTien' => 630000,
                'TrangThaiDonHang' => 'Hoàn thành',
                'PhuongThucTT' => 'Chuyển khoản',
                'DiaChiGiaoHang' => '20 Đường Lê Lợi, Quận 3, TP.HCM',
                'GhiChuKhachHang' => 'Giao giờ hành chính',
            ],
            [
                'KhachHangID' => 1,
                'NhanVienXuLyID' => 3,
                'NgayDat' => Carbon::now()->subDays(20),
                'TongTien' => 895000,
                'TrangThaiDonHang' => 'Hoàn thành',
                'PhuongThucTT' => 'Tiền mặt',
                'DiaChiGiaoHang' => '10 Đường Nguyễn Huệ, Quận 1, TP.HCM',
                'GhiChuKhachHang' => null,
            ],
            [
                'KhachHangID' => 2,
                'NhanVienXuLyID' => 3,
                'NgayDat' => Carbon::now()->subDays(15),
                'TongTien' => 520000,
                'TrangThaiDonHang' => 'Hoàn thành',
                'PhuongThucTT' => 'Chuyển khoản',
                'DiaChiGiaoHang' => '20 Đường Lê Lợi, Quận 3, TP.HCM',
                'GhiChuKhachHang' => null,
            ],
            [
                'KhachHangID' => 1,
                'NhanVienXuLyID' => 3,
                'NgayDat' => Carbon::now()->subDays(10),
                'TongTien' => 755000,
                'TrangThaiDonHang' => 'Hoàn thành',
                'PhuongThucTT' => 'Tiền mặt',
                'DiaChiGiaoHang' => '10 Đường Nguyễn Huệ, Quận 1, TP.HCM',
                'GhiChuKhachHang' => null,
            ],
            [
                'KhachHangID' => 2,
                'NhanVienXuLyID' => 3,
                'NgayDat' => Carbon::now()->subDays(7),
                'TongTien' => 420000,
                'TrangThaiDonHang' => 'Đã giao',
                'PhuongThucTT' => 'VNPay',
                'DiaChiGiaoHang' => '20 Đường Lê Lợi, Quận 3, TP.HCM',
                'GhiChuKhachHang' => null,
            ],
            [
                'KhachHangID' => 1,
                'NhanVienXuLyID' => 3,
                'NgayDat' => Carbon::now()->subDays(5),
                'TongTien' => 970000,
                'TrangThaiDonHang' => 'Đang xử lý',
                'PhuongThucTT' => null,
                'DiaChiGiaoHang' => '10 Đường Nguyễn Huệ, Quận 1, TP.HCM',
                'GhiChuKhachHang' => 'Gọi trước khi giao',
            ],
            [
                'KhachHangID' => 2,
                'NhanVienXuLyID' => 3,
                'NgayDat' => Carbon::now()->subDays(3),
                'TongTien' => 380000,
                'TrangThaiDonHang' => 'Đang xử lý',
                'PhuongThucTT' => null,
                'DiaChiGiaoHang' => '20 Đường Lê Lợi, Quận 3, TP.HCM',
                'GhiChuKhachHang' => null,
            ],
            [
                'KhachHangID' => 1,
                'NhanVienXuLyID' => 3,
                'NgayDat' => Carbon::now()->subDays(2),
                'TongTien' => 645000,
                'TrangThaiDonHang' => 'Chờ xác nhận',
                'PhuongThucTT' => null,
                'DiaChiGiaoHang' => '10 Đường Nguyễn Huệ, Quận 1, TP.HCM',
                'GhiChuKhachHang' => null,
            ],
            [
                'KhachHangID' => 2,
                'NhanVienXuLyID' => 3,
                'NgayDat' => Carbon::now()->subDay(),
                'TongTien' => 825000,
                'TrangThaiDonHang' => 'Chờ xác nhận',
                'PhuongThucTT' => null,
                'DiaChiGiaoHang' => '20 Đường Lê Lợi, Quận 3, TP.HCM',
                'GhiChuKhachHang' => 'Giao cuối tuần',
            ],
        ]);
        $this->command->info('✓ DonHang seeded');
    }

    private function seedChiTietDonHang()
    {
        // ChiTietDonHang không có ID tự động tăng, chỉ có composite key (DonHangID, DV_SPID)
        // Dựa vào SQL structure: PRIMARY KEY (DonHangID, DV_SPID)
        DB::table('chitietdonhang')->insert([
            // Đơn hàng 1
            ['DonHangID' => 1, 'DV_SPID' => 1, 'SoLuong' => 2, 'GiaBan' => 450000, 'GiamGia' => 0],
            ['DonHangID' => 1, 'DV_SPID' => 11, 'SoLuong' => 1, 'GiaBan' => 85000, 'GiamGia' => 0],
            ['DonHangID' => 1, 'DV_SPID' => 9, 'SoLuong' => 1, 'GiaBan' => 150000, 'GiamGia' => 0],
            ['DonHangID' => 1, 'DV_SPID' => 2, 'SoLuong' => 2, 'GiaBan' => 25000, 'GiamGia' => 0],

            // Đơn hàng 2
            ['DonHangID' => 2, 'DV_SPID' => 3, 'SoLuong' => 1, 'GiaBan' => 380000, 'GiamGia' => 0],
            ['DonHangID' => 2, 'DV_SPID' => 4, 'SoLuong' => 2, 'GiaBan' => 95000, 'GiamGia' => 0],
            ['DonHangID' => 2, 'DV_SPID' => 6, 'SoLuong' => 1, 'GiaBan' => 75000, 'GiamGia' => 0],

            // Đơn hàng 3
            ['DonHangID' => 3, 'DV_SPID' => 10, 'SoLuong' => 1, 'GiaBan' => 320000, 'GiamGia' => 0],
            ['DonHangID' => 3, 'DV_SPID' => 7, 'SoLuong' => 1, 'GiaBan' => 520000, 'GiamGia' => 0],
            ['DonHangID' => 3, 'DV_SPID' => 15, 'SoLuong' => 1, 'GiaBan' => 120000, 'GiamGia' => 50000],

            // Đơn hàng 4
            ['DonHangID' => 4, 'DV_SPID' => 5, 'SoLuong' => 2, 'GiaBan' => 120000, 'GiamGia' => 0],
            ['DonHangID' => 4, 'DV_SPID' => 11, 'SoLuong' => 2, 'GiaBan' => 85000, 'GiamGia' => 0],
            ['DonHangID' => 4, 'DV_SPID' => 12, 'SoLuong' => 1, 'GiaBan' => 180000, 'GiamGia' => 0],

            // Đơn hàng 5
            ['DonHangID' => 5, 'DV_SPID' => 8, 'SoLuong' => 2, 'GiaBan' => 320000, 'GiamGia' => 0],
            ['DonHangID' => 5, 'DV_SPID' => 13, 'SoLuong' => 1, 'GiaBan' => 250000, 'GiamGia' => 0],
            ['DonHangID' => 5, 'DV_SPID' => 2, 'SoLuong' => 3, 'GiaBan' => 25000, 'GiamGia' => 0],

            // Đơn hàng 6
            ['DonHangID' => 6, 'DV_SPID' => 14, 'SoLuong' => 1, 'GiaBan' => 350000, 'GiamGia' => 0],
            ['DonHangID' => 6, 'DV_SPID' => 4, 'SoLuong' => 1, 'GiaBan' => 95000, 'GiamGia' => 25000],

            // Đơn hàng 7
            ['DonHangID' => 7, 'DV_SPID' => 1, 'SoLuong' => 2, 'GiaBan' => 450000, 'GiamGia' => 0],
            ['DonHangID' => 7, 'DV_SPID' => 16, 'SoLuong' => 1, 'GiaBan' => 220000, 'GiamGia' => 0],

            // Đơn hàng 8
            ['DonHangID' => 8, 'DV_SPID' => 3, 'SoLuong' => 1, 'GiaBan' => 380000, 'GiamGia' => 0],

            // Đơn hàng 9
            ['DonHangID' => 9, 'DV_SPID' => 7, 'SoLuong' => 1, 'GiaBan' => 520000, 'GiamGia' => 0],
            ['DonHangID' => 9, 'DV_SPID' => 5, 'SoLuong' => 1, 'GiaBan' => 120000, 'GiamGia' => 0],

            // Đơn hàng 10
            ['DonHangID' => 10, 'DV_SPID' => 8, 'SoLuong' => 2, 'GiaBan' => 320000, 'GiamGia' => 0],
            ['DonHangID' => 10, 'DV_SPID' => 12, 'SoLuong' => 1, 'GiaBan' => 180000, 'GiamGia' => 0],
        ]);
        $this->command->info('✓ ChiTietDonHang seeded');
    }

    private function seedHoaDon()
    {
        // Hoá đơn / thanh toán (merged table)
        DB::table('hoadon')->insert([
            [
                'DonHangID' => 1,
                'NgayThanhToan' => Carbon::now()->subDays(30),
                'SoTienTT' => 1185000,
                'HinhThucTT' => 'Tiền mặt',
                'MaGiaoDichNgoai' => null,
                'FileHoaDonURL' => null,
            ],
            [
                'DonHangID' => 2,
                'NgayThanhToan' => Carbon::now()->subDays(25),
                'SoTienTT' => 630000,
                'HinhThucTT' => 'Chuyển khoản',
                'MaGiaoDichNgoai' => 'VNP' . time(),
                'FileHoaDonURL' => null,
            ],
            [
                'DonHangID' => 3,
                'NgayThanhToan' => Carbon::now()->subDays(20),
                'SoTienTT' => 895000,
                'HinhThucTT' => 'Tiền mặt',
                'MaGiaoDichNgoai' => null,
                'FileHoaDonURL' => null,
            ],
            [
                'DonHangID' => 4,
                'NgayThanhToan' => Carbon::now()->subDays(15),
                'SoTienTT' => 520000,
                'HinhThucTT' => 'Chuyển khoản',
                'MaGiaoDichNgoai' => 'VNP' . (time() + 1000),
                'FileHoaDonURL' => null,
            ],
            [
                'DonHangID' => 5,
                'NgayThanhToan' => Carbon::now()->subDays(10),
                'SoTienTT' => 755000,
                'HinhThucTT' => 'Tiền mặt',
                'MaGiaoDichNgoai' => null,
                'FileHoaDonURL' => null,
            ],
        ]);
        $this->command->info('✓ HoaDon seeded');
    }

    private function seedBenhAn()
    {
        // BenhAn không có trong SQL structure đã cung cấp, nhưng nếu có thì ID sẽ tự động tăng
        // Tạm thời comment lại vì không thấy bảng BenhAn trong pet_shop_1.sql
        /*
        DB::table('BenhAn')->insert([
            [
                'ThuCungID' => 1,
                'NhanVienID' => 2, // Bác sĩ
                'NgayKham' => Carbon::now()->subDays(7),
                'TrieuChung' => 'Sốt nhẹ, ăn uống kém',
                'ChanDoanSoBo' => 'Cảm lạnh',
                'GhiChu' => 'Kê đơn thuốc hạ sốt',
                'TrangThai' => 'Đã khám',
            ],
            [
                'ThuCungID' => 2,
                'NhanVienID' => 2,
                'NgayKham' => Carbon::now()->subDays(15),
                'TrieuChung' => 'Khám định kỳ',
                'ChanDoanSoBo' => 'Khỏe mạnh',
                'GhiChu' => 'Tiêm vaccine dự phòng',
                'TrangThai' => 'Đã khám',
            ],
        ]);
        */
        $this->command->info('✓ BenhAn seeded (skipped - table not in current schema)');
    }

    private function seedKhuyenMai()
    {
        // KhuyenMaiID sẽ tự động tăng
        // TrangThai: 1 = Hoạt động, 0 = Hết hạn
        DB::table('khuyenmai')->insert([
            [
                'MaKhuyenMai' => 'SUMMER2025',
                'TenChuongTrinh' => 'Giảm giá mùa hè 2025',
                'PhanTramGiamGia' => 15.00,
                'NgayBatDau' => Carbon::now()->subDays(5),
                'NgayKetThuc' => Carbon::now()->addDays(25),
                'TrangThai' => 1,
            ],
            [
                'MaKhuyenMai' => 'WELCOME50',
                'TenChuongTrinh' => 'Khách hàng mới',
                'PhanTramGiamGia' => 50.00,
                'NgayBatDau' => Carbon::now()->subMonths(1),
                'NgayKetThuc' => Carbon::now()->addMonths(11),
                'TrangThai' => 1,
            ],
            [
                'MaKhuyenMai' => 'FREESHIP',
                'TenChuongTrinh' => 'Miễn phí vận chuyển',
                'PhanTramGiamGia' => 10.00,
                'NgayBatDau' => Carbon::now()->subDays(10),
                'NgayKetThuc' => Carbon::now()->addDays(20),
                'TrangThai' => 1,
            ],
            [
                'MaKhuyenMai' => 'PETCARE20',
                'TenChuongTrinh' => 'Chăm sóc thú cưng',
                'PhanTramGiamGia' => 20.00,
                'NgayBatDau' => Carbon::now()->subDays(15),
                'NgayKetThuc' => Carbon::now()->addDays(15),
                'TrangThai' => 1,
            ],
            [
                'MaKhuyenMai' => 'BLACKFRIDAY',
                'TenChuongTrinh' => 'Black Friday 2025',
                'PhanTramGiamGia' => 30.00,
                'NgayBatDau' => Carbon::now()->subMonths(2),
                'NgayKetThuc' => Carbon::now()->subMonths(1),
                'TrangThai' => 0,
            ],
            [
                'MaKhuyenMai' => 'NEWYEAR',
                'TenChuongTrinh' => 'Năm mới vui vẻ',
                'PhanTramGiamGia' => 25.00,
                'NgayBatDau' => Carbon::now()->addMonths(1),
                'NgayKetThuc' => Carbon::now()->addMonths(2),
                'TrangThai' => 1,
            ],
            [
                'MaKhuyenMai' => 'VACCINE10',
                'TenChuongTrinh' => 'Khuyến mãi vaccine',
                'PhanTramGiamGia' => 10.00,
                'NgayBatDau' => Carbon::now()->subDays(20),
                'NgayKetThuc' => Carbon::now()->addMonths(3),
                'TrangThai' => 1,
            ],
            [
                'MaKhuyenMai' => 'FOOD15',
                'TenChuongTrinh' => 'Giảm giá thức ăn',
                'PhanTramGiamGia' => 15.00,
                'NgayBatDau' => Carbon::now()->subDays(7),
                'NgayKetThuc' => Carbon::now()->addDays(23),
                'TrangThai' => 1,
            ],
            [
                'MaKhuyenMai' => 'ACCESSORY',
                'TenChuongTrinh' => 'Khuyến mãi phụ kiện',
                'PhanTramGiamGia' => 12.00,
                'NgayBatDau' => Carbon::now()->subDays(3),
                'NgayKetThuc' => Carbon::now()->addDays(27),
                'TrangThai' => 1,
            ],
            [
                'MaKhuyenMai' => 'FLASH50',
                'TenChuongTrinh' => 'Flash sale 50%',
                'PhanTramGiamGia' => 50.00,
                'NgayBatDau' => Carbon::now(),
                'NgayKetThuc' => Carbon::now()->addDays(3),
                'TrangThai' => 1,
            ],
        ]);
        $this->command->info('✓ KhuyenMai seeded');
    }

    private function seedApDungKhuyenMai()
    {
        // ApDungKhuyenMai không có ID tự động tăng, chỉ có composite key (KhuyenMaiID, DV_SPID)
        // Dựa vào SQL structure: PRIMARY KEY (KhuyenMaiID, DV_SPID)
        DB::table('apdungkhuyenmai')->insert([
            // SUMMER2025 (ID=1) áp dụng cho thức ăn
            ['KhuyenMaiID' => 1, 'DV_SPID' => 1],
            ['KhuyenMaiID' => 1, 'DV_SPID' => 2],
            ['KhuyenMaiID' => 1, 'DV_SPID' => 3],

            // WELCOME50 (ID=2) áp dụng cho dịch vụ spa
            ['KhuyenMaiID' => 2, 'DV_SPID' => 25],
            ['KhuyenMaiID' => 2, 'DV_SPID' => 26],
            ['KhuyenMaiID' => 2, 'DV_SPID' => 27],

            // FREESHIP (ID=3) áp dụng cho tất cả sản phẩm
            ['KhuyenMaiID' => 3, 'DV_SPID' => 1],
            ['KhuyenMaiID' => 3, 'DV_SPID' => 9],
            ['KhuyenMaiID' => 3, 'DV_SPID' => 10],

            // PETCARE20 (ID=4) áp dụng cho dịch vụ khám
            ['KhuyenMaiID' => 4, 'DV_SPID' => 21],
            ['KhuyenMaiID' => 4, 'DV_SPID' => 22],
            ['KhuyenMaiID' => 4, 'DV_SPID' => 23],

            // VACCINE10 (ID=7) áp dụng cho vaccine
            ['KhuyenMaiID' => 7, 'DV_SPID' => 17],
            ['KhuyenMaiID' => 7, 'DV_SPID' => 18],
            ['KhuyenMaiID' => 7, 'DV_SPID' => 19],
            ['KhuyenMaiID' => 7, 'DV_SPID' => 20],

            // FOOD15 (ID=8) áp dụng cho thức ăn
            ['KhuyenMaiID' => 8, 'DV_SPID' => 1],
            ['KhuyenMaiID' => 8, 'DV_SPID' => 2],
            ['KhuyenMaiID' => 8, 'DV_SPID' => 3],
            ['KhuyenMaiID' => 8, 'DV_SPID' => 4],
            ['KhuyenMaiID' => 8, 'DV_SPID' => 5],
            ['KhuyenMaiID' => 8, 'DV_SPID' => 6],

            // ACCESSORY (ID=9) áp dụng cho phụ kiện
            ['KhuyenMaiID' => 9, 'DV_SPID' => 9],
            ['KhuyenMaiID' => 9, 'DV_SPID' => 10],
            ['KhuyenMaiID' => 9, 'DV_SPID' => 11],
            ['KhuyenMaiID' => 9, 'DV_SPID' => 12],

            // FLASH50 (ID=10) áp dụng cho một số sản phẩm
            ['KhuyenMaiID' => 10, 'DV_SPID' => 7],
            ['KhuyenMaiID' => 10, 'DV_SPID' => 8],
            ['KhuyenMaiID' => 10, 'DV_SPID' => 15],
        ]);
        $this->command->info('✓ ApDungKhuyenMai seeded');
    }

    private function seedChiPhi()
    {
        // ChiPhiID sẽ tự động tăng
        DB::table('chi_phi')->insert([
            [
                'NhanVienID' => 1,
                'LoaiChiPhi' => 'Nhập hàng',
                'TenChiPhi' => 'Nhập thức ăn Royal Canin',
                'SoTien' => 15000000.00,
                'NgayChiPhi' => Carbon::now()->subDays(30),
                'MoTa' => 'Nhập 100 bao thức ăn Royal Canin các loại',
                'NguoiThucHien' => 'Nguyễn Văn Admin',
                'FileDinhKem' => null,
            ],
            [
                'NhanVienID' => 1,
                'LoaiChiPhi' => 'Tiền lương',
                'TenChiPhi' => 'Lương tháng 10/2025',
                'SoTien' => 25000000.00,
                'NgayChiPhi' => Carbon::now()->subDays(15),
                'MoTa' => 'Lương nhân viên và bác sĩ tháng 10',
                'NguoiThucHien' => 'Nguyễn Văn Admin',
                'FileDinhKem' => null,
            ],
            [
                'NhanVienID' => 1,
                'LoaiChiPhi' => 'Tiện ích',
                'TenChiPhi' => 'Tiền điện nước tháng 10',
                'SoTien' => 3500000.00,
                'NgayChiPhi' => Carbon::now()->subDays(10),
                'MoTa' => 'Hóa đơn điện nước tháng 10/2025',
                'NguoiThucHien' => 'Lê Văn Nhân Viên',
                'FileDinhKem' => null,
            ],
            [
                'NhanVienID' => 1,
                'LoaiChiPhi' => 'Nhập hàng',
                'TenChiPhi' => 'Nhập vaccine',
                'SoTien' => 8500000.00,
                'NgayChiPhi' => Carbon::now()->subDays(25),
                'MoTa' => 'Nhập vaccine phòng bệnh cho chó mèo',
                'NguoiThucHien' => 'Nguyễn Văn Admin',
                'FileDinhKem' => null,
            ],
            [
                'NhanVienID' => 1,
                'LoaiChiPhi' => 'Sửa chữa',
                'TenChiPhi' => 'Sửa chữa điều hòa',
                'SoTien' => 2500000.00,
                'NgayChiPhi' => Carbon::now()->subDays(20),
                'MoTa' => 'Sửa chữa và bảo dưỡng hệ thống điều hòa',
                'NguoiThucHien' => 'Lê Văn Nhân Viên',
                'FileDinhKem' => null,
            ],
            [
                'NhanVienID' => 1,
                'LoaiChiPhi' => 'Nhập hàng',
                'TenChiPhi' => 'Nhập phụ kiện thú cưng',
                'SoTien' => 12000000.00,
                'NgayChiPhi' => Carbon::now()->subDays(18),
                'MoTa' => 'Nhập lồng, bát ăn, đồ chơi các loại',
                'NguoiThucHien' => 'Nguyễn Văn Admin',
                'FileDinhKem' => null,
            ],
            [
                'NhanVienID' => 1,
                'LoaiChiPhi' => 'Marketing',
                'TenChiPhi' => 'Quảng cáo Facebook',
                'SoTien' => 5000000.00,
                'NgayChiPhi' => Carbon::now()->subDays(12),
                'MoTa' => 'Chi phí quảng cáo trên Facebook và Google',
                'NguoiThucHien' => 'Nguyễn Văn Admin',
                'FileDinhKem' => null,
            ],
            [
                'NhanVienID' => 1,
                'LoaiChiPhi' => 'Tiện ích',
                'TenChiPhi' => 'Chi phí internet và điện thoại',
                'SoTien' => 1200000.00,
                'NgayChiPhi' => Carbon::now()->subDays(8),
                'MoTa' => 'Cước internet và điện thoại tháng 10',
                'NguoiThucHien' => 'Lê Văn Nhân Viên',
                'FileDinhKem' => null,
            ],
            [
                'NhanVienID' => 1,
                'LoaiChiPhi' => 'Vệ sinh',
                'TenChiPhi' => 'Dịch vụ vệ sinh cửa hàng',
                'SoTien' => 1500000.00,
                'NgayChiPhi' => Carbon::now()->subDays(5),
                'MoTa' => 'Chi phí vệ sinh và khử trùng cửa hàng',
                'NguoiThucHien' => 'Lê Văn Nhân Viên',
                'FileDinhKem' => null,
            ],
            [
                'NhanVienID' => 1,
                'LoaiChiPhi' => 'Thuê mặt bằng',
                'TenChiPhi' => 'Tiền thuê cửa hàng tháng 10',
                'SoTien' => 20000000.00,
                'NgayChiPhi' => Carbon::now()->subDays(3),
                'MoTa' => 'Tiền thuê mặt bằng cửa hàng tháng 10/2025',
                'NguoiThucHien' => 'Nguyễn Văn Admin',
                'FileDinhKem' => null,
            ],
        ]);
        $this->command->info('✓ ChiPhi seeded');
    }
}
