<?php 
include 'includes/koneksi.php'; 

$slug = isset($_GET['slug']) ? mysqli_real_escape_string($conn, $_GET['slug']) : '';
$article = null;

if ($slug) {
    $res = mysqli_query($conn, "SELECT * FROM articles WHERE slug = '$slug' AND is_published = 1 LIMIT 1");
    $article = mysqli_fetch_assoc($res);
}

$page_title = ($article ? $article['judul'] . ' - ' : '') . 'Artikel - PMI Kota Medan';
include 'includes/header.php';
?>

    <section class="container py-5">
        <?php if (!$article): ?>
            <div class="alert alert-warning text-center">
                Artikel tidak ditemukan atau sudah tidak tersedia.
            </div>
        <?php else: ?>
            <article class="reveal">
                <p class="small text-muted mb-1">
                    <a href="articles.php" class="text-muted text-decoration-none">← Kembali ke daftar artikel</a>
                </p>
                <h1 class="fw-bold mb-2"><?= $article['judul'] ?></h1>
                <div class="text-muted small mb-4">
                    <i class="fas fa-calendar-day me-1"></i><?= date('d F Y', strtotime($article['published_at'])) ?> ·
                    <i class="fas fa-user-edit ms-2 me-1"></i><?= $article['penulis'] ?>
                </div>
                <?php if (!empty($article['gambar'])): ?>
                    <img src="uploads/<?= htmlspecialchars($article['gambar']) ?>" class="img-fluid rounded mb-4" alt="<?= htmlspecialchars($article['judul']) ?>">
                <?php endif; ?>
                <div class="text-muted" style="white-space: pre-line;">
                    <?= nl2br($article['isi']) ?>
                </div>
            </article>
        <?php endif; ?>
    </section>

<?php include 'includes/footer.php'; ?>


