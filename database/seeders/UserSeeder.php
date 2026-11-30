<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // Sesuaikan jika namamu modelnya berbeda (misal: App\Models\Karyawan)

class UserSeeder extends Seeder
{
    
    public function run(): void
    {
        // Membuat akun Admin
        User::create([
            'nik' => '111111', 
            'name' => 'Admin RSI',
            'password' => Hash::make('password123'), // Password akan otomatis dienkripsi
            'role' => 'admin',
        ]);

        // Membuat akun Karyawan (Perawat/Staf)
        User::create([
            'nik' => '222222',
            'name' => 'Budi Staf Medis',
            'password' => Hash::make('password123'),
            'role' => 'karyawan',
            'divisi' => 'Poli Umum', // Data otomatis
            'shift' => 'Pagi',       // Data otomatis
        ]);
    }

    

}