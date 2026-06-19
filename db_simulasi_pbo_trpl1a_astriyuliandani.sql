-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 19, 2026 at 02:52 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_simulasi_pbo_trpl1a_astriyuliandani`
--

-- --------------------------------------------------------

--
-- Table structure for table `table_pendaftaran`
--

CREATE TABLE `table_pendaftaran` (
  `id_pendaftaran` int NOT NULL,
  `nama_calon` varchar(100) NOT NULL,
  `asal_sekolah` varchar(100) NOT NULL,
  `nilai_ujian` decimal(5,2) NOT NULL,
  `biaya_pendaftaran_dasar` decimal(10,2) NOT NULL,
  `jalur_pendaftaran` enum('regular','prestasi','kedinasan') NOT NULL,
  `pilihan_prodi` varchar(50) DEFAULT NULL,
  `lokasi_kampus` varchar(50) DEFAULT NULL,
  `jenis_prestasi` varchar(50) DEFAULT NULL,
  `tingkat_prestasi` varchar(30) DEFAULT NULL,
  `sk_ikatan_dinas` varchar(50) DEFAULT NULL,
  `instansi_sponsor` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `table_pendaftaran`
--

INSERT INTO `table_pendaftaran` (`id_pendaftaran`, `nama_calon`, `asal_sekolah`, `nilai_ujian`, `biaya_pendaftaran_dasar`, `jalur_pendaftaran`, `pilihan_prodi`, `lokasi_kampus`, `jenis_prestasi`, `tingkat_prestasi`, `sk_ikatan_dinas`, `instansi_sponsor`) VALUES
(1, 'Umar Syarif', 'SMAN 2 Surabaya', 83.75, 250000.00, 'regular', 'TRPL', 'Kampus Utama', NULL, NULL, NULL, NULL),
(2, 'Vina Panduwinata', 'SMKN 1 Yogyakarta', 79.90, 250000.00, 'regular', 'Informatika', 'Kampus B', NULL, NULL, NULL, NULL),
(3, 'Wahyu Hidayat', 'SMAN 4 Medan', 86.40, 250000.00, 'regular', 'Sistem Informasi', 'Kampus Utama', NULL, NULL, NULL, NULL),
(4, 'Xena Alexandra', 'SMA Citra Kasih', 88.10, 250000.00, 'regular', 'TRPL', 'Kampus C', NULL, NULL, NULL, NULL),
(5, 'Yandi Supriadi', 'SMKN 3 Denpasar', 74.50, 250000.00, 'regular', 'Teknik Elektro', 'Kampus B', NULL, NULL, NULL, NULL),
(6, 'Zaskia Gotik', 'SMAN 1 Cikarang', 80.25, 250000.00, 'regular', 'Informatika', 'Kampus Utama', NULL, NULL, NULL, NULL),
(7, 'Achmad Efendi', 'SMA Muhammadiyah 1', 82.90, 250000.00, 'regular', 'Sistem Informasi', 'Kampus Utama', NULL, NULL, NULL, NULL),
(8, 'Bagas Adi', 'SMA Ragunan Jakarta', 85.00, 150000.00, 'prestasi', NULL, NULL, 'Juara 1 Sepakbola Nasional', 'Nasional', NULL, NULL),
(9, 'Chandra Wijaya', 'SMAN 3 Pasuruan', 93.40, 150000.00, 'prestasi', NULL, NULL, 'Olimpiade Kimia', 'Nasional', NULL, NULL),
(10, 'Dinda Kirana', 'SMAN 70 Jakarta', 91.15, 150000.00, 'prestasi', NULL, NULL, 'Fls2n Tari Kreasi', 'Provinsi', NULL, NULL),
(11, 'Eka Ramdani', 'SMKN 1 Bandung', 88.50, 150000.00, 'prestasi', NULL, NULL, 'Hackathon Cyber Security', 'Nasional', NULL, NULL),
(12, 'Fitri Tropica', 'SMA Taruna Bakti', 96.00, 150000.00, 'prestasi', NULL, NULL, 'Debat Konstitusi', 'Internasional', NULL, NULL),
(13, 'Genta Buana', 'SMAN 1 Palembang', 87.30, 150000.00, 'prestasi', NULL, NULL, 'Juara 2 Pencak Silat', 'Provinsi', NULL, NULL),
(14, 'Hendra Setiawan', 'SMAK 1 Penabur', 97.20, 150000.00, 'prestasi', NULL, NULL, 'Olimpiade Informatika', 'Internasional', NULL, NULL),
(15, 'Irfan Bachdim', 'SMAN 1 Malang', 85.60, 0.00, 'kedinasan', NULL, NULL, NULL, NULL, 'SK-501/KD/2026', 'Badan Meteorologi Klimatologi Geofisika'),
(16, 'Julia Perez', 'SMAN 14 Jakarta', 88.20, 0.00, 'kedinasan', NULL, NULL, NULL, NULL, 'SK-602/KD/2026', 'Kementerian Pertahanan'),
(17, 'Kurnia Meiga', 'SMKN 2 Semarang', 83.10, 0.00, 'kedinasan', NULL, NULL, NULL, NULL, 'SK-703/KD/2026', 'Lembaga Ketahanan Nasional'),
(18, 'Lulu Tobing', 'SMAN 1 Medan', 89.70, 0.00, 'kedinasan', NULL, NULL, NULL, NULL, 'SK-804/KD/2026', 'Kementerian Luar Negeri'),
(19, 'Maman Abdurrahman', 'SMAN 4 Jayapura', 82.45, 0.00, 'kedinasan', NULL, NULL, NULL, NULL, 'SK-905/KD/2026', 'Pemerintah Daerah Papua'),
(20, 'Nabila Syakieb', 'SMA Al-Azhar Bogor', 91.00, 0.00, 'kedinasan', NULL, NULL, NULL, NULL, 'SK-106/KD/2026', 'Kementerian Keuangan'),
(21, 'Omesh Ananda', 'SMAN 1 Sukabumi', 84.80, 0.00, 'kedinasan', NULL, NULL, NULL, NULL, 'SK-207/KD/2026', 'Kementerian Hukum dan HAM');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `table_pendaftaran`
--
ALTER TABLE `table_pendaftaran`
  ADD PRIMARY KEY (`id_pendaftaran`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `table_pendaftaran`
--
ALTER TABLE `table_pendaftaran`
  MODIFY `id_pendaftaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
