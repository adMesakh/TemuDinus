<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'id_user', 'id_kategori', 'id_lokasi', 'jenis', 'nama_barang',
        'deskripsi', 'detail_lokasi', 'waktu_kejadian', 'status',
    ];

    protected function casts(): array
    {
        return ['waktu_kejadian' => 'datetime'];
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'id_lokasi');
    }

    public function foto(): HasMany
    {
        return $this->hasMany(FotoLaporan::class, 'id_laporan')->orderBy('urutan');
    }

    public function logModerasi(): HasOne
    {
        return $this->hasOne(LogModerasi::class, 'id_laporan');
    }

    public function scopeAktif(Builder $q): Builder
    {
        return $q->where('status', 'aktif');
    }

    /** Laporan yang tampil untuk umum: semua kecuali yang dihapus admin. */
    public function scopeTampil(Builder $q): Builder
    {
        return $q->where('status', '!=', 'dihapus');
    }

    /** UC-05: filter kata kunci, kategori, rentang tanggal kejadian, dan urutan. */
    public function scopeFilter(Builder $q, array $f): Builder
    {
        if (! empty($f['q'])) {
            $kata = trim($f['q']);
            $q->where(fn ($w) => $w->where('nama_barang', 'like', "%{$kata}%")
                ->orWhere('deskripsi', 'like', "%{$kata}%"));
        }
        if (! empty($f['kategori'])) {
            $q->whereIn('id_kategori', (array) $f['kategori']);
        }
        if (! empty($f['dari'])) {
            $q->whereDate('waktu_kejadian', '>=', $f['dari']);
        }
        if (! empty($f['sampai'])) {
            $q->whereDate('waktu_kejadian', '<=', $f['sampai']);
        }

        return ($f['urut'] ?? 'terbaru') === 'terlama'
            ? $q->orderBy('waktu_kejadian')->orderBy('id_laporan')
            : $q->orderByDesc('waktu_kejadian')->orderByDesc('id_laporan');
    }

    public function fotoUtama(): ?FotoLaporan
    {
        return $this->foto->first();
    }

    public function lokasiLengkap(): string
    {
        return $this->lokasi->nama_lokasi . ($this->detail_lokasi ? ', ' . $this->detail_lokasi : '');
    }
}
