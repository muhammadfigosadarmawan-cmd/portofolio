## 🌐 URL Live & Akun Demo

**Website:** https://GANTI-DENGAN-DOMAIN-LIVE
**Login Admin:** https://GANTI-DENGAN-DOMAIN-LIVE/admin/login

| Email | Kata Sandi |
|---|---|
| `admin@demo.com` | `password123` |

> Akun demo hanya untuk penilaian dan akan diganti setelahnya.

# Latihan 8 — Deployment Cloud & Hardening

| | |
|---|---|
| **Nama / NPM** | Muhammad Figo Darmawan / 24312202 |
| **Branch** | `Lat-8_Deployment` |

## Yang diterapkan
- Container produksi (`Dockerfile`): PHP 8.3 + Apache, DocumentRoot `public/`, `composer --no-dev`, OPcache.
- `APP_DEBUG=false`, header keamanan, penolakan akses file tersembunyi, HTTPS di balik proxy, CORS dibatasi ke domain sendiri.
- Aset dibangun dengan Vite + Tailwind (ber-hash, terminify, cache panjang).
- CI GitHub Actions (`.github/workflows/deploy.yml`): cek sintaks, rute, build aset, dan build image setiap push.
- Panduan lengkap: [DEPLOY.md](DEPLOY.md).

## Bukti
| No | Screenshot | Gambar |
|:--:|---|---|
| 1 | Website live dengan HTTPS | ![live](docs/img/8-01-live.png) |
| 2 | Dashboard layanan hosting | ![hosting](docs/img/8-02-hosting.png) |
| 3 | Akses `/.env` ditolak (403/404) | ![env](docs/img/8-03-env.png) |
| 4 | Skor Lighthouse | ![lighthouse](docs/img/8-04-lighthouse.png) |
