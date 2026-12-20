-- Setara dengan migrasi di database/migrations (dialek SQLite).
-- Tidak wajib diimpor: `php artisan migrate` membuat tabel yang sama.
CREATE TABLE users (
  id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
  username VARCHAR(40) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  api_token VARCHAR(64) NULL,
  created_at DATETIME NULL, updated_at DATETIME NULL
);
CREATE INDEX users_api_token_index ON users (api_token);

CREATE TABLE pasien (
  id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
  nama_hewan VARCHAR(60) NOT NULL,
  jenis VARCHAR(30) NOT NULL,
  umur VARCHAR(20) NOT NULL DEFAULT '',
  nama_pemilik VARCHAR(80) NOT NULL,
  no_hp VARCHAR(16) NOT NULL,
  created_at DATETIME NULL, updated_at DATETIME NULL
);
CREATE INDEX pasien_nama_hewan_index ON pasien (nama_hewan);
CREATE INDEX pasien_no_hp_index ON pasien (no_hp);

-- Tidak ada perintah DELETE untuk kunjungan: yang salah ditandai 'batal'.
CREATE TABLE kunjungan (
  id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
  pasien_id INTEGER NOT NULL REFERENCES pasien(id),
  keluhan TEXT NOT NULL,
  ai_ringkasan VARCHAR(300) NULL,
  urgensi_ai VARCHAR(10) NULL CHECK (urgensi_ai IN ('rendah','sedang','darurat')),
  urgensi VARCHAR(10) NOT NULL DEFAULT 'sedang' CHECK (urgensi IN ('rendah','sedang','darurat')),
  status VARCHAR(10) NOT NULL DEFAULT 'menunggu' CHECK (status IN ('menunggu','diperiksa','selesai','batal')),
  created_at DATETIME NULL, updated_at DATETIME NULL
);
CREATE INDEX kunjungan_status_urgensi_created_at_index ON kunjungan (status, urgensi, created_at);
