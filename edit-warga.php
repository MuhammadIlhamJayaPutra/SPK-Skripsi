<?php
/**
 * Edit Warga - Edit individual warga data
 */
require_once('includes/init.php');
require_once('includes/class-c45.php');

// Check login
cek_login(['admin', '']);

$page = "Edit Data Warga";

// Initialize C4.5 untuk auto-classification
$c45 = new DecisionTreeC45($conn);

// Get warga ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: data-warga.php');
    exit;
}

$id = (int)$_GET['id'];

// Get warga data
$result = db_query($conn, "SELECT * FROM data_warga WHERE id = ?", [$id], 'i');
$warga = $result ? $result->fetch_assoc() : null;

if (!$warga) {
    header('Location: data-warga.php');
    exit;
}

$success_message = '';
$error_messages = [];

// Handle form submission
if (isset($_POST['edit'])) {
    $nama = sanitize_input($_POST['nama_warga']);
    $penghasilan = $_POST['penghasilan'];
    $tanggungan = $_POST['jumlah_tanggungan'];
    $pekerjaan = $_POST['status_pekerjaan'];
    
    // Validation
    if (empty($nama)) {
        $error_messages[] = "Nama warga tidak boleh kosong";
    }
    
    if (empty($error_messages)) {
        // Re-classify menggunakan C4.5
        $classification = $c45->classify([
            'penghasilan' => $penghasilan,
            'jumlah_tanggungan' => $tanggungan,
            'status_pekerjaan' => $pekerjaan,
        ]);
        
        $keputusan = $classification['class'];
        $rule_applied = $classification['rule'];
        $confidence = $classification['confidence'];
        
        $result = db_execute($conn,
            "UPDATE data_warga 
            SET nama_warga=?, penghasilan=?, jumlah_tanggungan=?, status_pekerjaan=?, 
                keputusan=?, rule_applied=?, confidence=?
            WHERE id=?",
            [$nama, $penghasilan, $tanggungan, $pekerjaan, $keputusan, $rule_applied, $confidence, $id]
        );
        
        if ($result['success']) {
            // Redirect to detail page with success message
            header("Location: detail-warga.php?id=$id&updated=1");
            exit;
        } else {
            $error_messages[] = "Gagal mengupdate data";
        }
    }
}

require_once('template/header.php');
?>

<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-edit"></i> <?php echo $page; ?>
        </h1>
        <a href="data-warga.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Alert Messages -->
    <?php if ($success_message): ?>
        <?php echo display_alert($success_message, 'success'); ?>
    <?php endif; ?>
    
    <?php if (!empty($error_messages)): ?>
        <?php foreach ($error_messages as $error): ?>
            <?php echo display_alert($error, 'danger'); ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Form Edit -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-warning">
            <h6 class="m-0 font-weight-bold text-dark">
                <i class="fas fa-edit"></i> Edit Data: <?php echo htmlspecialchars($warga['nama_warga']); ?>
            </h6>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <input type="hidden" name="id" value="<?php echo $warga['id']; ?>">
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nama_warga">Nama Warga <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_warga" name="nama_warga" 
                                   value="<?php echo htmlspecialchars($warga['nama_warga']); ?>" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="penghasilan">Penghasilan per Bulan <span class="text-danger">*</span></label>
                            <select class="form-control" id="penghasilan" name="penghasilan" required>
                                <option value="">-- Pilih --</option>
                                <option value="Rendah" <?php echo ($warga['penghasilan']=='Rendah')?'selected':''; ?>>
                                    Rendah (< Rp 1.500.000)
                                </option>
                                <option value="Sedang" <?php echo ($warga['penghasilan']=='Sedang')?'selected':''; ?>>
                                    Sedang (Rp 1.500.000 - Rp 3.000.000)
                                </option>
                                <option value="Tinggi" <?php echo ($warga['penghasilan']=='Tinggi')?'selected':''; ?>>
                                    Tinggi (> Rp 3.000.000)
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="jumlah_tanggungan">Jumlah Tanggungan <span class="text-danger">*</span></label>
                            <select class="form-control" id="jumlah_tanggungan" name="jumlah_tanggungan" required>
                                <option value="">-- Pilih --</option>
                                <option value="Sedikit" <?php echo ($warga['jumlah_tanggungan']=='Sedikit')?'selected':''; ?>>
                                    Sedikit (1-2 orang)
                                </option>
                                <option value="Sedang" <?php echo ($warga['jumlah_tanggungan']=='Sedang')?'selected':''; ?>>
                                    Sedang (3-4 orang)
                                </option>
                                <option value="Banyak" <?php echo ($warga['jumlah_tanggungan']=='Banyak')?'selected':''; ?>>
                                    Banyak (> 4 orang)
                                </option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="status_pekerjaan">Status Pekerjaan <span class="text-danger">*</span></label>
                            <select class="form-control" id="status_pekerjaan" name="status_pekerjaan" required>
                                <option value="">-- Pilih --</option>
                                <option value="Tetap" <?php echo ($warga['status_pekerjaan']=='Tetap')?'selected':''; ?>>
                                    Tetap
                                </option>
                                <option value="Tidak Tetap" <?php echo ($warga['status_pekerjaan']=='Tidak Tetap')?'selected':''; ?>>
                                    Tidak Tetap
                                </option>
                                <option value="Tidak Bekerja" <?php echo ($warga['status_pekerjaan']=='Tidak Bekerja')?'selected':''; ?>>
                                    Tidak Bekerja
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Current Classification Info -->
                <div class="alert alert-info">
                    <strong><i class="fas fa-info-circle"></i> Klasifikasi Saat Ini:</strong>
                    <span class="badge badge-<?php echo $warga['keputusan']=='Layak' ? 'success' : 'secondary'; ?> badge-pill ml-2">
                        <?php echo $warga['keputusan']; ?>
                    </span>
                    (Confidence: <?php echo number_format($warga['confidence'], 2); ?>%)
                    <br><small>Data akan diklasifikasi ulang secara otomatis setelah update.</small>
                </div>

                <div class="form-group">
                    <button type="submit" name="edit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Update Data
                    </button>
                    <a href="data-warga.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <a href="detail-warga.php?id=<?php echo $warga['id']; ?>" class="btn btn-info">
                        <i class="fas fa-info-circle"></i> Lihat Detail
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once('template/footer.php'); ?>
