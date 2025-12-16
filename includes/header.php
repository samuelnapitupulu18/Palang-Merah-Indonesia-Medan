<?php
// Deteksi halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= isset($page_title) ? $page_title : 'PMI Kota Medan - Donor Darah' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-soft">
        <div class="container">
            <a class="navbar-brand fw-bold logo-brand-container" href="index.php">
                <img src="PMI.png" alt="Logo PMI Kota Medan" class="logo-animated me-2" style="height: 38px;">
                <span>PMI MEDAN</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 me-3">
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'about.php') ? 'active' : '' ?>" href="about.php">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'articles.php') ? 'active' : '' ?>" href="articles.php">Artikel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'hospitals.php') ? 'active' : '' ?>" href="hospitals.php">Rumah Sakit</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'contact.php') ? 'active' : '' ?>" href="contact.php">Kontak</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <span class="d-none d-lg-inline-flex pill-muted">
                        <i class="fas fa-heartbeat me-2 text-danger"></i>
                        Donor Anda berarti bagi banyak nyawa
                    </span>
                    <a href="login.php" class="btn btn-outline-light btn-sm">Masuk / Daftar</a>
                </div>
            </div>
        </div>
    </nav>
    <main class="flex-grow-1">
