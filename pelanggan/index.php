<?php
include("../koneksi.php");
session_start();



// === Tambahan: Ambil data kategori untuk dropdown
$kategori = mysqli_query($koneksi, "SELECT * FROM category ORDER BY nama_category ASC");

// === Tambahan: Filter produk berdasarkan kategori
$where = '';
if (isset($_GET['kategori']) && $_GET['kategori'] != '') {
    $idKategori = intval($_GET['kategori']);
    $where = "WHERE id_category = $idKategori";
}
// Hitung total item di keranjang
$totalItem = 0;
if (isset($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        $totalItem += $item['jumlah'];
    }
}

$produk = mysqli_query($koneksi, "SELECT * FROM barang $where ORDER BY kode_barang DESC LIMIT 8");
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>USWAH STORE - HOME</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .scroll-text {
            display: inline-block;
            animation: scroll-left 15s linear infinite;
        }
.dropdown-item:hover {
    background-color: #f0f8ff;
}

        @keyframes scroll-left {
            from {
                transform: translateX(100%);
            }

            to {
                transform: translateX(-100%);
            }
        }

        .logo-sedang {
            max-width: 200px;
            width: 100%;
            height: auto;
        }

        .input-group select.form-select {
            border-left: none !important;
        }

        .navbar-brand {
            color: #007bff !important;
        }

        .custom-bg {
            background-color: #007bff;
        }

        .custom-bg:hover {
            background-color: #0056b3;
        }

        .card-img-top img {
            transition: transform 0.3s ease;
        }

        .card-img-top img:hover {
            transform: scale(1.05);
        }

        .object-fit-cover {
            object-fit: cover;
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
                <li class="nav-item"><a class="nav-link active" href="#">Beranda</a></li>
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


    <div class="mb-4">
        <div class="swiper swiper-container">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img src="../assets/img/carousel/gambar1.png" class="w-100 d-block rounded-0 shadow" style="height: 400px; object-fit: cover;" alt="Slide 1">
                </div>
                <div class="swiper-slide">
                    <img src="../assets/img/carousel/gambar2.png" class="w-100 d-block rounded-0 shadow" style="height: 400px; object-fit: cover;" alt="Slide 2">
                </div>
                <div class="swiper-slide">
                    <img src="../assets/img/carousel/gambar1.png" class="w-100 d-block rounded-0 shadow" style="height: 400px; object-fit: cover;" alt="Slide 3">
                </div>
                <div class="swiper-slide">
                    <img src="../assets/img/carousel/gambar2.png" class="w-100 d-block rounded-0 shadow" style="height: 400px; object-fit: cover;" alt="Slide 2">
                </div>
                <div class="swiper-slide">
                    <img src="../assets/img/carousel/gambar1.png" class="w-100 d-block rounded-0 shadow" style="height: 400px; object-fit: cover;" alt="Slide 3">
                </div>
                <div class="swiper-slide">
                    <img src="../assets/img/carousel/gambar2.png" class="w-100 d-block rounded-0 shadow" style="height: 400px; object-fit: cover;" alt="Slide 2">
                </div>
                <!-- dan seterusnya -->
            </div>
        </div>
    </div>


    <!-- Produk -->
    <section id="produk" class="py-5 mt-5">
        <div class="container">
            <h2 class="text-center mb-4 fw-bold">Produk Terbaru</h2>

            <!-- === Form Filter Kategori (Tampilan Lebih Cantik) -->
            <div class="row justify-content-center mb-5">
                <div class="col-md-8 col-lg-6">
                    <form method="get" action="#produk">
                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-primary text-white fw-semibold">
                                <i class="bi bi-funnel-fill me-1"></i> Filter
                            </span>
                            <select class="form-select border-start-0" name="kategori" onchange="this.form.submit()">
                                <option value="">Semua Kategori</option>
                                <?php while ($rowKategori = mysqli_fetch_assoc($kategori)) : ?>
                                    <option value="<?= $rowKategori['id_category']; ?>"
                                        <?= isset($_GET['kategori']) && $_GET['kategori'] == $rowKategori['id_category'] ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($rowKategori['nama_category']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="bi bi-arrow-repeat"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>



            <div class="row">
                <?php
                if (mysqli_num_rows($produk) > 0) {
                    while ($row = mysqli_fetch_assoc($produk)) {
                ?>
                        <div class="col-md-6 col-lg-3 mb-4">
                            <div class="card h-100 border-0 shadow">
                                <div class="card-img-top d-flex align-items-center justify-content-center bg-white"
                                    style="height:200px; overflow:hidden;">
                                    <img src="../assets/img/barang/<?= $row['foto']; ?>"
                                        alt="<?= $row['nama_barang']; ?>"
                                        class="w-100 h-100 object-fit-contain">
                                </div>
                                <div class="card-body text-center">
                                    <h6 class="fw-bold mb-2"><?= $row['nama_barang']; ?></h6>
                                    <p class="text-danger mb-1">Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?></p>
                                    <p class="text-muted mb-3">Stok: <strong><?= $row['stok_barang']; ?></strong></p>
                                    <p class="text-muted mb-3">Deskripsi: <strong><?= $row['deskripsi']; ?></strong></p>

                                    <div class="d-flex justify-content-center">
                                        <?php if ($row['stok_barang'] > 0): ?>
                                            <form action="keranjang.php" method="post" class="text-center">
                                                <input type="hidden" name="kode_barang" value="<?= $row['kode_barang']; ?>">

                                                <!-- Plus minus -->
                                                <div class="input-group input-group-sm mx-auto mb-2" style="width: 120px;">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="kurangiJumlah(this)">−</button>
                                                    <input type="number" name="jumlah" class="form-control text-center" value="1" min="1" max="<?= $row['stok_barang']; ?>">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="tambahJumlah(this, <?= $row['stok_barang']; ?>)">+</button>
                                                </div>

                                                <!-- Tombol beli & detail samping -->
                                                <div class="d-flex justify-content-center gap-2">
                                                    <button type="submit" name="tambah_keranjang" class="btn btn-sm custom-bg text-white">Beli</button>
                                                    <a href="detail_barang.php?kode=<?= $row['kode_barang'] ?>" class="btn btn-info btn-sm">Detail</a>
                                                </div>
                                            </form>
                                        <?php else: ?>
                                            <div class="text-center">
                                                <button class="btn btn-sm btn-secondary w-100" disabled>Stok Habis</button>
                                            </div>
                                        <?php endif; ?>


                                    </div>

                                </div>

                            </div>
                        </div>
                <?php
                    }
                } else {
                    echo '<div class="col-12 text-center"><p class="text-muted">Tidak ada produk untuk kategori ini.</p></div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Tentang Kami -->
    <section id="about" class="py-5 bg-white">
        <div class="container">
            <h2 class="text-center mb-4 fw-bold">Tentang Kami</h2>
            <div class="row">
                <div class="col-md-6">
                    <p class="lead">USWAH STORE adalah toko online terpercaya yang menyediakan berbagai produk berkualitas dengan harga terjangkau. Kami berkomitmen untuk memberikan pelayanan terbaik dan pengalaman berbelanja yang mudah dan aman bagi pelanggan.</p>
                </div>
                <div class="col-md-6 text-center">
                    <img src="../assets/img/logo.jpg" class="img-fluid rounded shadow logo-sedang" alt="Tentang Uswah Store">
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white text-dark py-4 mt-5" id="contact">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Tautan</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-dark text-decoration-none">Beranda</a></li>
                        <li><a href="#produk" class="text-dark text-decoration-none">Produk</a></li>
                        <li><a href="#about" class="text-dark text-decoration-none">Tentang Kami</a></li>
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
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const swiper = new Swiper('.swiper-container', {
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            effect: 'fade'
        });
    </script>
    <script>
        function tambahJumlah(btn, stokMax) {
            let input = btn.parentElement.querySelector('input[name="jumlah"]');
            let current = parseInt(input.value);
            if (current < stokMax) input.value = current + 1;
        }

        function kurangiJumlah(btn) {
            let input = btn.parentElement.querySelector('input[name="jumlah"]');
            let current = parseInt(input.value);
            if (current > 1) input.value = current - 1;
        }
    </script>


</body>

</html>