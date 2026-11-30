<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agenda_absen', function (Blueprint $table) {
            // Menambahkan 3 kolom baru
            $table->text('foto')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('agenda_absen', function (Blueprint $table) {
            $table->dropColumn(['foto', 'latitude', 'longitude']);
        });
    }
};