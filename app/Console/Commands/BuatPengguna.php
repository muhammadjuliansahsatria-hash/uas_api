<?php
namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class BuatPengguna extends Command
{
    protected $signature = 'pengguna:buat {username} {password}';
    protected $description = 'Buat akun petugas klinik';

    public function handle(): int
    {
        $u = (string) $this->argument('username');
        $p = (string) $this->argument('password');
        if (! preg_match('/^[a-z0-9_]{3,40}$/', $u)) {
            $this->error('Username 3-40 huruf kecil/angka/_.');
            return self::FAILURE;
        }
        if (strlen($p) < 8 || in_array(strtolower($p), ['klinik123', 'password', '12345678', 'admin123'], true) || stripos($p, 'klinik') !== false) {
            $this->error('Kata sandi minimal 8 karakter dan tidak boleh lemah (mis. klinik123).');
            return self::FAILURE;
        }
        if (User::where('username', $u)->exists()) {
            $this->error('Username sudah dipakai.');
            return self::FAILURE;
        }
        User::create(['username' => $u, 'password' => Hash::make($p)]);
        $this->info("Pengguna $u dibuat.");
        return self::SUCCESS;
    }
}
