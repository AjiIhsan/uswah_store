<?php
include('../koneksi.php');


$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
function tambahPelanggan($data, $file)
{
    global $koneksi;

    $nama = mysqli_real_escape_string($koneksi, $data['nama']);
    $username = mysqli_real_escape_string($koneksi, $data['username']);
    $password = password_hash($data['password'], PASSWORD_DEFAULT);
    $no_handphone = mysqli_real_escape_string($koneksi, $data['username']);
}
