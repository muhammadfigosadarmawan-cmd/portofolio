<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * `php artisan migrate --seed` / `migrate:fresh --seed` mengisi data portofolio
     * (profil, 15 keahlian, 3 proyek, 3 pengalaman, 2 sertifikat) lewat PortfolioSeeder.
     */
    public function run(): void
    {
        $this->call(PortfolioSeeder::class);
    }
}
