<?php
/**
 * Laporan - Report Generation
 * Export ke PDF dan Excel/CSV
 */
require_once('includes/init.php');

cek_login(['admin']);

$page = "Laporan";
$user_role = get_role();

// Filter parameters
$filter_keputusan = isset($_GET['keputusan']) ? $_GET['keputusan'] : '';
$filter_date_start = isset($_GET['date_start']) ? $_GET['date_start'] : '';
$filter_date_end = isset($_GET['date_end']) ? $_GET['date_end'] : '';

// Build query with filters
$where_clauses = [];
$params = [];
$types = '';

if (!empty($filter_keputusan)) {
    $where_clauses[] = "keputusan = ?";
    $params[] = $filter_keputusan;
    $types .= 's';
}

if (!empty($filter_date_start)) {
    $where_clauses[] = "DATE(created_at) >= ?";
    $params[] = $filter_date_start;
    $types .= 's';
}

if (!empty($filter_date_end)) {
    $where_clauses[] = "DATE(created_at) <= ?";
    $params[] = $filter_date_end;
    $types .= 's';
}

$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";
$query = "SELECT * FROM data_warga $where_sql ORDER BY created_at DESC";

if (!empty($params)) {
    $result = db_query($conn, $query, $params, $types);
} else {
    $result = db_query($conn, $query);
}

$data_list = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Statistics
$total = count($data_list);
$total_layak = count(array_filter($data_list, fn($d) => $d['keputusan'] == 'Layak'));
$total_tidak_layak = $total - $total_layak;

// Handle Export
if (isset($_GET['export'])) {
    $export_type = $_GET['export'];

    if ($export_type == 'excel') {
        // Export as CSV (Excel-compatible)
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=laporan-bantuan-sosial-' . date('Y-m-d') . '.csv');

        $output = fopen('php://output', 'w');

        // BOM for Excel UTF-8 compatibility
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Header row
        fputcsv($output, ['No', 'Nama Warga', 'Penghasilan', 'Jumlah Tanggungan', 'Status Pekerjaan', 'Keputusan', 'Confidence (%)', 'Tanggal Input']);

        // Data rows
        $no = 1;
        foreach ($data_list as $row) {
            fputcsv($output, [
                $no++,
                $row['nama_warga'],
                $row['penghasilan'],
                $row['jumlah_tanggungan'],
                $row['status_pekerjaan'],            
                $row['keputusan'],
                number_format($row['confidence'] ?? 0, 2),
                $row['created_at']
            ]);
        }

        fclose($output);
        exit;
    }

    if ($export_type == 'pdf') {
        // Generate HTML-based PDF (print-friendly)
        ?>
        <!DOCTYPE html>
        <html lang="id">

        <head>
            <meta charset="UTF-8">
            <title>Laporan Bantuan Sosial</title>
            <style>
                @media print {
                    body {
                        margin: 0;
                    }

                    .no-print {
                        display: none !important;
                    }
                }

                body {
                    font-family: Arial, sans-serif;
                    font-size: 12px;
                    padding: 20px;
                }

                h1,
                h2,
                h3 {
                    text-align: center;
                    margin: 0;
                }

                h1 {
                    font-size: 18px;
                    margin-bottom: 5px;
                }

                h2 {
                    font-size: 14px;
                    font-weight: normal;
                    margin-bottom: 5px;
                }

                h3 {
                    font-size: 12px;
                    font-weight: normal;
                    color: #666;
                    margin-bottom: 20px;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 20px;
                }

                th,
                td {
                    border: 1px solid #333;
                    padding: 8px;
                    text-align: left;
                }

                th {
                    background: #4472C4;
                    color: white;
                    font-weight: bold;
                }

                tr:nth-child(even) {
                    background: #f2f2f2;
                }

                .layak {
                    color: green;
                    font-weight: bold;
                }

                .tidak-layak {
                    color: gray;
                }

                .summary {
                    margin-top: 30px;
                    padding: 15px;
                    background: #f9f9f9;
                    border: 1px solid #ddd;
                }

                .summary table {
                    width: auto;
                    margin: 0;
                }

                .summary td,
                .summary th {
                    padding: 5px 15px;
                }

                .footer {
                    margin-top: 50px;
                    text-align: right;
                }

                .btn-print {
                    padding: 10px 30px;
                    background: #4472C4;
                    color: white;
                    border: none;
                    cursor: pointer;
                    font-size: 14px;
                    margin: 20px auto;
                    display: block;
                }
            </style>
        </head>

        <body>
            <button class="btn-print no-print" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>

            <h1>LAPORAN HASIL KLASIFIKASI BANTUAN SOSIAL</h1>
            <h2>Sistem Pendukung Keputusan - Decision Tree C4.5</h2>
            <h3>Tanggal Cetak: <?php echo format_tanggal(date('Y-m-d'), false); ?></h3>

            <?php if (!empty($filter_date_start) || !empty($filter_date_end) || !empty($filter_keputusan)): ?>
                <p><strong>Filter:</strong>
                    <?php if (!empty($filter_keputusan))
                        echo "Keputusan: $filter_keputusan | "; ?>
                    <?php if (!empty($filter_date_start))
                        echo "Dari: $filter_date_start | "; ?>
                    <?php if (!empty($filter_date_end))
                        echo "Sampai: $filter_date_end"; ?>
                </p>
            <?php endif; ?>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Warga</th>
                        <th>Penghasilan</th>
                        <th>Tanggungan</th>
                        <th>Pekerjaan</th>
                        <th>Keputusan</th>
                        <th>Confidence</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($data_list as $row): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_warga']); ?></td>
                            <td><?php echo $row['penghasilan']; ?></td>
                            <td><?php echo $row['jumlah_tanggungan']; ?></td>
                            <td><?php echo $row['status_pekerjaan']; ?></td>
                            <td class="<?php echo $row['keputusan'] == 'Layak' ? 'layak' : 'tidak-layak'; ?>">
                                <?php echo $row['keputusan']; ?>
                            </td>
                            <td><?php echo number_format($row['confidence'] ?? 0, 1); ?>%</td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($data_list)): ?>
                        <tr>
                            <td colspan="9" style="text-align:center;">Tidak ada data</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="summary">
                <h4>Ringkasan:</h4>
                <table>
                    <tr>
                        <th>Total Data</th>
                        <td><?php echo $total; ?> warga</td>
                    </tr>
                    <tr>
                        <th>Layak Menerima Bantuan</th>
                        <td style="color:green;font-weight:bold;"><?php echo $total_layak; ?> warga
                            (<?php echo $total > 0 ? round(($total_layak / $total) * 100) : 0; ?>%)</td>
                    </tr>
                    <tr>
                        <th>Tidak Layak</th>
                        <td><?php echo $total_tidak_layak; ?> warga
                            (<?php echo $total > 0 ? round(($total_tidak_layak / $total) * 100) : 0; ?>%)</td>
                    </tr>
                </table>
            </div>

            <div class="footer">
                <p>Mengetahui,</p>
                <br><br><br>
                <p>___________________</p>
                <p>( )</p>
            </div>

            <p class="no-print" style="text-align:center; margin-top:30px;">
                <a href="laporan.php">← Kembali ke Halaman Laporan</a>
            </p>
        </body>

        </html>
        <?php
        exit;
    }
}

require_once('template/header.php');
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-file-alt"></i> <?php echo $page; ?>
        </h1>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-filter"></i> Filter Data
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="" class="row">
                <div class="col-md-3 mb-3">
                    <label>Keputusan</label>
                    <select name="keputusan" class="form-control">
                        <option value="">-- Semua --</option>
                        <option value="Layak" <?php echo $filter_keputusan == 'Layak' ? 'selected' : ''; ?>>Layak</option>
                        <option value="Tidak Layak" <?php echo $filter_keputusan == 'Tidak Layak' ? 'selected' : ''; ?>>Tidak
                            Layak</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="date_start" class="form-control" value="<?php echo $filter_date_start; ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label>Tanggal Akhir</label>
                    <input type="date" name="date_end" class="form-control" value="<?php echo $filter_date_end; ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label>&nbsp;</label>
                    <div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Filter
                        </button>
                        <a href="laporan.php" class="btn btn-secondary">
                            <i class="fas fa-sync"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-left-primary shadow">
                <div class="card-body py-3">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Data</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total; ?> warga</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-success shadow">
                <div class="card-body py-3">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Layak</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_layak; ?> warga</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-danger shadow">
                <div class="card-body py-3">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Tidak Layak</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_tidak_layak; ?> warga</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Buttons -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-success">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-download"></i> Export Laporan
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <a href="?export=pdf&keputusan=<?php echo $filter_keputusan; ?>&date_start=<?php echo $filter_date_start; ?>&date_end=<?php echo $filter_date_end; ?>"
                        class="btn btn-danger btn-lg btn-block" target="_blank">
                        <i class="fas fa-file-pdf fa-2x mb-2 d-block"></i>
                        Export ke PDF
                        <small class="d-block">Print-friendly, dengan tanda tangan</small>
                    </a>
                </div>
                <div class="col-md-6 mb-3">
                    <a href="?export=excel&keputusan=<?php echo $filter_keputusan; ?>&date_start=<?php echo $filter_date_start; ?>&date_end=<?php echo $filter_date_end; ?>"
                        class="btn btn-success btn-lg btn-block">
                        <i class="fas fa-file-excel fa-2x mb-2 d-block"></i>
                        Export ke Excel (CSV)
                        <small class="d-block">Bisa dibuka di Excel/Google Sheets</small>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Preview -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-eye"></i> Preview Data (<?php echo $total; ?> records)
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable">
                    <thead class="thead-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Warga</th>
                            <th>Penghasilan</th>
                            <th>Tanggungan</th>
                            <th>Pekerjaan</th>
                            <th>Keputusan</th>
                            <th>Confidence</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data_list)): ?>
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data sesuai filter</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1;
                            foreach ($data_list as $row): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_warga']); ?></td>
                                    <td>
                                        <span
                                            class="badge badge-<?php echo $row['penghasilan'] == 'Rendah' ? 'danger' : ($row['penghasilan'] == 'Sedang' ? 'warning' : 'success'); ?>">
                                            <?php echo $row['penghasilan']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $row['jumlah_tanggungan']; ?></td>
                                    <td><?php echo $row['status_pekerjaan']; ?></td>
                                    <td>
                                        <span
                                            class="badge badge-<?php echo $row['keputusan'] == 'Layak' ? 'success' : 'secondary'; ?> badge-pill">
                                            <?php echo $row['keputusan']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($row['confidence'] ?? 0, 1); ?>%</td>
                                    <td class="small"><?php echo format_tanggal($row['created_at'], true); ?></td>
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
