<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

// Halaman portofolio publik.
Route::get('/', [PortfolioController::class, 'index'])->name('home');

// Panel admin: halaman hanyalah kerangka HTML; keamanan dijaga token Sanctum di sisi API
// (tanpa token, semua data admin ditolak 401 dan JavaScript mengarahkan kembali ke login).
Route::view('/admin/login', 'admin.login')->name('admin.login');
Route::view('/admin/dashboard', 'admin.dashboard')->name('admin.dashboard');
