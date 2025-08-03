<?php
session_start();
include("../koneksi.php");

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

$totalItem = 0;
foreach ($_SESSION['keranjang'] as $item) {
    $totalItem += $item['jumlah'];
}

$alertStatus = '';
$alertPesan = '';

// Proses tambah ke keranjang
if (isset($_POST['tambah_keranjang'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['kode_barang']);
    $jumlah = max(1, intval($_POST['jumlah']));

    if (isset($_SESSION['keranjang'][$id])) {
        $_SESSION['keranjang'][$id]['jumlah'] += $jumlah;
    } else {
        $query = mysqli_query($koneksi, "SELECT * FROM barang WHERE kode_barang = '$id'");
        $produk = mysqli_fetch_assoc($query);
        if ($produk) {
            $_SESSION['keranjang'][$id] = [
                'nama' => $produk['nama_barang'],
                'harga' => $produk['harga_jual'],
                'foto' => $produk['foto'],
                'jumlah' => $jumlah
            ];
        }
    }

    header("Location: keranjang.php");
    exit;
}

// Proses hapus item dari keranjang
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
    unset($_SESSION['keranjang'][$_GET['id']]);
    header("Location: keranjang.php");
    exit;
}

// Proses pemesanan (checkout)
if (isset($_POST['checkout'])) {
    if (!empty($_SESSION['keranjang']) && isset($_SESSION['id_pelanggan'])) {
        $id_pelanggan = $_SESSION['id_pelanggan'];
        $tanggal = date('Y-m-d');
foreach ($_SESSION['keranjang'] as $kode_barang => $item) {
    $jumlah = $item['jumlah'];
    $cekStok = mysqli_query($koneksi, "SELECT stok_barang FROM barang WHERE kode_barang = '$kode_barang'");
    $stok = mysqli_fetch_assoc($cekStok);

    if ($stok['stok_barang'] < $jumlah) {
        $alertStatus = 'error';
        $alertPesan = "Stok barang '{$item['nama']}' tidak mencukupi!";
        break;
    }
}

        foreach ($_SESSION['keranjang'] as $kode_barang => $item) {
    $jumlah = $item['jumlah'];
    $harga = $item['harga'];
    $total_harga = $harga * $jumlah;

    // Simpan transaksi
    mysqli_query($koneksi, "INSERT INTO transaksi_pembelian 
        (id_pelanggan, kode_barang, jumlah_barang, harga_barang, total_harga, tanggal_transaksi)
        VALUES ('$id_pelanggan', '$kode_barang', '$jumlah', '$harga', '$total_harga', '$tanggal')");

    // Kurangi stok barang
    mysqli_query($koneksi, "UPDATE barang 
        SET stok_barang = stok_barang - $jumlah 
        WHERE kode_barang = '$kode_barang'");
}



        // Bersihkan keranjang setelah checkout
        $_SESSION['keranjang'] = [];

        // Set notifikasi
        $alertStatus = 'success';
        $alertPesan = 'Pesanan berhasil diproses!';
    } else {
        $alertStatus = 'error';
        $alertPesan = 'Gagal melakukan pemesanan. Pastikan Anda login dan keranjang tidak kosong.';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang - USWAH STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #f8f9fa; }
        .card-img-top { height: 160px; object-fit: contain; background-color: #fff; }
        .badge-harga { background-color: #0d6efd; font-size: 0.9rem; }
        .total-box { background: #ffffff; border-radius: 12px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.08); padding: 25px; }
        .navbar-brand { font-weight: bold; color: #0d6efd !important; }
        .btn-hapus { position: absolute; top: 10px; right: 10px; }
        .card { position: relative; transition: all 0.3s ease; }
        .card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08); }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold fs-3 text-primary" href="#">
            <img src="../assets/img/logo.jpg" alt="Logo" style="height: 50px; width: auto;">
            USWAH STORE
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#produk">Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#about">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#contact">Kontak</a></li>
                <li class="nav-item">
                    <a class="nav-link active" href="keranjang.php">
                        <i class="bi bi-cart4"></i> Keranjang
                        <?php if ($totalItem > 0): ?>
                            <span class="badge bg-danger"><?= $totalItem; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link" href="pemesanan.php">Pemesanan</a></li>
            </ul>
            <!-- Profil Pelanggan Dropdown -->
<div class="dropdown">
    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="dropdownProfil" data-bs-toggle="dropdown" aria-expanded="false">
        <img src="foto/<?= htmlspecialchars($_SESSION['pelanggan_foto'] ?? 'default.png'); ?>" alt="Foto Profil"
             class="rounded-circle me-2" width="40" height="40" style="object-fit: cover;">
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="dropdownProfil" style="min-width: 220px;">
        <!-- Header dengan Foto Besar -->
        <li class="px-3 py-3 border-bottom text-center">
            <img src="foto/<?= htmlspecialchars($_SESSION['pelanggan_foto'] ?? 'default.png'); ?>" alt="Foto Profil"
                 class="rounded-circle mb-2" width="60" height="60" style="object-fit: cover;">
            <!-- <div class="fw-semibold"><?= htmlspecialchars($_SESSION['pelanggan_nama'] ?? 'Pelanggan'); ?></div> -->
        </li>
        <!-- My Profile -->
        <li>
            <a class="dropdown-item d-flex align-items-center" href="../pelanggan/profil.php">
                <i class="bi bi-person me-2"></i>
                <span>My Profile</span>
            </a>
        </li>
        <!-- Logout -->
        <li>
            <a class="dropdown-item d-flex align-items-center text-danger" href="../logout.php">
                <i class="bi bi-box-arrow-right me-2"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</div>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h2 class="text-center fw-bold mb-4">Keranjang Belanja</h2>

    <?php if (!empty($_SESSION['keranjang'])): ?>
        <div class="row g-4">
            <?php
            $total = 0;
            foreach ($_SESSION['keranjang'] as $id => $item):
                $subtotal = $item['harga'] * $item['jumlah'];
                $total += $subtotal;
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="../assets/img/barang/<?= $item['foto']; ?>" class="card-img-top p-3" alt="Produk">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($item['nama']); ?></h5>
                            <p class="mb-1">Jumlah: <strong><?= $item['jumlah']; ?></strong></p>
                            <p class="mb-1">Harga: <span class="badge badge-harga text-white">Rp <?= number_format($item['harga'], 0, ',', '.'); ?></span></p>
                            <p class="text-danger fw-semibold">Subtotal: Rp <?= number_format($subtotal, 0, ',', '.'); ?></p>
                            <a href="keranjang.php?aksi=hapus&id=<?= urlencode($id); ?>" class="btn btn-sm btn-outline-danger">Hapus</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="row mt-5 justify-content-end">
            <div class="col-md-6 col-lg-4">
                <div class="total-box">
                    <h5>Total Belanja</h5>
                    <h3 class="text-danger fw-bold">Rp <?= number_format($total, 0, ',', '.'); ?></h3>
                    <form method="post">
                        <div class="d-grid mt-3">
                            <button type="submit" name="checkout" class="btn btn-success">Lanjut ke Pembayaran</button>
                            <a href="index.php" class="btn btn-secondary mt-2">← Kembali Belanja</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="alert alert-warning text-center mt-4">Keranjang kamu kosong!</div>
        <div class="text-center">
            <a href="index.php" class="btn btn-primary">Kembali Belanja</a>
        </div>
    <?php endif; ?>
</div>

<?php if (!empty($alertPesan)) : ?>
<script>
    Swal.fire({
        icon: '<?= $alertStatus ?>',
        title: '<?= $alertStatus === "success" ? "Berhasil" : "Gagal" ?>',
        text: '<?= $alertPesan ?>',
        confirmButtonText: 'OK'
    }).then(() => {
        window.location.href = 'index.php'; // Redirect ke halaman pelanggan
    });
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
