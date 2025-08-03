<?php
include_once '../koneksi.php';

// Ekstensi gambar yang diperbolehkan
$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

// Fungsi untuk menyimpan barang
function tambahBarang($data, $file)
{
    global $koneksi, $allowedExtensions;

    $kode_barang = trim($data['kode_barang']);
    $nama_barang = trim($data['nama_barang']);
    $id_category = (int)$data['id_category'];
    $harga_beli = (float)$data['harga_beli'];
    $harga_jual = (float)$data['harga_jual'];
    $stok_barang = (int)$data['stok_barang'];
    $deskripsi = mysqli_real_escape_string($koneksi, trim($data['deskripsi']));

    // Validasi foto
    $foto = null;
    if ($file['foto']['name']) {
        $namaFile = $file['foto']['name'];
        $tmpFile = $file['foto']['tmp_name'];
        $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExtensions)) {
            return ['status' => false, 'pesan' => 'Ekstensi file tidak valid!'];
        }

        $foto = uniqid() . '.' . $ext;
        move_uploaded_file($tmpFile, "../assets/img/barang/$foto");
    }

    // Simpan ke database
    $query = "INSERT INTO barang 
        (kode_barang, nama_barang, id_category, harga_beli, harga_jual, stok_barang, deskripsi, foto)
        VALUES ('$kode_barang', '$nama_barang', $id_category, $harga_beli, $harga_jual, $stok_barang,'$deskripsi', " . ($foto ? "'$foto'" : "NULL") . ")";

    $result = mysqli_query($koneksi, $query);
    if ($result) {
        return ['status' => true, 'pesan' => 'Barang berhasil ditambahkan!'];
    } else {
        return ['status' => false, 'pesan' => 'Gagal menambahkan barang.'];
    }
}


// Edit Barang
function editBarang($data, $file)
{
    global $koneksi, $allowedExtensions;

    $kode = mysqli_real_escape_string($koneksi, trim($data['kode_barang_edit']));
    $nama = mysqli_real_escape_string($koneksi, trim($data['nama_barang_edit']));
    $id_category = (int)$data['id_category_edit'];
    $beli = (float)$data['harga_beli_edit'];
    $jual = (float)$data['harga_jual_edit'];
    $stok = (int)$data['stok_barang_edit'];
    $deskripsi = mysqli_real_escape_string($koneksi, trim($data['deskripsi_edit']));


    // Ambil foto lama
    $get = mysqli_query($koneksi, "SELECT foto FROM barang WHERE kode_barang = '$kode'");
    $oldData = mysqli_fetch_assoc($get);
    $fotoLama = $oldData['foto'];
    $fotoBaru = $fotoLama;

    if (!empty($file['foto_edit']['name'])) {
        $ext = strtolower(pathinfo($file['foto_edit']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExtensions)) {
            return ['status' => false, 'pesan' => 'Ekstensi file tidak valid!'];
        }

        // Hapus file lama
        if ($fotoLama && file_exists("../assets/img/barang/$fotoLama")) {
            unlink("../assets/img/barang/$fotoLama");
        }

        $fotoBaru = uniqid('barang_') . '.' . $ext;
        move_uploaded_file($file['foto_edit']['tmp_name'], "../assets/img/barang/$fotoBaru");
    }

    // Bangun query update
    $query = "UPDATE barang SET 
                nama_barang = '$nama',
                id_category = $id_category,
                harga_beli = $beli,
                harga_jual = $jual,
                stok_barang = $stok,
                deskripsi = '$deskripsi',
                foto = '$fotoBaru'
              WHERE kode_barang = '$kode'";

    $result = mysqli_query($koneksi, $query);

    if ($result) {
        return ['status' => true, 'pesan' => 'Barang berhasil diperbarui'];
    } else {
        return ['status' => false, 'pesan' => 'Gagal memperbarui barang: ' . mysqli_error($koneksi)];
    }
}


function hapusBarang($kode_barang)
{
    global $koneksi;

    // Hindari SQL injection
    $kode_barang = mysqli_real_escape_string($koneksi, $kode_barang);

    // Ambil nama file foto dari database
    $query = mysqli_query($koneksi, "SELECT foto FROM barang WHERE kode_barang = '$kode_barang'");
    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        return ['status' => false, 'pesan' => 'Data barang tidak ditemukan.'];
    }

    $foto = $data['foto'];

    // Hapus data dari tabel
    $delete = mysqli_query($koneksi, "DELETE FROM barang WHERE kode_barang = '$kode_barang'");

    if ($delete) {
        // Hapus file foto jika ada dan file benar-benar ada
        if (!empty($foto) && file_exists("../assets/img/barang/$foto")) {
            unlink("../assets/img/barang/$foto");
        }

        return ['status' => true, 'pesan' => 'Barang berhasil dihapus.'];
    } else {
        return ['status' => false, 'pesan' => 'Gagal menghapus barang.'];
    }
}
