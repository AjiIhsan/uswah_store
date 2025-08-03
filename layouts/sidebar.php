<?php
// Ambil jumlah status pesanan
$prosesCount = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM transaksi_pembelian WHERE status = 'pesanan dalam proses'"))['total'];
$kirimCount  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM transaksi_pembelian WHERE status = 'pesanan dikirim'"))['total'];
$selesaiCount = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM transaksi_pembelian WHERE status = 'pesanan selesai'"))['total'];
?>

<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">

        <!-- Dashboard -->
        <li class="nav-item">
            <a class="nav-link <?= ($activePage == 'dashboard') ? '' : 'collapsed'; ?>" href="../admin/index.php">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-heading">Pages Admin</li>

        <!-- Data Pelanggan -->
        <li class="nav-item">
            <a class="nav-link <?= ($activePage == 'pelanggan') ? '' : 'collapsed'; ?>" href="../datapelanggan/index.php">
                <i class="bi bi-people"></i>
                <span>Data Pelanggan</span>
            </a>
        </li>

        <!-- Data Kategori -->
        <li class="nav-item">
            <a class="nav-link <?= ($activePage == 'kategori') ? '' : 'collapsed'; ?>" href="../kategori/index.php">
                <i class="bi bi-tags"></i>
                <span>Data Kategori</span>
            </a>
        </li>

        <!-- Data Barang -->
        <li class="nav-item">
            <a class="nav-link <?= ($activePage == 'barang') ? '' : 'collapsed'; ?>" href="../barang/index.php">
                <i class="bi bi-box-seam"></i>
                <span>Data Barang</span>
            </a>
        </li>

      <!-- Data Pemesanan -->
<li class="nav-item">
    <a class="nav-link d-flex justify-content-between align-items-center <?= ($activePage == 'pemesanan') ? '' : 'collapsed'; ?>" href="../pemesanan/index.php">
        <div>
            <i class="bi bi-cart-check"></i>
            <span>Data Pemesanan</span>
        </div>
        <div class="d-flex flex-column align-items-end">
            <?php if ($prosesCount > 0): ?>
                <span class="badge bg-primary mb-1"><?= $prosesCount ?></span>
            <?php endif; ?>
            
        </div>
    </a>
</li>



        <!-- Laporan -->
        <li class="nav-item">
            <a class="nav-link <?= ($activePage == 'laporan') ? '' : 'collapsed'; ?>" href="../laporan/index.php">
                <i class="bi bi-bar-chart-line"></i>
                <span>Laporan</span>
            </a>
        </li>

    </ul>
</aside>