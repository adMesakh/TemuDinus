<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Disiapkan sesuai class diagram; fitur tanggapan berada di luar cakupan 7 use case.
class Tanggapan extends Model
{
    protected $table = 'tanggapan';
    protected $primaryKey = 'id_tanggapan';
    const UPDATED_AT = null;
    protected $fillable = ['id_laporan', 'id_user', 'isi'];
}
