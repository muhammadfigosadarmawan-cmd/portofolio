<?php
namespace Database\Seeders;
use App\Models\{Profile, Skill, Project, Experience, Certificate};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        Profile::create([
            'full_name' => 'Muhammad Figo Darmawan',
            'headline'  => 'Informatics Student | Aspiring Full-Stack Developer',
            'bio'       => 'Mahasiswa Informatika yang antusias di bidang pengembangan web. Fokus pada ekosistem Laravel dan frontend modern dengan Tailwind CSS. Bercita-cita menjadi Full-Stack Developer profesional.',
            'github'    => 'https://github.com/budisantoso',
            'linkedin'  => 'https://linkedin.com/in/budisantoso',
            'email'     => 'budi@example.com',
            'instagram' => 'https://instagram.com/budisantoso',
        ]);

        $skills = [
            ['HTML5','Frontend',95], ['CSS3 & Tailwind','Frontend',90],
            ['JavaScript','Frontend',80], ['PHP','Backend',85],
            ['Laravel','Backend',80], ['MySQL','Database',85],
            ['Git & GitHub','Tools',85], ['Figma','Tools',70],
        ];
        foreach ($skills as [$n,$c,$l]) {
            Skill::create(['name'=>$n,'category'=>$c,'level'=>$l]);
        }

        Project::create([
            'title' => 'Sistem Informasi Akademik',
            'description' => 'Aplikasi manajemen data mahasiswa, jadwal, dan nilai. Dibangun dengan Laravel + MySQL untuk mempermudah admin kampus.',
            'category' => 'web',
            'tech_stack' => 'Laravel, Tailwind, MySQL',
            'demo_url' => 'https://demo.example.com',
            'repo_url' => 'https://github.com/user/siakad',
        ]);
        Project::create([
            'title' => 'Aplikasi Kasir Toko',
            'description' => 'POS sederhana dengan fitur transaksi, stok, dan laporan harian. Cocok untuk UMKM.',
            'category' => 'web',
            'tech_stack' => 'Laravel, Bootstrap, MySQL',
            'demo_url' => 'https://demo.example.com',
            'repo_url' => 'https://github.com/user/kasir',
        ]);
        Project::create([
            'title' => 'Landing Page Produk',
            'description' => 'Halaman promosi produk dengan desain modern dan animasi ringan menggunakan Tailwind.',
            'category' => 'design',
            'tech_stack' => 'HTML, Tailwind, Alpine.js',
            'repo_url' => 'https://github.com/user/landing',
        ]);

        Experience::create([
            'type'=>'education','title'=>'S1 Informatika','institution'=>'Universitas Contoh','period'=>'2022 - Sekarang',
            'description'=>"IPK 3.75\nAnggota Himpunan Mahasiswa Informatika",'order'=>1,
        ]);
        Experience::create([
            'type'=>'work','title'=>'Freelance Web Developer','institution'=>'Remote','period'=>'2024 - Sekarang',
            'description'=>"Membangun 5+ website UMKM\nMenggunakan Laravel & Tailwind CSS",'order'=>2,
        ]);

        Certificate::create(['name'=>'Belajar Dasar Pemrograman Web','issuer'=>'Dicoding','year'=>2024]);
        Certificate::create(['name'=>'Laravel Fundamentals','issuer'=>'Coursera','year'=>2025]);
    }
}