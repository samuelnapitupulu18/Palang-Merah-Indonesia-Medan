<?php
session_start();
include 'includes/koneksi.php';

// --- TAMBAH BARIS INI UNTUK MENGHILANGKAN NOTICE ---
$error = ''; 
// --- END TAMBAH BARIS INI ---

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $golongan_darah = mysqli_real_escape_string($conn, $_POST['golongan_darah']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); // Password PLAINTEXT

    // Note: Baris $error = ''; di dalam blok ini tidak diperlukan lagi karena sudah didefinisikan di atas.
    // Namun, kita pertahankan logika penentuan error di sini.

    $check_query = "SELECT username FROM users WHERE username = '$email'";
    if (mysqli_num_rows(mysqli_query($conn, $check_query)) > 0) {
        $error = "Email sudah terdaftar.";
    }

    if (empty($error)) {
        $plaintext_password = $password; 
        $role = 'member';

        $insert_user_query = "INSERT INTO users (username, password, role) VALUES ('$email', '$plaintext_password', '$role')";
        
        if (mysqli_query($conn, $insert_user_query)) {
            $user_id = mysqli_insert_id($conn); 
            $insert_donor_query = "INSERT INTO donors (user_id, nama, golongan_darah, no_hp) VALUES ('$user_id', '$nama', '$golongan_darah', '$no_hp')";
            
            if (mysqli_query($conn, $insert_donor_query)) {
                header("Location: login.php?status=success");
                exit;
            } else {
                mysqli_query($conn, "DELETE FROM users WHERE id = '$user_id'"); 
                $error = "Pendaftaran gagal (Database Error: Gagal menyimpan data donor)";
            }
        } else {
            $error = "Pendaftaran gagal (Database Error: Gagal membuat akun user)";
        }
    }
}
$golongan_darah_opts = ['A', 'B', 'AB', 'O'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Daftar Akun Donor - PMI Medan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">
                <div class="row g-0 auth-card">
                    <div class="col-md-5 d-none d-md-flex flex-column justify-content-between auth-hero p-4">
                        <div>
                            <div class="d-flex align-items-center mb-3">
                                <img src="PMI.png" alt="PMI Medan" class="auth-logo logo-animated me-2">
                                <div>
                                    <div class="small text-uppercase opacity-75">Bergabung sebagai</div>
                                    <h5 class="mb-0 fw-bold">Pendonor Tetap</h5>
                                </div>
                            </div>
                            <p class="small text-white-50 mb-4">
                                Dengan menjadi pendonor terdaftar, Anda ikut menjaga ketersediaan darah bagi warga Kota Medan yang membutuhkan.
                            </p>
                        </div>
                        <div class="small text-white-50">
                            <i class="fas fa-info-circle me-2"></i>
                            Pastikan data yang Anda masukkan benar untuk memudahkan petugas saat verifikasi di lokasi donor.
                        </div>
                    </div>
                    <div class="col-12 col-md-7 bg-white p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h1 class="h4 fw-bold text-danger mb-1">Daftar Akun Donor Baru</h1>
                            <p class="text-muted small mb-0">Lengkapi data Anda di bawah ini.</p>
                        </div>
                        <?php if ($error): ?>
                            <div class="alert alert-danger" role="alert"><?= $error ?></div>
                        <?php endif; ?>
                        <form action="" method="post">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email (Username)</label>
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="golongan_darah" class="form-label">Golongan Darah</label>
                                    <select class="form-select" name="golongan_darah" required>
                                        <option value="">Pilih...</option>
                                        <?php foreach ($golongan_darah_opts as $opt): ?>
                                            <option value="<?= $opt ?>"><?= $opt ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="no_hp" class="form-label">Nomor HP</label>
                                <input type="text" class="form-control" name="no_hp" required>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">Kata Sandi (Min. 6 Karakter)</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <button class="w-100 btn btn-lg btn-danger" type="submit" name="register">
                                Daftar Akun Donor
                            </button>
                        </form>
                        <div class="mt-3 text-center small">
                            Sudah punya akun? <a href="login.php" class="text-danger">Masuk</a> ·
                            <a href="index.php" class="text-muted">Kembali ke beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>