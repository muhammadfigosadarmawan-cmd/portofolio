<?php

use App\Http\Controllers\Api\PortfolioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Portofolio Publik
|--------------------------------------------------------------------------
| Semua rute di sini otomatis mendapat prefix "/api" dan middleware "api"
| (stateless: tanpa session, tanpa CSRF).
|
|   GET  /api/portfolio/profile | skills | projects | projects/{slug} | experiences | certificates
|   POST /api/portfolio/messages   (Latihan 5b: validasi FormRequest + throttle)
|--------------------------------------------------------------------------
*/

Route::prefix('portfolio')->name('portfolio.')->group(function () {
    // --- 1. Endpoint Publik (READ-ONLY / GET) ---
    Route::get('/profile',         [PortfolioController::class, 'profile'])->name('profile');
    Route::get('/skills',          [PortfolioController::class, 'skills'])->name('skills');
    Route::get('/projects',        [PortfolioController::class, 'projects'])->name('projects');
    Route::get('/projects/{slug}', [PortfolioController::class, 'projectDetail'])->name('projectDetail');
    Route::get('/experiences',     [PortfolioController::class, 'experiences'])->name('experiences');
    Route::get('/certificates',    [PortfolioController::class, 'certificates'])->name('certificates');

    // --- 2. Endpoint Publik (MUTATION / POST) ---
    // throttle:5,1 = maksimal 5 request per 1 menit per IP (lebih dari itu -> 429 Too Many Requests).
    Route::post('/messages', [PortfolioController::class, 'storeMessage'])
        ->middleware('throttle:5,1')
        ->name('messages.store');
});
