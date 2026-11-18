<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $nama           = trim($_POST['nama'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $password_input = $_POST['password'] ?? '';

    if ($nama === '' || $email === '' || $password_input === '') {
        echo "<script>alert('Semua kolom wajib diisi!'); window.location.href='signup.html';</script>";
        exit();
    }

    // Cek apakah email sudah terdaftar
    $cek = $pdo->prepare("SELECT 1 FROM users WHERE email = :email");
    $cek->execute([':email' => $email]);
    if ($cek->fetchColumn()) {
        echo "<script>alert('Error: Email sudah terdaftar!'); window.location.href='signup.html';</script>";
        exit();
    }

    // Password di-hash (BCRYPT)
    $password_hash = password_hash($password_input, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (nama, email, password_hash) VALUES (:nama, :email, :hash)");
        $stmt->execute([':nama' => $nama, ':email' => $email, ':hash' => $password_hash]);
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location.href='login.html';</script>";
    } catch (PDOException $e) {
        echo "<script>alert('Registrasi gagal.'); window.location.href='signup.html';</script>";
    }
} else {
    header("Location: signup.html");
    exit();
}
?>
