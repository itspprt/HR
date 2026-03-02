<?php 
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Karyawan | PT KGI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-color: #f1f5f9;
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --dark: #1e293b;
            --text-main: #334155;
            --text-muted: #64748b;
            --white: #ffffff;
            --border: #e2e8f0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }

        body { 
            background-color: var(--bg-color); 
            color: var(--text-main);
            padding: 40px 20px;
            line-height: 1.6;
        }
body {
    background-image: linear-gradient(rgba(52, 68, 106, 0.8), rgba(15, 23, 42, 0.8)), url('bg isi.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed; /* Gambar tidak ikut bergeser saat di-scroll */
    background-repeat: no-repeat;
}
        .container { 
            max-width: 1000px; 
            background: var(--white); 
            padding: 40px; 
            border-radius: 20px; 
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); 
            margin: auto; 
        }

        /* Navigasi */
        .top-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .btn-nav { 
            text-decoration: none; 
            padding: 10px 20px; 
            background: var(--dark); 
            color: white; 
            border-radius: 12px; 
            font-size: 14px; 
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }
        .btn-nav:hover { opacity: 0.9; transform: translateX(-5px); }

        h2 { 
            font-size: 24px; 
            font-weight: 800; 
            color: var(--dark); 
            letter-spacing: -0.5px;
            margin-bottom: 10px;
        }

        .section-title {
            grid-column: span 2;
            margin-top: 20px;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 2px solid #f1f5f9;
            color: var(--primary);
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Form Grid */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        
        .form-group { display: flex; flex-direction: column; gap: 6px; }

        label { 
            font-weight: 600; 
            color: var(--dark); 
            font-size: 13px; 
            margin-left: 2px;
        }

        input, select, textarea { 
            width: 100%; 
            padding: 12px 16px; 
            border: 1px solid var(--border); 
            border-radius: 10px; 
            font-size: 14px; 
            background-color: #f8fafc;
            transition: all 0.3s;
            color: var(--text-main);
        }

        input:focus, select:focus, textarea:focus { 
            outline: none; 
            border-color: var(--primary); 
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); 
        }

        .full-width { grid-column: span 2; }

        /* Tombol Simpan */
        .btn-simpan { 
            background-color: var(--primary); 
            color: white; 
            padding: 16px; 
            border: none; 
            border-radius: 12px; 
            cursor: pointer; 
            width: 100%; 
            font-size: 16px; 
            font-weight: 700; 
            margin-top: 30px; 
            transition: 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
        .btn-simpan:hover { background-color: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3); }

        /* Alert */
        .alert { 
            padding: 16px; 
            margin-bottom: 25px; 
            border-radius: 12px; 
            text-align: center; 
            font-weight: 600; 
            font-size: 14px;
        }
        .success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* Upload Area */
        .preview-foto { 
            border: 2px dashed var(--border); 
            padding: 25px; 
            text-align: center; 
            background: #f8fafc; 
            border-radius: 12px;
            transition: 0.3s;
        }
        .preview-foto:hover { border-color: var(--primary); background: #f1f5f9; }

        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="top-nav">
        <a href="dashboard.php" class="btn-nav"><i class="fas fa-arrow-left"></i> Dashboard Utama</a>
        <h2 style="margin: 0;">Input Data Karyawan</h2>
    </div>

    <?php
    if (isset($_POST['simpan'])) {
        $nik        = $_POST['nik'] ?? '';
        $nama       = $_POST['nama'] ?? '';
        $jk         = $_POST['jk'] ?? '';
        $unit       = $_POST['unit'] ?? '';
        $jabatan    = $_POST['jabatan'] ?? '';
        $pendidikan = $_POST['pendidikan'] ?? '';
        $tgl_awal   = $_POST['tgl_awal'] ?? '';
        $tgl_akhir  = $_POST['tgl_akhir'] ?? '';
        $status     = $_POST['status'] ?? '';
        $masa_kerja = $_POST['masa_kerja'] ?? '';
        $ttl        = $_POST['ttl'] ?? '';
        $alamat     = $_POST['alamat'] ?? '';
        $ibu        = $_POST['ibu'] ?? '';
        $hp         = $_POST['hp'] ?? '';
        $npwp       = $_POST['npwp'] ?? '';
        $darurat    = $_POST['darurat'] ?? '';
        $hubungan   = $_POST['hubungan'] ?? '';
        $goldar     = $_POST['goldar'] ?? ''; 
        $bpjs_kes   = $_POST['bpjs_kes'] ?? '';
        $bpjs_tk    = $_POST['bpjs_tk'] ?? '';
        $no_rek     = $_POST['no_rek'] ?? '';
        $bank       = $_POST['bank'] ?? '';
        $nama_rek   = $_POST['nama_rek'] ?? '';

        $nama_foto = $_FILES['foto']['name'];
        $tmp_foto = $_FILES['foto']['tmp_name'];
        $error_foto = $_FILES['foto']['error'];
        $nama_foto_baru = ""; 

        if ($error_foto === 0) {
            $nama_foto_baru = date('dmYHis') . "_" . $nama_foto;
            move_uploaded_file($tmp_foto, 'uploads/' . $nama_foto_baru);
        }

        $query = "INSERT INTO karyawan (`NIK`, `NAMA_KARYAWAN`, `JENIS_KELAMIN`, `UNIT`, `JABATAN`, `PENDIDIKAN`, `TGL_AWAL_KONTRAK`, `TGL_akhir_kontrak`, `STATUS_KARYAWAN`, `LAMA_MASA_BEKERJA`, `TEMPAT_TGL_LAHIR`, `ALAMAT`, `NAMA_IBU_KANDUNG`, `NO_HP`, `NPWP`, `NO_KONTAK_DARURAT`, `HUBUNGAN_KONTAK`, `GOLONGAN_DARAH`, `BPJS_KESEHATAN`, `BPJS_TK`, `NO_REK`, `NAMA_BANK`, `NAMA_REKENING`, `foto`) VALUES ('$nik', '$nama', '$jk', '$unit', '$jabatan', '$pendidikan', '$tgl_awal', '$tgl_akhir', '$status', '$masa_kerja', '$ttl', '$alamat', '$ibu', '$hp', '$npwp', '$darurat', '$hubungan', '$goldar', '$bpjs_kes', '$bpjs_tk', '$no_rek', '$bank', '$nama_rek', '$nama_foto_baru')";

        if (mysqli_query($koneksi, $query)) {
            echo "<div class='alert success'><i class='fas fa-check-circle'></i> Berhasil! Data karyawan telah tersimpan ke database.</div>";
        } else {
            echo "<div class='alert error'><i class='fas fa-exclamation-triangle'></i> Gagal Simpan: " . mysqli_error($koneksi) . "</div>";
        }
    }
    ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-grid">
            <div class="section-title">Informasi Dasar</div>
            <div class="form-group"><label>NIK</label><input type="text" name="nik" placeholder="Masukkan NIK" required></div>
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" placeholder="Nama Lengkap" required></div>
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jk">
                    <option value="LAKI-LAKI">LAKI-LAKI</option>
                    <option value="PEREMPUAN">PEREMPUAN</option>
                </select>
            </div>
            <div class="form-group"><label>Tempat Tanggal Lahir</label><input type="text" name="ttl" placeholder="Contoh: Jakarta, 01-01-1990"></div>

            <div class="section-title">Pekerjaan & Kontrak</div>
            <div class="form-group"><label>Unit</label><input type="text" name="unit"></div>
            <div class="form-group"><label>Jabatan</label><input type="text" name="jabatan"></div>
            <div class="form-group"><label>Tgl Awal Kontrak</label><input type="date" name="tgl_awal"></div>
            <div class="form-group"><label>Tgl Akhir Kontrak</label><input type="date" name="tgl_akhir"></div>
            <div class="form-group"><label>Status Karyawan</label><input type="text" name="status" placeholder="Aktif/Tidak Aktif"></div>
            <div class="form-group"><label>Lama Masa Bekerja</label><input type="text" name="masa_kerja"></div>

            <div class="section-title">Data Pribadi & Sosial</div>
            <div class="form-group"><label>Pendidikan Terakhir</label><input type="text" name="pendidikan"></div>
            <div class="form-group"><label>Nama Ibu Kandung</label><input type="text" name="ibu"></div>
            <div class="form-group"><label>No Handphone (WhatsApp)</label><input type="text" name="hp"></div>
            <div class="form-group"><label>NPWP</label><input type="text" name="npwp"></div>
            <div class="form-group"><label>Kontak Darurat</label><input type="text" name="darurat"></div>
            <div class="form-group"><label>Hubungan Kontak</label><input type="text" name="hubungan"></div>
            <div class="form-group"><label>Golongan Darah</label><input type="text" name="goldar"></div>
            <div class="form-group"><label>BPJS Kesehatan</label><input type="text" name="bpjs_kes"></div>
            <div class="form-group"><label>BPJS Ketenagakerjaan</label><input type="text" name="bpjs_tk"></div>

            <div class="section-title">Informasi Rekening</div>
            <div class="form-group"><label>Nama Bank</label><input type="text" name="bank"></div>
            <div class="form-group"><label>No Rekening</label><input type="text" name="no_rek"></div>
            <div class="form-group"><label>Nama Pemilik Rekening</label><input type="text" name="nama_rek"></div>
            
            <div class="section-title">Alamat & Berkas</div>
            <div class="form-group full-width"><label>Alamat Lengkap</label><textarea name="alamat" rows="3" placeholder="Alamat sesuai KTP"></textarea></div>
            
            <div class="form-group full-width preview-foto">
                <label style="margin-bottom: 10px; display: block; color: var(--primary);">UPLOAD FOTO PROFIL</label>
                <i class="fas fa-cloud-upload-alt" style="font-size: 30px; color: var(--text-muted); margin-bottom: 10px;"></i>
                <input type="file" name="foto" accept="image/*">
                <small style="display: block; margin-top: 8px; color: var(--text-muted);">Format: JPG, PNG, JPEG (Maks. 2MB)</small>
            </div>
        </div>
        <button type="submit" name="simpan" class="btn-simpan"><i class="fas fa-save"></i> SIMPAN DATA KARYAWAN</button>
    </form>
</div>

</body>
</html>