<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;

/**
 * Mengisi data portofolio awal sesuai skema Latihan 4b.
 * Aman dijalankan berulang kali (updateOrCreate / sync, bukan insert buta).
 *
 *   php artisan db:seed --class=PortfolioSeeder
 */
class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Profil ----------
        Profile::updateOrCreate(
            ['full_name' => 'Muhammad Figo Darmawan'],
            [
                'headline'  => 'Informatics Student | Aspiring Web & Mobile Developer',
                'bio'       => 'Mahasiswa S1 Informatika Universitas Teknokrat Indonesia yang tertarik pada pengembangan web, desain antarmuka, dan teknologi yang dapat membantu menyelesaikan masalah sehari-hari.',
                'photo'     => 'foto-figo.jpg',   // public/images/foto-figo.jpg
                'cv_file'   => 'cv-figo.pdf',     // public/cv-figo.pdf
                'github'    => config('portfolio.profile.github', 'https://github.com/'),
                'linkedin'  => config('portfolio.profile.linkedin', 'https://www.linkedin.com/'),
                'email'     => config('portfolio.profile.email', 'EMAIL_KAMU'),
                'instagram' => null,
            ]
        );

        // ---------- Skill ----------
        // category hanya boleh: Frontend, Backend, Database, Tools (enum di tabel skills).
        // level = gambaran belajar per kategori seperti di halaman portofolio; ubah sesuai kondisimu.
        $skills = [
            ['HTML5',        'Frontend', 75],
            ['CSS3',         'Frontend', 75],
            ['Tailwind CSS', 'Frontend', 75],
            ['JavaScript',   'Frontend', 75],
            ['Flutter',      'Frontend', 45],   // enum belum punya kategori Mobile
            ['Dart',         'Frontend', 45],
            ['PHP',          'Backend',  45],
            ['Laravel',      'Backend',  45],
            ['MySQL',        'Database', 45],
            ['SQL dasar',    'Database', 45],
            ['VS Code',      'Tools',    65],
            ['Git',          'Tools',    65],
            ['GitHub',       'Tools',    65],
            ['Figma',        'Tools',    65],
            ['Postman',      'Tools',    65],
        ];

        foreach ($skills as [$name, $category, $level]) {
            Skill::updateOrCreate(['name' => $name], ['category' => $category, 'level' => $level]);
        }

        $skillId = fn (string $name) => Skill::where('name', $name)->value('id');

        // ---------- Proyek + relasi skill (tabel pivot project_skill) ----------
        $github = config('portfolio.profile.github', 'https://github.com/');

        $projects = [
            [
                'slug'        => 'tukangin-aplikasi-layanan-jasa',
                'title'       => 'Tukangin — Aplikasi Layanan Jasa',
                'description' => 'Konsep aplikasi untuk membantu pengguna menemukan layanan perbaikan rumah dan mengirim detail pemesanan.',
                'category'    => 'mobile',
                'tech_stack'  => 'Flutter, Dart, UI Design',
                'is_featured' => true,
                'skills'      => ['Flutter', 'Dart', 'Figma'],
            ],
            [
                'slug'        => 'konsep-aplikasi-penjualan-lampu',
                'title'       => 'Konsep Aplikasi Penjualan Lampu',
                'description' => 'Eksplorasi tampilan aplikasi penjualan dengan fokus pada navigasi yang jelas dan pengalaman pengguna.',
                'category'    => 'design',
                'tech_stack'  => 'Figma, Wireframe, Prototype',
                'is_featured' => false,
                'skills'      => ['Figma'],
            ],
            [
                'slug'        => 'website-portofolio-personal',
                'title'       => 'Website Portofolio Personal',
                'description' => 'Landing page responsif untuk memperkenalkan profil, menampilkan keahlian, proyek, dan informasi kontak.',
                'category'    => 'web',
                'tech_stack'  => 'Laravel, Tailwind CSS, JavaScript',
                'is_featured' => true,
                'skills'      => ['Laravel', 'Tailwind CSS', 'JavaScript'],
            ],
        ];

        foreach ($projects as $data) {
            $project = Project::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title'       => $data['title'],
                    'description' => $data['description'],
                    'thumbnail'   => null,
                    'category'    => $data['category'],
                    'tech_stack'  => $data['tech_stack'],
                    'demo_url'    => null,
                    'repo_url'    => $github,
                    'is_featured' => $data['is_featured'],
                ]
            );

            $project->skills()->sync(array_map($skillId, $data['skills']));
        }

        // ---------- Pengalaman ----------
        // type hanya boleh 'education' / 'work'. `period` sengaja tanpa tahun karangan:
        // ganti dengan periode yang sebenarnya (mis. "2024 - Sekarang").
        $experiences = [
            [
                'type'        => 'education',
                'title'       => 'S1 Informatika',
                'institution' => 'Universitas Teknokrat Indonesia',
                'period'      => 'Saat ini',
                'description' => 'Mempelajari dasar pemrograman, pengembangan aplikasi, basis data, analisis sistem, dan teknologi informasi melalui perkuliahan serta tugas proyek.',
                'order'       => 1,
            ],
            [
                'type'        => 'education',
                'title'       => 'Pengembangan Aplikasi Mobile',
                'institution' => 'Proyek pembelajaran Flutter',
                'period'      => 'Proyek perkuliahan',
                'description' => 'Menyusun antarmuka aplikasi, mengorganisasi kode berdasarkan folder, dan mempelajari alur data pada fitur profil serta pemesanan jasa.',
                'order'       => 2,
            ],
            [
                'type'        => 'education',
                'title'       => 'UI/UX dan Konsep Produk Digital',
                'institution' => 'Proyek pembelajaran desain',
                'period'      => 'Proyek perkuliahan',
                'description' => 'Mengembangkan ide, wireframe, dan konsep visual untuk aplikasi dengan mempertimbangkan kebutuhan pengguna.',
                'order'       => 3,
            ],
        ];

        foreach ($experiences as $data) {
            Experience::updateOrCreate(
                ['title' => $data['title'], 'institution' => $data['institution']],
                $data
            );
        }

        // ---------- Sertifikat (PLACEHOLDER — ganti dengan sertifikat yang benar-benar dimiliki) ----------
        $certificates = [
            ['name' => 'Sertifikat Pelatihan / Kursus 1', 'issuer' => 'Isi nama lembaga penerbit'],
            ['name' => 'Sertifikat Seminar / Kursus 2',   'issuer' => 'Isi nama lembaga penerbit'],
        ];

        foreach ($certificates as $data) {
            Certificate::updateOrCreate(
                ['name' => $data['name']],
                ['issuer' => $data['issuer'], 'year' => null, 'credential_url' => null]
            );
        }
    }
}
