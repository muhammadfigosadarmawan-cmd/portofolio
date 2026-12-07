# Portofolio Muhammad Figo Darmawan — versi Laravel

Desain, CSS, dan JavaScript sama dengan versi HTML sebelumnya. Yang berubah hanya cara
halamannya dibangun: Blade (layout + partial), data di `config/portfolio.php`, dan form
kontak yang kini tersimpan ke database.

Folder ini adalah **overlay**: berisi file aplikasi saja, tanpa `vendor/` dan inti framework.
Salin ke project Laravel baru.

## Cara memasang
1. Buat project Laravel baru (butuh PHP 8.2+ dan Composer):
   ```bash
   composer create-project laravel/laravel portfolio
   ```
2. Salin seluruh isi folder ini ke dalam folder `portfolio`, timpa jika ditanya
   (yang tertimpa hanya `routes/web.php`).
3. Tambahkan ke `.env` (isi dengan data aslimu):
   ```env
   PORTFOLIO_EMAIL=emailkamu@gmail.com
   PORTFOLIO_GITHUB=https://github.com/usernamekamu
   PORTFOLIO_GITHUB_LABEL=github.com/usernamekamu
   PORTFOLIO_LINKEDIN=https://www.linkedin.com/in/usernamekamu
   ```
4. Siapkan database lalu jalankan:
   ```bash
   php artisan migrate
   php artisan serve
   ```
   Laravel 11/12 memakai SQLite secara default, jadi langsung jalan. Untuk MySQL,
   ubah `DB_CONNECTION=mysql` beserta `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`.
5. Letakkan foto di `public/images/foto-figo.jpg` (jika belum ada, placeholder "FD" tampil seperti sebelumnya).

## Struktur
| Lokasi | Isi |
|---|---|
| `routes/web.php` | `GET /` (halaman) dan `POST /kontak` (form, dibatasi 5x/menit) |
| `app/Http/Controllers/` | `PortfolioController` (menampilkan halaman), `ContactController` (validasi + simpan) |
| `app/Models/ContactMessage.php` + `database/migrations/` | Tabel `contact_messages` |
| `config/portfolio.php` | Data skill, proyek, pendidikan, sertifikat, dan profil |
| `resources/views/layouts/app.blade.php` | `<head>`, konfigurasi Tailwind CDN, memuat CSS/JS |
| `resources/views/portfolio/partials/` | Satu file per section (loader, header, hero, about, skills, projects, experience, certificates, contact, footer) |
| `public/css`, `public/js` | `style.css`, `loader.css`, `main.js`, `loader.js` |

## Mengubah isi
- Skill, proyek, timeline, sertifikat: edit `config/portfolio.php`.
- Teks judul dan paragraf section: edit file partial yang sesuai.

## Melihat pesan masuk
```bash
php artisan tinker
>>> App\Models\ContactMessage::latest()->get();
```

## Perbedaan dari versi HTML
- Form kontak memakai `POST` + CSRF + validasi server dan menyimpan ke tabel `contact_messages`
  (sebelumnya `mailto:`). Blok `submit` untuk `mailto:` dihapus dari `public/js/main.js`.
- Dua kalimat penjelasan form (paragraf kontak dan catatan status) disesuaikan dengan perilaku baru.
- Tailwind tetap dimuat lewat CDN seperti versi awal, jadi perlu koneksi internet.
