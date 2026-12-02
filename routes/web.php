<?php

use App\Http\Controllers\AsetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GangguanController;
use App\Http\Controllers\StatusLayananController;
use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\WilayahController;
use Illuminate\Support\Facades\Route;

// =========================================================
// PUBLIK: BOLEH DIBUKA TANPA LOGIN (TAMU)
// =========================================================
Route::view('/', 'templates.dashboard')->name('home');
Route::view('/dashboard', 'templates.dashboard')->name('dashboard');
// Tugas W11: Consume API Wilayah Indonesia (Publik)
Route::get('/wilayah', [WilayahController::class, 'index']);
// Modul C: Daftar Knowledge Base / FAQ (Ryan - Publik)
Route::get('/faq', [FaqController::class, 'daftar'])->name('faq.daftar');

// Modul A: Gangguan & Status Layanan (Hasna - Publik)
Route::get('/kategori', [GangguanController::class, 'daftar'])->name('kategori.index');
Route::get('/daftar-gangguan', [GangguanController::class, 'daftar'])->name('gangguan.daftar');
Route::get('/status-layanan', [StatusLayananController::class, 'index'])->name('status.layanan');

// Modul D: Departemen & Aset PC (Epan - Publik)
Route::get('/aset', [AsetController::class, 'index'])->name('aset.index');
Route::get('/aset-list', [AsetController::class, 'index'])->name('aset.list');
Route::get('/departemen', [DepartemenController::class, 'index'])->name('departemen.index');

// =========================================================
// HANYA UNTUK YANG BELUM LOGIN (GUEST)
// =========================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

// =========================================================
// HANYA UNTUK YANG SUDAH LOGIN (AUTH)
// =========================================================
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ---------------------------------------------------------
    // MODUL C: KNOWLEDGE BASE / FAQ (RYAN)
    // ---------------------------------------------------------
    Route::get('/faq/tambah', [FaqController::class, 'create'])
        ->can('kelola-faq-baru')
        ->name('faq.create');
    Route::post('/faq', [FaqController::class, 'store'])
        ->can('kelola-faq-baru')
        ->name('faq.store');

    Route::middleware('role:admin,teknisi')->group(function () {
        Route::get('/faq/{faq}/edit', [FaqController::class, 'edit'])
            ->can('update', 'faq')
            ->name('faq.edit');
        Route::put('/faq/{faq}', [FaqController::class, 'update'])
            ->can('update', 'faq')
            ->name('faq.update');
    });

    Route::delete('/faq/{faq}', [FaqController::class, 'destroy'])
        ->middleware('role:admin')
        ->can('delete', 'faq')
        ->name('faq.destroy');

    // ---------------------------------------------------------
    // MODUL B: TEKNISI & SUPPORT STAFF (TIAN)
    // ---------------------------------------------------------
    Route::get('/teknisi', [TeknisiController::class, 'daftar'])->name('teknisi.index');
    Route::get('/daftar-teknisi', [TeknisiController::class, 'daftar'])->name('teknisi.daftar');

    Route::middleware('role:admin')->group(function () {
        Route::get('/tambah-teknisi', [TeknisiController::class, 'tambah'])->name('teknisi.tambah');
        Route::post('/teknisi', [TeknisiController::class, 'store'])->name('teknisi.store');
        Route::delete('/teknisi/{teknisi}', [TeknisiController::class, 'destroy'])->name('teknisi.destroy');
    });

    Route::middleware('role:admin,teknisi')->group(function () {
        Route::get('/teknisi/{teknisi}/edit', [TeknisiController::class, 'edit'])->name('teknisi.edit');
        Route::put('/teknisi/{teknisi}', [TeknisiController::class, 'update'])->name('teknisi.update');
    });

    // ---------------------------------------------------------
    // MODUL A: GANGGUAN & STATUS LAYANAN (HASNA)
    // ---------------------------------------------------------
    Route::get('/gangguan', [GangguanController::class, 'index'])->name('gangguan.index');
    Route::post('/gangguan', [GangguanController::class, 'store'])->name('gangguan.store');
    Route::get('/gangguan/{gangguan}/edit', [GangguanController::class, 'edit'])->name('gangguan.edit');
    Route::put('/gangguan/{gangguan}', [GangguanController::class, 'update'])->name('gangguan.update');
    Route::delete('/gangguan/{gangguan}', [GangguanController::class, 'destroy'])->name('gangguan.destroy');

    // ---------------------------------------------------------
    // MODUL D: DEPARTEMEN & ASET PC (EPAN)
    // ---------------------------------------------------------
    Route::middleware('role:admin')->group(function () {
        Route::get('/departemen/create', [DepartemenController::class, 'create'])->name('departemen.create');
        Route::post('/departemen', [DepartemenController::class, 'store'])->name('departemen.store');
        Route::get('/departemen/{departemen}/edit', [DepartemenController::class, 'edit'])->name('departemen.edit');
        Route::put('/departemen/{departemen}', [DepartemenController::class, 'update'])->name('departemen.update');
        Route::delete('/departemen/{departemen}', [DepartemenController::class, 'destroy'])->name('departemen.destroy');

        Route::get('/aset/create', [AsetController::class, 'create'])->name('aset.create');
        Route::post('/aset', [AsetController::class, 'store'])->name('aset.store');
        Route::get('/aset/{aset}/edit', [AsetController::class, 'edit'])->name('aset.edit');
        Route::put('/aset/{aset}', [AsetController::class, 'update'])->name('aset.update');
        Route::delete('/aset/{aset}', [AsetController::class, 'destroy'])->name('aset.destroy');
    });

    Route::middleware('role:admin,teknisi')->group(function () {
        Route::get('/aset/{aset}/kondisi', [AsetController::class, 'editKondisi'])->name('aset.kondisi.edit');
        Route::patch('/aset/{aset}/kondisi', [AsetController::class, 'updateKondisi'])->name('aset.kondisi.update');
    });
});

// Detail Aset ditaruh paling bawah agar tidak menabrak '/aset/create'
Route::get('/aset/{aset}', [AsetController::class, 'show'])->name('aset.show');
