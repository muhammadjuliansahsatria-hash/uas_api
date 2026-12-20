<?php
namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /** Validasi dengan pesan bahasa Indonesia. */
    protected function cek(Request $r, array $rules): array
    {
        return $r->validate($rules, [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute terlalu panjang (maksimal :max).',
            'in' => ':attribute tidak valid.',
            'exists' => ':attribute tidak ditemukan.',
            'regex' => ':attribute harus 8-15 angka.',
        ], [
            'nama_hewan' => 'Nama hewan', 'jenis' => 'Jenis', 'umur' => 'Umur', 'nama_pemilik' => 'Nama pemilik',
            'no_hp' => 'Nomor HP', 'keluhan' => 'Keluhan', 'urgensi' => 'Urgensi', 'status' => 'Status',
            'pasien_id' => 'Pasien', 'username' => 'Nama pengguna', 'password' => 'Kata sandi',
        ]);
    }
}
