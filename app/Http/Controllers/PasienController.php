<?php
namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    /** Cari pasien lama: nama hewan ATAU nomor HP pemilik. */
    public function index(Request $r): JsonResponse
    {
        $q = '%' . trim((string) $r->query('q', '')) . '%';
        $data = Pasien::where('nama_hewan', 'like', $q)->orWhere('no_hp', 'like', $q)
            ->orderBy('nama_hewan')->limit(50)->get();
        return response()->json(['ok' => true, 'data' => $data]);
    }

    public function store(Request $r): JsonResponse
    {
        $r->merge(['no_hp' => preg_replace('/[\s-]/', '', (string) $r->input('no_hp'))]);
        $d = $this->cek($r, [
            'nama_hewan' => 'required|string|max:60',
            'jenis' => 'required|string|max:30',
            'umur' => 'nullable|string|max:20',
            'nama_pemilik' => 'required|string|max:80',
            'no_hp' => ['required', 'regex:/^\+?[0-9]{8,15}$/'],
        ]);
        $d['umur'] = $d['umur'] ?? '';
        $p = Pasien::create($d);
        return response()->json(['ok' => true, 'id' => $p->id], 201);
    }

    /** Detail pasien + riwayat kunjungan (terbaru dulu). */
    public function riwayat(Pasien $pasien): JsonResponse
    {
        $riwayat = $pasien->kunjungan()->latest()->latest('id')
            ->get(['id', 'created_at', 'keluhan', 'urgensi', 'status']);
        return response()->json(['ok' => true, 'pasien' => $pasien, 'riwayat' => $riwayat]);
    }
}
