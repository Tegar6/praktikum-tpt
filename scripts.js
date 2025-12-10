// Fungsi untuk menyimpan laporan ke localStorage
function saveReportsToLocalStorage(reports) {
    localStorage.setItem('reports', JSON.stringify(reports));
}

// Fungsi untuk memuat laporan dari localStorage
function loadReportsFromLocalStorage() {
    const savedReports = localStorage.getItem('reports');
    return savedReports ? JSON.parse(savedReports) : [];
}

// Fungsi untuk menampilkan laporan ke tabel
function displayReports(reports) {
    const tableBody = document.getElementById('reportTableBody');
    tableBody.innerHTML = '';  // Kosongkan tabel sebelum menambah laporan

    reports.forEach(report => {
        const row = document.createElement('tr');
        row.setAttribute('data-id', report.id);
        row.innerHTML = `
            <td>${report.reporterName}</td>
            <td>${report.location}</td>
            <td>${report.description}</td>
            <td>${report.status}</td>
            <td><button class="btn view-details">Lihat Detail</button></td>
        `;
        tableBody.appendChild(row);
    });

    // Tambahkan event listener untuk tombol "Lihat Detail"
    document.querySelectorAll('.view-details').forEach(button => {
        button.addEventListener('click', function() {
            const row = button.closest('tr');
            const reportId = row.getAttribute('data-id');
            const report = reports.find(r => r.id == reportId);

            document.getElementById('reporterNameDetail').value = report.reporterName;
            document.getElementById('locationDetail').value = report.location;
            document.getElementById('descriptionDetail').value = report.description;
            document.getElementById('statusDetail').value = report.status;
            document.getElementById('dateDetail').value = new Date(report.date).toLocaleDateString('en-CA');

            document.getElementById('reportDetails').setAttribute('data-id', reportId);
            document.getElementById('reportDetails').style.display = 'block';
        });
    });
}

// Menambahkan laporan baru
document.getElementById('addReportBtn').addEventListener('click', function() {
    document.getElementById('addReportForm').style.display = 'block'; // Tampilkan form untuk tambah laporan
});

// Menangani pengiriman form laporan
document.getElementById('reportForm').addEventListener('submit', function(event) {
    event.preventDefault();
    
    const reporterName = document.getElementById('reporterName').value;
    const location = document.getElementById('location').value;
    const description = document.getElementById('description').value;
    const date = document.getElementById('date').value;

    const newReport = {
        id: new Date().getTime(),  // Menggunakan waktu saat ini sebagai ID unik
        reporterName,
        location,
        description,
        status: 'Belum',
        date
    };

    const reports = loadReportsFromLocalStorage();
    reports.push(newReport);

    saveReportsToLocalStorage(reports);
    displayReports(reports);

    // Reset form
    document.getElementById('reportForm').reset();
    document.getElementById('addReportForm').style.display = 'none';
});

// Update Status Laporan
document.getElementById('updateStatusBtn').addEventListener('click', function() {
    const reportId = document.getElementById('reportDetails').getAttribute('data-id');
    const reports = loadReportsFromLocalStorage();
    const report = reports.find(r => r.id == reportId);
    
    report.status = document.getElementById('statusDetail').value;
    
    saveReportsToLocalStorage(reports);
    displayReports(reports);
    
    alert('Status laporan telah diperbarui.');
    document.getElementById('reportDetails').style.display = 'none';
});

// Hapus Laporan
document.getElementById('deleteReportBtn').addEventListener('click', function() {
    const reportId = document.getElementById('reportDetails').getAttribute('data-id');
    let reports = loadReportsFromLocalStorage();
    reports = reports.filter(r => r.id != reportId);  // Hapus laporan yang sesuai dengan ID
    
    saveReportsToLocalStorage(reports);
    displayReports(reports);

    alert('Laporan telah dihapus.');
    document.getElementById('reportDetails').style.display = 'none';
});

// Unduh PDF
document.getElementById('downloadPDF').addEventListener('click', function() {
    const doc = new jsPDF();
    const reports = loadReportsFromLocalStorage();

    // Menambahkan judul dan kolom ke PDF
    doc.text('Laporan Kebersihan', 10, 10);
    
    const tableData = reports.map(report => [
        report.reporterName,
        report.location,
        report.description,
        report.status
    ]);

    // Menambahkan data tabel ke dalam PDF
    doc.autoTable({
        head: [['Nama Pelapor', 'Lokasi', 'Deskripsi', 'Status']],
        body: tableData
    });

    // Mengunduh PDF
    doc.save('laporan_kebersihan.pdf');
});

// Load data laporan saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    const reports = loadReportsFromLocalStorage();
    displayReports(reports);
});
