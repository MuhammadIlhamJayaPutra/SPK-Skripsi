<?php
require_once('includes/init.php');

$user_role = get_role();
if ($user_role == 'admin' || $user_role == 'user') {

	$page = "Hasil";
	require_once('template/header.php');
?>

	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800"><i class="fas fa-fw fa-chart-area"></i> Data Hasil Akhir</h1>

		<a href="cetak.php" target="_blank" class="btn btn-primary"> <i class="fa fa-print"></i> Cetak Data </a>
	</div>

	<div class="row justify-content-center">
		<div class="col-md-6 mb-4">
			<div class="card shadow">
				<div class="card-header py-3 bg-success text-white">
					<h6 class="m-0 font-weight-bold"><i class="fa fa-table"></i> Kriteria AHP dengan Bobot</h6>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered" width="100%" cellspacing="0">
							<thead class="bg-success text-white">
								<tr align="center">
									<th>Kode Kriteria</th>
									<th>Nama Kriteria</th>
									<th>Bobot</th>
									<th>Rank</th>
								</tr>
							</thead>
							<tbody>
							<?php
							$no = 0;
							$query = mysqli_query($koneksi, "SELECT * FROM kriteria ORDER BY bobot DESC");
							while ($data = mysqli_fetch_array($query)) {
								$no++;
							?>
								<tr align="center">
									<td><?= $data['kode_kriteria'] ?></td>
									<td align="left"><?= $data['kriteria'] ?></td>
									<td><?= number_format($data['bobot'], 6) ?></td>
									<td><?= $no; ?></td>
								</tr>
							<?php } ?>
							</tbody>
						</table>
					</div>
					<div class="mt-3">
						<small class="text-muted">
							<strong>Total Bobot:</strong> 
							<?php 
							$total_bobot = mysqli_fetch_array(mysqli_query($koneksi, "SELECT SUM(bobot) as total FROM kriteria"));
							echo number_format($total_bobot['total'], 6);
							?>
						</small>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-6 mb-4">
			<div class="card shadow">
				<div class="card-header py-3 bg-info text-white">
					<h6 class="m-0 font-weight-bold"><i class="fa fa-table"></i> Hasil ELECTRE</h6>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered" width="100%" cellspacing="0">
							<thead class="bg-info text-white">
								<tr align="center">
									<th>Nama Alternatif</th>
									
									<th width="15%">Rank</th>
								</tr>
							</thead>
							<tbody>
							<?php
							$no = 0;
							// Perbaiki query: ORDER BY nilai ASC untuk ranking yang benar (nilai terkecil = ranking terbaik)
							$query = mysqli_query($koneksi, "SELECT * FROM hasil_electre JOIN alternatif ON hasil_electre.id_alternatif=alternatif.id_alternatif ORDER BY hasil_electre.nilai ASC");
							while ($data = mysqli_fetch_array($query)) {
								$no++;
							?>
								<tr align="center">
									<td align="left"><?= $data['alternatif'] ?></td>
									<td><?= $no; ?></td>
								</tr>
							<?php } ?>
							</tbody>
						</table>
					</div>
					<div class="mt-3">
						<small class="text-muted">
							<strong>Catatan:</strong> Ranking berdasarkan nilai terkecil (nilai 1 = ranking terbaik)
						</small>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Tambahan: Verifikasi Data -->
	<div class="row justify-content-center">
		<div class="col-md-12 mb-4">
			<div class="card shadow">
				<div class="card-header py-3 bg-warning text-white">
					<h6 class="m-0 font-weight-bold"><i class="fa fa-info-circle"></i> Verifikasi Data</h6>
				</div>
				<div class="card-body">
					<div class="row">
						<div class="col-md-3">
							<div class="text-center">
								<h4 class="text-primary"><?php 
									$kriteria_count = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM kriteria"));
									echo $kriteria_count['total'];
								?></h4>
								<p class="text-muted">Total Kriteria</p>
							</div>
						</div>
						<div class="col-md-3">
							<div class="text-center">
								<h4 class="text-success"><?php 
									$alternatif_count = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM alternatif"));
									echo $alternatif_count['total'];
								?></h4>
								<p class="text-muted">Total Alternatif</p>
							</div>
						</div>
						<div class="col-md-3">
							<div class="text-center">
								<h4 class="text-info"><?php 
									$penilaian_count = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM penilaian"));
									echo $penilaian_count['total'];
								?></h4>
								<p class="text-muted">Total Penilaian</p>
							</div>
						</div>
						<div class="col-md-3">
							<div class="text-center">
								<h4 class="text-warning"><?php 
									$bobot_total = mysqli_fetch_array(mysqli_query($koneksi, "SELECT SUM(bobot) as total FROM kriteria"));
									echo number_format($bobot_total['total'], 6);
								?></h4>
								<p class="text-muted">Total Bobot</p>
							</div>
						</div>
					</div>
					
					<!-- Tambahan: Verifikasi Hasil ELECTRE -->
					<div class="row mt-4">
						<div class="col-md-6">
							<div class="text-center">
								<h4 class="text-danger"><?php 
									$electre_count = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM hasil_electre"));
									echo $electre_count['total'];
								?></h4>
								<p class="text-muted">Total Hasil ELECTRE</p>
							</div>
						</div>
						<div class="col-md-6">
							<div class="text-center">
								<h4 class="text-secondary"><?php 
									$ahp_count = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM hasil_ahp"));
									echo $ahp_count['total'];
								?></h4>
								<p class="text-muted">Total Hasil AHP</p>
							</div>
						</div>
					</div>
					
					<!-- Verifikasi TOP 3 ELECTRE -->
					<div class="mt-4 p-3 bg-light rounded">
						<h6><i class="fa fa-trophy"></i> TOP 3 Hasil ELECTRE:</h6>
						<?php
						$top3_query = mysqli_query($koneksi, "SELECT a.alternatif, h.nilai 
															FROM hasil_electre h 
															JOIN alternatif a ON h.id_alternatif = a.id_alternatif 
															ORDER BY h.nilai ASC 
															LIMIT 3");
						$rank = 1;
						while ($top3 = mysqli_fetch_array($top3_query)) {
							echo '<div class="mb-1">';
							echo '<strong>' . $rank . '.</strong> ' . $top3['alternatif'] . ' (Nilai: ' . $top3['nilai'] . ')';
							echo '</div>';
							$rank++;
						}
						?>
					</div>
				</div>
			</div>
		</div>
	</div>

<?php
	require_once('template/footer.php');
} else {
	header('Location: login.php');
}
?>