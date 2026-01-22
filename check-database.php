<?php
/**
 * Database Check & Sample Data Insert
 */
require_once('includes/init.php');

echo "<h1>🔍 Database Check - SPK Bantuan Sosial</h1>";
echo "<hr>";

// Check tables
echo "<h2>1. Check Tables</h2>";
$tables = ['user', 'data_warga', 'data_latih', 'decision_tree_model', 'rules', 'calculation_log'];

foreach ($tables as $table) {
    $result = $conn->query("SELECT COUNT(*) as cnt FROM $table");
    if ($result) {
        $count = $result->fetch_assoc()['cnt'];
        $color = $count > 0 ? 'green' : 'orange';
        echo "<p style='color:$color;'>✓ Table <strong>$table</strong>: $count records</p>";
    } else {
        echo "<p style='color:red;'>✗ Table <strong>$table</strong>: NOT FOUND</p>";
    }
}

echo "<hr>";
echo "<h2>2. Insert Sample Data Warga</h2>";

// Check if data_warga is empty
$result = $conn->query("SELECT COUNT(*) as cnt FROM data_warga");
$warga_count = $result->fetch_assoc()['cnt'];

if ($warga_count == 0) {
    echo "<p>Table data_warga kosong. Klik tombol untuk insert sample data:</p>";
    
    if (isset($_GET['insert_sample'])) {
        // Insert sample warga data
        $sample_warga = [
            ['Budi Santoso', 'Rendah', 'Banyak', 'Tidak Tetap', 'Tidak Layak Huni'],
            ['Siti Aminah', 'Rendah', 'Banyak', 'Tidak Bekerja', 'Tidak Layak Huni'],
            ['Ahmad Yani', 'Sedang', 'Sedikit', 'Tetap', 'Layak Huni'],
            ['Dewi Lestari', 'Rendah', 'Sedang', 'Tidak Tetap', 'Semi Permanen'],
            ['Rizki Pratama', 'Tinggi', 'Sedikit', 'Tetap', 'Layak Huni'],
            ['Fatimah Zahra', 'Rendah', 'Banyak', 'Tidak Bekerja', 'Tidak Layak Huni'],
            ['Joko Widodo', 'Sedang', 'Sedang', 'Tetap', 'Semi Permanen'],
            ['Kartini Wulan', 'Rendah', 'Banyak', 'Tidak Tetap', 'Tidak Layak Huni'],
            ['Bambang Tri', 'Tinggi', 'Sedikit', 'Tetap', 'Layak Huni'],
            ['Nurul Aini', 'Rendah', 'Sedang', 'Tidak Bekerja', 'Semi Permanen'],
        ];
        
        // Load C4.5 class for classification
        require_once('includes/class-c45.php');
        $c45 = new DecisionTreeC45($conn);
        
        $inserted = 0;
        foreach ($sample_warga as $w) {
            // Classify using C4.5
            $data = [
                'penghasilan' => $w[1],
                'jumlah_tanggungan' => $w[2],
                'status_pekerjaan' => $w[3],
                'kondisi_rumah' => $w[4]
            ];
            
            $classification = $c45->classify($data);
            $keputusan = $classification['class'] ?? 'Tidak Layak';
            $confidence = $classification['confidence'] ?? 0;
            $rule_applied = $classification['rule'] ?? '';
            
            $stmt = $conn->prepare("INSERT INTO data_warga 
                (nama_warga, penghasilan, jumlah_tanggungan, status_pekerjaan, kondisi_rumah, keputusan, confidence, rule_applied, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
            
            if ($stmt) {
                $stmt->bind_param("ssssssds", $w[0], $w[1], $w[2], $w[3], $w[4], $keputusan, $confidence, $rule_applied);
                if ($stmt->execute()) {
                    $inserted++;
                }
                $stmt->close();
            }
        }
        
        echo "<p style='color:green;font-size:18px;'>✅ Berhasil insert $inserted sample data warga!</p>";
        echo "<p><a href='hasil-keputusan.php' style='padding:15px 30px;background:#4CAF50;color:white;text-decoration:none;border-radius:5px;font-size:16px;'>🚀 Lihat Hasil Keputusan</a></p>";
        
    } else {
        echo "<p><a href='?insert_sample=1' style='padding:15px 30px;background:#2196F3;color:white;text-decoration:none;border-radius:5px;font-size:16px;'>📥 Insert 10 Sample Data Warga</a></p>";
    }
} else {
    echo "<p style='color:green;'>✅ Table data_warga sudah memiliki $warga_count records.</p>";
    echo "<p><a href='hasil-keputusan.php' style='padding:15px 30px;background:#4CAF50;color:white;text-decoration:none;border-radius:5px;font-size:16px;'>🚀 Lihat Hasil Keputusan</a></p>";
}

echo "<hr>";
echo "<h2>3. Check C4.5 Model</h2>";

// Check if model exists
$result = $conn->query("SELECT COUNT(*) as cnt FROM decision_tree_model");
$model_count = $result->fetch_assoc()['cnt'];

$result = $conn->query("SELECT COUNT(*) as cnt FROM rules");
$rules_count = $result->fetch_assoc()['cnt'];

echo "<p>Decision Tree Model: <strong>$model_count</strong> nodes</p>";
echo "<p>Rules Generated: <strong>$rules_count</strong> rules</p>";

if ($model_count == 0 || $rules_count == 0) {
    echo "<p style='color:orange;'>⚠️ Model belum trained. </p>";
    
    if (isset($_GET['train_model'])) {
        require_once('includes/class-c45.php');
        $c45 = new DecisionTreeC45($conn);
        
        try {
            $tree = $c45->train();
            $rules = $c45->generateRules();
            echo "<p style='color:green;'>✅ Model trained! " . count($rules) . " rules generated.</p>";
        } catch (Exception $e) {
            echo "<p style='color:red;'>❌ Error: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p><a href='?train_model=1' style='padding:10px 20px;background:#FF9800;color:white;text-decoration:none;border-radius:5px;'>🔧 Train Model C4.5</a></p>";
    }
} else {
    echo "<p style='color:green;'>✅ Model sudah trained!</p>";
}

echo "<hr>";
echo "<h2>Quick Links</h2>";
echo "<ul style='font-size:16px;'>";
echo "<li><a href='dashboard.php'>Dashboard</a></li>";
echo "<li><a href='data-warga.php'>Kelola Data Warga</a></li>";
echo "<li><a href='data-latih.php'>Kelola Data Latih</a></li>";
echo "<li><a href='hasil-keputusan.php'>Hasil Keputusan</a></li>";
echo "<li><a href='laporan.php'>Generate Laporan</a></li>";
echo "</ul>";

$conn->close();
?>

<style>
body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background: #f9f9f9; }
h1 { color: #333; }
h2 { color: #4CAF50; border-bottom: 2px solid #4CAF50; padding-bottom: 10px; }
</style>
