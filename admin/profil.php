<?php
session_start();
include '../koneksi.php';
include '../layouts/header.php';
include '../layouts/sidebar.php';

// Misalnya, data user diambil dari session login
$username = $_SESSION['admin_username']; // atau 'pelanggan_username'
$query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username = '$username'");
$user = mysqli_fetch_assoc($query);
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>My Profile</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">My Profile</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section profile">
        <div class="row">
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                        <?php
                        $foto = !empty($user['foto']) ? 'admin/foto/' . $user['foto'] : 'assets/img/default-profile.png';
                        ?>

                        <img src="<?= $foto ?>" alt="Profile" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">

                        <h2><?= htmlspecialchars($user['nama']) ?></h2>
                        <h3><?= htmlspecialchars($user['level'] ?? 'Admin') ?></h3>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card">
                    <div class="card-body pt-3">
                        <ul class="nav nav-tabs nav-tabs-bordered">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Overview</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit Profile</button>
                            </li>
                        </ul>
                        <div class="tab-content pt-2">
                            <!-- Overview Tab -->
                            <div class="tab-pane fade show active profile-overview" id="profile-overview">
                                <h5 class="card-title">Detail Profil</h5>
                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Nama</div>
                                    <div class="col-lg-9 col-md-8"><?= htmlspecialchars($user['nama']) ?></div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Username</div>
                                    <div class="col-lg-9 col-md-8"><?= htmlspecialchars($user['username']) ?></div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">No. Handphone</div>
                                    <div class="col-lg-9 col-md-8"><?= htmlspecialchars($user['no_handphone']) ?></div>
                                </div>

                                <!-- Edit Profile Tab -->
                                <div class="tab-pane fade profile-edit pt-3" id="profile-edit">
                                    <form method="post" action="update_profile.php">
                                        <div class="row mb-3">
                                            <label class="col-md-4 col-lg-3 col-form-label">Nama</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="nama" type="text" class="form-control" value="<?= htmlspecialchars($user['nama']) ?>">
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <label class="col-md-4 col-lg-3 col-form-label">Username</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="username" type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>">
                                            </div>
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>

                            </div><!-- End Tab Content -->
                        </div>
                    </div>
                </div>
            </div>
    </section>
</main>

<?php include '../layouts/footer.php'; ?>