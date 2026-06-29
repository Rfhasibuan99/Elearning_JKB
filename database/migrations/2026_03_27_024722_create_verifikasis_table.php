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
        Schema::create('verifikasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('unique_id');
            $table->string('otp');
            $table->enum('type', ['registration', 'password_reset']);
            $table->enum('kirim_via', ['email', 'sms', 'whatsapp']);
            $table->integer('kirimulang')->default(0);
            $table->enum('status',  ['aktif', 'valid', 'tidak_valid']); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verifikasis');
    }
};
