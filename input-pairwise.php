<?php
require_once('includes/init.php');

$user_role = get_role();
if ($user_role == 'admin' || $user_role == 'user') {
    $page = "Input Pairwise AHP";
    require_once('template/header.php');

    // Fungsi untuk mengkonversi pecahan ke desimal
    function fractionToDecimal($fraction) {
        if (strpos($fraction, '/') !== false) {
            $parts = explode('/', $fraction);
            if (count($parts) == 2 && is_numeric($parts[0]) && is_numeric($parts[1]) && $parts[1] != 0) {
                return $parts[0] / $parts[1];
            }
        }
        return floatval($fraction);
    }

    // Fungsi untuk mengkonversi desimal ke pecahan (untuk display)
    function decimalToFraction($decimal) {
        if ($decimal == 1) return '1';
        if ($decimal == 0.3333333333333333) return '1/3';
        if ($decimal == 0.2) return '1/5';
        if ($decimal == 0.25) return '1/4';
        if ($decimal == 0.14285714285714285) return '1/7';
        if ($decimal == 0.5) return '1/2';
        if ($decimal == 3) return '3';
        if ($decimal == 5) return '5';
        if ($decimal == 7) return '7';
        if ($decimal == 9) return '9';
        if ($decimal == 2) return '2';
        if ($decimal == 4) return '4';
        return number_format($decimal, 4);
    }

    // Ambil semua kriteria
    $kriteria = array();
    $q = mysqli_query($koneksi, "SELECT * FROM kriteria ORDER BY kode_kriteria ASC");
    while ($row = mysqli_fetch_array($q)) {
        $kriteria[] = $row;
    }
    $n = count($kriteria);

    // Proses simpan/update
    if (isset($_POST['simpan'])) {
        // Hapus data lama
        mysqli_query($koneksi, "TRUNCATE TABLE pairwise_kriteria");
        // Simpan data baru
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                if ($i != $j) {
                    $id1 = $kriteria[$i]['id_kriteria'];
                    $id2 = $kriteria[$j]['id_kriteria'];
                    $input_nilai = $_POST['nilai'][$id1][$id2];
                    $nilai = fractionToDecimal($input_nilai);
                    
                    // Validasi nilai
                    if ($nilai >= 0.111 && $nilai <= 9) {
                        $query = "INSERT INTO pairwise_kriteria (id1, id2, nilai) VALUES ('$id1', '$id2', '$nilai')";
                        if (!mysqli_query($koneksi, $query)) {
                            echo '<div class="alert alert-danger">Error: ' . mysqli_error($koneksi) . '</div>';
                        }
                    } else {
                        echo '<div class="alert alert-warning">Nilai ' . $input_nilai . ' tidak valid untuk ID1=' . $id1 . ', ID2=' . $id2 . '</div>';
                    }
                }
            }
        }
        echo '<div class="alert alert-success">Data pairwise berhasil disimpan!</div>';
    }

    // Ambil data pairwise jika sudah ada
    $pairwise = array();
    $q2 = mysqli_query($koneksi, "SELECT * FROM pairwise_kriteria");
    while ($row = mysqli_fetch_array($q2)) {
        $pairwise[$row['id1']][$row['id2']] = $row['nilai'];
    }
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-fw fa-balance-scale"></i> Input Pairwise Kriteria (AHP)</h1>
</div>

<div class="alert alert-info">
    <h6><i class="fas fa-info-circle"></i> Panduan Input Pairwise:</h6>
    <ul class="mb-0">
        <li>Nilai skala AHP: 1 (sama penting), 3, 5, 7, 9 (satu lebih penting)</li>
        <li>Untuk kebalikan bisa menggunakan: 1/3, 1/5, 1/7, 1/9, 1/2, 1/4</li>
        <li>Contoh: Jika C1 3x lebih penting dari C2, maka isi 3 di baris C1 kolom C2</li>
        <li>Nilai kebalikan akan otomatis terisi di baris C2 kolom C1</li>
    </ul>
</div>

<form method="post" action="">
    <div class="table-responsive">
        <table class="table table-bordered" width="100%" cellspacing="0" id="pairwiseTable">
            <thead class="bg-primary text-white">
                <tr>
                    <th width="25%">Kriteria</th>
                    <?php foreach ($kriteria as $k) : ?>
                        <th class="text-center"><?= $k['kode_kriteria'] ?><br><small><?= $k['kriteria'] ?></small></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php for ($i = 0; $i < $n; $i++) : ?>
                    <tr>
                        <th class="bg-primary text-white">
                            <?= $kriteria[$i]['kode_kriteria'] ?><br>
                            <small><?= $kriteria[$i]['kriteria'] ?></small>
                        </th>
                        <?php for ($j = 0; $j < $n; $j++) : ?>
                            <td class="text-center">
                                <?php if ($i == $j) { ?>
                                    <input type="text" class="form-control text-center bg-light" value="1" readonly>
                                <?php } else { ?>
                                    <?php 
                                    $current_value = isset($pairwise[$kriteria[$i]['id_kriteria']][$kriteria[$j]['id_kriteria']]) ? $pairwise[$kriteria[$i]['id_kriteria']][$kriteria[$j]['id_kriteria']] : '';
                                    $display_value = $current_value ? decimalToFraction($current_value) : '';
                                    ?>
                                    <input type="text" 
                                           name="nilai[<?= $kriteria[$i]['id_kriteria'] ?>][<?= $kriteria[$j]['id_kriteria'] ?>]" 
                                           class="form-control text-center pairwise-input" 
                                           data-row="<?= $i ?>" 
                                           data-col="<?= $j ?>"
                                           value="<?= $display_value ?>" 
                                           placeholder="1, 3, 5, 7, 9, 1/3, 1/5, 1/7, 1/9, 1/2, 1/4"
                                           required>
                                    <small class="text-muted">
                                        <?php if ($i < $j) echo "C{$kriteria[$i]['kode_kriteria']} vs C{$kriteria[$j]['kode_kriteria']}"; ?>
                                    </small>
                                <?php } ?>
                            </td>
                        <?php endfor; ?>
                    </tr>
                <?php endfor; ?>
            </tbody>
        </table>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-lightbulb"></i> Tips Pengisian</h6>
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li>Isi diagonal utama selalu 1</li>
                        <li>Jika C1 3x lebih penting dari C2, isi 3 di baris C1 kolom C2</li>
                        <li>Nilai kebalikan akan otomatis terisi</li>
                        <li>Pastikan konsistensi dalam penilaian</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Validasi</h6>
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li>Nilai harus antara 0.111 sampai 9</li>
                        <li>Bisa menggunakan pecahan: 1/3, 1/5, 1/7, 1/9, 1/2, 1/4</li>
                        <li>Setelah simpan, akan dihitung Consistency Ratio (CR)</li>
                        <li>CR ≤ 0.1 berarti konsisten</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <button type="submit" name="simpan" class="btn btn-success btn-lg">
            <i class="fa fa-save"></i> Simpan Pairwise
        </button>
        <a href="perhitungan_ahp.php" class="btn btn-info btn-lg ml-2">
            <i class="fa fa-calculator"></i> Lihat Perhitungan
        </a>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.pairwise-input');
    
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            const value = this.value.trim();
            const row = parseInt(this.dataset.row);
            const col = parseInt(this.dataset.col);
            
            // Jika input kosong, hapus nilai kebalikan
            if (value === '') {
                const oppositeInput = document.querySelector(`[data-row="${col}"][data-col="${row}"]`);
                if (oppositeInput) {
                    oppositeInput.value = '';
                }
                return;
            }
            
            // Konversi input ke nilai numerik
            let numericValue = parseFloat(value);
            if (value.includes('/')) {
                const parts = value.split('/');
                if (parts.length === 2) {
                    numericValue = parseFloat(parts[0]) / parseFloat(parts[1]);
                }
            }
            
            // Validasi nilai
            if (numericValue < 0.111 || numericValue > 9) {
                this.classList.add('is-invalid');
                return;
            } else {
                this.classList.remove('is-invalid');
            }
            
            // Isi nilai kebalikan
            const oppositeInput = document.querySelector(`[data-row="${col}"][data-col="${row}"]`);
            if (oppositeInput) {
                let reciprocalValue = '';
                if (numericValue === 1) {
                    reciprocalValue = '1';
                } else if (numericValue === 3) {
                    reciprocalValue = '1/3';
                } else if (numericValue === 5) {
                    reciprocalValue = '1/5';
                } else if (numericValue === 7) {
                    reciprocalValue = '1/7';
                } else if (numericValue === 9) {
                    reciprocalValue = '1/9';
                } else if (numericValue === 2) {
                    reciprocalValue = '1/2';
                } else if (numericValue === 4) {
                    reciprocalValue = '1/4';
                } else if (numericValue === 0.3333333333333333) {
                    reciprocalValue = '3';
                } else if (numericValue === 0.2) {
                    reciprocalValue = '5';
                } else if (numericValue === 0.14285714285714285) {
                    reciprocalValue = '7';
                } else if (numericValue === 0.25) {
                    reciprocalValue = '4';
                } else if (numericValue === 0.5) {
                    reciprocalValue = '2';
                } else {
                    reciprocalValue = (1 / numericValue).toFixed(4);
                }
                oppositeInput.value = reciprocalValue;
            }
        });
    });
    
    // Tambahkan CSS untuk validasi
    const style = document.createElement('style');
    style.textContent = `
        .is-invalid {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
        }
        .pairwise-input:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
    `;
    document.head.appendChild(style);
});
</script>

<?php
    require_once('template/footer.php');
} else {
    header('Location: login.php');
}
?> 