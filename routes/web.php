<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\NilaiController;

// Halaman utama
Route::get('/', [AuthController::class, 'showLogin']);

// Login
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Home & Profile
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/profile', [HomeController::class, 'profile'])->name('profile');

// Route tambahan
Route::get('/user/{nama}', function ($nama) {
    return "Halo, " . $nama;
});

Route::get('/profile/{nama?}', function ($nama = "Guest") {
    return "Profile: " . $nama;
});

// CRUD Mahasiswa
Route::prefix('mahasiswa')->group(function () {
    Route::get('/', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::get('/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');
    Route::post('/', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
    Route::get('/{mahasiswa}', [MahasiswaController::class, 'show'])->name('mahasiswa.show');
    Route::get('/{mahasiswa}/edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
    Route::put('/{mahasiswa}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
    Route::delete('/{mahasiswa}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
});

// CRUD Nilai
Route::prefix('nilai')->group(function () {
    Route::get('/', [NilaiController::class, 'index'])->name('nilai.index');
    Route::get('/create', [NilaiController::class, 'create'])->name('nilai.create');
    Route::post('/', [NilaiController::class, 'store'])->name('nilai.store');
    Route::get('/{nilai}', [NilaiController::class, 'show'])->name('nilai.show');
    Route::get('/{nilai}/edit', [NilaiController::class, 'edit'])->name('nilai.edit');
    Route::put('/{nilai}', [NilaiController::class, 'update'])->name('nilai.update');
    Route::delete('/{nilai}', [NilaiController::class, 'destroy'])->name('nilai.destroy');
});