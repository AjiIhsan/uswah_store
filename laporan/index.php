<?php
session_start();
include '../koneksi.php';
$activePage = 'laporan';
$pageTitle = "Laporan - Sistem Informasi E-Commerce";

// Cek login admin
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

// Ambil filter
$tanggal_dari = $_GET['dari'] ?? '';
$tanggal_sampai = $_GET['sampai'] ?? '';
$id_pelanggan = $_GET['pelanggan'] ?? '';
$status = $_GET['status'] ?? '';

// Query pelanggan untuk filter
$pelanggan_q = mysqli_query($koneksi, "SELECT * FROM pelanggan");

// Query utama
$where = [];
if ($tanggal_dari && $tanggal_sampai) {
    $where[] = "DATE(tp.tanggal_transaksi) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'";
}
if ($id_pelanggan) {
    $where[] = "tp.id_pelanggan = '$id_pelanggan'";
}
if ($status !== '') {
    $where[] = "tp.status = '$status'";
}

$where_sql = $where ? "WHERE " . implode(" AND ", $where) : "";

$sql = mysqli_query($koneksi, "
    SELECT tp.*, pl.nama AS nama_pelanggan, b.nama_barang 
    FROM transaksi_pembelian tp
    JOIN pelanggan pl ON tp.id_pelanggan = pl.id_pelanggan
    JOIN barang b ON tp.kode_barang = b.kode_barang
    $where_sql
    ORDER BY tp.tanggal_transaksi DESC
");
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Laporan Transaksi</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Laporan</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header fw-bold">
                <span>Filter Laporan</span>
            </div>
            <div class="card-body">
                <form method="GET" class="row gy-2 gx-3">
                    <div class="col-md-3">
                        <label>Dari Tanggal</label>
                        <input type="date" class="form-control" name="dari" value="<?= htmlspecialchars($tanggal_dari); ?>">
                    </div>
                    <div class="col-md-3">
                        <label>Sampai Tanggal</label>
                        <input type="date" class="form-control" name="sampai" value="<?= htmlspecialchars($tanggal_sampai); ?>">
                    </div>
                    <div class="col-md-3">
                        <label>Pelanggan</label>
                        <select name="pelanggan" class="form-select">
                            <option value="">Semua</option>
                            <?php while ($pl = mysqli_fetch_assoc($pelanggan_q)) : ?>
                                <option value="<?= $pl['id_pelanggan']; ?>" <?= $id_pelanggan == $pl['id_pelanggan'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($pl['nama']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua</option>
                            <option value="pesanan selesai" <?= $status == 'pesanan selesai' ? 'selected' : ''; ?>>Pesanan Selesai</option>
                            <option value="pesanan dalam proses" <?= $status == 'pesanan dalam proses' ? 'selected' : ''; ?>>Pesanan Dalam Proses</option>
                            <option value="pesanan dikirim" <?= $status == 'pesanan dikirim' ? 'selected' : ''; ?>>Pesanan Dikirim</option>
                        </select>
                    </div>

                    <!-- Tombol di bawah -->
                    <div class="col-12 mt-3 d-flex justify-content-end gap-2">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-funnel-fill me-1"></i> Tampilkan
                        </button>
                        <a href="laporan.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset
                        </a>
                        <button class="btn btn-success" onclick="exportExcel()">
                            <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
                        </button>
                        <button type="button" class="btn btn-danger" onclick="exportPDF()">
                            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
                        </button>


                    </div>
                </form>
            </div>
        </div>



        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold">Data Transaksi</span>
                <div>

                </div>
            </div>
            <div class="card-body table-responsive" id="exportArea">
                <h4 class="text-center mb-4">Laporan Penjualan pada Toko Uswah Store</h4>
                <table id="tabelLaporan" class="table table-bordered table-hover">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($sql) > 0): ?>
                            <?php $no = 1;
                            while ($row = mysqli_fetch_assoc($sql)) : ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tanggal_transaksi'])); ?></td>
                                    <td><?= htmlspecialchars($row['nama_pelanggan']); ?></td>
                                    <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                    <td class="text-center"><?= $row['jumlah_barang']; ?></td>
                                    <td>Rp <?= number_format($row['harga_barang'], 0, ',', '.'); ?></td>
                                    <td>Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                    <td class="text-capitalize"><?= $row['status']; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data yang ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </section>
</main>

<?php include '../layouts/footer.php'; ?>

<script>
    function exportExcel() {
        const table = document.getElementById("tabelLaporan");

        // Convert table to worksheet
        const ws = XLSX.utils.table_to_sheet(table);

        // Tambahkan header laporan di baris pertama
        XLSX.utils.sheet_add_aoa(ws, [
            ["Laporan Penjualan pada Toko Uswah Store"]
        ], {
            origin: "A1"
        });

        // Geser isi tabel ke baris ke-3 agar tidak menimpa judul
        const data = XLSX.utils.sheet_to_json(ws, {
            header: 1
        });
        const newWS = XLSX.utils.aoa_to_sheet([]);
        XLSX.utils.sheet_add_aoa(newWS, [
            ["Laporan Penjualan pada Toko Uswah Store"]
        ], {
            origin: "A1"
        });
        XLSX.utils.sheet_add_aoa(newWS, [
            []
        ], {
            origin: "A2"
        }); // baris kosong
        XLSX.utils.sheet_add_aoa(newWS, data, {
            origin: "A3"
        });

        // Buat workbook dan simpan
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, newWS, "Laporan Transaksi");
        XLSX.writeFile(wb, 'laporan_transaksi.xlsx');
    }

    function exportPDF() {
        const element = document.getElementById("exportArea");
        const opt = {
            margin: 0.5,
            filename: 'laporan_transaksi.pdf',
            image: {
                type: 'jpeg',
                quality: 0.98
            },
            html2canvas: {
                scale: 2
            },
            jsPDF: {
                unit: 'in',
                format: 'letter',
                orientation: 'landscape'
            }
        };

        html2pdf().set(opt).from(element).save().catch(function(err) {
            console.error("Gagal export PDF:", err);
            alert("Export PDF gagal. Pastikan html2pdf.js berhasil dimuat.");
        });
    }
</script>