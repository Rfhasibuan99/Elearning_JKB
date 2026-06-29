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
        Schema::create('dosen', function (Blueprint $table) {
            $table->id('id_dosen')->primary();
            $table->string('nidn')->unique();
            $table->string('nama_dosen');
            $table->string('matakuliah');
            $table->string('dosen_prodi');
            $table->string('dosen_jabatan');
            $table->text('gambar')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
     Schema::dropIfExists('dosen');
    }
};
