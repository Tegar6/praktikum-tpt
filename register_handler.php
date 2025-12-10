<?php
// Pastikan file koneksi Anda (misalnya koneksi.php) sudah di-include
include 'koneksi.php'; 

// Cek apakah tombol 'register' telah ditekan
if (isset($_POST['register'])) {
    
    // 1. Ambil dan Bersihkan Data Input
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password_input = $_POST['password']; // Password plain text dari user

    // 2. Cek apakah email sudah terdaftar
    $check_query = "SELECT id FROM users WHERE email = '$email'";
    $check_result = mysqli_query($koneksi, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('Error: Email sudah terdaftar!'); window.location.href='signup.html';</script>";
        exit();
    }

    // 3. HASH PASSWORD (Wajib untuk Keamanan!)
    // Gunakan BCRYPT, ini standar terbaik saat ini.
    $password_hash = password_hash($password_input, PASSWORD_DEFAULT);

    // 4. Query untuk Memasukkan Data Pengguna Baru
    $insert_query = "INSERT INTO users (nama, email, password_hash) 
                     VALUES ('$nama', '$email', '$password_hash')";
    
    if (mysqli_query($koneksi, $insert_query)) {
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location.href='login.html';</script>";
    } else {
        echo "<script>alert('Registrasi gagal: " . mysqli_error($koneksi) . "'); window.location.href='signup.html';</script>";
    }
} else {
    // Jika diakses tanpa submit form
    header("Location: signup.html");
    exit();
}
?>