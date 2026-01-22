<?php
/**
 * Data Latih - CRUD Interface
 * Manage training data untuk Decision Tree C4.5
 */
require_once('includes/init.php');
require_once('includes/class-c45.php');

// Check login - admin only
cek_login(['admin']);

$page = "Data Latih";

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
    $keputusan = $_POST['keputusan'];
    
    $result = db_execute($conn,
        "INSERT INTO data_latih 
        (nama_warga, penghasilan, jumlah_tanggungan, status_pekerjaan, kondisi_rumah, kepemilikan_aset, keputusan) 
        VALUES (?, ?, ?, ?, ?, ?, ?)",
        [$nama, $penghasilan, $tanggungan, $pekerjaan, $rumah, $aset, $keputusan],
        'sssssss'
    );
    
    if ($result['success']) {
        $success_message = "Data latih berhasil ditambahkan";
    } else {
        $error_messages[] = "Gagal menambahkan data";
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
    $keputusan = $_POST['keputusan'];
    
    $result = db_execute($conn,
        "UPDATE data_latih 
        SET nama_warga=?, penghasilan=?, jumlah_tanggungan=?, status_pekerjaan=?, 
            kondisi_rumah=?, kepemilikan_aset=?, keputusan=?
        WHERE id=?",
        [$nama, $penghasilan, $tanggungan, $pekerjaan, $rumah, $aset, $keputusan, $id],
        'sssssssi'
    );
    
    if ($result['success']) {
        $success_message = "Data berhasil diupdate";
    }
}

// HAPUS DATA
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $result = db_execute($conn, "DELETE FROM data_latih WHERE id=?", [$id], 'i');
    
    if ($result['success']) {
        $success_message = "Data berhasil dihapus";
    }
}

// PROSES ULANG MODEL
if (isset($_POST['proses_model'])) {
    $c45 = new DecisionTreeC45($conn);
    $tree = $c45->train();
    $rules = $c45->generateRules();
    
    $success_message = "Model Decision Tree berhasil diproses ulang! " . 
                      "Tree dibangun dan " . count($rules) . " rules berhasil di-generate.";
}

// Get all data
$data_latih = db_query($conn, "SELECT * FROM data_latih ORDER BY created_at DESC");
$latih_list = $data_latih ? $data_latih->fetch_all(MYSQLI_ASSOC) : [];

// Get data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_result = db_query($conn, "SELECT * FROM data_latih WHERE id=?", [$edit_id], 'i');
    $edit_data = $edit_result ? $edit_result->fetch_assoc() : null;
}

// Statistics
$total_data = count($latih_list);
$total_layak = count(array_filter($latih_list, fn($d) => $d['keputusan'] == 'Layak'));
$total_tidak_layak = $total_data - $total_layak;

require_once('template/header.php');
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-graduation-cap"></i> <?php echo $page; ?>
        </h1>
        <form method="POST" class="d-inline">
            <button type="submit" name="proses_model" class="btn btn-success btn-icon-split"
                    onclick="return confirm('Proses ulang model Decision Tree? Ini akan rebuild tree dari data latih yang ada.')">
                <span class="icon text-white-50">
                    <i class="fas fa-cogs"></i>
                </span>
                <span class="text">Proses Ulang Model C4.5</span>
            </button>
        </form>
    </div>

    <?php if ($success_message): ?>
        <?php echo display_alert($success_message, 'success'); ?>
    <?php endif; ?>
    
    <?php if (!empty($error_messages)): ?>
        <?php foreach ($error_messages as $error): ?>
            <?php echo display_alert($error, 'danger'); ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Data Latih</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_data; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-database fa-2x text-gray-300"></i>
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
                                Layak (<?php echo $total_data > 0 ? round(($total_layak/$total_data)*100) : 0; ?>%)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_layak; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check fa-2x text-gray-300"></i>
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
                                Tidak Layak (<?php echo $total_data > 0 ? round(($total_tidak_layak/$total_data)*100) : 0; ?>%)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_tidak_layak; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Alert -->
    <div class="alert alert-info">
        <h5 class="alert-heading"><i class="fas fa-info-circle"></i> Tentang Data Latih</h5>
        <p>Data latih digunakan untuk membangun model Decision Tree C4.5. Semakin banyak dan variatif data latih, 
           semakin akurat model dalam mengklasifikasi data baru.</p>
        <hr>
        <p class="mb-0">
            <strong>Minimum:</strong> 20 records | 
            <strong>Rekomendasi:</strong> 50-100 records | 
            <strong>Current:</strong> <?php echo $total_data; ?> records
        </p>
    </div>

    <!-- Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <?php echo $edit_data ? 'Edit' : 'Tambah'; ?> Data Latih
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
                            <label>Nama Warga (Opsional)</label>
                            <input type="text" class="form-control" name="nama_warga" 
                                   value="<?php echo $edit_data ? htmlspecialchars($edit_data['nama_warga']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Penghasilan <span class="text-danger">*</span></label>
                            <select class="form-control" name="penghasilan" required>
                                <option value="">-- Pilih --</option>
                                <option value="Rendah" <?php echo ($edit_data && $edit_data['penghasilan']=='Rendah')?'selected':''; ?>>Rendah</option>
                                <option value="Sedang" <?php echo ($edit_data && $edit_data['penghasilan']=='Sedang')?'selected':''; ?>>Sedang</option>
                                <option value="Tinggi" <?php echo ($edit_data && $edit_data['penghasilan']=='Tinggi')?'selected':''; ?>>Tinggi</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Jumlah Tanggungan <span class="text-danger">*</span></label>
                            <select class="form-control" name="jumlah_tanggungan" required>
                                <option value="">-- Pilih --</option>
                                <option value="Sedikit" <?php echo ($edit_data && $edit_data['jumlah_tanggungan']=='Sedikit')?'selected':''; ?>>Sedikit</option>
                                <option value="Sedang" <?php echo ($edit_data && $edit_data['jumlah_tanggungan']=='Sedang')?'selected':''; ?>>Sedang</option>
                                <option value="Banyak" <?php echo ($edit_data && $edit_data['jumlah_tanggungan']=='Banyak')?'selected':''; ?>>Banyak</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Status Pekerjaan <span class="text-danger">*</span></label>
                            <select class="form-control" name="status_pekerjaan" required>
                                <option value="">-- Pilih --</option>
                                <option value="Tetap" <?php echo ($edit_data && $edit_data['status_pekerjaan']=='Tetap')?'selected':''; ?>>Tetap</option>
                                <option value="Tidak Tetap" <?php echo ($edit_data && $edit_data['status_pekerjaan']=='Tidak Tetap')?'selected':''; ?>>Tidak Tetap</option>
                                <option value="Tidak Bekerja" <?php echo ($edit_data && $edit_data['status_pekerjaan']=='Tidak Bekerja')?'selected':''; ?>>Tidak Bekerja</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Kondisi Rumah <span class="text-danger">*</span></label>
                            <select class="form-control" name="kondisi_rumah" required>
                                <option value="">-- Pilih --</option>
                                <option value="Layak" <?php echo ($edit_data && $edit_data['kondisi_rumah']=='Layak')?'selected':''; ?>>Layak</option>
                                <option value="Kurang Layak" <?php echo ($edit_data && $edit_data['kondisi_rumah']=='Kurang Layak')?'selected':''; ?>>Kurang Layak</option>
                                <option value="Tidak Layak" <?php echo ($edit_data && $edit_data['kondisi_rumah']=='Tidak Layak')?'selected':''; ?>>Tidak Layak</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Kepemilikan Aset <span class="text-danger">*</span></label>
                            <select class="form-control" name="kepemilikan_aset" required>
                                <option value="">-- Pilih --</option>
                                <option value="Tidak Ada" <?php echo ($edit_data && $edit_data['kepemilikan_aset']=='Tidak Ada')?'selected':''; ?>>Tidak Ada</option>
                                <option value="Sedikit" <?php echo ($edit_data && $edit_data['kepemilikan_aset']=='Sedikit')?'selected':''; ?>>Sedikit</option>
                                <option value="Banyak" <?php echo ($edit_data && $edit_data['kepemilikan_aset']=='Banyak')?'selected':''; ?>>Banyak</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Keputusan (Ground Truth) <span class="text-danger">*</span></label>
                            <select class="form-control" name="keputusan" required>
                                <option value="">-- Pilih --</option>
                                <option value="Layak" <?php echo ($edit_data && $edit_data['keputusan']=='Layak')?'selected':''; ?>>Layak</option>
                                <option value="Tidak Layak" <?php echo ($edit_data && $edit_data['keputusan']=='Tidak Layak')?'selected':''; ?>>Tidak Layak</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" name="<?php echo $edit_data ? 'edit' : 'tambah'; ?>" class="btn btn-primary">
                        <i class="fas fa-save"></i> <?php echo $edit_data ? 'Update' : 'Simpan'; ?>
                    </button>
                    <?php if ($edit_data): ?>
                        <a href="data-latih.php" class="btn btn-secondary">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Data Latih</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Penghasilan</th>
                            <th>Tanggungan</th>
                            <th>Pekerjaan</th>
                            <th>Rumah</th>
                            <th>Aset</th>
                            <th>Keputusan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($latih_list)): ?>
                            <tr>
                                <td colspan="9" class="text-center">Belum ada data</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($latih_list as $index => $data): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo $data['nama_warga'] ?: '-'; ?></td>
                                    <td><?php echo $data['penghasilan']; ?></td>
                                    <td><?php echo $data['jumlah_tanggungan']; ?></td>
                                    <td><?php echo $data['status_pekerjaan']; ?></td>
                                    <td><?php echo $data['kondisi_rumah']; ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $data['kepemilikan_aset']=='Tidak Ada'?'danger':($data['kepemilikan_aset']=='Sedikit'?'warning':'success'); ?>">
                                            <?php echo $data['kepemilikan_aset'] ?? '-'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?php echo $data['keputusan']=='Layak' ? 'success' : 'secondary'; ?>">
                                            <?php echo $data['keputusan']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="?edit=<?php echo $data['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?hapus=<?php echo $data['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Yakin hapus?')">
                                            <i class="fas fa-trash"></i>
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
