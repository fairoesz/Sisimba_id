<?php

use App\Http\Controllers\Admin\HewanController as AdminHewanController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

// ===== halaman publik =====
Route::get('/', [HomeController::class, 'index'])->name('beranda');
Route::get('/tentang', [HomeController::class, 'tentang'])->name('tentang');

Route::get('/katalog', [HewanController::class, 'index'])->name('katalog');
Route::get('/katalog/{hewan}', [HewanController::class, 'show'])->name('katalog.show');

Route::get('/katalog/{hewan}/pesan', [PesananController::class, 'form'])->name('pesan.form');
Route::post('/katalog/{hewan}/pesan', [PesananController::class, 'simpan'])->name('pesan.simpan');

// alias biar middleware auth laravel tahu halaman login kita
Route::get('/login', fn () => redirect()->route('masuk'))->name('login');

// ===== masuk / daftar =====
Route::get('/masuk', [AuthController::class, 'formMasuk'])->name('masuk');
Route::post('/masuk', [AuthController::class, 'masuk'])->name('masuk.proses');
Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar');
Route::post('/daftar', [AuthController::class, 'daftar'])->name('daftar.proses');

// ===== halaman yang harus login =====
Route::middleware('auth')->group(function () {

    // CRUD hewan (admin saja) — pakai Route::resource sesuai materi
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::resource('hewan', AdminHewanController::class);

        // pesanan hanya perlu lihat, ubah, hapus — jadi dibatasi
        Route::resource('pesanan', AdminPesananController::class)
            ->only(['index', 'edit', 'update', 'destroy']);
    });

    Route::post('/keluar', [AuthController::class, 'keluar'])->name('keluar');
});
