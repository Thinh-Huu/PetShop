-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 18, 2025 lúc 09:53 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `pet_shop`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `apdungkhuyenmai`
--

CREATE TABLE `apdungkhuyenmai` (
  `ApDungKMID` bigint(20) UNSIGNED NOT NULL,
  `KhuyenMaiID` int(11) NOT NULL,
  `DV_SPID` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `apdungkhuyenmai`
--

INSERT INTO `apdungkhuyenmai` (`ApDungKMID`, `KhuyenMaiID`, `DV_SPID`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 1, 2, NULL, NULL),
(3, 1, 3, NULL, NULL),
(4, 2, 25, NULL, NULL),
(5, 2, 26, NULL, NULL),
(6, 2, 27, NULL, NULL),
(7, 3, 1, NULL, NULL),
(8, 3, 9, NULL, NULL),
(9, 3, 10, NULL, NULL),
(10, 4, 21, NULL, NULL),
(11, 4, 22, NULL, NULL),
(12, 4, 23, NULL, NULL),
(13, 7, 17, NULL, NULL),
(14, 7, 18, NULL, NULL),
(15, 7, 19, NULL, NULL),
(16, 7, 20, NULL, NULL),
(17, 8, 1, NULL, NULL),
(18, 8, 2, NULL, NULL),
(19, 8, 3, NULL, NULL),
(20, 8, 4, NULL, NULL),
(21, 8, 5, NULL, NULL),
(22, 8, 6, NULL, NULL),
(23, 9, 9, NULL, NULL),
(24, 9, 10, NULL, NULL),
(25, 9, 11, NULL, NULL),
(26, 9, 12, NULL, NULL),
(27, 10, 7, NULL, NULL),
(28, 10, 8, NULL, NULL),
(29, 10, 15, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `benh_an`
--

CREATE TABLE `benh_an` (
  `BenhAnID` bigint(20) UNSIGNED NOT NULL,
  `ThuCungID` int(11) NOT NULL,
  `NhanVienID` int(11) DEFAULT NULL,
  `NgayKham` date NOT NULL,
  `TrieuChung` text DEFAULT NULL,
  `ChanDoanSoBo` text DEFAULT NULL,
  `LoiDanBacSi` text DEFAULT NULL,
  `TrangThai` enum('Đang điều trị','Đã khỏi','Cần theo dõi','Tái khám') NOT NULL DEFAULT 'Đang điều trị',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietdonhang`
--

CREATE TABLE `chitietdonhang` (
  `DonHangID` int(11) NOT NULL,
  `DV_SPID` int(11) NOT NULL,
  `SoLuong` int(11) NOT NULL,
  `GiaBan` decimal(10,2) NOT NULL COMMENT 'Giá tại thời điểm đặt hàng',
  `GiamGia` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `chitietdonhang`
--

INSERT INTO `chitietdonhang` (`DonHangID`, `DV_SPID`, `SoLuong`, `GiaBan`, `GiamGia`) VALUES
(1, 1, 2, 450000.00, 0.00),
(1, 2, 2, 25000.00, 0.00),
(1, 9, 1, 150000.00, 0.00),
(1, 11, 1, 85000.00, 0.00),
(2, 3, 1, 380000.00, 0.00),
(2, 4, 2, 95000.00, 0.00),
(2, 6, 1, 75000.00, 0.00),
(3, 7, 1, 520000.00, 0.00),
(3, 10, 1, 320000.00, 0.00),
(3, 15, 1, 120000.00, 50000.00),
(4, 5, 2, 120000.00, 0.00),
(4, 11, 2, 85000.00, 0.00),
(4, 12, 1, 180000.00, 0.00),
(5, 2, 3, 25000.00, 0.00),
(5, 8, 2, 320000.00, 0.00),
(5, 13, 1, 250000.00, 0.00),
(6, 4, 1, 95000.00, 25000.00),
(6, 14, 1, 350000.00, 0.00),
(7, 1, 2, 450000.00, 0.00),
(7, 16, 1, 220000.00, 0.00),
(8, 3, 1, 380000.00, 0.00),
(9, 5, 1, 120000.00, 0.00),
(9, 7, 1, 520000.00, 0.00),
(10, 8, 2, 320000.00, 0.00),
(10, 12, 1, 180000.00, 0.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_phi`
--

CREATE TABLE `chi_phi` (
  `ChiPhiID` bigint(20) UNSIGNED NOT NULL,
  `NhanVienID` int(11) DEFAULT NULL,
  `LoaiChiPhi` varchar(255) NOT NULL,
  `TenChiPhi` varchar(255) NOT NULL,
  `SoTien` decimal(15,2) NOT NULL,
  `NgayChiPhi` date NOT NULL,
  `MoTa` text DEFAULT NULL,
  `NguoiThucHien` varchar(255) DEFAULT NULL,
  `FileDinhKem` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chi_phi`
--

INSERT INTO `chi_phi` (`ChiPhiID`, `NhanVienID`, `LoaiChiPhi`, `TenChiPhi`, `SoTien`, `NgayChiPhi`, `MoTa`, `NguoiThucHien`, `FileDinhKem`, `created_at`, `updated_at`) VALUES
(1, 1, 'Nhập hàng', 'Nhập thức ăn Royal Canin', 150000.00, '2025-10-06', 'Nhập 100 bao thức ăn Royal Canin các loại', 'Nguyễn Văn Admin', NULL, NULL, NULL),
(2, 1, 'Tiền lương', 'Lương tháng 10/2025', 250000.00, '2025-10-21', 'Lương nhân viên và bác sĩ tháng 10', 'Nguyễn Văn Admin', NULL, NULL, NULL),
(3, 1, 'Tiện ích', 'Tiền điện nước tháng 10', 350000.00, '2025-10-26', 'Hóa đơn điện nước tháng 10/2025', 'Lê Văn Nhân Viên', NULL, NULL, NULL),
(4, 1, 'Nhập hàng', 'Nhập vaccine', 850000.00, '2025-10-11', 'Nhập vaccine phòng bệnh cho chó mèo', 'Nguyễn Văn Admin', NULL, NULL, NULL),
(5, 1, 'Sửa chữa', 'Sửa chữa điều hòa', 250000.00, '2025-10-16', 'Sửa chữa và bảo dưỡng hệ thống điều hòa', 'Lê Văn Nhân Viên', NULL, NULL, NULL),
(6, 1, 'Nhập hàng', 'Nhập phụ kiện thú cưng', 1000000.00, '2025-10-18', 'Nhập lồng, bát ăn, đồ chơi các loại', 'Nguyễn Văn Admin', NULL, NULL, NULL),
(7, 1, 'Marketing', 'Quảng cáo Facebook', 500000.00, '2025-10-24', 'Chi phí quảng cáo trên Facebook và Google', 'Nguyễn Văn Admin', NULL, NULL, NULL),
(8, 1, 'Tiện ích', 'Chi phí internet và điện thoại', 120000.00, '2025-10-28', 'Cước internet và điện thoại tháng 10', 'Lê Văn Nhân Viên', NULL, NULL, NULL),
(9, 1, 'Vệ sinh', 'Dịch vụ vệ sinh cửa hàng', 150000.00, '2025-10-31', 'Chi phí vệ sinh và khử trùng cửa hàng', 'Lê Văn Nhân Viên', NULL, NULL, NULL),
(10, 1, 'Thuê mặt bằng', 'Tiền thuê cửa hàng tháng 10', 200000.00, '2025-11-02', 'Tiền thuê mặt bằng cửa hàng tháng 10/2025', 'Nguyễn Văn Admin', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chuan_doan`
--

CREATE TABLE `chuan_doan` (
  `ChuanDoanID` bigint(20) UNSIGNED NOT NULL,
  `BenhAnID` bigint(20) UNSIGNED NOT NULL,
  `TenBenh` varchar(255) NOT NULL,
  `MoTa` text DEFAULT NULL,
  `MucDoNghiemTrong` enum('Nhẹ','Trung bình','Nặng','Nguy kịch') NOT NULL DEFAULT 'Trung bình',
  `NgayChuanDoan` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danhgia`
--

CREATE TABLE `danhgia` (
  `DanhGiaID` int(11) NOT NULL,
  `KhachHangID` int(11) NOT NULL,
  `DV_SPID` int(11) NOT NULL,
  `DonHangID` int(11) NOT NULL,
  `SoSao` int(11) NOT NULL COMMENT '1-5 sao',
  `BinhLuan` text DEFAULT NULL,
  `NgayDanhGia` datetime NOT NULL DEFAULT current_timestamp(),
  `TrangThaiDuyet` int(11) NOT NULL DEFAULT 0 COMMENT '1: Đã duyệt, 0: Chờ duyệt'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `datlich`
--

CREATE TABLE `datlich` (
  `DatLichID` int(11) NOT NULL,
  `KhachHangID` int(11) NOT NULL,
  `ThuCungID` int(11) DEFAULT NULL,
  `DV_SPID` int(11) DEFAULT NULL,
  `NhanVienID` int(11) DEFAULT NULL,
  `ThoiGianHen` datetime NOT NULL,
  `TrangThaiLich` enum('Chờ xác nhận','Đã xác nhận','Hoàn thành','Đã hủy','Khách không đến') NOT NULL DEFAULT 'Chờ xác nhận',
  `LoaiDatLich` varchar(50) NOT NULL,
  `GhiChu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dichvu_sanpham`
--

CREATE TABLE `dichvu_sanpham` (
  `DV_SPID` int(11) NOT NULL,
  `MaDV_SP` varchar(50) NOT NULL,
  `LoaiDV_SPID` int(11) NOT NULL,
  `Ten` varchar(255) NOT NULL,
  `MoTa` text DEFAULT NULL,
  `GiaBan` decimal(15,2) NOT NULL,
  `DonViTinh` varchar(50) DEFAULT 'Cái',
  `LoaiHinh` tinyint(1) NOT NULL COMMENT '1: Dịch vụ, 2: Sản phẩm',
  `HinhAnhURL` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `dichvu_sanpham`
--

INSERT INTO `dichvu_sanpham` (`DV_SPID`, `MaDV_SP`, `LoaiDV_SPID`, `Ten`, `MoTa`, `GiaBan`, `DonViTinh`, `LoaiHinh`, `HinhAnhURL`) VALUES
(1, 'SP001', 2, 'Nội thất nhà Mèo', 'Nội thất nhà Mèo sản phẩm được làm từ chất liệu ván ép bền bỉ, dễ vệ sinh. Với hình dạng gọn gàng và phong cách thiết kế tinh tế, sản phẩm này không chỉ là nơi ở lý tưởng cho mèo mà còn là điểm nhấn trang trí cho không gian sống của bạn. Thiết kế linh hoạt gắn tường không tốn diện tích trong nhà, hợp với những nhà căn hộ chung cư. Nhà gỗ cũng tích hợp nhiều tính năng vui chơi thú vị.', 10000000.00, 'Cái', 2, 'uploads/products/W3MvBbWvM0w5rIxfgKVw8jsB328GhNwdZZ2hsmZ0.jpg'),
(2, 'SP002', 2, 'Nhà Mèo Đẹp Hiện Đại', 'Nhà Mèo Đẹp Hiện Đại, sản phẩm này được thiết kế thông minh với ba tầng riêng biệt, tạo ra không gian rộng rãi cho mèo leo trèo, chơi đùa và nghỉ ngơi. Mỗi tầng đều được trang bị các kệ phẳng và góc nghỉ ngơi thoải mái, giúp mèo tìm thấy những vị trí lý tưởng để thư giãn sau những giờ phút vui chơi mệt mỏi.', 9000000.00, 'Cái', 2, 'uploads/products/6t67DwI6y36vOakBRI7EtvjyC0Ogzm820FPccBbd.jpg'),
(3, 'SP003', 2, 'Áo con vịt thời trang cho chó mèo', 'Sản phẩm có vẻ ngoài nổi bật với hình con vịt đáng yêu. được làm từ vải polyester có khả năng thông thoáng nhất định, dễ vệ sinh, làm sạch. Chiếc áo có nhiều kích cỡ để lựa chọn phù hợp cho vừa với thú cưng nhà bạn.', 35000.00, 'Cái', 2, 'uploads/products/vUCZBCIGoIf2tVG5MLWsWgcD0SQZ0ew605ZHDOn4.jpg'),
(4, 'SP004', 2, 'Áo 2 dây mỏng cho chó mèo', 'Sản phẩm với nhiều mẫu mã đa dạng hình thù đáng yêu cùng màu sắc bắt mắt, nổi bật. Chất liệu vải mềm mại tạo sự thông thoáng, mát mẻ cho thú cưng cùng thiết kế 2 dây năng động dễ vui chơi, chạy nhảy.', 50000.00, 'Cái', 2, 'uploads/products/q2U8WQWsy9XwnPhWoktkLgQHCS7VLuCHCOnfrg4n.png'),
(5, 'SP005', 2, 'Áo ba lỗ họa tiết mùa hè', 'Với thiết kế là áo ba lỗ thì đây là sự lựa chọn tuyệt vời vào những ngày hè cho thú cưng của bạn. Với giá thành rẻ nhưng chất lượng ổn khiến các bé cảm thấy dễ chịu, mát mẻ hơn bởi khả năng thấm hút, co dãn của áo', 60000.00, 'Cái', 2, 'uploads/products/dbvCZe1O7YOwjoeWG2Y5WuekoFjGVYhL3qPZGbFV.jpg'),
(6, 'SP006', 2, 'Áo hình xương cá', 'Áo xương cá được làm từ chất vải len có độ dày dặn, thoải mái tốt cùng thiết kế đơn giản nhưng lại rất bắt mắt là sản phẩm đang nhận nhiều sự quan tâm của những người nuôi thú cưng.', 130000.00, 'Cái', 2, 'uploads/products/LSkora1xRSoNFm6xb9SWE3cJJRLu907PJBtDYsH7.jpg'),
(7, 'SP007', 2, 'Áo cộc tay thỏ carrot', 'Áo cộc tay thỏ carrot được yêu thích bởi thiết kế xinh xắn, đáng yêu, tạo vẻ nổi bật cho thú cưng của bạn mỗi khi ra đường. Với độ co dãn tốt, bé cưng nhà bạn sẽ cảm thấy thoải mái, mát mẻ khi khoác lên chiếc áo này.', 80000.00, 'Cái', 2, 'uploads/products/Qga6CVezjMamCZMDmglhyBXDH6VhqSqWzYEAOxJ7.jpg'),
(8, 'SP008', 2, 'Áo ba lỗ vịt', 'Áo ba lỗ vịt là sản phẩm thời trang đẹp không thể thiếu vào những ngày hè oi nóng dành cho cún cưng hay mèo cưng của bạn. Với chất liệu thoáng mát, có khả năng thấm hút tốt, đem đến cho thú cưng nhà bạn cảm giác thoải mái, mát mẻ khi mặc vào.', 50000.00, 'Cái', 2, 'uploads/products/kvxqnm2wha1061bXPw0nHO7ij70yh8dg1rCLoeZ3.png'),
(9, 'SP009', 2, 'Áo 2 dây mặt gấu Happy', 'Áo 2 dây mặt gấu Happy làm từ chất liệu thoáng mát tạo cảm giác thoải mái cho thú cưng. Sản phẩm giúp tăng tính thời trang cho bé cưng của bạn khi mặc vào', 70000.00, 'Cái', 2, 'uploads/products/tc5SzsM7uZxYaaAHblHkUlH0qvFgnDW1vjjCSRY1.png'),
(10, 'SP010', 2, 'Áo ba lỗ vịt Hipi', 'Áo ba lỗ cho chó tạo cho chúng cảm giác thoải mái, thoáng mát khi mặc. Ngoài ra những chiếc áo đó cũng tạo cho cún hình ảnh đáng yêu, ngộ nghĩnh', 70000.00, 'Cái', 2, 'uploads/products/dMABKARDDFWD6JHasMLfC98JNLKeZe3sekoXq7K1.jpg'),
(11, 'SP011', 1, 'Bánh thưởng cho mèo Temptations', 'Bánh thưởng cho mèo Temptations với 100% dinh dưỡng cho mèo trưởng thành mang nhiều hương vị thơm ngon phù hợp khẩu vị của các boss nhỏ.', 57000.00, 'Cái', 2, 'uploads/products/WGn3z8XWTWFjRE1yARlJvON6wE50mJxqqcvydq5J.jpg'),
(12, 'SP012', 1, 'Hạt Pedigree Puppy vị gà và trứng 400g', 'Thức ăn dạng hạt Pedigree Puppy vị gà sốt trứng đem đến những bữa ăn đầy đủ chất dinh dưỡng, cùng hương vị ngon miệng kích thích các bé ăn uống.', 570000.00, 'Cái', 2, 'uploads/products/ArbovuZuMNWhTtj87bdXZtPDwevpYyUCS8OtuCD5.jpg'),
(13, 'SP013', 1, 'Hạt Cat Line thức ăn cho mèo', 'Thức ăn hạt Cat Line cho mèo nhập khẩu từ Hàn Quốc phù hợp cho mọi lứa tuổi, đem đến những bữa ăn đầy đủ dinh dưỡng và ngon miệng đến cho các boss nhỏ.', 40000.00, 'Cái', 2, 'uploads/products/YblksrgCocqNU2vqIQ2jxXqwFpCassA6qQzf7pW0.jpg'),
(14, 'SP014', 1, 'Thức ăn hạt Hello Cat Tuna 1.2kg', 'Thức ăn hạt Hello Cat Tuna cho mèo với giá trị dinh dưỡng chất lượng sẽ đem lại cho thú cưng đầy đủ dưỡng chất vào mỗi bữa ăn.', 120000.00, 'Cái', 2, 'uploads/products/63eW1TGoIg5J4EACt2gqbUMfxnQpuxPLoQeyI2vl.png'),
(15, 'SP015', 2, 'Chuồng sắt mạ kẽm cho chó mèo', 'Chuồng làm bằng hộp sắt mạ kẽm được tịn dùng bởi sự chắc chắn. Sản phẩm này có độ bền cao, sắt đã được mạ kẽm cũng rất bền lâu bị ăn mòn bởi thời tiết. Có khay vệ sinh và chỗ để bát thức ăn, nước cho thú cưng rất tiện lợi.', 2800000.00, 'Cái', 2, 'uploads/products/htglsQWfDgP5U24XG5XRFeYEjtalUYx8s4eopf70.jpg'),
(16, 'SP016', 2, 'Trụ cào móng cho mèo hộp vuông', 'Trụ cào mèo kèm hộp vuông được tạo dáng với hình dáng hình hộp vuông ở bên dưới. Kết hợp với trụ cào mèo có một chỗ đứng hình tròn trên trụ cào. Bao quanh trụ cào mèo là lớp vải nhung, tạo cảm giác êm ái mềm mại cho mèo yêu. Chiếc hộp bên dưới có một cửa vào hình tai mèo.', 400000.00, 'Cái', 2, 'uploads/products/7oAV1d3DI5sN53BAULCS3zXyhDoDVpfBnLpvkn7B.jpg'),
(17, 'VC001', 3, 'Vaccine 5 bệnh truyền nhiễm cho chó', 'Vaccine 5 bệnh truyền nhiễm cho chó', 250000.00, 'Lọ', 1, 'uploads/products/tRzomfWZg7xtQc6JB5vjccuwPuuEVLqL7XSJqzpv.png'),
(18, 'VC002', 3, 'Vaccine 7 bệnh truyền nhiễm cho chó', 'Vaccine 7 bệnh truyền nhiễm cho chó', 350000.00, 'Lọ', 1, 'uploads/products/yjSe6UatHjDb1YMkp2C79EDna8dX7JMXC1oRxv1f.png'),
(19, 'VC003', 3, 'Vaccine 4 bệnh truyền nhiễm cho mèo', 'Vaccine 4 bệnh truyền nhiễm cho mèo', 250000.00, 'Lọ', 1, 'uploads/products/6JFqfo532qMpXYGmPCRa3UvvC8duPM4ZPydj9pUx.png'),
(20, 'VC004', 3, 'Vaccine 3 bệnh cho mèo', 'Vaccine phòng Calici, Herpes, Panleukopenia', 180000.00, 'Lọ', 1, 'uploads/products/PzjnK3GRLk4UrayiruO3fuIyww0Bm2o8dxkvE5XQ.jpg'),
(21, 'DV001', 4, 'Khám tổng quát', 'Dịch vụ khám sức khỏe tổng quát cho thú cưng', 150000.00, NULL, 1, 'uploads/products/PzjnK3GRLk4UrayiruO3fuIyww0Bm2o8dxkvE5XQ.jpg'),
(22, 'DV002', 4, 'Khám chuyên sâu', 'Khám và tư vấn chuyên sâu, xét nghiệm cơ bản', 350000.00, NULL, 1, 'uploads/products/PzjnK3GRLk4UrayiruO3fuIyww0Bm2o8dxkvE5XQ.jpg'),
(23, 'DV003', 4, 'Siêu âm', 'Dịch vụ siêu âm thai, nội tạng', 500000.00, NULL, 1, 'uploads/products/PzjnK3GRLk4UrayiruO3fuIyww0Bm2o8dxkvE5XQ.jpg'),
(24, 'DV004', 4, 'Xét nghiệm máu', 'Xét nghiệm công thức máu tổng quát', 300000.00, NULL, 1, 'uploads/products/PzjnK3GRLk4UrayiruO3fuIyww0Bm2o8dxkvE5XQ.jpg'),
(25, 'DV005', 5, 'Tắm, Sấy, Vệ sinh tai (1kg -> 3kg)', 'Dành cho thú cưng có cân nặng từ 1kg đến 3kg', 100000.00, NULL, 1, 'uploads/products/vB7Vup2oMxIhbnVx4gfGkTieggmgNdD5QVsDTWBv.jpg'),
(26, 'DV006', 5, 'Tắm, Sấy, Vệ sinh tai (3kg -> 5kg)', 'Dành cho thú cưng có cân nặng từ 3kg đến', 150000.00, NULL, 1, 'uploads/products/gAZHYcvs5590DYdYYk4fPNPk9b595clWVOPFAejP.jpg'),
(27, 'DV007', 5, 'Tắm, Sấy, Vệ sinh tai (5kg -> 7kg)', 'Dành cho thú cưng có cân nặng từ 5kg đến 7kg', 200000.00, NULL, 1, 'uploads/products/1fM8fXMUuhCaXzFDJ6esxNK8ivRw9iY1rlke2otd.jpg'),
(28, 'DV008', 5, 'Tắm, Sấy, Vệ sinh tai (>7kg)', 'Dành cho thú cưng có cân nặng trên 7kg', 300000.00, NULL, 1, 'uploads/products/wTCOv776Vm2d26r8nbEZyL3RCEPMOGMolQ1ag1KU.jpg'),
(29, 'DV009', 5, 'Gói spa cao cấp', 'Tắm cao cấp, massage, spa thư giãn', 450000.00, NULL, 1, 'uploads/products/PzjnK3GRLk4UrayiruO3fuIyww0Bm2o8dxkvE5XQ.jpg');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donhang`
--

CREATE TABLE `donhang` (
  `DonHangID` int(11) NOT NULL,
  `KhachHangID` int(11) NOT NULL,
  `NhanVienXuLyID` int(11) DEFAULT NULL,
  `NgayDat` datetime NOT NULL DEFAULT current_timestamp(),
  `TongTien` decimal(15,2) NOT NULL,
  `TrangThaiDonHang` enum('Chờ xác nhận','Đang xử lý','Đã giao','Hoàn thành','Đã hủy') NOT NULL DEFAULT 'Chờ xác nhận',
  `PhuongThucTT` varchar(50) DEFAULT NULL,
  `DiaChiGiaoHang` varchar(255) DEFAULT NULL,
  `GhiChuKhachHang` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `donhang`
--

INSERT INTO `donhang` (`DonHangID`, `KhachHangID`, `NhanVienXuLyID`, `NgayDat`, `TongTien`, `TrangThaiDonHang`, `PhuongThucTT`, `DiaChiGiaoHang`, `GhiChuKhachHang`) VALUES
(1, 1, 3, '2025-10-06 03:02:36', 1185000.00, 'Hoàn thành', 'Tiền mặt', '10 Đường Nguyễn Huệ, Quận 1, TP.HCM', NULL),
(2, 2, 3, '2025-10-11 03:02:36', 630000.00, 'Hoàn thành', 'Chuyển khoản', '20 Đường Lê Lợi, Quận 3, TP.HCM', 'Giao giờ hành chính'),
(3, 1, 3, '2025-10-16 03:02:36', 910000.00, 'Hoàn thành', 'Tiền mặt', '10 Đường Nguyễn Huệ, Quận 1, TP.HCM', NULL),
(4, 2, 3, '2025-10-21 03:02:36', 520000.00, 'Hoàn thành', 'Chuyển khoản', '20 Đường Lê Lợi, Quận 3, TP.HCM', NULL),
(5, 1, 3, '2025-10-26 03:02:36', 755000.00, 'Hoàn thành', 'Tiền mặt', '10 Đường Nguyễn Huệ, Quận 1, TP.HCM', NULL),
(6, 2, 3, '2025-10-29 03:02:36', 420000.00, 'Đã giao', 'VNPay', '20 Đường Lê Lợi, Quận 3, TP.HCM', NULL),
(7, 1, 3, '2025-10-31 03:02:36', 970000.00, 'Đang xử lý', NULL, '10 Đường Nguyễn Huệ, Quận 1, TP.HCM', 'Gọi trước khi giao'),
(8, 2, 3, '2025-11-02 03:02:36', 380000.00, 'Đang xử lý', NULL, '20 Đường Lê Lợi, Quận 3, TP.HCM', NULL),
(9, 1, 3, '2025-11-03 03:02:36', 645000.00, 'Chờ xác nhận', NULL, '10 Đường Nguyễn Huệ, Quận 1, TP.HCM', NULL),
(10, 2, 3, '2025-11-04 03:02:36', 825000.00, 'Chờ xác nhận', NULL, '20 Đường Lê Lợi, Quận 3, TP.HCM', 'Giao cuối tuần');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `don_thuoc`
--

CREATE TABLE `don_thuoc` (
  `DonThuocID` bigint(20) UNSIGNED NOT NULL,
  `BenhAnID` bigint(20) UNSIGNED NOT NULL,
  `TenThuoc` varchar(255) NOT NULL,
  `LieuLuong` varchar(255) NOT NULL,
  `CachDung` text DEFAULT NULL,
  `SoLuong` int(11) NOT NULL DEFAULT 1,
  `GhiChu` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `giongloaithucung`
--

CREATE TABLE `giongloaithucung` (
  `GiongLoaiID` int(11) NOT NULL,
  `TenGiongLoai` varchar(100) NOT NULL,
  `LoaiThuCung` varchar(50) NOT NULL COMMENT 'VD: Chó, Mèo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `giongloaithucung`
--

INSERT INTO `giongloaithucung` (`GiongLoaiID`, `TenGiongLoai`, `LoaiThuCung`) VALUES
(1, 'Golden Retriever', 'Chó'),
(2, 'Corgi', 'Chó'),
(3, 'Poodle', 'Chó'),
(4, 'Husky', 'Chó'),
(5, 'Chihuahua', 'Chó'),
(6, 'Pug', 'Chó'),
(7, 'Shiba Inu', 'Chó'),
(8, 'Bulldog', 'Chó'),
(9, 'Mèo Ba Tư', 'Mèo'),
(10, 'Mèo Anh lông ngắn', 'Mèo'),
(11, 'Mèo Xiêm', 'Mèo'),
(12, 'Mèo Munchkin', 'Mèo'),
(13, 'Mèo Maine Coon', 'Mèo'),
(14, 'Mèo Bengal', 'Mèo');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hoadon`
--

CREATE TABLE `hoadon` (
  `HoaDonID` int(11) NOT NULL,
  `DonHangID` int(11) NOT NULL,
  `NgayThanhToan` datetime NOT NULL DEFAULT current_timestamp(),
  `SoTienTT` decimal(15,2) NOT NULL,
  `HinhThucTT` varchar(100) NOT NULL COMMENT 'Tiền mặt, VNPay, Momo, Voucher',
  `MaGiaoDichNgoai` varchar(100) DEFAULT NULL COMMENT 'Mã giao dịch từ VNPAY, Momo...',
  `FileHoaDonURL` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `hoadon`
--

INSERT INTO `hoadon` (`HoaDonID`, `DonHangID`, `NgayThanhToan`, `SoTienTT`, `HinhThucTT`, `MaGiaoDichNgoai`, `FileHoaDonURL`) VALUES
(1, 1, '2025-10-06 03:02:36', 1185000.00, 'Tiền mặt', NULL, NULL),
(2, 2, '2025-10-11 03:02:36', 630000.00, 'Chuyển khoản', 'VNP1762311756', NULL),
(3, 3, '2025-10-16 03:02:36', 895000.00, 'Tiền mặt', NULL, NULL),
(4, 4, '2025-10-21 03:02:36', 520000.00, 'Chuyển khoản', 'VNP1762312756', NULL),
(5, 5, '2025-10-26 03:02:36', 755000.00, 'Tiền mặt', NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ket_qua_xet_nghiem`
--

CREATE TABLE `ket_qua_xet_nghiem` (
  `KetQuaXetNghiemID` bigint(20) UNSIGNED NOT NULL,
  `BenhAnID` bigint(20) UNSIGNED NOT NULL,
  `LoaiXetNghiem` varchar(255) NOT NULL,
  `KetQua` text DEFAULT NULL,
  `NgayXetNghiem` date NOT NULL,
  `FileDinhKem` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khachhang`
--

CREATE TABLE `khachhang` (
  `KhachHangID` int(11) NOT NULL,
  `TaiKhoanID` int(11) NOT NULL,
  `HoTen` varchar(100) NOT NULL,
  `DiaChiGiaoHang` varchar(255) DEFAULT NULL,
  `SoDienThoai` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `khachhang`
--

INSERT INTO `khachhang` (`KhachHangID`, `TaiKhoanID`, `HoTen`, `DiaChiGiaoHang`) VALUES
(1, 4, 'Phạm Thị Lan', '10 Đường Nguyễn Huệ, Quận 1, TP.HCM'),
(2, 5, 'Hoàng Văn Nam', '20 Đường Lê Lợi, Quận 3, TP.HCM');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khuyenmai`
--

CREATE TABLE `khuyenmai` (
  `KhuyenMaiID` int(11) NOT NULL,
  `NhanVienID` int(11) DEFAULT NULL,
  `MaKhuyenMai` varchar(50) NOT NULL,
  `TenChuongTrinh` varchar(255) NOT NULL,
  `PhanTramGiamGia` decimal(5,2) NOT NULL,
  `NgayBatDau` datetime NOT NULL,
  `NgayKetThuc` datetime NOT NULL,
  `TrangThai` int(11) NOT NULL DEFAULT 1 COMMENT '0: Tạm dừng, 1: Đang hoạt động, 2: Sắp diễn ra, 3: Đã kết thúc'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `khuyenmai`
--

INSERT INTO `khuyenmai` (`KhuyenMaiID`, `NhanVienID`, `MaKhuyenMai`, `TenChuongTrinh`, `PhanTramGiamGia`, `NgayBatDau`, `NgayKetThuc`, `TrangThai`) VALUES
(1, NULL, 'SUMMER2025', 'Giảm giá mùa hè 2025', 15.00, '2025-10-31 03:02:36', '2025-11-30 03:02:36', 1),
(2, NULL, 'WELCOME50', 'Khách hàng mới', 50.00, '2025-10-05 03:02:36', '2026-10-05 03:02:36', 1),
(3, NULL, 'FREESHIP', 'Miễn phí vận chuyển', 10.00, '2025-10-26 03:02:36', '2025-11-25 03:02:36', 1),
(4, NULL, 'PETCARE20', 'Chăm sóc thú cưng', 20.00, '2025-10-21 03:02:36', '2025-11-20 03:02:36', 1),
(5, NULL, 'BLACKFRIDAY', 'Black Friday 2025', 30.00, '2025-09-05 03:02:36', '2025-10-05 03:02:36', 0),
(6, NULL, 'NEWYEAR', 'Năm mới vui vẻ', 25.00, '2025-12-05 03:02:36', '2026-01-05 03:02:36', 1),
(7, NULL, 'VACCINE10', 'Khuyến mãi vaccine', 10.00, '2025-10-16 03:02:36', '2026-02-05 03:02:36', 1),
(8, NULL, 'FOOD15', 'Giảm giá thức ăn', 15.00, '2025-10-29 03:02:36', '2025-11-28 03:02:36', 1),
(9, NULL, 'ACCESSORY', 'Khuyến mãi phụ kiện', 12.00, '2025-11-02 03:02:36', '2025-12-02 03:02:36', 1),
(10, NULL, 'FLASH50', 'Flash sale 50%', 50.00, '2025-11-05 03:02:36', '2025-11-08 03:02:36', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lichtiemphong`
--

CREATE TABLE `lichtiemphong` (
  `LichTiemID` int(11) NOT NULL,
  `ThuCungID` int(11) NOT NULL,
  `VacXinID` int(11) NOT NULL,
  `NgayTiemDuKien` date NOT NULL,
  `NgayTiemThucTe` date DEFAULT NULL,
  `TrangThai` varchar(50) NOT NULL DEFAULT 'Chưa tiêm' COMMENT 'Chưa tiêm, Đã tiêm, Đã hủy',
  `GhiChu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lichtiemphong`
--

INSERT INTO `lichtiemphong` (`LichTiemID`, `ThuCungID`, `VacXinID`, `NgayTiemDuKien`, `NgayTiemThucTe`, `TrangThai`, `GhiChu`) VALUES
(1, 1, 1, '2025-10-27', NULL, 'Đã hủy', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_tai_kham`
--

CREATE TABLE `lich_tai_kham` (
  `LichTaiKhamID` bigint(20) UNSIGNED NOT NULL,
  `BenhAnID` bigint(20) UNSIGNED NOT NULL,
  `NgayHen` datetime NOT NULL,
  `LyDoTaiKham` text DEFAULT NULL,
  `TrangThai` enum('Chờ xác nhận','Đã xác nhận','Hoàn thành','Đã hủy') NOT NULL DEFAULT 'Chờ xác nhận',
  `GhiChu` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loaidichvu`
--

CREATE TABLE `loaidichvu` (
  `LoaiDV_SPID` int(11) NOT NULL,
  `TenLoai` varchar(100) NOT NULL,
  `MoTa` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `loaidichvu`
--

INSERT INTO `loaidichvu` (`LoaiDV_SPID`, `TenLoai`, `MoTa`) VALUES
(1, 'Thức ăn', 'Thức ăn cho thú cưng'),
(2, 'Phụ kiện', 'Phụ kiện chăm sóc thú cưng'),
(3, 'Dịch vụ tiêm vaccine', 'Vaccine phòng bệnh'),
(4, 'Dịch vụ khám', 'Dịch vụ khám bệnh cho thú cưng'),
(5, 'Dịch vụ spa', 'Tắm rửa, cắt tỉa lông');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2025_10_10_154244_create_personal_access_tokens_table', 1),
(4, '0001_01_01_000000_create_users_table', 2),
(5, '2025_10_24_150749_change_vaccination_schedule_to_per_pet', 3),
(6, '2025_10_19_095415_create_benh_an_table', 4),
(7, '2025_10_19_095429_create_chuan_doan_table', 4),
(8, '2025_10_19_095440_create_don_thuoc_table', 4),
(9, '2025_10_19_095510_create_ket_qua_xet_nghiem_table', 4),
(10, '2025_10_19_095822_create_lich_tai_kham_table', 4),
(11, '2025_10_19_102655_create_chi_phi_table', 4),
(12, '2025_10_19_111340_add_nhanvien_to_khuyenmai_table', 4),
(13, '2025_10_24_134832_add_ghi_chu_to_datlich_table', 5),
(14, '2025_10_24_135149_remove_donhangid_from_datlich_table', 5),
(15, '2025_10_24_140609_change_trangthai_loaidatlich_to_string_in_datlich_table', 5),
(16, '2025_10_19_111423_create_ap_dung_khuyen_mai_table', 6),
(17, '2025_10_28_010455_add_avatar_to_thucung_table', 7),
(18, '2025_11_18_000000_add_dv_spid_to_datlich_table', 8),
(19, '2025_11_28_000000_create_contact_messages_table', 9),
(20, '2025_11_29_131523_add_remember_token_to_taikhoan_table', 10);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhanvien`
--

CREATE TABLE `nhanvien` (
  `NhanVienID` int(11) NOT NULL,
  `TaiKhoanID` int(11) NOT NULL,
  `HoTen` varchar(100) NOT NULL,
  `DiaChi` varchar(255) DEFAULT NULL,
  `NgaySinh` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `nhanvien`
--

INSERT INTO `nhanvien` (`NhanVienID`, `TaiKhoanID`, `HoTen`, `DiaChi`, `NgaySinh`) VALUES
(1, 1, 'Nguyễn Văn Admin', '123 Đường ABC, Quận 1, TP.HCM', '1990-01-01'),
(2, 2, 'Trần Thị Bác Sĩ', '456 Đường DEF, Quận 2, TP.HCM', '1985-05-15'),
(3, 3, 'Lê Văn Nhân Viên', '789 Đường GHI, Quận 3, TP.HCM', '1995-10-20');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(4, 'App\\Models\\TaiKhoan', 1, 'api-token', '9ee1927188b6e62f52dc11c0c9612ef0168141badb18b423fe6e5fd69aec613a', '[\"*\"]', NULL, NULL, '2025-10-11 08:43:07', '2025-10-11 08:43:07'),
(5, 'App\\Models\\TaiKhoan', 1, 'api-token', '15e6e2b4f03eff7af8e42217f6b25bdf0a25f0ef28292384f1dae543c20d7e9c', '[\"*\"]', NULL, NULL, '2025-10-11 08:44:07', '2025-10-11 08:44:07'),
(6, 'App\\Models\\TaiKhoan', 1, 'api-token', '4a01840bf5ce2ae896446b60f7f9a7f6df840717fc9ab732ad15ff85723057af', '[\"*\"]', NULL, NULL, '2025-10-11 08:46:07', '2025-10-11 08:46:07'),
(7, 'App\\Models\\TaiKhoan', 1, 'api-token', 'c1198db63f947a0235fb1a6da6c419ad7e5566ce93360828816ac7d6062f5aa4', '[\"*\"]', NULL, NULL, '2025-10-11 08:48:48', '2025-10-11 08:48:48'),
(8, 'App\\Models\\TaiKhoan', 1, 'api-token', 'bc8826bed06379ef9479d12f4a7f2f68c05efa236814c18e867af9b53e497be6', '[\"*\"]', NULL, NULL, '2025-10-11 08:48:55', '2025-10-11 08:48:55'),
(9, 'App\\Models\\TaiKhoan', 1, 'api-token', '72642e96e9a8b0a7dedd26b2954b3a2de9baa8e3b72d10a9c76bff94ac33d3b5', '[\"*\"]', NULL, NULL, '2025-10-11 08:53:42', '2025-10-11 08:53:42'),
(10, 'App\\Models\\TaiKhoan', 1, 'api-token', '6965a854a70e78038c12970564a21a80bf5ba2b5f7ea74b0854984b27cfa7d63', '[\"*\"]', NULL, NULL, '2025-10-11 08:53:52', '2025-10-11 08:53:52'),
(11, 'App\\Models\\TaiKhoan', 1, 'api-token', '7cde54ec8cc2897dac0ae85a67d793568e1e37ef0d7e5f53a2b14fdd17b69162', '[\"*\"]', NULL, NULL, '2025-10-11 08:55:53', '2025-10-11 08:55:53'),
(12, 'App\\Models\\TaiKhoan', 1, 'api-token', 'b63e8faa9e9e15e8f35428825778d68d11072e599409c4c12e881d79393c8180', '[\"*\"]', NULL, NULL, '2025-10-11 08:56:23', '2025-10-11 08:56:23'),
(14, 'App\\Models\\TaiKhoan', 1, 'api-token', '6c4eec1121e79c18d2df8d2e9a46bcd04387b8010a6abf248caf959974e73aeb', '[\"*\"]', NULL, NULL, '2025-10-11 08:57:27', '2025-10-11 08:57:27'),
(20, 'App\\Models\\TaiKhoan', 1, 'api-token', '23eae0221b2c5ab577b9f414f099028c3bb1c87a1add637299df28b9587da11c', '[\"*\"]', '2025-10-11 09:29:22', NULL, '2025-10-11 09:25:30', '2025-10-11 09:29:22'),
(21, 'App\\Models\\TaiKhoan', 1, 'api-token', 'a8596d0a69089ea900113c720cad6755100942c6db937f04ba206828eb5cd6a6', '[\"*\"]', '2025-10-11 09:33:20', NULL, '2025-10-11 09:32:33', '2025-10-11 09:33:20'),
(22, 'App\\Models\\TaiKhoan', 1, 'api-token', 'af5ab95aeb514ed1d148027a76e83c8d8de3f89b8df20139d2c82c32191fd9da', '[\"*\"]', '2025-10-11 09:36:27', NULL, '2025-10-11 09:36:24', '2025-10-11 09:36:27'),
(23, 'App\\Models\\TaiKhoan', 1, 'api-token', '27ca8bee85a04ae56f560cb7edd66b8f73da7175b6fda7824b6aec00bf5f6340', '[\"*\"]', '2025-10-11 09:37:52', NULL, '2025-10-11 09:37:50', '2025-10-11 09:37:52'),
(24, 'App\\Models\\TaiKhoan', 1, 'api-token', '3830376941a5a00a277614ec3b5a7cfad6e5a25477c2aa81cecce0ff988b0a42', '[\"*\"]', '2025-10-11 09:40:20', NULL, '2025-10-11 09:39:28', '2025-10-11 09:40:20'),
(25, 'App\\Models\\TaiKhoan', 1, 'api-token', '33284e8c585ab2d91da614b56e79313178cf1e8010d11ab7b5dbbc91dc69540c', '[\"*\"]', '2025-10-11 09:40:48', NULL, '2025-10-11 09:40:46', '2025-10-11 09:40:48'),
(26, 'App\\Models\\TaiKhoan', 1, 'api-token', '4eadbea9137dde4fc0d49898ec04a790cb0a71e18577de0ecb67787cce28e814', '[\"*\"]', '2025-10-11 09:44:03', NULL, '2025-10-11 09:44:01', '2025-10-11 09:44:03'),
(27, 'App\\Models\\TaiKhoan', 1, 'api-token', 'e7aea77195a45cb6a84c425702a846d451556722a088aecbe578f2ec24515837', '[\"*\"]', NULL, NULL, '2025-10-11 09:46:52', '2025-10-11 09:46:52'),
(28, 'App\\Models\\TaiKhoan', 1, 'api-token', 'b98d17be11a0ba8752f6644cdfa7fecbaaf10a5ed501933cc205a3c8c5841062', '[\"*\"]', '2025-10-11 09:48:28', NULL, '2025-10-11 09:48:25', '2025-10-11 09:48:28'),
(32, 'App\\Models\\TaiKhoan', 1, 'api-token', '6591ff9e49104a39326676d3bf9c8c473d583b193020106041a8f2745496b5b8', '[\"*\"]', '2025-10-12 01:02:00', NULL, '2025-10-12 01:01:32', '2025-10-12 01:02:00'),
(33, 'App\\Models\\TaiKhoan', 1, 'api-token', '156de453f657a950ccf6138ba34b65ac254ea38232db487be51622af5cefbaf9', '[\"*\"]', '2025-10-12 01:02:46', NULL, '2025-10-12 01:02:45', '2025-10-12 01:02:46'),
(35, 'App\\Models\\TaiKhoan', 1, 'api-token', 'dd9e4ec41218228c6c9695dad0d662e6b8a0b1d68ebb67bb605fd827c6e4eb06', '[\"*\"]', '2025-10-12 03:51:21', NULL, '2025-10-12 01:13:37', '2025-10-12 03:51:21'),
(36, 'App\\Models\\TaiKhoan', 1, 'api-token', 'e4df3bfe5eca06d578b2bcdfc85afeb206d91cccfcef94b68f9e950ebeac5ac6', '[\"*\"]', '2025-10-12 03:51:44', NULL, '2025-10-12 03:51:38', '2025-10-12 03:51:44'),
(37, 'App\\Models\\TaiKhoan', 1, 'api-token', '61e3a026b8c9322accd098757f8f22f511893bd173165c95a91604e2f038ff10', '[\"*\"]', '2025-10-12 04:02:07', NULL, '2025-10-12 03:55:42', '2025-10-12 04:02:07'),
(38, 'App\\Models\\TaiKhoan', 4, 'api-token', 'd2cc1498fd0a79dde56f80160953e22cda1e58bf099c2cfb8047c326a3ca88e8', '[\"*\"]', '2025-10-12 04:09:19', NULL, '2025-10-12 04:09:09', '2025-10-12 04:09:19'),
(39, 'App\\Models\\TaiKhoan', 4, 'api-token', '8ed5abc4cdb0728adf74dcf1b72f3f6d21bbafb6fa96b4cc03c17eadad209e5e', '[\"*\"]', '2025-10-12 04:27:50', NULL, '2025-10-12 04:10:06', '2025-10-12 04:27:50'),
(40, 'App\\Models\\TaiKhoan', 1, 'api-token', '535bb447c055f6bd1fc7161059e31ab6b1f99d07b5ffe6b0dd5552276e3b59b5', '[\"*\"]', '2025-10-12 04:47:13', NULL, '2025-10-12 04:46:50', '2025-10-12 04:47:13'),
(41, 'App\\Models\\TaiKhoan', 4, 'api-token', '514ac3df780109b9a4021aa60042c4202face38839a493bf4a175c79b995df80', '[\"*\"]', NULL, NULL, '2025-10-12 05:13:21', '2025-10-12 05:13:21'),
(42, 'App\\Models\\TaiKhoan', 4, 'admin-ui', 'f0d8cfc8f2dcf63f0737e9ffd1284c8ea276eb472e10329d030f08355a7f6692', '[\"*\"]', NULL, NULL, '2025-10-12 05:13:24', '2025-10-12 05:13:24'),
(43, 'App\\Models\\TaiKhoan', 4, 'admin-ui', 'd3dc2bb5fa541ccc6da14bd04eb752342ba1cbe3130dbdffd5b900f9772ecda7', '[\"*\"]', NULL, NULL, '2025-10-12 05:14:36', '2025-10-12 05:14:36'),
(44, 'App\\Models\\TaiKhoan', 4, 'admin-ui', '1a53c922011efabedd3f651c91097466d2e9539e8ef710ebacdad338366f10f2', '[\"*\"]', NULL, NULL, '2025-10-12 05:16:24', '2025-10-12 05:16:24'),
(45, 'App\\Models\\TaiKhoan', 4, 'admin-ui', 'c74a1287ad9a1f62d626d1ad0791f3799540e70f3caba34b67beaa93868e7b84', '[\"*\"]', NULL, NULL, '2025-10-12 05:16:39', '2025-10-12 05:16:39'),
(46, 'App\\Models\\TaiKhoan', 4, 'api-token', 'e6c05ad3651c0e54e1a0f75154547596fd94f562ef405f3f17f9b296e5da521f', '[\"*\"]', '2025-10-12 05:39:39', NULL, '2025-10-12 05:16:58', '2025-10-12 05:39:39'),
(47, 'App\\Models\\TaiKhoan', 4, 'admin-ui', '76a0abe20f7139dcb5b156eba19b674fec374d0de35b921e24a7b5e5badd8b84', '[\"*\"]', '2025-10-12 05:17:57', NULL, '2025-10-12 05:16:59', '2025-10-12 05:17:57'),
(48, 'App\\Models\\TaiKhoan', 4, 'admin-ui', '213d79f33b9e28087db9a336cf6456a194905ae6519cf00e8132ed1fe120d532', '[\"*\"]', '2025-10-12 05:18:17', NULL, '2025-10-12 05:18:13', '2025-10-12 05:18:17'),
(49, 'App\\Models\\TaiKhoan', 4, 'admin-ui', 'ae19ad050404413331d076eea7b242104db155f072072a80d55aa3608be50da7', '[\"*\"]', NULL, NULL, '2025-10-12 05:27:45', '2025-10-12 05:27:45'),
(50, 'App\\Models\\TaiKhoan', 4, 'api-token', 'bddac9ff2578411db153582d66ece4382c7d1db34e7ac638e882cc5169b8b812', '[\"*\"]', '2025-10-12 05:42:05', NULL, '2025-10-12 05:41:03', '2025-10-12 05:42:05'),
(51, 'App\\Models\\TaiKhoan', 1, 'api-token', '6a14ba9026fb415954b5cd6f5f195fbb46b356cbbf6b0bd4ae858215d5a0e36f', '[\"*\"]', '2025-10-12 05:54:54', NULL, '2025-10-12 05:43:02', '2025-10-12 05:54:54'),
(52, 'App\\Models\\TaiKhoan', 4, 'api-token', 'bff8fafaef04d2cbbdb9a18fd0f2758c07997ed131bc68446540e185b0aee52b', '[\"*\"]', NULL, NULL, '2025-10-12 05:55:09', '2025-10-12 05:55:09'),
(54, 'App\\Models\\TaiKhoan', 1, 'api-token', 'c5060f09e12c7f7ff64e658372294c55614c8042a3f704f1216fd1c090d256f2', '[\"*\"]', '2025-10-12 07:11:11', NULL, '2025-10-12 07:09:24', '2025-10-12 07:11:11');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phanquyen`
--

CREATE TABLE `phanquyen` (
  `TaiKhoanID` int(11) NOT NULL,
  `VaiTroID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `phanquyen`
--

INSERT INTO `phanquyen` (`TaiKhoanID`, `VaiTroID`) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 4);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('BZouqJcEVEOy5mBAtOhV70w8qaK5mXWnZ4DPR9u9', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiQ0Z4QkRtM3hQZHBxbEpRTlRaYVN0OE9yMWd5ZEU1bXphRGJjZWZIdiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1760255107),
('kemIZ4kkHqy2QrjoROuig7JZ3tjQ2MpIxdrubZFR', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiVm15cU04ald2ZVl5TFJTZHNYekVBaThJZlcyV29NbDN5dG02c1ZDSiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6MjY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wZXRzIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1760201839),
('VNDYRwZBr4bnp5hg0gdkO69dhtQ8egkzB80Jb6jI', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiUHR0WnZ4cFpZUkVkdWpvaG44eVN0MHd6MlNialVhc2xJS1I0QW5OYSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyNjoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL3BldHMiO319', 1760255798);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `taikhoan`
--

CREATE TABLE `taikhoan` (
  `TaiKhoanID` int(11) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `MatKhauHash` varchar(255) NOT NULL,
  `SoDienThoai` varchar(20) DEFAULT NULL,
  `TrangThai` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1: Hoạt động, 0: Khóa',
  `NgayTao` datetime NOT NULL DEFAULT current_timestamp(),
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `taikhoan`
--

INSERT INTO `taikhoan` (`TaiKhoanID`, `Email`, `MatKhauHash`, `SoDienThoai`, `TrangThai`, `NgayTao`, `email_verified_at`) VALUES
(1, 'admin@petshop.com', '$2y$12$Vi7XcvAB8GCYVFIm8fNpMunhX7JUxPt..0fm8BbkWLAKAqS8gyJq.', '0901234567', 1, '2025-11-05 03:02:35', NULL),
(2, 'bacsi1@petshop.com', '$2y$12$ggllG13lF3wY54xJ6lTHv.Fn2C5aO7hSe3ZdE0pimg3pBZa2Uhyq.', '0901234568', 1, '2025-11-05 03:02:35', NULL),
(3, 'nhanvien1@petshop.com', '$2y$12$qfBX58rdTVNuwi5RWKPIZ.VhM/izNPpItBgU/7OXC1ZklrRcKODp6', '0901234569', 1, '2025-11-05 03:02:35', NULL),
(4, 'khach1@gmail.com', '$2y$12$hqDxBOXRkpLa6Z1a4P/wgOwyMkeltM7RGY8PxklUWZqohkGbS0L1q', '0987654321', 1, '2025-05-05 03:02:36', NULL),
(5, 'khach2@gmail.com', '$2y$12$YGlANRbdZTwlv0lsLhQPheoxTEBOL4.My1YIQxgNqZX/kF6Tg4bwm', '0987654322', 1, '2025-08-05 03:02:36', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thucung`
--

CREATE TABLE `thucung` (
  `ThuCungID` int(11) NOT NULL,
  `KhachHangID` int(11) NOT NULL,
  `GiongLoaiID` int(11) NOT NULL,
  `TenThuCung` varchar(100) NOT NULL,
  `NgaySinh` date DEFAULT NULL,
  `GioiTinh` varchar(10) DEFAULT NULL,
  `MauLong` varchar(50) DEFAULT NULL,
  `CanNang` float DEFAULT NULL,
  `GhiChu` text DEFAULT NULL,
  `AnhDaiDienURL` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `thucung`
--

INSERT INTO `thucung` (`ThuCungID`, `KhachHangID`, `GiongLoaiID`, `TenThuCung`, `NgaySinh`, `GioiTinh`, `MauLong`, `CanNang`, `GhiChu`, `AnhDaiDienURL`) VALUES
(1, 1, 1, 'Lucky', '2021-05-15', 'Đực', 'Vàng', 4, 'Chó khỏe mạnh, năng động', NULL),
(2, 1, 10, 'Miu', '2022-03-20', 'Cái', 'Xám xanh', 3.5, 'Mèo hiền lành', NULL),
(3, 2, 2, 'Max', '2020-11-10', 'Đực', 'Nâu trắng', 5, 'Chó rất thích chơi', NULL),
(4, 2, 11, 'Luna', '2023-01-05', 'Cái', 'Trắng kem', 3, 'Mèo thích vận động', NULL),
(5, 1, 3, 'Bella', '2022-07-20', 'Cái', 'Trắng', 3, 'Chó rất thông minh', NULL),
(6, 2, 4, 'Snow', '2021-12-15', 'Đực', 'Xám trắng', 3, 'Chó năng lượng cao', NULL),
(7, 1, 9, 'Mimi', '2020-08-30', 'Cái', 'Cam', 4.5, 'Mèo ít vận động, thích ngủ', NULL),
(8, 2, 5, 'Tiny', '2023-04-10', 'Cái', 'Nâu', 2.8, 'Chó nhỏ, dễ thương', NULL),
(9, 1, 12, 'Mochi', '2022-11-25', 'Đực', 'Trắng đen', 3, 'Mèo chân ngắn đáng yêu', NULL),
(10, 2, 7, 'Hachi', '2021-09-18', 'Đực', 'Vàng đỏ', 4, 'Chó trung thành, độc lập', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tonkho`
--

CREATE TABLE `tonkho` (
  `DV_SPID` int(11) NOT NULL,
  `SoLuongTon` int(11) NOT NULL DEFAULT 0,
  `ViTri` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tonkho`
--

INSERT INTO `tonkho` (`DV_SPID`, `SoLuongTon`, `ViTri`) VALUES
(1, 50, 'Kệ A1'),
(2, 200, 'Kệ A2'),
(3, 30, 'Kệ A3'),
(4, 80, 'Kệ A4'),
(5, 45, 'Kệ A5'),
(6, 65, 'Kệ A6'),
(7, 25, 'Kệ A7'),
(8, 40, 'Kệ A8'),
(9, 35, 'Kệ B1'),
(10, 15, 'Kệ B2'),
(11, 60, 'Kệ B3'),
(12, 28, 'Kệ B4'),
(13, 22, 'Kệ B5'),
(14, 18, 'Kệ B6'),
(15, 55, 'Kệ B7'),
(16, 30, 'Kệ B8'),
(17, 25, 'Tủ lạnh C1'),
(18, 35, 'Tủ lạnh C2'),
(19, 20, 'Tủ lạnh C3'),
(20, 30, 'Tủ lạnh C4'),
(25, 0, NULL),
(26, 0, NULL),
(27, 0, NULL),
(28, 0, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vacxin`
--

CREATE TABLE `vacxin` (
  `VacXinID` int(11) NOT NULL,
  `DV_SPID` int(11) NOT NULL,
  `NuocSanXuat` varchar(100) DEFAULT NULL,
  `ThoiHanSuDung` date DEFAULT NULL,
  `NgaySanXuat` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `vacxin`
--

INSERT INTO `vacxin` (`VacXinID`, `DV_SPID`, `NuocSanXuat`, `ThoiHanSuDung`, `NgaySanXuat`) VALUES
(1, 17, 'Belgium', '2027-05-05', '2025-05-05'),
(2, 18, 'Argentina', '2027-08-05', '2025-08-05'),
(3, 19, 'Belarus', '2027-02-05', '2025-02-05'),
(4, 20, 'Nhật Bản', '2026-11-05', '2024-11-05');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vaitro`
--

CREATE TABLE `vaitro` (
  `VaiTroID` int(11) NOT NULL,
  `TenVaiTro` varchar(50) NOT NULL,
  `MoTa` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `vaitro`
--

INSERT INTO `vaitro` (`VaiTroID`, `TenVaiTro`, `MoTa`) VALUES
(1, 'Admin', 'Quản trị viên hệ thống'),
(2, 'Bác sĩ', 'Bác sĩ thú y'),
(3, 'Nhân viên', 'Nhân viên bán hàng'),
(4, 'Khách hàng', 'Khách hàng');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `apdungkhuyenmai`
--
ALTER TABLE `apdungkhuyenmai`
  ADD PRIMARY KEY (`ApDungKMID`),
  ADD UNIQUE KEY `apdungkhuyenmai_khuyenmaiid_dv_spid_unique` (`KhuyenMaiID`,`DV_SPID`),
  ADD KEY `apdungkhuyenmai_dv_spid_foreign` (`DV_SPID`);

--
-- Chỉ mục cho bảng `benh_an`
--
ALTER TABLE `benh_an`
  ADD PRIMARY KEY (`BenhAnID`),
  ADD KEY `benh_an_thucungid_foreign` (`ThuCungID`),
  ADD KEY `benh_an_nhanvienid_foreign` (`NhanVienID`);

--
-- Chỉ mục cho bảng `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Chỉ mục cho bảng `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Chỉ mục cho bảng `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_messages_is_read_created_at_index` (`is_read`,`created_at`),
  ADD KEY `contact_messages_email_index` (`email`);

--
-- Chỉ mục cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD PRIMARY KEY (`DonHangID`,`DV_SPID`),
  ADD KEY `DV_SPID` (`DV_SPID`);

--
-- Chỉ mục cho bảng `chi_phi`
--
ALTER TABLE `chi_phi`
  ADD PRIMARY KEY (`ChiPhiID`),
  ADD KEY `chi_phi_nhanvienid_foreign` (`NhanVienID`);

--
-- Chỉ mục cho bảng `chuan_doan`
--
ALTER TABLE `chuan_doan`
  ADD PRIMARY KEY (`ChuanDoanID`),
  ADD KEY `chuan_doan_benhanid_foreign` (`BenhAnID`);

--
-- Chỉ mục cho bảng `danhgia`
--
ALTER TABLE `danhgia`
  ADD PRIMARY KEY (`DanhGiaID`),
  ADD KEY `KhachHangID` (`KhachHangID`),
  ADD KEY `DV_SPID` (`DV_SPID`),
  ADD KEY `DonHangID` (`DonHangID`);

--
-- Chỉ mục cho bảng `datlich`
--
ALTER TABLE `datlich`
  ADD PRIMARY KEY (`DatLichID`),
  ADD KEY `KhachHangID` (`KhachHangID`),
  ADD KEY `ThuCungID` (`ThuCungID`),
  ADD KEY `datlich_dv_spid_foreign` (`DV_SPID`),
  ADD KEY `datlich_nhanvienid_foreign` (`NhanVienID`);

--
-- Chỉ mục cho bảng `dichvu_sanpham`
--
ALTER TABLE `dichvu_sanpham`
  ADD PRIMARY KEY (`DV_SPID`),
  ADD UNIQUE KEY `MaDV_SP` (`MaDV_SP`),
  ADD KEY `LoaiDV_SPID` (`LoaiDV_SPID`);

--
-- Chỉ mục cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`DonHangID`),
  ADD KEY `KhachHangID` (`KhachHangID`),
  ADD KEY `NhanVienXuLyID` (`NhanVienXuLyID`);

--
-- Chỉ mục cho bảng `don_thuoc`
--
ALTER TABLE `don_thuoc`
  ADD PRIMARY KEY (`DonThuocID`),
  ADD KEY `don_thuoc_benhanid_foreign` (`BenhAnID`);

--
-- Chỉ mục cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Chỉ mục cho bảng `giongloaithucung`
--
ALTER TABLE `giongloaithucung`
  ADD PRIMARY KEY (`GiongLoaiID`);

--
-- Chỉ mục cho bảng `hoadon`
--
ALTER TABLE `hoadon`
  ADD PRIMARY KEY (`HoaDonID`),
  ADD UNIQUE KEY `hoadon_donhang_unique` (`DonHangID`);

--
-- Chỉ mục cho bảng `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Chỉ mục cho bảng `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `ket_qua_xet_nghiem`
--
ALTER TABLE `ket_qua_xet_nghiem`
  ADD PRIMARY KEY (`KetQuaXetNghiemID`),
  ADD KEY `ket_qua_xet_nghiem_benhanid_foreign` (`BenhAnID`);

--
-- Chỉ mục cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`KhachHangID`),
  ADD UNIQUE KEY `TaiKhoanID` (`TaiKhoanID`);

--
-- Chỉ mục cho bảng `khuyenmai`
--
ALTER TABLE `khuyenmai`
  ADD PRIMARY KEY (`KhuyenMaiID`),
  ADD UNIQUE KEY `MaKhuyenMai` (`MaKhuyenMai`),
  ADD KEY `khuyenmai_nhanvienid_foreign` (`NhanVienID`);

--
-- Chỉ mục cho bảng `lichtiemphong`
--
ALTER TABLE `lichtiemphong`
  ADD PRIMARY KEY (`LichTiemID`),
  ADD KEY `lichtiemphong_thucungid_index` (`ThuCungID`),
  ADD KEY `lichtiemphong_vacxinid_index` (`VacXinID`);

--
-- Chỉ mục cho bảng `lich_tai_kham`
--
ALTER TABLE `lich_tai_kham`
  ADD PRIMARY KEY (`LichTaiKhamID`),
  ADD KEY `lich_tai_kham_benhanid_foreign` (`BenhAnID`);

--
-- Chỉ mục cho bảng `loaidichvu`
--
ALTER TABLE `loaidichvu`
  ADD PRIMARY KEY (`LoaiDV_SPID`),
  ADD UNIQUE KEY `TenLoai` (`TenLoai`);

--
-- Chỉ mục cho bảng `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `nhanvien`
--
ALTER TABLE `nhanvien`
  ADD PRIMARY KEY (`NhanVienID`),
  ADD UNIQUE KEY `TaiKhoanID` (`TaiKhoanID`);

--
-- Chỉ mục cho bảng `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Chỉ mục cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Chỉ mục cho bảng `phanquyen`
--
ALTER TABLE `phanquyen`
  ADD PRIMARY KEY (`TaiKhoanID`,`VaiTroID`),
  ADD KEY `VaiTroID` (`VaiTroID`);

--
-- Chỉ mục cho bảng `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Chỉ mục cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  ADD PRIMARY KEY (`TaiKhoanID`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD UNIQUE KEY `SoDienThoai` (`SoDienThoai`);

--
-- Chỉ mục cho bảng `thucung`
--
ALTER TABLE `thucung`
  ADD PRIMARY KEY (`ThuCungID`),
  ADD KEY `KhachHangID` (`KhachHangID`),
  ADD KEY `GiongLoaiID` (`GiongLoaiID`);

--
-- Chỉ mục cho bảng `tonkho`
--
ALTER TABLE `tonkho`
  ADD PRIMARY KEY (`DV_SPID`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Chỉ mục cho bảng `vacxin`
--
ALTER TABLE `vacxin`
  ADD PRIMARY KEY (`VacXinID`),
  ADD UNIQUE KEY `DV_SPID` (`DV_SPID`);

--
-- Chỉ mục cho bảng `vaitro`
--
ALTER TABLE `vaitro`
  ADD PRIMARY KEY (`VaiTroID`),
  ADD UNIQUE KEY `TenVaiTro` (`TenVaiTro`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `apdungkhuyenmai`
--
ALTER TABLE `apdungkhuyenmai`
  MODIFY `ApDungKMID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT cho bảng `benh_an`
--
ALTER TABLE `benh_an`
  MODIFY `BenhAnID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `chi_phi`
--
ALTER TABLE `chi_phi`
  MODIFY `ChiPhiID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `chuan_doan`
--
ALTER TABLE `chuan_doan`
  MODIFY `ChuanDoanID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `danhgia`
--
ALTER TABLE `danhgia`
  MODIFY `DanhGiaID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `datlich`
--
ALTER TABLE `datlich`
  MODIFY `DatLichID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `dichvu_sanpham`
--
ALTER TABLE `dichvu_sanpham`
  MODIFY `DV_SPID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT cho bảng `donhang`
--
ALTER TABLE `donhang`
  MODIFY `DonHangID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `don_thuoc`
--
ALTER TABLE `don_thuoc`
  MODIFY `DonThuocID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `giongloaithucung`
--
ALTER TABLE `giongloaithucung`
  MODIFY `GiongLoaiID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT cho bảng `hoadon`
--
ALTER TABLE `hoadon`
  MODIFY `HoaDonID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `ket_qua_xet_nghiem`
--
ALTER TABLE `ket_qua_xet_nghiem`
  MODIFY `KetQuaXetNghiemID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  MODIFY `KhachHangID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `khuyenmai`
--
ALTER TABLE `khuyenmai`
  MODIFY `KhuyenMaiID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `lichtiemphong`
--
ALTER TABLE `lichtiemphong`
  MODIFY `LichTiemID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `lich_tai_kham`
--
ALTER TABLE `lich_tai_kham`
  MODIFY `LichTaiKhamID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `loaidichvu`
--
ALTER TABLE `loaidichvu`
  MODIFY `LoaiDV_SPID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT cho bảng `nhanvien`
--
ALTER TABLE `nhanvien`
  MODIFY `NhanVienID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  MODIFY `TaiKhoanID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `thucung`
--
ALTER TABLE `thucung`
  MODIFY `ThuCungID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `vacxin`
--
ALTER TABLE `vacxin`
  MODIFY `VacXinID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `vaitro`
--
ALTER TABLE `vaitro`
  MODIFY `VaiTroID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `apdungkhuyenmai`
--
ALTER TABLE `apdungkhuyenmai`
  ADD CONSTRAINT `apdungkhuyenmai_dv_spid_foreign` FOREIGN KEY (`DV_SPID`) REFERENCES `dichvu_sanpham` (`DV_SPID`) ON DELETE CASCADE,
  ADD CONSTRAINT `apdungkhuyenmai_khuyenmaiid_foreign` FOREIGN KEY (`KhuyenMaiID`) REFERENCES `khuyenmai` (`KhuyenMaiID`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `benh_an`
--
ALTER TABLE `benh_an`
  ADD CONSTRAINT `benh_an_nhanvienid_foreign` FOREIGN KEY (`NhanVienID`) REFERENCES `nhanvien` (`NhanVienID`) ON DELETE SET NULL,
  ADD CONSTRAINT `benh_an_thucungid_foreign` FOREIGN KEY (`ThuCungID`) REFERENCES `thucung` (`ThuCungID`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD CONSTRAINT `chitietdonhang_ibfk_1` FOREIGN KEY (`DonHangID`) REFERENCES `donhang` (`DonHangID`),
  ADD CONSTRAINT `chitietdonhang_ibfk_2` FOREIGN KEY (`DV_SPID`) REFERENCES `dichvu_sanpham` (`DV_SPID`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `chi_phi`
--
ALTER TABLE `chi_phi`
  ADD CONSTRAINT `chi_phi_nhanvienid_foreign` FOREIGN KEY (`NhanVienID`) REFERENCES `nhanvien` (`NhanVienID`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `chuan_doan`
--
ALTER TABLE `chuan_doan`
  ADD CONSTRAINT `chuan_doan_benhanid_foreign` FOREIGN KEY (`BenhAnID`) REFERENCES `benh_an` (`BenhAnID`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `danhgia`
--
ALTER TABLE `danhgia`
  ADD CONSTRAINT `danhgia_ibfk_1` FOREIGN KEY (`KhachHangID`) REFERENCES `khachhang` (`KhachHangID`),
  ADD CONSTRAINT `danhgia_ibfk_2` FOREIGN KEY (`DV_SPID`) REFERENCES `dichvu_sanpham` (`DV_SPID`) ON DELETE CASCADE,
  ADD CONSTRAINT `danhgia_ibfk_3` FOREIGN KEY (`DonHangID`) REFERENCES `donhang` (`DonHangID`);

--
-- Các ràng buộc cho bảng `datlich`
--
ALTER TABLE `datlich`
  ADD CONSTRAINT `datlich_ibfk_2` FOREIGN KEY (`KhachHangID`) REFERENCES `khachhang` (`KhachHangID`),
  ADD CONSTRAINT `datlich_ibfk_3` FOREIGN KEY (`ThuCungID`) REFERENCES `thucung` (`ThuCungID`),
  ADD CONSTRAINT `datlich_dv_spid_foreign` FOREIGN KEY (`DV_SPID`) REFERENCES `dichvu_sanpham` (`DV_SPID`) ON DELETE SET NULL,
  ADD CONSTRAINT `datlich_nhanvienid_foreign` FOREIGN KEY (`NhanVienID`) REFERENCES `nhanvien` (`NhanVienID`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `dichvu_sanpham`
--
ALTER TABLE `dichvu_sanpham`
  ADD CONSTRAINT `dichvu_sanpham_ibfk_1` FOREIGN KEY (`LoaiDV_SPID`) REFERENCES `loaidichvu` (`LoaiDV_SPID`);

--
-- Các ràng buộc cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD CONSTRAINT `donhang_ibfk_1` FOREIGN KEY (`KhachHangID`) REFERENCES `khachhang` (`KhachHangID`),
  ADD CONSTRAINT `donhang_ibfk_2` FOREIGN KEY (`NhanVienXuLyID`) REFERENCES `nhanvien` (`NhanVienID`);

--
-- Các ràng buộc cho bảng `don_thuoc`
--
ALTER TABLE `don_thuoc`
  ADD CONSTRAINT `don_thuoc_benhanid_foreign` FOREIGN KEY (`BenhAnID`) REFERENCES `benh_an` (`BenhAnID`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `hoadon`
--
ALTER TABLE `hoadon`
  ADD CONSTRAINT `hoadon_donhang_fk` FOREIGN KEY (`DonHangID`) REFERENCES `donhang` (`DonHangID`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `ket_qua_xet_nghiem`
--
ALTER TABLE `ket_qua_xet_nghiem`
  ADD CONSTRAINT `ket_qua_xet_nghiem_benhanid_foreign` FOREIGN KEY (`BenhAnID`) REFERENCES `benh_an` (`BenhAnID`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  ADD CONSTRAINT `khachhang_ibfk_1` FOREIGN KEY (`TaiKhoanID`) REFERENCES `taikhoan` (`TaiKhoanID`);

--
-- Các ràng buộc cho bảng `khuyenmai`
--
ALTER TABLE `khuyenmai`
  ADD CONSTRAINT `khuyenmai_nhanvienid_foreign` FOREIGN KEY (`NhanVienID`) REFERENCES `nhanvien` (`NhanVienID`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `lich_tai_kham`
--
ALTER TABLE `lich_tai_kham`
  ADD CONSTRAINT `lich_tai_kham_benhanid_foreign` FOREIGN KEY (`BenhAnID`) REFERENCES `benh_an` (`BenhAnID`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `nhanvien`
--
ALTER TABLE `nhanvien`
  ADD CONSTRAINT `nhanvien_ibfk_1` FOREIGN KEY (`TaiKhoanID`) REFERENCES `taikhoan` (`TaiKhoanID`);

--
-- Các ràng buộc cho bảng `phanquyen`
--
ALTER TABLE `phanquyen`
  ADD CONSTRAINT `phanquyen_ibfk_1` FOREIGN KEY (`TaiKhoanID`) REFERENCES `taikhoan` (`TaiKhoanID`),
  ADD CONSTRAINT `phanquyen_ibfk_2` FOREIGN KEY (`VaiTroID`) REFERENCES `vaitro` (`VaiTroID`);

--
-- Các ràng buộc cho bảng `thucung`
--
ALTER TABLE `thucung`
  ADD CONSTRAINT `thucung_ibfk_1` FOREIGN KEY (`KhachHangID`) REFERENCES `khachhang` (`KhachHangID`),
  ADD CONSTRAINT `thucung_ibfk_2` FOREIGN KEY (`GiongLoaiID`) REFERENCES `giongloaithucung` (`GiongLoaiID`);

--
-- Các ràng buộc cho bảng `tonkho`
--
ALTER TABLE `tonkho`
  ADD CONSTRAINT `tonkho_ibfk_1` FOREIGN KEY (`DV_SPID`) REFERENCES `dichvu_sanpham` (`DV_SPID`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `vacxin`
--
ALTER TABLE `vacxin`
  ADD CONSTRAINT `vacxin_ibfk_1` FOREIGN KEY (`DV_SPID`) REFERENCES `dichvu_sanpham` (`DV_SPID`) ON DELETE CASCADE;

--
-- Triggers for CASCADE DELETE when deleting TaiKhoan
--

DELIMITER $$

-- Trigger: Before delete TaiKhoan - Handle KhachHang cascade deletion
CREATE TRIGGER `before_delete_taikhoan` BEFORE DELETE ON `taikhoan`
FOR EACH ROW
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE v_khachhang_id INT;
    DECLARE v_pet_id INT;
    DECLARE v_order_id INT;
    
    -- Cursor for pets
    DECLARE cur_pets CURSOR FOR 
        SELECT ThuCungID FROM thucung WHERE KhachHangID = v_khachhang_id;
    
    -- Cursor for orders
    DECLARE cur_orders CURSOR FOR 
        SELECT DonHangID FROM donhang WHERE KhachHangID = v_khachhang_id;
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    -- 1. Delete PhanQuyen (roles assignment)
    DELETE FROM phanquyen WHERE TaiKhoanID = OLD.TaiKhoanID;
    
    -- 2. Check if user is a customer
    SELECT KhachHangID INTO v_khachhang_id 
    FROM khachhang 
    WHERE TaiKhoanID = OLD.TaiKhoanID 
    LIMIT 1;
    
    IF v_khachhang_id IS NOT NULL THEN
        -- 2.1. Delete reviews
        DELETE FROM danhgia WHERE KhachHangID = v_khachhang_id;
        
        -- 2.2. Delete orders and related data
        OPEN cur_orders;
        read_orders: LOOP
            FETCH cur_orders INTO v_order_id;
            IF done THEN
                LEAVE read_orders;
            END IF;
            
            -- Delete order details
            DELETE FROM chitietdonhang WHERE DonHangID = v_order_id;
            
            -- Delete invoices
            DELETE FROM hoadon WHERE DonHangID = v_order_id;
        END LOOP;
        CLOSE cur_orders;
        
        -- Delete all orders
        DELETE FROM donhang WHERE KhachHangID = v_khachhang_id;
        
        -- 2.3. Delete pets and related data
        SET done = FALSE;
        OPEN cur_pets;
        read_pets: LOOP
            FETCH cur_pets INTO v_pet_id;
            IF done THEN
                LEAVE read_pets;
            END IF;
            
            -- Delete vaccination schedules
            DELETE FROM lichtiemphong WHERE ThuCungID = v_pet_id;
            
            -- Delete medical records
            DELETE FROM benh_an WHERE ThuCungID = v_pet_id;
            
            -- Delete appointments
            DELETE FROM datlich WHERE ThuCungID = v_pet_id;
        END LOOP;
        CLOSE cur_pets;
        
        -- Delete all pets
        DELETE FROM thucung WHERE KhachHangID = v_khachhang_id;
        
        -- Delete customer record
        DELETE FROM khachhang WHERE TaiKhoanID = OLD.TaiKhoanID;
    END IF;
    
    -- 3. Delete NhanVien if exists
    DELETE FROM nhanvien WHERE TaiKhoanID = OLD.TaiKhoanID;
END$$

DELIMITER ;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
