<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kunjungan extends Model
{
    public const URGENSI = ['rendah', 'sedang', 'darurat'];
    public const STATUS = ['menunggu', 'diperiksa', 'selesai', 'batal'];
    // Perpindahan status yang sah. Selesai dan batal bersifat final.
    public const TRANSISI = ['menunggu' => ['diperiksa', 'batal'], 'diperiksa' => ['selesai', 'batal']];

    protected $table = 'kunjungan';
    protected $fillable = ['pasien_id', 'keluhan', 'ai_ringkasan', 'urgensi_ai', 'urgensi', 'status'];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }
}
