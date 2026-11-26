<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogModerasi extends Model
{
    protected $table = 'log_moderasi';
    protected $primaryKey = 'id_log';
    const UPDATED_AT = null;
    protected $fillable = ['id_laporan', 'id_admin', 'alasan', 'catatan'];

    public const ALASAN = [
        'spam' => 'Spam atau iklan',
        'duplikat' => 'Laporan duplikat',
        'tidak_pantas' => 'Konten tidak pantas',
        'di_luar_kampus' => 'Kejadian di luar kampus',
    ];

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class, 'id_laporan');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_admin');
    }

    public function labelAlasan(): string
    {
        return self::ALASAN[$this->alasan] ?? $this->alasan;
    }
}
