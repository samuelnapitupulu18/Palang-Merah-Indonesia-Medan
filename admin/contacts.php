<?php
include '../includes/header_admin.php';
$conn = $GLOBALS['conn'];

if (isset($_GET['read'])) {
    $id = (int) $_GET['read'];
    mysqli_query($conn, "UPDATE contact_messages SET is_read = 1 WHERE id = $id");
    echo "<script>window.location='contacts.php?id=$id';</script>";
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM contact_messages WHERE id = $id");
    echo "<script>alert('Pesan dihapus'); window.location='contacts.php';</script>";
    exit;
}

$selected = null;
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $resSel = mysqli_query($conn, "SELECT * FROM contact_messages WHERE id = $id");
    $selected = mysqli_fetch_assoc($resSel);
}

$list = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC");
?>

<h2 class="mb-4">Pesan Kontak Website</h2>

<div class="row g-3">
    <div class="col-md-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">
                Daftar Pesan Masuk
            </div>
            <div class="list-group list-group-flush" style="max-height: 480px; overflow-y: auto;">
                <?php if (mysqli_num_rows($list) > 0): ?>
                    <?php while($m = mysqli_fetch_assoc($list)): ?>
                        <a href="contacts.php?id=<?= $m['id'] ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-start <?= ($selected && $selected['id'] == $m['id']) ? 'active' : '' ?>">
                            <div class="ms-0">
                                <div class="fw-semibold"><?= htmlspecialchars($m['nama']) ?></div>
                                <div class="small"><?= htmlspecialchars($m['subjek']) ?></div>
                                <div class="small text-muted"><?= date('d M Y H:i', strtotime($m['created_at'])) ?></div>
                            </div>
                            <?php if (!$m['is_read']): ?>
                                <span class="badge bg-danger rounded-pill">Baru</span>
                            <?php endif; ?>
                        </a>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="p-3 text-muted small">
                        Belum ada pesan masuk.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <?php if (!$selected): ?>
                    <p class="text-muted">Pilih salah satu pesan di sebelah kiri untuk melihat detail.</p>
                <?php else: ?>
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="mb-1"><?= htmlspecialchars($selected['subjek']) ?></h5>
                            <div class="small text-muted">
                                Dari: <?= htmlspecialchars($selected['nama']) ?> &lt;<?= htmlspecialchars($selected['email']) ?>&gt;<br>
                                <?= date('d F Y H:i', strtotime($selected['created_at'])) ?>
                            </div>
                        </div>
                        <div class="text-end">
                            <?php if (!$selected['is_read']): ?>
                                <a href="contacts.php?read=<?= $selected['id'] ?>" class="btn btn-sm btn-outline-success mb-1">
                                    <i class="fas fa-check me-1"></i>Tandai dibaca
                                </a><br>
                            <?php endif; ?>
                            <a href="contacts.php?hapus=<?= $selected['id'] ?>" class="btn btn-sm btn-danger" data-confirm="delete">
                                <i class="fas fa-trash me-1"></i>Hapus
                            </a>
                        </div>
                    </div>
                    <hr>
                    <p class="text-muted" style="white-space: pre-line;"><?= nl2br(htmlspecialchars($selected['pesan'])) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer_admin.php'; ?>


