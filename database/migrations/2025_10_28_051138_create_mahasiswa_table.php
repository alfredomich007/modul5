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
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id(); // Kolom ID (primary key) [cite: 153, 171]
            $table->string('nama'); // Kolom nama (tipe string) [cite: 154, 172]
            $table->string('nim')->unique(); // Kolom NIM unik [cite: 156, 173]
            $table->string('jurusan'); // Kolom jurusan [cite: 158, 174]
            $table->timestamps(); // Kolom created_at & updated_at [cite: 160, 176]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};