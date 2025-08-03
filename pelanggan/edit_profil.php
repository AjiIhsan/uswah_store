<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['pelanggan_username'])) {
    echo "<script>window.location='../login/login.php';</script>";
    exit;
}

$username = $_SESSION['pelanggan_username'];
$query = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE username = '$username'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='../login/login.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama         = htmlspecialchars($_POST['nama']);
    $no_handphone = htmlspecialchars($_POST['no_handphone']);
    $alamat       = htmlspecialchars($_POST['alamat']);

    // Update foto jika diunggah
    if ($_FILES['foto']['name'] != '') {
        $foto_name = $_FILES['foto']['name'];
        $foto_tmp  = $_FILES['foto']['tmp_name'];
        $ext       = pathinfo($foto_name, PATHINFO_EXTENSION);
        $new_foto  = uniqid() . '.' . $ext;

        if (move_uploaded_file($foto_tmp, 'foto/' . $new_foto)) {
            // Hapus foto lama jika ada
            if (!empty($data['foto']) && file_exists('foto/' . $data['foto'])) {
                unlink('foto/' . $data['foto']);
            }
            $foto = $new_foto;
        } else {
            $error = "Gagal mengunggah foto baru.";
        }
    } else {
        $foto = $data['foto']; // Gunakan foto lama
    }

    $update = mysqli_query($koneksi, "UPDATE pelanggan SET 
        nama='$nama',
        no_handphone='$no_handphone',
        alamat='$alamat',
        foto='$foto'
        WHERE username='$username'
    ");

    if ($update) {
        echo "<script>alert('Profil berhasil diperbarui'); window.location='profil.php';</script>";
    } else {
        $error = "Gagal menyimpan perubahan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil - Uswah Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 600px;">
        <div class="card-body">
            <h4 class="card-title text-center mb-4">Edit Profil Saya</h4>

            <?php if (isset($error)) : ?>
                <div class="alert alert-danger"><?= $error; ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required value="<?= htmlspecialchars($data['nama']); ?>">
                </div>
                <div class="mb-3">
                    <label>No Handphone</label>
                    <input type="text" name="no_handphone" class="form-control" required value="<?= htmlspecialchars($data['no_handphone']); ?>">
                </div>
                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($data['alamat']); ?></textarea>
                </div>
                <div class="mb-3">
                    <label>Foto Profil (kosongkan jika tidak ingin mengubah)</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="profil.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
