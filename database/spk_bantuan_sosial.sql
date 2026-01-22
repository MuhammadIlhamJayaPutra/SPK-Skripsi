-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Waktu pembuatan: 09 Jan 2026 pada 08.28
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.29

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
(1, 1, NULL, 'penghasilan', 0.998846, 0.537598, 1.555040, 0.345713, 0, '2026-01-07 10:25:38'),
(2, 1, NULL, 'jumlah_tanggungan', 0.998846, 0.214628, 1.580879, 0.135765, 0, '2026-01-07 10:25:38'),
(3, 1, NULL, 'status_pekerjaan', 0.998846, 0.495914, 1.491258, 0.332548, 0, '2026-01-07 10:25:38'),
(4, 1, NULL, 'kondisi_rumah', 0.998846, 0.748924, 1.556969, 0.481014, 1, '2026-01-07 10:25:38'),
(5, 1, NULL, 'kepemilikan_aset', 0.998846, 0.748924, 1.566356, 0.478131, 0, '2026-01-07 10:25:38'),
(6, 2, NULL, 'penghasilan', 0.961237, 0.749322, 1.526235, 0.490961, 0, '2026-01-07 10:25:38'),
(7, 2, NULL, 'jumlah_tanggungan', 0.961237, 0.269201, 1.295738, 0.207759, 0, '2026-01-07 10:25:38'),
(8, 2, NULL, 'status_pekerjaan', 0.961237, 0.383562, 1.460485, 0.262626, 0, '2026-01-07 10:25:38'),
(9, 2, NULL, 'kepemilikan_aset', 0.961237, 0.749322, 1.526235, 0.490961, 1, '2026-01-07 10:25:38'),
(10, 3, NULL, 'penghasilan', 0.918296, 0.918296, 1.584963, 0.579380, 1, '2026-01-07 10:25:38'),
(11, 3, NULL, 'jumlah_tanggungan', 0.918296, 0.000000, 0.000000, 0.000000, 0, '2026-01-07 10:25:38'),
(12, 3, NULL, 'status_pekerjaan', 0.918296, 0.251629, 0.918296, 0.274018, 0, '2026-01-07 10:25:38');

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
  `kondisi_rumah` enum('Layak','Kurang Layak','Tidak Layak') NOT NULL,
  `kepemilikan_aset` enum('Tidak Ada','Sedikit','Banyak') DEFAULT 'Tidak Ada',
  `keputusan` enum('Layak','Tidak Layak') NOT NULL COMMENT 'Ground truth label',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_latih`
--

INSERT INTO `data_latih` (`id`, `nama_warga`, `penghasilan`, `jumlah_tanggungan`, `status_pekerjaan`, `kondisi_rumah`, `kepemilikan_aset`, `keputusan`, `created_at`) VALUES
(1, 'Budi Santoso', 'Rendah', 'Banyak', 'Tidak Bekerja', 'Tidak Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(2, 'Siti Aminah', 'Rendah', 'Banyak', 'Tidak Tetap', 'Tidak Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(3, 'Ahmad Yani', 'Rendah', 'Banyak', 'Tidak Tetap', 'Kurang Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(4, 'Dewi Lestari', 'Rendah', 'Sedang', 'Tidak Bekerja', 'Tidak Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(5, 'Eko Prasetyo', 'Rendah', 'Banyak', 'Tidak Tetap', 'Tidak Layak', 'Sedikit', 'Layak', '2026-01-07 10:24:49'),
(6, 'Yuni Astuti', 'Rendah', 'Sedang', 'Tidak Tetap', 'Kurang Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(7, 'Tono Sumarno', 'Rendah', 'Sedang', 'Tidak Bekerja', 'Tidak Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(8, 'Rina Melati', 'Rendah', 'Sedikit', 'Tidak Tetap', 'Tidak Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(9, 'Hadi Wijaya', 'Rendah', 'Banyak', 'Tetap', 'Kurang Layak', 'Sedikit', 'Layak', '2026-01-07 10:24:49'),
(10, 'Sri Wahyuni', 'Rendah', 'Sedang', 'Tidak Tetap', 'Tidak Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(11, 'Agus Salim', 'Rendah', 'Banyak', 'Tidak Bekerja', 'Kurang Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(12, 'Bambang Susilo', 'Rendah', 'Sedang', 'Tetap', 'Tidak Layak', 'Sedikit', 'Layak', '2026-01-07 10:24:49'),
(13, 'Nur Hidayah', 'Rendah', 'Banyak', 'Tidak Tetap', 'Tidak Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(14, 'Joko Widodo', 'Rendah', 'Sedikit', 'Tidak Bekerja', 'Tidak Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(15, 'Sari Dewi', 'Rendah', 'Sedang', 'Tidak Tetap', 'Kurang Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(16, 'Dedi Kurniawan', 'Rendah', 'Banyak', 'Tidak Bekerja', 'Tidak Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(17, 'Maya Sari', 'Rendah', 'Sedang', 'Tidak Tetap', 'Tidak Layak', 'Sedikit', 'Layak', '2026-01-07 10:24:49'),
(18, 'Rudi Hartono', 'Rendah', 'Banyak', 'Tidak Tetap', 'Kurang Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(19, 'Zainal Abidin', 'Rendah', 'Sedikit', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(20, 'Hendra Gunawan', 'Tinggi', 'Sedikit', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(21, 'Mega Putri', 'Tinggi', 'Sedang', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(22, 'Budi Santosa', 'Tinggi', 'Banyak', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(23, 'Diana Puspita', 'Tinggi', 'Sedikit', 'Tidak Tetap', 'Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(24, 'Eko Yulianto', 'Tinggi', 'Sedang', 'Tetap', 'Kurang Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(25, 'Fauzi Rahman', 'Tinggi', 'Sedikit', 'Tetap', 'Layak', 'Sedikit', 'Tidak Layak', '2026-01-07 10:24:49'),
(26, 'Gita Savitri', 'Tinggi', 'Banyak', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(27, 'Hasan Basri', 'Tinggi', 'Sedikit', 'Tidak Tetap', 'Kurang Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(28, 'Indah Permata', 'Tinggi', 'Sedang', 'Tetap', 'Layak', 'Sedikit', 'Tidak Layak', '2026-01-07 10:24:49'),
(29, 'Jaka Sembung', 'Tinggi', 'Sedikit', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(30, 'Kartika Sari', 'Tinggi', 'Sedang', 'Tidak Tetap', 'Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(31, 'Lukman Hakim', 'Tinggi', 'Banyak', 'Tetap', 'Kurang Layak', 'Sedikit', 'Tidak Layak', '2026-01-07 10:24:49'),
(32, 'Mira Susanti', 'Tinggi', 'Sedikit', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(33, 'Nanda Pratama', 'Tinggi', 'Sedang', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(34, 'Oka Wijaya', 'Tinggi', 'Sedikit', 'Tidak Tetap', 'Layak', 'Sedikit', 'Tidak Layak', '2026-01-07 10:24:49'),
(35, 'Putri Ayu', 'Tinggi', 'Banyak', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(36, 'Qori Sandika', 'Tinggi', 'Sedang', 'Tetap', 'Kurang Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(37, 'Ratna Dewi', 'Tinggi', 'Sedikit', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(38, 'Sandi Firmansyah', 'Tinggi', 'Banyak', 'Tidak Tetap', 'Tidak Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(39, 'Tari Wulandari', 'Sedang', 'Sedikit', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(40, 'Umar Bakri', 'Sedang', 'Sedikit', 'Tetap', 'Layak', 'Sedikit', 'Tidak Layak', '2026-01-07 10:24:49'),
(41, 'Vina Astuti', 'Sedang', 'Sedang', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(42, 'Wawan Setiawan', 'Sedang', 'Sedikit', 'Tidak Tetap', 'Layak', 'Sedikit', 'Tidak Layak', '2026-01-07 10:24:49'),
(43, 'Xena Maharani', 'Sedang', 'Sedang', 'Tetap', 'Kurang Layak', 'Banyak', 'Tidak Layak', '2026-01-07 10:24:49'),
(44, 'Yoga Pratama', 'Sedang', 'Sedikit', 'Tetap', 'Layak', 'Sedikit', 'Tidak Layak', '2026-01-07 10:24:49'),
(45, 'Ani Yudhoyono', 'Sedang', 'Sedang', 'Tetap', 'Layak', 'Sedikit', 'Tidak Layak', '2026-01-07 10:24:49'),
(46, 'Bima Sakti', 'Sedang', 'Banyak', 'Tidak Bekerja', 'Tidak Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(47, 'Citra Kirana', 'Sedang', 'Banyak', 'Tidak Tetap', 'Tidak Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(48, 'Doni Saputra', 'Sedang', 'Banyak', 'Tidak Bekerja', 'Kurang Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(49, 'Endi Hermawan', 'Sedang', 'Sedang', 'Tidak Bekerja', 'Tidak Layak', 'Tidak Ada', 'Layak', '2026-01-07 10:24:49'),
(50, 'Fitri Handayani', 'Sedang', 'Banyak', 'Tidak Tetap', 'Kurang Layak', 'Sedikit', 'Layak', '2026-01-07 10:24:49');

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
  `kondisi_rumah` enum('Layak','Kurang Layak','Tidak Layak') NOT NULL,
  `kepemilikan_aset` enum('Tidak Ada','Sedikit','Banyak') DEFAULT 'Tidak Ada',
  `keputusan` enum('Layak','Tidak Layak') DEFAULT NULL COMMENT 'Auto-classified by C4.5',
  `rule_applied` text DEFAULT NULL COMMENT 'IF-THEN rule used for classification',
  `confidence` decimal(5,2) DEFAULT NULL COMMENT 'Classification confidence percentage',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_warga`
--

INSERT INTO `data_warga` (`id`, `nama_warga`, `penghasilan`, `jumlah_tanggungan`, `status_pekerjaan`, `kondisi_rumah`, `kepemilikan_aset`, `keputusan`, `rule_applied`, `confidence`, `created_at`, `updated_at`) VALUES
(1, 'gg', 'Rendah', 'Sedikit', 'Tidak Tetap', 'Kurang Layak', 'Sedikit', 'Layak', 'IF penghasilan = \'Rendah\' AND kondisi_rumah = \'Kurang Layak\' THEN Keputusan = \'Layak\'', 15.69, '2026-01-06 13:38:12', '2026-01-07 09:50:21'),
(2, 'Andi', 'Tinggi', 'Sedikit', 'Tetap', 'Layak', 'Sedikit', 'Tidak Layak', 'IF penghasilan = \'Tinggi\' THEN Keputusan = \'Tidak Layak\'', 24.00, '2026-01-06 13:55:55', '2026-01-07 09:50:21'),
(3, 'Mas Fuad', 'Sedang', 'Sedang', 'Tidak Tetap', 'Kurang Layak', 'Sedikit', 'Layak', 'IF penghasilan = \'Sedang\' AND status_pekerjaan = \'Tidak Tetap\' AND kondisi_rumah = \'Kurang Layak\' THEN Keputusan = \'Layak\'', 1.59, '2026-01-07 09:51:56', '2026-01-07 09:51:56');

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
(1, 'root', NULL, 'kondisi_rumah', NULL, 0, NULL, NULL, 50, '2026-01-07 10:25:38'),
(2, 'root_TidakLayak', 'root', NULL, 'Tidak Layak', 1, 'Layak', 32.00, 16, '2026-01-07 10:25:38'),
(3, 'root_KurangLayak', 'root', 'kepemilikan_aset', 'Kurang Layak', 0, NULL, NULL, 13, '2026-01-07 10:25:38'),
(4, 'root_KurangLayak_TidakAda', 'root_KurangLayak', NULL, 'Tidak Ada', 1, 'Layak', 12.00, 6, '2026-01-07 10:25:38'),
(5, 'root_KurangLayak_Sedikit', 'root_KurangLayak', 'penghasilan', 'Sedikit', 0, NULL, NULL, 3, '2026-01-07 10:25:38'),
(6, 'root_KurangLayak_Sedikit_Rendah', 'root_KurangLayak_Sedikit', NULL, 'Rendah', 1, 'Layak', 2.00, 1, '2026-01-07 10:25:38'),
(7, 'root_KurangLayak_Sedikit_Tinggi', 'root_KurangLayak_Sedikit', NULL, 'Tinggi', 1, 'Tidak Layak', 2.00, 1, '2026-01-07 10:25:38'),
(8, 'root_KurangLayak_Sedikit_Sedang', 'root_KurangLayak_Sedikit', NULL, 'Sedang', 1, 'Layak', 2.00, 1, '2026-01-07 10:25:38'),
(9, 'root_KurangLayak_Banyak', 'root_KurangLayak', NULL, 'Banyak', 1, 'Tidak Layak', 8.00, 4, '2026-01-07 10:25:38'),
(10, 'root_Layak', 'root', NULL, 'Layak', 1, 'Tidak Layak', 42.00, 21, '2026-01-07 10:25:38');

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
(1, 'IF kondisi_rumah = \'Tidak Layak\' THEN Keputusan = \'Layak\'', '[\"kondisi_rumah = \'Tidak Layak\'\"]', 'Layak', 16, 32.00, '2026-01-07 10:25:09'),
(2, 'IF kondisi_rumah = \'Kurang Layak\' AND kepemilikan_aset = \'Tidak Ada\' THEN Keputusan = \'Layak\'', '[\"kondisi_rumah = \'Kurang Layak\'\",\"kepemilikan_aset = \'Tidak Ada\'\"]', 'Layak', 6, 12.00, '2026-01-07 10:25:09'),
(3, 'IF kondisi_rumah = \'Kurang Layak\' AND kepemilikan_aset = \'Sedikit\' AND penghasilan = \'Rendah\' THEN Keputusan = \'Layak\'', '[\"kondisi_rumah = \'Kurang Layak\'\",\"kepemilikan_aset = \'Sedikit\'\",\"penghasilan = \'Rendah\'\"]', 'Layak', 1, 2.00, '2026-01-07 10:25:09'),
(4, 'IF kondisi_rumah = \'Kurang Layak\' AND kepemilikan_aset = \'Sedikit\' AND penghasilan = \'Tinggi\' THEN Keputusan = \'Tidak Layak\'', '[\"kondisi_rumah = \'Kurang Layak\'\",\"kepemilikan_aset = \'Sedikit\'\",\"penghasilan = \'Tinggi\'\"]', 'Tidak Layak', 1, 2.00, '2026-01-07 10:25:09'),
(5, 'IF kondisi_rumah = \'Kurang Layak\' AND kepemilikan_aset = \'Sedikit\' AND penghasilan = \'Sedang\' THEN Keputusan = \'Layak\'', '[\"kondisi_rumah = \'Kurang Layak\'\",\"kepemilikan_aset = \'Sedikit\'\",\"penghasilan = \'Sedang\'\"]', 'Layak', 1, 2.00, '2026-01-07 10:25:09'),
(6, 'IF kondisi_rumah = \'Kurang Layak\' AND kepemilikan_aset = \'Banyak\' THEN Keputusan = \'Tidak Layak\'', '[\"kondisi_rumah = \'Kurang Layak\'\",\"kepemilikan_aset = \'Banyak\'\"]', 'Tidak Layak', 4, 8.00, '2026-01-07 10:25:09'),
(7, 'IF kondisi_rumah = \'Layak\' THEN Keputusan = \'Tidak Layak\'', '[\"kondisi_rumah = \'Layak\'\"]', 'Tidak Layak', 21, 42.00, '2026-01-07 10:25:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'SHA1 (40 chars) or bcrypt (60 chars)',
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `role` enum('admin','ketua_rt') DEFAULT 'ketua_rt',
  `password_updated_at` timestamp NULL DEFAULT NULL COMMENT 'Track when password upgraded to bcrypt',
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`user_id`, `username`, `password`, `nama_lengkap`, `role`, `password_updated_at`, `last_login`, `created_at`) VALUES
(1, 'admin', '$2y$10$4PF6wOc557fnAozKm2omf.PVYe7Ls8mXHqmTmvB6qPO4177XC7Q5u', 'Administrator', 'admin', '2026-01-06 12:20:20', '2026-01-07 09:51:09', '2026-01-06 12:09:05');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `data_latih`
--
ALTER TABLE `data_latih`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `data_warga`
--
ALTER TABLE `data_warga`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `decision_tree_model`
--
ALTER TABLE `decision_tree_model`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `rules`
--
ALTER TABLE `rules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
