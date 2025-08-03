<?php
session_start();
include '../koneksi.php';
$activePage = 'barang';
$pageTitle = "Data Barang - Sistem Informasi E-Commerce";

// Cek login admin
if (!isset($_SESSION['admin_username'])) {
    echo "<script>window.location='../login/login.php';</script>";
    exit;
}
// Cek apakah user login sebagai admin
if (!isset($_SESSION['admin_username'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='../login/login.php';</script>";
    exit;
}
// Ambil nama admin dari session
$username = $_SESSION['admin_username'];
$query = mysqli_query($koneksi, "SELECT nama FROM admin WHERE username = '$username'");
$data = mysqli_fetch_assoc($query);
$nama_user = $data['nama'];

include '../layouts/header.php';
include '../layouts/sidebar.php';

include 'functions.php'; // pastikan sudah include ini

$alertPesan = '';
$alertStatus = '';

if (isset($_POST['simpan_barang'])) {
    $hasil = tambahBarang($_POST, $_FILES);
    $alertPesan = $hasil['pesan'];
    $alertStatus = $hasil['status'] ? 'success' : 'error';
}
// Edit barang (TAMBAHKAN INI)
if (isset($_POST['update_barang'])) {
    $hasil = editBarang($_POST, $_FILES);
    $alertPesan = $hasil['pesan'];
    $alertStatus = $hasil['status'] ? 'success' : 'error';

    if ($hasil['status']) {
        $editData = null; // supaya modal edit tidak muncul lagi
    }
}
$editData = null;
if (isset($_GET['edit'])) {
    $kode = mysqli_real_escape_string($koneksi, $_GET['edit']);
    $query = mysqli_query($koneksi, "SELECT * FROM barang WHERE kode_barang = '$kode'");
    $editData = mysqli_fetch_assoc($query);
}
if (isset($_POST['hapus_barang'])) {
    $kode = $_POST['kode_barang_hapus'];
    $hapus = hapusBarang($kode); // dari functions.php

    $alertStatus = $hapus['status'] ? 'success' : 'error';
    $alertPesan = $hapus['pesan'];
}
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Data Barang</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../admin/index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Barang</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Tabel Barang</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">+ Tambah Barang</button>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                            <th>Deskripsi</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = mysqli_query($koneksi, "SELECT b.*, c.nama_category FROM barang b JOIN category c ON b.id_category = c.id_category ORDER BY LPAD(SUBSTRING(b.kode_barang, 3), 5, '0')");
                        while ($row = mysqli_fetch_assoc($sql)) {
                        ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['kode_barang']); ?></td>
                                <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                <td><?= htmlspecialchars($row['nama_category']); ?></td>
                                <td>Rp <?= number_format($row['harga_beli'], 0, ',', '.'); ?></td>
                                <td>Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                                <td><?= $row['stok_barang']; ?></td>
                                <td><?= htmlspecialchars($row['deskripsi']); ?></td>
                                <td class="text-center">
                                    <?php if ($row['foto']) : ?>
                                        <img src="../assets/img/barang/<?= $row['foto']; ?>" alt="Foto" width="90">
                                    <?php else : ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="index.php?edit=<?= $row['kode_barang']; ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="#"
                                        class="btn btn-sm btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalHapusBarang"
                                        data-kode="<?= $row['kode_barang']; ?>"
                                        data-nama="<?= htmlspecialchars($row['nama_barang']); ?>">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if (mysqli_num_rows($sql) === 0) { ?>
                            <tr>
                                <td colspan="9" class="text-center">Belum ada data barang.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Hapus Barang -->
        <div class="modal fade" id="modalHapusBarang" tabindex="-1" aria-labelledby="modalHapusBarangLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form method="post" action="">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalHapusBarangLabel">Konfirmasi Hapus</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <p>Apakah Anda yakin ingin menghapus barang berikut?</p>
                            <ul>
                                <li><strong>Nama Barang:</strong> <span id="hapus-nama-barang"></span></li>
                                <li><strong>Kode Barang:</strong> <span id="tampil-kode-barang"></span></li>
                            </ul>
                            <!-- Tetap sertakan input hidden agar bisa dikirim saat submit -->
                            <input type="hidden" name="kode_barang_hapus" id="hapus-kode-barang">
                        </div>
                        <div class="modal-footer">
                            <button type="submit" name="hapus_barang" class="btn btn-danger">Hapus</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </section>
</main>

<!-- Modal Tambah Barang -->
<div class="modal fade" id="modalTambahBarang" tabindex="-1" aria-labelledby="modalTambahBarangLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahBarangLabel">Tambah Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kode_barang" class="form-label">Kode Barang</label>
                                <input type="text" class="form-control" name="kode_barang" required>
                            </div>
                            <div class="mb-3">
                                <label for="nama_barang" class="form-label">Nama Barang</label>
                                <input type="text" class="form-control" name="nama_barang" required>
                            </div>
                            <div class="mb-3">
                                <label for="id_category" class="form-label">Kategori</label>
                                <select name="id_category" class="form-select" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php
                                    $kategori = mysqli_query($koneksi, "SELECT * FROM category");
                                    while ($kat = mysqli_fetch_assoc($kategori)) {
                                        echo '<option value="' . $kat['id_category'] . '">' . htmlspecialchars($kat['nama_category']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="harga_beli" class="form-label">Harga Beli</label>
                                <input type="number" class="form-control" name="harga_beli" required>
                            </div>
                            <div class="mb-3">
                                <label for="harga_jual" class="form-label">Harga Jual</label>
                                <input type="number" class="form-control" name="harga_jual" required>
                            </div>
                            <div class="mb-3">
                                <label for="stok_barang" class="form-label">Stok</label>
                                <input type="number" class="form-control" name="stok_barang" required>
                            </div>
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi Barang</label>
                                <textarea class="form-control" name="deskripsi" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="foto" class="form-label">Foto Barang</label>
                                <input type="file" class="form-control" name="foto" accept="image/*">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="simpan_barang" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Barang -->
<?php if ($editData): ?>
    <div class="modal fade show" id="modalEditBarang" tabindex="-1" aria-labelledby="modalEditBarangLabel" style="display: block;" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-lg">
            <form method="post" action="" enctype="multipart/form-data">
                <input type="hidden" name="kode_barang_edit" value="<?= htmlspecialchars($editData['kode_barang']); ?>">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Barang</h5>
                        <a href="index.php" class="btn-close"></a>
                    </div>
                    <div class="modal-body row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Barang</label>
                                <input type="text" class="form-control" name="nama_barang_edit" value="<?= htmlspecialchars($editData['nama_barang']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="id_category_edit" class="form-select" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php
                                    $kategori = mysqli_query($koneksi, "SELECT * FROM category");
                                    while ($kat = mysqli_fetch_assoc($kategori)) {
                                        $selected = ($kat['id_category'] == $editData['id_category']) ? 'selected' : '';
                                        echo '<option value="' . $kat['id_category'] . '" ' . $selected . '>' . htmlspecialchars($kat['nama_category']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ganti Foto (Opsional)</label>
                                <input type="file" class="form-control" name="foto_edit" accept="image/*">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Harga Beli</label>
                                <input type="number" class="form-control" name="harga_beli_edit" value="<?= $editData['harga_beli']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Harga Jual</label>
                                <input type="number" class="form-control" name="harga_jual_edit" value="<?= $editData['harga_jual']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Stok</label>
                                <input type="number" class="form-control" name="stok_barang_edit" value="<?= $editData['stok_barang']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi Barang</label>
                                <textarea class="form-control" name="deskripsi_edit" rows="3" required><?= htmlspecialchars($editData['deskripsi']); ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="update_barang" class="btn btn-success">Update</button>
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Overlay -->
    <div class="modal-backdrop fade show"></div>
<?php endif; ?>





<?php include '../layouts/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if (!empty($alertPesan)) : ?>
    <script>
        Swal.fire({
            icon: '<?= $alertStatus ?>',
            title: '<?= $alertStatus === "success" ? "Berhasil!" : "Gagal!" ?>',
            text: '<?= $alertPesan ?>',
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            window.location.href = 'index.php';
        });
    </script>
<?php endif; ?>

<!-- Selalu aktif -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modalHapus = document.getElementById('modalHapusBarang');
        modalHapus.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const kode = button.getAttribute('data-kode');
            const nama = button.getAttribute('data-nama');

            modalHapus.querySelector('#hapus-kode-barang').value = kode;
            modalHapus.querySelector('#tampil-kode-barang').textContent = kode;
            modalHapus.querySelector('#hapus-nama-barang').textContent = nama;
        });
    });
</script>