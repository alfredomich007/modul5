<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tamu', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tamu'); // Nama Tamu
            $table->string('nomor_kamar')->unique(); // Nomor Kamar (Unique agar tidak double booking)
            $table->date('tgl_check_in'); // Tanggal Check In
            $table->date('tgl_check_out')->nullable(); // Tanggal Check Out (Bisa Null jika belum check-out)
            $table->string('status_pembayaran'); // Status Pembayaran
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tamu');
    }
};
