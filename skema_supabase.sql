-- skema_supabase.sql - Skema basis data PostgreSQL (Supabase) untuk Web-Laporan-Warga
-- Jalankan di Supabase: SQL Editor > New query > tempel > Run.

CREATE TABLE IF NOT EXISTS users (
  id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS laporan (
  id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  lokasi VARCHAR(255) NOT NULL,
  deskripsi TEXT NOT NULL,
  tanggal DATE NOT NULL DEFAULT CURRENT_DATE,
  status VARCHAR(10) NOT NULL DEFAULT 'Belum'
         CHECK (status IN ('Belum', 'Sedang', 'Selesai')),
  kategori VARCHAR(30) NOT NULL DEFAULT 'kebersihan'
         CHECK (kategori IN ('keselamatan', 'kerusakan', 'kebersihan', 'saran')),
  jumlah_terdampak SMALLINT NOT NULL DEFAULT 1 CHECK (jumlah_terdampak BETWEEN 1 AND 4),  -- C2
  urgensi SMALLINT NOT NULL DEFAULT 2 CHECK (urgensi BETWEEN 1 AND 4),                     -- C1
  darurat BOOLEAN NOT NULL DEFAULT FALSE,
  level_awal VARCHAR(10) NOT NULL DEFAULT 'Sedang',
  latitude NUMERIC(10,7),
  longitude NUMERIC(10,7),
  waktu_lapor TIMESTAMP NOT NULL DEFAULT NOW(),
  waktu_tanggapan TIMESTAMP,
  waktu_selesai TIMESTAMP
);

-- Keamanan: aktifkan Row Level Security tanpa kebijakan publik, sehingga tabel tidak dapat
-- diakses melalui API publik Supabase. Aplikasi PHP mengakses basis data melalui koneksi
-- server (peran postgres) yang tidak terkena pembatasan ini.
ALTER TABLE users   ENABLE ROW LEVEL SECURITY;
ALTER TABLE laporan ENABLE ROW LEVEL SECURITY;

-- Data contoh (opsional)
INSERT INTO laporan (nama, lokasi, deskripsi, kategori, jumlah_terdampak, urgensi, darurat, level_awal)
VALUES ('Contoh Warga', 'Blok A No. 5', 'Saluran air tersumbat dan menggenang', 'kerusakan', 4, 3, FALSE, 'Tinggi');
