-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 31, 2025 at 04:51 PM
-- Server version: 8.0.30
-- PHP Version: 8.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecommercedb`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `username` varchar(155) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_handphone` varchar(15) NOT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama`, `username`, `password`, `no_handphone`, `foto`) VALUES
(1, 'Admin Uswah', 'adminuswah', 'admin123', '081234567890', 'admin.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `kode_barang` varchar(50) NOT NULL,
  `id_category` int NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL,
  `harga_beli` decimal(12,2) NOT NULL,
  `stok_barang` int NOT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`kode_barang`, `id_category`, `nama_barang`, `harga_jual`, `harga_beli`, `stok_barang`, `deskripsi`, `foto`) VALUES
('A01', 1, 'Sepatu1', '60000.00', '50000.00', 2, 'Sepatu Warna putih dengan model kekinian', '6878b42d93f0f.png'),
('A024', 1, 'Sepatu1', '140000.00', '150000.00', 2, 'tes', '6885a77cbb246.jpeg'),
('BRG001', 7, 'Pulpen', '17000.00', '15000.00', 15, '', '687641d436bbf.jpg'),
('BRG002', 1, 'Sepatu Nike', '300000.00', '250000.00', 6, '', '68762e130c0a5.jpeg'),
('BRG003', 8, 'Baju Polos', '55000.00', '50000.00', 15, '', '687641fe60e05.jpg'),
('BRG004', 8, 'Baju Polo', '90000.00', '85000.00', 8, '', '6876470fb549b.jpg'),
('BRG005', 7, 'Buku Tulis Besar', '15000.00', '10000.00', 14, 'tes', '687647f913a4b.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id_category` int NOT NULL,
  `nama_category` varchar(100) NOT NULL,
  `sub_category` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id_category`, `nama_category`, `sub_category`) VALUES
(1, 'Sepatu', 'Adidas'),
(7, 'Alat Tulis', 'Pulpen'),
(8, 'Pakaian', 'Baju'),
(9, 'Peralatan Dapur', 'Panci');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `username` varchar(155) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_handphone` varchar(20) DEFAULT NULL,
  `alamat` text,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama`, `username`, `password`, `no_handphone`, `alamat`, `foto`) VALUES
(3, 'tes2', 'tes2', '$2y$10$oodo0NxDz0N4d3FSamLHZ.o.siIVAcjdKsR75x0pSnCrHlSuqpGJ2', '081808364589', 'tes', '6875cec800d84.jpg'),
(6, 'Riski', 'tes123', '$2y$10$h.IIvpIndueQImnxaqACTeszxtGN4SShQLOEG2Q13AE.Rs09xptC2', '0989242894', 'Link Kelaten Jawa Tengah', '688b9141abed0.png'),
(7, 'tes', 'tes', '$2y$10$W9Wgxd42LjpK0ot1YIs1vuKjmlYFd/CqUDDMqH/HriLls5NLD3e8W', '085960268245', 'Link Cigading', '6878b2ad3521a.png'),
(8, 'iha', 'iha123', '$2y$10$AJ1ehslVPzvvvQ30M7.VNO/3cvinOjq24Qt/r7HzPNmUp0sGsUwTi', '08272728278', 'Ciwandan', '688b77569ec7d.jpeg'),
(9, 'pelanggan', 'pelanggan12', '$2y$10$tO1t15kXUI/botUjRntgxeQLiMjot1xsrNnP7xDaFrTojj04YpnnO', '08272728278', 'Ciwandan', '688b79db1fd68.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_pembelian`
--

CREATE TABLE `transaksi_pembelian` (
  `no_transaksi` int NOT NULL,
  `id_pelanggan` int NOT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `jumlah_barang` int NOT NULL,
  `harga_barang` decimal(12,2) NOT NULL,
  `total_harga` decimal(12,2) NOT NULL,
  `tanggal_transaksi` date NOT NULL,
  `status` enum('pesanan dalam proses','pesanan dikirim','pesanan selesai') DEFAULT 'pesanan dalam proses'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transaksi_pembelian`
--

INSERT INTO `transaksi_pembelian` (`no_transaksi`, `id_pelanggan`, `kode_barang`, `jumlah_barang`, `harga_barang`, `total_harga`, `tanggal_transaksi`, `status`) VALUES
(2, 6, 'BRG004', 2, '90000.00', '180000.00', '2025-07-28', 'pesanan selesai'),
(5, 6, 'BRG005', 1, '15000.00', '15000.00', '2025-07-31', 'pesanan selesai'),
(6, 8, 'BRG005', 1, '15000.00', '15000.00', '2025-07-31', 'pesanan dalam proses'),
(7, 8, 'BRG003', 1, '55000.00', '55000.00', '2025-07-31', 'pesanan dikirim'),
(8, 6, 'BRG003', 1, '55000.00', '55000.00', '2025-07-31', 'pesanan dalam proses'),
(9, 6, 'BRG005', 2, '15000.00', '30000.00', '2025-07-31', 'pesanan dalam proses'),
(10, 6, 'BRG004', 2, '90000.00', '180000.00', '2025-07-31', 'pesanan dalam proses');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `email` (`username`);

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`kode_barang`),
  ADD KEY `id_category` (`id_category`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id_category`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `email` (`username`);

--
-- Indexes for table `transaksi_pembelian`
--
ALTER TABLE `transaksi_pembelian`
  ADD PRIMARY KEY (`no_transaksi`),
  ADD KEY `id_pelanggan` (`id_pelanggan`),
  ADD KEY `kode_barang` (`kode_barang`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id_category` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `transaksi_pembelian`
--
ALTER TABLE `transaksi_pembelian`
  MODIFY `no_transaksi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_ibfk_1` FOREIGN KEY (`id_category`) REFERENCES `category` (`id_category`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `transaksi_pembelian`
--
ALTER TABLE `transaksi_pembelian`
  ADD CONSTRAINT `transaksi_pembelian_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `transaksi_pembelian_ibfk_2` FOREIGN KEY (`kode_barang`) REFERENCES `barang` (`kode_barang`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
