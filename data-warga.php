<?php
/**
 * Data Warga - CRUD Interface
 * Manage data warga untuk klasifikasi bantuan sosial
 */
require_once('includes/init.php');
require_once('includes/class-c45.php');

// Check login
cek_login(['admin']);

$user_role = get_role();
$page = "Data Warga";

// Initialize C4.5 untuk auto-classification
$c45 = new DecisionTreeC45($conn);

// Handle form submissions
$success_message = '';
$error_messages = [];

// TAMBAH DATA
if (isset($_POST['tambah'])) {
    $nama = sanitize_input($_POST['nama_warga']);
    $penghasilan = $_POST['penghasilan'];
    $tanggungan = $_POST['jumlah_tanggungan'];
    $pekerjaan = $_POST['status_pekerjaan'];
    
    // Validation
    if (empty($nama)) {
        $error_messages[] = "Nama warga tidak boleh kosong";
    }
    
    if (empty($error_messages)) {
        // Auto-classify menggunakan C4.5
        $classification = $c45->classify([
            'penghasilan' => $penghasilan,
            'jumlah_tanggungan' => $tanggungan,
            'status_pekerjaan' => $pekerjaan,
        ]);
        
        $keputusan = $classification['class'];
        $rule_applied = $classification['rule'];
        $confidence = $classification['confidence'];
        
        // Insert ke database
        $result = db_execute($conn,
            "INSERT INTO data_warga 
            (nama_warga, penghasilan, jumlah_tanggungan, status_pekerjaan, 
              keputusan, rule_applied, confidence) 
            VALUES (?, ?, ?, ?, ?, ?, ?)",
            [$nama, $penghasilan, $tanggungan, $pekerjaan, $keputusan, $rule_applied, $confidence],
            'ssssssd'
        );
        
        if ($result['success']) {
            $success_message = "Data warga berhasil ditambahkan. Keputusan: <strong>$keputusan</strong> (Confidence: $confidence%)";
        } else {
            $error_messages[] = "Gagal menambahkan data: " . $result['error'];
        }
    }
}

// HAPUS DATA
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    
    $result = db_execute($conn, "DELETE FROM data_warga WHERE id=?", [$id], 'i');
    
    if ($result['success']) {
        $success_message = "Data berhasil dihapus";
    } else {
        $error_messages[] = "Gagal menghapus data";
    }
}

// Get all data
$data_warga = db_query($conn, "SELECT * FROM data_warga ORDER BY created_at DESC");
$warga_list = $data_warga ? $data_warga->fetch_all(MYSQLI_ASSOC) : [];

// Statistics
$total_warga = count($warga_list);
$total_layak = count(array_filter($warga_list, fn($w) => $w['keputusan'] == 'Layak'));
$total_tidak_layak = $total_warga - $total_layak;

require_once('template/header.php');
?>

<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users"></i> <?php echo $page; ?>
        </h1>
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

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Warga</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_warga; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Layak Menerima Bantuan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_layak; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Tidak Layak</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_tidak_layak; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Tambah Data -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-plus"></i> Tambah Data Warga
            </h6>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nama_warga">Nama Warga <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_warga" name="nama_warga" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="penghasilan">Penghasilan per Bulan <span class="text-danger">*</span></label>
                            <select class="form-control" id="penghasilan" name="penghasilan" required>
                                <option value="">-- Pilih --</option>
                                <option value="Rendah">Rendah (< Rp 1.500.000)</option>
                                <option value="Sedang">Sedang (Rp 1.500.000 - Rp 3.000.000)</option>
                                <option value="Tinggi">Tinggi (> Rp 3.000.000)</option>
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
                                <option value="Sedikit">Sedikit (1-2 orang)</option>
                                <option value="Sedang">Sedang (3-4 orang)</option>
                                <option value="Banyak">Banyak (> 4 orang)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="status_pekerjaan">Status Pekerjaan <span class="text-danger">*</span></label>
                            <select class="form-control" id="status_pekerjaan" name="status_pekerjaan" required>
                                <option value="">-- Pilih --</option>
                                <option value="Tetap">Tetap</option>
                                <option value="Tidak Tetap">Tidak Tetap</option>
                                <option value="Tidak Bekerja">Tidak Bekerja</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" name="tambah" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-table"></i> Daftar Data Warga
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Warga</th>
                            <th>Penghasilan</th>
                            <th>Tanggungan</th>
                            <th>Pekerjaan</th>
                            <th>Keputusan</th>
                            <th>Confidence</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($warga_list)): ?>
                            <tr>
                                <td colspan="10" class="text-center">Belum ada data</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($warga_list as $index => $warga): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($warga['nama_warga']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php 
                                            echo $warga['penghasilan']=='Rendah' ? 'danger' : 
                                                 ($warga['penghasilan']=='Sedang' ? 'warning' : 'success'); 
                                        ?>">
                                            <?php echo $warga['penghasilan']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $warga['jumlah_tanggungan']; ?></td>
                                    <td><?php echo $warga['status_pekerjaan']; ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $warga['keputusan']=='Layak' ? 'success' : 'secondary'; ?> badge-pill">
                                            <?php echo $warga['keputusan']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($warga['confidence'], 1); ?>%</td>
                                    <td>
                                        <a href="edit-warga.php?id=<?php echo $warga['id']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?hapus=<?php echo $warga['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Yakin ingin menghapus data ini?')" 
                                           title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                        <a href="detail-warga.php?id=<?php echo $warga['id']; ?>" 
                                           class="btn btn-sm btn-info" 
                                           title="Detail">
                                            <i class="fas fa-info-circle"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once('template/footer.php'); ?>
