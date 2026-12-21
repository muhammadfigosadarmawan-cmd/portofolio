# Latihan 5a (BE-2a) — RESTful API GET Endpoints Portofolio

|            |                        |
| ---------- | ---------------------- |
| **Nama**   | Muhammad Figo Darmawan |
| **NPM**    | 24312202               |
| **Branch** | `Lat-5a_RestAPI_GET`   |
| **Stack**  | Laravel + MySQL        |

## Endpoint

Semua endpoint bersifat **GET**, publik, dan mengembalikan JSON dengan format
`{ "status", "message", "data" }`.

| Endpoint                             | Fungsi                                                                                                                                                                             |
| ------------------------------------ | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `GET /api/portfolio/profile`         | Profil pemilik portofolio (404 jika belum diisi)                                                                                                                                   |
| `GET /api/portfolio/skills`          | Semua skill, diurutkan per kategori                                                                                                                                                |
| `GET /api/portfolio/projects`        | Daftar proyek + skill-nya. Mendukung `?featured=true`, `?category=web\|mobile\|design`, `?search=`, `?skill_id=`, `?sort=latest\|oldest\|title`, `?page=`, `?per_page=` (maks. 20) |
| `GET /api/portfolio/projects/{slug}` | Detail satu proyek; slug tidak ada → 404 JSON                                                                                                                                      |
| `GET /api/portfolio/experiences`     | Pendidikan & pengalaman, urut sesuai kolom `order`                                                                                                                                 |
| `GET /api/portfolio/certificates`    | Sertifikat, tahun terbaru di atas                                                                                                                                                  |

Contoh respons `GET /api/portfolio/skills` (dipotong):

```json
{
    "status": "success",
    "message": "Data skill berhasil diambil.",
    "total": 15,
    "data": [
        {
            "id": 1,
            "name": "HTML5",
            "category": "Frontend",
            "icon": null,
            "level": 75
        }
    ]
}
```

Struktur kode: `routes/api.php` → `Api/PortfolioController` → `Http/Resources/*Resource`
(Resource menentukan field yang tampil, jadi `created_at`/`updated_at` tidak bocor).

## Catatan skema database

Tabel berasal dari Latihan 4b (`profiles`, `skills`, `projects`, `experiences`, `certificates`).
Untuk Latihan 5a ditambahkan lewat migrasi baru: kolom `slug` dan `is_featured` pada `projects`
(untuk `/projects/{slug}` dan filter unggulan), tabel pivot `project_skill` (relasi many-to-many
proyek-skill), dan kolom `year` pada `certificates` dibuat boleh kosong.
Nama kolom tabel dipetakan ke nama field API oleh API Resource, misalnya `profiles.full_name` → `name`,
`profiles.headline` → `title`, `experiences.institution` → `organization`, `certificates.name` → `title`.

## Pengujian (Postman / Thunder Client)

> Tempel screenshot hasil pengujianmu sendiri di bawah ini. Koleksi siap pakai ada di
> `docs/Lat-5a.postman_collection.json`.

| No  | Endpoint                                 | Status | Screenshot                                    |
| :-: | ---------------------------------------- | :----: | --------------------------------------------- |
|  1  | `/api/portfolio/profile`                 |  200   | ![profile](docs/img/01-profile.png)           |
|  2  | `/api/portfolio/skills`                  |  200   | ![skills](docs/img/02-skills.png)             |
|  3  | `/api/portfolio/projects`                |  200   | ![projects](docs/img/03-projects.png)         |
|  4  | `/api/portfolio/projects/{slug valid}`   |  200   | ![detail](docs/img/04-detail.png)             |
|  5  | `/api/portfolio/projects/slug-tidak-ada` |  404   | ![404](docs/img/05-404.png)                   |
|  6  | `/api/portfolio/experiences`             |  200   | ![experiences](docs/img/06-experiences.png)   |
|  7  | `/api/portfolio/certificates`            |  200   | ![certificates](docs/img/07-certificates.png) |
|  8  | Halaman `/` dengan panel API Status      |   —    | ![panel](docs/img/08-panel.png)               |

## Penjelasan konsep

### N+1 Query Problem

> _Draf — tulis ulang dengan kata-katamu sendiri sebelum dikumpulkan._

N+1 terjadi saat aplikasi mengambil N data induk dengan 1 query, lalu mengambil data
relasinya satu per satu dengan N query tambahan. Contoh: 10 proyek yang masing-masing
menampilkan daftar skill-nya akan menjalankan 1 + 10 = 11 query. Dengan 100 proyek jadi 101 query,
sehingga API makin lambat seiring data bertambah.

Solusinya **eager loading**: `Project::with('skills')->get()`. Laravel hanya menjalankan 2 query
(satu untuk `projects`, satu untuk `skills` via tabel pivot `project_skill` memakai `WHERE ... IN (...)`)
berapa pun jumlah proyeknya. Pada `PortfolioController`, `projects()` dan `projectDetail()` memakai `with('skills')`.

### Perbedaan routing API Laravel 10 vs 11

> _Draf — tulis ulang dengan kata-katamu sendiri sebelum dikumpulkan._

- **Laravel 10:** `routes/api.php` sudah ada sejak instalasi dan didaftarkan otomatis
  (lewat `RouteServiceProvider` / `app/Http/Kernel.php`), jadi langsung bisa dipakai.
- **Laravel 11 (slim skeleton):** `routes/api.php` tidak dibuat secara default. Harus menjalankan
  `php artisan install:api`, yang membuat `routes/api.php`, mendaftarkannya di `bootstrap/app.php`
  (`api: __DIR__.'/../routes/api.php'`), memasang Laravel Sanctum, dan menjalankan migrasinya.

## Cara menjalankan

```bash
php artisan migrate
php artisan db:seed --class=PortfolioSeeder
php artisan serve
```

## Latihan 5b (BE-2b) — RESTful API POST & Validasi

|                |                                   |
| -------------- | --------------------------------- |
| **Nama / NPM** | Muhammad Figo Darmawan / 24312202 |
| **Branch**     | `Lat-5b_RestAPI_POST`             |

### Endpoint

`POST /api/portfolio/messages` — mengirim pesan dari formulir kontak. Dibatasi **5 request/menit per IP**
(`throttle:5,1`); lebih dari itu dijawab `429 Too Many Requests`.

Body JSON (semua wajib):

| Field          | Aturan                                      |
| -------------- | ------------------------------------------- |
| `sender_name`  | string, 3–100 karakter                      |
| `sender_email` | email valid (`rfc,dns`), maks. 255 karakter |
| `subject`      | string, 3–150 karakter                      |
| `body`         | string, 10–2000 karakter                    |

| Hasil                  |           Status           | Isi respons                                                                 |
| ---------------------- | :------------------------: | --------------------------------------------------------------------------- |
| Berhasil               |       `201 Created`        | `status: success`, `data` berisi `id` pesan baru dan `created_at` terformat |
| Validasi gagal         | `422 Unprocessable Entity` | `status: error`, `errors` per field (Bahasa Indonesia)                      |
| Terlalu banyak request |  `429 Too Many Requests`   | dari middleware throttle                                                    |

### Struktur kode

- `app/Http/Requests/StoreMessageRequest.php` — aturan validasi, pesan Indonesia, respons 422 selalu JSON.
- `app/Http/Controllers/Api/PortfolioController.php` → `storeMessage()` — memakai `validated()`, `strip_tags()` (anti Stored XSS), `Message::create()`, respons 201.
- `app/Models/Message.php` — `$fillable` hanya 4 kolom; `is_read` tidak boleh diisi dari luar (mass assignment).
- `database/migrations/*_create_messages_table.php` — tabel `messages`.

### Bukti pengujian

Koleksi siap pakai: `docs/Lat-5b.postman_collection.json`.

| No  | Skenario                                       | Status | Screenshot                         |
| :-: | ---------------------------------------------- | :----: | ---------------------------------- |
|  1  | Data salah / kosong                            |  422   | ![422](docs/img/5b-01-422.png)     |
|  2  | Data valid                                     |  201   | ![201](docs/img/5b-02-201.png)     |
|  3  | Baris baru di tabel `messages` (`is_read = 0`) |   —    | ![db](docs/img/5b-03-database.png) |

## Latihan 6 (INT-1) — Integrasi Frontend dengan Fetch API

|                |                                   |
| -------------- | --------------------------------- |
| **Nama / NPM** | Muhammad Figo Darmawan / 24312202 |
| **Branch**     | `Lat-6_FetchIntegrasi`            |

### Fitur

| Fitur                                                                      | Sumber data                                       | Berkas                   |
| -------------------------------------------------------------------------- | ------------------------------------------------- | ------------------------ |
| Keahlian dikelompokkan per kategori + indikator level                      | `GET /api/portfolio/skills`                       | `public/js/portfolio.js` |
| Proyek: filter kategori, pencarian (debounce 400 ms), gambar cadangan      | `GET /api/portfolio/projects?per_page=20`         | `public/js/portfolio.js` |
| Pengalaman (timeline) dan sertifikat                                       | `GET /api/portfolio/experiences`, `/certificates` | `public/js/portfolio.js` |
| Form kontak: validasi 422 per field, toast, tombol loading, penanganan 429 | `POST /api/portfolio/messages`                    | `public/js/portfolio.js` |
| Statistik GitHub                                                           | `https://api.github.com/users/{username}`         | `public/js/portfolio.js` |
| Skeleton `animate-pulse` saat memuat, state kosong, state error            | —                                                 | `public/js/portfolio.js` |

Semua teks dari API di-escape (`esc()`) dan tautan difilter (`safeUrl()`) sebelum masuk ke `innerHTML`, sehingga data dari database tidak bisa menyuntikkan skrip (XSS).

### Menjalankan

```bash
git clone https://github.com/muhammadfigosadarmawan-cmd/portofolio.git
cd portofolio
git checkout Lat-6_FetchIntegrasi
composer install
copy .env.example .env        # lalu isi DB_* dan PORTFOLIO_* di .env
php artisan key:generate
php artisan migrate --seed    # mengisi data lewat PortfolioSeeder
php artisan serve
```

Buka `http://127.0.0.1:8000`. Seeder mengisi 1 profil, 15 keahlian, 3 proyek, 3 pengalaman, 2 sertifikat.

### Bukti

| No  | Skenario                                                     | Screenshot                               |
| :-: | ------------------------------------------------------------ | ---------------------------------------- |
|  1  | Skeleton saat data dimuat (throttling "Slow 3G" di DevTools) | ![skeleton](docs/img/6-01-skeleton.png)  |
|  2  | Keahlian, proyek, dan sertifikat tampil dari database        | ![data](docs/img/6-02-data.png)          |
|  3  | Form kontak: error validasi 422 per field                    | ![422](docs/img/6-03-form-422.png)       |
|  4  | Form kontak: toast sukses dan baris baru di tabel `messages` | ![sukses](docs/img/6-04-form-sukses.png) |
|  5  | Widget statistik GitHub                                      | ![github](docs/img/6-05-github.png)      |
