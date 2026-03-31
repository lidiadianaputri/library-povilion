<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserDashboardController;

/* ADMIN */
use App\Http\Controllers\PeminjamanController;

/* USER */
use App\Http\Controllers\User\PeminjamanController as UserPeminjamanController;
use App\Http\Controllers\User\RiwayatController;
use App\Http\Controllers\User\UlasanController as UserUlasanController;
use App\Http\Controllers\User\BuktiController;

/*
|--------------------------------------------------------------------------
| LOGIN & REGISTER
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'prosesLogin']);
Route::get('/logout', [LoginController::class, 'logout']);

Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisterController::class, 'prosesRegister'])->name('register.proses');

/*
|--------------------------------------------------------------------------
| PAGE
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'landing'])->name('landing');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/library', [PageController::class, 'library'])->name('library');

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.custom', 'role:admin'])->group(function () {

    Route::get('/dashboard', [PageController::class,'dashboard'])->name('dashboard');

    Route::resource('buku', BukuController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('admin/petugas', PetugasController::class)->names('petugas');
    Route::resource('peminjaman', PeminjamanController::class);

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
    Route::get('/peminjaman/{id}/cetak', [PeminjamanController::class, 'cetak'])->name('peminjaman.cetak');

});

/*
|--------------------------------------------------------------------------
| PETUGAS AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.custom', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    
    Route::get('/dashboard', [\App\Http\Controllers\Petugas\DashboardController::class, 'index'])
        ->name('dashboard');

    // Kelola Buku
    Route::resource('buku', BukuController::class);
    
    // Kelola Kategori (opsional)
    Route::resource('kategori', KategoriController::class);
    
    // Kelola Peminjaman
    Route::get('/peminjaman', [\App\Http\Controllers\Petugas\PeminjamanController::class, 'index'])
        ->name('peminjaman.index');
    Route::post('/peminjaman/{id}/konfirmasi-pinjam', [\App\Http\Controllers\Petugas\PeminjamanController::class, 'konfirmasiPeminjaman'])
        ->name('peminjaman.konfirmasi-pinjam');
    Route::post('/peminjaman/{id}/tolak-pinjam', [\App\Http\Controllers\Petugas\PeminjamanController::class, 'tolakPeminjaman'])
        ->name('peminjaman.tolak-pinjam');
    Route::post('/peminjaman/{id}/konfirmasi', [\App\Http\Controllers\Petugas\PeminjamanController::class, 'konfirmasiKembali'])
        ->name('peminjaman.konfirmasi');
    Route::post('/peminjaman/{id}/tolak-pengembalian', [\App\Http\Controllers\Petugas\PeminjamanController::class, 'tolakPengembalian'])
        ->name('peminjaman.tolak-pengembalian');
    Route::delete('/peminjaman/{id}', [\App\Http\Controllers\Petugas\PeminjamanController::class, 'destroy'])
        ->name('peminjaman.destroy');
    
    // Laporan
    Route::get('/laporan', [\App\Http\Controllers\Petugas\LaporanController::class, 'index'])
        ->name('laporan.index');
    Route::get('/laporan/cetak', [\App\Http\Controllers\Petugas\LaporanController::class, 'cetak'])
        ->name('laporan.cetak');

});

/*
|--------------------------------------------------------------------------
| USER AREA (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.custom', 'role:peminjam'])->group(function () {

    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    Route::get('/user/buku/{id}', [UserController::class, 'show'])
        ->name('user.buku.show');

    Route::post('/pinjam/{id}', 
        [UserPeminjamanController::class, 'store']
    )->name('user.peminjaman.store');

    // Riwayat Peminjaman
    Route::get('/user/riwayat', [RiwayatController::class, 'index'])
        ->name('user.riwayat');
    
    Route::post('/user/kembalikan/{id}', [RiwayatController::class, 'kembalikan'])
        ->name('user.kembalikan');

    Route::post('/user/ajukan-ulang/{id}', [UserPeminjamanController::class, 'ajukanUlang'])
        ->name('user.peminjaman.ajukan-ulang');
    
    Route::get('/user/bukti/{id}', [RiwayatController::class, 'bukti'])
        ->name('user.bukti');
    
    // Ulasan dari riwayat peminjaman
    Route::get('/user/riwayat/ulasan/{id}', [RiwayatController::class, 'ulasan'])
        ->name('user.riwayat.ulasan');
    
    Route::post('/user/riwayat/ulasan/{id}', [RiwayatController::class, 'storeUlasan'])
        ->name('user.riwayat.ulasan.store');

    // Ulasan Management
    Route::get('/user/ulasan', [UserUlasanController::class, 'index'])
        ->name('user.ulasan.index');
    
    Route::get('/user/ulasan/create/{buku}', [UserUlasanController::class, 'create'])
        ->name('user.ulasan.create');
    
    Route::post('/user/ulasan', [UserUlasanController::class, 'store'])
        ->name('user.ulasan.store');
    
    Route::get('/user/ulasan/{id}/edit', [UserUlasanController::class, 'edit'])
        ->name('user.ulasan.edit');
    
    Route::put('/user/ulasan/{id}', [UserUlasanController::class, 'update'])
        ->name('user.ulasan.update');
    
    Route::delete('/user/ulasan/{id}', [UserUlasanController::class, 'destroy'])
        ->name('user.ulasan.destroy');

    // Bukti Peminjaman
    Route::get('/user/bukti-peminjaman', [BuktiController::class, 'index'])
        ->name('user.bukti.index');
    
    Route::get('/user/bukti-peminjaman/{id}', [BuktiController::class, 'show'])
        ->name('user.bukti.show');

});

/*
|--------------------------------------------------------------------------
| ULASAN
|--------------------------------------------------------------------------
*/
Route::get('/auth/ulasan_admin', [UlasanController::class, 'index'])
    ->name('auth.ulasan_admin');

Route::delete('/admin/ulasan/{id}', [UlasanController::class, 'destroy'])
    ->name('admin.ulasan.delete');

Route::resource('user', UserController::class);