<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel users sesuai kamus data RTM 2 (Lampiran 3).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('nama', 100);
            $table->string('nim_nip', 20)->unique();
            $table->string('email', 100)->unique();
            $table->string('password');
            $table->string('no_whatsapp', 20)->nullable();
            $table->enum('peran', ['mahasiswa', 'admin'])->default('mahasiswa');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
