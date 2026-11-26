<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class FotoLaporan extends Model
{
    protected $table = 'foto_laporan';
    protected $primaryKey = 'id_foto';
    public $timestamps = false;
    protected $fillable = ['id_laporan', 'path_file', 'urutan'];

    public function url(): string
    {
        return Storage::disk('public')->url($this->path_file);
    }
}
