<?php
session_start();
include("../koneksi.php");

// Cek login
if (!isset($_SESSION['id_pelanggan'])) {
    header("Location: login.php");
    exit;
}

$id_pelanggan = $_SESSION['id_pelanggan'];

// Ambil data pemesanan khusus pelanggan yang login
$query = mysqli_query($koneksi, "
    SELECT tp.*, b.nama_barang, b.foto 
    FROM transaksi_pembelian tp
    JOIN barang b ON tp.kode_barang = b.kode_barang
    WHERE tp.id_pelanggan = '$id_pelanggan'
    ORDER BY tp.tanggal_transaksi DESC
");
?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pemesanan - USWAH STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Tambahkan ini sebelum tag </body> -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { background-color: #f8f9fa; }
        .navbar-brand { font-weight: bold; color: #0d6efd !important; }
        .table th, .table td { vertical-align: middle; }
        .img-produk { width: 60px; height: 60px; object-fit: contain; background-color: #fff; border: 1px solid #ddd; }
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
                    <a class="nav-link position-relative" href="keranjang.php">
                        <i class="bi bi-cart"></i> Keranjang
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link" href="pemesanan.php">Pemesanan</a></li>
            </ul>
            <a href="../logout.php" class="btn btn-outline-primary">Logout</a>
        </div>
    </div>
</nav>

<!-- Konten -->
<div class="container py-5">
    <h2 class="text-center fw-bold mb-4">Riwayat Pemesanan</h2>

    <?php if (mysqli_num_rows($query) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total Harga</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
$no = 1;
while ($row = mysqli_fetch_assoc($query)): 
    $status = $row['status'] ?? '';
    $badge = '';

    if ($status === 'pesanan dalam proses') {
        $badge = '<span class="badge bg-primary">Pesanan Dalam Proses</span>';
    } elseif ($status === 'pesanan dikirim') {
        $badge = '<span class="badge bg-warning text-dark">Pesanan Dikirim</span>';
    } elseif ($status === 'pesanan selesai') {
        $badge = '<span class="badge bg-success">Pesanan Selesai</span>';
    }
?>
<tr>
    <td class="text-center"><?= $no++; ?></td>
    <td class="text-center">
        <img src="../assets/img/barang/<?= htmlspecialchars($row['foto']); ?>" alt="Produk" class="img-produk">
    </td>
    <td><?= htmlspecialchars($row['nama_barang']); ?></td>
    <td class="text-center"><?= $row['jumlah_barang']; ?></td>
    <td>Rp <?= number_format($row['harga_barang'], 0, ',', '.'); ?></td>
    <td class="text-danger fw-semibold">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
    <td class="text-center"><?= date('d M Y', strtotime($row['tanggal_transaksi'])); ?></td>
    <td class="text-center">
    <?= $badge; ?>
    <?php if ($status === 'pesanan dikirim'): ?>
    <form id="form-konfirmasi-<?= $row['no_transaksi']; ?>" action="konfirmasi_pesanan.php" method="GET" class="d-none">
        <input type="hidden" name="id" value="<?= $row['no_transaksi']; ?>">
    </form>

    <div class="text-center mt-2">
        <button 
            type="button"
            class="btn btn-success btn-sm px-3 py-1 d-flex align-items-center gap-1 shadow-sm mx-auto"
            onclick="konfirmasiPesanan('<?= $row['no_transaksi']; ?>')"
        >
            <i class="bi bi-check-circle-fill"></i> Konfirmasi Pesanan
        </button>
    </div>
<?php endif; ?>
</td>

</tr>
<?php endwhile; ?>

                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            <i class="bi bi-info-circle-fill"></i> Anda belum melakukan pemesanan. Silakan lanjutkan berbelanja.
        </div>
        <div class="text-center">
            <a href="index.php" class="btn btn-primary"><i class="bi bi-cart-plus"></i> Belanja Sekarang</a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Pastikan urutan seperti ini -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function konfirmasiPesanan(id) {
        Swal.fire({
            title: 'Konfirmasi Pesanan',
            text: 'Apakah Anda yakin pesanan sudah diterima?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, sudah diterima',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-konfirmasi-' + id).submit();
            }
        });
    }
</script>


</body>
</html>
