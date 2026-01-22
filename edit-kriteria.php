<?php 
require_once('includes/init.php');
cek_login($role = array(1));

$errors = array();
$sukses = false;

$id_kriteria = (isset($_GET['id'])) ? trim($_GET['id']) : '';

if (isset($_POST['submit'])) {
	$kode_kriteria = $_POST['kode_kriteria'];
	$nama = $_POST['nama'];

	if (!$kode_kriteria) {
		$errors[] = 'Kode kriteria tidak boleh kosong';
	}
	// Validasi Nama Kriteria
	if (!$nama) {
		$errors[] = 'Nama kriteria tidak boleh kosong';
	}

	// Jika lolos validasi lakukan hal di bawah ini
	if (empty($errors)) {
		// Hanya update kode_kriteria dan kriteria (nama)
		$update = mysqli_query($koneksi, "UPDATE kriteria SET kode_kriteria = '$kode_kriteria', kriteria = '$nama' WHERE id_kriteria = '$id_kriteria'");

		if ($update) {
			header('Location: list-kriteria.php?status=sukses-edit');
			exit();
		} else {
			$errors[] = 'Data gagal diupdate: ' . mysqli_error($koneksi);
		}
	}
}

$page = "Kriteria";
require_once('template/header.php');
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
	<h1 class="h3 mb-0 text-gray-800"><i class="fas fa-fw fa-cube"></i> Data Kriteria</h1>

	<a href="list-kriteria.php" class="btn btn-secondary btn-icon-split"><span class="icon text-white-50"><i class="fas fa-arrow-left"></i></span>
		<span class="text">Kembali</span>
	</a>
</div>

<?php if (!empty($errors)) : ?>
	<div class="alert alert-danger">
		<?php foreach ($errors as $error) : ?>
			<?php echo $error; ?>
		<?php endforeach; ?>
	</div>
<?php endif; ?>

<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-danger"><i class="fas fa-fw fa-edit"></i> Edit Data Kriteria</h6>
	</div>

	<form action="edit-kriteria.php?id=<?php echo $id_kriteria; ?>" method="post">
		<?php
		if (!$id_kriteria) {
		?>
			<div class="card-body">
				<div class="alert alert-danger">Data tidak ada</div>
			</div>
			<?php
		} else {
			$data = mysqli_query($koneksi, "SELECT * FROM kriteria WHERE id_kriteria='$id_kriteria'");
			$cek = mysqli_num_rows($data);
			if ($cek <= 0) {
			?>
				<div class="card-body">
					<div class="alert alert-danger">Data tidak ada</div>
				</div>
				<?php
			} else {
				while ($d = mysqli_fetch_array($data)) {
				?>
					<div class="card-body">
						<div class="row">
							<div class="form-group col-md-6">
								<label class="font-weight-bold">Kode Kriteria</label>
								<input autocomplete="off" type="text" name="kode_kriteria" required value="<?php echo $d['kode_kriteria']; ?>" class="form-control" />
							</div>

							<div class="form-group col-md-6">
								<label class="font-weight-bold">Nama Kriteria</label>
								<input autocomplete="off" type="text" name="nama" required value="<?php echo $d['kriteria']; ?>" class="form-control" />
							</div>						
							<div class="form-group col-md-6">
								<label class="font-weight-bold">Bobot Kriteria</label>
								<input type="text" class="form-control" value="Bobot akan diisi otomatis dari hasil AHP" readonly />
								<small class="text-info">Bobot kriteria diambil dari hasil perhitungan AHP.</small>
							</div>
						</div>
					</div>
					<div class="card-footer text-right">
						<button name="submit" value="submit" type="submit" class="btn btn-success"><i class="fa fa-save"></i> Update</button>
						<button type="reset" class="btn btn-info"><i class="fa fa-sync-alt"></i> Reset</button>
					</div>
		<?php
				}
			}
		}
		?>
	</form>
</div>

<?php
require_once('template/footer.php');
?>