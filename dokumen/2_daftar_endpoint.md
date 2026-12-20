# Daftar Endpoint API (Laravel 10)
Semua alamat berawalan `/api`. Format JSON. Kecuali `login`, setiap permintaan wajib header
`Authorization: Bearer <token>` (token didapat dari login). Tanpa token: 401 `{"ok":false,"pesan":"Silakan login dulu."}`.
Galat validasi: 422 `{"ok":false,"pesan":"...","galat":{...}}`.

| # | Metode | Alamat | Fungsi |
|---|--------|--------|--------|
| 1 | POST | `/api/login` | Login petugas, mendapat token (maks 10 percobaan/menit) |
| 2 | POST | `/api/logout` | Logout (token dicabut) |
| 3 | GET | `/api/pasien?q=milo` | Cari pasien (nama hewan atau no HP) |
| 4 | POST | `/api/pasien` | Tambah pasien |
| 5 | GET | `/api/pasien/{id}/riwayat` | Detail pasien + riwayat kunjungan |
| 6 | POST | `/api/kunjungan` | Daftarkan kunjungan |
| 7 | GET | `/api/antrean` | Antrean aktif (darurat dulu, lalu urutan datang) |
| 8 | PATCH | `/api/kunjungan/{id}/status` | Ubah status (menunggu→diperiksa→selesai, atau batal) |
| 9 | PATCH | `/api/kunjungan/{id}/urgensi` | Dokter mengubah urgensi |
| 10 | POST | `/api/ai/triase` | Ringkasan + usulan urgensi dari AI (OmniRoute) |
| - | DELETE | `/api/kunjungan/{id}` | Selalu 405: data tidak boleh dihapus |

## Contoh
**1. login** — minta: `{"username":"petugas1","password":"Sandi!Kuat99"}` — jawab: `{"ok":true,"token":"<60 karakter>"}`
Salah: 401 `{"ok":false,"pesan":"Nama pengguna atau kata sandi salah."}`

**3. cari** — jawab: `{"ok":true,"data":[{"id":1,"nama_hewan":"Milo","jenis":"kucing","umur":"2 tahun","nama_pemilik":"Budi","no_hp":"08123456789",...}]}`

**4. tambah pasien** — minta: `{"nama_hewan":"Milo","jenis":"kucing","umur":"2 tahun","nama_pemilik":"Budi","no_hp":"0812-3456-789"}` — jawab (201): `{"ok":true,"id":1}`
No HP salah: 422 `{"ok":false,"pesan":"Nomor HP harus 8-15 angka."}`

**5. riwayat** — jawab: `{"ok":true,"pasien":{...},"riwayat":[{"id":3,"created_at":"2026-12-20T09:00:00.000000Z","keluhan":"lemas","urgensi":"sedang","status":"selesai"}]}`

**6. kunjungan** — minta: `{"pasien_id":1,"keluhan":"Lemas, muntah","urgensi":"sedang","urgensi_ai":"sedang","ai_ringkasan":"Lemas dan muntah sejak kemarin."}` — jawab (201): `{"ok":true,"id":3}`

**7. antrean** — jawab: `{"ok":true,"data":[{"id":4,"nama_hewan":"Rex","urgensi":"darurat","status":"menunggu","waktu_daftar":"...",...}]}`

**8. status** — minta: `{"status":"diperiksa"}` — jawab: `{"ok":true}`
Transisi tidak sah: 422 `{"ok":false,"pesan":"Status tidak bisa diubah dari selesai ke diperiksa."}`

**9. urgensi** — minta: `{"urgensi":"darurat"}` — jawab: `{"ok":true}`

**10. ai/triase** — minta: `{"keluhan":"Dok, Simochi lemes dari kemarin, tadi pagi muntah..."}`
sukses: `{"ok":true,"ringkasan":"Lemas sejak kemarin dan muntah pagi ini.","urgensi":"sedang"}`
gagal: `{"ok":false,"pesan":"AI sedang tidak bisa dipakai. Pilih urgensi secara manual."}`
