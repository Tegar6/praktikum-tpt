Portal Laporan Warga
Aplikasi berbasis web yang dirancang untuk mendigitalisasi dan mempermudah sistem pengaduan masyarakat di lingkungan RT/RW. Sistem ini mengusung transparansi pelaporan dengan memisahkan hak akses antara warga sebagai pelapor dan pengurus RT sebagai administrator.

🚀 Fitur Utama
Pelaporan Tanpa Autentikasi: Warga dapat langsung mengirimkan laporan (Nama, Lokasi, Deskripsi) dengan cepat tanpa perlu mendaftar atau login.

Role-Based Access Control (RBAC): Pemisahan hak akses di mana hanya Admin (Pak RT) yang memiliki wewenang untuk mengubah status laporan dan mengunduh rekapitulasi data.

Manajemen Status Real-Time: Laporan dilengkapi indikator status visual (Laporan Masuk, Sedang Diproses, Selesai) yang dapat diperbarui oleh Admin dan dipantau langsung oleh warga.

Export Laporan PDF Dinamis: Admin dapat menghasilkan dokumen PDF resmi (menggunakan library FPDF) yang difilter secara dinamis berdasarkan rentang tanggal dan status laporan.

Keamanan Penghapusan Data: Laporan hanya dapat dihapus secara permanen oleh Admin apabila status laporan tersebut sudah ditandai sebagai "Selesai", menjaga riwayat laporan yang masih berjalan.

🛠️ Teknologi yang Digunakan
Frontend: HTML5, CSS3, Vanilla JavaScript, FontAwesome (Ikon)

Backend: PHP (Native)

Database: MySQL

Library: FPDF (Untuk generate dokumen PDF)

⚙️ Panduan Instalasi
1. Persiapan Lingkungan Server:
  Pastikan Anda telah menginstal local server seperti XAMPP, WAMP, atau MAMP.

2. Clone / Unduh Repository:
  Unduh kode sumber ini dan letakkan di dalam direktori document root server Anda (contoh: C:\xampp\htdocs\DataLaporan).

3. Konfigurasi Database:

  Buka phpMyAdmin (http://localhost/phpmyadmin).

  Buat database baru (misalnya: db_laporan_warga).

  Buat tabel laporan dengan struktur kolom: ID (Primary Key, Auto Increment), Nama, Lokasi, Deskripsi, Tanggal, dan Status.

  (Opsional: Buat tabel admin jika menggunakan sistem login dengan database).

4. Sesuaikan Koneksi:
  Buka file koneksi.php dan sesuaikan kredensial database Anda:

  PHP
  $koneksi = mysqli_connect("localhost", "root", "", "db_laporan_warga");
  
5. Jalankan Aplikasi:
  Buka browser dan akses URL: `

📂 Struktur Direktori Utama
  /DataLaporan
│
├── fpdf/                   # Direktori library FPDF
├── modules/
│   └── export_pdf.php      # Logika pemrosesan dan filter cetak PDF
├── index.php               # Halaman utama (Dashboard & Tabel Data)
├── tambah_laporan.php      # Halaman form input pelaporan & update status
├── hapus_laporan.php       # Logika penghapusan data bersyarat
├── login.html              # Antarmuka login untuk Admin
├── logout.php              # Logika pemutusan sesi Admin
├── koneksi.php             # Konfigurasi koneksi database MySQL
└── styles.css              # File stylesheet utama
