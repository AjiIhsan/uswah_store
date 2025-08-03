<?php
session_start();
include '../koneksi.php';

// ✅ Gunakan session yang benar: 'pelanggan_id'
if (!isset($_SESSION['pelanggan_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location.href='../login.php';</script>";
    exit;
}

$id_pelanggan = $_SESSION['pelanggan_id'];

// Cek apakah ada keranjang
if (!isset($_SESSION['keranjang']) || empty($_SESSION['keranjang'])) {
    echo "<script>alert('Keranjang kosong!'); window.location.href='../pelanggan/index.php';</script>";
    exit;
}

// Loop dan simpan ke tabel
foreach ($_SESSION['keranjang'] as $kode_barang => $jumlah_barang) {
    // Jika data jumlah berupa array
    if (is_array($jumlah_barang)) {
        $jumlah_barang = $jumlah_barang['jumlah'];
    }

    $barang = mysqli_query($koneksi, "SELECT * FROM barang WHERE kode_barang = '$kode_barang'");
    $data_barang = mysqli_fetch_assoc($barang);

    $harga = $data_barang['harga_jual'];
    $total = $harga * $jumlah_barang;
    $tanggal = date('Y-m-d H:i:s');

    mysqli_query($koneksi, "
        INSERT INTO transaksi_pembelian (
            id_pelanggan, kode_barang, jumlah_barang, harga_barang, total_harga, tanggal_transaksi
        ) VALUES (
            '$id_pelanggan', '$kode_barang', '$jumlah_barang', '$harga', '$total', '$tanggal'
        )
    ");
}

// Kosongkan keranjang
unset($_SESSION['keranjang']);

// Redirect ke halaman pemesanan
echo "<script>window.location.href='index.php';</script>";
exit;
?>
