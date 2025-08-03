<?php
session_start();
include '../koneksi.php';
$activePage = 'kategori';
$pageTitle = "Data Kategori - Sistem Informasi E-Commerce";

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
include 'functions.php';

// Proses simpan kategori (jika form dikirim)
$success = $error = '';
if (isset($_POST['simpan_kategori'])) {
    $nama = $_POST['nama_category'];
    $sub = $_POST['sub_category'];

    if (tambahKategori($nama, $sub)) {
        $success = "Kategori berhasil ditambahkan!";
    } else {
        $error = "Gagal menambahkan kategori.";
    }
}
//proses update kategori    
if (isset($_POST['update_kategori'])) {
    $id = intval($_POST['id_category']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_category']);
    $sub = mysqli_real_escape_string($koneksi, $_POST['sub_category']);

    $query = mysqli_query($koneksi, "UPDATE category SET nama_category='$nama', sub_category='$sub' WHERE id_category=$id");

    if ($query) {
        $success = "Kategori berhasil diperbarui.";
    } else {
        $error = "Gagal memperbarui kategori.";
    }
}


// Proses hapus kategori
if (isset($_POST['hapus_kategori'])) {
    $id = intval($_POST['id_category']);
    $hapus = mysqli_query($koneksi, "DELETE FROM category WHERE id_category = $id");
    if ($hapus) {
        $success = "Kategori berhasil dihapus.";
    } else {
        $error = "Gagal menghapus kategori.";
    }
}
?>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Data Kategori</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Kategori</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Tabel Kategori</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKategori">
                    + Tambah Kategori
                </button>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Sub Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = mysqli_query($koneksi, "SELECT * FROM category");

                        while ($row = mysqli_fetch_assoc($sql)) {
                        ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama_category']); ?></td>
                                <td><?= $row['sub_category'] ? htmlspecialchars($row['sub_category']) : '-'; ?></td>
                                <td class="text-center">
                                    <a href="#"
                                        class="btn btn-sm btn-warning"
                                        title="Edit Kategori"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditKategori"
                                        data-id="<?= $row['id_category']; ?>"
                                        data-nama="<?= htmlspecialchars($row['nama_category']); ?>"
                                        data-sub="<?= htmlspecialchars($row['sub_category']); ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <a href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapusKategori" data-id="<?= $row['id_category']; ?>" data-nama="<?= htmlspecialchars($row['nama_category']); ?>" title="Hapus Kategori">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if (mysqli_num_rows($sql) === 0) { ?>
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data kategori.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>

<!-- Modal Tambah Kategori -->
<div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-labelledby="modalTambahKategoriLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahKategoriLabel">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_category" class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" name="nama_category" required>
                    </div>
                    <div class="mb-3">
                        <label for="sub_category" class="form-label">Sub Kategori</label>
                        <input type="text" class="form-control" name="sub_category">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="simpan_kategori" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Hapus Kategori -->
<div class="modal fade" id="modalHapusKategori" tabindex="-1" aria-labelledby="modalHapusKategoriLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="">
            <input type="hidden" name="id_category" id="hapus-id-category">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalHapusKategoriLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus kategori <strong id="hapus-nama-category"></strong>?</p>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="hapus_kategori" class="btn btn-danger">Hapus</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div class="modal fade" id="modalEditKategori" tabindex="-1" aria-labelledby="modalEditKategoriLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="">
            <input type="hidden" name="id_category" id="edit-id-category">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditKategoriLabel">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit-nama-category" class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" name="nama_category" id="edit-nama-category" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-sub-category" class="form-label">Sub Kategori</label>
                        <input type="text" class="form-control" name="sub_category" id="edit-sub-category">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="update_kategori" class="btn btn-primary">Simpan Perubahan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>
<script>
    const editModal = document.getElementById('modalEditKategori');
    editModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const nama = button.getAttribute('data-nama');
        const sub = button.getAttribute('data-sub');

        document.getElementById('edit-id-category').value = id;
        document.getElementById('edit-nama-category').value = nama;
        document.getElementById('edit-sub-category').value = sub;
    });
</script>
<!-- SweetAlert Handling -->
<script>
    const hapusModal = document.getElementById('modalHapusKategori');
    hapusModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const nama = button.getAttribute('data-nama');

        document.getElementById('hapus-id-category').value = id;
        document.getElementById('hapus-nama-category').textContent = nama;
    });
</script>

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