<?php
session_start();
include 'koneksi.php';

// Cek login
if($_SESSION['status'] != "login"){
    header("location:index.php");
}

// Ambil ID (no) yang akan dihapus
$id = $_GET['id'];

// Proses hapus
$query = mysqli_query($koneksi, "DELETE FROM karyawan WHERE no = '$id'");

if ($query) {
    header("location:tampil_karyawan.php?pesan=hapus_berhasil");
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}
?>