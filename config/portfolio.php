<?php

return [

    // Data profil statis untuk tampilan (judul loader dan tautan sosial).
    // Keahlian, proyek, pengalaman, dan sertifikat TIDAK lagi di sini: dibaca dari database
    // lewat API (lihat database/seeders/PortfolioSeeder.php dan public/js/portfolio.js).
    'profile' => [
        'name'            => 'Muhammad Figo Darmawan',
        'email'           => env('PORTFOLIO_EMAIL', 'EMAIL_KAMU'),
        'github'          => env('PORTFOLIO_GITHUB', 'https://github.com/muhammadfigosadarmawan-cmd'),
        'github_label'    => env('PORTFOLIO_GITHUB_LABEL', 'github.com/muhammadfigosadarmawan-cmd'),
        'github_username' => env('PORTFOLIO_GITHUB_USER', 'muhammadfigosadarmawan-cmd'),
        'linkedin'        => env('PORTFOLIO_LINKEDIN', 'https://www.linkedin.com/'),
        'location'        => 'Lampung, Indonesia',
    ],
];
