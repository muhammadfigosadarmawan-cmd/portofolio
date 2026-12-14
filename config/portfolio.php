<?php

return [

    // Data profil statis untuk tampilan (judul loader, tautan sosial, panel API Status).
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
        'npm'             => env('PORTFOLIO_NPM', '24312202'),
    ],

    // Panel "API Status" (bukti pengerjaan Latihan 5a). Set false di .env setelah dinilai:
    //   PORTFOLIO_SHOW_API_STATUS=false
    'show_api_status' => env('PORTFOLIO_SHOW_API_STATUS', true),
];
