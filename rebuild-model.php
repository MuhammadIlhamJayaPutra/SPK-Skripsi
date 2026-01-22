<?php
/**
 * Rebuild C4.5 Model dengan Kepemilikan Aset
 * Jalankan script ini setelah ALTER TABLE
 */
require_once('includes/init.php');
require_once('includes/class-c45.php');

echo "<h1>🔧 Rebuild Model C4.5 dengan Kepemilikan Aset</h1>";
echo "<hr>";

// Step 1: Check if column exists
echo "<h2>Step 1: Cek Kolom kepemilikan_aset</h2>";
$check = $conn->query("SHOW COLUMNS FROM data_latih LIKE 'kepemilikan_aset'");
if ($check->num_rows == 0) {
    echo "<p style='color:red;'>❌ Kolom kepemilikan_aset BELUM ADA! Jalankan ALTER TABLE dulu:</p>";
    echo "<pre style='background:#f0f0f0;padding:10px;'>
ALTER TABLE data_latih ADD COLUMN kepemilikan_aset ENUM('Tidak Ada', 'Sedikit', 'Banyak') DEFAULT 'Tidak Ada' AFTER kondisi_rumah;
ALTER TABLE data_warga ADD COLUMN kepemilikan_aset ENUM('Tidak Ada', 'Sedikit', 'Banyak') DEFAULT 'Tidak Ada' AFTER kondisi_rumah;
    </pre>";
    exit;
}
echo "<p style='color:green;'>✅ Kolom kepemilikan_aset sudah ada!</p>";

// Step 2: Update existing data_latih with varied kepemilikan_aset values
echo "<h2>Step 2: Update Data Latih dengan Variasi Kepemilikan Aset</h2>";

if (isset($_GET['update_data'])) {
    // Clear old data and insert new training data with kepemilikan_aset
    $conn->query("TRUNCATE TABLE data_latih");
    
    // Insert new training data with 5 attributes including kepemilikan_aset
    $training_data = [
        // Pattern: Rendah + Tidak Ada Aset + Banyak Tanggungan = Layak
        ['Agus Salim', 'Rendah', 'Banyak', 'Tidak Bekerja', 'Tidak Layak Huni', 'Tidak Ada', 'Layak'],
        ['Ratna Sari', 'Rendah', 'Banyak', 'Tidak Tetap', 'Semi Permanen', 'Tidak Ada', 'Layak'],
        ['Joko Santoso', 'Rendah', 'Sedang', 'Tidak Tetap', 'Tidak Layak Huni', 'Tidak Ada', 'Layak'],
        ['Lastri Wati', 'Rendah', 'Banyak', 'Tidak Bekerja', 'Tidak Layak Huni', 'Sedikit', 'Layak'],
        ['Wati Suryani', 'Rendah', 'Sedikit', 'Tidak Tetap', 'Semi Permanen', 'Tidak Ada', 'Layak'],
        ['Sumiyati', 'Rendah', 'Banyak', 'Tidak Tetap', 'Tidak Layak Huni', 'Tidak Ada', 'Layak'],
        ['Parman', 'Rendah', 'Sedang', 'Tidak Bekerja', 'Semi Permanen', 'Tidak Ada', 'Layak'],
        ['Suminah', 'Rendah', 'Banyak', 'Tidak Tetap', 'Tidak Layak Huni', 'Sedikit', 'Layak'],
        
        // Pattern: Sedang + Sedikit Aset + Banyak Tanggungan = Layak
        ['Andi Prasetyo', 'Sedang', 'Banyak', 'Tidak Tetap', 'Semi Permanen', 'Sedikit', 'Layak'],
        ['Nina Kartika', 'Sedang', 'Sedang', 'Tidak Tetap', 'Semi Permanen', 'Tidak Ada', 'Layak'],
        ['Sri Mulyani', 'Sedang', 'Banyak', 'Tidak Bekerja', 'Tidak Layak Huni', 'Tidak Ada', 'Layak'],
        ['Bambang Sudirman', 'Sedang', 'Banyak', 'Tidak Tetap', 'Tidak Layak Huni', 'Tidak Ada', 'Layak'],
        
        // Pattern: Tinggi + Banyak Aset = Tidak Layak
        ['Budi Hartono', 'Tinggi', 'Sedikit', 'Tetap', 'Layak Huni', 'Banyak', 'Tidak Layak'],
        ['Siska Dewi', 'Tinggi', 'Sedang', 'Tetap', 'Layak Huni', 'Banyak', 'Tidak Layak'],
        ['Herman Wijaya', 'Sedang', 'Sedikit', 'Tetap', 'Layak Huni', 'Banyak', 'Tidak Layak'],
        ['Hendra Gunawan', 'Tinggi', 'Banyak', 'Tetap', 'Semi Permanen', 'Sedikit', 'Tidak Layak'],
        ['Dedi Kurniawan', 'Sedang', 'Sedikit', 'Tetap', 'Layak Huni', 'Sedikit', 'Tidak Layak'],
        ['Robert Tanaka', 'Tinggi', 'Sedikit', 'Tetap', 'Layak Huni', 'Banyak', 'Tidak Layak'],
        ['Diana Putri', 'Tinggi', 'Sedang', 'Tetap', 'Layak Huni', 'Banyak', 'Tidak Layak'],
        ['William Chen', 'Tinggi', 'Sedikit', 'Tetap', 'Layak Huni', 'Banyak', 'Tidak Layak'],
        
        // Edge cases - varied combinations
        ['Tono Supriyadi', 'Sedang', 'Sedang', 'Tetap', 'Semi Permanen', 'Sedikit', 'Tidak Layak'],
        ['Rina Marlina', 'Rendah', 'Sedikit', 'Tidak Tetap', 'Layak Huni', 'Tidak Ada', 'Layak'],
        ['Yanto', 'Rendah', 'Sedang', 'Tidak Bekerja', 'Semi Permanen', 'Sedikit', 'Layak'],
        ['Darmawan', 'Sedang', 'Banyak', 'Tidak Bekerja', 'Tidak Layak Huni', 'Sedikit', 'Layak'],
        ['Lukman', 'Tinggi', 'Sedikit', 'Tetap', 'Semi Permanen', 'Banyak', 'Tidak Layak'],
        
        // More varied data
        ['Ahmad Fauzi', 'Rendah', 'Banyak', 'Tidak Tetap', 'Tidak Layak Huni', 'Tidak Ada', 'Layak'],
        ['Siti Nurhaliza', 'Sedang', 'Sedang', 'Tidak Tetap', 'Semi Permanen', 'Tidak Ada', 'Layak'],
        ['Budi Setiawan', 'Tinggi', 'Sedikit', 'Tetap', 'Layak Huni', 'Banyak', 'Tidak Layak'],
        ['Eka Pratiwi', 'Rendah', 'Banyak', 'Tidak Bekerja', 'Tidak Layak Huni', 'Tidak Ada', 'Layak'],
        ['Rizal Fadilah', 'Sedang', 'Banyak', 'Tidak Tetap', 'Tidak Layak Huni', 'Sedikit', 'Layak'],
        
        // Additional for better distribution
        ['Dewi Lestari', 'Rendah', 'Sedang', 'Tidak Tetap', 'Semi Permanen', 'Tidak Ada', 'Layak'],
        ['Putra Wijaya', 'Tinggi', 'Sedang', 'Tetap', 'Layak Huni', 'Banyak', 'Tidak Layak'],
        ['Mega Wulandari', 'Sedang', 'Sedikit', 'Tetap', 'Layak Huni', 'Sedikit', 'Tidak Layak'],
        ['Yusuf Ibrahim', 'Rendah', 'Banyak', 'Tidak Bekerja', 'Tidak Layak Huni', 'Tidak Ada', 'Layak'],
        ['Intan Permata', 'Sedang', 'Banyak', 'Tidak Tetap', 'Semi Permanen', 'Tidak Ada', 'Layak'],
    ];
    
    $stmt = $conn->prepare("INSERT INTO data_latih 
        (nama_warga, penghasilan, jumlah_tanggungan, status_pekerjaan, kondisi_rumah, kepemilikan_aset, keputusan) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    $inserted = 0;
    foreach ($training_data as $d) {
        $stmt->bind_param("sssssss", $d[0], $d[1], $d[2], $d[3], $d[4], $d[5], $d[6]);
        if ($stmt->execute()) {
            $inserted++;
        }
    }
    $stmt->close();
    
    echo "<p style='color:green;'>✅ Berhasil insert $inserted training data dengan kepemilikan_aset!</p>";
} else {
    // Check current data
    $result = $conn->query("SELECT kepemilikan_aset, COUNT(*) as cnt FROM data_latih GROUP BY kepemilikan_aset");
    echo "<p>Distribusi kepemilikan_aset saat ini:</p>";
    echo "<table border='1' cellpadding='5'><tr><th>Kepemilikan Aset</th><th>Jumlah</th></tr>";
    $has_varied = false;
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>" . ($row['kepemilikan_aset'] ?: 'NULL') . "</td><td>" . $row['cnt'] . "</td></tr>";
        if ($row['kepemilikan_aset'] != 'Tidak Ada' && $row['kepemilikan_aset'] != '') {
            $has_varied = true;
        }
    }
    echo "</table>";
    
    if (!$has_varied) {
        echo "<p style='color:orange;'>⚠️ Data latih belum memiliki variasi kepemilikan_aset!</p>";
        echo "<p><a href='?update_data=1' style='padding:15px 30px;background:#FF9800;color:white;text-decoration:none;border-radius:5px;font-size:16px;' onclick=\"return confirm('Ini akan REPLACE semua data latih dengan data baru. Lanjutkan?')\">📥 Insert Training Data Baru (35 records)</a></p>";
    } else {
        echo "<p style='color:green;'>✅ Data latih sudah memiliki variasi kepemilikan_aset!</p>";
    }
}

// Step 3: Rebuild model
echo "<h2>Step 3: Rebuild Decision Tree Model</h2>";

if (isset($_GET['rebuild_model'])) {
    // Clear old model data
    $conn->query("TRUNCATE TABLE calculation_log");
    $conn->query("TRUNCATE TABLE decision_tree_model");
    $conn->query("TRUNCATE TABLE rules");
    
    echo "<p>🧹 Cleared old model data</p>";
    
    // Rebuild model
    $c45 = new DecisionTreeC45($conn);
    $tree = $c45->train();
    $rules = $c45->generateRules();
    
    echo "<p style='color:green;font-size:18px;'>✅ Model berhasil di-rebuild!</p>";
    echo "<p>Rules generated: <strong>" . count($rules) . "</strong></p>";
    
    // Show attributes used
    echo "<h3>Atribut yang digunakan:</h3>";
    echo "<ul>";
    echo "<li>penghasilan</li>";
    echo "<li>jumlah_tanggungan</li>";
    echo "<li>status_pekerjaan</li>";
    echo "<li>kondisi_rumah</li>";
    echo "<li><strong style='color:green;'>kepemilikan_aset ✅ NEW!</strong></li>";
    echo "</ul>";
    
    echo "<p style='margin-top:20px;'><a href='proses-c45.php' style='padding:15px 30px;background:#4CAF50;color:white;text-decoration:none;border-radius:5px;font-size:16px;'>🚀 Lihat Perhitungan C4.5 Baru</a></p>";
    
} else {
    echo "<p><a href='?rebuild_model=1' style='padding:15px 30px;background:#2196F3;color:white;text-decoration:none;border-radius:5px;font-size:16px;'>🔄 Rebuild Model Sekarang</a></p>";
}

echo "<hr>";
echo "<h2>Checklist:</h2>";
echo "<ol style='font-size:16px;'>";
echo "<li><strong>Step 1:</strong> Pastikan kolom kepemilikan_aset ada di database ✅</li>";
echo "<li><strong>Step 2:</strong> Klik 'Insert Training Data Baru' untuk data bervariasi</li>";
echo "<li><strong>Step 3:</strong> Klik 'Rebuild Model Sekarang'</li>";
echo "<li><strong>Step 4:</strong> Cek <a href='proses-c45.php'>Proses C4.5</a> - harus ada 5 atribut</li>";
echo "<li><strong>Step 5:</strong> Cek <a href='pohon-keputusan.php'>Pohon Keputusan</a> - tree baru</li>";
echo "<li><strong>Step 6:</strong> Cek <a href='rule-ifthen.php'>Rule IF-THEN</a> - rules baru</li>";
echo "</ol>";

$conn->close();
?>

<style>
body { font-family: Arial, sans-serif; max-width: 900px; margin: 50px auto; padding: 20px; background: #f9f9f9; }
h1 { color: #333; }
h2 { color: #2196F3; border-bottom: 2px solid #2196F3; padding-bottom: 10px; margin-top: 30px; }
table { border-collapse: collapse; margin: 10px 0; }
th { background: #4472C4; color: white; }
</style>
