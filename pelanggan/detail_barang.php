<?php
include '../koneksi.php';
session_start();

$totalItem = 0;
if (isset($_SESSION['keranjang']) && is_array($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        $totalItem += $item['jumlah'];
    }
}

// Ambil kode barang dari URL
if (!isset($_GET['kode'])) {
    echo "<script>alert('Kode barang tidak ditemukan'); window.location='index.php';</script>";
    exit;
}

$kode_barang = mysqli_real_escape_string($koneksi, $_GET['kode']);

// Ambil data barang berdasarkan kode_barang
$query = mysqli_query($koneksi, "
    SELECT b.*, c.nama_category 
    FROM barang b 
    JOIN category c ON b.id_category = c.id_category 
    WHERE b.kode_barang = '$kode_barang'
");

$barang = mysqli_fetch_assoc($query);
if (!$barang) {
    echo "<script>alert('Data barang tidak ditemukan'); window.location='index.php';</script>";
    exit;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Detail Barang - USWAH STORE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .custom-bg {
            background-color: #007bff;
        }

        .custom-bg:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body class="bg-light">

<!-- Header -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container align-items-center">
        <!-- Logo dan Brand -->
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold fs-3 text-primary" href="#">
            <img src="../assets/img/logo.jpg" alt="Logo" style="height: 50px; width: auto;">
            USWAH STORE
        </a>

        <!-- Toggle button (mobile) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu utama -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-2">
                <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#produk">Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
                <li class="nav-item">
                    <a class="nav-link position-relative" href="keranjang.php">
                        <i class="bi bi-cart"></i> Keranjang
                        <?php if ($totalItem > 0): ?>
                            <span class="badge bg-danger position-absolute top-0 start-100 translate-middle">
                                <?= $totalItem; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>

            <!-- Tombol Logout -->
            <div class="d-flex align-items-center gap-3">
                <a href="../logout.php" class="btn btn-outline-primary">Logout</a>
            </div>
        </div>
    </div>

    <!-- Text berjalan hanya tampil di desktop -->
    <div class="bg-light py-1 d-none d-md-block">
        <div class="container">
            <marquee class="text-primary fw-semibold small">
                Selamat datang di USWAH STORE — Belanja mudah, cepat & terpercaya!
            </marquee>
        </div>
    </div>
</nav>

    <!-- Detail Produk -->
    <div class="container my-5">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Detail Barang</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Gambar Produk -->
                    <div class="col-md-5 mb-3 mb-md-0">
                        <?php
                        $fotoPath = !empty($barang['foto']) ? '../assets/img/barang/' . $barang['foto'] : '../assets/img/barang/default.png';
                        ?>
                        <img src="<?= $fotoPath ?>" alt="Foto Barang" class="img-fluid rounded shadow-sm" style="object-fit: cover; width: 100%; max-height: 400px;">
                    </div>

                    <!-- Informasi Produk -->
                    <div class="col-md-7">
                        <h5 class="fw-bold mb-3"><?= htmlspecialchars($barang['nama_barang']) ?></h5>
                        <p class="text-muted mb-1">Kategori: <strong><?= htmlspecialchars($barang['nama_category']) ?></strong></p>
                        <p class="mb-1">Kode Barang: <strong><?= htmlspecialchars($barang['kode_barang']) ?></strong></p>
                        <p class="mb-1">Harga Jual: <span class="text-danger fw-semibold">Rp <?= number_format($barang['harga_jual'], 0, ',', '.') ?></span></p>
                        <p class="mb-4">Stok Tersedia: <strong><?= $barang['stok_barang'] ?> unit</strong></p>
                        <div class="mb-4">
                        <h6 class="fw-semibold">Deskripsi:</h6>
                            <p><?= nl2br(htmlspecialchars($barang['deskripsi'])) ?></p>
                        </div>
                        <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Footer -->
    <footer class="bg-white text-dark py-4 mt-5" id="contact">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Tautan</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-dark text-decoration-none">Beranda</a></li>
                        <li><a href="index.php#produk" class="text-dark text-decoration-none">Produk</a></li>
                        <li><a href="index.php#about" class="text-dark text-decoration-none">Tentang Kami</a></li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5>Kontak</h5>
                    <p>Email: uswahstore@email.com</p>
                    <p>WhatsApp: <a href="https://wa.me/6287723788475" class="text-decoration-none">+62 877-2378-8475</a></p>
                    <p><a href="https://www.instagram.com/uswah_mc" class="text-decoration-none"><i class="bi bi-instagram"></i> Instagram</a></p>
                </div>
            </div>
            <div class="text-center pt-3 border-top mt-3">
                <small>&copy; 2025 USWAH STORE. All rights reserved.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>