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
    Schema::create('mahasiswa_kelas', function (Blueprint $table) {
        $table->id();
        
        // Menggabungkan pembuatan kolom dan relasi sekaligus ke 'id_mahasiswa' di tabel 'mahasiswa'
        $table->foreignId('mahasiswa_id')->constrained('mahasiswa', 'id_mahasiswa')->onDelete('cascade');
        
        $table->foreignId('id_kelas')->constrained('kelas')->onDelete('cascade');
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
