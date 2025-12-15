<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lamarans', function (Blueprint $table) {
            $table->id();

            // Relasi ke user (pelamar)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Relasi ke tabel jobs
            $table->foreignId('job_id')->constrained('jobs')->onDelete('cascade');

            // Data tambahan sesuai permintaan
            $table->string('nama_pelamar');
            $table->integer('usia');
            $table->string('pendidikan');

            // File CV
            $table->string('cv');

            // Status lamaran
            $table->string('status')->default('Menunggu'); // Menunggu, Diterima, Ditolak

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lamarans');
    }
};
