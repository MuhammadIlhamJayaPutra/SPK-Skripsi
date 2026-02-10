<?php
/**
 * Hasil Keputusan - Summary Page
 */
require_once('includes/init.php');

cek_login(['admin', '']);

$page = "Hasil Keputusan";

// Get all classified data
$result = db_query($conn, "SELECT * FROM data_warga ORDER BY created_at DESC");
$warga_list = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Statistics
$total = count($warga_list);
$total_layak = count(array_filter($warga_list, fn($w) => $w['keputusan'] == 'Layak'));
$total_tidak_layak = $total - $total_layak;
$avg_confidence = $total > 0 ? array_sum(array_column($warga_list, 'confidence')) / $total : 0;

require_once('template/header.php');
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-chart-pie"></i> <?php echo $page; ?>
        </h1>
        <a href="laporan.php" class="btn btn-primary">
            <i class="fas fa-file-pdf"></i> Generate Laporan
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Warga Diproses</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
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

        <div class="col-xl-3 col-md-6 mb-4">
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

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Avg. Confidence</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo number_format($avg_confidence, 1); ?>%
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Distribusi Keputusan</h6>
                </div>
                <div class="card-body">
                    <canvas id="keputusanChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top 10 Warga Layak (Confidence Tertinggi)</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 300px;">
                        <table class="table table-sm">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Confidence</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $layak_sorted = array_filter($warga_list, fn($w) => $w['keputusan'] == 'Layak');
                                usort($layak_sorted, fn($a, $b) => $b['confidence'] <=> $a['confidence']);
                                $top10 = array_slice($layak_sorted, 0, 10);
                                foreach ($top10 as $w):
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($w['nama_warga']); ?></td>
                                        <td><span
                                                class="badge badge-success"><?php echo number_format($w['confidence'], 1); ?>%</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($top10)): ?>
                                    <tr>
                                        <td colspan="2" class="text-center">Belum ada data</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Hasil Keputusan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Penghasilan</th>
                            <th>Tanggungan</th>
                            <th>Pekerjaan</th>
                            <th>Keputusan</th>
                            <th>Confidence</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($warga_list as $i => $w): ?>
                            <tr>
                                <td><?php echo $i + 1; ?></td>
                                <td><?php echo htmlspecialchars($w['nama_warga']); ?></td>
                                <td><span
                                        class="badge badge-<?php echo $w['penghasilan'] == 'Rendah' ? 'danger' : ($w['penghasilan'] == 'Sedang' ? 'warning' : 'success'); ?>"><?php echo $w['penghasilan']; ?></span>
                                </td>
                                <td><?php echo $w['jumlah_tanggungan']; ?></td>
                                <td><?php echo $w['status_pekerjaan']; ?></td>
                                <td><span
                                        class="badge badge-<?php echo $w['keputusan'] == 'Layak' ? 'success' : 'secondary'; ?> badge-pill"><?php echo $w['keputusan']; ?></span>
                                </td>
                                <td><?php echo number_format($w['confidence'], 1); ?>%</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    // Pie Chart
    const ctx = document.getElementById('keputusanChart').getContext('2d');
    const keputusanChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Layak', 'Tidak Layak'],
            datasets: [{
                data: [<?php echo $total_layak; ?>, <?php echo $total_tidak_layak; ?>],
                backgroundColor: ['#4CAF50', '#9E9E9E'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>

<?php require_once('template/footer.php'); ?>