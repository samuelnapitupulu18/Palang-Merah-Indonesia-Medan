<?php
session_start();
include 'includes/koneksi.php';
include 'includes/auth.php'; 

if (isset($_SESSION['login'])) {
    $target = ($_SESSION['role'] == 'staff' || $_SESSION['role'] == 'admin') ? 'admin/index.php' : 'dashboard.php';
    header("Location: " . $target);
    exit;
}

$error = '';
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password_input = mysqli_real_escape_string($conn, $_POST['password']); // Menggunakan PLAINTEXT

    $query = "SELECT u.id, u.password, u.role, d.nama 
              FROM users u 
              LEFT JOIN donors d ON u.id = d.user_id 
              WHERE u.username = '$username'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // Verifikasi PLAINTEXT
        if ($password_input === $user['password']) {
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['nama'] = $user['nama'] ?: $username; 

            $target = ($user['role'] == 'staff' || $user['role'] == 'admin') ? 'admin/index.php' : 'dashboard.php';
            header("Location: " . $target);
            exit;
        }
    }
    $error = "Username atau Kata Sandi salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - PMI Medan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                <div class="row g-0 auth-card">
                    <div class="col-md-5 d-none d-md-flex flex-column justify-content-between auth-hero p-4">
                        <div>
                            <div class="d-flex align-items-center mb-3">
                                <img src="PMI.png" alt="PMI Medan" class="auth-logo logo-animated me-2">
                                <div>
                                    <div class="small text-uppercase opacity-75">Sistem Informasi</div>
                                    <h5 class="mb-0 fw-bold">PMI Kota Medan</h5>
                                </div>
                            </div>
                            <p class="small text-white-50 mb-4">
                                Satu akun untuk memantau riwayat donor, jadwal kegiatan, dan informasi stok darah terkini.
                            </p>
                        </div>
                        <div class="small text-white-50">
                            <i class="fas fa-shield-alt me-2"></i>
                            Data Anda aman dan hanya digunakan untuk keperluan pelayanan donor darah.
                        </div>
                    </div>
                    <div class="col-12 col-md-7 bg-white p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h1 class="h4 fw-bold text-danger mb-1">Masuk ke Akun Anda</h1>
                            <p class="text-muted small mb-0">Gunakan email yang terdaftar sebagai pendonor.</p>
                        </div>
                        <?php if ($error): ?>
                            <div class="alert alert-danger" role="alert"><?= $error ?></div>
                        <?php endif; ?>
                        <form action="" method="post" class="mb-3">
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" id="floatingInput" name="username" placeholder="name@example.com" required>
                                <label for="floatingInput">Email</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Password" required>
                                <label for="floatingPassword">Kata Sandi</label>
                            </div>
                            <button class="w-100 btn btn-lg btn-danger mb-3" type="submit" name="login">
                                Masuk
                            </button>
                        </form>
                        <div class="d-flex justify-content-between align-items-center small">
                            <span>Belum punya akun?</span>
                            <a href="register.php" class="text-danger">Daftar sebagai pendonor baru</a>
                        </div>
                        <div class="mt-3 text-center small">
                            <a href="index.php" class="text-muted">← Kembali ke beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>