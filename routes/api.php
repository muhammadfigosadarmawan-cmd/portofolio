<?php

use App\Http\Controllers\Api\PortfolioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Portofolio Publik (Latihan 5a)
|--------------------------------------------------------------------------
| Semua rute di sini otomatis mendapat prefix "/api" dan middleware "api"
| (stateless: tanpa session, tanpa CSRF).
|
| URL lengkap contoh:
|   http://127.0.0.1:8000/api/portfolio/profile
|   http://127.0.0.1:8000/api/portfolio/projects?featured=true&per_page=6
|--------------------------------------------------------------------------
*/

// Endpoint READ-ONLY (GET) dan tidak memerlukan autentikasi.
Route::prefix('portfolio')->name('portfolio.')->group(function () {
    Route::get('/profile',         [PortfolioController::class, 'profile'])->name('profile');
    Route::get('/skills',          [PortfolioController::class, 'skills'])->name('skills');
    Route::get('/projects',        [PortfolioController::class, 'projects'])->name('projects');
    Route::get('/projects/{slug}', [PortfolioController::class, 'projectDetail'])->name('projectDetail');
    Route::get('/experiences',     [PortfolioController::class, 'experiences'])->name('experiences');
    Route::get('/certificates',    [PortfolioController::class, 'certificates'])->name('certificates');
});
