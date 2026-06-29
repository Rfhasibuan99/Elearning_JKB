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
        schema::create('jadwal', function (Blueprint $table) {
            $table->id('id_jadwal')->primary();
            $table->date('hari');
            $table->string('jam');
            $table->string('matakuliah');
            $table->string('ruangan');
            $table->string('prodi');
            $table->string('sks');
            $table->string('dosen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};
