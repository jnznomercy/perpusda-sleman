<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route untuk menampilkan halaman welcome
Route::get('/welcome', function () {
    return view('welcome');
});

// Route untuk menampilkan nama mahasiswa
Route::get('/nama', function () {
    return 'Achmad Jhanu Bintang';
});

// Route untuk menampilkan NIM mahasiswa
Route::get('/nim', function () {
    return '5250411206';
});

// Route untuk menampilkan nama kelas
Route::get('/kelas', function () {
    return 'Kelas PWeb KSI';
});

Route::middleware('auth')->group(function () {
    // Route untuk menampilkan halaman beranda / dashboard
    Route::get('/beranda', [BerandaController::class, 'beranda'])->name('beranda');
    Route::get('/dashboard', [BerandaController::class, 'dashboard'])->name('dashboard');

    // Route untuk menampilkan dan mengelola koleksi buku
    Route::get('/buku', [BukuController::class, 'index'])->name('buku');
    Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
    Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
    Route::get('/buku/{buku}/cover/download', [BukuController::class, 'downloadCover'])->name('buku.cover.download');
    Route::get('/buku/{buku}', [BukuController::class, 'show']);
    Route::get('/buku/{buku}/edit', [BukuController::class, 'edit'])->name('buku.edit');
    Route::put('/buku/{buku}', [BukuController::class, 'update'])->name('buku.update');
    Route::delete('/buku/{buku}', [BukuController::class, 'destroy'])->name('buku.destroy');

    // Route untuk menampilkan halaman tentang kami
    Route::get('/tentang-kami', [BerandaController::class, 'tentangKami'])->name('tentang-kami');

    Route::match(['get', 'post'], '/logout', [AuthController::class, 'destroy'])->name('logout');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'auth'])->name('login.store');
