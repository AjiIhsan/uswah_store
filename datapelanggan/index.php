<?php
session_start();
include '../koneksi.php';
$activePage = 'pelanggan';
$pageTitle = "Data Pelanggan - Sistem Informasi E-Commerce";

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
// Ambil nama admin
$username = $_SESSION['admin_username'];
$query = mysqli_query($koneksi, "SELECT nama FROM admin WHERE username = '$username'");
$data = mysqli_fetch_assoc($query);
$nama_user = $data['nama'];

include '../layouts/header.php';
include '../layouts/sidebar.php';

// Proses tambah pelanggan
$success = $error = '';
if (isset($_POST['simpan_pelanggan'])) {
    $nama       = $_POST['nama'];
    $username   = $_POST['username'];
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $no_hp      = $_POST['no_handphone'];
    $alamat     = $_POST['alamat'];

    $insert = mysqli_query($koneksi, "INSERT INTO pelanggan (nama, username, password, no_handphone, alamat) 
        VALUES ('$nama', '$username', '$password', '$no_hp', '$alamat')");

    $success = $insert ? "Pelanggan berhasil ditambahkan!" : "Gagal menambahkan pelanggan.";
}

// Proses hapus pelanggan
if (isset($_POST['hapus_pelanggan'])) {
    $id = intval($_POST['id_pelanggan']);
    $hapus = mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id_pelanggan = $id");
    $success = $hapus ? "Pelanggan berhasil dihapus." : "Gagal menghapus pelanggan.";
}
?>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Data Pelanggan</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Pelanggan</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Tabel Pelanggan</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPelanggan">
                    + Tambah Pelanggan
                </button>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>No. HP</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = mysqli_query($koneksi, "SELECT * FROM pelanggan");

                        while ($row = mysqli_fetch_assoc($sql)) {
                        ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td class="text-center">
                                    <?php if ($row['foto']) : ?>
                                        <img src="../pelanggan/foto/<?= htmlspecialchars($row['foto']); ?>" alt="Foto" width="40" height="40" class="rounded-circle">
                                    <?php else : ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>

                                <td><?= htmlspecialchars($row['nama']); ?></td>
                                <td><?= htmlspecialchars($row['username']); ?></td>
                                <td><?= htmlspecialchars($row['no_handphone'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($row['alamat'] ?? '-'); ?></td>
                                <td class="text-center">
                                    <a href="edit_kategori.php?id=<?= $row['id_pelanggan']; ?>" class="btn btn-sm btn-warning" title="Edit Kategori">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapusPelanggan"
                                        data-id="<?= $row['id_pelanggan']; ?>" data-nama="<?= htmlspecialchars($row['nama']); ?>" title="Hapus Pelanggan">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if (mysqli_num_rows($sql) === 0) { ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data pelanggan.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>

<!-- Modal Tambah Pelanggan -->
<div class="modal fade" id="modalTambahPelanggan" tabindex="-1" aria-labelledby="modalTambahPelangganLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahPelangganLabel">Tambah Pelanggan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">No. Handphone</label>
                        <input type="text" class="form-control" name="no_handphone">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" name="alamat" rows="2"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Foto</label>
                        <input type="file" class="form-control" name="foto">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="simpan_pelanggan" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Hapus Pelanggan -->
<div class="modal fade" id="modalHapusPelanggan" tabindex="-1" aria-labelledby="modalHapusPelangganLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="">
            <input type="hidden" name="id_pelanggan" id="hapus-id-pelanggan">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalHapusPelangganLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p>Yakin ingin menghapus pelanggan <strong id="hapus-nama-pelanggan"></strong>?</p>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="hapus_pelanggan" class="btn btn-danger">Hapus</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>

<!-- SweetAlert Handling -->
<?php if ($success): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= $success ?>',
            showConfirmButton: false,
            timer: 1800
        });
    </script>
<?php elseif ($error): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '<?= $error ?>',
            showConfirmButton: false,
            timer: 2000
        });
    </script>
<?php endif; ?>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const hapusModal = document.getElementById('modalHapusPelanggan');
        hapusModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nama = button.getAttribute('data-nama');

            document.getElementById('hapus-id-pelanggan').value = id;
            document.getElementById('hapus-nama-pelanggan').textContent = nama;
        });
    });
</script>