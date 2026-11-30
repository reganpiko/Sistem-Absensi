<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoAbsen extends Model
{
    protected $table = 'foto_absen';

    protected $fillable = [
        'agd_abs_id',
        'nama_file',
        'path_file',
        'mime_type',
        'jenis_absen',
    ];

    public function agendaAbsen()
    {
        return $this->belongsTo(AgendaAbsen::class, 'agd_abs_id', 'agd_abs_id');
    }
}
