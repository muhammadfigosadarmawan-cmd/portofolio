## 🔑 Akun Demo Pengujian Admin (Latihan 7)
* **URL Login Admin:** `http://127.0.0.1:8000/admin/login`
* **Email Admin    :** `admin@demo.com`
* **Kata Sandi     :** `password123`

> Akun dibuat otomatis oleh `php artisan migrate:fresh --seed`. Khusus untuk penilaian/pengujian lokal:
> di server publik, ganti lewat `.env` (`ADMIN_EMAIL`, `ADMIN_PASSWORD`) sebelum menjalankan seeder.

# Latihan 7 — Admin CRUD & Autentikasi Laravel Sanctum

| | |
|---|---|
| **Nama / NPM** | Muhammad Figo Darmawan / 24312202 |
| **Branch** | `Lat-7_AdminCRUD` |

## Ringkasan
Panel admin untuk mengelola **Proyek** dan **Keahlian** portofolio. Halaman admin hanyalah kerangka HTML;
keamanan dijaga di sisi API: tanpa Bearer Token Sanctum, semua endpoint `/api/admin/*` dijawab **401**.

## Endpoint
| Method | Endpoint | Auth | Fungsi |
|---|---|:--:|---|
| POST | `/api/login` | – | Login, menerbitkan Bearer Token (maks. 10/menit) |
| POST | `/api/logout` | ✔ | Mencabut token yang sedang dipakai |
| GET | `/api/me` | ✔ | Profil admin |
| GET / POST | `/api/admin/projects` | ✔ | Daftar / tambah proyek (201) |
| GET / PUT / DELETE | `/api/admin/projects/{id}` | ✔ | Detail / ubah / hapus proyek |
| GET / POST | `/api/admin/skills` | ✔ | Daftar / tambah keahlian (201) |
| GET / PUT / DELETE | `/api/admin/skills/{id}` | ✔ | Detail / ubah / hapus keahlian |

Respons sukses berformat `{ "status", "message", "data" }`; validasi gagal `422` dengan `errors` per field;
data tidak ada `404`; tanpa/dengan token tidak valid `401`.

## Fitur dashboard (`/admin/dashboard`)
- Tab **Proyek** dan **Keahlian**, tabel data dengan tombol **Edit** dan **Hapus**.
- Modal tambah/edit dengan validasi inline dari respons 422; pilihan keahlian per proyek; pratinjau thumbnail.
- Modal **konfirmasi hapus**, notifikasi sukses/gagal, tombol keluar (logout mencabut token di server).
- Sesi kedaluwarsa (401) otomatis mengembalikan admin ke halaman login.
- Seluruh data dari API di-escape sebelum ditampilkan (anti XSS).

## Menjalankan
```bash
composer install
copy .env.example .env      # isi DB_* lalu PORTFOLIO_*
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```
Uji API: impor `postman_collection.json` di root repositori, jalankan folder 1 sampai 5 berurutan.

## Bukti
| No | Screenshot | File |
|:--:|---|---|
| 1 | Halaman login + DevTools Application → Local Storage (`admin_token`) | ![login](docs/img/7-01-login-token.png) |
| 2 | Dashboard dengan tabel proyek dan tombol Edit/Hapus | ![dashboard](docs/img/7-02-dashboard.png) |
| 3 | Modal konfirmasi hapus atau toast sukses setelah hapus | ![hapus](docs/img/7-03-hapus.png) |
