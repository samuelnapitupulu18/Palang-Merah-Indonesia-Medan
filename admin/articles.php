<?php
include '../includes/header_admin.php';
$conn = $GLOBALS['conn'];

// Handle create/update
$editing = false;
$current = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM articles WHERE id = $id");
    $current = mysqli_fetch_assoc($res);
    if ($current) {
        $editing = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $slug  = mysqli_real_escape_string($conn, $_POST['slug']);
    $ringkasan = mysqli_real_escape_string($conn, $_POST['ringkasan']);
    $isi   = mysqli_real_escape_string($conn, $_POST['isi']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $is_published = isset($_POST['is_published']) ? 1 : 0;

    if (!empty($_POST['id'])) {
        $id = (int) $_POST['id'];
        mysqli_query($conn, "UPDATE articles SET judul='$judul', slug='$slug', ringkasan='$ringkasan', isi='$isi', penulis='$penulis', is_published=$is_published WHERE id=$id");
        echo "<script>alert('Artikel diperbarui'); window.location='articles.php';</script>";
        exit;
    } else {
        mysqli_query($conn, "INSERT INTO articles (judul, slug, ringkasan, isi, penulis, is_published) VALUES ('$judul', '$slug', '$ringkasan', '$isi', '$penulis', $is_published)");
        echo "<script>alert('Artikel dibuat'); window.location='articles.php';</script>";
        exit;
    }
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM articles WHERE id = $id");
    echo "<script>alert('Artikel dihapus'); window.location='articles.php';</script>";
    exit;
}

$list = mysqli_query($conn, "SELECT * FROM articles ORDER BY published_at DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Artikel & Kegiatan</h2>
    <button class="btn btn-danger" data-bs-toggle="collapse" data-bs-target="#formArtikel">
        <i class="fas fa-plus me-2"></i><?= $editing ? 'Edit Artikel' : 'Tambah Artikel' ?>
    </button>
</div>

<div class="collapse show" id="formArtikel">
    <div class="card card-interactive mb-4">
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="id" value="<?= $editing ? $current['id'] : '' ?>">
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="judul" class="form-control" required value="<?= $editing ? htmlspecialchars($current['judul']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Slug (link unik, tanpa spasi)</label>
                    <input type="text" name="slug" class="form-control" required value="<?= $editing ? htmlspecialchars($current['slug']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Ringkasan Singkat</label>
                    <textarea name="ringkasan" class="form-control" rows="2" required><?= $editing ? htmlspecialchars($current['ringkasan']) : '' ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Isi Lengkap Artikel</label>
                    <textarea name="isi" class="form-control" rows="6" required><?= $editing ? htmlspecialchars($current['isi']) : '' ?></textarea>
                </div>
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <label class="form-label">Penulis</label>
                        <input type="text" name="penulis" class="form-control" value="<?= $editing ? htmlspecialchars($current['penulis']) : 'PMI Kota Medan' ?>">
                    </div>
                    <div class="col-md-4 form-check mt-3">
                        <input class="form-check-input" type="checkbox" name="is_published" id="is_published" <?= $editing && !$current['is_published'] ? '' : 'checked' ?>>
                        <label class="form-check-label" for="is_published">
                            Publikasikan
                        </label>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-save me-2"></i>Simpan Artikel
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Artikel</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Judul</th>
                        <th>Slug</th>
                        <th>Penulis</th>
                        <th>Dipublikasikan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($list)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['judul']) ?></td>
                            <td><?= htmlspecialchars($row['slug']) ?></td>
                            <td><?= htmlspecialchars($row['penulis']) ?></td>
                            <td>
                                <?php if ($row['is_published']): ?>
                                    <span class="badge bg-success">Ya</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Draft</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="articles.php?edit=<?= $row['id'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                <a href="articles.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" data-confirm="delete"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer_admin.php'; ?>


