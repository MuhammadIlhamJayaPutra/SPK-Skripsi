<?php
require_once('includes/init.php');
$user_role = get_role();
$page = "Simulasi Prediksi";
require_once('template/header.php');

// Ambil kriteria
$kriteria = [];
$q = mysqli_query($koneksi, "SELECT * FROM kriteria ORDER BY kode_kriteria ASC");
while ($row = mysqli_fetch_array($q)) {
    $kriteria[] = $row;
}

$hasil_ranking = null;
if (isset($_POST['prediksi'])) {
    $nama_alternatif = trim($_POST['nama_alternatif']);
    $nilai = $_POST['nilai']; // array nilai per kriteria
    $bobot = [];
    foreach ($kriteria as $k) {
        $bobot[] = $k['bobot'];
    }
    // Simulasi: hanya 1 alternatif, bandingkan dengan data dummy (misal, alternatif lain dari DB)
    $alternatif = [$nama_alternatif];
    $nilai_matrix = [array_values($nilai)];
    // Tambahkan alternatif lain dari DB untuk simulasi ranking
    $q2 = mysqli_query($koneksi, "SELECT * FROM alternatif");
    while ($row = mysqli_fetch_array($q2)) {
        $alternatif[] = $row['alternatif'];
        $nilai_alt = [];
        foreach ($kriteria as $k) {
            $q3 = mysqli_query($koneksi, "SELECT nilai FROM penilaian WHERE id_alternatif='{$row['id_alternatif']}' AND id_kriteria='{$k['id_kriteria']}'");
            $d3 = mysqli_fetch_array($q3);
            $nilai_alt[] = $d3 ? $d3['nilai'] : 0;
        }
        $nilai_matrix[] = $nilai_alt;
    }
    // Proses normalisasi ELECTRE
    $m = count($alternatif);
    $n = count($kriteria);
    $max = $min = array();
    for ($j = 0; $j < $n; $j++) {
        $max[$j] = $nilai_matrix[0][$j];
        $min[$j] = $nilai_matrix[0][$j];
        for ($i = 1; $i < $m; $i++) {
            if ($nilai_matrix[$i][$j] > $max[$j]) $max[$j] = $nilai_matrix[$i][$j];
            if ($nilai_matrix[$i][$j] < $min[$j]) $min[$j] = $nilai_matrix[$i][$j];
        }
    }
    $normal = array();
    for ($i = 0; $i < $m; $i++) {
        for ($j = 0; $j < $n; $j++) {
            // Semua kriteria adalah Benefit (semakin tinggi semakin baik)
                $normal[$i][$j] = $max[$j] != 0 ? $nilai_matrix[$i][$j] / $max[$j] : 0;
        }
    }
    // Hitung skor akhir
    $skor = array();
    for ($i = 0; $i < $m; $i++) {
        $skor[$i] = 0;
        for ($j = 0; $j < $n; $j++) {
            $skor[$i] += $normal[$i][$j] * $bobot[$j];
        }
    }
    // Ranking
    $skor_ranking = $skor;
    arsort($skor_ranking);
    $hasil_ranking = [];
    $rank = 1;
    foreach ($skor_ranking as $idx => $nilai_skor) {
        $hasil_ranking[] = [
            'alternatif' => $alternatif[$idx],
            'skor' => round($nilai_skor, 4),
            'ranking' => $rank
        ];
        $rank++;
    }
    // Simpan ke riwayat_prediksi jika login
    if (isset($_SESSION['username'])) {
        $user = $_SESSION['username'];
        $waktu = date('Y-m-d H:i:s');
        $metode = 'ELECTRE';
        foreach ($hasil_ranking as $row) {
            if ($row['alternatif'] == $nama_alternatif) {
                $ranking = $row['ranking'];
                mysqli_query($koneksi, "INSERT INTO riwayat_prediksi (nama_alternatif, user, waktu, metode, ranking) VALUES ('$nama_alternatif', '$user', '$waktu', '$metode', '$ranking')");
            }
        }
    }
}
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-fw fa-magic"></i> Simulasi Prediksi</h1>
</div>
<form method="post" action="">
    <div class="form-group">
        <label>Nama Alternatif (simulasi)</label>
        <input type="text" name="nama_alternatif" class="form-control" required>
    </div>
    <?php foreach ($kriteria as $k) : ?>
        <div class="form-group">
            <label><?= $k['kriteria'] ?> (<?= $k['kode_kriteria'] ?>)</label>
            <?php
            // Cek apakah ada sub kriteria untuk kriteria ini
            $id_kriteria = $k['id_kriteria'];
            $q3 = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM sub_kriteria WHERE id_kriteria = '$id_kriteria'");
            $d3 = mysqli_fetch_array($q3);
            $ada_sub_kriteria = $d3['total'] > 0;
            ?>
            
            <?php if ($ada_sub_kriteria) : ?>
                <select name="nilai[<?= $k['id_kriteria'] ?>]" class="form-control" required>
                    <option value="">--Pilih--</option>
                    <?php
                    $q4 = mysqli_query($koneksi, "SELECT * FROM sub_kriteria WHERE id_kriteria = '$id_kriteria' ORDER BY nilai ASC");
                    while ($d4 = mysqli_fetch_array($q4)) {
                    ?>
                        <option value="<?= $d4['nilai'] ?>"><?= $d4['sub_kriteria'] ?> : <?= $d4['nilai'] ?></option>
                    <?php } ?>
                </select>
            <?php else : ?>
                <input type="number" name="nilai[<?= $k['id_kriteria'] ?>]" class="form-control" step="0.01" required>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    <button type="submit" name="prediksi" class="btn btn-primary">Proses Prediksi</button>
</form>
<?php if ($hasil_ranking) : ?>
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">Hasil Simulasi Ranking</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead><tr><th>Alternatif</th><th>Skor</th><th>Ranking</th></tr></thead>
                <tbody>
                <?php foreach ($hasil_ranking as $row) : ?>
                    <tr<?= ($row['alternatif'] == $nama_alternatif) ? ' class="bg-success text-white"' : '' ?>>
                        <td><?= $row['alternatif'] ?></td>
                        <td><?= $row['skor'] ?></td>
                        <td><?= $row['ranking'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
<?php require_once('template/footer.php'); ?> 