<?php
namespace App\Http\Controllers;

use App\Services\AiTriase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiController extends Controller
{
    public function triase(Request $r, AiTriase $ai): JsonResponse
    {
        $d = $this->cek($r, ['keluhan' => 'required|string|max:2000']);
        $hasil = $ai->ringkas($d['keluhan']);
        // Gagal: pendaftaran tetap jalan, urgensi diisi manual (hasil tidak disimpan di sini).
        if ($hasil === null) {
            return response()->json(['ok' => false, 'pesan' => 'AI sedang tidak bisa dipakai. Pilih urgensi secara manual.']);
        }
        return response()->json(['ok' => true] + $hasil);
    }
}
