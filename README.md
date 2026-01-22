# SPK Bantuan Sosial - Decision Tree C4.5

Sistem Pendukung Keputusan untuk menentukan kelayakan warga menerima bantuan sosial menggunakan algoritma Decision Tree C4.5.

## 🚀 Quick Start

### 1. Setup Database

```bash
# Buka phpMyAdmin atau MySQL command line
mysql -u root -p

# Jalankan migration script
source c:/xampp/htdocs/SPK V2/database/migration-to-c45.sql

# Populate sample training data
source c:/xampp/htdocs/SPK V2/database/sample-data-latih.sql
```

### 2. Konfigurasi

File `includes/konek-db.php` sudah dikonfigurasi:
- Database: `spk_bantuan_sosial`
- User: `root`
- Password: `` (kosong)

### 3. Login

- **Username:** `admin`
- **Password:** `admin123`

## 📊 Fitur Utama

### ✅ Sudah Tersedia (Sprint 1 Week 1)

- ✅ Database schema lengkap (6 tabel)
- ✅ Dual password verification (SHA1 → Bcrypt auto-upgrade)
- ✅ Prepared statements (SQL injection prevention)
- ✅ Decision Tree C4.5 algorithm core
- ✅ 50 sample training data
- ✅ Security functions (CSRF, input sanitization)

### 🔄 In Progress (Sprint 2-3)

- [ ] Form CRUD data warga
- [ ] Form CRUD data latih
- [ ] Halaman proses C4.5 (step-by-step calculation)
- [ ] Visualisasi pohon keputusan (Vis.js)
- [ ] Generate IF-THEN rules
- [ ] Hasil keputusan dengan detail
- [ ] Laporan PDF/Excel export

## 🗄️ Struktur Database

### Tabel Utama

| Tabel | Deskripsi | Records |
|-------|-----------|---------|
| `user` | User accounts (admin/ketua_rt) | 1 |
| `data_warga` | Data warga untuk klasifikasi | 0 |
| `data_latih` | Training data untuk model C4.5 | 50 |
| `decision_tree_model` | Struktur pohon keputusan | Auto |
| `rules` | IF-THEN rules dari tree | Auto |
| `calculation_log` | Log perhitungan C4.5 | Auto |

### Kriteria Klasifikasi

1. **Penghasilan:** Rendah | Sedang | Tinggi
2. **Jumlah Tanggungan:** Sedikit | Sedang | Banyak
3. **Status Pekerjaan:** Tetap | Tidak Tetap | Tidak Bekerja
4. **Kondisi Rumah:** Layak | Kurang Layak | Tidak Layak

**Keputusan:** Layak | Tidak Layak

## 🔧 Class DecisionTreeC45

### Core Methods

```php
// Load training data
$c45 = new DecisionTreeC45($conn);
$training_data = $c45->loadTrainingData();

// Calculate entropy
$entropy = $c45->calculateEntropy($data);

// Calculate information gain
$gain = $c45->calculateInformationGain($data, 'penghasilan');

// Calculate gain ratio
$gain_ratio = $c45->calculateGainRatio($data, 'penghasilan');

// Build decision tree
$tree = $c45->train();

// Classify new data
$result = $c45->classify([
    'penghasilan' => 'Rendah',
    'jumlah_tanggungan' => 'Banyak',
    'status_pekerjaan' => 'Tidak Bekerja',
    'kondisi_rumah' => 'Tidak Layak'
]);
// Returns: ['class' => 'Layak', 'path' => [...], 'confidence' => 85.5, 'rule' => '...']

// Generate IF-THEN rules
$rules = $c45->generateRules();
```

## 📝 Sample Training Data Distribution

- **Total:** 50 records
- **Layak:** 20 records (40%)
- **Tidak Layak:** 30 records (60%)

### Pattern Distribution

1. **Clear Layak** (20): Penghasilan Rendah + Tanggungan Banyak + Rumah Buruk
2. **Clear Tidak Layak** (20): Penghasilan Tinggi + Rumah Layak
3. **Edge Cases** (10): Borderline scenarios untuk robustness

## 🔐 Security Features (Phase 1)

### ✅ Implemented

- ✅ **Prepared Statements:** All database queries use prepared statements
- ✅ **Dual Password Verification:** Auto-upgrade SHA1 → Bcrypt on login
- ✅ **Input Sanitization:** `sanitize_input()` untuk semua user input
- ✅ **Session Security:** HTTPOnly cookies, strict mode
- ✅ **CSRF Protection:** Token generation & verification (ready to use)

### Example: Dual Password Upgrade

```php
// Old user (SHA1): auto-upgrade saat login
$is_valid = verify_password_dual($input_password, $stored_hash, $user_id, $conn);

// New user: bcrypt dari awal
$hashed = hash_password($password);
```

## 🧪 Testing

### Test Database Connection

```php
// test-connection.php
require_once 'includes/init.php';

if ($conn) {
    echo "✅ Database connected successfully!<br>";
    
    // Test query
    $result = db_query($conn, "SELECT COUNT(*) as count FROM data_latih");
    $row = $result->fetch_assoc();
    echo "✅ Training data: " . $row['count'] . " records<br>";
} else {
    echo "❌ Database connection failed!";
}
```

### Test C4.5 Algorithm

```php
// test-c45.php
require_once 'includes/init.php';
require_once 'includes/class-c45.php';

$c45 = new DecisionTreeC45($conn);
$training_data = $c45->loadTrainingData();

echo "Training data: " . count($training_data) . " records<br>";

// Build tree
$tree = $c45->train();
echo "Tree built successfully!<br>";

// Test classification
$test_case = [
    'penghasilan' => 'Rendah',
    'jumlah_tanggungan' => 'Banyak',
    'status_pekerjaan' => 'Tidak Bekerja',
    'kondisi_rumah' => 'Tidak Layak'
];

$result = $c45->classify($test_case);
echo "Classification: " . $result['class'] . "<br>";
echo "Confidence: " . $result['confidence'] . "%<br>";
echo "Rule: " . $result['rule'] . "<br>";
```

## 📅 Development Timeline

### ✅ Sprint 1 - Week 1 (COMPLETED)
- Database setup & migration
- Core C4.5 algorithm
- Security foundation
- 50 sample training data

### 🔄 Sprint 2 - Week 2 (IN PROGRESS)
- CRUD interfaces (data warga, data latih)
- Proses C4.5 page (step-by-step)
- Pohon keputusan visualization
- Rule generation page

### Sprint 3 - Week 3 (PLANNED)
- Dashboard dengan statistics
- Hasil keputusan page
- Laporan PDF/Excel
- Final testing & deployment

## 🐛 Troubleshooting

### Error: "Table doesn't exist"

```bash
# Re-run migration
mysql -u root -p spk_bantuan_sosial < database/migration-to-c45.sql
```

### Error: "Call to undefined function db_query()"

```php
// Make sure to include konek-db.php
require_once 'includes/init.php';  // This loads konek-db.php
```

### Error: "Class 'DecisionTreeC45' not found"

```php
// Include the class file
require_once 'includes/class-c45.php';
```

## 📚 References

- **Algorithm:** C4.5 Decision Tree (Quinlan, 1993)
- **Framework:** PHP Native + Bootstrap 4 (SB Admin 2)
- **Database:** MySQL/MariaDB
- **Visualization:** Vis.js (planned for Sprint 2)

## 👥 Contributors

- **Developer:** MISBAKHUL FUAD
- **Date:** January 2026
- **Version:** 1.0 (Sprint 1 Complete)

## 📄 License

Internal use - SMP Plus / Sistem Bantuan Sosial RT

---

**Next Steps:** 
1. Test database connection
2. Test C4.5 algorithm with sample data
3. Begin Sprint 2 development (CRUD interfaces)

**Support:** Contact admin for technical assistance