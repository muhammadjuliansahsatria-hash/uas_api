# Daftar Kebutuhan: Aplikasi Klinik Hewan (Kasus 1)
NIM 25781040. Disusun dari rekaman kasus1.mp3, berdasarkan keputusan akhir.

## Yang DIBUAT
| No | Kebutuhan | Keterangan dari percakapan |
|----|-----------|----------------------------|
| K1 | Data pasien hewan | Nama hewan, jenis, umur, nama pemilik, nomor HP pemilik. |
| K2 | Cari pasien lama | Bisa dengan nama hewan ATAU nomor HP pemilik (nama hewan sering kembar, mis. 7 ekor "Milo"). |
| K3 | Riwayat kunjungan | Tanggal, keluhan, dan status (selesai atau belum). |
| K4 | Pendaftaran kunjungan | Petugas mencatat keluhan pemilik. |
| K5 | Antrean dengan prioritas | Darurat paling atas; selain darurat tetap urutan datang (sedang dan ringan tidak saling menyalip). Urgensi harus terlihat di layar. |
| K6 | Status kunjungan | menunggu, diperiksa, selesai. Selesai dan batal tidak tampil di antrean. |
| K7 | Tidak ada hapus kunjungan | Keputusan akhir: yang salah ditandai **batal**, data tetap tersimpan (kasus pemilik yang mengaku tidak datang). |
| K8 | Fitur AI (OmniRoute) | Ringkas keluhan menjadi 1-2 kalimat dan usulkan urgensi (rendah, sedang, darurat). |
| K9 | Dokter bisa mengubah hasil AI | Mesin tidak memutuskan; urgensi final ditentukan manusia. |
| K10 | Batasan AI | Tidak memberi diagnosis dan tidak menyebut obat. |
| K11 | Fallback bila AI gagal | Tampilkan pesan, pendaftaran tidak berhenti, urgensi dipilih manual. |
| K12 | Login petugas | Nama pengguna dan kata sandi. Pemilik hewan tidak memakai aplikasi. Kata sandi tidak boleh "klinik123" (sudah bocor di rekaman). |

## Yang SENGAJA TIDAK dibuat
| Yang disebut | Alasan |
|--------------|--------|
| Pembayaran tunai/kartu, struk, laporan keuangan bulanan | Dibatalkan: keuangan tetap di mesin kasir yang ada. |
| Hapus kunjungan | Awalnya disetujui, lalu dibatalkan, diganti status batal. |
| Urutan antrean murni urutan datang | Diubah: darurat didahulukan. |
| WhatsApp otomatis | Butuh layanan tambahan; ditunda ke tahap berikutnya. |
| Akun/login untuk pemilik hewan | Hanya petugas yang memakai aplikasi. |
