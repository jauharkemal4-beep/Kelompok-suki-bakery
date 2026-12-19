-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 08:40 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `toko_roti`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'simpan hash (bcrypt), bukan teks biasa',
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `terakhir_login` datetime DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama_lengkap`, `email`, `aktif`, `terakhir_login`, `dibuat_pada`) VALUES
(1, 'admin', 'sukibakery', 'Administrator', 'admin@tokoroti.test', 1, NULL, '2026-12-08 03:56:45');

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_detail` int(10) UNSIGNED NOT NULL,
  `id_pesanan` int(10) UNSIGNED NOT NULL,
  `id_produk` int(10) UNSIGNED NOT NULL,
  `nama_produk` varchar(120) NOT NULL COMMENT 'disalin saat order agar riwayat tidak berubah',
  `harga_satuan` decimal(12,2) NOT NULL,
  `jumlah` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(10) UNSIGNED NOT NULL,
  `nama_kategori` varchar(80) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `slug`, `deskripsi`) VALUES
(6, 'Roti', 'roti', NULL),
(7, 'Kue', 'kue', NULL),
(8, 'Pastry', 'pastry', NULL),
(9, 'Jajanan Tradisional', 'jajanan-tradisional', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int(10) UNSIGNED NOT NULL,
  `kode_pesanan` varchar(20) NOT NULL COMMENT 'contoh: ROTI-20261208-001, ditampilkan ke pembeli untuk cek status',
  `nama_pembeli` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `metode_ambil` enum('ambil_di_toko','antar') NOT NULL DEFAULT 'ambil_di_toko',
  `tanggal_ambil` datetime DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `total_harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `metode_bayar` enum('tunai','transfer','qris') NOT NULL DEFAULT 'tunai',
  `status` enum('baru','diproses','siap','selesai','dibatalkan') NOT NULL DEFAULT 'baru',
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diubah_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(10) UNSIGNED NOT NULL,
  `id_kategori` int(10) UNSIGNED NOT NULL,
  `nama_produk` varchar(120) NOT NULL,
  `slug` varchar(140) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stok` int(11) NOT NULL DEFAULT 0,
  `gambar` varchar(255) DEFAULT NULL,
  `tersedia` tinyint(1) NOT NULL DEFAULT 1,
  `unggulan` tinyint(1) NOT NULL DEFAULT 0,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diubah_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `id_kategori`, `nama_produk`, `slug`, `deskripsi`, `harga`, `stok`, `gambar`, `tersedia`, `unggulan`, `dibuat_pada`, `diubah_pada`) VALUES
(1, 6, 'roti abon', 'roti-abon', NULL, 12000.00, 50, 'images/abon.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(2, 6, 'roti sosis pedas', 'roti-sosis-pedas', NULL, 13000.00, 50, 'images/sosispedes.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(3, 6, 'roti coklat', 'roti-coklat', NULL, 10000.00, 50, 'images/coklatgrobogan.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(4, 6, 'roti susu', 'roti-susu', NULL, 10000.00, 50, 'images/rotisusukuda.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(5, 6, 'roti keju', 'roti-keju', NULL, 12000.00, 50, 'images/rotikweju.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(6, 6, 'cheese swirl toast', 'cheese-swirl-toast', NULL, 18000.00, 50, 'images/cheese-swirl-toast.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(7, 6, 'choco raisin', 'choco-raisin', NULL, 13000.00, 50, 'images/choco-raisin.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(8, 6, 'raisin toast', 'raisin-toast', NULL, 18000.00, 50, 'images/raisin-toast.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(9, 6, 'choco cheese', 'choco-cheese', NULL, 14000.00, 50, 'images/choco-cheese.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(10, 6, 'roti abon sosis', 'roti-abon-sosis', NULL, 15000.00, 50, 'images/rotia.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(11, 6, 'roti kopi', 'roti-kopi', NULL, 12000.00, 50, 'images/rotikopipipi.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(12, 6, 'Roti Bulat Mini', 'roti-bulat-mini', NULL, 8000.00, 50, 'images/plain-bun.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(13, 6, 'Roti Tawar', 'roti-tawar', NULL, 16000.00, 50, 'images/white-toast.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(14, 6, 'Roti tawar tanpa kulit', 'roti-tawar-tanpa-kulit', NULL, 18000.00, 50, 'images/premium-naked-toast.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(15, 6, 'Roti Tawar Gandum utuh', 'roti-tawar-gandum-utuh', NULL, 22000.00, 50, 'images/whole-meal-toast.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(16, 6, 'Roti Tawar Gandum utuh tanpa kulit', 'roti-tawar-gandum-utuh-tanpa-kulit', NULL, 24000.00, 50, 'images/naked-whole-meal.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(17, 7, 'cheesecake', 'cheesecake', NULL, 35000.00, 50, 'images/cheesecake.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(18, 7, 'Blueberry Cheesecake', 'blueberry-cheesecake', NULL, 38000.00, 50, 'images/kueblueberrycheesecake.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(19, 7, 'Kue Pelangi', 'kue-pelangi', NULL, 30000.00, 50, 'images/kuepelangi.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(20, 7, 'Kue Lapis Legit Original', 'kue-lapis-legit-original', NULL, 85000.00, 50, 'images/kuelapislegitori.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(21, 7, 'Kue Lapis Legit Keju', 'kue-lapis-legit-keju', NULL, 95000.00, 50, 'images/kuelapislegitkeju.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(22, 7, 'Kue Lapis Legit Prune', 'kue-lapis-legit-prune', NULL, 95000.00, 50, 'images/kuelapislegitprune.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(23, 7, 'Kue Lapis Surabaya', 'kue-lapis-surabaya', NULL, 75000.00, 50, 'images/kuelapissurabaya.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(24, 7, 'Kue Krim Kismis', 'kue-krim-kismis', NULL, 32000.00, 50, 'images/kuekrimkismis.jpg', 1, 0, '2026-12-18 13:34:58', '2026-12-18 13:34:58'),
(25, 7, 'Kue Krim Red Velvet', 'kue-krim-red-velvet', NULL, 36000.00, 50, 'images/kuekrimredvelvet.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(26, 7, 'Kue Black Forest', 'kue-black-forest', NULL, 40000.00, 50, 'images/kueblackforest.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(27, 8, 'Pastry Sosis', 'pastry-sosis', NULL, 16000.00, 50, 'images/pastry.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(28, 8, 'Spicy Beef Puff', 'spicy-beef-puff', NULL, 18000.00, 50, 'images/pastrydagingpedas.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(29, 8, 'Spicy Tuna Puff', 'spicy-tuna-puff', NULL, 18000.00, 50, 'images/pastrytunapedas.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(30, 8, 'Cheese Tuna Puff', 'cheese-tuna-puff', NULL, 19000.00, 50, 'images/pastrytunakeju.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(31, 8, 'Apple Pie', 'apple-pie', NULL, 20000.00, 50, 'images/pastryapplepie.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(32, 8, 'Croissant', 'croissant', NULL, 15000.00, 50, 'images/pastrycroissant.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(33, 8, 'Cheese Croissant', 'cheese-croissant', NULL, 18000.00, 50, 'images/pastrycroissantkeju.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(34, 8, 'Chocolate Croissant', 'chocolate-croissant', NULL, 18000.00, 50, 'images/pastrycroissantchocolate.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(35, 8, 'Double Chocolate Croissant', 'double-chocolate-croissant', NULL, 20000.00, 50, 'images/pastrycroissantdoublechoco.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(36, 9, 'Dadar Gulung', 'dadar-gulung', NULL, 5000.00, 50, 'images/jajanandadargulung.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(37, 9, 'Kroket', 'kroket', NULL, 6000.00, 50, 'images/jajanankroket.jpeg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(38, 9, 'Kue Ku Kacang Hijau', 'kue-ku-kacang-hijau', NULL, 5000.00, 50, 'images/jajanankueku.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(39, 9, 'Lemper Ayam', 'lemper-ayam', NULL, 7000.00, 50, 'images/jajananlemper.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(40, 9, 'Lontong', 'lontong', NULL, 6000.00, 50, 'images/jajananlontong.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(41, 9, 'Onde-Onde', 'onde-onde', NULL, 5000.00, 50, 'images/jajananonde.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(42, 9, 'Mochi Kacang Hijau', 'mochi-kacang-hijau', NULL, 7000.00, 50, 'images/jajananmochikcghijau.jpeg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(43, 9, 'Mochi Kacang Merah', 'mochi-kacang-merah', NULL, 7000.00, 50, 'images/jajananmochikcgmerah.jpeg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(44, 9, 'Risol', 'risol', NULL, 6000.00, 50, 'images/jajananrisol.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59'),
(45, 9, 'Sosis Solo', 'sosis-solo', NULL, 7000.00, 50, 'images/jajanansosissolo.jpg', 1, 0, '2026-12-18 13:34:59', '2026-12-18 13:34:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `uk_admin_username` (`username`);

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `idx_detail_pesanan` (`id_pesanan`),
  ADD KEY `idx_detail_produk` (`id_produk`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`),
  ADD UNIQUE KEY `uk_kategori_slug` (`slug`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD UNIQUE KEY `uk_pesanan_kode` (`kode_pesanan`),
  ADD KEY `idx_pesanan_status` (`status`),
  ADD KEY `idx_pesanan_tanggal` (`dibuat_pada`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD UNIQUE KEY `uk_produk_slug` (`slug`),
  ADD KEY `idx_produk_kategori` (`id_kategori`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id_detail` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON UPDATE CASCADE;

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
