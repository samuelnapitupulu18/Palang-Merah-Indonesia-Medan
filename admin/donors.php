<?php
include '../includes/header_admin.php';
$conn = $GLOBALS['conn'];

if(isset($_GET['hapus'])){
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM donors WHERE id='$id'");
    echo "<script>alert('Data dihapus'); window.location='donors.php';</script>";
}
?>

<h2 class="mb-4">Database Pendonor</h2>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">List Pendonor Terdaftar</h5>
        <input type="text" id="searchInput" class="form-control w-25" placeholder="Cari nama...">
    </div>
    <div class="card-body">
        <table class="table table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Gol. Darah</th>
                    <th>No HP</th>
                    <th>Tgl Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="donorTable">
                <?php 
                $no=1;
                $q = mysqli_query($conn, "SELECT * FROM donors ORDER BY id DESC");
                while($d = mysqli_fetch_assoc($q)):
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['nama'] ?></td>
                    <td><span class="badge bg-danger"><?= $d['golongan_darah'] ?></span></td>
                    <td><?= $d['no_hp'] ?></td>
                    <td><?= date('d M Y', strtotime($d['tgl_donor_terakhir'] ?? $d['tgl_donor_terakhir'] ?? 'N/A')) ?></td>
                    <td>
                        <a href="?hapus=<?= $d['id'] ?>" class="btn btn-sm btn-danger" data-confirm="delete"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        let rows = document.querySelectorAll('#donorTable tr');
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
        });
    });
</script>

<?php include '../includes/footer_admin.php'; ?>