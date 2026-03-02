<?php
session_start();
include 'koneksi.php';

if($_SESSION['status'] != "login"){
    header("location:index.php");
}

// Ambil data statistik untuk grafik
$data_lk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM karyawan WHERE JENIS_KELAMIN='LAKI-LAKI'"));
$data_pr = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM karyawan WHERE JENIS_KELAMIN='PEREMPUAN'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - PT KOLLEGA GROUP INDONESIA</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        
        /* CSS Utama tetap sama */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background-color: #12141700; color: #fff; min-height: 100vh; }
         body {

    background-image: linear-gradient(rgba(52, 68, 106, 0), rgba(15, 23, 42, 0)), url('bg isi.jpg');

    background-size: cover;

    background-position: center;

    background-attachment: fixed; /* Gambar tidak ikut bergeser saat di-scroll */

    background-repeat: no-repeat;

}
        .sidebar { width: 260px; background-color: #1a1d23; padding: 20px; border-right: 1px solid #333; }
        .logo { font-size: 18px; font-weight: bold; margin-bottom: 40px; color: #ffffff; }
        .nav-menu a { display: block; padding: 12px; color: #9ca3af; text-decoration: none; border-radius: 6px; margin-bottom: 5px; }
        .nav-menu a:hover, .nav-menu a.active { background: #2d333b; color: #fff; }

        .main-content { flex-grow: 1; padding: 40px; }
        
        /* Gaya Baru untuk Header dan Alamat */
        .header-container { margin-bottom: 30px; border-left: 4px solid #ffffff; padding-left: 20px; }
        .header-title { color: #ffffff; font-size: 28px; line-height: 1; margin-bottom: 8px; }
        .office-address { color: #9ca3af; font-size: 14px; line-height: 1.5; max-width: 500px; }

        .grid-dashboard { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-top: 30px; }
        .chart-card { background: #1f2937; padding: 20px; border-radius: 12px; }
        canvas { width: 100% !important; height: 300px !important; }
    </style>
</head>
<body>
    
    <div class="sidebar">
        <div class="logo">PT. KOLEGA GROUP INDONESIA</div>
        <nav class="nav-menu">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="tampil_karyawan.php">Data Karyawan</a>
            <a href="input_karyawan.php">Tambah Karyawan</a>
            <a href="logout.php" style="color:#ef4444; margin-top:20px;">Keluar</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="header-container">
            <h1 class="header-title">HRD DEPARTMENT</h1>
            <div class="office-address">
                📍 Ruko Diamond Dreamland Blok b9, Jalan Suherman Nomor 44<br>
                <strong>GARUT, JAWA BARAT</strong>
            </div>
        </div>

        <div class="grid-dashboard">
            <div class="chart-card">
                <h3 style="margin-bottom: 20px;">Persentase Laki-Laki & Perempuan</h3>
                <canvas id="myChart"></canvas>
            </div>

            <div class="chart-card" style="display: flex; flex-direction: column; justify-content: center; text-align: center;">
                <h3 style="color: #9ca3af;">Total SDM</h3>
                <div style="font-size: 64px; font-weight: bold; color: #3b82f6;">
                    <?php echo $data_lk['total'] + $data_pr['total']; ?>
                </div>
                <p>Karyawan Aktif</p>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('myChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Laki-Laki', 'Perempuan'],
                datasets: [{
                    label: 'Jumlah Personil',
                    data: [<?php echo $data_lk['total']; ?>, <?php echo $data_pr['total']; ?>],
                    backgroundColor: ['#3b82f6', '#ec4899'],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#333' } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>
</html>