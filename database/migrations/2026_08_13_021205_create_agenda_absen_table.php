<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
        public function up(): void
    {
        Schema::create('agenda_absen', function (Blueprint $table) {
            $table->id();
            $table->string('kary_nik', 15); // NIK karyawan
            $table->date('tanggal');
            $table->time('jam_masuk');
            $table->time('jam_pulang')->nullable(); // Boleh kosong saat baru masuk
            $table->string('divisi')->nullable();
            $table->string('shift')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('status')->default('Hadir');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agenda_absen');
    }
};
