<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pasien', function (Blueprint $t) {
            $t->id();
            $t->string('nama_hewan', 60)->index();
            $t->string('jenis', 30);
            $t->string('umur', 20)->default('');
            $t->string('nama_pemilik', 80);
            $t->string('no_hp', 16)->index();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pasien'); }
};
