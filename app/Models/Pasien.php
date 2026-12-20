<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasien extends Model
{
    protected $table = 'pasien';
    protected $fillable = ['nama_hewan', 'jenis', 'umur', 'nama_pemilik', 'no_hp'];

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class);
    }
}
