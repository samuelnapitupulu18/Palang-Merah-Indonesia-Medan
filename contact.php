<?php 
include 'includes/koneksi.php'; 

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subjek = mysqli_real_escape_string($conn, $_POST['subjek']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    if ($nama && $email && $subjek && $pesan) {
        $ins = mysqli_query($conn, "INSERT INTO contact_messages (nama, email, subjek, pesan) VALUES ('$nama', '$email', '$subjek', '$pesan')");
        if ($ins) {
            $success = "Pesan Anda berhasil dikirim. Terima kasih telah menghubungi PMI Kota Medan.";
        } else {
            $error = "Terjadi kesalahan saat menyimpan pesan. Silakan coba lagi.";
        }
    } else {
        $error = "Mohon lengkapi semua field sebelum mengirim.";
    }
}

$page_title = 'Kontak - PMI Kota Medan';
include 'includes/header.php';
?>

    <section class="container py-5">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="section-title">Kontak</div>
                <h1 class="section-heading mb-3">Hubungi PMI Kota Medan</h1>
                <p class="text-muted">
                    Silakan kirimkan pertanyaan, saran, atau informasi kerja sama melalui formulir berikut.
                    Tim kami akan berupaya merespons secepat mungkin pada jam kerja.
                </p>
                <div class="mt-4">
                    <h6 class="fw-bold mb-2"><i class="fas fa-map-marker-alt text-danger me-2"></i>Alamat Kantor</h6>
                    <p class="text-muted mb-3">
                        (Isi alamat PMI Kota Medan di sini)<br>
                        Medan, Sumatera Utara
                    </p>
                    <h6 class="fw-bold mb-2"><i class="fas fa-phone text-danger me-2"></i>Informasi Donor Darah</h6>
                    <p class="text-muted mb-3">
                        Telp: (isi nomor telepon)<br>
                        Email: (isi email resmi)
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-interactive p-4">
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <form action="" method="post">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subjek</label>
                            <input type="text" name="subjek" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pesan</label>
                            <textarea name="pesan" rows="4" class="form-control" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>


