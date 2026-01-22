<?php
require_once('includes/konek-db.php');

echo "Struktur tabel kriteria:\n";
$result = mysqli_query($koneksi, "DESCRIBE kriteria");
if ($result) {
    while ($row = mysqli_fetch_array($result)) {
        echo $row['Field'] . " (" . $row['Type'] . ")\n";
    }
} else {
    echo "Error: " . mysqli_error($koneksi) . "\n";
}
?>
