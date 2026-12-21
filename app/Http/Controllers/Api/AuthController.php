<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * POST /api/login
     * Validasi kredensial lalu menerbitkan Bearer Token (Laravel Sanctum).
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Alamat email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $user = User::where('email', $request->email)->first();

        // Pesan sengaja sama untuk "email tidak ada" dan "password salah" (tidak membocorkan akun mana yang valid).
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kombinasi email dan kata sandi tidak cocok dengan data kami.',
            ], 401);
        }

        // Opsional: batasi 1 sesi login dengan mencabut token lama.
        // $user->tokens()->delete();

        $token = $user->createToken('admin-portfolio-token')->plainTextToken;

        return response()->json([
            'status'  => 'success',
            'message' => 'Login berhasil! Selamat datang kembali.',
            'data'    => [
                'user'       => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email],
                'token'      => $token,
                'token_type' => 'Bearer',
            ],
        ], 200);
    }

    /**
     * POST /api/logout  (wajib auth:sanctum)
     * Mencabut token yang dipakai pada request ini.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Logout berhasil. Sesi token Anda telah dicabut.',
        ], 200);
    }

    /**
     * GET /api/me  (wajib auth:sanctum)
     * Profil admin yang sedang login.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'status' => 'success',
            'data'   => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email],
        ], 200);
    }
}
