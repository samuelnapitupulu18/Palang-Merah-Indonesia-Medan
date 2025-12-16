<?php
include 'includes/koneksi.php';
include 'includes/auth.php';
checkLogin(); 

$user_id = $_SESSION['user_id'];
$query_profil = mysqli_query($conn, "SELECT * FROM donors WHERE user_id='$user_id'");
$profil = mysqli_fetch_assoc($query_profil);

$query_jadwal = mysqli_query($conn, "SELECT * FROM schedules WHERE tanggal >= CURDATE() ORDER BY tanggal ASC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Saya - PMI Medan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Dashboard Pendonor</a>
            <span class="navbar-text text-white me-3">Halo, <?= $_SESSION['nama'] ?></span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </nav>
    
    <div class="container my-5">
        <h2 class="mb-4">Informasi Profil dan Donor</h2>

        <div class="row">
            <div class="col-md-5">
                <div class="card card-interactive shadow-sm border-0 mb-4">
                    <div class="card-header bg-danger text-white">Profil Saya</div>
                    <div class="card-body">
                        <?php if ($profil): ?>
                        <p><strong>Nama:</strong> <?= $profil['nama'] ?></p>
                        <p><strong>Golongan Darah:</strong> <span class="badge bg-danger fs-5"><?= $profil['golongan_darah'] ?></span></p>
                        <p><strong>No HP:</strong> <?= $profil['no_hp'] ?></p>
                        <p><strong>Donor Terakhir:</strong> <?= $profil['tgl_donor_terakhir'] ?? 'Belum tercatat' ?></p>
                        <?php else: ?>
                            <div class="alert alert-warning">Data profil belum lengkap.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                 <div class="card card-interactive shadow-sm border-0 mb-4">
                    <div class="card-header bg-primary text-white">3 Jadwal Donor Terdekat</div>
                    <ul class="list-group list-group-flush">
                        <?php if(mysqli_num_rows($query_jadwal) > 0): ?>
                        <?php while($j = mysqli_fetch_assoc($query_jadwal)): ?>
                            <li class="list-group-item">
                                <h5 class="mb-1 text-danger"><?= $j['instansi'] ?></h5>
                                <p class="mb-1 text-muted"><i class="fas fa-map-marker-alt me-2"></i> <?= $j['alamat'] ?></p>
                                <span class="badge bg-success me-2"><?= date('d F Y', strtotime($j['tanggal'])) ?></span>
                                <span class="badge bg-info text-dark"><?= substr($j['jam_mulai'],0,5) ?> - <?= substr($j['jam_selesai'],0,5) ?> WIB</span>
                            </li>
                        <?php endwhile; ?>
                        <?php else: ?>
                            <li class="list-group-item text-center text-muted">Belum ada jadwal mobile unit dalam waktu dekat.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>