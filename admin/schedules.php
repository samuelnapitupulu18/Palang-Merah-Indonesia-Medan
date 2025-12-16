<?php
include '../includes/header_admin.php';
$conn = $GLOBALS['conn'];

if(isset($_POST['simpan_jadwal'])){
    $instansi = mysqli_real_escape_string($conn, $_POST['instansi']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $mulai = mysqli_real_escape_string($conn, $_POST['mulai']);
    $selesai = mysqli_real_escape_string($conn, $_POST['selesai']);
    
    mysqli_query($conn, "INSERT INTO schedules (instansi, alamat, tanggal, jam_mulai, jam_selesai) VALUES ('$instansi', '$alamat', '$tanggal', '$mulai', '$selesai')");
    echo "<script>alert('Jadwal Berhasil Ditambah'); window.location='schedules.php';</script>";
}

if(isset($_GET['hapus'])){
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM schedules WHERE id='$id'");
    echo "<script>window.location='schedules.php';</script>";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Jadwal Kegiatan Donor (Mobile Unit)</h2>
    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalJadwal">
        <i class="fas fa-plus"></i> Tambah Jadwal
    </button>
</div>

<div class="row">
    <?php 
    $q = mysqli_query($conn, "SELECT * FROM schedules ORDER BY tanggal DESC");
    while($s = mysqli_fetch_assoc($q)):
    ?>
    <div class="col-md-6 mb-3">
        <div class="card card-interactive shadow-sm border-start border-4 border-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h5 class="card-title fw-bold text-danger"><?= $s['instansi'] ?></h5>
                    <a href="?hapus=<?= $s['id'] ?>" class="text-danger" data-confirm="delete"><i class="fas fa-times"></i></a>
                </div>
                <p class="mb-1 text-muted"><i class="fas fa-map-marker-alt me-2"></i> <?= $s['alamat'] ?></p>
                <span class="badge bg-success me-2"><i class="fas fa-calendar-day me-1"></i> <?= date('d F Y', strtotime($s['tanggal'])) ?></span>
                <span class="badge bg-info text-dark"><i class="fas fa-clock me-1"></i> <?= substr($s['jam_mulai'],0,5) ?> - <?= substr($s['jam_selesai'],0,5) ?> WIB</span>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<div class="modal fade" id="modalJadwal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Tambah Jadwal Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3"><label>Nama Instansi / Lokasi</label><input type="text" name="instansi" class="form-control" required></div>
                    <div class="mb-3"><label>Alamat Lengkap</label><textarea name="alamat" class="form-control" required></textarea></div>
                    <div class="mb-3"><label>Tanggal Pelaksanaan</label><input type="date" name="tanggal" class="form-control" required></div>
                    <div class="row"><div class="col"><label>Mulai</label><input type="time" name="mulai" class="form-control" required></div><div class="col"><label>Selesai</label><input type="time" name="selesai" class="form-control" required></div></div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="simpan_jadwal" class="btn btn-danger">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer_admin.php'; ?>