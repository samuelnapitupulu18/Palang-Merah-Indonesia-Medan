<?php 
include 'includes/koneksi.php';
$page_title = 'PMI Kota Medan - Donor Darah';
include 'includes/header.php';
?>

    <header class="hero-section text-center text-white">
        <div class="container hero-content">
            <div class="hero-blob d-none d-md-block"></div>
            <div class="mb-3 hero-kpi">
                <span class="badge rounded-pill text-bg-danger border border-light border-opacity-25">
                    <i class="fas fa-tint me-1"></i> PMI Kota Medan
                </span>
                <span>Platform pemantauan stok & jadwal donor darah</span>
            </div>
            <h1 class="display-4 display-md-3 mb-3">
                Selamatkan Jiwa, <span class="fw-bold">Donor Darah Sekarang</span>
            </h1>
            <p class="lead mb-4">
                Pantau ketersediaan stok darah, daftar sebagai pendonor tetap, dan temukan jadwal donor bergerak (mobile unit) di Kota Medan.
            </p>
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 mb-4">
                <a href="#stok" class="btn btn-light btn-lg text-danger fw-semibold">
                    <i class="fas fa-tint me-2"></i> Lihat Stok Darah
                </a>
                <a href="register.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-user-plus me-2"></i> Daftar Pendonor
                </a>
            </div>
        </div>
    </header>
    
    <section id="stok" class="container stok-wrapper mb-5">
        <div class="stok-card reveal">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <div>
                    <div class="section-title">Ketersediaan Stok Darah</div>
                    <h2 class="section-heading mb-1">Stok Darah PMI Kota Medan</h2>
                    <p class="mb-0 text-muted">Data real-time dari bank darah PMI. Gunakan informasi ini sebagai referensi perencanaan kegiatan donor.</p>
                </div>
                <div class="text-md-end">
                    <span class="pill-muted mb-1 d-inline-flex">
                        <i class="fas fa-circle me-2 text-success"></i> Sistem berjalan normal
                    </span>
                    <div class="small text-muted">Terakhir diperbarui: <span class="fw-semibold">hari ini</span></div>
                </div>
            </div>

            <div class="row g-4 justify-content-center">
            <?php 
            $q_stok = mysqli_query($conn, "SELECT * FROM blood_stocks ORDER BY golongan_darah, rhesus DESC");
            while($stok = mysqli_fetch_assoc($q_stok)): ?>
            <div class="col-6 col-md-3">
                <div class="card card-interactive text-center h-100 p-3 border-1 border-danger-subtle reveal reveal-delay-1">
                    <h3 class="text-danger fw-bold display-5 m-0">
                        <?= $stok['golongan_darah'] ?><sup><?= $stok['rhesus'] ?></sup>
                    </h3>
                    <p class="text-muted mb-1 mt-1">Kantong tersedia</p>
                    <h4 class="fw-bold"><?= $stok['jumlah_kantong'] ?></h4>
                </div>
            </div>
            <?php endwhile; ?>
            </div>
        </div>
    </section>

    <section class="container mb-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-interactive h-100 p-3 reveal reveal-delay-1">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-danger-subtle text-danger me-2">
                            <i class="fas fa-hand-holding-medical"></i>
                        </span>
                        <span class="fw-semibold text-uppercase small text-muted">Mengapa donor?</span>
                    </div>
                    <h5 class="fw-bold mb-2">Setiap kantong darah adalah harapan baru</h5>
                    <p class="text-muted mb-0">Donor darah membantu pasien kecelakaan, ibu melahirkan, hingga penderita penyakit kronis yang membutuhkan transfusi rutin.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-interactive h-100 p-3 reveal reveal-delay-2">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-danger-subtle text-danger me-2">
                            <i class="fas fa-mobile-alt"></i>
                        </span>
                        <span class="fw-semibold text-uppercase small text-muted">Dashboard pendonor</span>
                    </div>
                    <h5 class="fw-bold mb-2">Pantau riwayat donor pribadi</h5>
                    <p class="text-muted mb-0">Setelah login, Anda dapat melihat profil, riwayat donor terakhir, dan jadwal kegiatan donor terdekat.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-interactive h-100 p-3 reveal reveal-delay-3">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-danger-subtle text-danger me-2">
                            <i class="fas fa-hospital-alt"></i>
                        </span>
                        <span class="fw-semibold text-uppercase small text-muted">Untuk instansi & komunitas</span>
                    </div>
                    <h5 class="fw-bold mb-2">Atur kegiatan donor bersama PMI</h5>
                    <p class="text-muted mb-0">Instansi dapat berkoordinasi dengan tim PMI Kota Medan untuk menyelenggarakan kegiatan donor darah di lokasi Anda.</p>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>