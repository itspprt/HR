<?php
session_start();
if($_SESSION['status'] != "login"){
    header("location:index.php?pesan=belum_login");
}
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Karyawan | PT KGI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-body: #f1f5f9; /* Abu-abu sangat muda untuk background luar */
            --header-dark: #1e293b;
            --primary: #3b82f6;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --text-dark: #1e293b; /* Hitam keabuan untuk tulisan tabel */
            --text-muted: #64748b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }

        body { 
            background-color: var(--bg-body); 
            padding: 20px;
            min-height: 100vh;
            color: var(--text-dark);
        }

        .container { max-width: 100%; margin: auto; }

        /* Header Area - Tetap Dark Modern */
        .header-action { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 25px; 
            background: var(--header-dark);
            padding: 20px 25px;
            border-radius: 16px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .header-info h2 { font-size: 20px; font-weight: 700; color: #fff; }
        .header-info p { color: #94a3b8; font-size: 13px; margin-top: 4px; }

        .btn-group { display: flex; gap: 8px; }

        .btn {
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-dash { background: rgba(255,255,255,0.1); color: #fff; }
        .btn-tambah { background: var(--primary); color: white; }
        .btn-download { background: var(--success); color: white; }
        .btn-logout { background: rgba(239, 68, 68, 0.2); color: #fca5a5; }

        .btn:hover { transform: translateY(-2px); filter: brightness(1.1); }

        /* Table Design - Putih & Hitam (High Contrast) */
        .table-wrapper { 
            background: #ffffff; 
            border-radius: 16px; 
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .scroll-container { overflow-x: auto; }

        table { border-collapse: collapse; width: 100%; font-size: 13px; white-space: nowrap; }

        th { 
            background-color: #f8fafc; 
            color: var(--text-muted); 
            padding: 16px 15px; 
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
            text-align: left;
        }

        td { 
            padding: 14px 15px; 
            border-bottom: 1px solid #f1f5f9; 
            color: #334155; /* Tulisan Hitam Jelas */
        }

        /* Zebra Striping */
        tbody tr:nth-child(even) { background-color: #f8fafc; }
        tbody tr:hover { background-color: #f1f5f9; }

        /* Action Buttons */
        .action-cell { display: flex; gap: 6px; }
        .btn-action-sm {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }
        .btn-print { background: #dbeafe; color: #1e40af; }
        .btn-edit { background: #fef3c7; color: #92400e; }
        .btn-delete { background: #fee2e2; color: #991b1b; }

        .btn-action-sm:hover { transform: scale(1.1); }

        /* Badge Status */
        .badge-status {
            background: #e0f2fe;
            color: #0369a1;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }

        /* Custom Scrollbar untuk area putih */
        ::-webkit-scrollbar { height: 10px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-action">
        <div class="header-info">
            <h2>Data Seluruh Karyawan</h2>
            <p>Sistem Database Internal PT Kollega Group Indonesia</p>
        </div>
        <div class="btn-group">
            <a href="dashboard.php" class="btn btn-dash"><i class="fas fa-home"></i> Dashboard</a>
            <a href="export_excel.php" class="btn btn-download"><i class="fas fa-file-excel"></i> Unduh Excel</a>
            <a href="input_karyawan.php" class="btn btn-tambah"><i class="fas fa-plus"></i> Tambah Karyawan</a>
            <a href="logout.php" class="btn btn-logout"><i class="fas fa-power-off"></i> Keluar</a>
        </div>
    </div>

    <div class="table-wrapper">
        <div class="scroll-container">
            <table>
                <thead>
                    <tr>
                        <th style="text-align:center;">No</th>
                        <th style="background: #f1f5f9; color: #1e293b;">Aksi</th>
                        <th>NIK</th>
                        <th>Nama Lengkap</th>
                        <th>Unit Kerja</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th>JK</th>
                        <th>Pendidikan</th>
                        <th>Masa Kerja</th>
                        <th>Awal Kontrak</th>
                        <th>Akhir Kontrak</th>
                        <th>TTL</th>
                        <th>Alamat</th>
                        <th>HP</th>
                        <th>No Rekening</th>
                        <th>Bank</th>
                        <th>Ibu Kandung</th>
                        <th>NPWP</th>
                        <th>Kontak Darurat</th>
                        <th>Hubungan</th>
                        <th>Gol Darah</th>
                        <th>BPJS Kes</th>
                        <th>BPJS TK</th>
                        <th>Nama Rekening</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no_urut = 1;
                    $res = mysqli_query($koneksi, "SELECT * FROM karyawan ORDER BY no DESC");
                    
                    while($row = mysqli_fetch_array($res, MYSQLI_ASSOC)){
                        $d = array_change_key_case($row, CASE_LOWER);
                        
                        echo "<tr>
                            <td align='center' style='color: var(--text-muted); font-weight: 500;'>".$no_urut++."</td>
                            <td class='action-cell'>
                                <a href='cetak_profil.php?id=".$d['no']."' target='_blank' class='btn-action-sm btn-print' title='Cetak'><i class='fas fa-print'></i></a>
                                <a href='edit_karyawan.php?id=".$d['no']."' class='btn-action-sm btn-edit' title='Edit'><i class='fas fa-edit'></i></a>
                                <a href='hapus_karyawan.php?id=".$d['no']."' class='btn-action-sm btn-delete' onclick='return confirm(\"Yakin ingin menghapus data ini?\")' title='Hapus'><i class='fas fa-trash'></i></a>
                            </td>
                            <td><b style='color: #2563eb;'>".$d['nik']."</b></td>
                            <td><strong style='color: #0f172a;'>".$d['nama_karyawan']."</strong></td>
                            <td>".$d['unit']."</td>
                            <td>".$d['jabatan']."</td>
                            <td><span class='badge-status'>".$d['status_karyawan']."</span></td>
                            <td>".$d['jenis_kelamin']."</td>
                            <td>".$d['pendidikan']."</td>
                            <td>".$d['lama_masa_bekerja']."</td>
                            <td>".$d['tgl_awal_kontrak']."</td>
                            <td>".$d['tgl_akhir_kontrak']."</td>
                            <td>".$d['tempat_tgl_lahir']."</td>
                            <td>".$d['alamat']."</td>
                            <td>".$d['no_hp']."</td>
                            <td>".$d['no_rek']."</td>
                            <td>".$d['nama_bank']."</td>
                            <td>".$d['nama_ibu_kandung']."</td>
                            <td>".$d['npwp']."</td>
                            <td>".$d['no_kontak_darurat']."</td>
                            <td>".$d['hubungan_kontak']."</td>
                            <td align='center'>".$d['golongan_darah']."</td>
                            <td>".$d['bpjs_kesehatan']."</td>
                            <td>".$d['bpjs_tk']."</td>
                            <td>".$d['nama_rekening']."</td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>