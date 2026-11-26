<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel master kategori dan lokasi.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->increments('id_kategori');
            $table->string('nama_kategori', 50)->unique();
        });

        Schema::create('lokasi', function (Blueprint $table) {
            $table->increments('id_lokasi');
            $table->string('nama_lokasi', 80)->unique();
            $table->string('keterangan', 150)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi');
        Schema::dropIfExists('kategori');
    }
};
