<?php
namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KunjunganController extends Controller
{
    public function store(Request $r): JsonResponse
    {
        $d = $this->cek($r, [
            'pasien_id' => 'required|integer|exists:pasien,id',
            'keluhan' => 'required|string|max:2000',
            'urgensi' => ['nullable', Rule::in(Kunjungan::URGENSI)],
            'urgensi_ai' => ['nullable', Rule::in(Kunjungan::URGENSI)],
            'ai_ringkasan' => 'nullable|string|max:300',
        ]);
        $d['urgensi'] = $d['urgensi'] ?? 'sedang';
        $d['status'] = 'menunggu';
        $k = Kunjungan::create($d);
        return response()->json(['ok' => true, 'id' => $k->id], 201);
    }

    /** Darurat paling atas; selain itu urutan datang. Selesai/batal tidak tampil. */
    public function antrean(): JsonResponse
    {
        $data = Kunjungan::with('pasien')->whereIn('status', ['menunggu', 'diperiksa'])
            ->orderByRaw("urgensi = 'darurat' desc")->orderBy('created_at')->orderBy('id')->get()
            ->map(fn ($k) => [
                'id' => $k->id, 'keluhan' => $k->keluhan, 'ai_ringkasan' => $k->ai_ringkasan,
                'urgensi' => $k->urgensi, 'status' => $k->status, 'waktu_daftar' => $k->created_at,
                'nama_hewan' => $k->pasien->nama_hewan, 'jenis' => $k->pasien->jenis,
                'nama_pemilik' => $k->pasien->nama_pemilik, 'no_hp' => $k->pasien->no_hp,
            ]);
        return response()->json(['ok' => true, 'data' => $data]);
    }

    public function status(Request $r, Kunjungan $kunjungan): JsonResponse
    {
        $d = $this->cek($r, ['status' => ['required', Rule::in(Kunjungan::STATUS)]]);
        if (! in_array($d['status'], Kunjungan::TRANSISI[$kunjungan->status] ?? [], true)) {
            return response()->json(['ok' => false,
                'pesan' => "Status tidak bisa diubah dari {$kunjungan->status} ke {$d['status']}."], 422);
        }
        $kunjungan->update(['status' => $d['status']]);
        return response()->json(['ok' => true]);
    }

    /** Dokter mengubah urgensi (mengoreksi usulan AI). */
    public function urgensi(Request $r, Kunjungan $kunjungan): JsonResponse
    {
        $d = $this->cek($r, ['urgensi' => ['required', Rule::in(Kunjungan::URGENSI)]]);
        if (! in_array($kunjungan->status, ['menunggu', 'diperiksa'], true)) {
            return response()->json(['ok' => false, 'pesan' => 'Kunjungan sudah selesai atau batal.'], 422);
        }
        $kunjungan->update(['urgensi' => $d['urgensi']]);
        return response()->json(['ok' => true]);
    }
}
