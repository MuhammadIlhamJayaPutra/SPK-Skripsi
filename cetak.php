<?php
require_once('includes/init.php');

$user_role = get_role();
if ($user_role == 'admin' || $user_role == 'user') {
	$metode = isset($_GET['metode']) ? $_GET['metode'] : 'ahp';
	$judul = 'Hasil Akhir Perankingan SAW';
	$query_str = "SELECT * FROM hasil JOIN alternatif ON hasil.id_alternatif=alternatif.id_alternatif ORDER BY hasil.nilai DESC";
	if ($metode == 'ahp') {
		$judul = 'Hasil Akhir Perankingan AHP';
		$query_str = "SELECT * FROM kriteria ORDER BY bobot DESC";
	} elseif ($metode == 'electre') {
		$judul = 'IMPLEMENTASI METODE ANALYTICAL HIERARCHY PROCESS (AHP) DAN ELIMINATION ET CHOIX TRADUISANT LA REALITE (ELECTRE) UNTUK REKOMENDASI KEGIATAN BENAHI RAPORT PENDIDIKAN';
		$query_str = "SELECT * FROM hasil_electre JOIN alternatif ON hasil_electre.id_alternatif=alternatif.id_alternatif ORDER BY hasil_electre.nilai ASC";
	}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Cetak Hasil Perankingan</title>
	<style>
		body {
			font-family: 'Nunito', Arial, sans-serif;
			background: #f8f9fc;
			color: #5a5c69;
		}
		.header-cetak {
			text-align: center;
			margin-bottom: 10px;
		}
		.header-cetak h1 {
			font-size: 2.2em;
			margin: 0;
			font-weight: bold;
			letter-spacing: 2px;
			color: #4e73df;
		}
		.header-cetak .subjudul {
			font-size: 1.1em;
			margin-bottom: 10px;
			color: #858796;
		}
		.pilih-metode {
			text-align: center;
			margin-bottom: 20px;
		}
		table {
			border-collapse: collapse;
			width: 80%;
			margin: 0 auto 30px auto;
			background: #fff;
			box-shadow: 0 2px 8px rgba(78,115,223,0.07);
			border-radius: 8px;
			overflow: hidden;
		}
		th, td {
			border: 1.5px solid #4e73df;
			padding: 10px 14px;
			text-align: center;
			font-size: 1.05em;
		}
		th {
			background: #eaecf4;
			color: #4e73df;
			font-size: 1.1em;
			font-weight: bold;
			border-bottom: 3px solid #4e73df;
		}
		tr:nth-child(even) td {
			background: #f8f9fc;
		}
		.footer-cetak {
			width: 80%;
			margin: 40px auto 0 auto;
			font-size: 1em;
			color: #858796;
		}
		.footer-cetak .tanggal {
			float: right;
		}
		.footer-cetak .ttd {
			margin-top: 60px;
			text-align: right;
		}
		@media print {
			.pilih-metode, .btn-print {
				display: none !important;
			}
			body {
				background: #fff;
				color: #222;
			}
			.header-cetak h1, .header-cetak .subjudul, th {
				color: #222 !important;
				background: #fff !important;
			}
			th, td {
				border: 2px solid #222 !important;
			}
			tr:nth-child(even) td {
				background: #fff !important;
			}
			.footer-cetak {
				margin-top: 80px;
				color: #222;
			}
		}
		.btn-print {
			display: block;
			margin: 0 auto 20px auto;
			padding: 8px 24px;
			background: #4e73df;
			color: #fff;
			border: none;
			border-radius: 4px;
			font-size: 1em;
			cursor: pointer;
			box-shadow: 0 2px 6px rgba(78,115,223,0.12);
			transition: background 0.2s;
		}
		.btn-print:hover {
			background: #2e59d9;
		}
	</style>
</head>
<body>
	<div class="header-cetak">
		<h1>SISTEM PENDUKUNG KEPUTUSAN</h1>
		<div class="subjudul">Laporan Hasil Perankingan Tahun <?php echo date('Y'); ?></div>
	</div>
	<div class="pilih-metode">
		<form method="get" action="">
			<label for="metode"><b>Pilih Metode:</b></label>
			<select name="metode" id="metode" onchange="this.form.submit()">
				<option value="ahp" <?php if(@$_GET['metode']=='ahp') echo 'selected';?>>AHP</option>
				<option value="electre" <?php if(@$_GET['metode']=='electre') echo 'selected';?>>ELECTRE</option>
			</select>
			<span style="font-size:0.95em;">(Pilih sebelum print)</span>
		</form>
	</div>
	<button class="btn-print" onclick="window.print()">Print</button>
	<div style="width:100%;margin:0 auto;text-align:center;">
		<h4><?= $judul ?></h4>
		<?php if ($metode == 'ahp'): ?>
			<p><small>Bobot kriteria berdasarkan perhitungan AHP (Analytical Hierarchy Process)</small></p>
		<?php elseif ($metode == 'electre'): ?>
			<p><small>Ranking berdasarkan metode ELECTRE (Elimination Et Choice Translating Reality)</small></p>
			<p><small><strong>Catatan:</strong> Ranking berdasarkan nilai terkecil (nilai 1 = ranking terbaik)</small></p>
		<?php endif; ?>
		<br />
		<?php
		if ($metode == 'ahp') {
			?>
			<table>
				<thead><tr><th>Kode Kriteria</th><th>Nama Kriteria</th><th>Bobot</th><th>Ranking</th></tr></thead>
				<tbody>
					<?php
					$no = 0;
					$query = mysqli_query($koneksi, $query_str);
					while ($data = mysqli_fetch_array($query)) {
						$no++;
					?>
						<tr>
							<td><?= $data['kode_kriteria'] ?></td>
							<td><?= $data['kriteria'] ?></td>
							<td><?= number_format($data['bobot'], 6) ?></td>
							<td><?= $no ?></td>
						</tr>
					<?php
					}
					?>
				</tbody>
			</table>
			<?php
		} else {
			?>
			<table width="100%" cellspacing="0" cellpadding="5" border="1">
				<thead>
					<tr align="center">
						<th>Nama Alternatif</th>
					<th width="15%">Rank</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$no = 0;
					$query = mysqli_query($koneksi, $query_str);
					while ($data = mysqli_fetch_array($query)) {
						$no++;
					?>
						<tr align="center">
							<td align="left"><?= $data['alternatif'] ?></td>
							<td><?= $no; ?></td>
						</tr>
					<?php
					}
					?>
				</tbody>
			</table>
			<?php
		}
		?>
	</div>
	<div class="footer-cetak">
		<div class="tanggal">Tanggal Cetak: <?php echo date('d-m-Y'); ?></div>
		<div class="ttd">Tanda Tangan:<br><br><br><br>(...........................................)</div>
	</div>
</body>
</html>

<?php
} else {
	header('Location: login.php');
}
?>