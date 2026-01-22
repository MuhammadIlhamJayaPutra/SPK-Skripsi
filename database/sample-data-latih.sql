-- ============================================================================
-- SAMPLE TRAINING DATA - OPTIMIZED FOR PENGHASILAN AS ROOT NODE
-- ============================================================================
-- Database: spk
-- Table: data_latih
-- Purpose: Training data designed so PENGHASILAN has highest Gain Ratio
-- Strategy: Strong correlation antara Penghasilan dan Keputusan
-- ============================================================================

USE spk;

-- Clear existing data
TRUNCATE TABLE data_latih;

-- ============================================================================
-- PATTERN DESIGN:
-- Rendah  -> 95% Layak (sangat kuat korelasi)
-- Tinggi  -> 95% Tidak Layak (sangat kuat korelasi)
-- Sedang  -> 60% Tidak Layak, 40% Layak (untuk variasi)
-- ============================================================================

INSERT INTO data_latih (nama_warga, penghasilan, jumlah_tanggungan, status_pekerjaan, kondisi_rumah, kepemilikan_aset, keputusan) VALUES

-- ===========================================================================
-- PENGHASILAN RENDAH -> LAYAK (18 dari 19 = 95%)
-- ===========================================================================
('Budi Santoso', 'Rendah', 'Banyak', 'Tidak Bekerja', 'Tidak Layak', 'Tidak Ada', 'Layak'),
('Siti Aminah', 'Rendah', 'Banyak', 'Tidak Tetap', 'Tidak Layak', 'Tidak Ada', 'Layak'),
('Ahmad Yani', 'Rendah', 'Banyak', 'Tidak Tetap', 'Kurang Layak', 'Tidak Ada', 'Layak'),
('Dewi Lestari', 'Rendah', 'Sedang', 'Tidak Bekerja', 'Tidak Layak', 'Tidak Ada', 'Layak'),
('Eko Prasetyo', 'Rendah', 'Banyak', 'Tidak Tetap', 'Tidak Layak', 'Sedikit', 'Layak'),
('Yuni Astuti', 'Rendah', 'Sedang', 'Tidak Tetap', 'Kurang Layak', 'Tidak Ada', 'Layak'),
('Tono Sumarno', 'Rendah', 'Sedang', 'Tidak Bekerja', 'Tidak Layak', 'Tidak Ada', 'Layak'),
('Rina Melati', 'Rendah', 'Sedikit', 'Tidak Tetap', 'Tidak Layak', 'Tidak Ada', 'Layak'),
('Hadi Wijaya', 'Rendah', 'Banyak', 'Tetap', 'Kurang Layak', 'Sedikit', 'Layak'),
('Sri Wahyuni', 'Rendah', 'Sedang', 'Tidak Tetap', 'Tidak Layak', 'Tidak Ada', 'Layak'),
('Agus Salim', 'Rendah', 'Banyak', 'Tidak Bekerja', 'Kurang Layak', 'Tidak Ada', 'Layak'),
('Bambang Susilo', 'Rendah', 'Sedang', 'Tetap', 'Tidak Layak', 'Sedikit', 'Layak'),
('Nur Hidayah', 'Rendah', 'Banyak', 'Tidak Tetap', 'Tidak Layak', 'Tidak Ada', 'Layak'),
('Joko Widodo', 'Rendah', 'Sedikit', 'Tidak Bekerja', 'Tidak Layak', 'Tidak Ada', 'Layak'),
('Sari Dewi', 'Rendah', 'Sedang', 'Tidak Tetap', 'Kurang Layak', 'Tidak Ada', 'Layak'),
('Dedi Kurniawan', 'Rendah', 'Banyak', 'Tidak Bekerja', 'Tidak Layak', 'Tidak Ada', 'Layak'),
('Maya Sari', 'Rendah', 'Sedang', 'Tidak Tetap', 'Tidak Layak', 'Sedikit', 'Layak'),
('Rudi Hartono', 'Rendah', 'Banyak', 'Tidak Tetap', 'Kurang Layak', 'Tidak Ada', 'Layak'),
-- 1 edge case: Rendah tapi Tidak Layak (punya aset banyak)
('Zainal Abidin', 'Rendah', 'Sedikit', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak'),

-- ===========================================================================
-- PENGHASILAN TINGGI -> TIDAK LAYAK (18 dari 19 = 95%)
-- ===========================================================================
('Hendra Gunawan', 'Tinggi', 'Sedikit', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak'),
('Mega Putri', 'Tinggi', 'Sedang', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak'),
('Budi Santosa', 'Tinggi', 'Banyak', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak'),
('Diana Puspita', 'Tinggi', 'Sedikit', 'Tidak Tetap', 'Layak', 'Banyak', 'Tidak Layak'),
('Eko Yulianto', 'Tinggi', 'Sedang', 'Tetap', 'Kurang Layak', 'Banyak', 'Tidak Layak'),
('Fauzi Rahman', 'Tinggi', 'Sedikit', 'Tetap', 'Layak', 'Sedikit', 'Tidak Layak'),
('Gita Savitri', 'Tinggi', 'Banyak', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak'),
('Hasan Basri', 'Tinggi', 'Sedikit', 'Tidak Tetap', 'Kurang Layak', 'Banyak', 'Tidak Layak'),
('Indah Permata', 'Tinggi', 'Sedang', 'Tetap', 'Layak', 'Sedikit', 'Tidak Layak'),
('Jaka Sembung', 'Tinggi', 'Sedikit', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak'),
('Kartika Sari', 'Tinggi', 'Sedang', 'Tidak Tetap', 'Layak', 'Banyak', 'Tidak Layak'),
('Lukman Hakim', 'Tinggi', 'Banyak', 'Tetap', 'Kurang Layak', 'Sedikit', 'Tidak Layak'),
('Mira Susanti', 'Tinggi', 'Sedikit', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak'),
('Nanda Pratama', 'Tinggi', 'Sedang', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak'),
('Oka Wijaya', 'Tinggi', 'Sedikit', 'Tidak Tetap', 'Layak', 'Sedikit', 'Tidak Layak'),
('Putri Ayu', 'Tinggi', 'Banyak', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak'),
('Qori Sandika', 'Tinggi', 'Sedang', 'Tetap', 'Kurang Layak', 'Banyak', 'Tidak Layak'),
('Ratna Dewi', 'Tinggi', 'Sedikit', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak'),
-- 1 edge case: Tinggi tapi Layak (banyak tanggungan, rumah tidak layak)
('Sandi Firmansyah', 'Tinggi', 'Banyak', 'Tidak Tetap', 'Tidak Layak', 'Tidak Ada', 'Layak'),

-- ===========================================================================
-- PENGHASILAN SEDANG -> MIXED (12 records: 7 Tidak Layak, 5 Layak)
-- ===========================================================================
-- Tidak Layak (7)
('Tari Wulandari', 'Sedang', 'Sedikit', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak'),
('Umar Bakri', 'Sedang', 'Sedikit', 'Tetap', 'Layak', 'Sedikit', 'Tidak Layak'),
('Vina Astuti', 'Sedang', 'Sedang', 'Tetap', 'Layak', 'Banyak', 'Tidak Layak'),
('Wawan Setiawan', 'Sedang', 'Sedikit', 'Tidak Tetap', 'Layak', 'Sedikit', 'Tidak Layak'),
('Xena Maharani', 'Sedang', 'Sedang', 'Tetap', 'Kurang Layak', 'Banyak', 'Tidak Layak'),
('Yoga Pratama', 'Sedang', 'Sedikit', 'Tetap', 'Layak', 'Sedikit', 'Tidak Layak'),
('Ani Yudhoyono', 'Sedang', 'Sedang', 'Tetap', 'Layak', 'Sedikit', 'Tidak Layak'),

-- Layak (5)
('Bima Sakti', 'Sedang', 'Banyak', 'Tidak Bekerja', 'Tidak Layak', 'Tidak Ada', 'Layak'),
('Citra Kirana', 'Sedang', 'Banyak', 'Tidak Tetap', 'Tidak Layak', 'Tidak Ada', 'Layak'),
('Doni Saputra', 'Sedang', 'Banyak', 'Tidak Bekerja', 'Kurang Layak', 'Tidak Ada', 'Layak'),
('Endi Hermawan', 'Sedang', 'Sedang', 'Tidak Bekerja', 'Tidak Layak', 'Tidak Ada', 'Layak'),
('Fitri Handayani', 'Sedang', 'Banyak', 'Tidak Tetap', 'Kurang Layak', 'Sedikit', 'Layak');

-- ============================================================================
-- VERIFICATION QUERIES
-- ============================================================================

-- Total records (expected: 50)
SELECT COUNT(*) as total_records FROM data_latih;

-- Distribution by keputusan
SELECT keputusan, COUNT(*) as jumlah, 
       ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM data_latih), 1) as persentase
FROM data_latih
GROUP BY keputusan;

-- KEY: Distribution by penghasilan - should show strong correlation
SELECT penghasilan, keputusan, COUNT(*) as jumlah
FROM data_latih
GROUP BY penghasilan, keputusan
ORDER BY penghasilan DESC, keputusan;

-- Distribution by kepemilikan_aset
SELECT kepemilikan_aset, keputusan, COUNT(*) as jumlah
FROM data_latih
GROUP BY kepemilikan_aset, keputusan
ORDER BY kepemilikan_aset, keputusan;

-- ============================================================================
-- EXPECTED RESULTS:
-- ============================================================================
-- Total: 50 records
-- 
-- PENGHASILAN distribution (designed for highest Gain Ratio):
--   Rendah: 18 Layak, 1 Tidak Layak (94.7% Layak)
--   Tinggi: 1 Layak, 18 Tidak Layak (94.7% Tidak Layak)
--   Sedang: 5 Layak, 7 Tidak Layak (58.3% Tidak Layak)
--
-- This should make PENGHASILAN the ROOT NODE because:
-- - High purity in Rendah subset (mostly Layak)
-- - High purity in Tinggi subset (mostly Tidak Layak)
-- - Moderate purity in Sedang (allows for further splits)
-- ============================================================================
