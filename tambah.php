<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <section class="add-report" id="addReportForm" style="display: none;">
            <h2>Tambah Laporan</h2>
            <form id="reportForm">
                <label for="reporterName">Nama Pelapor</label>
                <input type="text" id="reporterName" required>

                <label for="location">Lokasi Kejadian</label>
                <input type="text" id="location" required>

                <label for="description">Deskripsi Masalah</label>
                <textarea id="description" required></textarea>

                <label for="date">Tanggal</label>
                <input type="date" id="date" required>

                <button type="submit" class="btn">Kirim Laporan</button>
            </form>
        </section>
</body>
</html>