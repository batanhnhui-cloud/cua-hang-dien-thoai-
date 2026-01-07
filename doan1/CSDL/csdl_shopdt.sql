-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 20, 2025 at 04:57 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `csdl_shopdt`
--

-- --------------------------------------------------------

--
-- Table structure for table `chi_tiet_don_hang`
--

CREATE TABLE `chi_tiet_don_hang` (
  `id` int(11) NOT NULL,
  `ma_don_hang` varchar(50) NOT NULL,
  `ten_san_pham` varchar(255) NOT NULL,
  `gia_san_pham` decimal(15,0) NOT NULL,
  `so_luong` int(11) NOT NULL,
  `thanh_tien` decimal(15,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chi_tiet_don_hang`
--

INSERT INTO `chi_tiet_don_hang` (`id`, `ma_don_hang`, `ten_san_pham`, `gia_san_pham`, `so_luong`, `thanh_tien`) VALUES
(1, 'DH20251118190938846', 'Xiaomi 15', 18000000, 1, 18000000),
(2, 'DH20251118190938846', 'iPhone 17 Pro', 30000000, 1, 30000000),
(3, 'DH20251119104920448', 'Xiaomi 15', 18000000, 1, 18000000),
(4, 'DH20251119104920448', 'iPhone 17 Pro', 30000000, 1, 30000000);

-- --------------------------------------------------------

--
-- Table structure for table `danh_muc`
--

CREATE TABLE `danh_muc` (
  `id` int(11) NOT NULL,
  `ten_danh_muc` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `danh_muc`
--

INSERT INTO `danh_muc` (`id`, `ten_danh_muc`) VALUES
(1, 'iPhone'),
(7, 'Nubia'),
(4, 'OPPO'),
(6, 'Realme'),
(2, 'Samsung'),
(5, 'Vivo'),
(3, 'Xiaomi');

-- --------------------------------------------------------

--
-- Table structure for table `don_hang`
--

CREATE TABLE `don_hang` (
  `id` int(11) NOT NULL,
  `ma_don_hang` varchar(50) NOT NULL,
  `so_dien_thoai` varchar(20) DEFAULT NULL,
  `thong_tin_don_hang` text DEFAULT NULL,
  `tong_tien` decimal(15,0) NOT NULL,
  `trang_thai` varchar(50) NOT NULL DEFAULT 'Chờ xử lý',
  `thong_tin_nguoi_mua` text DEFAULT NULL,
  `ngay_dat_hang` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `don_hang`
--

INSERT INTO `don_hang` (`id`, `ma_don_hang`, `so_dien_thoai`, `thong_tin_don_hang`, `tong_tien`, `trang_thai`, `thong_tin_nguoi_mua`, `ngay_dat_hang`) VALUES
(1, 'DH20251118190938846', NULL, 'Xem chi tiết', 48000000, 'Chờ xử lý', 'Họ tên: Bùi Anh Nhật\nSĐT: 0338557062\nĐịa chỉ: Hòa Bình', '2025-11-18 18:09:38'),
(2, 'DH20251119104920448', '0338557062', 'Xem chi tiết', 48000000, 'Đang giao hàng', 'Họ tên: Bùi Anh Nhật\r\nSĐT: 0338557062\r\nĐịa chỉ: Hòa Bình\r\n', '2025-11-19 09:49:20');

-- --------------------------------------------------------

--
-- Table structure for table `san_pham`
--

CREATE TABLE `san_pham` (
  `id` int(11) NOT NULL,
  `ma_san_pham` varchar(30) NOT NULL,
  `ten_san_pham` varchar(100) DEFAULT NULL,
  `hang_san_xuat` varchar(50) NOT NULL DEFAULT 'Khác',
  `gia_san_pham` decimal(12,2) DEFAULT NULL,
  `anh_san_pham` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `san_pham`
--

INSERT INTO `san_pham` (`id`, `ma_san_pham`, `ten_san_pham`, `hang_san_xuat`, `gia_san_pham`, `anh_san_pham`) VALUES
(1, 'SP20251025035135652', 'Samsung Galaxy S25', 'Samsung', 25000000.00, 'samsung.jpg'),
(2, 'SP20251025035554603', 'iPhone 17 Pro', 'iPhone', 30000000.00, 'iphone.jpg'),
(3, 'SP20251025035609543', 'Xiaomi 15', 'Xiaomi', 18000000.00, 'xiaomi.jpg'),
(4, 'SP20251025035638938', 'Vivo X100', 'Vivo', 15000000.00, 'vivo.jpg'),
(5, 'SP20251028105501001', 'Redmi Note 15 Pro', 'Xiaomi', 8000000.00, 'redmi.jpg'),
(6, 'SP20251028105502002', 'Oppo Reno 13', 'OPPO', 12000000.00, 'oppo.jpg'),
(7, 'SP20251028105503003', 'RedMagic 10 Pro', 'Nubia', 22000000.00, 'redmagic.jpg'),
(8, 'SP20251028105504004', 'BlackShark 7 Pro', 'Xiaomi', 20000000.00, 'blackshark.jpg'),
(12, 'SP20251119110909216', 'IQOO NEO 9', 'Vivo', 6500000.00, 'f94ed3a350015a2eb7302572.jpg'),
(13, 'SP20251119144846536', 'realme 15T 5G', 'Realme', 8990000.00, 'a56d6c80a0bfcb269c260916.jpg'),
(14, 'SP20251119145331622', 'realme C85 5G', 'Realme', 7690000.00, 'b31d668b82e8ea5be226bc9e.jpg'),
(15, 'SP20251119145443640', 'realme 15 5G', 'Realme', 11490000.00, 'fe4b18b99518d8e578be3543.jpg'),
(16, 'SP20251119145559879', 'vivo Y19s Pro', 'Vivo', 4900000.00, '261e0e14c38fa73d17f05365.jpg'),
(17, 'SP20251119145729486', 'iPhone 16', 'iPhone', 21290000.00, 'dda5a27d8900062d59457fb2.png'),
(18, 'SP20251119145758967', 'iPhone 16 Pro Max', 'iPhone', 30590000.00, 'daa666d93b6632f9fd4c191c.jpg'),
(19, 'SP20251119145945790', 'Samsung Galaxy A17 5G', 'Samsung', 6190000.00, '5233f594877fc95b28a5672f.jpg'),
(20, 'SP20251119150022638', 'Samsung Galaxy A07', 'Samsung', 2890000.00, 'e6ef6083b09b791130dfe835.jpg'),
(21, 'SP20251119150308837', 'ZTE Nubia Z60S Pro', 'Nubia', 9990000.00, 'c5a9bc55e1c5d6b8b8f29acb.webp'),
(22, 'SP20251119150345554', 'Nubia Neo 3 GT', 'Nubia', 6590000.00, '4d3c56bf9dc99c370b24bfdb.webp'),
(23, 'SP20251119150435803', 'OPPO A5x', 'OPPO', 3630000.00, 'ec957e33707c5a2a9cc3d394.jpg'),
(24, 'SP20251119150529846', 'OPPO Reno14 5G', 'OPPO', 15500000.00, '719ea9be8fd82d9a7127322b.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `ten_dang_nhap` varchar(50) NOT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `ten_dang_nhap`, `mat_khau`, `created_at`) VALUES
(2, 'nhat', '$2y$10$IFZYn3SuzCeXrtTkB08k4OhBuRZK0sty7NMRbZd8I.MFVEcBhi7hS', '2025-11-18 18:01:41'),
(3, 'admin', '$2y$10$Z9TpBgNcX1xG02943NE3oOZsMM07hrdAprQb72RjtkG.xhFe2o9c6', '2025-11-19 11:15:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ma_don_hang` (`ma_don_hang`);

--
-- Indexes for table `danh_muc`
--
ALTER TABLE `danh_muc`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ten_danh_muc` (`ten_danh_muc`);

--
-- Indexes for table `don_hang`
--
ALTER TABLE `don_hang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_don_hang` (`ma_don_hang`);

--
-- Indexes for table `san_pham`
--
ALTER TABLE `san_pham`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_san_pham` (`ma_san_pham`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ten_dang_nhap` (`ten_dang_nhap`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `danh_muc`
--
ALTER TABLE `danh_muc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `don_hang`
--
ALTER TABLE `don_hang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `san_pham`
--
ALTER TABLE `san_pham`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
