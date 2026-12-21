<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate;

/**
 * Pengganti `auth:sanctum` untuk rute API.
 *
 * Mengapa perlu? Laravel mengurutkan ulang middleware menurut daftar prioritas internal,
 * dan Authenticate selalu didorong ke depan. Akibatnya middleware biasa (mis. ForceJsonResponse)
 * baru berjalan SETELAH Authenticate menolak request, sehingga request tanpa header
 * "Accept: application/json" (misalnya dari address bar browser) di-redirect ke rute 'login'
 * yang tidak ada -> error 500.
 *
 * Kelas ini mewarisi Authenticate (urutannya tetap benar) tetapi memaksa respons JSON
 * di dalam dirinya sendiri, sehingga hasilnya selalu 401 {"message":"Unauthenticated."}.
 */
class AuthenticateApi extends Authenticate
{
    public function handle($request, Closure $next, ...$guards)
    {
        $request->headers->set('Accept', 'application/json');

        return parent::handle($request, $next, ...($guards ?: ['sanctum']));
    }
}
