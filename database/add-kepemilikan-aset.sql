-- =====================================================
-- MIGRATION: Add Kepemilikan Aset Column
-- SPK Bantuan Sosial - Decision Tree C4.5
-- Date: 2025-01-07
-- =====================================================

-- Step 1: Backup tables sebelum modifikasi
-- CREATE TABLE data_warga_backup_20250107 AS SELECT * FROM data_warga;
-- CREATE TABLE data_latih_backup_20250107 AS SELECT * FROM data_latih;

-- Step 2: Tambah kolom kepemilikan_aset di tabel data_warga
ALTER TABLE data_warga 
ADD COLUMN kepemilikan_aset ENUM('Tidak Ada', 'Sedikit', 'Banyak') DEFAULT 'Tidak Ada'
AFTER kondisi_rumah;

-- Step 3: Tambah kolom kepemilikan_aset di tabel data_latih
ALTER TABLE data_latih 
ADD COLUMN kepemilikan_aset ENUM('Tidak Ada', 'Sedikit', 'Banyak') DEFAULT 'Tidak Ada'
AFTER kondisi_rumah;

-- Step 4: Update data existing dengan nilai default berdasarkan pola
UPDATE data_warga 
SET kepemilikan_aset = CASE 
    WHEN penghasilan = 'Rendah' AND kondisi_rumah = 'Tidak Layak Huni' THEN 'Tidak Ada'
    WHEN penghasilan = 'Tinggi' AND kondisi_rumah = 'Layak Huni' THEN 'Banyak'
    ELSE 'Sedikit'
END;

UPDATE data_latih 
SET kepemilikan_aset = CASE 
    WHEN penghasilan = 'Rendah' AND kondisi_rumah = 'Tidak Layak Huni' THEN 'Tidak Ada'
    WHEN penghasilan = 'Tinggi' AND kondisi_rumah = 'Layak Huni' THEN 'Banyak'
    ELSE 'Sedikit'
END;

-- Step 5: Clear old model (akan rebuild dengan atribut baru)
TRUNCATE TABLE decision_tree_model;
TRUNCATE TABLE rules;
TRUNCATE TABLE calculation_log;

-- Step 6: Insert additional training data dengan variasi kepemilikan_aset
INSERT INTO data_latih 
(nama_warga, penghasilan, jumlah_tanggungan, status_pekerjaan, kondisi_rumah, kepemilikan_aset, keputusan) 
VALUES
-- Pattern: Rendah + Tidak Ada Aset = Layak
('Agus Salim', 'Rendah', 'Banyak', 'Tidak Bekerja', 'Tidak Layak Huni', 'Tidak Ada', 'Layak'),
('Ratna Sari', 'Rendah', 'Banyak', 'Tidak Tetap', 'Semi Permanen', 'Tidak Ada', 'Layak'),
('Joko Santoso', 'Rendah', 'Sedang', 'Tidak Tetap', 'Tidak Layak Huni', 'Tidak Ada', 'Layak'),
('Lastri Wati', 'Rendah', 'Banyak', 'Tidak Bekerja', 'Tidak Layak Huni', 'Sedikit', 'Layak'),
('Wati Suryani', 'Rendah', 'Sedikit', 'Tidak Tetap', 'Semi Permanen', 'Tidak Ada', 'Layak'),

-- Pattern: Tinggi + Banyak Aset = Tidak Layak
('Budi Hartono', 'Tinggi', 'Sedikit', 'Tetap', 'Layak Huni', 'Banyak', 'Tidak Layak'),
('Siska Dewi', 'Tinggi', 'Sedang', 'Tetap', 'Layak Huni', 'Banyak', 'Tidak Layak'),
('Herman Wijaya', 'Sedang', 'Sedikit', 'Tetap', 'Layak Huni', 'Banyak', 'Tidak Layak'),
('Hendra Gunawan', 'Tinggi', 'Banyak', 'Tetap', 'Semi Permanen', 'Sedikit', 'Tidak Layak'),
('Dedi Kurniawan', 'Sedang', 'Sedikit', 'Tetap', 'Layak Huni', 'Sedikit', 'Tidak Layak'),

-- Pattern: Borderline cases
('Andi Prasetyo', 'Sedang', 'Banyak', 'Tidak Tetap', 'Semi Permanen', 'Sedikit', 'Layak'),
('Nina Kartika', 'Sedang', 'Sedang', 'Tidak Tetap', 'Semi Permanen', 'Tidak Ada', 'Layak'),
('Sri Mulyani', 'Sedang', 'Banyak', 'Tidak Bekerja', 'Tidak Layak Huni', 'Tidak Ada', 'Layak');

-- Verification
SELECT 
    kepemilikan_aset, 
    keputusan,
    COUNT(*) as jumlah 
FROM data_latih 
GROUP BY kepemilikan_aset, keputusan
ORDER BY kepemilikan_aset, keputusan;
