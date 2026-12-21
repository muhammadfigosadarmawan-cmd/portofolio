<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Memaksa semua request API diperlakukan sebagai "Accept: application/json".
 *
 * Tanpa ini, request tanpa header Accept yang ditolak middleware auth:sanctum akan
 * di-redirect ke halaman login (atau error 500 bila rute 'login' tidak ada), bukan 401 JSON.
 * Dengan middleware ini, penguji yang lupa menambahkan header Accept tetap mendapat
 * 401 Unauthenticated / 422 JSON yang benar.
 */
class ForceJsonResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('Accept', 'application/json');

        return $next($request);
    }
}
