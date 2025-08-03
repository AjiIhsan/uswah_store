<?php
session_start();
include("../koneksi.php");

// Pastikan pelanggan sudah login
if (!isset($_SESSION['id_pelanggan'])) {
    header("Location: login.php");
    exit;
}

$id_pelanggan = $_SESSION['id_pelanggan'];
$tanggal = date('Y-m-d');

// Cek apakah keranjang kosong
if (empty($_SESSION['keranjang'])) {
    header("Location: keranjang.php");
    exit;
}

// Simpan data keranjang ke tabel transaksi_pembelian
foreach ($_SESSION['keranjang'] as $kode_barang => $item) {
    $jumlah = $item['jumlah'];
    $harga = $item['harga'];
    $total = $jumlah * $harga;

    $query = "INSERT INTO transaksi_pembelian (id_pelanggan, kode_barang, jumlah_barang, harga_barang, total_harga, tanggal_transaksi) 
              VALUES ('$id_pelanggan', '$kode_barang', '$jumlah', '$harga', '$total', '$tanggal')";
    mysqli_query($koneksi, $query);
}

// Kosongkan keranjang
unset($_SESSION['keranjang']);

// Redirect ke halaman sukses
header("Location: checkout_sukses.php");
exit;
?>
