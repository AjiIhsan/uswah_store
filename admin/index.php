<?php
session_start();
include '../koneksi.php'; // sesuaikan dengan lokasi file koneksi
$activePage = 'dashboard';
$pageTitle = "Dashboard - Sistem Informasi Keuangan";

// Cek apakah user login sebagai admin
if (!isset($_SESSION['admin_username'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='../login/login.php';</script>";
    exit;
}

// Ambil nama admin dari database
$username = mysqli_real_escape_string($koneksi, $_SESSION['admin_username']);
$query = mysqli_query($koneksi, "SELECT nama FROM admin WHERE username = '$username'");
$data = mysqli_fetch_assoc($query);
$nama_admin = $data['nama'];

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>
<?php
// Cek pesanan dalam proses
$cekPesananProses = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi_pembelian WHERE status = 'pesanan dalam proses'");
$dataPesananProses = mysqli_fetch_assoc($cekPesananProses);
$jumlahPesananProses = $dataPesananProses['total'];

// Cek pesanan dikirim
$cekPesananKirim = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi_pembelian WHERE status = 'pesanan dikirim'");
$dataPesananKirim = mysqli_fetch_assoc($cekPesananKirim);
$jumlahPesananKirim = $dataPesananKirim['total'];
?>


<!-- Load Chart.js (jika ingin digunakan) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<main id="main" class="main">

    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">

            <!-- Welcome Alert -->
            <div class="col-lg-12 ">
                <div class="alert alert-success">
                    Selamat datang, <strong><?= htmlspecialchars($nama_admin); ?></strong> di Sistem Informasi E-Commerce <strong>Pada Toko Uswah Store</strong>.
                </div>
            </div>
<?php if ($jumlahPesananProses > 0): ?>
    <div class="col-lg-12 ">
        <div class="alert alert-warning">
            <strong>Ada <?= $jumlahPesananProses; ?> pesanan baru!</strong> Segera proses pemesanan.
        </div>
    </div>
<?php endif; ?>

<?php if ($jumlahPesananKirim > 0): ?>
    <div class="col-lg-12">
        <div class="alert alert-info">
            <strong>Ada <?= $jumlahPesananKirim; ?> pesanan yang sedang dikirim.</strong> Pastikan pengiriman berjalan lancar.
        </div>
    </div>
<?php endif; ?>


            <?php
            // Hitung jumlah data dari masing-masing tabel
            $jumlahPelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pelanggan"))['total'];
            $jumlahPemesanan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi_pembelian"))['total'];
            $jumlahBarang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang"))['total'];
            $jumlahKategori = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM category"))['total'];
            ?>

            <!-- Card Pelanggan -->
            <div class="col-md-6 col-xl-3 mb-4">
                <div class="card text-white bg-primary shadow h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white fw-bold fs-5">Data Pelanggan</div>
                            <div class="fs-4"><?= $jumlahPelanggan; ?></div>
                        </div>
                        <i class="bi bi-people-fill fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>

            <!-- Card Pemesanan -->
            <div class="col-md-6 col-xl-3 mb-4">
                <div class="card text-white bg-success shadow h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white fw-bold fs-5">Data Pemesanan</div>
                            <div class="fs-4"><?= $jumlahPemesanan; ?></div>
                        </div>
                        <i class="bi bi-cart-check-fill fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>

            <!-- Card Barang -->
            <div class="col-md-6 col-xl-3 mb-4">
                <div class="card text-white bg-warning shadow h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white fw-bold fs-5">Data Barang</div>
                            <div class="fs-4"><?= $jumlahBarang; ?></div>
                        </div>
                        <i class="bi bi-box-seam fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>

            <!-- Card Kategori -->
            <div class="col-md-6 col-xl-3 mb-4">
                <div class="card text-white bg-danger shadow h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white fw-bold fs-5">Data Kategori</div>
                            <div class="fs-4"><?= $jumlahKategori; ?></div>
                        </div>
                        <i class="bi bi-tags-fill fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>

        </div>
        <!-- Grafik Pemesanan -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Grafik Pemesanan per Bulan (<?= date('Y') ?>)</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartPemesanan" height="100"></canvas>
                </div>
            </div>
        </div>

    </section>
    <?php
    $bulanArray = [];
    $jumlahArray = [];

    $grafikData = mysqli_query($koneksi, "
    SELECT 
        DATE_FORMAT(tanggal_transaksi, '%M') AS bulan,
        COUNT(*) AS jumlah
    FROM transaksi_pembelian
    WHERE YEAR(tanggal_transaksi) = YEAR(CURDATE())
    GROUP BY DATE_FORMAT(tanggal_transaksi, '%M'), MONTH(tanggal_transaksi)
    ORDER BY MONTH(tanggal_transaksi)
");

    while ($row = mysqli_fetch_assoc($grafikData)) {
        $bulanArray[] = $row['bulan'];
        $jumlahArray[] = $row['jumlah'];
    }

    ?>


</main>

<?php include '../layouts/footer.php'; ?>

<script>
    const ctx = document.getElementById('chartPemesanan').getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($bulanArray); ?>,
            datasets: [{
                label: 'Jumlah Pemesanan',
                data: <?= json_encode($jumlahArray); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    precision: 0
                }
            }
        }
    });
</script>