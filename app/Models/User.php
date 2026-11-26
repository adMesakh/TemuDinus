<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_user';

    protected $fillable = ['nama', 'nim_nip', 'email', 'password', 'no_whatsapp', 'peran'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'id_user');
    }

    public function isAdmin(): bool
    {
        return $this->peran === 'admin';
    }

    /** Inisial dua huruf untuk avatar, mis. "Mesakh Sitorus" -> "MS". */
    public function inisial(): string
    {
        $kata = preg_split('/\s+/', trim($this->nama));
        $a = mb_substr($kata[0] ?? '', 0, 1);
        $b = count($kata) > 1 ? mb_substr(end($kata), 0, 1) : mb_substr($kata[0] ?? '', 1, 1);

        return mb_strtoupper($a . $b);
    }

    public function labelPeran(): string
    {
        return $this->isAdmin() ? 'Admin · Petugas Keamanan' : 'Mahasiswa';
    }

    /** Nomor WhatsApp dalam format internasional untuk tautan wa.me. */
    public function waInternasional(): ?string
    {
        if (! $this->no_whatsapp) {
            return null;
        }
        $n = preg_replace('/\D/', '', $this->no_whatsapp);

        return str_starts_with($n, '0') ? '62' . substr($n, 1) : $n;
    }
}
