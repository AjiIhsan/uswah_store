<?php
session_start();
include('../koneksi.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // Cek login pelanggan
    $result = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE username = '$username' LIMIT 1");

    if ($result && mysqli_num_rows($result) === 1) {
        $data = mysqli_fetch_assoc($result);

        if (password_verify($password, $data['password'])) {
            $_SESSION['id_pelanggan'] = $data['id_pelanggan'];
            $_SESSION['pelanggan_nama'] = $data['nama_pelanggan'];
            $_SESSION['pelanggan_username'] = $data['username'];
            $_SESSION['pelanggan_foto'] = $data['foto'];
            $_SESSION['login_success'] = 'pelanggan';
            header("Location: ../pelanggan/index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        // Jika tidak ditemukan di pelanggan, cek admin
        $resultAdmin = mysqli_query($koneksi, "SELECT * FROM admin WHERE username = '$username'");
        if ($resultAdmin && mysqli_num_rows($resultAdmin) === 1) {
            $admin = mysqli_fetch_assoc($resultAdmin);
            if ($password == $admin['password']) {
                $_SESSION['admin_id'] = $admin['id_admin'];
                $_SESSION['admin_nama'] = $admin['nama'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['login_success'] = 'admin';
                header("Location: ../admin/index.php");
                exit;
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Akun tidak ditemukan!";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login - Uswah Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-wrapper {
            background: white;
            border-radius: 16px;
            padding: 40px 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            animation: fadeIn 0.5s ease;
        }

        .login-wrapper h4 {
            font-weight: bold;
            color: #333;
        }

        .form-control {
            border-radius: 30px;
        }

        .btn-login {
            background-color: #0d6efd;
            color: white;
            border-radius: 30px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #084298;
        }

        .text-small {
            font-size: 0.9rem;
        }

        .icon-box {
            font-size: 3rem;
            color: #0d6efd;
            margin-bottom: 10px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper text-center">
        <div class="icon-box text-center">
            <img src="../assets/img/logo.jpg" alt="Logo Uswah Store" style="width: 120px; height: 120px; object-fit: contain;">
        </div>

        <h4 class="mb-3">Login ke Uswah Store</h4>
        <p class="text-muted text-small">Silakan login untuk melanjutkan ke dashboard.</p>

        <?php if (!empty($error)) : ?>
    <div class="alert alert-danger small py-2"><?= $error; ?></div>
<?php endif; ?>

        <form method="post" class="mt-4">
            <div class="mb-3">
                <input type="text" name="username" class="form-control" placeholder="Username" required autofocus>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" name="login" class="btn btn-login w-100 py-2">Login</button>
        </form>

        <div class="mt-3 text-small">
            Belum punya akun? <a href="../pelanggan/register.php" class="text-decoration-none fw-semibold">Daftar sekarang</a>
        </div>
    </div>

    <?php if (isset($_SESSION['login_success'])): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Login Berhasil!',
                text: 'Selamat datang kembali!',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                <?php if ($_SESSION['login_success'] === 'admin'): ?>
                    window.location.href = '../admin/index.php';
                <?php else: ?>
                    window.location.href = '../pelanggan/index.php';
                <?php endif; ?>
            });
        </script>
        <?php unset($_SESSION['login_success']); ?>
    <?php endif; ?>

</body>

</html>