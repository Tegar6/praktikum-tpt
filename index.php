<?php
// Wajib ada di setiap halaman yang membutuhkan sesi (termasuk halaman login/dashboard)
session_start(); 

// --- START PROTEKSI LOGIN ---
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== TRUE) {
    // Jika sesi 'logged_in' tidak ada atau nilainya FALSE, arahkan ke halaman login
    header("Location: login.html"); 
    exit(); // Penting untuk menghentikan eksekusi kode selanjutnya
}

// Opsional: Periksa apakah user memiliki peran yang benar jika sistem Anda menggunakan peran
// if ($_SESSION['user_role'] != 'admin') {
//     header("Location: unauthorized.php");
// //     exit();
// }
// --- END PROTEKSI LOGIN ---
?>

<?php
include 'koneksi.php';
require_once('fpdf/fpdf.php');


$start_date = $_GET['start_date'] ?? ''; 
$end_date = $_GET['end_date'] ?? $start_date; 
$status = $_GET['status'] ?? '';

// Menambahkan laporan baru
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['Nama']);
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['Deskripsi']);
    $tanggal = date('Y-m-d', strtotime($_POST['Tanggal']));
    $status = 'Belum'; // Status default

    // Query untuk memasukkan data laporan
    $query = "INSERT INTO laporan (Nama, Lokasi, Deskripsi, Tanggal, Status) 
              VALUES ('$nama', '$lokasi', '$deskripsi', '$tanggal', '$status')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Laporan berhasil ditambahkan!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan laporan!'); window.location.href='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pelaporan Kebersihan</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <!-- Daftar Laporan Kebersihan -->
        <section class="report-list">
            <h2>Daftar Laporan Kebersihan</h2>
            <button class="btn" id="addReportBtn">Tambah Laporan Baru</button>
            <table>
                <thead>
                    <tr>
                        <th>Nama Pelapor</th>
                        <th>Lokasi</th>
                        <th>Deskripsi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody id="reportTableBody">
                    <?php
                    $query = "SELECT * FROM laporan";
                    $result = mysqli_query($koneksi, $query);

                    while ($row = mysqli_fetch_assoc($result)) {
                        // Mengambil tanggal dari database
                        $tanggal = $row['Tanggal'];

                        // Membuat objek DateTime dari format 'YYYY-MM-DD'
                        $dateObj = DateTime::createFromFormat('Y-m-d', $tanggal);

                        // Memformat tanggal menjadi 'DD MM YYYY'
                        $formattedDate = $dateObj ? $dateObj->format('d m Y') : $tanggal; // Jika format salah, tampilkan tanggal asli

                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['Nama']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Lokasi']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Deskripsi']) . "</td>";
                        echo "<td>" . htmlspecialchars($formattedDate) . "</td>"; // Tampilkan tanggal yang sudah diformat
                        echo "<td>" . htmlspecialchars($row['Status']) . "</td>";
                        echo "<td><button class='btn detailBtn' data-id='" . $row['ID'] . "'>Lihat Detail</button></td>";
                        echo "</tr>";
                    }
                    ?>

                </tbody>
            </table>
        </section>

        <!-- Tambah Laporan -->
        <section class="add-report" id="addReportForm" style="display: none;">
            <h2>Tambah Laporan</h2>
            <form id="reportForm" method="POST" action="index.php">
                <label for="reporterName">Nama Pelapor</label>
                <input type="text" name="Nama" id="reporterName" required>

                <label for="location">Lokasi Kejadian</label>
                <input type="text" name="lokasi" id="location" required>

                <label for="description">Deskripsi Masalah</label>
                <textarea id="description" name="Deskripsi" required></textarea>

                <label for="date">Tanggal</label>
                <input type="date" name="Tanggal" id="date" required>

                <input type="text" name="status" value="Belum" hidden>

                <button type="submit" name="tambah" class="btn">Kirim Laporan</button>
            </form>
        </section>

        <!-- Detail Laporan -->
        <section class="report-details" id="reportDetails" style="display: none;">
            <h2>Detail Laporan</h2>
            <form id="detailsForm">
                <label for="reporterNameDetail">Nama Pelapor</label>
                <input type="text" id="reporterNameDetail" disabled>

                <label for="locationDetail">Lokasi Kejadian</label>
                <input type="text" id="locationDetail" disabled>

                <label for="descriptionDetail">Deskripsi Masalah</label>
                <textarea id="descriptionDetail" disabled></textarea>

                <label for="statusDetail">Status</label>
                <select id="statusDetail">
                    <option value="Belum">Belum</option>
                    <option value="Sedang">Sedang</option>
                    <option value="Selesai">Selesai</option>
                </select>

                <label for="dateDetail">Tanggal</label>
                <input type="date" id="dateDetail" disabled>

                <button type="button" class="btn" id="updateStatusBtn" data-id="">Update Status</button>
                <button type="button" class="btn" id="deleteReportBtn">Hapus Laporan</button>
            </form>
        </section>

        <!-- Laporan Rekap -->
        <section class="report-summary">
            <h2>Laporan Rekap</h2>
            <div class="filter-group">
                <label for="filterStartDate">Tanggal Awal</label>
                <input type="date" id="filterStartDate" class="filter-input">
            </div>

            <div class="filter-group">
                <label for="filterEndDate">Tanggal Akhir</label>
                <input type="date" id="filterEndDate" class="filter-input">
            </div>

            <div class="filter-group">
                <label for="filterStatus">Status</label>
                <select id="filterStatus" class="filter-input">
                    <option value="">Semua</option>
                    <option value="Belum">Belum</option>
                    <option value="Sedang">Sedang</option>
                    <option value="Selesai">Selesai</option>
                </select>
            </div>

            <form method="GET" action="modules/export_pdf.php" target="_blank" style="margin-top: 20px;">
                <input type="hidden" name="start_date" id="hidden_start_date">
                <input type="hidden" name="end_date" id="hidden_end_date">
                <input type="hidden" name="status" id="hidden_status">

                <button type="submit" class="btn btn-danger">
                    <i class="fa fa-file-pdf-o"></i> Unduh Rekap PDF
                </button>
            </form>
        </section>
    </div>

    <script src="script2.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const detailButtons = document.querySelectorAll('.detailBtn');

        detailButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                const reportId = this.getAttribute('data-id');
                console.log('ID yang dipilih:', reportId); // Debugging untuk memeriksa ID

                if (reportId) {
                    // Menggunakan fetch untuk mengambil data detail laporan dari server
                    fetch(`getReportDetails.php?id=${reportId}`)
                        .then(response => response.json()) // Mengambil data dalam format JSON
                        .then(data => {
                            if (data.error) {
                                alert(data
                                    .error); // Menampilkan pesan error jika tidak ada data
                            } else {
                                document.getElementById('reporterNameDetail').value = data
                                    .Nama;
                                document.getElementById('locationDetail').value = data
                                    .Lokasi;
                                document.getElementById('descriptionDetail').value = data
                                    .Deskripsi;
                                document.getElementById('statusDetail').value = data.Status;
                                document.getElementById('dateDetail').value = data.Tanggal;

                                // Menampilkan form detail setelah data dimuat
                                document.getElementById('reportDetails').style.display =
                                    'block';
                            }
                        })
                        .catch(error => console.error('Error fetching report details:',
                            error)); // Debugging untuk menangani error
                } else {
                    alert('ID laporan tidak ditemukan!');
                }
            });
        });

        // Event listener untuk tombol Update Status
        document.getElementById('updateStatusBtn').addEventListener('click', function() {
            const status = document.getElementById('statusDetail').value;
            const reportId = document.querySelector('.detailBtn').getAttribute('data-id');

        });

        // Event listener untuk tombol Hapus Laporan
        document.getElementById('deleteReportBtn').addEventListener('click', function() {
            const reportId = document.querySelector('.detailBtn').getAttribute('data-id');

            fetch(`deleteReport.php?id=${reportId}`, {
                    method: 'GET'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Laporan berhasil dihapus!');
                        location.reload();
                    } else {
                        alert('Gagal menghapus laporan!');
                    }
                })
                .catch(error => console.error('Error deleting report:', error));
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        // 1. Dapatkan elemen Form dan Input Filter
        const downloadForm = document.querySelector('form[action="modules/export_pdf.php"]');
        const filterStartDateInput = document.getElementById('filterStartDate'); // ID dari input Tanggal Awal
        const filterEndDateInput = document.getElementById('filterEndDate'); // ID dari input Tanggal Akhir
        const filterStatusSelect = document.getElementById('filterStatus');

        // 2. Dapatkan elemen Input Hidden (yang memiliki atribut name yang dikirim ke PHP)
        const hiddenStartDate = document.getElementById('hidden_start_date');
        const hiddenEndDate = document.getElementById('hidden_end_date');
        const hiddenStatus = document.getElementById('hidden_status');

        // 3. Tambahkan Event Listener pada saat form disubmit
        if (downloadForm) {
            downloadForm.addEventListener('submit', function(e) {
                // Salin nilai Tanggal Awal
                hiddenStartDate.value = filterStartDateInput.value;

                // Salin nilai Tanggal Akhir
                hiddenEndDate.value = filterEndDateInput.value;

                // Salin nilai Status
                hiddenStatus.value = filterStatusSelect.value;

                // Opsional: Cek di console apakah nilai sudah tersalin sebelum disubmit
                console.log('Start Date:', hiddenStartDate.value);
                console.log('End Date:', hiddenEndDate.value);
                console.log('Status:', hiddenStatus.value);

                // Form akan otomatis disubmit
            });
        } else {
            console.error("Formulir dengan action 'modules/export_pdf.php' tidak ditemukan.");
        }
    });
    </script>
    <a href="logout.php" class="btn logout-btn">Logout</a>
</body>

</html>