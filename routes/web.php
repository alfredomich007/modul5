<?php


use App\Http\Controllers\TamuController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route untuk menampilkan Form Input Tamu
// METHOD yang benar adalah 'createForm', BUKAN 'formtamu'
Route::get('/formtamu', [TamuController::class, 'createForm'])->name('tamu_create');

// Route untuk menyimpan data Tamu
// METHOD yang benar adalah 'store', BUKAN 'simpanse'
Route::post('/simpanse', [TamuController::class, 'store'])->name('tamu_store'); 
// ATAU lebih baik:
// Route::post('/tamu/store', [TamuController::class, 'store'])->name('tamu_store');

// Route untuk menampilkan Daftar Tamu
// METHOD yang benar adalah 'index', BUKAN 'daftartamu'
Route::get('/daftartamu', [TamuController::class, 'index'])->name('daftar_tamu');
// ATAU lebih baik:
// Route::get('/tamu/daftar', [TamuController::class, 'index'])->name('daftar_tamu');