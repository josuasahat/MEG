# Deploy ke Vercel

Panduan memasang website PT Main Epic Global (Laravel) di Vercel, dengan:

- **Vercel** untuk menjalankan PHP (runtime komunitas `vercel-php`, PHP 8.5)
- **Neon Postgres** untuk database (dari Vercel Marketplace)
- **Cloudflare R2** untuk gambar yang di-upload dari panel admin

Disk server Vercel tidak permanen. Karena itu database SQLite dan folder `storage/` tidak dipakai di sana: data masuk ke Neon, gambar masuk ke R2. Di komputer sendiri semuanya tetap berjalan seperti biasa (SQLite + `storage/`).

> **Paket Vercel:** paket gratis (Hobby) hanya untuk pemakaian pribadi non-komersial. Website perusahaan sebaiknya memakai paket **Pro**.

---

## 1. Siapkan repo

Pastikan kode terbaru sudah ada di GitHub (branch `main`, atau branch yang ingin Anda deploy).

File yang dipakai Vercel sudah tersedia di repo:

| File | Fungsi |
|---|---|
| `vercel.json` | Runtime PHP, file statis dari `public/`, request lain ke Laravel |
| `api/index.php` | Pintu masuk Laravel di Vercel; mengarahkan penulisan file ke `/tmp` |
| `.vercelignore` | File yang tidak di-upload (`vendor`, database lokal, `.env`, dll.) |
| `composer.json` → script `vercel` | Saat build: menjalankan migrasi database, dan mengisi konten awal jika database masih kosong |

## 2. Buat project di Vercel

1. Buka https://vercel.com/new, pilih repo **MEG**, lalu **Import**.
2. **Framework Preset**: `Other`. Biarkan *Build Command*, *Install Command* dan *Output Directory* kosong/bawaan (sudah diatur oleh `vercel.json`).
3. **Jangan klik Deploy dulu.** Database dan variabel environment harus siap lebih dulu (build akan gagal dengan pesan "Database belum diatur" jika belum). Jika sudah terlanjur, tidak apa-apa: lanjutkan langkah berikut lalu *Redeploy*.

## 3. Database: Neon Postgres

1. Di project Vercel: tab **Storage** → **Create Database** → pilih **Neon** (Marketplace) → buat database, region terdekat (mis. Singapore).
2. **Connect** ke project ini untuk semua environment (Production, Preview, Development).

Vercel otomatis menambahkan variabel `DATABASE_URL`. Aplikasi membacanya sendiri dan otomatis memakai Postgres; tidak perlu mengisi `DB_CONNECTION`.

## 4. Penyimpanan gambar: Cloudflare R2

1. Masuk ke https://dash.cloudflare.com → **R2 Object Storage** → **Create bucket**, mis. `meg-media`.
2. Buka bucket → **Settings** → **Public access**: aktifkan **R2.dev subdomain** (atau hubungkan domain sendiri, mis. `media.mainepicglobal.com`). Catat URL publiknya, mis. `https://pub-xxxxxxxx.r2.dev`.
   Tanpa langkah ini gambar ter-upload tetapi tidak bisa tampil (error 403).
3. **R2** → **Manage API tokens** → **Create API token** → izin **Object Read & Write**, batasi ke bucket `meg-media`. Catat **Access Key ID** dan **Secret Access Key** (secret hanya tampil sekali).
4. Catat **Account ID** Cloudflare (ada di halaman R2). Endpoint S3-nya: `https://<ACCOUNT_ID>.r2.cloudflarestorage.com`.

## 5. Variabel environment

Di project Vercel: **Settings** → **Environment Variables**. Isi untuk *Production* (dan *Preview* bila perlu):

| Nama | Isi | Keterangan |
|---|---|---|
| `APP_KEY` | hasil `php artisan key:generate --show` | Wajib. Jalankan perintah itu di komputer Anda (folder proyek), salin hasilnya yang diawali `base64:` |
| `APP_URL` | `https://mainepicglobal.com` | Atau URL `*.vercel.app` sebelum domain dipasang |
| `ADMIN_EMAIL` | email admin | Dipakai saat konten awal dibuat (deploy pertama) |
| `ADMIN_PASSWORD` | password kuat | Dipakai saat konten awal dibuat. Bila tidak diisi, password-nya `password123`: segera ganti |
| `AWS_ACCESS_KEY_ID` | Access Key ID R2 | |
| `AWS_SECRET_ACCESS_KEY` | Secret Access Key R2 | Tandai sebagai *Sensitive* |
| `AWS_DEFAULT_REGION` | `auto` | |
| `AWS_BUCKET` | `meg-media` | Nama bucket Anda |
| `AWS_ENDPOINT` | `https://<ACCOUNT_ID>.r2.cloudflarestorage.com` | |
| `AWS_URL` | `https://pub-xxxxxxxx.r2.dev` | URL publik bucket (langkah 4.2) |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `true` | |

Email notifikasi pesan kontak (opsional; tanpa ini pesan tetap tersimpan dan terlihat di panel admin):

| Nama | Contoh (Gmail) |
|---|---|
| `MAIL_MAILER` | `smtp` |
| `MAIL_HOST` | `smtp.gmail.com` |
| `MAIL_PORT` | `587` |
| `MAIL_USERNAME` | `akun@gmail.com` |
| `MAIL_PASSWORD` | *App Password* 16 karakter |
| `MAIL_FROM_ADDRESS` | `akun@gmail.com` (notifikasi juga dikirim ke alamat ini) |
| `MAIL_FROM_NAME` | `PT Main Epic Global` |

Yang **tidak perlu** diisi karena sudah diatur otomatis di Vercel: `DB_CONNECTION`, `LOG_CHANNEL` (log tampil di Vercel → Logs), `MEDIA_DISK` (otomatis `s3`), lokasi cache/view (`/tmp`), cookie aman (HTTPS).

## 6. Deploy

Klik **Deploy** (atau **Deployments** → **Redeploy**). Di log build akan terlihat:

- `composer install` (dependensi PHP)
- `php artisan meg:provision`: migrasi tabel, lalu pada deploy pertama **"Database masih kosong: mengisi konten awal dan akun admin."**

Deploy berikutnya hanya menjalankan migrasi baru; konten yang Anda ubah di panel admin tidak ditimpa.

Setelah selesai, buka URL project lalu `/login` dan masuk dengan `ADMIN_EMAIL` / `ADMIN_PASSWORD`.

## 7. Logo

Simpan file logo ke `public/images/logo.png` (atau `logo.svg` / `logo.webp`) di repo, commit, dan push. Website, panel admin, dan halaman login otomatis memakainya. Tanpa file ini tampil monogram "MEG".

## 8. Domain mainepicglobal.com

1. Project Vercel → **Settings** → **Domains** → tambahkan `mainepicglobal.com` dan `www.mainepicglobal.com`.
2. Vercel menampilkan record DNS yang harus dipasang. Pasang record itu di tempat domain dikelola (registrar / Cloudflare DNS).
3. Begitu DNS berpindah, pengunjung diarahkan ke versi Vercel; hosting lama tidak lagi dipakai untuk domain ini.
4. Ubah `APP_URL` menjadi `https://mainepicglobal.com` lalu redeploy.

**Data dari website lama tidak ikut pindah.** Database Neon dimulai dengan konten contoh. Masukkan ulang konten asli (layanan, portofolio, tim, partner, dll.) dan upload ulang gambarnya lewat panel admin, atau pindahkan datanya ke Neon sebelum DNS diganti.

## Masalah yang sering muncul

| Gejala | Penyebab / solusi |
|---|---|
| Build gagal: "Database belum diatur" | Neon belum terhubung ke project (langkah 3), lalu Redeploy |
| Halaman error 500 | Lihat **Logs** di Vercel. Paling sering `APP_KEY` belum diisi |
| Gambar yang di-upload tidak tampil (403) | Akses publik bucket R2 belum aktif, atau `AWS_URL` salah |
| Upload gagal saat menyimpan | Cek `AWS_ENDPOINT`, `AWS_BUCKET`, dan izin token R2 (Read & Write) |
| Tidak bisa login | Akun admin dibuat dari `ADMIN_EMAIL`/`ADMIN_PASSWORD` **pada deploy pertama**. Jika diubah setelahnya, ganti password lewat database atau buat ulang database |
| Perubahan variabel environment tidak berlaku | Variabel baru hanya terbaca setelah **Redeploy** |
| Gambar lebih dari 2 MB ditolak | Batas aplikasi 2 MB per gambar (batas Vercel 4,5 MB per request) |
