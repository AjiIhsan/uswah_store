<?php
session_start();
include '../koneksi.php';
$activePage = 'pemesanan';
$pageTitle = "Data Pemesanan - Sistem Informasi E-Commerce";

if (!isset($_SESSION['admin_username'])) {
    echo "<script>window.location='../login/login.php';</script>";
    exit;
}

$username = $_SESSION['admin_username'];
$query = mysqli_query($koneksi, "SELECT nama FROM admin WHERE username = '$username'");
$data = mysqli_fetch_assoc($query);
$nama_user = $data['nama'];

include '../layouts/header.php';
include '../layouts/sidebar.php';

$alertPesan = '';
$alertStatus = '';

// Proses Hapus Pemesanan
if (isset($_POST['hapus_pemesanan'])) {
    $id = $_POST['no_transaksi'];

    if (!empty($id)) {
        $delete = mysqli_query($koneksi, "DELETE FROM transaksi_pembelian WHERE no_transaksi = '$id'");
        if ($delete) {
            $alertStatus = 'success';
            $alertPesan = 'Data pemesanan berhasil dihapus.';
        } else {
            $alertStatus = 'error';
            $alertPesan = 'Gagal menghapus data pemesanan. ' . mysqli_error($koneksi);
        }
    } else {
        $alertStatus = 'error';
        $alertPesan = 'ID transaksi tidak ditemukan.';
    }
}

// Proses Edit Pemesanan
if (isset($_POST['update_pemesanan'])) {
    $no_transaksi = $_POST['no_transaksi'];
    $status = $_POST['status'];

    if (!empty($no_transaksi) && !empty($status)) {
        $update = mysqli_query($koneksi, "UPDATE transaksi_pembelian SET status = '$status' WHERE no_transaksi = '$no_transaksi'");
        if ($update) {
            $alertStatus = 'success';
            $alertPesan = 'Status pemesanan berhasil diperbarui.';
        } else {
            $alertStatus = 'error';
            $alertPesan = 'Gagal memperbarui status pemesanan. ' . mysqli_error($koneksi);
        }
    } else {
        $alertStatus = 'error';
        $alertPesan = 'Data tidak lengkap untuk memperbarui status.';
    }
}

?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Data Pemesanan</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../admin/index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Pemesanan</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Tabel Pemesanan</h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Total Harga</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = mysqli_query($koneksi, "
                            SELECT transaksi_pembelian.*, pelanggan.nama AS nama_pelanggan, barang.nama_barang 
                            FROM transaksi_pembelian
                            JOIN pelanggan ON transaksi_pembelian.id_pelanggan = pelanggan.id_pelanggan
                            JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang
                            ORDER BY transaksi_pembelian.tanggal_transaksi DESC
                        ");
                        while ($row = mysqli_fetch_assoc($sql)) {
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
    <td><?= htmlspecialchars($row['nama_pelanggan']); ?></td>
    <td><?= htmlspecialchars($row['nama_barang']); ?></td>
    <td class="text-center"><?= $row['jumlah_barang']; ?></td>
    <td>Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
    <td><?= date('d-m-Y', strtotime($row['tanggal_transaksi'])); ?></td>
    <td class="text-center"><?= $badge; ?></td>
    <td class="text-center">
    <div class="d-flex justify-content-center gap-1">
        <!-- Tombol Edit -->
        <button type="button"
            class="btn btn-sm btn-warning btn-edit"
            data-bs-toggle="modal"
            data-bs-target="#modalEditPemesanan"
            data-id="<?= $row['no_transaksi']; ?>"
            data-status="<?= $row['status']; ?>">
            <i class="bi bi-pencil-square"></i>
        </button>

        <!-- Tombol Hapus -->
        <a href="#"
            class="btn btn-sm btn-danger"
            data-bs-toggle="modal"
            data-bs-target="#modalHapusPemesanan"
            data-id="<?= $row['no_transaksi']; ?>"
            data-nama="<?= htmlspecialchars($row['nama_pelanggan']); ?>">
            <i class="bi bi-trash"></i>
        </a>
    </div>
</td>

</tr>
<?php } ?>

                        <?php if (mysqli_num_rows($sql) === 0) { ?>
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data pemesanan.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
<!-- Modal Edit -->
<div class="modal fade" id="modalEditPemesanan" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditLabel">Edit Status Pemesanan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="no_transaksi" id="edit-no_transaksi">
          <div class="mb-3">
            <label for="status" class="form-label">Status Pemesanan</label>
            <select class="form-select" name="status" id="edit-status" required>
              <option value="pesanan dalam proses">Pesanan Dalam Proses</option>
              <option value="pesanan dikirim">Pesanan Dikirim</option>
              <option value="pesanan selesai">Pesanan Selesai</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update_pemesanan" class="btn btn-primary">Simpan Perubahan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

        <!-- Modal Hapus -->
        <div class="modal fade" id="modalHapusPemesanan" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form method="post" action="">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalHapusLabel">Konfirmasi Hapus</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <p>Yakin ingin menghapus data pemesanan dari pelanggan berikut?</p>
                            <p><strong><span id="hapus-nama-pelanggan"></span></strong></p>
                            <input type="hidden" name="no_transaksi" id="no_transaksi">
                        </div>
                        <div class="modal-footer">
                            <button type="submit" name="hapus_pemesanan" class="btn btn-danger">Hapus</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<?php include '../layouts/footer.php'; ?>

<!-- SweetAlert -->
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

<!-- Script Modal -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('modalHapusPemesanan');
        modal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nama = button.getAttribute('data-nama');

            modal.querySelector('#no_transaksi').value = id;
            modal.querySelector('#nama_pelanggan').textContent = nama;
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalEdit = document.getElementById('modalEditPemesanan');
        modalEdit.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const status = button.getAttribute('data-status');

            modalEdit.querySelector('#edit-no_transaksi').value = id;
            modalEdit.querySelector('#edit-status').value = status;
        });
    });
</script>

