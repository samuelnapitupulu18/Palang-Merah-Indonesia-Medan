<?php
include '../includes/header_admin.php';
$conn = $GLOBALS['conn'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $tipe = mysqli_real_escape_string($conn, $_POST['tipe']);

    if (!empty($_POST['id'])) {
        $id = (int) $_POST['id'];
        mysqli_query($conn, "UPDATE hospitals SET nama='$nama', alamat='$alamat', telepon='$telepon', tipe='$tipe' WHERE id=$id");
        echo "<script>alert('Data rumah sakit diperbarui'); window.location='hospitals.php';</script>";
        exit;
    } else {
        mysqli_query($conn, "INSERT INTO hospitals (nama, alamat, telepon, tipe) VALUES ('$nama', '$alamat', '$telepon', '$tipe')");
        echo "<script>alert('Rumah sakit ditambahkan'); window.location='hospitals.php';</script>";
        exit;
    }
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM hospitals WHERE id=$id");
    echo "<script>alert('Data rumah sakit dihapus'); window.location='hospitals.php';</script>";
    exit;
}

$editData = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM hospitals WHERE id=$id");
    $editData = mysqli_fetch_assoc($res);
}

$list = mysqli_query($conn, "SELECT * FROM hospitals ORDER BY nama ASC");
?>

<h2 class="mb-4">Rumah Sakit Rujukan</h2>

<div class="card card-interactive mb-4">
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="id" value="<?= $editData ? $editData['id'] : '' ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Rumah Sakit</label>
                    <input type="text" name="nama" class="form-control" required value="<?= $editData ? htmlspecialchars($editData['nama']) : '' ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tipe (misal: RSU, RSUD, Klinik, dll.)</label>
                    <input type="text" name="tipe" class="form-control" value="<?= $editData ? htmlspecialchars($editData['tipe']) : '' ?>">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" required><?= $editData ? htmlspecialchars($editData['alamat']) : '' ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="telepon" class="form-control" value="<?= $editData ? htmlspecialchars($editData['telepon']) : '' ?>">
                </div>
            </div>
            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-save me-2"></i>Simpan Data Rumah Sakit
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Rumah Sakit</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Tipe</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($list)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['alamat']) ?></td>
                            <td><?= htmlspecialchars($row['telepon']) ?></td>
                            <td><?= htmlspecialchars($row['tipe']) ?></td>
                            <td>
                                <a href="hospitals.php?edit=<?= $row['id'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                <a href="hospitals.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" data-confirm="delete"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer_admin.php'; ?>


