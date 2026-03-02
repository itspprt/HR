<?php
session_start();
if($_SESSION['status'] != "login"){
    header("location:index.php");
}
include 'koneksi.php';

// Nama file yang akan dihasilkan
$filename = "Data_Karyawan_KGI_" . date('Ymd') . ".xls";

// Header untuk memaksa download file Excel
header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=$filename");
header("Pragma: no-cache");
header("Expires: 0");
?>

<h3>DATA SELURUH KARYAWAN PT KOLLEGA GROUP INDONESIA</h3>

<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>NIK</th>
            <th>Nama Karyawan</th>
            <th>Jenis Kelamin</th>
            <th>Unit</th>
            <th>Jabatan</th>
            <th>Pendidikan</th>
            <th>Awal Kontrak</th>
            <th>Akhir Kontrak</th>
            <th>Status</th>
            <th>Masa Kerja</th>
            <th>Tempat, Tgl Lahir</th>
            <th>Alamat</th>
            <th>Nama Ibu Kandung</th>
            <th>No HP</th>
            <th>NPWP</th>
            <th>Kontak Darurat</th>
            <th>Hubungan</th>
            <th>Gol Darah</th>
            <th>BPJS Kesehatan</th>
            <th>BPJS TK</th>
            <th>No Rekening</th>
            <th>Nama Bank</th>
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
                <td>".$no_urut++."</td>
                <td>'".$d['nik']."</td> <td>".$d['nama_karyawan']."</td>
                <td>".$d['jenis_kelamin']."</td>
                <td>".$d['unit']."</td>
                <td>".$d['jabatan']."</td>
                <td>".$d['pendidikan']."</td>
                <td>".$d['tgl_awal_kontrak']."</td>
                <td>".$d['tgl_akhir_kontrak']."</td>
                <td>".$d['status_karyawan']."</td>
                <td>".$d['lama_masa_bekerja']."</td>
                <td>".$d['tempat_tgl_lahir']."</td>
                <td>".$d['alamat']."</td>
                <td>".$d['nama_ibu_kandung']."</td>
                <td>".$d['no_hp']."</td>
                <td>".$d['npwp']."</td>
                <td>".$d['no_kontak_darurat']."</td>
                <td>".$d['hubungan_kontak']."</td>
                <td>".$d['golongan_darah']."</td>
                <td>".$d['bpjs_kesehatan']."</td>
                <td>".$d['bpjs_tk']."</td>
                <td>'".$d['no_rek']."</td> <td>".$d['nama_bank']."</td>
                <td>".$d['nama_rekening']."</td>
            </tr>";
        }
        ?>
    </tbody>
</table>