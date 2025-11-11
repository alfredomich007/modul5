<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa'; // Memastikan model terhubung dengan tabel mahasiswa [cite: 225, 233]

    // Kolom yang bisa diisi
    protected $fillable = ['nama', 'nim', 'jurusan']; // Daftar kolom yang boleh diisi (mass assignment) [cite: 232, 234]
}