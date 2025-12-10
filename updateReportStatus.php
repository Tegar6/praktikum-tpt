<?php
include 'koneksi.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];
    
    // Menghindari SQL Injection
    $id = mysqli_real_escape_string($koneksi, $id);
    $status = mysqli_real_escape_string($koneksi, $status);
    
    // Query untuk memperbarui status laporan
    $query = "UPDATE laporan SET Status = '$status' WHERE ID = '$id'";
    if (mysqli_query($koneksi, $query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($koneksi)]);
    }
}
?>