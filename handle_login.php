<?php
session_start();

// 1. Koneksi Database (Ganti dengan file koneksi Anda jika berbeda)
$koneksi = new mysqli('localhost', 'root', '', 'datalaporan'); // Ganti detail koneksi Anda
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// 2. Ambil Data POST dari Form Login
$email = $_POST['email']; 
$password_input = $_POST['password'];

// 3. Query dan Verifikasi Password (Sangat direkomendasikan menggunakan Prepared Statements)
$stmt = $koneksi->prepare("SELECT id, nama, password_hash FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    // VERIFIKASI HASHED PASSWORD
    if (password_verify($password_input, $user['password_hash'])) {
        
        // LOGIN BERHASIL: Buat Sesi
        $_SESSION['logged_in'] = TRUE;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nama'];

        // REDIRECT KE DASHBOARD (index.php)
        header("Location: index.php"); 
        exit();
    } else {
        // Password salah
        header("Location: login.html?error=invalid_credentials");
        exit();
    }
} else {
    // Email tidak ditemukan
    header("Location: login.html?error=invalid_credentials");
    exit();
}

$stmt->close();
$koneksi->close();
?>