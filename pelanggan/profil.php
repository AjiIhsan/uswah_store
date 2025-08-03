<?php
session_start();
include '../koneksi.php';

// Cek apakah pelanggan sudah login
if (!isset($_SESSION['pelanggan_username'])) {
    echo "<script>window.location='../login/login.php';</script>";
    exit;
}

$username = $_SESSION['pelanggan_username'];

// Ambil data pelanggan
$query = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE username = '$username'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='../login/login.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya - Uswah Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f8f9fa, #e0eafc);
            font-family: 'Segoe UI', sans-serif;
        }
        .profile-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            text-align: center;
        }
        .profile-img {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #0d6efd;
            margin-bottom: 20px;
        }
        .info-table th {
            width: 150px;
            color: #555;
        }
        .btn-rounded {
            border-radius: 50px;
            padding-left: 25px;
            padding-right: 25px;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="profile-card">
                <?php
                $foto = !empty($data['foto']) ? '../pelanggan/foto/' . $data['foto'] : '../assets/img/default-profile.png';
                ?>
                <img src="<?= htmlspecialchars($foto); ?>" alt="Foto Profil" class="profile-img">
                <h3 class="fw-bold"><?= htmlspecialchars($data['nama']); ?></h3>
                <p class="text-muted mb-4">@<?= htmlspecialchars($data['username']); ?></p>

                <table class="table table-borderless text-start info-table mx-auto mb-4" style="max-width: 500px;">
                    <tr>
                        <th><i class="bi bi-telephone-fill me-2"></i>HP</th>
                        <td>: <?= htmlspecialchars($data['no_handphone']); ?></td>
                    </tr>
                    <tr>
                        <th><i class="bi bi-geo-alt-fill me-2"></i>Alamat</th>
                        <td>: <?= htmlspecialchars($data['alamat']); ?></td>
                    </tr>
                </table>

                <div class="d-flex justify-content-center gap-3 mt-4">
                    <a href="index.php" class="btn btn-outline-secondary btn-rounded">
                        <i class="bi bi-arrow-left-circle"></i> Kembali ke Beranda
                    </a>
                    <a href="edit_profil.php" class="btn btn-primary btn-rounded">
                        <i class="bi bi-pencil-square"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
