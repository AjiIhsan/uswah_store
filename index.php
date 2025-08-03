<?php
include("koneksi.php");

// === Tambahan: Ambil data kategori untuk dropdown
$kategori = mysqli_query($koneksi, "SELECT * FROM category ORDER BY nama_category ASC");

// === Tambahan: Filter produk berdasarkan kategori
$where = '';
if (isset($_GET['kategori']) && $_GET['kategori'] != '') {
    $idKategori = intval($_GET['kategori']);
    $where = "WHERE id_category = $idKategori";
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
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
        <div class="container">
            <img src="../assets/img/logo.jpg" alt="Logo" style="height: 50px; width: auto;">
            <a class="navbar-brand fw-bold fs-3" href="#">USWAH STORE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#produk">Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
                </ul>
                <a href="login/login.php" class="btn btn-outline-primary">Login</a>
            </div>
        </div>
    </nav>

    <div class="mb-4">
        <div class="swiper swiper-container">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img src="assets/img/carousel/gambar1.png" class="w-100 d-block rounded-0 shadow" style="height: 400px; object-fit: cover;" alt="Slide 1">
                </div>
                <div class="swiper-slide">
                    <img src="assets/img/carousel/gambar2.png" class="w-100 d-block rounded-0 shadow" style="height: 400px; object-fit: cover;" alt="Slide 2">
                </div>
                <div class="swiper-slide">
                    <img src="assets/img/carousel/gambar1.png" class="w-100 d-block rounded-0 shadow" style="height: 400px; object-fit: cover;" alt="Slide 3">
                </div>
                <div class="swiper-slide">
                    <img src="assets/img/carousel/gambar2.png" class="w-100 d-block rounded-0 shadow" style="height: 400px; object-fit: cover;" alt="Slide 2">
                </div>
                <div class="swiper-slide">
                    <img src="assets/img/carousel/gambar1.png" class="w-100 d-block rounded-0 shadow" style="height: 400px; object-fit: cover;" alt="Slide 3">
                </div>
                <div class="swiper-slide">
                    <img src="assets/img/carousel/gambar2.png" class="w-100 d-block rounded-0 shadow" style="height: 400px; object-fit: cover;" alt="Slide 2">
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
                                    <img src="assets/img/barang/<?= $row['foto']; ?>"
                                        alt="<?= $row['nama_barang']; ?>"
                                        class="w-100 h-100 object-fit-contain">
                                </div>
                                <div class="card-body text-center">
                                    <h6 class="fw-bold mb-2"><?= $row['nama_barang']; ?></h6>
                                    <p class="text-danger">Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?></p>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="harus_login.php" class="btn btn-sm custom-bg text-white">Beli</a>
                                        <a href="pelanggan/detail_barang.php?kode=<?= $row['kode_barang'] ?>" class="btn btn-info btn-sm">Detail</a>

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
</body>

</html>