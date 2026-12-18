-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2026 at 02:50 AM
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
-- Database: `halo_cetak_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `id_layanan` int(11) NOT NULL,
  `nama_layanan` varchar(100) NOT NULL,
  `jenis` enum('cetak','jilid') NOT NULL,
  `harga` int(11) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`id_layanan`, `nama_layanan`, `jenis`, `harga`, `satuan`, `aktif`) VALUES
(1, 'Cetak A4 Hitam Putih', 'cetak', 500, 'halaman', 1),
(2, 'Cetak A4 Warna', 'cetak', 1000, 'halaman', 1),
(3, 'Cetak F4 Hitam Putih', 'cetak', 600, 'halaman', 1),
(4, 'Cetak F4 Warna', 'cetak', 1800, 'halaman', 1),
(5, 'Jilid Lakban', 'jilid', 4000, 'buku', 1),
(6, 'Jilid Spiral', 'jilid', 8000, 'buku', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `metode` enum('transfer','qris','tunai') NOT NULL,
  `jumlah` int(11) NOT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `status` enum('menunggu','diterima','ditolak') NOT NULL DEFAULT 'menunggu',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pesanan`, `metode`, `jumlah`, `bukti_bayar`, `status`, `created_at`) VALUES
(11, 11, 'tunai', 40000, NULL, 'diterima', '2026-12-17 07:55:27'),
(12, 12, 'transfer', 500, 'c0564b2d7ff7a6f8ef3e134f92118284.jpg', 'diterima', '2026-12-17 07:56:53');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id_pengaturan` int(11) NOT NULL,
  `nama_toko` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `jam_buka` time DEFAULT NULL,
  `jam_tutup` time DEFAULT NULL,
  `status_buka` tinyint(1) NOT NULL DEFAULT 1,
  `rekening` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id_pengaturan`, `nama_toko`, `alamat`, `jam_buka`, `jam_tutup`, `status_buka`, `rekening`) VALUES
(1, 'CetakRia Centree Copy', 'Sokaraja', '08:00:00', '20:00:00', 1, '1234567899');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `kode_pesanan` varchar(20) NOT NULL,
  `id` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL DEFAULT 0,
  `status` enum('menunggu_pembayaran','antrean','diproses','siap','selesai','perlu_revisi','dibatalkan') NOT NULL DEFAULT 'menunggu_pembayaran',
  `tenggat` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `kode_pesanan`, `id`, `total_harga`, `status`, `tenggat`, `created_at`) VALUES
(11, 'CTK-261217-6980', 5, 40000, 'selesai', '2026-12-17 10:55:00', '2026-12-17 07:55:27'),
(12, 'CTK-261217-9817', 5, 500, 'selesai', '2026-12-17 08:56:00', '2026-12-17 07:56:53');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan_item`
--

CREATE TABLE `pesanan_item` (
  `id_item` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `nama_asli` varchar(255) NOT NULL,
  `nama_file` varchar(255) DEFAULT NULL,
  `id_layanan` int(11) NOT NULL,
  `id_jilid` int(11) DEFAULT NULL,
  `sisi` enum('1','2') NOT NULL DEFAULT '1',
  `jumlah_halaman` int(11) NOT NULL,
  `rangkap` int(11) NOT NULL DEFAULT 1,
  `harga_cetak` int(11) NOT NULL,
  `harga_jilid` int(11) NOT NULL DEFAULT 0,
  `subtotal` int(11) NOT NULL,
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan_item`
--

INSERT INTO `pesanan_item` (`id_item`, `id_pesanan`, `nama_asli`, `nama_file`, `id_layanan`, `id_jilid`, `sisi`, `jumlah_halaman`, `rangkap`, `harga_cetak`, `harga_jilid`, `subtotal`, `catatan`) VALUES
(12, 11, 'Modul 2 Bab 5 Static Modifier dan Konstanta Final (1).pdf', 'e1cc9010b07c153eb40a5cd981ad0b4f.pdf', 2, NULL, '1', 20, 2, 40000, 0, 40000, ''),
(13, 12, 'percobaan 1.jpg', '08283d1dc5f464b1e306ad9e5f8ff0e6.jpg', 1, NULL, '1', 1, 1, 500, 0, 500, '');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_status`
--

CREATE TABLE `riwayat_status` (
  `id_riwayat` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `status` varchar(30) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `riwayat_status`
--

INSERT INTO `riwayat_status` (`id_riwayat`, `id_pesanan`, `status`, `keterangan`, `created_at`) VALUES
(50, 11, 'antrean', 'Pesanan dibuat', '2026-12-17 07:55:27'),
(51, 12, 'menunggu_pembayaran', 'Pesanan dibuat', '2026-12-17 07:56:53'),
(52, 12, 'bukti_diunggah', NULL, '2026-12-17 07:57:12'),
(53, 12, 'pembayaran_diterima', NULL, '2026-12-17 07:58:35'),
(54, 12, 'antrean', 'Pembayaran diterima, masuk antrean', '2026-12-17 07:58:35'),
(55, 12, 'diproses', '', '2026-12-17 07:59:30'),
(56, 12, 'siap', '', '2026-12-17 07:59:32'),
(57, 12, 'selesai', '', '2026-12-17 07:59:35'),
(58, 11, 'diproses', '', '2026-12-17 08:00:16'),
(59, 11, 'pembayaran_diterima', NULL, '2026-12-17 08:02:00'),
(60, 11, 'siap', '', '2026-12-17 08:02:10'),
(61, 11, 'selesai', '', '2026-12-17 08:02:15');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('operator','pelanggan') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`) VALUES
(1, 'Pemilik Cetakria', 'operator1', '4b583376b2767b923c3e1da60d10de59', 'operator'),
(3, 'Mahameru', 'pelanggan1', 'a7e641687aff292a9b49a5c37d1da51c', 'pelanggan'),
(4, 'Yandaru Bragasta', 'yayankece', '8f0acb638a8de67b0277eac51449559f', 'pelanggan'),
(5, 'Canola Pradigya', 'cacadigya', 'fcea920f7412b5da7be0cf42b8c93759', 'pelanggan');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id_layanan`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_pesanan` (`id_pesanan`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id_pengaturan`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD UNIQUE KEY `kode_pesanan` (`kode_pesanan`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `pesanan_item`
--
ALTER TABLE `pesanan_item`
  ADD PRIMARY KEY (`id_item`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_layanan` (`id_layanan`),
  ADD KEY `id_jilid` (`id_jilid`);

--
-- Indexes for table `riwayat_status`
--
ALTER TABLE `riwayat_status`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `id_pesanan` (`id_pesanan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id_layanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id_pengaturan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pesanan_item`
--
ALTER TABLE `pesanan_item`
  MODIFY `id_item` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `riwayat_status`
--
ALTER TABLE `riwayat_status`
  MODIFY `id_riwayat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`id`) REFERENCES `users` (`id`);

--
-- Constraints for table `pesanan_item`
--
ALTER TABLE `pesanan_item`
  ADD CONSTRAINT `pesanan_item_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE,
  ADD CONSTRAINT `pesanan_item_ibfk_2` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`),
  ADD CONSTRAINT `pesanan_item_ibfk_3` FOREIGN KEY (`id_jilid`) REFERENCES `layanan` (`id_layanan`);

--
-- Constraints for table `riwayat_status`
--
ALTER TABLE `riwayat_status`
  ADD CONSTRAINT `riwayat_status_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
