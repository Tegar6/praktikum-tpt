<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login sebagai Admin (Pak RT)
$isAdmin = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === TRUE;

// --- LOGIKA MENGHITUNG DASHBOARD ---
$queryTotal = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM laporan");
$dataTotal = mysqli_fetch_assoc($queryTotal);
$totalLaporan = $dataTotal['total'];

$queryProses = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM laporan WHERE Status='Sedang'");
$dataProses = mysqli_fetch_assoc($queryProses);
$totalProses = $dataProses['total'];

$querySelesai = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM laporan WHERE Status='Selesai'");
$dataSelesai = mysqli_fetch_assoc($querySelesai);
$totalSelesai = $dataSelesai['total'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Laporan Warga</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <header class="top-bar">
        <div class="header-content">
            <h2>Portal Laporan Warga</h2>

            <?php if ($isAdmin): ?>
            <a href="logout.php" class="btn-login" style="background:#ffcdd2; color:#c62828;">
                <i class="fa fa-sign-out-alt"></i> Logout Pak RT
            </a>
            <?php else: ?>
            <a href="login.html" class="btn-login">
                <i class="fa fa-user"></i> Login Pak RT
            </a>
            <?php endif; ?>
        </div>
    </header>

    <div class="container">

        <div class="dashboard-cards">
            <a href="tambah_laporan.php" class="card card-blue">
                <span class="btn-text">Buat Laporan Baru</span>
                <i class="fa fa-plus-circle icon-action"></i>
            </a>

            <div class="card card-yellow">
                <div class="card-left">
                    <div class="card-title">Laporan Masuk</div>
                    <span class="count"><?= $totalLaporan ?></span>
                </div>
                <i class="fa fa-file-alt icon-right"></i>
            </div>

            <div class="card card-orange">
                <div class="card-left">
                    <div class="card-title">Laporan di Proses</div>
                    <span class="count"><?= $totalProses ?></span>
                </div>
                <i class="fa fa-sync-alt icon-right"></i>
            </div>

            <div class="card card-green">
                <div class="card-left">
                    <div class="card-title">Laporan Selesai</div>
                    <span class="count"><?= $totalSelesai ?></span>
                </div>
                <i class="fa fa-check-circle icon-right"></i>
            </div>
        </div>

        <div class="filter-bar">
            <span class="filter-title">Filter Laporan</span>
            <form method="GET" action="" class="filter-form">
                <div class="input-group">
                    <label>Mulai Tanggal :</label>
                    <input type="date" name="start_date" id="tgl_mulai"
                        value="<?= isset($_GET['start_date']) ? $_GET['start_date'] : '' ?>">
                </div>
                <div class="input-group">
                    <label>Sampai Tanggal :</label>
                    <input type="date" name="end_date" id="tgl_selesai"
                        value="<?= isset($_GET['end_date']) ? $_GET['end_date'] : '' ?>">
                </div>
                <div class="input-group">
                    <label>Status Laporan :</label>
                    <select id="filter_status" style="padding: 7px; border-radius: 3px; border: none; color: #555;">
                        <option value="">-- Semua Status --</option>
                        <option value="Belum">Laporan Masuk (Belum)</option>
                        <option value="Sedang">Sedang Diproses</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 20%;">Nama Pelapor</th>
                    <th style="width: 20%;">Lokasi</th>
                    <th style="width: 30%;">Deskripsi</th>
                    <th style="width: 15%;">Tanggal</th>
                    <th style="width: 10%;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Filter Logic (PHP) - Tetap jalan untuk semua
                $filterQuery = "";
                if(isset($_GET['start_date']) && isset($_GET['end_date']) && $_GET['start_date'] != ''){
                    $start = $_GET['start_date'];
                    $end = $_GET['end_date'];
                    $filterQuery = "WHERE Tanggal BETWEEN '$start' AND '$end'";
                }

                $query = "SELECT * FROM laporan $filterQuery ORDER BY Tanggal DESC";
                $result = mysqli_query($koneksi, $query);
                $no = 1;

                while ($row = mysqli_fetch_assoc($result)) {
                    $tanggal = date('d/m/Y', strtotime($row['Tanggal']));
                    
                    // --- LOGIKA ICON STATUS ---
                    $statusIcon = '';
                    if ($row['Status'] == 'Selesai') {
                        $statusIcon = '<div class="status-badge bg-green" title="Selesai"><i class="fa-solid fa-check"></i></div>';
                    } elseif ($row['Status'] == 'Sedang') {
                        $statusIcon = '<div class="status-badge bg-orange" title="Sedang Proses"><i class="fa-solid fa-sync-alt"></i></div>';
                    } else {
                        $statusIcon = '<div class="status-badge bg-yellow" title="Laporan Masuk"><i class="fa-solid fa-file-lines"></i></div>';
                    }

                    echo "<tr>";
                    echo "<td class='text-center'>{$no}.</td>";
                    echo "<td>" . htmlspecialchars($row['Nama']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Lokasi']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Deskripsi']) . "</td>";
                    echo "<td class='text-center'>{$tanggal}</td>";
                    
                    // --- LOGIKA AKSES EDIT ---
                    echo "<td class='text-center'>";
                    if ($isAdmin) {
                        // Jika ADMIN: Bisa diklik untuk edit
                        echo "<a href='tambah_laporan.php?edit=" . $row['ID'] . "' style='text-decoration:none;'>{$statusIcon}</a>";
                    } else {
                        // Jika WARGA: Hanya gambar icon (tidak bisa diklik)
                        echo $statusIcon;
                    }
                    echo "</td>";
                    
                    echo "</tr>";
                    $no++;
                }
                ?>
            </tbody>
        </table>

        <div class="action-area">
            <div class="address-note">
                Komplek Pondok Indah Townhouse 1<br>
                Jln Deplu raya Jakarta Selatan<br>
                Provinsi DKI Jakarta
            </div>

            <?php if ($isAdmin): ?>
            <button type="button" onclick="downloadPDF()" class="btn-download">Download PDF</button>
            <?php endif; ?>

        </div>

    </div>

    <footer>
        &copy;2025 Komplek Pondok Indah
    </footer>

    <script>
    function downloadPDF() {
        var tglAwal = document.getElementById('tgl_mulai').value;
        var tglAkhir = document.getElementById('tgl_selesai').value;
        var statusLaporan = document.getElementById('filter_status').value;
        var url = "modules/export_pdf.php?start_date=" + tglAwal + "&end_date=" + tglAkhir + "&status=" + statusLaporan;
        window.open(url, '_blank');
    }
    </script>

</body>

</html>