# Panduan Deployment (Latihan 8)

Aplikasi dibungkus `Dockerfile` (PHP 8.3 + Apache, DocumentRoot = `public/`), jadi bisa dipakai di
Railway maupun Render. Aset dibangun otomatis di dalam image (Vite + Tailwind).

> Harga & batas layanan cloud sering berubah. Cek halaman harganya sebelum mendaftar (info di bawah per Desember 2026).

## 0. Persiapan di laptop
1. `npm ls tailwindcss --depth=0` harus versi **3.x**. Kalau 4.x: `npm install -D tailwindcss@3.4.17 postcss autoprefixer`.
2. `npm run build` harus sukses dan membuat `public/build/manifest.json`.
3. Jalankan `php artisan serve` (tanpa `npm run dev`), buka situs & dashboard: tampilan harus sama seperti sebelumnya.
4. Buat kunci produksi dan salin hasilnya: `php artisan key:generate --show`
5. Commit & push branch `Lat-8_Deployment`. Cek tab **Actions** di GitHub: workflow harus hijau (ini juga menguji Dockerfile).

## Jalur A — Railway (aplikasi + MySQL dalam satu tempat)
Uji coba 30 hari dengan kredit $5 tanpa kartu; setelah itu paket gratis dengan jatah bulanan kecil, dan layanan
berhenti bila habis. Cek https://railway.com/pricing.
1. https://railway.com → **New Project** → **Deploy from GitHub repo** → pilih `portofolio`.
2. Di service aplikasi: **Settings → Source → Branch** = `Lat-8_Deployment`.
3. Di project: **New → Database → MySQL**.
4. Service aplikasi → **Variables** → isi sesuai `.env.production.example`. Untuk database pakai referensi
   (ganti `MySQL` bila nama service-nya lain):
   ```
   DB_CONNECTION=mysql
   DB_HOST=${{MySQL.MYSQLHOST}}
   DB_PORT=${{MySQL.MYSQLPORT}}
   DB_DATABASE=${{MySQL.MYSQLDATABASE}}
   DB_USERNAME=${{MySQL.MYSQLUSER}}
   DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
   ```
5. **Settings → Networking → Generate Domain**. Isi `APP_URL` dengan `https://domain-itu`.
6. Deploy pertama: set `RUN_SEEDER=true`, tunggu sampai log sukses, lalu ubah ke `false`.

## Jalur B — Render (aplikasi) + TiDB Cloud (database MySQL-compatible)
Web service gratis Render **tidur setelah 15 menit tanpa pengunjung** (kunjungan pertama lambat).
Jalur ini belum saya uji dengan TiDB.
1. Buat cluster gratis (Starter) di TiDB Cloud, buat database `portofolio`, catat host, port (4000), user, password.
2. https://render.com → **New → Web Service** → repo `portofolio`, branch `Lat-8_Deployment`, runtime **Docker**, instance Free.
3. Isi variabel dari `.env.production.example`, ditambah `DB_PORT=4000` dan
   `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt`.
4. `APP_URL` = alamat `https://....onrender.com`. Deploy pertama dengan `RUN_SEEDER=true`, lalu `false`.

Catatan: layanan **MySQL gratis Aiven sudah ditutup** (dihapus 21 Desember 2026), jadi jangan dipakai.

## Pengecekan setelah live (Gate Checkpoint)
| Cek | Cara | Hasil benar |
|---|---|---|
| Situs | buka URL live | HTTPS, proyek & keahlian muncul, console tanpa error merah |
| Secret | `URL/.env` (incognito) | 403 atau 404 |
| Debug mati | `URL/halaman-ngawur` | halaman 404 polos, tanpa stack trace |
| API terproteksi | `URL/api/admin/projects` | `{"message":"Unauthenticated."}` |
| Form kontak | kirim pesan | toast hijau, baris baru di `messages` |
| Admin | `URL/admin/login` | masuk dashboard |

**Lighthouse:** Chrome incognito → DevTools → Lighthouse → Mobile → Analyze. Buka situs sekali dulu (bangunkan server).
Target modul: Performance ≥ 85, Accessibility ≥ 90, Best Practices ≥ 90.

## Bila gagal
- Log build/deploy ada di dashboard hosting. `APP_KEY belum diisi` → isi variabel `APP_KEY`.
- 500: sementara set `LOG_LEVEL=debug`, baca log (jangan nyalakan `APP_DEBUG` di server publik).
- Halaman tanpa gaya / link `http://`: pastikan `APP_URL` memakai `https://`.
- Tidak bisa konek database: cek nama variabel `DB_*`.

## Setelah dinilai
Akun demo terlihat publik di README, jadi **ganti password** lewat Shell/Console hosting:
```bash
php artisan tinker --execute="App\Models\User::where('email','admin@demo.com')->first()->update(['password'=>'PasswordBaruYangKuat']);"
```
