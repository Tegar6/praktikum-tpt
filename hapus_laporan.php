<?php
session_start();
include 'koneksi.php';

// 1. KEAMANAN: Cek apakah user sudah Login sebagai Admin?
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== TRUE) {
    echo "<script>alert('Akses Ditolak!'); window.location.href='index.php';</script>";
    exit();
}

// 2. PROSES HAPUS
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Opsional: Cek dulu apakah statusnya benar-benar 'Selesai' sebelum hapus (Double protect)
    $cek = mysqli_query($koneksi, "SELECT Status FROM laporan WHERE ID='$id'");
    $data = mysqli_fetch_assoc($cek);

    if ($data['Status'] == 'Selesai') {
        $query = "DELETE FROM laporan WHERE ID='$id'";
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Laporan berhasil dihapus!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus data!'); window.location.href='index.php';</script>";
        }
    } else {
        echo "<script>alert('Hanya laporan yang sudah SELESAI yang boleh dihapus!'); window.location.href='index.php';</script>";
    }
}
?>