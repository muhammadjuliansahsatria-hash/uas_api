<?php
use App\Http\Controllers\AiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\PasienController;
use Illuminate\Support\Facades\Route;

// Prefix /api ditambahkan oleh RouteServiceProvider (Laravel 10).
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

// Kunjungan tidak boleh dihapus: ditolak di level API.
Route::delete('/kunjungan/{id}', fn () => response()->json(
    ['ok' => false, 'pesan' => 'Data tidak boleh dihapus. Gunakan status batal.'], 405));

Route::middleware('token')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/pasien', [PasienController::class, 'index']);
    Route::post('/pasien', [PasienController::class, 'store']);
    Route::get('/pasien/{pasien}/riwayat', [PasienController::class, 'riwayat']);

    Route::post('/kunjungan', [KunjunganController::class, 'store']);
    Route::get('/antrean', [KunjunganController::class, 'antrean']);
    Route::patch('/kunjungan/{kunjungan}/status', [KunjunganController::class, 'status']);
    Route::patch('/kunjungan/{kunjungan}/urgensi', [KunjunganController::class, 'urgensi']);

    Route::post('/ai/triase', [AiController::class, 'triase']);
});
