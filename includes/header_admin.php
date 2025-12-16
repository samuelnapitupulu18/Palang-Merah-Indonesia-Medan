<?php
include_once '../includes/koneksi.php';
include_once '../includes/auth.php';
checkAdminStaff(); 

$page = basename($_SERVER['PHP_SELF']); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - PMI Medan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body>
    <div class="d-flex">
        <div class="sidebar p-3 position-fixed" style="width: 280px;">
            <div class="text-center mb-4">
                <img src="../PMI.png" alt="Logo PMI Admin" class="logo-animated" style="height: 50px; margin-bottom: 10px;">
                <h4 class="fw-bold text-white">ADMIN PANEL</h4>
            </div>
            <a href="index.php" class="<?= ($page == 'index.php') ? 'active' : '' ?>"><i class="fas fa-home me-2"></i> Dashboard</a>
            <a href="blood-stocks.php" class="<?= ($page == 'blood-stocks.php') ? 'active' : '' ?>"><i class="fas fa-tint me-2"></i> Stok Darah</a>
            <a href="donors.php" class="<?= ($page == 'donors.php') ? 'active' : '' ?>"><i class="fas fa-users me-2"></i> Data Pendonor</a>
            <a href="schedules.php" class="<?= ($page == 'schedules.php') ? 'active' : '' ?>"><i class="fas fa-calendar-alt me-2"></i> Jadwal MU</a>
            <hr class="border-secondary border-opacity-25 my-3">
            <a href="articles.php" class="<?= ($page == 'articles.php') ? 'active' : '' ?>"><i class="fas fa-newspaper me-2"></i> Artikel & Kegiatan</a>
            <a href="hospitals.php" class="<?= ($page == 'hospitals.php') ? 'active' : '' ?>"><i class="fas fa-hospital me-2"></i> Rumah Sakit Rujukan</a>
            <a href="contacts.php" class="<?= ($page == 'contacts.php') ? 'active' : '' ?>"><i class="fas fa-envelope-open-text me-2"></i> Pesan Kontak</a>
            <a href="../logout.php" class="mt-5 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Keluar</a>
        </div>
        
        <div class="main-content flex-grow-1">