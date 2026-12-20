-- VERSI MYSQL (dipakai hanya jika DB_CONNECTION=mysql). Untuk SQLite lihat klinik_hewan_sqlite.sql
-- Setara dengan migrasi di database/migrations. Pilih SALAH SATU: impor berkas ini ATAU `php artisan migrate`.
CREATE DATABASE IF NOT EXISTS klinik_hewan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE klinik_hewan;

CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(40) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  api_token VARCHAR(64) NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  INDEX (api_token)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pasien (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_hewan VARCHAR(60) NOT NULL,
  jenis VARCHAR(30) NOT NULL,
  umur VARCHAR(20) NOT NULL DEFAULT '',
  nama_pemilik VARCHAR(80) NOT NULL,
  no_hp VARCHAR(16) NOT NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  INDEX (nama_hewan), INDEX (no_hp)
) ENGINE=InnoDB;

-- Tidak ada perintah DELETE untuk kunjungan: yang salah ditandai 'batal'.
CREATE TABLE IF NOT EXISTS kunjungan (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pasien_id BIGINT UNSIGNED NOT NULL,
  keluhan TEXT NOT NULL,
  ai_ringkasan VARCHAR(300) NULL,
  urgensi_ai ENUM('rendah','sedang','darurat') NULL,
  urgensi ENUM('rendah','sedang','darurat') NOT NULL DEFAULT 'sedang',
  status ENUM('menunggu','diperiksa','selesai','batal') NOT NULL DEFAULT 'menunggu',
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  FOREIGN KEY (pasien_id) REFERENCES pasien(id),
  INDEX (status, urgensi, created_at)
) ENGINE=InnoDB;
