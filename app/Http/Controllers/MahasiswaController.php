<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Tampilkan form input
    public function form() // Menampilkan halaman input [cite: 257, 302]
    {
        return view('form');
    }

    // Simpan data dari form
    public function simpan (Request $request) // Menyimpan data dari form ke database [cite: 271, 303]
    {
        Mahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'jurusan' => $request->jurusan,
        ]);

        return "Data mahasiswa berhasil disimpan!";
    }

    // Tampilkan daftar mahasiswa
    public function daftar() // Mengambil semua data mahasiswa lalu dikirim ke view [cite: 290, 305]
    {
        $data = Mahasiswa::all();
        return view('mahasiswa', ['mahasiswa' => $data]);
    }
}