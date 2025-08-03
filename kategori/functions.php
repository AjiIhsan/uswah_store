<?php
include('../koneksi.php');

function tambahKategori($nama_category, $sub_category = null)
{
    global $koneksi;

    $nama_category = mysqli_real_escape_string($koneksi, trim($nama_category));
    $sub_category = $sub_category !== null ? mysqli_real_escape_string($koneksi, trim($sub_category)) : null;

    $query = "INSERT INTO category (nama_category, sub_category) VALUES (?, ?)";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ss", $nama_category, $sub_category);

    return mysqli_stmt_execute($stmt);
}

function updateKategori($id, $nama, $sub)
{
    global $koneksi;

    $id = intval($id);
    $nama = mysqli_real_escape_string($koneksi, trim($nama));
    $sub = mysqli_real_escape_string($koneksi, trim($sub));

    $query = "UPDATE category SET nama_category = '$nama', sub_category = '$sub' WHERE id_category = $id";
    return mysqli_query($koneksi, $query);
}


// Fungsi untuk menghapus kategori berdasarkan ID
function hapusKategori($id_category)
{
    global $koneksi;

    $id = (int) $id_category;
    $query = "DELETE FROM category WHERE id_category = $id";
    return mysqli_query($koneksi, $query);
}
