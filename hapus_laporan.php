<?php
session_start();
include 'koneksi.php';

// 1. KEAMANAN: hanya Admin yang sudah login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== TRUE) {
    echo "<script>alert('Akses Ditolak!'); window.location.href='index.php';</script>";
    exit();
}

// 2. PROSES HAPUS: hanya laporan berstatus 'Selesai'
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM laporan WHERE id = :id AND status = 'Selesai'");
    $stmt->execute([':id' => (int)$_GET['id']]);

    if ($stmt->rowCount() === 1) {
        echo "<script>alert('Laporan berhasil dihapus!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Hanya laporan yang sudah SELESAI yang boleh dihapus!'); window.location.href='index.php';</script>";
    }
}
?>
