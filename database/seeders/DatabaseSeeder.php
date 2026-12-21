<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * `php artisan migrate:fresh --seed` membuat akun admin demo + seluruh data portofolio.
     */
    public function run(): void
    {
        // Akun admin default untuk pengujian & penilaian (Latihan 7).
        // PRODUKSI: ganti lewat .env (ADMIN_EMAIL / ADMIN_PASSWORD) — jangan pakai password demo di server publik.
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@demo.com')],
            [
                'name'     => 'Administrator Portofolio',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password123')),
            ]
        );

        $this->call(PortfolioSeeder::class);
    }
}
