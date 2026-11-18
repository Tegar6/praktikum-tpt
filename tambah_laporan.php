<?php
session_start();
include 'koneksi.php';
require_once 'prioritas.php';

// Cek apakah user adalah Admin (Pak RT)
$isAdmin = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === TRUE;

function kembali($pesan) {
    echo "<script>alert('" . $pesan . "'); window.location.href='index.php';</script>";
    exit();
}

// --- MODE EDIT: hanya Admin ---
$editData = null;
if (isset($_GET['edit'])) {
    if (!$isAdmin) {
        kembali('Akses Ditolak! Hanya Pak RT yang bisa mengubah status.');
    }
    $stmt = $pdo->prepare("SELECT * FROM laporan WHERE id = :id");
    $stmt->execute([':id' => (int)$_GET['edit']]);
    $editData = $stmt->fetch();
    if (!$editData) {
        kembali('Laporan tidak ditemukan.');
    }
}

// --- PROSES SIMPAN ---
if (isset($_POST['simpan'])) {
    $nama      = trim($_POST['Nama'] ?? '');
    $lokasi    = trim($_POST['lokasi'] ?? '');
    $deskripsi = trim($_POST['Deskripsi'] ?? '');
    $idLaporan = (int)($_POST['id_laporan'] ?? 0);

    if ($nama === '' || $lokasi === '' || $deskripsi === '') {
        kembali('Data laporan tidak lengkap!');
    }

    try {
        if ($idLaporan > 0) {
            // UPDATE (hanya Admin): status dan pencatatan waktu tanggapan/selesai
            if (!$isAdmin) {
                die('Anda tidak memiliki izin untuk mengedit data.');
            }
            $status = $_POST['Status'] ?? '';
            if (!in_array($status, ['Belum', 'Sedang', 'Selesai'], true)) {
                die('Status tidak valid.');
            }
            $stmt = $pdo->prepare("SELECT waktu_tanggapan, waktu_selesai FROM laporan WHERE id = :id");
            $stmt->execute([':id' => $idLaporan]);
            $lama = $stmt->fetch();
            if (!$lama) {
                kembali('Laporan tidak ditemukan.');
            }
            $sekarang = date('Y-m-d H:i:s');
            // Waktu tanggapan = saat status pertama kali berubah dari Belum
            $wt = $lama['waktu_tanggapan'] ?? ($status !== 'Belum' ? $sekarang : null);
            $ws = $status === 'Selesai' ? ($lama['waktu_selesai'] ?? $sekarang) : null;

            $stmt = $pdo->prepare(
                "UPDATE laporan SET nama = :nama, lokasi = :lokasi, deskripsi = :deskripsi, status = :status,
                        waktu_tanggapan = :wt, waktu_selesai = :ws WHERE id = :id"
            );
            $stmt->execute([':nama' => $nama, ':lokasi' => $lokasi, ':deskripsi' => $deskripsi,
                            ':status' => $status, ':wt' => $wt, ':ws' => $ws, ':id' => $idLaporan]);
        } else {
            // TAMBAH LAPORAN BARU (Warga / Admin): status selalu 'Belum'
            $kategori  = $_POST['kategori'] ?? '';
            $terdampak = (int)($_POST['jumlah_terdampak'] ?? 1);
            if (!array_key_exists($kategori, KATEGORI) || $terdampak < 1 || $terdampak > 4) {
                kembali('Kategori atau jumlah warga terdampak tidak valid!');
            }
            $latitude  = ($_POST['latitude']  ?? '') !== '' ? (float)$_POST['latitude']  : null;
            $longitude = ($_POST['longitude'] ?? '') !== '' ? (float)$_POST['longitude'] : null;

            // Penentuan prioritas awal (laporan baru: C3 = 1)
            $darurat = deteksi_darurat($deskripsi . ' ' . $lokasi) || $kategori === 'keselamatan';
            $urgensi = nilai_urgensi($kategori, $darurat);
            $level   = tentukan_level(hitung_saw($urgensi, $terdampak, 1), $darurat);

            $stmt = $pdo->prepare(
                "INSERT INTO laporan (nama, lokasi, deskripsi, tanggal, status, kategori, jumlah_terdampak,
                                      urgensi, darurat, level_awal, latitude, longitude, waktu_lapor)
                 VALUES (:nama, :lokasi, :deskripsi, :tanggal, 'Belum', :kategori, :terdampak,
                         :urgensi, :darurat, :level, :lat, :lng, :waktu)"
            );
            $stmt->execute([':nama' => $nama, ':lokasi' => $lokasi, ':deskripsi' => $deskripsi,
                            ':tanggal' => date('Y-m-d'), ':kategori' => $kategori, ':terdampak' => $terdampak,
                            ':urgensi' => $urgensi, ':darurat' => $darurat ? 'true' : 'false',
                            ':level' => $level, ':lat' => $latitude, ':lng' => $longitude,
                            ':waktu' => date('Y-m-d H:i:s')]);
        }
        kembali('Data berhasil disimpan!');
    } catch (PDOException $e) {
        echo "<script>alert('Gagal menyimpan data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Laporan Warga</title>
    <link rel="stylesheet" href="TambahLaporan.css">
    <?php if (!$editData): ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <?php endif; ?>
</head>

<body>

    <header class="top-header">
        <div class="header-container">
            <h2>Portal Laporan Warga</h2>
        </div>
    </header>

    <div class="main-wrapper">
        <div class="form-card">
            <div class="form-title">
                <h3><?= $editData ? 'UPDATE STATUS LAPORAN (ADMIN)' : 'LAPORAN BARU' ?></h3>
                <div class="title-line"></div>
            </div>

            <form method="POST" action="">
                <input type="hidden" name="id_laporan" value="<?= e($editData['id'] ?? '') ?>">

                <div class="form-group">
                    <label>Nama Lengkap <span class="star">*</span></label>
                    <input type="text" name="Nama" required value="<?= e($editData['nama'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Lokasi Kejadian <span class="star">*</span></label>
                    <input type="text" name="lokasi" required value="<?= e($editData['lokasi'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Deskripsi Masalah <span class="star">*</span></label>
                    <textarea name="Deskripsi" rows="5" placeholder="Isi deskripsi masalah..."
                        required><?= e($editData['deskripsi'] ?? '') ?></textarea>
                </div>

                <?php if (!$editData): ?>
                <div class="form-group">
                    <label>Kategori Laporan <span class="star">*</span></label>
                    <select name="kategori" required style="width:100%; padding:10px;">
                        <?php foreach (KATEGORI as $kode => $nama_kat): ?>
                        <option value="<?= e($kode) ?>"><?= e($nama_kat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jumlah Warga Terdampak <span class="star">*</span></label>
                    <select name="jumlah_terdampak" required style="width:100%; padding:10px;">
                        <?php foreach (TERDAMPAK as $nilai => $teks): ?>
                        <option value="<?= $nilai ?>"><?= e($teks) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Titik Lokasi pada Peta (opsional)</label>
                    <div id="peta" style="height:300px; border:1px solid #ccc;"></div>
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">
                    <button type="button" id="btn-lokasi" style="margin-top:8px;">Gunakan Lokasi Saya</button>
                </div>
                <?php endif; ?>

                <?php if ($isAdmin && $editData): ?>
                <div class="form-group"
                    style="background-color: #f9f9f9; padding: 15px; border: 1px dashed #ccc; margin-top: 20px; border-radius: 4px;">
                    <label style="font-weight:bold; color: #558b2f;">Ubah Status Laporan <span
                            class="star">*</span></label>
                    <select name="Status" style="width:100%; padding:10px;">
                        <option value="Belum" <?= ($editData['status'] == 'Belum') ? 'selected' : '' ?>>Laporan Masuk
                            (Belum)</option>
                        <option value="Sedang" <?= ($editData['status'] == 'Sedang') ? 'selected' : '' ?>>Sedang Di
                            Proses</option>
                        <option value="Selesai" <?= ($editData['status'] == 'Selesai') ? 'selected' : '' ?>>Selesai
                            Dikerjakan</option>
                    </select>
                </div>
                <?php endif; ?>

                <div class="form-footer">
                    <div class="address-note">
                        Komplek Pondok Indah Townhouse 1<br>
                        Jln Deplu raya Jakarta Selatan<br>
                        Provinsi DKI Jakarta
                    </div>

                    <div class="btn-group">
                        <button type="submit" name="simpan" class="btn-create">
                            <?= $editData ? 'Update' : 'Create' ?>
                        </button>
                        <a href="index.php" class="btn-cancel">Cancel</a>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <footer>
        &copy; 2025 Komplek Pondok Indah
    </footer>

    <?php if (!$editData): ?>
    <script>
        // Titik awal peta: sesuaikan dengan koordinat lingkungan
        var peta = L.map('peta').setView([-6.2655, 106.7830], 16);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'
        }).addTo(peta);

        var penanda = null;
        function isiKoordinat(lat, lng) {
            document.getElementById('latitude').value  = lat.toFixed(7);
            document.getElementById('longitude').value = lng.toFixed(7);
        }
        function setTitik(lat, lng) {
            if (penanda) {
                penanda.setLatLng([lat, lng]);
            } else {
                penanda = L.marker([lat, lng], {draggable: true}).addTo(peta);
                penanda.on('dragend', function (ev) {
                    var p = ev.target.getLatLng();
                    isiKoordinat(p.lat, p.lng);
                });
            }
            isiKoordinat(lat, lng);
        }
        peta.on('click', function (ev) { setTitik(ev.latlng.lat, ev.latlng.lng); });

        document.getElementById('btn-lokasi').addEventListener('click', function () {
            if (!navigator.geolocation) {
                alert('Peramban tidak mendukung geolokasi.');
                return;
            }
            navigator.geolocation.getCurrentPosition(function (pos) {
                setTitik(pos.coords.latitude, pos.coords.longitude);
                peta.setView([pos.coords.latitude, pos.coords.longitude], 17);
            }, function () {
                alert('Lokasi tidak dapat diakses. Titik dapat dipilih secara manual pada peta.');
            });
        });
    </script>
    <?php endif; ?>

</body>

</html>
