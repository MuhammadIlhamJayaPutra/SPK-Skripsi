-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 10 Feb 2026 pada 13.35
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
-- Database: `spk_bantuan_sosial`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `calculation_log`
--

CREATE TABLE `calculation_log` (
  `id` int(11) NOT NULL,
  `iteration` int(11) NOT NULL COMMENT 'Iteration number in tree building',
  `node_id` varchar(50) DEFAULT NULL COMMENT 'Node being processed',
  `atribut` varchar(50) NOT NULL COMMENT 'Attribute being evaluated',
  `entropy` decimal(10,6) DEFAULT NULL COMMENT 'Entropy value',
  `information_gain` decimal(10,6) DEFAULT NULL COMMENT 'Information Gain value',
  `split_info` decimal(10,6) DEFAULT NULL COMMENT 'Split Information value',
  `gain_ratio` decimal(10,6) DEFAULT NULL COMMENT 'Gain Ratio value',
  `selected_as_node` tinyint(1) DEFAULT 0 COMMENT 'Was this attribute selected as node?',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `calculation_log`
--

INSERT INTO `calculation_log` (`id`, `iteration`, `node_id`, `atribut`, `entropy`, `information_gain`, `split_info`, `gain_ratio`, `selected_as_node`, `created_at`) VALUES
(1, 1, NULL, 'penghasilan', 0.985228, 0.359879, 1.530619, 0.235120, 0, '2026-02-10 12:24:17'),
(2, 1, NULL, 'jumlah_tanggungan', 0.985228, 0.125096, 1.492614, 0.083810, 0, '2026-02-10 12:24:17'),
(3, 1, NULL, 'status_pekerjaan', 0.985228, 0.706647, 1.530619, 0.461674, 1, '2026-02-10 12:24:17'),
(4, 2, NULL, 'penghasilan', 0.650022, 0.109170, 0.918296, 0.118884, 0, '2026-02-10 12:24:17'),
(5, 2, NULL, 'jumlah_tanggungan', 0.650022, 0.190875, 1.459148, 0.130812, 1, '2026-02-10 12:24:17'),
(6, 3, NULL, 'penghasilan', 0.918296, 0.251629, 0.918296, 0.274018, 1, '2026-02-10 12:24:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_latih`
--

CREATE TABLE `data_latih` (
  `id` int(11) NOT NULL,
  `nama_warga` varchar(100) DEFAULT NULL COMMENT 'Opsional - untuk reference',
  `penghasilan` enum('Rendah','Sedang','Tinggi') NOT NULL,
  `jumlah_tanggungan` enum('Sedikit','Sedang','Banyak') NOT NULL,
  `status_pekerjaan` enum('Tetap','Tidak Tetap','Tidak Bekerja') NOT NULL,
  `keputusan` enum('Layak','Tidak Layak') NOT NULL COMMENT 'Ground truth label',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_latih`
--

INSERT INTO `data_latih` (`id`, `nama_warga`, `penghasilan`, `jumlah_tanggungan`, `status_pekerjaan`, `keputusan`, `created_at`) VALUES
(1, 'Agus Salim', 'Rendah', 'Banyak', 'Tidak Bekerja', 'Layak', '2026-01-22 12:58:41'),
(2, 'Ratna Sari', 'Rendah', 'Banyak', 'Tidak Tetap', 'Layak', '2026-01-22 12:58:41'),
(3, 'Joko Santoso', 'Rendah', 'Sedang', 'Tidak Tetap', 'Layak', '2026-01-22 12:58:41'),
(4, 'Lastri Wati', 'Rendah', 'Banyak', 'Tidak Bekerja', 'Layak', '2026-01-22 12:58:41'),
(5, 'Wati Suryani', 'Rendah', 'Sedikit', 'Tidak Tetap', 'Layak', '2026-01-22 12:58:41'),
(6, 'Budi Hartono', 'Tinggi', 'Sedikit', 'Tetap', 'Tidak Layak', '2026-01-22 12:58:41'),
(7, 'Siska Dewi', 'Tinggi', 'Sedang', 'Tetap', 'Tidak Layak', '2026-01-22 12:58:41'),
(8, 'Herman Wijaya', 'Sedang', 'Sedikit', 'Tetap', 'Tidak Layak', '2026-01-22 12:58:41'),
(9, 'Hendra Gunawan', 'Tinggi', 'Banyak', 'Tetap', 'Tidak Layak', '2026-01-22 12:58:41'),
(10, 'Dedi Kurniawan', 'Sedang', 'Sedikit', 'Tetap', 'Tidak Layak', '2026-01-22 12:58:41'),
(11, 'Andi Prasetyo', 'Sedang', 'Banyak', 'Tidak Tetap', 'Layak', '2026-01-22 12:58:41'),
(12, 'Nina Kartika', 'Sedang', 'Sedang', 'Tidak Tetap', 'Layak', '2026-01-22 12:58:41'),
(13, 'Sri Mulyani', 'Sedang', 'Banyak', 'Tidak Bekerja', 'Layak', '2026-01-22 12:58:41'),
(14, 'Muhammad Ikbal', 'Rendah', 'Banyak', 'Tidak Tetap', 'Layak', '2026-02-10 11:45:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_warga`
--

CREATE TABLE `data_warga` (
  `id` int(11) NOT NULL,
  `nama_warga` varchar(100) NOT NULL,
  `penghasilan` enum('Rendah','Sedang','Tinggi') NOT NULL,
  `jumlah_tanggungan` enum('Sedikit','Sedang','Banyak') NOT NULL,
  `status_pekerjaan` enum('Tetap','Tidak Tetap','Tidak Bekerja') NOT NULL,
  `keputusan` enum('Layak','Tidak Layak') DEFAULT NULL COMMENT 'Auto-classified by C4.5',
  `rule_applied` text DEFAULT NULL COMMENT 'IF-THEN rule used for classification',
  `confidence` decimal(5,2) DEFAULT NULL COMMENT 'Classification confidence percentage',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_warga`
--

INSERT INTO `data_warga` (`id`, `nama_warga`, `penghasilan`, `jumlah_tanggungan`, `status_pekerjaan`, `keputusan`, `rule_applied`, `confidence`, `created_at`, `updated_at`) VALUES
(1, 'IRWAN UMAR, S.E', 'Sedang', 'Sedikit', 'Tetap', 'Tidak Layak', 'IF status_pekerjaan = \'Tetap\' THEN Keputusan = \'Tidak Layak\'', 35.71, '2026-02-04 12:31:22', '2026-02-10 12:24:17'),
(2, 'Muhammad Ikbal', 'Rendah', 'Sedikit', 'Tetap', 'Tidak Layak', 'IF status_pekerjaan = \'Tetap\' THEN Keputusan = \'Tidak Layak\'', 38.46, '2026-02-04 12:32:34', '2026-02-04 12:32:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `decision_tree_model`
--

CREATE TABLE `decision_tree_model` (
  `id` int(11) NOT NULL,
  `node_id` varchar(50) NOT NULL COMMENT 'Unique identifier for node (e.g., root, root_Rendah)',
  `parent_node_id` varchar(50) DEFAULT NULL COMMENT 'Parent node ID (NULL for root)',
  `atribut` varchar(50) DEFAULT NULL COMMENT 'Attribute name (NULL for leaf nodes)',
  `nilai_atribut` varchar(50) DEFAULT NULL COMMENT 'Attribute value (edge label)',
  `is_leaf` tinyint(1) DEFAULT 0,
  `keputusan` enum('Layak','Tidak Layak') DEFAULT NULL COMMENT 'Decision (only for leaf nodes)',
  `confidence` decimal(5,2) DEFAULT NULL COMMENT 'Confidence percentage',
  `samples` int(11) DEFAULT NULL COMMENT 'Number of training samples in this node',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `decision_tree_model`
--

INSERT INTO `decision_tree_model` (`id`, `node_id`, `parent_node_id`, `atribut`, `nilai_atribut`, `is_leaf`, `keputusan`, `confidence`, `samples`, `created_at`) VALUES
(1, 'root', NULL, 'status_pekerjaan', NULL, 0, NULL, NULL, 14, '2026-02-10 12:24:17'),
(2, 'root_TidakBekerja', 'root', NULL, 'Tidak Bekerja', 1, 'Layak', 21.43, 3, '2026-02-10 12:24:17'),
(3, 'root_TidakTetap', 'root', 'jumlah_tanggungan', 'Tidak Tetap', 0, NULL, NULL, 6, '2026-02-10 12:24:17'),
(4, 'root_TidakTetap_Banyak', 'root_TidakTetap', 'penghasilan', 'Banyak', 0, NULL, NULL, 3, '2026-02-10 12:24:17'),
(5, 'root_TidakTetap_Banyak_Rendah', 'root_TidakTetap_Banyak', NULL, 'Rendah', 1, 'Layak', 14.29, 2, '2026-02-10 12:24:17'),
(6, 'root_TidakTetap_Banyak_Sedang', 'root_TidakTetap_Banyak', NULL, 'Sedang', 1, 'Layak', 7.14, 1, '2026-02-10 12:24:17'),
(7, 'root_TidakTetap_Sedang', 'root_TidakTetap', NULL, 'Sedang', 1, 'Layak', 14.29, 2, '2026-02-10 12:24:17'),
(8, 'root_TidakTetap_Sedikit', 'root_TidakTetap', NULL, 'Sedikit', 1, 'Layak', 7.14, 1, '2026-02-10 12:24:17'),
(9, 'root_Tetap', 'root', NULL, 'Tetap', 1, 'Tidak Layak', 35.71, 5, '2026-02-10 12:24:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rules`
--

CREATE TABLE `rules` (
  `id` int(11) NOT NULL,
  `rule_text` text NOT NULL COMMENT 'Human-readable IF-THEN rule',
  `conditions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL COMMENT 'Array of conditions: [{attr: "penghasilan", value: "Rendah"}]' CHECK (json_valid(`conditions`)),
  `conclusion` enum('Layak','Tidak Layak') NOT NULL,
  `support` int(11) DEFAULT 0 COMMENT 'Number of training samples matching this rule',
  `confidence` decimal(5,2) DEFAULT NULL COMMENT 'Rule confidence percentage',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rules`
--

INSERT INTO `rules` (`id`, `rule_text`, `conditions`, `conclusion`, `support`, `confidence`, `created_at`) VALUES
(1, 'IF status_pekerjaan = \'Tidak Bekerja\' THEN Keputusan = \'Layak\'', '[\"status_pekerjaan = \'Tidak Bekerja\'\"]', 'Layak', 3, 21.43, '2026-02-10 11:46:22'),
(2, 'IF status_pekerjaan = \'Tidak Tetap\' AND jumlah_tanggungan = \'Banyak\' AND penghasilan = \'Rendah\' THEN Keputusan = \'Layak\'', '[\"status_pekerjaan = \'Tidak Tetap\'\",\"jumlah_tanggungan = \'Banyak\'\",\"penghasilan = \'Rendah\'\"]', 'Layak', 2, 14.29, '2026-02-10 11:46:22'),
(3, 'IF status_pekerjaan = \'Tidak Tetap\' AND jumlah_tanggungan = \'Banyak\' AND penghasilan = \'Sedang\' THEN Keputusan = \'Layak\'', '[\"status_pekerjaan = \'Tidak Tetap\'\",\"jumlah_tanggungan = \'Banyak\'\",\"penghasilan = \'Sedang\'\"]', 'Layak', 1, 7.14, '2026-02-10 11:46:22'),
(4, 'IF status_pekerjaan = \'Tidak Tetap\' AND jumlah_tanggungan = \'Sedang\' THEN Keputusan = \'Layak\'', '[\"status_pekerjaan = \'Tidak Tetap\'\",\"jumlah_tanggungan = \'Sedang\'\"]', 'Layak', 2, 14.29, '2026-02-10 11:46:22'),
(5, 'IF status_pekerjaan = \'Tidak Tetap\' AND jumlah_tanggungan = \'Sedikit\' THEN Keputusan = \'Layak\'', '[\"status_pekerjaan = \'Tidak Tetap\'\",\"jumlah_tanggungan = \'Sedikit\'\"]', 'Layak', 1, 7.14, '2026-02-10 11:46:22'),
(6, 'IF status_pekerjaan = \'Tetap\' THEN Keputusan = \'Tidak Layak\'', '[\"status_pekerjaan = \'Tetap\'\"]', 'Tidak Layak', 5, 35.71, '2026-02-10 11:46:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'SHA1 (40 chars) or bcrypt (60 chars)',
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `role` enum('admin') DEFAULT 'admin',
  `password_updated_at` timestamp NULL DEFAULT NULL COMMENT 'Track when password upgraded to bcrypt',
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`user_id`, `username`, `password`, `nama_lengkap`, `role`, `password_updated_at`, `last_login`, `created_at`) VALUES
(1, 'admin', '$2y$10$PQrwNmBzE30VbK2CCa8q7uh3lDtKESlyH9W1LoUyWF4JoGxYV/IDG', 'Administrator', 'admin', '2026-01-22 13:13:04', '2026-02-04 11:18:10', '2026-01-22 12:58:21');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `calculation_log`
--
ALTER TABLE `calculation_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_iteration` (`iteration`),
  ADD KEY `idx_selected` (`selected_as_node`);

--
-- Indeks untuk tabel `data_latih`
--
ALTER TABLE `data_latih`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_keputusan` (`keputusan`);

--
-- Indeks untuk tabel `data_warga`
--
ALTER TABLE `data_warga`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_keputusan` (`keputusan`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indeks untuk tabel `decision_tree_model`
--
ALTER TABLE `decision_tree_model`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `node_id` (`node_id`),
  ADD KEY `idx_node_id` (`node_id`),
  ADD KEY `idx_parent_node_id` (`parent_node_id`),
  ADD KEY `idx_is_leaf` (`is_leaf`);

--
-- Indeks untuk tabel `rules`
--
ALTER TABLE `rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_conclusion` (`conclusion`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `calculation_log`
--
ALTER TABLE `calculation_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `data_latih`
--
ALTER TABLE `data_latih`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `data_warga`
--
ALTER TABLE `data_warga`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `decision_tree_model`
--
ALTER TABLE `decision_tree_model`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `rules`
--
ALTER TABLE `rules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
