<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Tabel inti laporan beserta foto, tanggapan, dan log moderasi.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->foreignId('id_user')->constrained('users', 'id_user');
            $table->unsignedInteger('id_kategori');
            $table->unsignedInteger('id_lokasi');
            $table->enum('jenis', ['hilang', 'ditemukan'])->default('hilang');
            $table->string('nama_barang', 100);
            $table->text('deskripsi');
            $table->string('detail_lokasi', 150)->nullable();
            $table->dateTime('waktu_kejadian');
            $table->enum('status', ['aktif', 'selesai', 'dihapus'])->default('aktif');
            $table->timestamps();

            $table->foreign('id_kategori')->references('id_kategori')->on('kategori');
            $table->foreign('id_lokasi')->references('id_lokasi')->on('lokasi');
            $table->index(['status', 'jenis', 'created_at']);

            // NFR-01: indeks FULLTEXT hanya tersedia di MySQL.
            if (DB::getDriverName() === 'mysql') {
                $table->fullText(['nama_barang', 'deskripsi']);
            }
        });

        Schema::create('foto_laporan', function (Blueprint $table) {
            $table->id('id_foto');
            $table->foreignId('id_laporan')->constrained('laporan', 'id_laporan')->cascadeOnDelete();
            $table->string('path_file');
            $table->unsignedTinyInteger('urutan');
        });

        Schema::create('tanggapan', function (Blueprint $table) {
            $table->id('id_tanggapan');
            $table->foreignId('id_laporan')->constrained('laporan', 'id_laporan')->cascadeOnDelete();
            $table->foreignId('id_user')->constrained('users', 'id_user');
            $table->text('isi');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('log_moderasi', function (Blueprint $table) {
            $table->id('id_log');
            $table->foreignId('id_laporan')->unique()->constrained('laporan', 'id_laporan');
            $table->foreignId('id_admin')->constrained('users', 'id_user');
            $table->enum('alasan', ['spam', 'duplikat', 'tidak_pantas', 'di_luar_kampus']);
            $table->string('catatan', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_moderasi');
        Schema::dropIfExists('tanggapan');
        Schema::dropIfExists('foto_laporan');
        Schema::dropIfExists('laporan');
    }
};
