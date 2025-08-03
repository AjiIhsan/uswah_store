<?php
session_start();
if (isset($_SESSION['pelanggan_username'])) {
    header("Location: index.php");
    exit;
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Diperlukan - USWAH STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #e3f2fd, #bbdefb);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-card {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            padding: 30px;
            animation: fadeInDown 0.5s ease-out;
        }

        .login-card h4 {
            color: #0d6efd;
            font-weight: 600;
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }

        .card-footer {
            background: transparent;
            border-top: none;
            font-size: 0.85rem;
            color: #888;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="login-card text-center">
                    <div class="mb-4">
                        <i class="bi bi-shield-lock-fill display-4 text-primary"></i>
                    </div>
                    <h4 class="mb-3">Login Diperlukan</h4>
                    <p class="text-muted mb-4">Untuk melanjutkan pembelian, silakan login terlebih dahulu ke akun Anda.</p>
                    <a href="login/login.php" class="btn btn-primary px-4 mb-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login Sekarang
                    </a>
                    <div>
                        <a href="index.php" class="text-decoration-none text-muted">
                            <i class="bi bi-arrow-left-circle me-1"></i> Kembali ke Beranda
                        </a>
                    </div>
                    <div class="card-footer mt-4">
                        &copy; <?= date('Y'); ?> USWAH STORE
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>