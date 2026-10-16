<?php
session_start();
include 'koneksi.php';

// Cek apakah user adalah Admin
$isAdmin = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === TRUE;

// --- KEAMANAN 1: CEK MODE EDIT ---
// Jika ada request 'edit', TAPI bukan admin, tendang keluar!
if (isset($_GET['edit']) && !$isAdmin) {
    echo "<script>alert('Akses Ditolak! Hanya Pak RT yang bisa mengubah status.'); window.location.href='index.php';</script>";
    exit();
}

// 1. CEK MODE: Apakah sedang Edit atau Tambah Baru?
$editData = null;
if (isset($_GET['edit']) && $isAdmin) { // Hanya Admin yang bisa ambil data edit
    $id = $_GET['edit'];
    $result = mysqli_query($koneksi, "SELECT * FROM laporan WHERE ID='$id'");
    $editData = mysqli_fetch_assoc($result);
}

// 2. PROSES SIMPAN
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['Nama']);
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['Deskripsi']);
    
    // Default Tanggal & Status
    $tanggal = $editData ? $editData['Tanggal'] : date('Y-m-d');
    $status = $_POST['Status'] ?? 'Belum';

    // KEAMANAN 2: Pastikan Update hanya dilakukan Admin
    if (!empty($_POST['id_laporan'])) {
        if(!$isAdmin) {
            die("Anda tidak memiliki izin untuk mengedit data.");
        }
        // UPDATE DATA (ADMIN)
        $id = $_POST['id_laporan'];
        $query = "UPDATE laporan SET Nama='$nama', Lokasi='$lokasi', Deskripsi='$deskripsi', Status='$status' WHERE ID='$id'";
    } else {
        // TAMBAH DATA BARU (WARGA / ADMIN)
        $query = "INSERT INTO laporan (Nama, Lokasi, Deskripsi, Tanggal, Status) VALUES ('$nama', '$lokasi', '$deskripsi', '$tanggal', '$status')";
    }
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil disimpan!'); window.location.href='index.php';</script>";
    } else {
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
                <input type="hidden" name="id_laporan" value="<?= $editData['ID'] ?? '' ?>">

                <div class="form-group">
                    <label>Nama Lengkap <span class="star">*</span></label>
                    <input type="text" name="Nama" required value="<?= $editData['Nama'] ?? '' ?>">
                </div>

                <div class="form-group">
                    <label>Lokasi Kejadian <span class="star">*</span></label>
                    <input type="text" name="lokasi" required value="<?= $editData['Lokasi'] ?? '' ?>">
                </div>

                <div class="form-group">
                    <label>Deskripsi Masalah <span class="star">*</span></label>
                    <textarea name="Deskripsi" rows="5" placeholder="Isi deskripsi masalah..."
                        required><?= $editData['Deskripsi'] ?? '' ?></textarea>
                </div>

                <?php if ($isAdmin && $editData): ?>
                <div class="form-group"
                    style="background-color: #f9f9f9; padding: 15px; border: 1px dashed #ccc; margin-top: 20px; border-radius: 4px;">
                    <label style="font-weight:bold; color: #558b2f;">Ubah Status Laporan <span
                            class="star">*</span></label>
                    <select name="Status" style="width:100%; padding:10px;">
                        <option value="Belum" <?= ($editData['Status'] == 'Belum') ? 'selected' : '' ?>>Laporan Masuk
                            (Belum)</option>
                        <option value="Sedang" <?= ($editData['Status'] == 'Sedang') ? 'selected' : '' ?>>Sedang Di
                            Proses</option>
                        <option value="Selesai" <?= ($editData['Status'] == 'Selesai') ? 'selected' : '' ?>>Selesai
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

</body>

</html>