# Klinik Hewan: Laravel 10 + SQLite (UAS Pemrograman API, NIM 25781040)
Syarat: PHP 8.1+ (ekstensi mbstring, curl, openssl, fileinfo, pdo_sqlite) dan Composer. Tidak perlu MySQL/XAMPP.

1. `composer install`
2. `copy .env.example .env` (PowerShell: `cp .env.example .env`), lalu isi `OMNI_KEY` dan `OMNI_MODEL` (diberikan di ruang ujian). Jangan kumpulkan `.env`.
   Jangan menambah baris `DB_DATABASE`: database memakai berkas `database/database.sqlite` yang sudah disediakan.
3. `php artisan key:generate`
4. `php artisan migrate` (membuat tabel di berkas SQLite)
5. `php artisan pengguna:buat petugas1 Sandi!Kuat99`
6. `php artisan serve`, buka http://localhost:8000

Peta kode:
- `routes/api.php`: semua endpoint
- `app/Http/Controllers/`: Auth, Pasien, Kunjungan, Ai
- `app/Services/AiTriase.php`: panggilan OmniRoute + pemeriksaan keluaran
- `app/Http/Middleware/TokenAuth.php`: pemeriksa token login (didaftarkan di `app/Http/Kernel.php`)
- `app/Exceptions/Handler.php`: galat API selalu JSON
- `app/Models/Kunjungan.php`: konstanta urgensi, status, dan transisi sah
- `database/migrations/`: skema; `database/klinik_hewan_sqlite.sql`: SQL setara (SQLite); `database/klinik_hewan.sql`: SQL setara (MySQL)
- `public/app.html`: antarmuka
- `dokumen/`: daftar kebutuhan dan daftar endpoint
