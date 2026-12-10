-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Waktu pembuatan: 10 Des 2026 pada 07.48
-- Versi server: 8.4.7
-- Versi PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `pelaporandb`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_fasilitas`
--

DROP TABLE IF EXISTS `kategori_fasilitas`;
CREATE TABLE IF NOT EXISTS `kategori_fasilitas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama_kategori` (`nama_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori_fasilitas`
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
-- Struktur dari tabel `laporan`
--

DROP TABLE IF EXISTS `laporan`;
CREATE TABLE IF NOT EXISTS `laporan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `kategori_id` int NOT NULL,
  `lokasi` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci NOT NULL,
  `foto` varchar(225) COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('menunggu','dikonfirmasi','diterima','diproses','selesai') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'menunggu',
  `waktu_lapor` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `kategori_id` (`kategori_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('pelapor','teknisi','admin') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pelapor',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`) VALUES
(1, 'agus', 'agus@gmail.com', '$2y$10$u1y4Hl1il6vqVC3RG2WX.u7axSGs/wKfGaCvaNUaQfKTLUOgLt7QG', 'pelapor'),
(2, 'admin', 'admin@gmail.com', '$2y$10$SUksPNt4Kdb9/laghBSs.Oc2pLADXChbC91Y/XglCNDVn7IFkhahi', 'admin'),
(3, 'teknisi', 'teknisi@gmail.com', '$2y$10$fbRDLAfobNATp.OaMoi4o.v8xkTigQxIZ0Xm0Gsz9Sf6Kr2/LcJP6', 'teknisi');

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `laporan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `laporan_ibfk_2` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_fasilitas` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
