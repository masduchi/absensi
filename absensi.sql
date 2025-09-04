-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Sep 2025 pada 18.51
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `absensi`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensi`
--

CREATE TABLE `absensi` (
  `id` int(11) NOT NULL,
  `uid` varchar(32) NOT NULL,
  `nisn` varchar(32) NOT NULL,
  `kelas` varchar(32) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `status` varchar(30) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `status_datang` varchar(32) DEFAULT NULL,
  `waktu_datang` datetime DEFAULT NULL,
  `status_pulang` varchar(32) DEFAULT NULL,
  `waktu_pulang` datetime DEFAULT NULL,
  `alasan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `absensi`
--

INSERT INTO `absensi` (`id`, `uid`, `nisn`, `kelas`, `nama`, `status`, `tanggal`, `status_datang`, `waktu_datang`, `status_pulang`, `waktu_pulang`, `alasan`) VALUES
(1, '1', '7295241625', '11A', 'Ahmad Fauzan', NULL, '2025-08-29', 'Hadir', '2025-08-29 16:37:56', NULL, NULL, ''),
(2, '2', '1906198311', '10B', 'Liya Rahmawati', NULL, '2025-08-29', 'Hadir', '2025-08-29 16:38:01', NULL, NULL, ''),
(3, 'AB388873', '', '', 'Andi Pratama', NULL, '2025-08-29', NULL, NULL, 'pulang', '2025-08-29 17:05:57', NULL),
(4, 'BABBE37B', '', '', 'Agus Salim', NULL, '2025-08-29', NULL, NULL, 'pulang', '2025-08-29 17:05:53', NULL),
(5, 'AB388873', '1428506528', '10C', 'Andi Pratama', NULL, '2025-09-01', 'datang', '2025-09-01 23:06:36', 'pulang', '2025-09-01 22:45:31', NULL),
(6, '', '1897896785', '12C', 'Budi Santoso', NULL, '2025-09-01', 'datang', '2025-09-01 23:06:22', 'pulang', '2025-09-01 23:14:41', NULL),
(7, '', '9984629200', '11B', 'Nina Safitri', NULL, '2025-09-01', NULL, NULL, 'pulang', '2025-09-01 23:16:47', NULL),
(8, 'BABBE37B', '9093806200', '10', 'Agus Salim', NULL, '2025-09-01', 'Hadir', '2025-09-01 23:48:19', NULL, NULL, ''),
(9, '1', '7295241625', '11A', 'Ahmad Fauzan', NULL, '2025-09-01', 'Hadir', '2025-09-01 23:48:50', NULL, NULL, ''),
(10, '', '8684010257', 'XI IPS 1', 'Agus Salim', NULL, '2025-09-03', 'Hadir', '2025-09-03 22:58:54', NULL, NULL, ''),
(11, '', '6708018404', 'X IPS 1', 'Ahmad Fauzan', NULL, '2025-09-03', 'datang', '2025-09-03 23:03:42', 'pulang', '2025-09-03 23:47:36', ''),
(12, '', '5463460672', 'XI IPA 2', 'Andi Pratama', NULL, '2025-09-03', 'Hadir', '2025-09-03 23:46:46', NULL, NULL, '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `name` varchar(64) NOT NULL,
  `value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`name`, `value`) VALUES
('app_favicon', '/public/assets/img/logo.png'),
('app_logo', '/public/assets/img/logo.png'),
('app_name', 'Aplikasi Absensi'),
('earliest_out_time', '23:08'),
('max_late_time', '23:07'),
('shift_end', '23:10'),
('shift_start', '23:00'),
('tol_min', '7'),
('wa_msg_datang', 'Terima kasih {nama} kelas {kelas}, Anda telah absen datang pada {waktu}.'),
('wa_msg_pulang', 'Terima kasih {nama} kelas {kelas}, Anda telah absen pulang pada {waktu}.'),
('wa_url', 'http://wa.smalista.sch.id/send-message');

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nisn` varchar(32) NOT NULL,
  `kelas` varchar(32) NOT NULL,
  `uid` varchar(32) DEFAULT NULL,
  `nomor_hp` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id`, `nama`, `nisn`, `kelas`, `uid`, `nomor_hp`, `created_at`) VALUES
(152, 'Ahmad Fauzan', '6708018404', 'X IPS 1', NULL, '08985646351', '2025-09-03 23:04:35'),
(153, 'Liya Rahmawati', '8606850493', 'XII IPA 2', NULL, '08985646351', '2025-09-03 23:04:46'),
(154, 'Budi Santoso', '1953474732', 'X IPS 1', NULL, '08985646351', '2025-09-03 23:04:46'),
(155, 'Siti Aminah', '5710569989', 'XI IPA 1', NULL, '08985646351', '2025-09-03 23:04:46'),
(156, 'Andi Pratama', '5463460672', 'XI IPA 2', NULL, '08985646351', '2025-09-03 23:04:46'),
(157, 'Rizky Ananda', '7905201912', 'XII IPA 2', NULL, '08985646351', '2025-09-03 23:04:46'),
(158, 'Nina Safitri', '5084801104', 'XII IPA 1', NULL, '08985646351', '2025-09-03 23:04:46'),
(159, 'Dewi Lestari', '3913350927', 'XII IPA 2', NULL, '08985646351', '2025-09-03 23:04:46'),
(160, 'Fajar Nugraha', '9643045426', 'XI IPS 2', NULL, '08985646351', '2025-09-03 23:04:46'),
(161, 'Rina Amelia', '8783239689', 'XII IPA 1', NULL, '08985646351', '2025-09-03 23:04:46'),
(162, 'Hendra Gunawan', '8006962312', 'XII IPS 1', NULL, '08985646351', '2025-09-03 23:04:46'),
(163, 'Ayu Kartika', '9118002515', 'X IPA 2', NULL, '08985646351', '2025-09-03 23:04:46'),
(164, 'Ilham Saputra', '1906014309', 'X IPA 1', NULL, '08985646351', '2025-09-03 23:04:46'),
(165, 'Putri Cahaya', '6703055340', 'XI IPA 1', NULL, '08985646351', '2025-09-03 23:04:46'),
(166, 'Agus Salim', '8684010257', 'XI IPS 1', NULL, '08985646351', '2025-09-03 23:04:46'),
(167, 'Maya Wulandari', '1450797573', 'XII IPS 2', NULL, '08985646351', '2025-09-03 23:04:46'),
(168, 'Dimas Prakoso', '4202547587', 'XII IPS 1', NULL, '08985646351', '2025-09-03 23:04:46'),
(169, 'Fitri Handayani', '9995027444', 'XII IPA 2', NULL, '08985646351', '2025-09-03 23:04:46'),
(170, 'Bayu Kurniawan', '5042142550', 'XI IPS 1', NULL, '08985646351', '2025-09-03 23:04:46'),
(171, 'Sri Wahyuni', '2975086550', 'XII IPS 1', NULL, '08985646351', '2025-09-03 23:04:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `temp_uid`
--

CREATE TABLE `temp_uid` (
  `id` int(11) NOT NULL,
  `uid` varchar(32) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(64) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `role` varchar(32) DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `nama`, `role`) VALUES
(2, 'admin', '$2y$10$RVzIWcIw3yItF5aCvJR3W..WgZ2HOZp2xNls2m4KYLsGJtxl9pyIm', 'Administrator', 'admin'),
(5, 'admin2', '$2y$10$gdtiMer6LEQrIWgO6NI7o.uwk6ctH3kpPZ/O/j.8YALVW9iFTK4oa', 'admin2', 'admin'),
(7, 'admin1', '$2y$10$9e0pyo5/zcB3oOGO9w3wXeuRnOTUkQQAfY3.LHfMf1OiF4XB3GXDK', 'admin1', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`name`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `temp_uid`
--
ALTER TABLE `temp_uid`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=172;

--
-- AUTO_INCREMENT untuk tabel `temp_uid`
--
ALTER TABLE `temp_uid`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
