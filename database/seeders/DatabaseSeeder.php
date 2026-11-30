<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Di sinilah method run() untuk memanggil UserSeeder diletakkan
        $this->call([
            UserSeeder::class,
        ]);
    }
}