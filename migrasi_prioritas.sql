-- migrasi_prioritas.sql - Penambahan kolom pada tabel laporan (database: datalaporan)
-- Jalankan sekali melalui phpMyAdmin (tab SQL). Cadangkan database terlebih dahulu.
ALTER TABLE laporan
  ADD COLUMN kategori VARCHAR(30) NOT NULL DEFAULT 'kebersihan',
  ADD COLUMN jumlah_terdampak TINYINT NOT NULL DEFAULT 1,   -- C2: 1 sampai 4
  ADD COLUMN urgensi TINYINT NOT NULL DEFAULT 2,            -- C1: 1 sampai 4
  ADD COLUMN darurat TINYINT(1) NOT NULL DEFAULT 0,
  ADD COLUMN level_awal VARCHAR(10) NOT NULL DEFAULT 'Sedang',
  ADD COLUMN latitude DECIMAL(10,7) NULL,
  ADD COLUMN longitude DECIMAL(10,7) NULL,
  ADD COLUMN waktu_lapor DATETIME NULL,
  ADD COLUMN waktu_tanggapan DATETIME NULL,
  ADD COLUMN waktu_selesai DATETIME NULL;

-- Data lama: waktu lapor diisi dari kolom Tanggal (pukul 00.00)
UPDATE laporan SET waktu_lapor = CONCAT(Tanggal, ' 00:00:00') WHERE waktu_lapor IS NULL;
