<?php
/**
 * Dashboard - Modern C4.5 System
 * Sistem Bantuan Sosial Warga
 */
require_once('includes/init.php');
cek_login(['admin', 'ketua_rt']);

$page = "Dashboard";
$user_role = get_role();

// Get Statistics
$stats = [];

// Total Warga
$result = db_query($conn, "SELECT COUNT(*) as total FROM data_warga");
$stats['total_warga'] = $result ? $result->fetch_assoc()['total'] : 0;

// Layak
$result = db_query($conn, "SELECT COUNT(*) as total FROM data_warga WHERE keputusan = 'Layak'");
$stats['total_layak'] = $result ? $result->fetch_assoc()['total'] : 0;

// Tidak Layak
$result = db_query($conn, "SELECT COUNT(*) as total FROM data_warga WHERE keputusan = 'Tidak Layak'");
$stats['total_tidak_layak'] = $result ? $result->fetch_assoc()['total'] : 0;

// Total Data Latih
$result = db_query($conn, "SELECT COUNT(*) as total FROM data_latih");
$stats['total_data_latih'] = $result ? $result->fetch_assoc()['total'] : 0;

// Total Rules
$result = db_query($conn, "SELECT COUNT(*) as total FROM rules");
$stats['total_rules'] = $result ? $result->fetch_assoc()['total'] : 0;

// Average Confidence
$result = db_query($conn, "SELECT AVG(confidence) as avg_confidence FROM data_warga WHERE confidence > 0");
$stats['avg_confidence'] = $result ? $result->fetch_assoc()['avg_confidence'] : 0;

// Recent Classifications (5 latest)
$recent = db_query($conn, "SELECT * FROM data_warga ORDER BY created_at DESC LIMIT 5");
$recent_list = $recent ? $recent->fetch_all(MYSQLI_ASSOC) : [];

// Percentage
$percentage_layak = $stats['total_warga'] > 0 ? ($stats['total_layak'] / $stats['total_warga']) * 100 : 0;

require_once('template/header.php');
?>

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-home"></i> Dashboard
        </h1>
        <div>
            <span class="text-muted">
                <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['nama_lengkap'] ?? $_SESSION['username']); ?>
                <span class="badge badge-<?php echo $user_role == 'admin' ? 'danger' : 'info'; ?> ml-2">
                    <?php echo strtoupper($user_role); ?>
                </span>
            </span>
        </div>
    </div>

    <!-- Welcome Alert -->
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <h5 class="alert-heading">
            <i class="fas fa-check-circle"></i> Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap'] ?? $_SESSION['username']); ?>!
        </h5>
        <p class="mb-0">Anda masuk sebagai <strong><?php echo ucfirst($user_role); ?></strong>. 
           Sistem Decision Tree C4.5 siap digunakan untuk klasifikasi kelayakan bantuan sosial.</p>
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>

    <!-- Statistics Cards Row 1 -->
    <div class="row">
        <!-- Total Warga -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Warga Terdata</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_warga']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Layak -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Layak Menerima Bantuan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_layak']; ?></div>
                            <small class="text-success">
                                <?php echo number_format($percentage_layak, 1); ?>% dari total
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tidak Layak -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Tidak Layak</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_tidak_layak']; ?></div>
                            <small class="text-muted">
                                <?php echo number_format(100 - $percentage_layak, 1); ?>% dari total
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Avg Confidence -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Rata-rata Confidence</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo number_format($stats['avg_confidence'] ?? 0, 1); ?>%
                            </div>
                            <small class="text-info">
                                Akurasi klasifikasi
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards Row 2 (System Info) -->
    <div class="row">
        <!-- Data Latih -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Data Latih</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_data_latih']; ?> records</div>
                            <?php if ($stats['total_data_latih'] < 20): ?>
                                <small class="text-danger">⚠️ Minimum 20 recommended</small>
                            <?php else: ?>
                                <small class="text-success">✅ Sufficient</small>
                            <?php endif; ?>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Rules -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Decision Rules</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_rules']; ?> rules</div>
                            <small class="text-muted">Generated from tree</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-code-branch fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Status -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                System Status</div>
                            <div class="h5 mb-0 font-weight-bold text-success">
                                <i class="fas fa-circle"></i> Online
                            </div>
                            <small class="text-muted">
                                Model: <?php echo $stats['total_rules'] > 0 ? 'Trained' : 'Not Trained'; ?>
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-server fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-primary">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-bolt"></i> Quick Actions
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <?php if ($user_role == 'admin'): ?>
                    <div class="col-md-3 mb-3">
                        <a href=" data-warga.php" class="btn btn-primary btn-block btn-icon-split">
                            <span class="icon text-white-50">
                                <i class="fas fa-users"></i>
                            </span>
                            <span class="text">Kelola Data Warga</span>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="data-latih.php" class="btn btn-warning btn-block btn-icon-split">
                            <span class="icon text-white-50">
                                <i class="fas fa-graduation-cap"></i>
                            </span>
                            <span class="text">Kelola Data Latih</span>
                        </a>
                    </div>
                <?php else: ?>
                    <div class="col-md-3 mb-3">
                        <a href="data-warga.php" class="btn btn-primary btn-block btn-icon-split">
                            <span class="icon text-white-50">
                                <i class="fas fa-plus"></i>
                            </span>
                            <span class="text">Input Data Warga</span>
                        </a>
                    </div>
                <?php endif; ?>
                
                <div class="col-md-3 mb-3">
                    <a href="proses-c45.php" class="btn btn-info btn-block btn-icon-split">
                        <span class="icon text-white-50">
                            <i class="fas fa-calculator"></i>
                        </span>
                        <span class="text">Lihat Perhitungan</span>
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="pohon-keputusan.php" class="btn btn-success btn-block btn-icon-split">
                        <span class="icon text-white-50">
                            <i class="fas fa-project-diagram"></i>
                        </span>
                        <span class="text">Visualisasi Tree</span>
                        </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="hasil-keputusan.php" class="btn btn-secondary btn-block btn-icon-split">
                        <span class="icon text-white-50">
                            <i class="fas fa-chart-pie"></i>
                        </span>
                        <span class="text">Lihat Hasil</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Classifications -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-history"></i> Klasifikasi Terbaru (5 Data Terakhir)
            </h6>
        </div>
        <div class="card-body">
            <?php if (empty($recent_list)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Belum ada data warga yang diklasifikasi. 
                    <a href="data-warga.php">Tambahkan data warga</a> untuk memulai.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>Nama Warga</th>
                                <th>Penghasilan</th>
                                <th>Tanggungan</th>
                                <th>Pekerjaan</th>
                                <th>Rumah</th>
                                <th>Keputusan</th>
                                <th>Confidence</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_list as $w): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($w['nama_warga']); ?></strong></td>
                                    <td>
                                        <span class="badge badge-<?php echo $w['penghasilan']=='Rendah'?'danger':($w['penghasilan']=='Sedang'?'warning':'success'); ?>">
                                            <?php echo $w['penghasilan']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $w['jumlah_tanggungan']; ?></td>
                                    <td><?php echo $w['status_pekerjaan']; ?></td>
                                    <td><?php echo $w['kondisi_rumah']; ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $w['keputusan']=='Layak'?'success':'secondary'; ?> badge-pill">
                                            <?php echo $w['keputusan']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-<?php echo $w['confidence']>=80?'success':($w['confidence']>=60?'info':'warning'); ?>">
                                            <?php echo number_format($w['confidence'], 1); ?>%
                                        </span>
                                    </td>
                                    <td class="text-muted small"><?php echo format_tanggal($w['created_at'], true); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <a href="hasil-keputusan.php" class="btn btn-sm btn-outline-primary mt-2">
                    <i class="fas fa-arrow-right"></i> Lihat Semua Hasil
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Info Cards Row -->
    <div class="row">
        <!-- Algorithm Info -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 bg-gradient-info">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-info-circle"></i> Tentang Decision Tree C4.5
                    </h6>
                </div>
                <div class="card-body">
                    <p>Sistem ini menggunakan algoritma Decision Tree C4.5 untuk mengklasifikasi kelayakan warga menerima bantuan sosial.</p>
                    <h6 class="font-weight-bold">Fitur Utama:</h6>
                    <ul>
                        <li>Auto-classification menggunakan trained model</li>
                        <li>Gain Ratio untuk pemilihan atribut terbaik</li>
                        <li>IF-THEN rules yang mudah dipahami</li>
                        <li>Visualisasi pohon keputusan interaktif</li>
                        <li>Confidence score untuk setiap keputusan</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Help Card -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 bg-gradient-warning">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-question-circle"></i> Panduan Singkat
                    </h6>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold">Untuk Admin:</h6>
                    <ol>
                        <li>Kelola <strong>Data Latih</strong> (minimal 20 records)</li>
                        <li>Klik "Proses Ulang Model" jika update data latih</li>
                        <li>Input <strong>Data Warga</strong> untuk klasifikasi otomatis</li>
                        <li>Lihat hasil di menu <strong>Hasil & Laporan</strong></li>
                    </ol>
                    
                    <h6 class="font-weight-bold mt-3">Untuk Ketua RT:</h6>
                    <ol>
                        <li>Input data warga via <strong>Data Warga</strong></li>
                        <li>Sistem otomatis klasifikasi kelayakan</li>
                        <li>Lihat visualisasi di <strong>Pohon Keputusan</strong></li>
                        <li>Generate laporan untuk RT</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

</div>

<?php require_once('template/footer.php'); ?>