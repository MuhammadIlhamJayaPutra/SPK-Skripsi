<?php
require_once('includes/init.php');
cek_login($role = array(1));

$errors = array();
$sukses = false;

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $password2 = $_POST['password2'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    // Validasi input
    if (!$username) {
        $errors[] = 'Username tidak boleh kosong';
    }

    if (!$password) {
        $errors[] = 'Password tidak boleh kosong';
    }

    if ($password != $password2) {
        $errors[] = 'Password harus sama keduanya';
    }

    if (!$nama) {
        $errors[] = 'Nama tidak boleh kosong';
    }

    if (!$email) {
        $errors[] = 'Email tidak boleh kosong';
    }

    if (!$role) {
        $errors[] = 'Role tidak boleh kosong';
    }

    // Cek Username
    if ($username) {
        $stmt = $koneksi->prepare("SELECT * FROM user WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $errors[] = 'Username sudah digunakan';
        }
        $stmt->close();
    }

    if (empty($errors)) {
        $pass = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $koneksi->prepare("INSERT INTO user (username, password, nama, email, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $username, $pass, $nama, $email, $role);
        if ($stmt->execute()) {
            header('Location: list-user.php?status=sukses-baru');
            exit();
        } else {
            $errors[] = 'Data gagal disimpan';
        }
        $stmt->close();
    }
}

$page = "User";
require_once('template/header.php');
?>

                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-fw fa-user-plus"></i> Tambah User</h1>
                        <a href="list-user.php" class="btn btn-secondary btn-icon-split">
                            <span class="icon text-white-50"><i class="fas fa-arrow-left"></i></span>
                            <span class="text">Kembali</span>
                        </a>
                    </div>

<?php if (!empty($errors)) : ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error) : ?>
            <?php echo htmlspecialchars($error); ?><br>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Tambah User</h6>
                            </div>
                            <div class="card-body">
        <form method="post" action="">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label class="font-weight-bold">Username</label>
                    <input type="text" name="username" class="form-control" value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="font-weight-bold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                                    </div>
                                    <div class="form-group col-md-6">
                    <label class="font-weight-bold">Konfirmasi Password</label>
                    <input type="password" name="password2" class="form-control" required>
                                    </div>
                                    <div class="form-group col-md-6">
                    <label class="font-weight-bold">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '' ?>" required>
                                    </div>
                                    <div class="form-group col-md-6">
                    <label class="font-weight-bold">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
                                    </div>
                                    <div class="form-group col-md-6">
                    <label class="font-weight-bold">Role</label>
                    <select name="role" class="form-control" required>
                        <option value="">--Pilih Role--</option>
                        <option value="1" <?= (isset($_POST['role']) && $_POST['role'] == '1') ? 'selected' : '' ?>>Admin</option>
                        <option value="2" <?= (isset($_POST['role']) && $_POST['role'] == '2') ? 'selected' : '' ?>>User</option>
                                        </select>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                <button type="submit" name="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan</button>
                                <button type="reset" class="btn btn-info"><i class="fa fa-sync-alt"></i> Reset</button>
                        </div>
                    </form>
                </div>
            </div>

<?php
require_once('template/footer.php');
?>