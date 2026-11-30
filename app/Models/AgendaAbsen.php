<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable; // Wajib di-import
use App\Models\User;

// Mendaftarkan semua kolom yang boleh diisi dari form
#[Fillable([
'kary_nik',
'agd_abs_date',
'agd_abs_hour',
'jam_pulang',
'divisi',
'shift',
'keterangan',
'status',
'foto',
'latitude',
'longitude'
])]
class AgendaAbsen extends Model
{
    use HasFactory;

    // Menentukan nama tabel secara eksplisit agar Laravel tidak salah cari
    protected $table = 'agenda_absen';
    protected $primaryKey = 'agd_abs_id';

    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(User::class, 'kary_nik', 'nik');
    }

        public function fotoAbsen()
    {
        return $this->hasMany(FotoAbsen::class, 'agd_abs_id', 'agd_abs_id');
    }
}