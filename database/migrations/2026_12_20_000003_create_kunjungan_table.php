<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Kunjungan tidak pernah dihapus: yang salah ditandai status 'batal'.
        Schema::create('kunjungan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pasien_id')->constrained('pasien');
            $t->text('keluhan');
            $t->string('ai_ringkasan', 300)->nullable();
            $t->enum('urgensi_ai', ['rendah', 'sedang', 'darurat'])->nullable();
            $t->enum('urgensi', ['rendah', 'sedang', 'darurat'])->default('sedang');
            $t->enum('status', ['menunggu', 'diperiksa', 'selesai', 'batal'])->default('menunggu');
            $t->timestamps(); // created_at = waktu daftar
            $t->index(['status', 'urgensi', 'created_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('kunjungan'); }
};
