<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['nik', 'name', 'password', 'role', 'divisi', 'shift'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // Baris 'email_verified_at' saya hapus karena sistemmu sekarang memakai NIK
            'password' => 'hashed',
        ];
    }

    // Tambahkan relasi ini ke tabel User
    public function user()
    {
        return $this->belongsTo(User::class, 'kary_nik', 'nik');
    }
}