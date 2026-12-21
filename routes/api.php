<?php

use App\Http\Controllers\Api\AdminProjectController;
use App\Http\Controllers\Api\AdminSkillController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PortfolioController;
use App\Http\Middleware\AuthenticateApi;
use App\Http\Middleware\ForceJsonResponse;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Portofolio
|--------------------------------------------------------------------------
| Semua rute otomatis berprefix "/api", stateless (tanpa session/CSRF), dan
| dibungkus ForceJsonResponse supaya kesalahan selalu berupa JSON (401/422/404).
|
| 1. PUBLIK  : GET data portofolio, POST pesan kontak, POST login
| 2. PROTEKSI: AuthenticateApi / Sanctum (wajib header "Authorization: Bearer <token>")
|--------------------------------------------------------------------------
*/

Route::middleware(ForceJsonResponse::class)->group(function () {

    // ===== 1. RUTE PUBLIK =====
    Route::prefix('portfolio')->name('portfolio.')->group(function () {
        Route::get('/profile',         [PortfolioController::class, 'profile'])->name('profile');
        Route::get('/skills',          [PortfolioController::class, 'skills'])->name('skills');
        Route::get('/projects',        [PortfolioController::class, 'projects'])->name('projects');
        Route::get('/projects/{slug}', [PortfolioController::class, 'projectDetail'])->name('projectDetail');
        Route::get('/experiences',     [PortfolioController::class, 'experiences'])->name('experiences');
        Route::get('/certificates',    [PortfolioController::class, 'certificates'])->name('certificates');

        // throttle:5,1 = maksimal 5 pesan per menit per IP (Latihan 5b)
        Route::post('/messages', [PortfolioController::class, 'storeMessage'])
            ->middleware('throttle:5,1')
            ->name('messages.store');
    });

    // Login admin. throttle:10,1 = batas 10 percobaan/menit per IP (mencegah tebak-tebak password).
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('api.login');

    // ===== 2. RUTE TERPROTEKSI (Sanctum) =====
    // AuthenticateApi = auth:sanctum + paksa respons JSON (lihat penjelasan di kelas tersebut).
    Route::middleware(AuthenticateApi::class)->group(function () {
        Route::get('/me',      [AuthController::class, 'me'])->name('api.me');
        Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');

        Route::prefix('admin')->name('api.admin.')->group(function () {
            // CRUD Proyek
            Route::get('/projects',          [AdminProjectController::class, 'index'])->name('projects.index');
            Route::post('/projects',         [AdminProjectController::class, 'store'])->name('projects.store');
            Route::get('/projects/{id}',     [AdminProjectController::class, 'show'])->name('projects.show');
            Route::match(['put', 'patch'], '/projects/{id}', [AdminProjectController::class, 'update'])->name('projects.update');
            Route::delete('/projects/{id}',  [AdminProjectController::class, 'destroy'])->name('projects.destroy');

            // CRUD Keahlian
            Route::get('/skills',            [AdminSkillController::class, 'index'])->name('skills.index');
            Route::post('/skills',           [AdminSkillController::class, 'store'])->name('skills.store');
            Route::get('/skills/{id}',       [AdminSkillController::class, 'show'])->name('skills.show');
            Route::match(['put', 'patch'], '/skills/{id}', [AdminSkillController::class, 'update'])->name('skills.update');
            Route::delete('/skills/{id}',    [AdminSkillController::class, 'destroy'])->name('skills.destroy');
        });
    });
});
