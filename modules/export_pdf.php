<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== TRUE) {
    http_response_code(403);
    exit('Akses ditolak.');
}

// ====================================================================
// 1. INISIALISASI DAN KONFIGURASI
// ====================================================================

// --- A. Panggil Library FPDF ---
// Pastikan path ke fpdf.php sudah benar.
require_once('../fpdf/fpdf.php'); 

// --- B. Koneksi Database ---
// File ini harus mendefinisikan variabel koneksi database Anda, misalnya $koneksi.
include('../koneksi.php');   // mendefinisikan $pdo 

// --- C. Ambil Parameter Filter dari URL (GET) ---
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? ''; 
$status = $_GET['status'] ?? ''; 

// Variabel untuk tampilan header PDF
$status_label = ($status == '') ? 'Semua' : $status;
$valid_start = !empty($start_date);
$valid_end = !empty($end_date);


// ====================================================================
// 2. PEMROSESAN DATA (QUERY DATABASE)
// ====================================================================

// Query: id, nama, lokasi, deskripsi, tanggal, status
$sql = "SELECT id, nama, lokasi, deskripsi, tanggal, status
        FROM laporan
        WHERE 1=1";
$params = [];

// 1. Filter Status
if (!empty($status)) {
    $sql .= " AND status = :status";
    $params[':status'] = $status;
}

// 2. Filter Tanggal
if ($valid_start && $valid_end) {
    $sql .= " AND tanggal BETWEEN :mulai AND :selesai";
    $params[':mulai'] = $start_date;
    $params[':selesai'] = $end_date;
} else if ($valid_start) {
    $sql .= " AND tanggal = :mulai";
    $params[':mulai'] = $start_date;
} else if ($valid_end) {
    $sql .= " AND tanggal = :selesai";
    $params[':selesai'] = $end_date;
}

$sql .= " ORDER BY tanggal DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $data_laporan = $stmt->fetchAll();
} catch (PDOException $ex) {
    $data_laporan = [];
}

// ====================================================================
// 3. PEMBUATAN DOKUMEN FPDF
// ====================================================================

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();

// --- Header Dokumen (Judul, Periode Filter) ---
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'LAPORAN REKAP KEBERSIHAN', 0, 1, 'C');
$pdf->Ln(2);

$pdf->SetFont('Arial', '', 10);

// Logika tampilan Periode
if ($valid_start && $valid_end) {
    $periode_display = "Periode: " . $start_date . " s/d " . $end_date;
} else if ($valid_start && !$valid_end) {
    $periode_display = "Periode: " . $start_date . " (Tanggal Awal)";
} else if (!$valid_start && $valid_end) {
    $periode_display = "Periode: " . $end_date . " (Tanggal Akhir)";
} else {
    $periode_display = "Periode: Semua";
}

$pdf->Cell(0, 5, $periode_display, 0, 1, 'C');
$pdf->Cell(0, 5, 'Status Filter: ' . $status_label, 0, 1, 'C');
$pdf->Ln(5);

// --- Header Tabel ---
$pdf->SetFillColor(200, 220, 255); 
$pdf->SetFont('Arial', 'B', 10);

$lebar_kolom = [10, 25, 30, 65, 35, 25]; // Total 190 mm

$pdf->Cell($lebar_kolom[0], 7, 'ID', 1, 0, 'C', true);
$pdf->Cell($lebar_kolom[1], 7, 'Nama', 1, 0, 'C', true);
$pdf->Cell($lebar_kolom[2], 7, 'Lokasi', 1, 0, 'C', true);
$pdf->Cell($lebar_kolom[3], 7, 'Deskripsi', 1, 0, 'C', true);
$pdf->Cell($lebar_kolom[4], 7, 'Tanggal', 1, 0, 'C', true);
$pdf->Cell($lebar_kolom[5], 7, 'Status', 1, 1, 'C', true); 

// --- Isi Tabel (Loop Data) ---
$pdf->SetFont('Arial', '', 10);

if (!empty($data_laporan)) {
    foreach ($data_laporan as $row) {
        $pdf->Cell($lebar_kolom[0], 6, $row['id'], 1, 0, 'C');
        $pdf->Cell($lebar_kolom[1], 6, $row['nama'], 1, 0); 
        $pdf->Cell($lebar_kolom[2], 6, $row['lokasi'], 1, 0); 
        
        $deskripsi_display = substr($row['deskripsi'], 0, 40) . (strlen($row['deskripsi']) > 40 ? '...' : '');
        $pdf->Cell($lebar_kolom[3], 6, $deskripsi_display, 1, 0); 
        
        $pdf->Cell($lebar_kolom[4], 6, $row['tanggal'], 1, 0, 'C');
        $pdf->Cell($lebar_kolom[5], 6, $row['status'], 1, 1, 'C'); 
    }
} else {
    // Tampilkan pesan jika tidak ada data
    $pdf->Cell(array_sum($lebar_kolom), 8, 'Tidak ada data laporan yang ditemukan.', 1, 1, 'C');
}


// ====================================================================
// 4. OUTPUT AKHIR (DOWNLOAD)
// ====================================================================

$filename = "Rekap_Laporan_" . date('Ymd_His') . ".pdf";
$pdf->Output('D', $filename); 


?>