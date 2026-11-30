<?php

return [

    'profile' => [
        'name'         => 'Muhammad Figo Darmawan',
        'email'        => env('PORTFOLIO_EMAIL', 'EMAIL_KAMU'),
        'github'       => env('PORTFOLIO_GITHUB', 'https://github.com/'),
        'github_label' => env('PORTFOLIO_GITHUB_LABEL', 'github.com/username'),
        'linkedin'     => env('PORTFOLIO_LINKEDIN', 'https://www.linkedin.com/'),
        'location'     => 'Lampung, Indonesia',
        'npm'          => env('PORTFOLIO_NPM', '24312202'),
    ],

    // Panel "API Status" (bukti pengerjaan Latihan 5a). Set false di .env setelah dinilai:
    //   PORTFOLIO_SHOW_API_STATUS=false
    'show_api_status' => env('PORTFOLIO_SHOW_API_STATUS', true),

    // icon = nama Material Symbols; color/bar = kelas Tailwind (token tema Stitch)
    'skills' => [
        [
            'icon' => 'terminal', 'color' => 'text-primary',
            'bar' => 'from-primary to-primary-container',
            'title' => 'Frontend Development',
            'description' => 'Membuat struktur dan tampilan halaman web.',
            'tags' => [
                ['label' => 'HTML5', 'highlight' => false],
                ['label' => 'CSS3', 'highlight' => false],
                ['label' => 'Tailwind CSS', 'highlight' => true],
                ['label' => 'JavaScript', 'highlight' => false],
            ],
            'level' => 75, 'caption' => 'Sedang dikembangkan',
        ],
        [
            'icon' => 'dns', 'color' => 'text-tertiary',
            'bar' => 'from-tertiary-container to-tertiary',
            'title' => 'Backend Development',
            'description' => 'Mempelajari logika aplikasi dan pemrosesan data.',
            'tags' => [
                ['label' => 'PHP', 'highlight' => false],
                ['label' => 'Laravel', 'highlight' => true],
            ],
            'level' => 45, 'caption' => 'Dalam proses belajar',
        ],
        [
            'icon' => 'database', 'color' => 'text-secondary',
            'bar' => 'from-secondary-container to-secondary',
            'title' => 'Database & Data',
            'description' => 'Mengenal penyimpanan dan pengelolaan data.',
            'tags' => [
                ['label' => 'MySQL', 'highlight' => true],
                ['label' => 'SQL dasar', 'highlight' => false],
            ],
            'level' => 45, 'caption' => 'Dalam proses belajar',
        ],
        [
            'icon' => 'design_services', 'color' => 'text-surface-tint',
            'bar' => 'from-primary to-surface-tint',
            'title' => 'UI/UX & Tools',
            'description' => 'Alat bantu untuk desain dan pengembangan.',
            'tags' => [
                ['label' => 'VS Code', 'highlight' => false],
                ['label' => 'Git', 'highlight' => false],
                ['label' => 'GitHub', 'highlight' => false],
                ['label' => 'Figma', 'highlight' => false],
                ['label' => 'Postman', 'highlight' => false],
            ],
            'level' => 65, 'caption' => 'Sedang dikembangkan',
        ],
    ],

    // art = one|two|three (ilustrasi mockup di partials/projects.blade.php)
    'projects' => [
        [
            'category' => 'mobile', 'art' => 'one',
            'art_label' => 'Ilustrasi antarmuka aplikasi layanan jasa',
            'meta' => 'Mobile App',
            'title' => 'Tukangin — Aplikasi Layanan Jasa',
            'description' => 'Konsep aplikasi untuk membantu pengguna menemukan layanan perbaikan rumah dan mengirim detail pemesanan.',
            'tags' => ['Flutter', 'Dart', 'UI Design'],
            'demo_label' => 'Demo', 'demo_url' => '#kontak',
            'accent' => [
                'pill' => 'bg-tertiary-container/20 text-tertiary',
                'btn'  => 'bg-gradient-to-r from-primary-container to-tertiary-container',
            ],
        ],
        [
            'category' => 'design', 'art' => 'two',
            'art_label' => 'Ilustrasi lampu untuk konsep aplikasi penjualan',
            'meta' => 'UI/UX & Prototyping',
            'title' => 'Konsep Aplikasi Penjualan Lampu',
            'description' => 'Eksplorasi tampilan aplikasi penjualan dengan fokus pada navigasi yang jelas dan pengalaman pengguna.',
            'tags' => ['Figma', 'Wireframe', 'Prototype'],
            'demo_label' => 'Demo', 'demo_url' => '#kontak',
            'accent' => [
                'pill' => 'bg-primary-container/20 text-primary',
                'btn'  => 'bg-primary-container',
            ],
        ],
        [
            'category' => 'web', 'art' => 'three',
            'art_label' => 'Ilustrasi halaman web portofolio',
            'meta' => 'Web Development',
            'title' => 'Website Portofolio Personal',
            'description' => 'Landing page responsif untuk memperkenalkan profil, menampilkan keahlian, proyek, dan informasi kontak.',
            'tags' => ['Laravel', 'Tailwind CSS', 'JavaScript'],
            'demo_label' => 'Live Preview', 'demo_url' => '#beranda',
            'accent' => [
                'pill' => 'bg-secondary-container/20 text-secondary',
                'btn'  => 'bg-gradient-to-r from-primary-container to-secondary-container',
            ],
        ],
    ],

    // color = kelas teks untuk tanggal & titik timeline
    'timeline' => [
        [
            'date' => 'Saat ini', 'type' => 'PENDIDIKAN', 'color' => 'text-primary',
            'title' => 'S1 Informatika',
            'subtitle' => 'Universitas Teknokrat Indonesia · Lampung',
            'description' => 'Mempelajari dasar pemrograman, pengembangan aplikasi, basis data, analisis sistem, dan teknologi informasi melalui perkuliahan serta tugas proyek.',
        ],
        [
            'date' => 'Proyek perkuliahan', 'type' => 'PROYEK AKADEMIK', 'color' => 'text-tertiary',
            'title' => 'Pengembangan Aplikasi Mobile',
            'subtitle' => 'Proyek pembelajaran Flutter',
            'description' => 'Menyusun antarmuka aplikasi, mengorganisasi kode berdasarkan folder, dan mempelajari alur data pada fitur profil serta pemesanan jasa.',
        ],
        [
            'date' => 'Proyek perkuliahan', 'type' => 'DESAIN & PROTOTIPE', 'color' => 'text-secondary',
            'title' => 'UI/UX dan Konsep Produk Digital',
            'subtitle' => 'Proyek pembelajaran desain',
            'description' => 'Mengembangkan ide, wireframe, dan konsep visual untuk aplikasi dengan mempertimbangkan kebutuhan pengguna.',
        ],
    ],

    // color = kelas latar+teks untuk kotak ikon
    'certificates' => [
        [
            'icon' => 'workspace_premium', 'color' => 'bg-primary-container/20 text-primary',
            'year' => 'DATA PERLU DILENGKAPI',
            'title' => 'Sertifikat Pelatihan / Kursus 1',
            'issuer' => 'Isi nama lembaga penerbit',
            'description' => 'Ganti bagian ini dengan nama pelatihan dan keterampilan yang dipelajari.',
        ],
        [
            'icon' => 'auto_awesome', 'color' => 'bg-tertiary/20 text-tertiary',
            'year' => 'DATA PERLU DILENGKAPI',
            'title' => 'Sertifikat Seminar / Kursus 2',
            'issuer' => 'Isi nama lembaga penerbit',
            'description' => 'Ganti bagian ini dengan kegiatan, penyelenggara, dan tahun yang sesuai.',
        ],
    ],
];
