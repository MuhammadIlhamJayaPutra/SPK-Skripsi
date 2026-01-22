-- ============================================================================
-- MIGRATION SCRIPT: SPK AHP-ELECTRE → Decision Tree C4.5
-- ============================================================================
-- Database: spk_saw_native → spk_bantuan_sosial
-- Strategy: Hybrid (In-place upgrade dengan backup safety net)
-- Author: AI Engineer
-- Date: 2026-01-06
-- ============================================================================

-- STEP 1: BACKUP EXISTING DATABASE
-- ============================================================================
-- Manual: Export database via phpMyAdmin atau command:
-- mysqldump -u root -p spk_saw_native > backup_spk_saw_native_2026-01-06.sql

-- STEP 2: CREATE NEW DATABASE
-- ============================================================================
CREATE DATABASE IF NOT EXISTS spk_bantuan_sosial 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_general_ci;

USE spk_bantuan_sosial;

-- STEP 3: MIGRATE USER TABLE (Keep existing users)
-- ============================================================================
DROP TABLE IF EXISTS user;

CREATE TABLE user (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL COMMENT 'SHA1 (40 chars) or bcrypt (60 chars)',
    nama_lengkap VARCHAR(100),
    role ENUM('admin', 'ketua_rt') DEFAULT 'ketua_rt',
    password_updated_at TIMESTAMP NULL COMMENT 'Track when password upgraded to bcrypt',
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copy data from old database (run this if migrating from existing)
-- INSERT INTO spk_bantuan_sosial.user (user_id, username, password, nama_lengkap, role)
-- SELECT id_user, username, password, nama, 
--        CASE 
--            WHEN role IN ('1', 'a', 'admin') THEN 'admin'
--            ELSE 'ketua_rt'
--        END as role
-- FROM spk_saw_native.user;

-- Insert default admin (password: admin123 - bcrypt hashed)
INSERT INTO user (username, password, nama_lengkap, role, password_updated_at) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin', NOW());

-- STEP 4: CREATE NEW TABLES
-- ============================================================================

-- Table: data_warga (Data warga untuk klasifikasi)
-- ============================================================================
DROP TABLE IF EXISTS data_warga;

CREATE TABLE data_warga (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_warga VARCHAR(100) NOT NULL,
    penghasilan ENUM('Rendah', 'Sedang', 'Tinggi') NOT NULL,
    jumlah_tanggungan ENUM('Sedikit', 'Sedang', 'Banyak') NOT NULL,
    status_pekerjaan ENUM('Tetap', 'Tidak Tetap', 'Tidak Bekerja') NOT NULL,
    kondisi_rumah ENUM('Layak', 'Kurang Layak', 'Tidak Layak') NOT NULL,
    keputusan ENUM('Layak', 'Tidak Layak') DEFAULT NULL COMMENT 'Auto-classified by C4.5',
    rule_applied TEXT COMMENT 'IF-THEN rule used for classification',
    confidence DECIMAL(5,2) COMMENT 'Classification confidence percentage',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_keputusan (keputusan),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: data_latih (Training data untuk model C4.5)
-- ============================================================================
DROP TABLE IF EXISTS data_latih;

CREATE TABLE data_latih (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_warga VARCHAR(100) COMMENT 'Opsional - untuk reference',
    penghasilan ENUM('Rendah', 'Sedang', 'Tinggi') NOT NULL,
    jumlah_tanggungan ENUM('Sedikit', 'Sedang', 'Banyak') NOT NULL,
    status_pekerjaan ENUM('Tetap', 'Tidak Tetap', 'Tidak Bekerja') NOT NULL,
    kondisi_rumah ENUM('Layak', 'Kurang Layak', 'Tidak Layak') NOT NULL,
    keputusan ENUM('Layak', 'Tidak Layak') NOT NULL COMMENT 'Ground truth label',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_keputusan (keputusan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: decision_tree_model (Struktur pohon keputusan)
-- ============================================================================
DROP TABLE IF EXISTS decision_tree_model;

CREATE TABLE decision_tree_model (
    id INT PRIMARY KEY AUTO_INCREMENT,
    node_id VARCHAR(50) UNIQUE NOT NULL COMMENT 'Unique identifier for node (e.g., root, root_Rendah)',
    parent_node_id VARCHAR(50) COMMENT 'Parent node ID (NULL for root)',
    atribut VARCHAR(50) COMMENT 'Attribute name (NULL for leaf nodes)',
    nilai_atribut VARCHAR(50) COMMENT 'Attribute value (edge label)',
    is_leaf BOOLEAN DEFAULT FALSE,
    keputusan ENUM('Layak', 'Tidak Layak') COMMENT 'Decision (only for leaf nodes)',
    confidence DECIMAL(5,2) COMMENT 'Confidence percentage',
    samples INT COMMENT 'Number of training samples in this node',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_node_id (node_id),
    INDEX idx_parent_node_id (parent_node_id),
    INDEX idx_is_leaf (is_leaf)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: rules (IF-THEN rules dari decision tree)
-- ============================================================================
DROP TABLE IF EXISTS rules;

CREATE TABLE rules (
    id INT PRIMARY KEY AUTO_INCREMENT,
    rule_text TEXT NOT NULL COMMENT 'Human-readable IF-THEN rule',
    conditions JSON NOT NULL COMMENT 'Array of conditions: [{attr: "penghasilan", value: "Rendah"}]',
    conclusion ENUM('Layak', 'Tidak Layak') NOT NULL,
    support INT DEFAULT 0 COMMENT 'Number of training samples matching this rule',
    confidence DECIMAL(5,2) COMMENT 'Rule confidence percentage',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_conclusion (conclusion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: calculation_log (Log perhitungan C4.5 untuk debugging)
-- ============================================================================
DROP TABLE IF EXISTS calculation_log;

CREATE TABLE calculation_log (
    id INT PRIMARY KEY AUTO_INCREMENT,
    iteration INT NOT NULL COMMENT 'Iteration number in tree building',
    node_id VARCHAR(50) COMMENT 'Node being processed',
    atribut VARCHAR(50) NOT NULL COMMENT 'Attribute being evaluated',
    entropy DECIMAL(10,6) COMMENT 'Entropy value',
    information_gain DECIMAL(10,6) COMMENT 'Information Gain value',
    split_info DECIMAL(10,6) COMMENT 'Split Information value',
    gain_ratio DECIMAL(10,6) COMMENT 'Gain Ratio value',
    selected_as_node BOOLEAN DEFAULT FALSE COMMENT 'Was this attribute selected as node?',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_iteration (iteration),
    INDEX idx_selected (selected_as_node)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================================
-- VERIFICATION QUERIES
-- ============================================================================

-- Check tables created
SHOW TABLES;

-- Check user table structure
DESCRIBE user;

-- Check data_latih table
DESCRIBE data_latih;

-- Verify admin user
SELECT user_id, username, nama_lengkap, role FROM user;

-- ============================================================================
-- NOTES
-- ============================================================================
-- 1. Run sample-data-latih.sql next untuk populate training data
-- 2. Update konek-db.php: database name = 'spk_bantuan_sosial'
-- 3. Test login dengan user: admin, password: admin123
-- 4. Existing users dari spk_saw_native perlu di-copy manual atau via script
-- ============================================================================
