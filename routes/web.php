<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\GejalaController;
use App\Http\Controllers\Admin\PenyakitController;
use App\Http\Controllers\Admin\BasisAturanController;
use App\Http\Controllers\Admin\KonsultasiAdminController;
use App\Http\Controllers\Admin\UserController;

// ==========================================
// PUBLIC ROUTES
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Konsultasi (public)
Route::get('/konsultasi', [KonsultasiController::class, 'index'])->name('konsultasi.index');
Route::post('/konsultasi/proses', [KonsultasiController::class, 'proses'])->name('konsultasi.proses');
Route::get('/konsultasi/hasil/{id}', [KonsultasiController::class, 'hasil'])->name('konsultasi.hasil');

// API untuk questions (AJAX)
Route::get('/api/questions', [KonsultasiController::class, 'getQuestions'])->name('api.questions');

// ==========================================
// AUTH ROUTES
// ==========================================
Route::get('/login', [LoginController::class, 'showForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// ==========================================
// ADMIN ROUTES (Protected by auth middleware)
// ==========================================
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Gejala CRUD
    Route::get('/gejala', [GejalaController::class, 'index'])->name('gejala.index');
    Route::get('/gejala/create', [GejalaController::class, 'create'])->name('gejala.create');
    Route::post('/gejala', [GejalaController::class, 'store'])->name('gejala.store');
    Route::get('/gejala/{gejala}/edit', [GejalaController::class, 'edit'])->name('gejala.edit');
    Route::put('/gejala/{gejala}', [GejalaController::class, 'update'])->name('gejala.update');
    Route::delete('/gejala/{gejala}', [GejalaController::class, 'destroy'])->name('gejala.destroy');

    // Penyakit CRUD
    Route::get('/penyakit', [PenyakitController::class, 'index'])->name('penyakit.index');
    Route::get('/penyakit/create', [PenyakitController::class, 'create'])->name('penyakit.create');
    Route::post('/penyakit', [PenyakitController::class, 'store'])->name('penyakit.store');
    Route::get('/penyakit/{penyakit}/edit', [PenyakitController::class, 'edit'])->name('penyakit.edit');
    Route::put('/penyakit/{penyakit}', [PenyakitController::class, 'update'])->name('penyakit.update');
    Route::delete('/penyakit/{penyakit}', [PenyakitController::class, 'destroy'])->name('penyakit.destroy');

    // Basis Aturan CRUD
    Route::get('/aturan', [BasisAturanController::class, 'index'])->name('aturan.index');
    Route::get('/aturan/create', [BasisAturanController::class, 'create'])->name('aturan.create');
    Route::post('/aturan', [BasisAturanController::class, 'store'])->name('aturan.store');
    Route::get('/aturan/{aturan}', [BasisAturanController::class, 'show'])->name('aturan.show');
    Route::get('/aturan/{aturan}/edit', [BasisAturanController::class, 'edit'])->name('aturan.edit');
    Route::put('/aturan/{aturan}', [BasisAturanController::class, 'update'])->name('aturan.update');
    Route::delete('/aturan/{aturan}', [BasisAturanController::class, 'destroy'])->name('aturan.destroy');

    // Konsultasi Admin
    Route::get('/konsultasi', [KonsultasiAdminController::class, 'index'])->name('konsultasi.index');
    Route::get('/konsultasi/{konsultasi}', [KonsultasiAdminController::class, 'show'])->name('konsultasi.show');
    Route::delete('/konsultasi/{konsultasi}', [KonsultasiAdminController::class, 'destroy'])->name('konsultasi.destroy');

    // User CRUD
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/user', [UserController::class, 'store'])->name('user.store');
    Route::delete('/user/{user}', [UserController::class, 'destroy'])->name('user.destroy');
});
