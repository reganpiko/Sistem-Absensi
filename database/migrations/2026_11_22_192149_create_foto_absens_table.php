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
        Schema::create('foto_absens', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('agd_abs_id');
            $table->string('nama_file');
            $table->string('path_file');
            $table->string('mime_type', 50)->default('image/jpeg');
            $table->enum('jenis_absen', ['Masuk', 'Pulang'])->default('Masuk');
            $table->timestamps();

            $table->foreign('agd_abs_id')
              ->references('agd_abs_id') // Ubah menjadi 'id' jika kolom PK di DB bernama 'id'
              ->on('agenda_absen')
              ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('foto_absens');
    }
};
