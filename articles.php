<?php 
include 'includes/koneksi.php'; 

$articles = mysqli_query($conn, "SELECT id, judul, slug, ringkasan, penulis, published_at FROM articles WHERE is_published = 1 ORDER BY published_at DESC");

$page_title = 'Artikel & Kegiatan - PMI Kota Medan';
include 'includes/header.php';
?>

    <section class="container py-5">
        <div class="mb-4 text-center">
            <div class="section-title mx-auto" style="max-width: 220px;">Informasi & Kegiatan</div>
            <h1 class="section-heading mt-3">Artikel & Berita Kegiatan</h1>
            <p class="text-muted">
                Ikuti perkembangan kegiatan donor darah, edukasi kesehatan, dan informasi penting lainnya dari PMI Kota Medan.
            </p>
        </div>

        <div class="row g-4">
            <?php if (mysqli_num_rows($articles) > 0): ?>
                <?php while($a = mysqli_fetch_assoc($articles)): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="card card-interactive h-100 p-3 reveal">
                            <div class="mb-2 small text-muted">
                                <i class="fas fa-calendar-day me-1"></i>
                                <?= date('d M Y', strtotime($a['published_at'])) ?> ·
                                <i class="fas fa-user-edit ms-1 me-1"></i><?= $a['penulis'] ?>
                            </div>
                            <h5 class="fw-bold mb-2">
                                <a href="article-detail.php?slug=<?= urlencode($a['slug']) ?>" class="stretched-link text-decoration-none text-dark">
                                    <?= $a['judul'] ?>
                                </a>
                            </h5>
                            <p class="text-muted mb-0">
                                <?= mb_strimwidth($a['ringkasan'], 0, 130, '...') ?>
                            </p>
                        </article>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        Belum ada artikel yang dipublikasikan. Silakan kembali beberapa saat lagi.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>


