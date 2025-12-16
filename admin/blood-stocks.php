<?php
include '../includes/header_admin.php'; 
$conn = $GLOBALS['conn'];

if(isset($_POST['update_btn'])){
    $id = $_POST['id_stok'];
    $jml = mysqli_real_escape_string($conn, $_POST['jumlah_baru']);
    mysqli_query($conn, "UPDATE blood_stocks SET jumlah_kantong='$jml' WHERE id='$id'");
    echo "<script>alert('Stok diperbarui!'); window.location='blood-stocks.php';</script>";
}
?>

<h2 class="mb-4">Manajemen Stok Darah</h2>

<div class="row g-3">
    <?php 
    $query = mysqli_query($conn, "SELECT * FROM blood_stocks ORDER BY golongan_darah, rhesus DESC");
    while($row = mysqli_fetch_assoc($query)):
    ?>
    <div class="col-md-3">
        <div class="card card-interactive shadow-sm h-100 border-start border-danger border-4">
            <div class="card-body text-center">
                <h1 class="text-danger fw-bold display-4"><?= $row['golongan_darah'] ?><sup><?= $row['rhesus'] ?></sup></h1>
                <p class="text-muted">Kantong Tersedia</p>
                <form method="POST">
                    <input type="hidden" name="id_stok" value="<?= $row['id'] ?>">
                    <div class="input-group">
                        <input type="number" name="jumlah_baru" class="form-control text-center fw-bold" value="<?= $row['jumlah_kantong'] ?>" required>
                        <button type="submit" name="update_btn" class="btn btn-danger" data-bs-toggle="tooltip" title="Simpan Stok"><i class="fas fa-save"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<?php include '../includes/footer_admin.php'; ?>