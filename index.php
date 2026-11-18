<?php
session_start();
include 'koneksi.php';
require_once 'prioritas.php';

// Cek apakah user sudah login sebagai Admin (Pak RT)
$isAdmin = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === TRUE;

// --- LOGIKA MENGHITUNG DASHBOARD ---
$totalLaporan = (int)$pdo->query("SELECT COUNT(*) FROM laporan")->fetchColumn();
$totalProses  = (int)$pdo->query("SELECT COUNT(*) FROM laporan WHERE status = 'Sedang'")->fetchColumn();
$totalSelesai = (int)$pdo->query("SELECT COUNT(*) FROM laporan WHERE status = 'Selesai'")->fetchColumn();

// --- FILTER TANGGAL (divalidasi) DAN DATA LAPORAN TERURUT PRIORITAS ---
$pola    = '/^\d{4}-\d{2}-\d{2}$/';
$mulai   = (isset($_GET['start_date']) && preg_match($pola, $_GET['start_date'])) ? $_GET['start_date'] : '';
$selesai = (isset($_GET['end_date'])   && preg_match($pola, $_GET['end_date']))   ? $_GET['end_date']   : '';
$daftar  = ambil_laporan_terurut($pdo, $mulai, $selesai);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Laporan Warga</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <?php if ($isAdmin): ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <?php endif; ?>
    <style>
        .level { display:inline-block; padding:3px 8px; border-radius:10px; font-size:12px; color:#fff; }
        .level-Darurat { background:#b00020; } .level-Tinggi { background:#e65100; }
        .level-Sedang { background:#f9a825; color:#333; } .level-Rendah { background:#2e7d32; }
    </style>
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
                        value="<?= e($mulai) ?>">
                </div>
                <div class="input-group">
                    <label>Sampai Tanggal :</label>
                    <input type="date" name="end_date" id="tgl_selesai"
                        value="<?= e($selesai) ?>">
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
                    <th style="width: 17%;">Nama Pelapor</th>
                    <th style="width: 17%;">Lokasi</th>
                    <th style="width: 27%;">Deskripsi</th>
                    <th style="width: 12%;">Tanggal</th>
                    <th style="width: 12%;">Prioritas</th>
                    <th style="width: 10%;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($daftar as $row) {
                    $tanggal = date('d/m/Y', strtotime($row['tanggal']));

                    // --- LOGIKA ICON STATUS ---
                    if ($row['status'] == 'Selesai') {
                        $statusIcon = '<div class="status-badge bg-green" title="Selesai"><i class="fa-solid fa-check"></i></div>';
                    } elseif ($row['status'] == 'Sedang') {
                        $statusIcon = '<div class="status-badge bg-orange" title="Sedang Proses"><i class="fa-solid fa-sync-alt"></i></div>';
                    } else {
                        $statusIcon = '<div class="status-badge bg-yellow" title="Laporan Masuk"><i class="fa-solid fa-file-lines"></i></div>';
                    }

                    echo "<tr>";
                    echo "<td class='text-center'>{$no}.</td>";
                    echo "<td>" . e($row['nama']) . "</td>";
                    echo "<td>" . e($row['lokasi']) . "</td>";
                    echo "<td>" . e($row['deskripsi']) . "</td>";
                    echo "<td class='text-center'>{$tanggal}</td>";

                    // --- KOLOM PRIORITAS ---
                    echo "<td class='text-center'>";
                    if ($row['status'] == 'Selesai') {
                        echo "-";
                    } else {
                        echo "<span class='level level-" . e($row['level']) . "'>" . e($row['level']) . "</span>";
                    }
                    echo "</td>";

                    // --- LOGIKA AKSES EDIT ---
                    echo "<td class='text-center'>";
                    if ($isAdmin) {
                        echo "<a href='tambah_laporan.php?edit=" . (int)$row['id'] . "' style='text-decoration:none;'>{$statusIcon}</a>";
                    } else {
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

        <?php if ($isAdmin): ?>
        <h3 style="margin-top:30px;">Peta Sebaran Laporan Aktif</h3>
        <div id="peta" style="height:380px; border:1px solid #ccc;"></div>
        <?php endif; ?>

    </div>

    <footer>
        &copy;2025 Komplek Pondok Indah
    </footer>

    <?php if ($isAdmin): ?>
    <script>
        var peta = L.map('peta').setView([-6.2655, 106.7830], 16);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'
        }).addTo(peta);

        <?php
        $titik = [];
        foreach ($daftar as $d) {
            if ($d['status'] !== 'Selesai' && $d['latitude'] !== null && $d['longitude'] !== null) {
                $titik[] = ['lat' => (float)$d['latitude'], 'lng' => (float)$d['longitude'],
                            'level' => $d['level'], 'ringkas' => e(mb_substr($d['deskripsi'], 0, 80))];
            }
        }
        ?>
        var data  = <?= json_encode($titik, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
        var warna = {Darurat: '#b00020', Tinggi: '#e65100', Sedang: '#f9a825', Rendah: '#2e7d32'};
        var titik = [];
        data.forEach(function (d) {
            L.circleMarker([d.lat, d.lng], {radius: 8, color: warna[d.level], fillOpacity: 0.8})
             .addTo(peta).bindPopup('<b>' + d.level + '</b><br>' + d.ringkas);
            titik.push([d.lat, d.lng]);
        });
        // Peta otomatis menyesuaikan agar seluruh penanda terlihat
        if (titik.length > 0) {
            peta.fitBounds(titik, {padding: [40, 40], maxZoom: 17});
        }
    </script>
    <?php endif; ?>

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