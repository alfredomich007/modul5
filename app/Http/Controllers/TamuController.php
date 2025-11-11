<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    /**
     * Menampilkan formulir untuk input data tamu (CREATE).
     * Akan memanggil view: resources/views/tamu_create.blade.php
     */
    public function createForm()
{
    // Ubah 'tamu_create' menjadi 'formtamu'
    return view('formtamu'); 
}

    /**
     * Menyimpan data tamu baru ke database (STORE).
     * Menggunakan nama yang lebih standar: store.
     */
    public function store(Request $request)
    {
        // PENTING: Anda mungkin ingin menambahkan validasi data di sini.

        Tamu::create([
            'namatm' => $request->namatm,
            'nokamar' => $request->nokamar,
            'tgli' => $request->tgli,
            'tglo' => $request->tglo,
            'status' => $request->status,
        ]);
        
        // Setelah menyimpan, alihkan (redirect) kembali ke daftar tamu.
        // Ini adalah praktik yang lebih baik daripada hanya me-return string.
        return redirect()->route('daftar_tamu')->with('success', 'Data Tamu Berhasil Disimpan!');
    }

    /**
     * Menampilkan daftar semua data tamu (READ - INDEX).
     * Akan memanggil view: resources/views/tamu_list.blade.php
     * 💡 Solusi untuk error "Undefined variable $tamu" ada di fungsi ini.
     */
    public function index()
    {
        // 1. Ambil semua data dari Model Tamu
        $tamu = Tamu::all(); 

        // 2. Teruskan data $tamu ke view
        // Pastikan Anda menggunakan nama view yang berbeda (e.g., tamu_list) 
        // agar tidak konflik dengan view form.
        return view('tamu_list', compact('tamu')); 
    }
}