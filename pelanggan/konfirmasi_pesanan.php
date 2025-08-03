<?php
session_start();
include("../koneksi.php");

// Cek apakah parameter id ada
if (!isset($_GET['id'])) {
    header("Location: pemesanan.php");
    exit;
}

$no_transaksi = intval($_GET['id']); // gunakan intval untuk keamanan

// Update status
mysqli_query($koneksi, "UPDATE transaksi_pembelian SET status = 'pesanan selesai' WHERE no_transaksi = '$no_transaksi'");

// Set notifikasi sukses
$_SESSION['notif'] = "Pesanan telah dikonfirmasi selesai.";

// Redirect kembali ke halaman pemesanan
header("Location: pemesanan.php");
exit;
