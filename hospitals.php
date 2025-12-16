<?php 
include 'includes/koneksi.php'; 

$hospitals = mysqli_query($conn, "SELECT * FROM hospitals ORDER BY nama ASC");

$page_title = 'Daftar Rumah Sakit - PMI Kota Medan';
include 'includes/header.php';
?>

    <section class="container py-5">
        <div class="mb-4 text-center">
            <div class="section-title mx-auto" style="max-width: 260px;">Rumah Sakit Rujukan</div>
            <h1 class="section-heading mt-3">Daftar Rumah Sakit Mitra</h1>
            <p class="text-muted">
                Rumah sakit dan fasilitas kesehatan yang bekerja sama dengan PMI Kota Medan dalam pelayanan transfusi darah.
            </p>
        </div>

        <div class="card card-interactive p-3 p-md-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Rumah Sakit</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th class="d-none d-md-table-cell">Tipe</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if (mysqli_num_rows($hospitals) > 0):
                            $no = 1;
                            while($r = mysqli_fetch_assoc($hospitals)): ?>
                                <tr class="reveal">
                                    <td><?= $no++ ?></td>
                                    <td class="fw-semibold"><?= $r['nama'] ?></td>
                                    <td><?= $r['alamat'] ?></td>
                                    <td><?= $r['telepon'] ?: '-' ?></td>
                                    <td class="d-none d-md-table-cell"><?= $r['tipe'] ?: '-' ?></td>
                                </tr>
                            <?php endwhile;
                        else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada data rumah sakit yang terdaftar.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>


