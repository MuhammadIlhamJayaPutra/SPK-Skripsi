<?php
/**
 * Data Warga - CRUD Interface
 * Manage data warga untuk klasifikasi bantuan sosial
 */
require_once('includes/init.php');
require_once('includes/class-c45.php');

// Check login
cek_login(['admin', 'ketua_rt']);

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
    $rumah = $_POST['kondisi_rumah'];
    $aset = $_POST['kepemilikan_aset'];
    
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
            'kondisi_rumah' => $rumah,
            'kepemilikan_aset' => $aset
        ]);
        
        $keputusan = $classification['class'];
        $rule_applied = $classification['rule'];
        $confidence = $classification['confidence'];
        
        // Insert ke database
        $result = db_execute($conn,
            "INSERT INTO data_warga 
            (nama_warga, penghasilan, jumlah_tanggungan, status_pekerjaan, kondisi_rumah, 
             kepemilikan_aset, keputusan, rule_applied, confidence) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [$nama, $penghasilan, $tanggungan, $pekerjaan, $rumah, $aset, $keputusan, $rule_applied, $confidence],
            'ssssssssd'
        );
        
        if ($result['success']) {
            $success_message = "Data warga berhasil ditambahkan. Keputusan: <strong>$keputusan</strong> (Confidence: $confidence%)";
        } else {
            $error_messages[] = "Gagal menambahkan data: " . $result['error'];
        }
    }
}

// EDIT DATA
if (isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $nama = sanitize_input($_POST['nama_warga']);
    $penghasilan = $_POST['penghasilan'];
    $tanggungan = $_POST['jumlah_tanggungan'];
    $pekerjaan = $_POST['status_pekerjaan'];
    $rumah = $_POST['kondisi_rumah'];
    $aset = $_POST['kepemilikan_aset'];
    
    // Re-classify
    $classification = $c45->classify([
        'penghasilan' => $penghasilan,
        'jumlah_tanggungan' => $tanggungan,
        'status_pekerjaan' => $pekerjaan,
        'kondisi_rumah' => $rumah,
        'kepemilikan_aset' => $aset
    ]);
    
    $keputusan = $classification['class'];
    $rule_applied = $classification['rule'];
    $confidence = $classification['confidence'];
    
    $result = db_execute($conn,
        "UPDATE data_warga 
        SET nama_warga=?, penghasilan=?, jumlah_tanggungan=?, status_pekerjaan=?, 
            kondisi_rumah=?, kepemilikan_aset=?, keputusan=?, rule_applied=?, confidence=?
        WHERE id=?",
        [$nama, $penghasilan, $tanggungan, $pekerjaan, $rumah, $aset, $keputusan, $rule_applied, $confidence, $id],
        'ssssssssdi'
    );
    
    if ($result['success']) {
        $success_message = "Data berhasil diupdate. Keputusan baru: <strong>$keputusan</strong>";
    } else {
        $error_messages[] = "Gagal mengupdate data";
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

// Get data untuk edit (jika ada)
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_result = db_query($conn, "SELECT * FROM data_warga WHERE id=?", [$edit_id], 'i');
    $edit_data = $edit_result ? $edit_result->fetch_assoc() : null;
}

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

    <!-- Form Tambah/Edit -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-plus"></i> <?php echo $edit_data ? 'Edit' : 'Tambah'; ?> Data Warga
            </h6>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nama_warga">Nama Warga <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_warga" name="nama_warga" 
                                   value="<?php echo $edit_data ? htmlspecialchars($edit_data['nama_warga']) : ''; ?>" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="penghasilan">Penghasilan per Bulan <span class="text-danger">*</span></label>
                            <select class="form-control" id="penghasilan" name="penghasilan" required>
                                <option value="">-- Pilih --</option>
                                <option value="Rendah" <?php echo ($edit_data && $edit_data['penghasilan']=='Rendah')?'selected':''; ?>>
                                    Rendah (< Rp 1.500.000)
                                </option>
                                <option value="Sedang" <?php echo ($edit_data && $edit_data['penghasilan']=='Sedang')?'selected':''; ?>>
                                    Sedang (Rp 1.500.000 - Rp 3.000.000)
                                </option>
                                <option value="Tinggi" <?php echo ($edit_data && $edit_data['penghasilan']=='Tinggi')?'selected':''; ?>>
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
                                <option value="Sedikit" <?php echo ($edit_data && $edit_data['jumlah_tanggungan']=='Sedikit')?'selected':''; ?>>
                                    Sedikit (1-2 orang)
                                </option>
                                <option value="Sedang" <?php echo ($edit_data && $edit_data['jumlah_tanggungan']=='Sedang')?'selected':''; ?>>
                                    Sedang (3-4 orang)
                                </option>
                                <option value="Banyak" <?php echo ($edit_data && $edit_data['jumlah_tanggungan']=='Banyak')?'selected':''; ?>>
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
                                <option value="Tetap" <?php echo ($edit_data && $edit_data['status_pekerjaan']=='Tetap')?'selected':''; ?>>
                                    Tetap
                                </option>
                                <option value="Tidak Tetap" <?php echo ($edit_data && $edit_data['status_pekerjaan']=='Tidak Tetap')?'selected':''; ?>>
                                    Tidak Tetap
                                </option>
                                <option value="Tidak Bekerja" <?php echo ($edit_data && $edit_data['status_pekerjaan']=='Tidak Bekerja')?'selected':''; ?>>
                                    Tidak Bekerja
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="kondisi_rumah">Kondisi Rumah <span class="text-danger">*</span></label>
                            <select class="form-control" id="kondisi_rumah" name="kondisi_rumah" required>
                                <option value="">-- Pilih --</option>
                                <option value="Layak" <?php echo ($edit_data && $edit_data['kondisi_rumah']=='Layak')?'selected':''; ?>>
                                    Layak
                                </option>
                                <option value="Kurang Layak" <?php echo ($edit_data && $edit_data['kondisi_rumah']=='Kurang Layak')?'selected':''; ?>>
                                    Kurang Layak
                                </option>
                                <option value="Tidak Layak" <?php echo ($edit_data && $edit_data['kondisi_rumah']=='Tidak Layak')?'selected':''; ?>>
                                    Tidak Layak
                                </option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="kepemilikan_aset">Kepemilikan Aset <span class="text-danger">*</span></label>
                            <select class="form-control" id="kepemilikan_aset" name="kepemilikan_aset" required>
                                <option value="">-- Pilih --</option>
                                <option value="Tidak Ada" <?php echo ($edit_data && $edit_data['kepemilikan_aset']=='Tidak Ada')?'selected':''; ?>>
                                    Tidak Ada (tidak punya kendaraan/tanah/usaha)
                                </option>
                                <option value="Sedikit" <?php echo ($edit_data && $edit_data['kepemilikan_aset']=='Sedikit')?'selected':''; ?>>
                                    Sedikit (1 aset bernilai rendah)
                                </option>
                                <option value="Banyak" <?php echo ($edit_data && $edit_data['kepemilikan_aset']=='Banyak')?'selected':''; ?>>
                                    Banyak (≥2 aset bernilai tinggi)
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                    <i class="fas fa-info-circle"></i> 
                    <strong>Catatan:</strong> Keputusan kelayakan akan ditentukan otomatis oleh sistem 
                    menggunakan algoritma Decision Tree C4.5 berdasarkan data yang Anda masukkan.
                </div>

                <div class="form-group">
                    <button type="submit" name="<?php echo $edit_data ? 'edit' : 'tambah'; ?>" class="btn btn-primary">
                        <i class="fas fa-save"></i> <?php echo $edit_data ? 'Update' : 'Simpan'; ?>
                    </button>
                    <?php if ($edit_data): ?>
                        <a href="data-warga.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    <?php endif; ?>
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
                            <th>Kondisi Rumah</th>
                            <th>Kepemilikan Aset</th>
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
                                    <td><?php echo $warga['kondisi_rumah']; ?></td>
                                    <td>
                                        <span class="badge badge-<?php 
                                            echo $warga['kepemilikan_aset']=='Tidak Ada' ? 'danger' : 
                                                 ($warga['kepemilikan_aset']=='Sedikit' ? 'warning' : 'success'); 
                                        ?>">
                                            <?php echo $warga['kepemilikan_aset'] ?? '-'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?php echo $warga['keputusan']=='Layak' ? 'success' : 'secondary'; ?> badge-pill">
                                            <?php echo $warga['keputusan']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($warga['confidence'], 1); ?>%</td>
                                    <td>
                                        <a href="?edit=<?php echo $warga['id']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?hapus=<?php echo $warga['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Yakin ingin menghapus data ini?')" 
                                           title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                        <button class="btn btn-sm btn-info" 
                                                data-toggle="modal" 
                                                data-target="#detailModal<?php echo $warga['id']; ?>"
                                                title="Detail">
                                            <i class="fas fa-info-circle"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Detail Modal -->
                                <div class="modal fade" id="detailModal<?php echo $warga['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Detail Klasifikasi</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <h6><i class="fas fa-user"></i> Data Warga:</h6>
                                                <table class="table table-sm">
                                                    <tr>
                                                        <th width="200">Nama</th>
                                                        <td><?php echo htmlspecialchars($warga['nama_warga']); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Penghasilan</th>
                                                        <td><?php echo $warga['penghasilan']; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Jumlah Tanggungan</th>
                                                        <td><?php echo $warga['jumlah_tanggungan']; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Status Pekerjaan</th>
                                                        <td><?php echo $warga['status_pekerjaan']; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Kondisi Rumah</th>
                                                        <td><?php echo $warga['kondisi_rumah']; ?></td>
                                                    </tr>
                                                </table>

                                                <hr>

                                                <h6><i class="fas fa-chart-line"></i> Hasil Klasifikasi:</h6>
                                                <table class="table table-sm">
                                                    <tr>
                                                        <th width="200">Keputusan</th>
                                                        <td>
                                                            <span class="badge badge-<?php echo $warga['keputusan']=='Layak' ? 'success' : 'secondary'; ?> badge-pill">
                                                                <?php echo $warga['keputusan']; ?>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Confidence</th>
                                                        <td><?php echo number_format($warga['confidence'], 2); ?>%</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Rule Applied</th>
                                                        <td><code><?php echo htmlspecialchars($warga['rule_applied']); ?></code></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Tanggal Input</th>
                                                        <td><?php echo format_tanggal($warga['created_at'], true); ?></td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once('template/footer.php'); ?>
