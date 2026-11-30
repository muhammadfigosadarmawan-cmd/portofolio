# Portofolio Muhammad Figo Darmawan — Laravel + desain Stitch

Tampilan mengikuti hasil desain Stitch (dark glassmorphism + bento grid, font Plus Jakarta Sans & Inter,
ikon Material Symbols). Stitch hanya membuat layout mobile, jadi di tablet/desktop layout-nya dilebarkan
menjadi grid bento dengan navigasi di header (bottom nav hanya tampil di layar kecil).

Folder ini adalah **overlay**: berisi file aplikasi saja, tanpa `vendor/` dan inti framework.

## Cara memasang
1. Buat project Laravel baru (PHP 8.2+ dan Composer):
   ```bash
   composer create-project laravel/laravel portfolio
   ```
2. Salin seluruh isi folder ini ke dalam folder `portfolio`, timpa jika ditanya
   (yang tertimpa hanya `routes/web.php`).
3. Tambahkan ke `.env`:
   ```env
   PORTFOLIO_EMAIL=emailkamu@gmail.com
   PORTFOLIO_GITHUB=https://github.com/usernamekamu
   PORTFOLIO_GITHUB_LABEL=github.com/usernamekamu
   PORTFOLIO_LINKEDIN=https://www.linkedin.com/in/usernamekamu
   ```
4. Jalankan:
   ```bash
   php artisan migrate
   php artisan serve
   ```
   Laravel 11/12 memakai SQLite secara default. Untuk MySQL ubah `DB_CONNECTION=mysql`
   beserta `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`.
5. Letakkan foto di `public/images/foto-figo.jpg` (tanpa foto, tampil placeholder "FD").

## Struktur
| Lokasi | Isi |
|---|---|
| `routes/web.php` | `GET /` dan `POST /kontak` (dibatasi 5x/menit) |
| `app/Http/Controllers/` | `PortfolioController`, `ContactController` (validasi + simpan) |
| `app/Models/ContactMessage.php`, `database/migrations/` | Tabel `contact_messages` |
| `config/portfolio.php` | Data profil, skill, proyek, pendidikan, sertifikat |
| `resources/views/layouts/app.blade.php` | `<head>`, font, konfigurasi Tailwind (token warna Stitch) |
| `resources/views/components/section-heading.blade.php` | Judul section (penanda + judul + deskripsi) |
| `resources/views/portfolio/partials/` | Satu file per section + `bottom-nav` |
| `public/css/app.css` | Variabel tema gelap/terang, grid latar, animasi kecil |
| `public/js/app.js` | Loader, tema, mengetik, filter proyek, navigasi aktif, kembali ke atas |

## Mengubah isi
- Skill, proyek, timeline, sertifikat: `config/portfolio.php`.
- Warna tema: variabel di `public/css/app.css` (`:root` untuk gelap, `:root.light` untuk terang).
- Teks paragraf: file partial yang sesuai.

## Melihat pesan masuk
```bash
php artisan tinker
>>> App\Models\ContactMessage::latest()->get();
```

## Catatan
- Tailwind, Google Fonts, dan Material Symbols dimuat dari CDN, jadi perlu internet.
- Isi dari Stitch yang tidak ada di data aslimu (angka "12+ proyek", sertifikat Dicoding/DTS beserta ID,
  tahun 2022/2023, persentase skill 80-88%, Instagram, email contoh) sengaja tidak dipakai.
  Isi tetap dari data portofolio sebelumnya.
