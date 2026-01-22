<?php
require_once('includes/init.php');
$user_role = get_role();
if ($user_role != 'admin') {
    header('Location: index.php');
    exit;
}
$page = "Riwayat Prediksi";
require_once('template/header.php');
$q = mysqli_query($koneksi, "SELECT * FROM riwayat_prediksi ORDER BY waktu DESC");
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-fw fa-history"></i> Riwayat Prediksi</h1>
</div>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold"><i class="fa fa-table"></i> Daftar Riwayat Prediksi</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>Nama Alternatif</th>
                        <th>User</th>
                        <th>Waktu</th>
                        <th>Metode</th>
                        <th>Ranking</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_array($q)) : ?>
                        <tr>
                            <td><?= $row['nama_alternatif'] ?></td>
                            <td><?= $row['user'] ?></td>
                            <td><?= $row['waktu'] ?></td>
                            <td><?= $row['metode'] ?></td>
                            <td><?= $row['ranking'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once('template/footer.php'); ?> 