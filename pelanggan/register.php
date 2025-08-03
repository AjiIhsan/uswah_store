<?php
include("../koneksi.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama          = htmlspecialchars($_POST['nama']);
    $username      = htmlspecialchars($_POST['username']);
    $password_raw  = $_POST['password'];
    $password_hash = password_hash($password_raw, PASSWORD_DEFAULT);
    $no_handphone  = htmlspecialchars($_POST['no_handphone']);
    $alamat        = htmlspecialchars($_POST['alamat']);

    // Upload foto
    $foto_name = $_FILES['foto']['name'];
    $foto_tmp  = $_FILES['foto']['tmp_name'];
    $foto_ext  = pathinfo($foto_name, PATHINFO_EXTENSION);
    $foto_new  = uniqid() . '.' . $foto_ext;
    $upload_dir = 'foto/';
    $foto_path  = $upload_dir . $foto_new;

    // Cek username sudah digunakan
    $cek = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        // Upload dan simpan data
        if (move_uploaded_file($foto_tmp, $foto_path)) {
            $query = "INSERT INTO pelanggan (nama, username, password, no_handphone, alamat, foto)
                      VALUES ('$nama', '$username', '$password_hash', '$no_handphone', '$alamat', '$foto_new')";
            if (mysqli_query($koneksi, $query)) {
                $success = true;
            } else {
                $error = "Pendaftaran gagal. Silakan coba lagi.";
            }
        } else {
            $error = "Gagal mengunggah foto.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - Uswah Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .register-box {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 550px;
        }
        .form-control, .input-group-text {
            border-radius: 25px;
        }
        .btn-register {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            border-radius: 30px;
        }
        .btn-register:hover {
            background-color: #0056b3;
        }
        .input-group .form-control {
            border-radius: 0 25px 25px 0;
        }
    </style>
</head>
<body>

<div class="register-box">
    <div class="icon-box text-center mb-3">
        <img src="../assets/img/logo.jpg" alt="Logo Uswah Store" style="width: 120px; height: 120px; object-fit: contain;">
    </div>
    <h4 class="text-center mb-4">Buat Akun Baru</h4>

    <?php if (isset($error)) : ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
            <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required
                   value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
        </div>
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="bi bi-person-badge-fill"></i></span>
            <input type="text" name="username" class="form-control" placeholder="Username" required
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        </div>
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="bi bi-phone-fill"></i></span>
            <input type="text" name="no_handphone" class="form-control" placeholder="No. Telepon" required
                   value="<?= htmlspecialchars($_POST['no_handphone'] ?? '') ?>">
        </div>
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="bi bi-house-door-fill"></i></span>
            <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat" required><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
        </div>
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input type="password" name="password" class="form-control" placeholder="Password" required minlength="6">
        </div>
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="bi bi-image-fill"></i></span>
            <input type="file" name="foto" class="form-control" accept="image/*" required>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-register">Daftar</button>
        </div>
    </form>

    <div class="text-center mt-3">
        Sudah punya akun? <a href="../login/login.php" class="fw-semibold text-decoration-none">Login di sini</a>
    </div>
</div>

<?php if (isset($success) && $success === true): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Pendaftaran Berhasil!',
            text: 'Silakan login untuk melanjutkan.',
            confirmButtonText: 'Login Sekarang'
        }).then(() => {
            window.location.href = '../login/login.php';
        });
    </script>
<?php endif; ?>

</body>
</html>
