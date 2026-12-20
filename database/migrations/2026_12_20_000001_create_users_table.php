<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('username', 40)->unique();
            $t->string('password');
            $t->string('api_token', 64)->nullable()->index(); // hash sha256 dari token
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('users'); }
};
