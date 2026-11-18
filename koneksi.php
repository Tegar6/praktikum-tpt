<?php
// koneksi.php - Koneksi PHP ke PostgreSQL (Supabase) menggunakan PDO
date_default_timezone_set('Asia/Jakarta');

// Isi dengan data dari Supabase: tombol Connect > Session pooler (IPv4)
$DB_HOST = 'aws-1-ap-southeast-2.pooler.supabase.com';   
$DB_PORT = '5432';
$DB_NAME = 'postgres';
$DB_USER = 'postgres.vvsigcjqfilbmqvferct';               // ganti: postgres.[PROJECT-REF]
$DB_PASS = 'DataLaporan2002';                  // ganti; jangan unggah berkas ini ke repositori publik

try {
    $pdo = new PDO("pgsql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;sslmode=require", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $pdo->exec("SET TIME ZONE 'Asia/Jakarta'");
} catch (PDOException $e) {
    die('Koneksi ke basis data gagal.');
}