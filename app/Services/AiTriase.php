<?php
namespace App\Services;

use App\Models\Kunjungan;
use Illuminate\Support\Facades\Http;

class AiTriase
{
    private const PROMPT = 'Kamu asisten triase klinik hewan. Ringkas keluhan pemilik hewan menjadi 1-2 kalimat bahasa Indonesia dan usulkan urgensi: rendah, sedang, atau darurat. DILARANG memberi diagnosis dan DILARANG menyebut obat atau dosis. Balas HANYA JSON: {"ringkasan":"...","urgensi":"rendah|sedang|darurat"}';

    /** @return array{ringkasan:string,urgensi:string}|null  null = AI gagal / lambat / keluaran tidak lolos pemeriksaan */
    public function ringkas(string $keluhan): ?array
    {
        try {
            $res = Http::withToken((string) config('services.omni.key'))->acceptJson()
                ->connectTimeout(5)->timeout(15)
                ->post(config('services.omni.url'), [
                    'model' => config('services.omni.model'),
                    'temperature' => 0.2,
                    'messages' => [
                        ['role' => 'system', 'content' => self::PROMPT],
                        ['role' => 'user', 'content' => $keluhan],
                    ],
                ]);
        } catch (\Throwable $e) {
            return null; // koneksi putus / timeout
        }
        if (! $res->successful()) {
            return null;
        }
        $txt = (string) data_get($res->json(), 'choices.0.message.content', '');
        if (! preg_match('/\{.*\}/s', $txt, $m)) {
            return null;
        }
        $j = json_decode($m[0], true);
        $ring = is_array($j) && is_string($j['ringkasan'] ?? null) ? trim($j['ringkasan']) : '';
        // Pemeriksaan keluaran: format, urgensi valid, tanpa diagnosis/obat.
        if ($ring === '' || ! in_array($j['urgensi'] ?? '', Kunjungan::URGENSI, true)) {
            return null;
        }
        if (preg_match('/diagnosis|didiagnosis|obat|dosis|antibiotik|\bmg\b/i', $ring)) {
            return null;
        }
        return ['ringkasan' => mb_substr($ring, 0, 300), 'urgensi' => $j['urgensi']];
    }
}
