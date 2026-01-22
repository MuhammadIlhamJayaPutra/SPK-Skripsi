<?php
require_once('includes/konek-db.php');

echo "<h2>Status Database SPK V2</h2>";

// Cek kriteria
$result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM kriteria");
$data = mysqli_fetch_array($result);
echo "<p><strong>Total Kriteria:</strong> " . $data['total'] . "</p>";

if ($data['total'] > 0) {
    $kriteria = mysqli_query($koneksi, "SELECT * FROM kriteria ORDER BY kode_kriteria");
    echo "<h3>Data Kriteria:</h3>";
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Kode</th><th>Nama</th><th>Bobot</th></tr>";
    while ($row = mysqli_fetch_array($kriteria)) {
        echo "<tr>";
        echo "<td>" . $row['id_kriteria'] . "</td>";
        echo "<td>" . $row['kode_kriteria'] . "</td>";
        echo "<td>" . $row['kriteria'] . "</td>";
        echo "<td>" . $row['bobot'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>Tidak ada data kriteria!</p>";
}

// Cek alternatif
$result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM alternatif");
$data = mysqli_fetch_array($result);
echo "<p><strong>Total Alternatif:</strong> " . $data['total'] . "</p>";

// Cek penilaian
$result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM penilaian");
$data = mysqli_fetch_array($result);
echo "<p><strong>Total Penilaian:</strong> " . $data['total'] . "</p>";

// Cek pairwise
$result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pairwise_kriteria");
$data = mysqli_fetch_array($result);
echo "<p><strong>Total Pairwise:</strong> " . $data['total'] . "</p>";
?>
