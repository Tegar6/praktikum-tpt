<?php
session_start();
include 'koneksi.php';

$email          = $_POST['email'] ?? '';
$password_input = $_POST['password'] ?? '';

$stmt = $pdo->prepare("SELECT id, nama, password_hash FROM users WHERE email = :email");
$stmt->execute([':email' => $email]);
$user = $stmt->fetch();

// Verifikasi password yang di-hash
if ($user && password_verify($password_input, $user['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['logged_in'] = TRUE;
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['nama'];
    header("Location: index.php");
    exit();
}

header("Location: login.html?error=invalid_credentials");
exit();
?>
