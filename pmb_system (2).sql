-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 12, 2026 at 04:04 PM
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
-- Database: `pmb_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama_lengkap`, `created_at`) VALUES
(1, 'admin', 'admin123', 'Administrator PMB', '2026-01-17 07:30:50');

-- --------------------------------------------------------

--
-- Table structure for table `calon_mahasiswa`
--

CREATE TABLE `calon_mahasiswa` (
  `id_calon` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `no_kerabat` varchar(20) DEFAULT NULL,
  `alamat` text NOT NULL,
  `asal_sekolah` varchar(100) NOT NULL,
  `jurusan_pilihan` varchar(50) NOT NULL,
  `nomor_test` varchar(20) DEFAULT NULL,
  `status_test` enum('belum_test','lulus','tidak_lulus') DEFAULT 'belum_test',
  `nilai_test` int(11) DEFAULT 0,
  `status_daftar_ulang` enum('belum','sudah') DEFAULT 'belum',
  `nim` varchar(20) DEFAULT NULL,
  `nomor_kerabat` varchar(15) DEFAULT NULL,
  `tanggal_daftar` timestamp NOT NULL DEFAULT current_timestamp(),
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `calon_mahasiswa`
--

INSERT INTO `calon_mahasiswa` (`id_calon`, `nama_lengkap`, `email`, `password`, `no_hp`, `no_kerabat`, `alamat`, `asal_sekolah`, `jurusan_pilihan`, `nomor_test`, `status_test`, `nilai_test`, `status_daftar_ulang`, `nim`, `nomor_kerabat`, `tanggal_daftar`, `foto`) VALUES
(2, 'syafiq', 'syafiq@gmail.com', '123', '0839137218', NULL, 'djaakda', '89', 'Akuntansi', 'TEST20263772', 'lulus', 78, 'sudah', '2026010002', NULL, '2026-01-21 03:00:29', 'foto_2.png'),
(3, 'users', 'user@gmail.com', '123', '081213132222', NULL, 'sladmad', '90', 'Akuntansi', 'TEST20267800', 'lulus', 100, 'sudah', '2026010003', NULL, '2026-01-22 16:56:17', NULL),
(4, 'saya', 'saya@gmail.com', '123', '082917213137163', NULL, 'adajdnajjdsa', '89', 'Teknik Informatika', 'TEST20269631', 'lulus', 89, 'sudah', '2026010004', NULL, '2026-01-29 16:45:33', NULL),
(5, 'kaka', 'kaka@gmail.com', '123', '083173163217', NULL, 'danadada', '999', 'Manajemen', 'TEST20268655', 'lulus', 89, 'sudah', '2026010005', NULL, '2026-01-29 17:15:36', NULL),
(6, 'adik', 'adik@gmail.com', '123', '89198813', NULL, '813717', '78', 'Sistem Informasi', 'TEST20268426', 'lulus', 89, 'sudah', '2026010006', NULL, '2026-01-30 17:52:42', 'foto_6.png'),
(11, 'bagas didit', 'sagab@gmail.com', '123', '0283938', NULL, 'serdfvghjnim', 'defgbhjn', 'Akuntansi', 'TEST20261848', 'lulus', 100, 'sudah', '2026010011', NULL, '2026-02-04 04:10:48', 'foto_11.png'),
(13, 'jia', 'jia@gmail.com', '123', '1234', NULL, 'swdgthyu77', 'edrftghy', 'Manajemen', 'TEST20268188', 'lulus', 100, 'sudah', '2026010013', '0812345678', '2026-02-04 04:33:37', 'foto_13.png'),
(15, 'gaby', 'gaby@gmail.com', '123', '1234123', NULL, 'tfygbuhnjmk', '1234567', 'Teknik Informatika', 'TEST20264467', 'tidak_lulus', 33, 'belum', NULL, NULL, '2026-02-11 01:09:46', NULL),
(16, 'mychia', 'mychia@gmail.com', '123', 'drftgyhujk', '083456789', 'fgvbhnjkm', 'gbhnj', 'Teknik Informatika', 'PMB-2026-4041', 'lulus', 70, 'sudah', '2026010016', NULL, '2026-02-11 01:37:37', 'foto_16.png'),
(17, 'gebi', 'gebi@hotmail.com', '00554', '0888878997', '234567890', 'kepo bat', 'smk 26', 'Sistem Informasi', 'PMB-2026-7803', 'lulus', 100, 'sudah', '2026010017', NULL, '2026-02-25 05:38:40', 'foto_17.png');

-- --------------------------------------------------------

--
-- Table structure for table `hasil_test`
--

CREATE TABLE `hasil_test` (
  `id_hasil` int(11) NOT NULL,
  `id_calon` int(11) NOT NULL,
  `id_soal` int(11) NOT NULL,
  `jawaban_user` char(1) DEFAULT NULL,
  `benar` tinyint(1) DEFAULT 0,
  `waktu_jawab` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hasil_test`
--

INSERT INTO `hasil_test` (`id_hasil`, `id_calon`, `id_soal`, `jawaban_user`, `benar`, `waktu_jawab`) VALUES
(10, 3, 2, 'b', 1, '2026-01-22 17:03:46'),
(11, 3, 3, 'c', 1, '2026-01-22 17:03:46'),
(12, 3, 4, 'd', 1, '2026-01-22 17:03:46'),
(13, 3, 5, 'b', 1, '2026-01-22 17:03:46'),
(14, 3, 6, 'b', 1, '2026-01-22 17:03:46'),
(15, 3, 7, 'b', 1, '2026-01-22 17:03:46'),
(16, 3, 8, 'b', 1, '2026-01-22 17:03:46'),
(17, 3, 9, 'a', 1, '2026-01-22 17:03:46'),
(18, 3, 10, 'a', 1, '2026-01-22 17:03:46'),
(19, 4, 2, 'b', 1, '2026-01-29 16:48:19'),
(20, 4, 3, 'c', 1, '2026-01-29 16:48:20'),
(21, 4, 4, 'd', 1, '2026-01-29 16:48:20'),
(22, 4, 5, 'b', 1, '2026-01-29 16:48:20'),
(23, 4, 6, 'b', 1, '2026-01-29 16:48:20'),
(24, 4, 7, 'b', 1, '2026-01-29 16:48:20'),
(25, 4, 8, 'a', 0, '2026-01-29 16:48:20'),
(26, 4, 9, 'a', 1, '2026-01-29 16:48:20'),
(27, 4, 10, 'a', 1, '2026-01-29 16:48:20'),
(28, 5, 2, 'b', 1, '2026-01-29 17:16:31'),
(29, 5, 3, 'c', 1, '2026-01-29 17:16:31'),
(30, 5, 4, 'd', 1, '2026-01-29 17:16:31'),
(31, 5, 5, 'b', 1, '2026-01-29 17:16:31'),
(32, 5, 6, 'b', 1, '2026-01-29 17:16:31'),
(33, 5, 7, 'b', 1, '2026-01-29 17:16:31'),
(34, 5, 8, 'a', 0, '2026-01-29 17:16:31'),
(35, 5, 9, 'a', 1, '2026-01-29 17:16:31'),
(36, 5, 10, 'a', 1, '2026-01-29 17:16:31'),
(37, 6, 2, 'b', 1, '2026-01-30 17:54:32'),
(38, 6, 3, 'c', 1, '2026-01-30 17:54:32'),
(39, 6, 4, 'd', 1, '2026-01-30 17:54:32'),
(40, 6, 5, 'b', 1, '2026-01-30 17:54:32'),
(41, 6, 6, 'b', 1, '2026-01-30 17:54:32'),
(42, 6, 7, 'b', 1, '2026-01-30 17:54:32'),
(43, 6, 8, 'a', 0, '2026-01-30 17:54:32'),
(44, 6, 9, 'a', 1, '2026-01-30 17:54:32'),
(45, 6, 10, 'a', 1, '2026-01-30 17:54:32'),
(46, 2, 2, 'b', 1, '2026-01-30 18:58:35'),
(47, 2, 3, 'c', 1, '2026-01-30 18:58:35'),
(48, 2, 4, 'd', 1, '2026-01-30 18:58:35'),
(49, 2, 5, 'b', 1, '2026-01-30 18:58:35'),
(50, 2, 6, 'c', 0, '2026-01-30 18:58:35'),
(51, 2, 7, 'b', 1, '2026-01-30 18:58:35'),
(52, 2, 8, 'b', 1, '2026-01-30 18:58:35'),
(53, 2, 9, 'd', 0, '2026-01-30 18:58:35'),
(54, 2, 10, 'a', 1, '2026-01-30 18:58:35'),
(55, 11, 2, 'b', 1, '2026-02-04 04:14:26'),
(56, 11, 3, 'c', 1, '2026-02-04 04:14:26'),
(57, 11, 4, 'd', 1, '2026-02-04 04:14:26'),
(58, 11, 5, 'b', 1, '2026-02-04 04:14:26'),
(59, 11, 6, 'b', 1, '2026-02-04 04:14:26'),
(60, 11, 7, 'b', 1, '2026-02-04 04:14:26'),
(61, 11, 8, 'b', 1, '2026-02-04 04:14:26'),
(62, 11, 9, 'a', 1, '2026-02-04 04:14:26'),
(63, 11, 10, 'a', 1, '2026-02-04 04:14:26'),
(64, 13, 2, 'b', 1, '2026-02-04 04:34:28'),
(65, 13, 3, 'c', 1, '2026-02-04 04:34:28'),
(66, 13, 4, 'd', 1, '2026-02-04 04:34:28'),
(67, 13, 5, 'b', 1, '2026-02-04 04:34:28'),
(68, 13, 6, 'b', 1, '2026-02-04 04:34:28'),
(69, 13, 7, 'b', 1, '2026-02-04 04:34:28'),
(70, 13, 8, 'b', 1, '2026-02-04 04:34:28'),
(71, 13, 9, 'a', 1, '2026-02-04 04:34:28'),
(72, 13, 10, 'a', 1, '2026-02-04 04:34:28'),
(73, 15, 2, 'a', 0, '2026-02-11 01:26:33'),
(74, 15, 3, 'c', 1, '2026-02-11 01:26:33'),
(75, 15, 4, 'a', 0, '2026-02-11 01:26:33'),
(76, 15, 5, 'a', 0, '2026-02-11 01:26:33'),
(77, 15, 6, 'a', 0, '2026-02-11 01:26:33'),
(78, 15, 7, 'a', 0, '2026-02-11 01:26:33'),
(79, 15, 8, 'a', 0, '2026-02-11 01:26:33'),
(80, 15, 9, 'a', 1, '2026-02-11 01:26:33'),
(81, 15, 10, 'a', 1, '2026-02-11 01:26:33'),
(82, 16, 2, 'b', 1, '2026-02-11 06:52:10'),
(83, 16, 3, 'c', 1, '2026-02-11 06:52:10'),
(84, 16, 4, 'd', 1, '2026-02-11 06:52:10'),
(85, 16, 5, 'b', 1, '2026-02-11 06:52:10'),
(86, 16, 6, 'c', 0, '2026-02-11 06:52:10'),
(87, 16, 7, 'b', 1, '2026-02-11 06:52:10'),
(88, 16, 8, 'c', 0, '2026-02-11 06:52:10'),
(89, 16, 9, 'd', 0, '2026-02-11 06:52:10'),
(90, 16, 10, 'a', 1, '2026-02-11 06:52:10'),
(91, 16, 14, 'd', 1, '2026-02-11 06:52:10'),
(92, 17, 2, 'b', 1, '2026-02-25 05:42:04'),
(93, 17, 3, 'c', 1, '2026-02-25 05:42:04'),
(94, 17, 4, 'd', 1, '2026-02-25 05:42:04'),
(95, 17, 5, 'b', 1, '2026-02-25 05:42:04'),
(96, 17, 6, 'b', 1, '2026-02-25 05:42:04'),
(97, 17, 7, 'b', 1, '2026-02-25 05:42:04'),
(98, 17, 8, 'b', 1, '2026-02-25 05:42:04'),
(99, 17, 9, 'a', 1, '2026-02-25 05:42:04'),
(100, 17, 10, 'a', 1, '2026-02-25 05:42:04'),
(101, 17, 14, 'd', 1, '2026-02-25 05:42:04');

-- --------------------------------------------------------

--
-- Table structure for table `soal_test`
--

CREATE TABLE `soal_test` (
  `id_soal` int(11) NOT NULL,
  `pertanyaan` text NOT NULL,
  `pilihan_a` varchar(255) NOT NULL,
  `pilihan_b` varchar(255) NOT NULL,
  `pilihan_c` varchar(255) NOT NULL,
  `pilihan_d` varchar(255) NOT NULL,
  `jawaban_benar` char(1) NOT NULL,
  `kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `soal_test`
--

INSERT INTO `soal_test` (`id_soal`, `pertanyaan`, `pilihan_a`, `pilihan_b`, `pilihan_c`, `pilihan_d`, `jawaban_benar`, `kategori`) VALUES
(2, 'Berapa hasil dari 15 + 25?', '35', '40', '45', '50', 'b', 'Matematika'),
(3, 'Apa ibukota Indonesia?', 'Bandung', 'Surabaya', 'Jakarta', 'Medan', 'c', 'Geografi'),
(4, 'Bahasa pemrograman untuk web adalah?', 'Java', 'Python', 'C++', 'PHP', 'd', 'TIK'),
(5, 'Planet terdekat dengan matahari?', 'Venus', 'Merkurius', 'Bumi', 'Mars', 'b', 'Sains'),
(6, 'Organisasi ASEAN didirikan tahun?', '1945', '1967', '1970', '1980', 'b', 'Sejarah'),
(7, 'Hasil dari 8 x 7 adalah?', '54', '56', '58', '60', 'b', 'Matematika'),
(8, 'Laut terluas di Indonesia?', 'Laut Jawa', 'Laut Banda', 'Laut Arafuru', 'Laut Sulawesi', 'b', 'Geografi'),
(9, 'HTML adalah singkatan dari?', 'Hyper Text Markup Language', 'High Tech Modern Language', 'Home Tool Markup Language', 'Hyperlinks Text Mark Language', 'a', 'TIK'),
(10, 'Rumus kimia air adalah?', 'H2O', 'CO2', 'O2', 'H2SO4', 'a', 'Sains'),
(14, 'tebak boboiboy fav admin', 'air', 'api', 'tanah', 'petir', 'd', 'Sains');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `calon_mahasiswa`
--
ALTER TABLE `calon_mahasiswa`
  ADD PRIMARY KEY (`id_calon`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `nomor_test` (`nomor_test`),
  ADD UNIQUE KEY `nim` (`nim`);

--
-- Indexes for table `hasil_test`
--
ALTER TABLE `hasil_test`
  ADD PRIMARY KEY (`id_hasil`),
  ADD KEY `id_calon` (`id_calon`),
  ADD KEY `id_soal` (`id_soal`);

--
-- Indexes for table `soal_test`
--
ALTER TABLE `soal_test`
  ADD PRIMARY KEY (`id_soal`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `calon_mahasiswa`
--
ALTER TABLE `calon_mahasiswa`
  MODIFY `id_calon` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `hasil_test`
--
ALTER TABLE `hasil_test`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `soal_test`
--
ALTER TABLE `soal_test`
  MODIFY `id_soal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `hasil_test`
--
ALTER TABLE `hasil_test`
  ADD CONSTRAINT `hasil_test_ibfk_1` FOREIGN KEY (`id_calon`) REFERENCES `calon_mahasiswa` (`id_calon`) ON DELETE CASCADE,
  ADD CONSTRAINT `hasil_test_ibfk_2` FOREIGN KEY (`id_soal`) REFERENCES `soal_test` (`id_soal`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
