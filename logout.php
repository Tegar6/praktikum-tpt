<?php
session_start();
session_destroy(); // Menghancurkan semua sesi
header("Location: login.html"); // Mengarahkan kembali ke halaman login
exit;
?>