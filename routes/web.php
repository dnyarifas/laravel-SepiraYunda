<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

// ✅ Halaman utama (ambil data dari controller)
Route::get('/', [MahasiswaController::class, 'index'])->name('mahasiswa.index');

// ✅ Simpan data (AJAX)
Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');

// ✅ Halaman lain
Route::get('about', function () {
    return view('about');
});

Route::get('mahasiswa', function () {
    return view('mahasiswa');
});

Route::get('profile', function () {
    $nama = 'Sepira Yunda';
    return view('profile', compact('nama'));
});
