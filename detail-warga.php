<?php
/**
 * Detail Warga - View individual warga data with classification details
 */
require_once('includes/init.php');

// Check login
cek_login(['admin']);

$page = "Detail Warga";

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

require_once('template/header.php');
?>

<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user"></i> <?php echo $page; ?>
        </h1>
        <a href="data-warga.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row">
        <!-- Data Warga Card -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-user"></i> Data Warga
                    </h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="180">Nama</th>
                            <td><strong><?php echo htmlspecialchars($warga['nama_warga']); ?></strong></td>
                        </tr>
                        <tr>
                            <th>Penghasilan</th>
                            <td>
                                <span class="badge badge-<?php 
                                    echo $warga['penghasilan']=='Rendah' ? 'danger' : 
                                         ($warga['penghasilan']=='Sedang' ? 'warning' : 'success'); 
                                ?>">
                                    <?php echo $warga['penghasilan']; ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Jumlah Tanggungan</th>
                            <td><?php echo $warga['jumlah_tanggungan']; ?></td>
                        </tr>
                        <tr>
                            <th>Status Pekerjaan</th>
                            <td><?php echo $warga['status_pekerjaan']; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Hasil Klasifikasi Card -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-<?php echo $warga['keputusan']=='Layak' ? 'success' : 'secondary'; ?> text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-chart-line"></i> Hasil Klasifikasi
                    </h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="180">Keputusan</th>
                            <td>
                                <span class="badge badge-<?php echo $warga['keputusan']=='Layak' ? 'success' : 'secondary'; ?> badge-pill" style="font-size: 1rem;">
                                    <?php echo $warga['keputusan']; ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Confidence</th>
                            <td>
                                <div class="progress" style="height: 25px;">
                                    <div class="progress-bar bg-<?php echo $warga['keputusan']=='Layak' ? 'success' : 'secondary'; ?>" 
                                         role="progressbar" 
                                         style="width: <?php echo $warga['confidence']; ?>%;" 
                                         aria-valuenow="<?php echo $warga['confidence']; ?>" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                        <?php echo number_format($warga['confidence'], 2); ?>%
                                    </div>
                                </div>
                            </td>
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
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="card shadow mb-4">
        <div class="card-body text-center">
            <a href="?edit=<?php echo $warga['id']; ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Data
            </a>
            <a href="data-warga.php?hapus=<?php echo $warga['id']; ?>" 
               class="btn btn-danger" 
               onclick="return confirm('Yakin ingin menghapus data ini?')">
                <i class="fas fa-trash"></i> Hapus Data
            </a>
            <a href="data-warga.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
</div>

<?php require_once('template/footer.php'); ?>
