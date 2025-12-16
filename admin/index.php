<?php
include '../includes/header_admin.php'; 

$conn = $GLOBALS['conn'];
$total_stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah_kantong) as total FROM blood_stocks"))['total'];
$total_donor = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM donors"));
$jadwal_aktif = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM schedules WHERE tanggal >= CURDATE()"));
?>

<h2 class="mb-4">Dashboard Admin PMI Kota Medan</h2>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card card-stat bg-danger text-white p-3 shadow-sm">
            <h6 class="text-uppercase">Total Kantong Darah</h6>
            <h2 class="fw-bold m-0"><?= $total_stok; ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat bg-primary text-white p-3 shadow-sm">
            <h6 class="text-uppercase">Total Pendonor</h6>
            <h2 class="fw-bold m-0"><?= $total_donor; ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat bg-success text-white p-3 shadow-sm">
            <h6 class="text-uppercase">Jadwal Aktif</h6>
            <h2 class="fw-bold m-0"><?= $jadwal_aktif; ?></h2>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold">Grafik Stok Darah per Golongan</div>
    <div class="card-body">
        <canvas id="stokChart" height="100"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('stokChart').getContext('2d');
    const stokChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
            datasets: [{
                label: 'Jumlah Kantong',
                data: [
                    <?php 
                    $data = mysqli_query($conn, "SELECT jumlah_kantong FROM blood_stocks ORDER BY golongan_darah, rhesus DESC");
                    while($d = mysqli_fetch_assoc($data)) { echo $d['jumlah_kantong'] . ","; }
                    ?>
                ],
                backgroundColor: '#ce2029',
                borderRadius: 5
            }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });
</script>

<?php 
include '../includes/footer_admin.php'; 
?>