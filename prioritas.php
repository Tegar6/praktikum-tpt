<?php
// prioritas.php - Penentuan prioritas laporan: kata kunci darurat dan metode SAW
const KATA_KUNCI_DARURAT = ['kebakaran', 'terbakar', 'korban', 'kecelakaan', 'banjir',
                            'longsor', 'tersengat', 'kabel putus', 'ambruk', 'gas bocor'];
const BOBOT      = ['c1' => 0.50, 'c2' => 0.30, 'c3' => 0.20];
const SKALA_MAKS = 4;
const KATEGORI   = ['keselamatan' => 'Keselamatan dan Keamanan',
                    'kerusakan'   => 'Kerusakan Fasilitas Umum',
                    'kebersihan'  => 'Kebersihan dan Lingkungan',
                    'saran'       => 'Saran dan Administrasi'];
const TERDAMPAK  = [1 => '1 KK', 2 => '2 sampai 5 KK', 3 => '6 sampai 20 KK', 4 => 'Lebih dari 20 KK'];

function e($teks): string {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

function deteksi_darurat(string $teks): bool {
    $teks = mb_strtolower($teks, 'UTF-8');
    foreach (KATA_KUNCI_DARURAT as $kata) {
        if (mb_strpos($teks, $kata) !== false) {
            return true;
        }
    }
    return false;
}

function nilai_urgensi(string $kategori, bool $darurat): int {
    if ($darurat) {
        return 4;
    }
    $peta = ['keselamatan' => 4, 'kerusakan' => 3, 'kebersihan' => 2, 'saran' => 1];
    return $peta[$kategori] ?? 2;
}

function nilai_waktu_tunggu(DateTime $waktu_lapor, DateTime $sekarang): int {
    $jam = ($sekarang->getTimestamp() - $waktu_lapor->getTimestamp()) / 3600;
    if ($jam > 24) return 4;
    if ($jam > 12) return 3;
    if ($jam > 3)  return 2;
    return 1;
}

function hitung_saw(int $c1, int $c2, int $c3): float {
    return BOBOT['c1'] * ($c1 / SKALA_MAKS)
         + BOBOT['c2'] * ($c2 / SKALA_MAKS)
         + BOBOT['c3'] * ($c3 / SKALA_MAKS);
}

function tentukan_level(float $nilai, bool $darurat): string {
    if ($darurat)       return 'Darurat';
    if ($nilai >= 0.65) return 'Tinggi';
    if ($nilai >= 0.45) return 'Sedang';
    return 'Rendah';
}

// Daftar laporan: laporan aktif diurutkan (Darurat lebih dahulu, kemudian nilai SAW tertinggi),
// disusul laporan berstatus Selesai dari yang terbaru.
function ambil_laporan_terurut(PDO $pdo, string $mulai = '', string $selesai = ''): array {
    $sql = "SELECT id, nama, lokasi, deskripsi, tanggal, status, kategori, jumlah_terdampak,
                   urgensi, darurat, level_awal, latitude, longitude, waktu_lapor
            FROM laporan";
    if ($mulai !== '') {
        if ($selesai === '') {
            $selesai = $mulai;
        }
        $stmt = $pdo->prepare($sql . " WHERE tanggal BETWEEN :mulai AND :selesai");
        $stmt->execute([':mulai' => $mulai, ':selesai' => $selesai]);
    } else {
        $stmt = $pdo->query($sql);
    }
    $sekarang = new DateTime();
    $aktif    = [];
    $selesaiL = [];

    foreach ($stmt->fetchAll() as $b) {
        if ($b['status'] === 'Selesai') {
            $b['nilai'] = null;
            $b['level'] = $b['level_awal'];
            $selesaiL[] = $b;
            continue;
        }
        $waktu = new DateTime($b['waktu_lapor'] ?? ($b['tanggal'] . ' 00:00:00'));
        $c3    = nilai_waktu_tunggu($waktu, $sekarang);
        $b['nilai']  = hitung_saw((int)$b['urgensi'], (int)$b['jumlah_terdampak'], $c3);
        $b['level']  = tentukan_level($b['nilai'], (bool)$b['darurat']);
        $b['_waktu'] = $waktu->getTimestamp();
        $aktif[] = $b;
    }
    usort($aktif, function ($a, $b) {
        if ((int)$a['darurat'] !== (int)$b['darurat']) {
            return (int)$b['darurat'] <=> (int)$a['darurat'];
        }
        $selisih = $b['nilai'] <=> $a['nilai'];
        return $selisih !== 0 ? $selisih : $a['_waktu'] <=> $b['_waktu'];
    });
    usort($selesaiL, function ($a, $b) {
        return strcmp($b['tanggal'], $a['tanggal']);
    });
    return array_merge($aktif, $selesaiL);
}
