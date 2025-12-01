-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 28, 2025 lúc 03:51 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `webbanhoatuoitructuyen`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietdonhang`
--

CREATE TABLE `chitietdonhang` (
  `madonhang` int(11) NOT NULL,
  `masanpham` int(11) NOT NULL,
  `soluongdat` int(11) DEFAULT NULL,
  `giaban` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietgiohang`
--

CREATE TABLE `chitietgiohang` (
  `idchitietgiohang` int(11) NOT NULL,
  `idgiohang` int(11) NOT NULL,
  `masanpham` int(11) NOT NULL,
  `soluong` int(11) DEFAULT NULL,
  `gia` varchar(100) DEFAULT NULL,
  `thanhtien` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donhang`
--

CREATE TABLE `donhang` (
  `madonhang` int(11) NOT NULL,
  `idkhachhang` int(11) DEFAULT NULL,
  `ngaydathang` varchar(50) DEFAULT NULL,
  `soluongdat` int(11) DEFAULT NULL,
  `hinhthucthanhtoan` varchar(20) DEFAULT NULL,
  `hinhthucvanchuyen` varchar(100) DEFAULT NULL,
  `tinhtrangdonhang` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `giohang`
--

CREATE TABLE `giohang` (
  `idgiohang` int(11) NOT NULL,
  `idkhachhang` int(11) DEFAULT NULL,
  `ngaytao` varchar(255) DEFAULT NULL,
  `ngaycapnhat` varchar(255) DEFAULT NULL,
  `trangthai` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `giohang`
--

INSERT INTO `giohang` (`idgiohang`, `idkhachhang`, `ngaytao`, `ngaycapnhat`, `trangthai`) VALUES
(1, 18, '2025-11-28 03:47:29', NULL, 'active');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khachhang`
--

CREATE TABLE `khachhang` (
  `idkhachhang` int(11) NOT NULL,
  `tendangnhap` varchar(50) NOT NULL,
  `matkhau` varchar(255) NOT NULL,
  `hoten` varchar(50) NOT NULL,
  `Ngaysinh` varchar(50) DEFAULT NULL,
  `Diachi` varchar(255) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `dienthoai` varchar(20) DEFAULT NULL,
  `vaitro` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `khachhang`
--

INSERT INTO `khachhang` (`idkhachhang`, `tendangnhap`, `matkhau`, `hoten`, `Ngaysinh`, `Diachi`, `Email`, `dienthoai`, `vaitro`) VALUES
(4, 'admin160', '123456', 'Nguyễn Văn Quản Trị', '1990-01-01', '123 Trần Hưng Đạo, TP.HCM', 'admin@flora.vn', '0909123456', 'admin'),
(5, 'adminhoa', '123456', 'Phạm Thu Hòa', '1988-06-12', '88 Nguyễn Văn Cừ, Hà Nội', 'adminhoa@flora.vn', '0933888999', 'admin'),
(18, 'khach01', '123456', 'khach01', '2000-01-01', 'xô viết nghệ tĩnh bình thạnh', 'a@gmail.com', '0123456789', 'user');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `kichthuocbo`
--

CREATE TABLE `kichthuocbo` (
  `makichthuoc` varchar(255) NOT NULL,
  `kichthuoc` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `kichthuocbo`
--

INSERT INTO `kichthuocbo` (`makichthuoc`, `kichthuoc`) VALUES
('KT01', 'Nhỏ'),
('KT02', 'Vừa'),
('KT03', 'Lớn');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lienhe`
--

CREATE TABLE `lienhe` (
  `id` int(11) NOT NULL,
  `hoten` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `sodienthoai` varchar(20) NOT NULL,
  `noidung` text NOT NULL,
  `idkhachhang` int(11) DEFAULT NULL,
  `ngaygui` datetime NOT NULL,
  `trangthai` varchar(50) NOT NULL DEFAULT 'Chưa xem'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loaihang`
--

CREATE TABLE `loaihang` (
  `maloai` int(11) NOT NULL,
  `tenloai` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `loaihang`
--

INSERT INTO `loaihang` (`maloai`, `tenloai`) VALUES
(16, 'Hoa sáp thơm'),
(17, 'Hoa khai trương'),
(18, 'Hoa chia buồn'),
(19, 'Lan hồ điệp'),
(20, 'Hoa tiền'),
(21, 'Giỏ hoa'),
(22, 'Quà Valentine 14/2'),
(23, 'Hoa sinh nhật'),
(24, 'Hoa tình yêu'),
(25, 'Hoa cảm ơn'),
(26, 'Hoa tặng mẹ'),
(27, 'Hoa Tết');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `mausac`
--

CREATE TABLE `mausac` (
  `mamau` varchar(20) NOT NULL,
  `tenmau` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `mausac`
--

INSERT INTO `mausac` (`mamau`, `tenmau`) VALUES
('MS01', 'Đỏ'),
('MS02', 'Hồng'),
('MS03', 'Vàng'),
('MS04', 'Cam'),
('MS05', 'Trắng'),
('MS06', 'Tím'),
('MS07', 'Xanh lá'),
('MS08', 'Xanh dương'),
('MS09', 'Kem'),
('MS10', 'Đen'),
('MS11', 'Đỏ đô'),
('MS12', 'Hồng pastel'),
('MS13', 'Nâu'),
('MS14', 'Xám tro'),
('MS15', 'Bạc'),
('MS16', 'Vàng kem'),
('MS17', 'Xanh ngọc'),
('MS18', 'Tím than'),
('MS19', 'Hồng đất'),
('MS20', 'Đen tuyền');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sanpham`
--

CREATE TABLE `sanpham` (
  `masanpham` int(11) NOT NULL,
  `tensanpham` varchar(255) DEFAULT NULL,
  `giaban` varchar(100) DEFAULT NULL,
  `mota` text DEFAULT NULL,
  `hinhanh` varchar(255) DEFAULT NULL,
  `maloai` int(11) DEFAULT NULL,
  `makichthuoc` varchar(255) DEFAULT NULL,
  `mamau` varchar(20) DEFAULT NULL,
  `ngaydangban` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `sanpham`
--

INSERT INTO `sanpham` (`masanpham`, `tensanpham`, `giaban`, `mota`, `hinhanh`, `maloai`, `makichthuoc`, `mamau`, `ngaydangban`) VALUES
(8, 'Bó hoa hồng đỏ tươi', '350000', 'Bó hoa hồng đỏ tươi thắm tượng trưng cho tình yêu nồng cháy, được gói giấy cao cấp và kèm ruy băng đỏ sang trọng. Phù hợp tặng người yêu, dịp Valentine hoặc sinh nhật.', 'hoa_hong_do.jpg', 16, 'KT02', 'MS01', '2024-02-01'),
(9, 'Giỏ hoa khai trương sang trọng', '750000', 'Giỏ hoa khai trương sang trọng gồm hoa hướng dương, hồng vàng và lan vũ nữ, mang ý nghĩa may mắn – thịnh vượng cho công việc làm ăn phát đạt.', 'hoa_khai_truong.jpg', 17, 'KT03', 'MS04', '2024-02-10'),
(10, 'Lẵng hoa chia buồn nhã nhặn', '500000', 'Lẵng hoa chia buồn nhã nhặn gồm lan trắng, cúc trắng và ly trắng, thể hiện lòng thành kính và chia sẻ sâu sắc với gia đình tang quyến.', 'hoa_chia_buon.jpg', 18, 'KT03', 'MS05', '2024-02-12'),
(11, 'Chậu lan hồ điệp trắng', '1200000', 'Chậu lan hồ điệp trắng cao cấp, bông lớn, cánh dày, biểu tượng cho sự tinh khiết và cao quý. Thích hợp làm quà biếu, tặng đối tác hoặc trang trí phòng khách.', 'lan_ho_diep_trang.jpg', 19, 'KT03', 'MS05', '2024-02-14'),
(12, 'Hộp hoa tiền mệnh giá 500k', '2500000', 'Hộp hoa tiền mệnh giá 500k được gấp tỉ mỉ, xen kẽ hoa hồng sáp cao cấp. Món quà độc đáo thể hiện sự tinh tế và sang trọng.', 'hoa_tien_500k.jpg', 20, 'KT03', 'MS02', '2024-02-16'),
(13, 'Giỏ hoa tình yêu', '450000', 'Giỏ hoa tình yêu gồm hoa hồng đỏ, hồng phấn và baby trắng, biểu trưng cho tình cảm chân thành và ngọt ngào. Phù hợp dịp kỷ niệm, sinh nhật hoặc cầu hôn.', 'gio_hoa_tinh_yeu.jpg', 21, 'KT02', 'MS03', '2024-02-18'),
(14, 'Hộp quà Valentine 14/2', '650000', 'Hộp quà Valentine 14/2 bao gồm hoa sáp thơm, socola và thiệp tình yêu, được thiết kế tinh tế, lãng mạn – món quà hoàn hảo cho ngày lễ tình nhân.', 'hop_qua_valentine.jpg', 22, 'KT01', 'MS02', '2024-02-20'),
(27, 'Bó hoa sinh nhật rực rỡ', '420000', 'Bó hoa gồm hoa hướng dương, cúc vàng và baby trắng, mang thông điệp chúc mừng sinh nhật tươi vui.', 'hoa_sinh_nhat.jpg', 23, 'KT02', 'MS04', '2024-03-01'),
(28, 'Giỏ hoa tặng mẹ yêu', '550000', 'Giỏ hoa cẩm chướng hồng và hoa ly trắng tượng trưng cho tình yêu và lòng biết ơn.', 'hoa_tang_me.jpg', 26, 'KT02', 'MS02', '2024-03-15'),
(29, 'Bó hoa hồng pastel nhẹ nhàng', '380000', 'Bó hoa hồng pastel gói giấy kraft, mang vẻ đẹp tinh tế, dịu dàng.', 'hoa_pastel.jpg', 24, 'KT01', 'MS10', '2024-03-05'),
(30, 'Lẵng hoa Tết sang trọng', '950000', 'Lẵng hoa Tết gồm hoa ly, cúc vàng và đồng tiền đỏ, tượng trưng cho tài lộc và may mắn.', 'hoa_tet.jpg', 27, 'KT03', 'MS04', '2024-03-20'),
(31, 'Chậu lan vàng phú quý', '1850000', 'Chậu lan vàng tượng trưng cho sự thịnh vượng và thành công.', 'lan_vang.jpg', 19, 'KT03', 'MS04', '2024-03-22'),
(32, 'Hộp quà hoa và socola', '720000', 'Hộp quà gồm hoa hồng sáp và socola cao cấp, món quà ngọt ngào cho người thương.', 'hop_qua_socola.jpg', 22, 'KT01', 'MS02', '2024-03-25'),
(39, 'Bó hoa hồng kem ngọt ngào', '390000', 'Bó hoa gồm 15 bông hồng kem và baby trắng, thích hợp tặng sinh nhật hoặc kỷ niệm.', 'hoa_hong_kem.jpg', 16, 'KT02', 'MS12', '2024-03-01'),
(40, 'Bó hoa sáp tím mộng mơ', '420000', 'Bó hoa sáp tím được gói sang trọng, tỏa hương nhẹ nhàng, thích hợp tặng người yêu.', 'hoa_sap_tim.jpg', 16, 'KT01', 'MS03', '2024-03-05'),
(41, 'Giỏ hoa khai trương thành công', '880000', 'Giỏ hoa hướng dương, lan vàng và đồng tiền đỏ, biểu trưng cho may mắn và thịnh vượng.', 'hoa_khai_truong_dep.jpg', 17, 'KT03', 'MS04', '2024-03-10'),
(42, 'Kệ hoa khai trương rực rỡ', '1250000', 'Kệ hoa lớn gồm ly vàng, hồng đỏ và lan hồ điệp, mang thông điệp chúc mừng thành công.', 'ke_hoa_khai_truong.jpg', 17, 'KT03', 'MS01', '2024-03-11'),
(43, 'Lẵng hoa chia buồn trắng tinh khôi', '600000', 'Lẵng hoa cúc trắng, lan trắng tượng trưng cho lòng thành kính và chia sẻ.', 'hoa_chia_buon_trang.jpg', 18, 'KT02', 'MS05', '2024-03-12'),
(44, 'Lan hồ điệp tím sang trọng', '1350000', 'Chậu lan hồ điệp tím gồm 5 cành, thích hợp làm quà tặng đối tác, khai trương.', 'lan_ho_diep_tim.jpg', 19, 'KT03', 'MS03', '2024-03-15'),
(45, 'Lan hồ điệp vàng phú quý', '1550000', 'Chậu lan vàng tượng trưng cho sự thành đạt, thích hợp tặng sếp hoặc đối tác.', 'lan_ho_diep_vang.jpg', 19, 'KT03', 'MS04', '2024-03-18'),
(46, 'Hộp hoa tiền 200k cao cấp', '1800000', 'Hộp hoa tiền mệnh giá 200k xen kẽ hoa sáp, gói tinh tế sang trọng.', 'hoa_tien_200k.jpg', 20, 'KT02', 'MS02', '2024-03-20'),
(47, 'Giỏ hoa hồng phấn lãng mạn', '470000', 'Giỏ hoa hồng phấn và baby trắng, phù hợp tặng người yêu, bạn bè.', 'gio_hoa_hong_phan.jpg', 21, 'KT02', 'MS02', '2024-03-21'),
(48, 'Hộp quà Valentine chocolate mix', '700000', 'Hộp quà gồm hoa sáp, socola và thiệp, gói tông hồng lãng mạn.', 'hop_qua_valentine_mix.jpg', 22, 'KT01', 'MS10', '2024-03-22'),
(150, 'Hoa sáp thơm mẫu 1', '305000', 'Hoa sáp thơm mẫu 1 được thiết kế tinh tế, phù hợp làm quà tặng.', 'hoa_sáp_thơm_1.jpg', 16, 'KT02', 'MS02', '2024-03-01'),
(151, 'Hoa sáp thơm mẫu 2', '310000', 'Hoa sáp thơm mẫu 2 được thiết kế tinh tế, phù hợp làm quà tặng.', 'hoa_sáp_thơm_2.jpg', 16, 'KT03', 'MS03', '2024-03-01'),
(170, 'Hoa khai trương mẫu 1', '305000', 'Hoa khai trương mẫu 1 được thiết kế tinh tế, phù hợp làm quà tặng.', 'hoa_khai_trương_1.jpg', 17, 'KT02', 'MS02', '2024-03-01'),
(171, 'Hoa khai trương mẫu 2', '310000', 'Hoa khai trương mẫu 2 được thiết kế tinh tế, phù hợp làm quà tặng.', 'hoa_khai_trương_2.jpg', 17, 'KT03', 'MS03', '2024-03-01'),
(190, 'Hoa chia buồn mẫu 1', '305000', 'Hoa chia buồn mẫu 1 được thiết kế tinh tế, phù hợp làm quà tặng.', 'hoa_chia_buồn_1.jpg', 18, 'KT02', 'MS02', '2024-03-01'),
(191, 'Hoa chia buồn mẫu 2', '310000', 'Hoa chia buồn mẫu 2 được thiết kế tinh tế, phù hợp làm quà tặng.', 'hoa_chia_buồn_2.jpg', 18, 'KT03', 'MS03', '2024-03-01'),
(192, 'Hoa chia buồn mẫu 3', '315000', 'Hoa chia buồn mẫu 3 được thiết kế tinh tế, phù hợp làm quà tặng.', 'hoa_chia_buồn_3.jpg', 18, 'KT01', 'MS04', '2024-03-01'),
(413, 'Lan hồ điệp mẫu 1', '305000', 'Lan hồ điệp mẫu 1 được thiết kế tinh tế, phù hợp làm quà tặng.', 'lan_hồ_điệp_1.jpg', 19, 'KT02', 'MS02', '2024-03-01'),
(433, 'Hoa tiền mẫu 1', '305000', 'Hoa tiền mẫu 1 được thiết kế tinh tế, phù hợp làm quà tặng.', 'hoa_tiền_1.jpg', 20, 'KT02', 'MS02', '2024-03-01'),
(434, 'Hoa tiền mẫu 2', '310000', 'Hoa tiền mẫu 2 được thiết kế tinh tế, phù hợp làm quà tặng.', 'hoa_tiền_2.jpg', 20, 'KT03', 'MS03', '2024-03-01'),
(435, 'Hoa tiền mẫu 3', '315000', 'Hoa tiền mẫu 3 được thiết kế tinh tế, phù hợp làm quà tặng.', 'hoa_tiền_3.jpg', 20, 'KT01', 'MS04', '2024-03-01'),
(453, 'Giỏ hoa mẫu 1', '305000', 'Giỏ hoa mẫu 1 được thiết kế tinh tế, phù hợp làm quà tặng.', 'giỏ_hoa_1.jpg', 21, 'KT02', 'MS02', '2024-03-01'),
(454, 'Giỏ hoa mẫu 2', '310000', 'Giỏ hoa mẫu 2 được thiết kế tinh tế, phù hợp làm quà tặng.', 'giỏ_hoa_2.jpg', 21, 'KT03', 'MS03', '2024-03-01'),
(455, 'Giỏ hoa mẫu 3', '315000', 'Giỏ hoa mẫu 3 được thiết kế tinh tế, phù hợp làm quà tặng.', 'giỏ_hoa_3.jpg', 21, 'KT01', 'MS04', '2024-03-01'),
(473, 'Quà Valentine mẫu 1', '305000', 'Quà Valentine mẫu 1 được thiết kế tinh tế, phù hợp làm quà tặng.', 'quà_valentine_1.jpg', 22, 'KT02', 'MS02', '2024-03-01'),
(474, 'Quà Valentine mẫu 2', '310000', 'Quà Valentine mẫu 2 được thiết kế tinh tế, phù hợp làm quà tặng.', 'quà_valentine_2.jpg', 22, 'KT03', 'MS03', '2024-03-01');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD KEY `FK_CTDH_DonHang` (`madonhang`),
  ADD KEY `FK_CTDH_SanPham` (`masanpham`);

--
-- Chỉ mục cho bảng `chitietgiohang`
--
ALTER TABLE `chitietgiohang`
  ADD PRIMARY KEY (`idchitietgiohang`),
  ADD KEY `FK_CTGH_GioHang` (`idgiohang`),
  ADD KEY `FK_CTGH_SanPham` (`masanpham`);

--
-- Chỉ mục cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`madonhang`),
  ADD KEY `FK_KhachHang` (`idkhachhang`);

--
-- Chỉ mục cho bảng `giohang`
--
ALTER TABLE `giohang`
  ADD PRIMARY KEY (`idgiohang`),
  ADD KEY `FK_GioHang_KhachHang` (`idkhachhang`);

--
-- Chỉ mục cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`idkhachhang`),
  ADD UNIQUE KEY `tendangnhap` (`tendangnhap`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Chỉ mục cho bảng `kichthuocbo`
--
ALTER TABLE `kichthuocbo`
  ADD PRIMARY KEY (`makichthuoc`);

--
-- Chỉ mục cho bảng `lienhe`
--
ALTER TABLE `lienhe`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_LienHe_KhachHang` (`idkhachhang`);

--
-- Chỉ mục cho bảng `loaihang`
--
ALTER TABLE `loaihang`
  ADD PRIMARY KEY (`maloai`);

--
-- Chỉ mục cho bảng `mausac`
--
ALTER TABLE `mausac`
  ADD PRIMARY KEY (`mamau`);

--
-- Chỉ mục cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD PRIMARY KEY (`masanpham`),
  ADD KEY `FK_Loai` (`maloai`),
  ADD KEY `FK_KichThuoc` (`makichthuoc`),
  ADD KEY `FK_Mau` (`mamau`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `donhang`
--
ALTER TABLE `donhang`
  MODIFY `madonhang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT cho bảng `giohang`
--
ALTER TABLE `giohang`
  MODIFY `idgiohang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  MODIFY `idkhachhang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT cho bảng `lienhe`
--
ALTER TABLE `lienhe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `loaihang`
--
ALTER TABLE `loaihang`
  MODIFY `maloai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `masanpham` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=493;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD CONSTRAINT `FK_CTDH_DonHang` FOREIGN KEY (`madonhang`) REFERENCES `donhang` (`madonhang`),
  ADD CONSTRAINT `FK_CTDH_SanPham` FOREIGN KEY (`masanpham`) REFERENCES `sanpham` (`masanpham`);

--
-- Các ràng buộc cho bảng `chitietgiohang`
--
ALTER TABLE `chitietgiohang`
  ADD CONSTRAINT `FK_CTGH_GioHang` FOREIGN KEY (`idgiohang`) REFERENCES `giohang` (`idgiohang`),
  ADD CONSTRAINT `FK_CTGH_SanPham` FOREIGN KEY (`masanpham`) REFERENCES `sanpham` (`masanpham`);

--
-- Các ràng buộc cho bảng `donhang`
--
ALTER TABLE `donhang`
  ADD CONSTRAINT `FK_KhachHang` FOREIGN KEY (`idkhachhang`) REFERENCES `khachhang` (`idkhachhang`);

--
-- Các ràng buộc cho bảng `giohang`
--
ALTER TABLE `giohang`
  ADD CONSTRAINT `FK_GioHang_KhachHang` FOREIGN KEY (`idkhachhang`) REFERENCES `khachhang` (`idkhachhang`);

--
-- Các ràng buộc cho bảng `lienhe`
--
ALTER TABLE `lienhe`
  ADD CONSTRAINT `FK_LienHe_KhachHang` FOREIGN KEY (`idkhachhang`) REFERENCES `khachhang` (`idkhachhang`);

--
-- Các ràng buộc cho bảng `sanpham`
--
ALTER TABLE `sanpham`
  ADD CONSTRAINT `FK_KichThuoc` FOREIGN KEY (`makichthuoc`) REFERENCES `kichthuocbo` (`makichthuoc`),
  ADD CONSTRAINT `FK_Loai` FOREIGN KEY (`maloai`) REFERENCES `loaihang` (`maloai`),
  ADD CONSTRAINT `FK_Mau` FOREIGN KEY (`mamau`) REFERENCES `mausac` (`mamau`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
