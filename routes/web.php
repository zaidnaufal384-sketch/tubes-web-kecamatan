<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\PotensiController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- 1. ROUTE PENGUNJUNG (FRONTEND) ---
Route::get('/', [HomeController::class, 'index'])->name('home');

// [PENTING] Ini Route yang tadi error (Sekarang sudah ada)
Route::get('/berita/detail/{id}', [HomeController::class, 'detail'])->name('berita.detail');


// --- 2. ROUTE LOGIN & LOGOUT ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// --- 3. ROUTE ADMIN (BACKEND) - WAJIB LOGIN ---
Route::middleware('auth')->group(function () {
    
    // A. Dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // B. Modul Berita
    Route::get('/admin/berita', [BeritaController::class, 'index'])->name('berita.index');
    Route::get('/admin/berita/tambah', [BeritaController::class, 'create'])->name('berita.create');
    Route::post('/admin/berita/simpan', [BeritaController::class, 'store'])->name('berita.store');
    Route::get('/admin/berita/edit/{id}', [BeritaController::class, 'edit'])->name('berita.edit');
    Route::put('/admin/berita/update/{id}', [BeritaController::class, 'update'])->name('berita.update');
    Route::delete('/admin/berita/hapus/{id}', [BeritaController::class, 'destroy'])->name('berita.destroy');

    // C. Modul Potensi
    Route::get('/admin/potensi', [PotensiController::class, 'index'])->name('potensi.index');
    Route::get('/admin/potensi/tambah', [PotensiController::class, 'create'])->name('potensi.create');
    Route::post('/admin/potensi/simpan', [PotensiController::class, 'store'])->name('potensi.store');
    Route::get('/admin/potensi/edit/{id}', [PotensiController::class, 'edit'])->name('potensi.edit');
    Route::put('/admin/potensi/update/{id}', [PotensiController::class, 'update'])->name('potensi.update');
    Route::delete('/admin/potensi/hapus/{id}', [PotensiController::class, 'destroy'])->name('potensi.destroy');

    // D. Modul Layanan
    Route::get('/admin/layanan', [LayananController::class, 'index'])->name('layanan.index');
    Route::get('/admin/layanan/tambah', [LayananController::class, 'create'])->name('layanan.create');
    Route::post('/admin/layanan/simpan', [LayananController::class, 'store'])->name('layanan.store');
    Route::get('/admin/layanan/edit/{id}', [LayananController::class, 'edit'])->name('layanan.edit');
    Route::put('/admin/layanan/update/{id}', [LayananController::class, 'update'])->name('layanan.update');
    Route::delete('/admin/layanan/hapus/{id}', [LayananController::class, 'destroy'])->name('layanan.destroy');

    Route::get('/layanan', [HomeController::class, 'layanan'])->name('layanan.public');

    // ... route layanan sudah ada ...
Route::get('/layanan', [HomeController::class, 'layanan'])->name('layanan.public');

// TAMBAHKAN INI: Route Halaman Potensi
Route::get('/potensi', [HomeController::class, 'potensi'])->name('potensi.public');
});