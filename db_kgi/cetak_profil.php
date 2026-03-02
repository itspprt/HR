<?php
session_start();
include 'koneksi.php';

if($_SESSION['status'] != "login"){ header("location:index.php"); }

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM karyawan WHERE no = '$id'");
$data = mysqli_fetch_array($query, MYSQLI_ASSOC);

if (!$data) { echo "Data karyawan tidak ditemukan!"; exit; }
$d = array_change_key_case($data, CASE_LOWER);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Profil - <?php echo $d['nama_karyawan']; ?></title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; background: #fff; padding: 20px; color: #000; }
        .document { width: 210mm; min-height: 297mm; padding: 15mm; margin: auto; border: 1px solid #eee; position: relative; }
        
        /* PERBAIKAN HEADER & FOTO */
        .header-wrapper { 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            border-bottom: 3px double #000; 
            padding-bottom: 15px; 
            margin-bottom: 20px;
        }
        
        .header-text { flex: 1; text-align: left; }
        .header-text h1 { margin: 0; font-size: 22px; text-transform: uppercase; }
        .header-text p { margin: 5px 0 0; font-size: 14px; font-weight: bold; }

        .foto-karyawan {
            width: 3cm;
            height: 4cm;
            border: 1px solid #000;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #fff;
            margin-left: 20px; /* Jarak antara teks dan foto */
        }
        .foto-karyawan img { width: 100%; height: 100%; object-fit: cover; }
        .no-foto { font-size: 10px; color: #888; text-align: center; }

        /* KONTEN */
        .section-title { background: #f2f2f2; padding: 5px 10px; font-weight: bold; margin: 20px 0 10px 0; border-left: 5px solid #000; text-transform: uppercase; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        td { padding: 8px 5px; vertical-align: top; font-size: 14px; border-bottom: 1px solid #eee; }
        .label { width: 200px; font-weight: bold; }
        
        .footer { margin-top: 50px; float: right; text-align: center; width: 250px; }
        .btn-print { position: fixed; top: 20px; right: 20px; background: #e74c3c; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; z-index: 999; }

        @media print {
            .btn-print { display: none; }
            .document { border: none; margin: 0; padding: 5mm; width: 100%; }
            body { padding: 0; }
        }
    </style>
</head>
<body onload="window.print()"> 
    
    <a href="#" class="btn-print" onclick="window.print()">🖨️ CETAK DOKUMEN</a>

    <div class="document">
        <div class="header-wrapper">
            <div class="header-text">
                <h1>PT KOLLEGA GROUP INDONESIA</h1>
                <p>DATA BIODATA KARYAWAN (INTERNAL DOCUMENT)</p>
                <small>ID System: #<?php echo $d['no']; ?></small>
            </div>
            
            <div class="foto-karyawan">
                <?php if (!empty($d['foto']) && file_exists("uploads/" . $d['foto'])): ?>
                    <img src="uploads/<?php echo $d['foto']; ?>" alt="Foto">
                <?php else: ?>
                    <div class="no-foto">PAS FOTO<br>3 X 4</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="section-title">I. Identitas Pribadi</div>
        <table>
            <tr><td class="label">NIK</td><td>: <?php echo $d['nik']; ?></td></tr>
            <tr><td class="label">Nama Lengkap</td><td>: <?php echo $d['nama_karyawan']; ?></td></tr>
            <tr><td class="label">Jenis Kelamin</td><td>: <?php echo $d['jenis_kelamin']; ?></td></tr>
            <tr><td class="label">Tempat, Tgl Lahir</td><td>: <?php echo $d['tempat_tgl_lahir']; ?></td></tr>
            <tr><td class="label">Golongan Darah</td><td>: <?php echo $d['golongan_darah']; ?></td></tr>
            <tr><td class="label">Alamat Lengkap</td><td>: <?php echo $d['alamat']; ?></td></tr>
        </table>

        <div class="section-title">II. Posisi & Masa Kerja</div>
        <table>
            <tr><td class="label">Unit Kerja</td><td>: <?php echo $d['unit']; ?></td></tr>
            <tr><td class="label">Jabatan</td><td>: <?php echo $d['jabatan']; ?></td></tr>
            <tr><td class="label">Pendidikan Terakhir</td><td>: <?php echo $d['pendidikan']; ?></td></tr>
            <tr><td class="label">Masa Kontrak</td><td>: <?php echo $d['tgl_awal_kontrak']; ?> s/d <?php echo $d['tgl_akhir_kontrak']; ?></td></tr>
            <tr><td class="label">Status Karyawan</td><td>: <?php echo $d['status_karyawan']; ?></td></tr>
        </table>

        <div class="section-title">III. Administrasi & Kontak</div>
        <table>
            <tr><td class="label">No. WhatsApp/HP</td><td>: <?php echo $d['no_hp']; ?></td></tr>
            <tr><td class="label">NPWP</td><td>: <?php echo $d['npwp']; ?></td></tr>
            <tr><td class="label">BPJS (Kes/TK)</td><td>: <?php echo $d['bpjs_kesehatan']; ?> / <?php echo $d['bpjs_tk']; ?></td></tr>
            <tr><td class="label">Rekening Bank</td><td>: <?php echo $d['nama_bank']; ?> - <?php echo $d['no_rek']; ?> (a.n <?php echo $d['nama_rekening']; ?>)</td></tr>
        </table>

        <div class="footer">
            <p>Garut, <?php echo date('d F Y'); ?></p>
            <br><br><br><br>
            <p><strong>( HRD DEPARTMENT )</strong></p>
        </div>
    </div>

</body>
</html>