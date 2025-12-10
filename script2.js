document.getElementById('addReportBtn').addEventListener('click', function() {
    document.getElementById('addReportForm').style.display = 'block'; // Tampilkan form untuk tambah laporan
});

document.addEventListener('DOMContentLoaded', function () {
    // Menangani klik pada tombol "Lihat Detail"
    const detailButtons = document.querySelectorAll('.detailBtn');
    
    detailButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            const reportId = this.getAttribute('data-id');
            console.log('ID Laporan yang dipilih:', reportId);  // Debugging untuk memeriksa ID
            
            if (reportId) {
                // Menggunakan fetch untuk mengambil data detail laporan dari server
                fetch(`getReportDetails.php?id=${reportId}`)
                    .then(response => response.json()) // Mengambil data dalam format JSON
                    .then(data => {
                        if (data.error) {
                            alert(data.error); // Menampilkan pesan error jika tidak ada data
                        } else {
                            document.getElementById('reporterNameDetail').value = data.Nama;
                            document.getElementById('locationDetail').value = data.Lokasi;
                            document.getElementById('descriptionDetail').value = data.Deskripsi;
                            document.getElementById('statusDetail').value = data.Status;
                            document.getElementById('dateDetail').value = data.Tanggal;

                            // Menyimpan ID untuk update
                            document.getElementById('updateStatusBtn').setAttribute('data-id', reportId);

                            // Menampilkan form detail setelah data dimuat
                            document.getElementById('reportDetails').style.display = 'block';
                        }
                    })
                    .catch(error => console.error('Error fetching report details:', error));
            } else {
                alert('ID laporan tidak ditemukan!');
            }
        });
    });

    // Event listener untuk tombol Update Status
    document.getElementById('updateStatusBtn').addEventListener('click', function() {
        // Ambil status yang dipilih dan ID yang benar
        const status = document.getElementById('statusDetail').value;
        const reportId = this.getAttribute('data-id');  // ID yang benar dari tombol Update

        console.log('ID yang digunakan untuk update:', reportId);  // Debugging untuk memeriksa ID yang digunakan

        if (reportId) {
            fetch(`updateReportStatus.php?id=${reportId}&status=${status}`, { method: 'GET' })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Status berhasil diperbarui!');
                        location.reload();  // Reload halaman untuk memperbarui data
                    } else {
                        alert('Gagal memperbarui status!');
                    }
                })
                .catch(error => console.error('Error updating status:', error));
        } else {
            alert('ID laporan tidak ditemukan untuk update!');
        }
    });
});
