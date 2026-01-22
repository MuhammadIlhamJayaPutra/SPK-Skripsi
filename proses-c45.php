<?php
/**
 * Proses C4.5 - Step-by-step Calculation Display
 * Menampilkan proses perhitungan Decision Tree C4.5
 */
require_once('includes/init.php');
require_once('includes/class-c45.php');

cek_login(['admin', 'ketua_rt']);

$page = "Proses C4.5";

// Initialize C4.5
$c45 = new DecisionTreeC45($conn);
$c45->loadTrainingData();

// Get training data
$training_data = $c45->getTrainingData();
$attributes = ['penghasilan', 'jumlah_tanggungan', 'status_pekerjaan', 'kondisi_rumah'];

// Hitung untuk tampilan
$entropy_total = $c45->calculateEntropy($training_data);
$class_counts = array_count_values(array_column($training_data, 'keputusan'));

// Calculation untuk semua atribut
$selection = $c45->selectBestAttribute($training_data, $attributes);
$calculations = $selection['calculations'];
$best_attr = $selection['attribute'];

require_once('template/header.php');
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-calculator"></i> <?php echo $page; ?>
    </h1>

    <div class="alert alert-info">
        <h5><i class="fas fa-info-circle"></i> Tentang Proses C4.5</h5>
        <p>Halaman ini menampilkan perhitungan step-by-step algoritma Decision Tree C4.5 
           berdasarkan data latih yang tersedia. Setiap tahap dijelaskan dengan detail untuk 
           memudahkan pemahaman proses klasifikasi.</p>
    </div>

    <!-- Tahap 1: Entropy Total -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-chart-line"></i> Tahap 1: Perhitungan Entropy Total
            </h6>
        </div>
        <div class="card-body">
            <h6>Formula: Entropy(S) = -Σ(p<sub>i</sub> × log<sub>2</sub>(p<sub>i</sub>))</h6>
            
            <div class="table-responsive mt-3">
                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th>Kelas</th>
                            <th>Jumlah</th>
                            <th>Probabilitas (p<sub>i</sub>)</th>
                            <th>log<sub>2</sub>(p<sub>i</sub>)</th>
                            <th>p<sub>i</sub> × log<sub>2</sub>(p<sub>i</sub>)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total = count($training_data);
                        $entropy_parts = [];
                        foreach ($class_counts as $class => $count):
                            $prob = $count / $total;
                            $log_prob = log($prob, 2);
                            $part = $prob * $log_prob;
                            $entropy_parts[] = -$part;
                        ?>
                            <tr>
                                <td><strong><?php echo $class; ?></strong></td>
                                <td><?php echo $count; ?></td>
                                <td><?php echo round($prob, 4); ?></td>
                                <td><?php echo round($log_prob, 4); ?></td>
                                <td><?php echo round($part, 4); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-success">
                        <tr>
                            <th colspan="4">Entropy Total</th>
                            <th><?php echo round($entropy_total, 4); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="alert alert-success">
                <strong>Hasil:</strong> Entropy(S) = <?php echo round($entropy_total, 4); ?>
                <br><small>Nilai entropy tinggi menunjukkan data yang heterogen (mixed).</small>
            </div>
        </div>
    </div>

    <!-- Tahap 2-4: Information Gain, Split Info, Gain Ratio -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-success text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-chart-bar"></i> Tahap 2-4: Perhitungan Gain Ratio untuk Setiap Atribut
            </h6>
        </div>
        <div class="card-body">
            <h6>Formula:</h6>
            <ul>
                <li><strong>Information Gain:</strong> Gain(S,A) = Entropy(S) - Σ((|S<sub>v</sub>|/|S|) × Entropy(S<sub>v</sub>))</li>
                <li><strong>Split Info:</strong> SplitInfo(S,A) = -Σ((|S<sub>v</sub>|/|S|) × log<sub>2</sub>(|S<sub>v</sub>|/|S|))</li>
                <li><strong>Gain Ratio:</strong> GainRatio(S,A) = Gain(S,A) / SplitInfo(S,A)</li>
            </ul>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>Atribut</th>
                            <th>Information Gain</th>
                            <th>Split Info</th>
                            <th>Gain Ratio</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($calculations as $attr => $calc): ?>
                            <tr class="<?php echo $attr == $best_attr ? 'table-success' : ''; ?>">
                                <td>
                                    <strong><?php echo ucwords(str_replace('_', ' ', $attr)); ?></strong>
                                </td>
                                <td><?php echo round($calc['information_gain'], 4); ?></td>
                                <td><?php echo round($calc['split_info'], 4); ?></td>
                                <td><strong><?php echo round($calc['gain_ratio'], 4); ?></strong></td>
                                <td>
                                    <?php if ($attr == $best_attr): ?>
                                        <span class="badge badge-success">
                                            <i class="fas fa-check"></i> Terpilih
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="alert alert-success">
                <h6><i class="fas fa-award"></i> Atribut Terpilih sebagai Root Node:</h6>
                <h4><?php echo ucwords(str_replace('_', ' ', $best_attr)); ?></h4>
                <p class="mb-0">
                    <strong>Gain Ratio:</strong> <?php echo round($calculations[$best_attr]['gain_ratio'], 4); ?>
                    <br><small>Atribut dengan Gain Ratio tertinggi dipilih karena memberikan pemisahan data 
                    yang paling baik dan tidak bias terhadap atribut dengan banyak nilai.</small>
                </p>
            </div>
        </div>
    </div>

    <!-- Detail Perhitungan per Atribut -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-info text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-list"></i> Detail Perhitungan per Atribut
            </h6>
        </div>
        <div class="card-body">
            <div class="accordion" id="accordionCalculation">
                <?php foreach ($attributes as $index => $attr): ?>
                    <div class="card">
                        <div class="card-header" id="heading<?php echo $index; ?>">
                            <h2 class="mb-0">
                                <button class="btn btn-link btn-block text-left <?php echo $index > 0 ? 'collapsed' : ''; ?>" 
                                        type="button" data-toggle="collapse" 
                                        data-target="#collapse<?php echo $index; ?>">
                                    <i class="fas fa-angle-down"></i>
                                    <strong><?php echo ucwords(str_replace('_', ' ', $attr)); ?></strong>
                                    - Gain Ratio: <?php echo round($calculations[$attr]['gain_ratio'], 4); ?>
                                    <?php if ($attr == $best_attr): ?>
                                        <span class="badge badge-success ml-2">Terpilih</span>
                                    <?php endif; ?>
                                </button>
                            </h2>
                        </div>
                        <div id="collapse<?php echo $index; ?>" 
                             class="collapse <?php echo $index == 0 ? 'show' : ''; ?>" 
                             data-parent="#accordionCalculation">
                            <div class="card-body">
                                <?php
                                // Group data by attribute value
                                $grouped = [];
                                foreach ($training_data as $row) {
                                    $nilai = $row[$attr];
                                    $grouped[$nilai][] = $row;
                                }
                                ?>
                                
                                <h6>Pembagian Data berdasarkan <?php echo ucwords(str_replace('_', ' ', $attr)); ?>:</h6>
                                <table class="table table-sm table-bordered">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Nilai</th>
                                            <th>Total</th>
                                            <th>Layak</th>
                                            <th>Tidak Layak</th>
                                            <th>Entropy</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($grouped as $value => $subset): ?>
                                            <?php
                                            $subset_entropy = $c45->calculateEntropy($subset);
                                            $subset_counts = array_count_values(array_column($subset, 'keputusan'));
                                            $layak = $subset_counts['Layak'] ?? 0;
                                            $tidak_layak = $subset_counts['Tidak Layak'] ?? 0;
                                            ?>
                                            <tr>
                                                <td><strong><?php echo $value; ?></strong></td>
                                                <td><?php echo count($subset); ?></td>
                                                <td><?php echo $layak; ?></td>
                                                <td><?php echo $tidak_layak; ?></td>
                                                <td><?php echo round($subset_entropy, 4); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>

                                <table class="table table-sm">
                                    <tr>
                                        <th>Information Gain</th>
                                        <td><?php echo round($calculations[$attr]['information_gain'], 4); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Split Info</th>
                                        <td><?php echo round($calculations[$attr]['split_info'], 4); ?></td>
                                    </tr>
                                    <tr class="table-success">
                                        <th>Gain Ratio</th>
                                        <td><strong><?php echo round($calculations[$attr]['gain_ratio'], 4); ?></strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-warning">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-cogs"></i> Langkah Selanjutnya
            </h6>
        </div>
        <div class="card-body">
            <p>Setelah root node dipilih, algoritma akan melakukan rekursi untuk membangun child nodes 
               dengan cara yang sama hingga tercapai kondisi berhenti (semua data satu kelas atau tidak ada atribut tersisa).</p>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <a href="pohon-keputusan.php" class="btn btn-success btn-block">
                        <i class="fas fa-project-diagram"></i> Lihat Pohon Keputusan Lengkap
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="rule-ifthen.php" class="btn btn-info btn-block">
                        <i class="fas fa-code-branch"></i> Lihat Rule IF-THEN
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="hasil-keputusan.php" class="btn btn-primary btn-block">
                        <i class="fas fa-chart-line"></i> Lihat Hasil Keputusan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Calculation Log dari Database -->
    <?php
    $log_result = db_query($conn, 
        "SELECT * FROM calculation_log WHERE selected_as_node = 1 ORDER BY iteration ASC LIMIT 5");
    $logs = $log_result ? $log_result->fetch_all(MYSQLI_ASSOC) : [];
    ?>
    
    <?php if (!empty($logs)): ?>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-history"></i> Riwayat Pembentukan Node (dari Database)
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="thead-dark">
                            <tr>
                                <th>Iterasi</th>
                                <th>Atribut Terpilih</th>
                                <th>Entropy</th>
                                <th>Info Gain</th>
                                <th>Gain Ratio</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td><?php echo $log['iteration']; ?></td>
                                    <td><strong><?php echo ucwords(str_replace('_', ' ', $log['atribut'])); ?></strong></td>
                                    <td><?php echo round($log['entropy'], 4); ?></td>
                                    <td><?php echo round($log['information_gain'], 4); ?></td>
                                    <td><?php echo round($log['gain_ratio'], 4); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once('template/footer.php'); ?>
