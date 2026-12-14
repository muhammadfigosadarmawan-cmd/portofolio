<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

// Halaman portofolio. Pengiriman pesan kontak kini lewat API: POST /api/portfolio/messages (routes/api.php).
Route::get('/', [PortfolioController::class, 'index'])->name('home');
