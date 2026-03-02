<?php
session_start();
include 'koneksi.php';

if($_SESSION['status'] != "login"){ header("location:index.php"); }

// Ambil data lama berdasarkan ID (no)
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM karyawan WHERE no='$id'");
$d = array_change_key_case(mysqli_fetch_array($data, MYSQLI_ASSOC), CASE_LOWER);

if (isset($_POST['update'])) {
    // Tangkap semua inputan
    $nik        = $_POST['nik'];
    $nama       = $_POST['nama'];
    $jk         = $_POST['jk'];
    $unit       = $_POST['unit'];
    $jabatan    = $_POST['jabatan'];
    $pendidikan = $_POST['pendidikan'];
    $tgl_awal   = $_POST['tgl_awal'];
    $tgl_akhir  = $_POST['tgl_akhir'];
    $status     = $_POST['status'];
    $masa_kerja = $_POST['masa_kerja'];
    $ttl        = $_POST['ttl'];
    $alamat     = $_POST['alamat'];
    $ibu        = $_POST['ibu'];
    $hp         = $_POST['hp'];
    $npwp       = $_POST['npwp'];
    $darurat    = $_POST['darurat'];
    $hubungan   = $_POST['hubungan'];
    $goldar     = $_POST['goldar'];
    $bpjs_kes   = $_POST['bpjs_kes'];
    $bpjs_tk    = $_POST['bpjs_tk'];
    $no_rek     = $_POST['no_rek'];
    $bank       = $_POST['bank'];
    $nama_rek   = $_POST['nama_rek'];

    // Query UPDATE menggunakan nama kolom database Anda
    $query = "UPDATE karyawan SET 
                NIK = '$nik', 
                NAMA_KARYAWAN = '$nama', 
                JENIS_KELAMIN = '$jk', 
                UNIT = '$unit', 
                JABATAN = '$jabatan', 
                PENDIDIKAN = '$pendidikan', 
                TGL_AWAL_KONTRAK = '$tgl_awal', 
                TGL_akhir_kontrak = '$tgl_akhir', 
                STATUS_KARYAWAN = '$status', 
                LAMA_MASA_BEKERJA = '$masa_kerja', 
                TEMPAT_TGL_LAHIR = '$ttl', 
                ALAMAT = '$alamat', 
                NAMA_IBU_KANDUNG = '$ibu', 
                NO_HP = '$hp', 
                NPWP = '$npwp', 
                NO_KONTAK_DARURAT = '$darurat', 
                HUBUNGAN_KONTAK = '$hubungan', 
                GOLONGAN_DARAH = '$goldar', 
                BPJS_KESEHATAN = '$bpjs_kes', 
                BPJS_TK = '$bpjs_tk', 
                NO_REK = '$no_rek', 
                NAMA_BANK = '$bank', 
                NAMA_REKENING = '$nama_rek' 
              WHERE no = '$id'";

    if(mysqli_query($koneksi, $query)) {
        header("location:tampil_karyawan.php?pesan=update_berhasil");
    } else {
        echo "Gagal Update: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Karyawan</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f0f2f5; padding: 20px; }
        .container { max-width: 900px; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); margin: auto; }
        h2 { text-align: center; color: #f39c12; border-bottom: 2px solid #f39c12; padding-bottom: 15px; margin-bottom: 25px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        label { display: block; font-weight: 600; margin-bottom: 5px; color: #444; font-size: 13px; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        .full-width { grid-column: span 2; }
        .btn-update { background-color: #f39c12; color: white; padding: 15px; border: none; border-radius: 8px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; margin-top: 25px; }
        .btn-batal { display: block; text-align: center; margin-top: 15px; color: #7f8c8d; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <h2>EDIT DATA KARYAWAN</h2>

    <form method="POST">
        <div class="form-grid">
            <div class="form-group"><label>NIK</label><input type="text" name="nik" value="<?php echo $d['nik']; ?>" required></div>
            <div class="form-group"><label>Nama Karyawan</label><input type="text" name="nama" value="<?php echo $d['nama_karyawan']; ?>" required></div>
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jk">
                    <option value="LAKI-LAKI" <?php if($d['jenis_kelamin'] == 'LAKI-LAKI') echo 'selected'; ?>>LAKI-LAKI</option>
                    <option value="PEREMPUAN" <?php if($d['jenis_kelamin'] == 'PEREMPUAN') echo 'selected'; ?>>PEREMPUAN</option>
                </select>
            </div>
            <div class="form-group"><label>Unit</label><input type="text" name="unit" value="<?php echo $d['unit']; ?>"></div>
            <div class="form-group"><label>Jabatan</label><input type="text" name="jabatan" value="<?php echo $d['jabatan']; ?>"></div>
            <div class="form-group"><label>Pendidikan</label><input type="text" name="pendidikan" value="<?php echo $d['pendidikan']; ?>"></div>
            <div class="form-group"><label>Tgl Awal Kontrak</label><input type="date" name="tgl_awal" value="<?php echo $d['tgl_awal_kontrak']; ?>"></div>
            <div class="form-group"><label>Tgl Akhir Kontrak</label><input type="date" name="tgl_akhir" value="<?php echo $d['tgl_akhir_kontrak']; ?>"></div>
            <div class="form-group"><label>Status Karyawan</label><input type="text" name="status" value="<?php echo $d['status_karyawan']; ?>"></div>
            <div class="form-group"><label>Lama Masa Bekerja</label><input type="text" name="masa_kerja" value="<?php echo $d['lama_masa_bekerja']; ?>"></div>
            <div class="form-group"><label>Tempat Tanggal Lahir</label><input type="text" name="ttl" value="<?php echo $d['tempat_tgl_lahir']; ?>"></div>
            <div class="form-group"><label>Nama Ibu Kandung</label><input type="text" name="ibu" value="<?php echo $d['nama_ibu_kandung']; ?>"></div>
            <div class="form-group"><label>No Handphone</label><input type="text" name="hp" value="<?php echo $d['no_hp']; ?>"></div>
            <div class="form-group"><label>NPWP</label><input type="text" name="npwp" value="<?php echo $d['npwp']; ?>"></div>
            <div class="form-group"><label>No Kontak Darurat</label><input type="text" name="darurat" value="<?php echo $d['no_kontak_darurat']; ?>"></div>
            <div class="form-group"><label>Hubungan Kontak</label><input type="text" name="hubungan" value="<?php echo $d['hubungan_kontak']; ?>"></div>
            <div class="form-group"><label>Golongan Darah</label><input type="text" name="goldar" value="<?php echo $d['golongan_darah']; ?>"></div>
            <div class="form-group"><label>BPJS Kesehatan</label><input type="text" name="bpjs_kes" value="<?php echo $d['bpjs_kesehatan']; ?>"></div>
            <div class="form-group"><label>BPJS TK</label><input type="text" name="bpjs_tk" value="<?php echo $d['bpjs_tk']; ?>"></div>
            <div class="form-group"><label>No Rekening</label><input type="text" name="no_rek" value="<?php echo $d['no_rek']; ?>"></div>
            <div class="form-group"><label>Nama Bank</label><input type="text" name="bank" value="<?php echo $d['nama_bank']; ?>"></div>
            <div class="form-group"><label>Nama Rekening</label><input type="text" name="nama_rek" value="<?php echo $d['nama_rekening']; ?>"></div>
            <div class="form-group full-width"><label>Alamat Lengkap</label><textarea name="alamat" rows="2"><?php echo $d['alamat']; ?></textarea></div>
        </div>
        
        <button type="submit" name="update" class="btn-update">SIMPAN PERUBAHAN</button>
        <a href="tampil_karyawan.php" class="btn-batal">Batal dan Kembali</a>
    </form>
</div>

</body>
</html>