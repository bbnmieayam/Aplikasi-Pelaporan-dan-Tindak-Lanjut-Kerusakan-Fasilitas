-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 10:45 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pelaporandb`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori_fasilitas`
--

DROP TABLE IF EXISTS `kategori_fasilitas`;
CREATE TABLE `kategori_fasilitas` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_fasilitas`
--

INSERT INTO `kategori_fasilitas` (`id`, `nama_kategori`) VALUES
(1, 'AC'),
(10, 'Air Bersih'),
(12, 'Area Parkir'),
(6, 'Jaringan Wi-Fi'),
(8, 'Lampu'),
(11, 'Lift dan Tangga'),
(2, 'Listrik'),
(4, 'Meja dan Kursi'),
(9, 'Papan Tulis'),
(7, 'Pintu dan Jendela'),
(5, 'Proyektor'),
(3, 'Toilet');

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

DROP TABLE IF EXISTS `laporan`;
CREATE TABLE `laporan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `lokasi` varchar(50) NOT NULL,
  `deskripsi` text NOT NULL,
  `catatan_admin` text DEFAULT NULL,
  `catatan_teknisi` text DEFAULT NULL,
  `foto` varchar(225) NOT NULL,
  `status` enum('menunggu','dikonfirmasi','diproses','diperbaiki','selesai') NOT NULL DEFAULT 'menunggu',
  `waktu_lapor` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan`
--

INSERT INTO `laporan` (`id`, `user_id`, `kategori_id`, `lokasi`, `deskripsi`, `catatan_admin`, `catatan_teknisi`, `foto`, `status`, `waktu_lapor`) VALUES
(3, 4, 6, '600', 'Jaringan sangat lemot. Bahkan untuk membuka siasat pun tidak bisa.', NULL, NULL, 'lap_b8168284f5534340.jpg', 'menunggu', '2026-12-10 20:12:16'),
(4, 4, 4, '310', 'Ada yang lapuk.', NULL, NULL, 'lap_6eaa2979c46beae2.jpg', 'menunggu', '2026-12-10 20:12:54'),
(5, 4, 2, '600', 'Pada saat pelaksanaan seminar, listrik tiba-tiba padam. Padahal pemateri harus memaparkan materi lewat proyektor.', 'Segera diperbaiki, karena audit akan banyak digunakan kedepan', 'Sudah selesai diperbaiki. Silakan di cek.', 'lap_698810e31e1c3292.jpg', 'selesai', '2026-12-10 20:13:47');

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

DROP TABLE IF EXISTS `notifikasi`;
CREATE TABLE `notifikasi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `laporan_id` int(11) NOT NULL,
  `pesan` varchar(255) NOT NULL,
  `dibaca` tinyint(1) NOT NULL DEFAULT 0,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`id`, `user_id`, `laporan_id`, `pesan`, `dibaca`, `dibuat_pada`) VALUES
(1, 4, 5, 'Laporan kerusakan Listrik di 600 telah selesai diperbaiki.', 0, '2026-12-10 20:16:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('pelapor','teknisi','admin') NOT NULL DEFAULT 'pelapor'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`) VALUES
(1, 'agus', 'agus@gmail.com', '$2y$10$u1y4Hl1il6vqVC3RG2WX.u7axSGs/wKfGaCvaNUaQfKTLUOgLt7QG', 'pelapor'),
(2, 'admin', 'admin@gmail.com', '$2y$10$SUksPNt4Kdb9/laghBSs.Oc2pLADXChbC91Y/XglCNDVn7IFkhahi', 'admin'),
(3, 'teknisi', 'teknisi@gmail.com', '$2y$10$fbRDLAfobNATp.OaMoi4o.v8xkTigQxIZ0Xm0Gsz9Sf6Kr2/LcJP6', 'teknisi'),
(4, 'Coba', 'coba@gmail.com', '$2y$12$4GgmndcxFkK87Dfp1.xkkOIggpGz.wQgng/bVhZyOxqfAtS4WqtT2', 'pelapor');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori_fasilitas`
--
ALTER TABLE `kategori_fasilitas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `laporan_id` (`laporan_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori_fasilitas`
--
ALTER TABLE `kategori_fasilitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `laporan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `laporan_ibfk_2` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_fasilitas` (`id`);

--
-- Constraints for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifikasi_ibfk_2` FOREIGN KEY (`laporan_id`) REFERENCES `laporan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
