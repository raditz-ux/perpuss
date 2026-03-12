<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetugasLaporanController; // Tambahkan ini

/*
|--------------------------------------------------------------------------
| Public / Guest Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [AuthController::class, 'loginForm']);
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Wajib Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /* --- 1. Admin Routes --- */
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard']);
        
        // Laporan khusus Admin
        Route::get('/laporan', [LaporanController::class, 'index']);

        // Manajemen Kategori
        Route::get('/kategori', [AdminController::class, 'kategori']);
        Route::post('/kategori/store', [AdminController::class, 'storeKategori']);
        Route::post('/kategori/update/{id}', [AdminController::class, 'updateKategori']);
        Route::get('/kategori/delete/{id}', [AdminController::class, 'deleteKategori']);

        // Manajemen Buku (Admin)
        Route::get('/buku', [AdminController::class, 'databuku']);
        Route::get('/buku/tambah', [AdminController::class, 'tambahbuku']);
        Route::post('/buku/store', [AdminController::class, 'simpanbuku']);
        Route::get('/buku/edit/{id}', [AdminController::class, 'editbuku']);
        Route::post('/buku/update/{id}', [AdminController::class, 'updatebuku']);
        Route::get('/buku/delete/{id}', [AdminController::class, 'hapusbuku']);

        // Manajemen Petugas
        Route::get('/petugas', [AdminController::class, 'petugas']);
        Route::post('/petugas/store', [AdminController::class, 'storePetugas']);
        Route::get('/petugas/edit/{id}', [AdminController::class, 'editPetugas']);
        Route::post('/petugas/update/{id}', [AdminController::class, 'updatePetugas']);
        Route::get('/petugas/delete/{id}', [AdminController::class, 'deletePetugas']);
    });

    /* --- 2. Peminjam Routes --- */
    Route::prefix('peminjam')->group(function () {
        Route::get('/dashboard', [PeminjamController::class, 'index']);
        
        Route::get('/pinjam', [PeminjamController::class, 'pinjamBuku']);
        Route::get('/pinjam/{id}', [PeminjamController::class, 'formPinjam']);
        Route::post('/pinjam/store', [PeminjamController::class, 'storePinjam']);
        Route::get('/riwayat', [PeminjamController::class, 'riwayat']);
        Route::get('/kembalikan/{id}', [PeminjamController::class, 'kembalikan']);

        Route::get('/koleksi', [PeminjamController::class, 'koleksi']);
        Route::get('/koleksi/{id}', [PeminjamController::class, 'tambahKoleksi']);

        Route::get('/ulasan', [PeminjamController::class, 'ulasan']);
        Route::post('/ulasan/store', [PeminjamController::class, 'storeUlasan']);
    });

    /* --- 3. Petugas Routes --- */
    Route::prefix('petugas')->group(function () {
        Route::get('/dashboard', [PetugasController::class, 'index']);
        
        // Laporan khusus Petugas (Controller Berbeda)
        Route::get('/laporan', [PetugasLaporanController::class, 'index']);
        
        Route::get('/peminjaman/acc/{id}', [PetugasController::class, 'acc']);
        Route::get('/peminjaman/reject/{id}', [PetugasController::class, 'reject']);
        Route::get('/peminjaman/selesai/{id}', [PetugasController::class, 'selesai']);

        Route::get('/buku', [BukuController::class, 'index']);
        Route::get('/buku/tambah', [BukuController::class, 'create']);
        Route::post('/buku/store', [BukuController::class, 'store']);
        Route::get('/buku/edit/{id}', [BukuController::class, 'edit']);
        Route::post('/buku/update/{id}', [BukuController::class, 'update']);
        Route::get('/buku/delete/{id}', [BukuController::class, 'destroy']);
    });

});