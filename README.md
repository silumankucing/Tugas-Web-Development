# Personal Branding — Tugas Mata Kuliah Web Development

Website personal branding dengan halaman publik (beranda, portofolio, blog) dan
panel pengelolaan (admin) untuk data portofolio serta artikel blog. Dibangun
dengan **Laravel 12**, **Blade**, **CSS murni**, dan **JavaScript murni** —
tanpa Vite, Tailwind, atau framework CSS/JS lain sehingga proyek bisa dijalankan
hanya dengan PHP + Composer.

Pemilik website: **Angga Saputra** — Profesional Manufaktur Elektromedis,
mahasiswa Universitas Ciputra.

---

## Daftar Isi

1. [Tentang Proyek](#tentang-proyek)
2. [Fitur](#fitur)
3. [Teknologi](#teknologi)
4. [Struktur Proyek](#struktur-proyek)
5. [Persyaratan](#persyaratan)
6. [Menjalankan di Lokal](#menjalankan-di-lokal)
7. [Konfigurasi Identitas Website](#konfigurasi-identitas-website)
8. [Database: SQLite atau MySQL](#database-sqlite-atau-mysql)
9. [Deploy](#deploy)
10. [Pindah ke Perangkat Lain](#pindah-ke-perangkat-lain)
11. [Tema dan Aset](#tema-dan-aset)
12. [Daftar Route](#daftar-route)
13. [Pengujian](#pengujian)
14. [Catatan Penting](#catatan-penting)

---

## Tentang Proyek

Proyek ini dibuat untuk memenuhi tugas mata kuliah **Web Development**.
Tujuannya membangun sebuah website personal branding yang menampilkan identitas
pemilik, karya portofolio, dan tulisan blog — sekaligus menyediakan halaman
pengelolaan (CRUD) agar isi website dapat diperbarui tanpa menyentuh kode.

Poin utama pengerjaan:

- **Dua area terpisah**: halaman publik untuk pengunjung dan area `/admin`
  untuk pengelolaan data.
- **CRUD lengkap** untuk portofolio dan artikel blog, termasuk unggah gambar,
  pencarian, pengurutan, dan pagination.
- **Data contoh siap pakai** dari seeder: 10 teknologi, 3 kategori,
  4 portofolio, dan 25 artikel blog.
- **Tema gelap (dark)** dengan aksen indigo; seluruh warna diatur melalui CSS
  variable sehingga mudah diubah.
- **Tanpa build step**: CSS dan JavaScript dimuat langsung dari folder `public/`.

---

## Fitur

### Halaman Publik

- **Beranda** — nama besar sebagai identitas (segmen biodata), 3 portofolio
  terbaru, dan 3 artikel terbaru.
- **Portofolio** — daftar proyek dengan pencarian (judul, deskripsi, teknologi),
  pengurutan (terbaru, terlama, judul A-Z, judul Z-A), serta pagination.
- **Detail Portofolio** — gambar, deskripsi proyek, teknologi yang dipakai, dan
  ajakan kontak. Diakses melalui slug.
- **Blog** — daftar artikel dengan pencarian, pengurutan, dan pagination.
- **Detail Artikel** — isi artikel, estimasi waktu baca, informasi artikel, dan
  artikel terkait.
- **Tanpa kolom komentar** — diskusi diarahkan ke email atau media sosial
  pemilik website; tidak ada form maupun daftar komentar publik.
- **Halaman 404 kustom**, navigasi responsif (mobile/tablet/desktop), skip-link,
  dan indikator fokus untuk aksesibilitas.
- **Tema gelap** di semua halaman publik.

### Halaman Pengelolaan (Admin)

- **Dashboard** — ringkasan jumlah portofolio, artikel, kategori, dan teknologi,
  plus daftar data terbaru.
- **Kelola Portofolio** — daftar + pencarian + pengurutan, tambah, ubah, dan
  hapus (gambar ikut terhapus dari storage).
- **Kelola Artikel Blog** — daftar + pencarian + pengurutan, tambah, ubah, dan
  hapus (gambar sampul ikut terhapus).
- Validasi formulir lengkap dengan pesan kesalahan Bahasa Indonesia.
- Konfirmasi hapus memakai modal, notifikasi flash, sidebar responsif, dan
  pratinjau gambar sebelum unggah.

---

## Teknologi

| Bagian             | Keterangan                                                              |
| ------------------ | ----------------------------------------------------------------------- |
| Bahasa             | PHP 8.2+ (diuji pada PHP 8.4)                                           |
| Framework          | Laravel 12 — routing, Eloquent ORM, Blade, validasi, dan testing        |
| Tampilan           | Blade component + CSS murni (`public/css/app.css`) dengan tema gelap    |
| Interaksi          | JavaScript murni (`public/js/app.js`): menu, sidebar admin, modal hapus, pratinjau gambar |
| Database           | SQLite (bawaan) atau MySQL/MariaDB                                      |
| Penyimpanan gambar | Disk `public` di `storage/app/public` + symlink `public/storage`        |
| Pengujian          | PHPUnit 11 melalui `php artisan test` (SQLite in-memory)                |
| Build tool         | Tidak ada — tanpa Vite, Tailwind, NPM, atau Node.js                      |

---

## Struktur Proyek

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/                 # DashboardController, PortfolioController, BlogController
│   │   ├── BlogController.php     # Daftar & detail artikel (publik)
│   │   ├── HomeController.php     # Beranda
│   │   └── PortfolioController.php
│   └── Requests/                  # BlogRequest, PortfolioRequest (validasi)
├── Models/                        # Blog, Category, Portfolio, Technology, User
│   └── Concerns/HasSlug.php       # Slug otomatis lewat model event
├── Console/Commands/
│   └── ExportSql.php              # app:export-sql — dump database ke berkas .sql
└── Support/
    ├── ImageUploader.php          # Simpan/ganti/hapus gambar di disk "public"
    └── Media.php                  # URL publik untuk path gambar

config/site.php                    # Data profil pemilik website (dibaca dari .env)
database/
├── exports/                       # Hasil `php artisan app:export-sql`
├── factories/                     # Factory untuk seluruh model
├── migrations/                    # Skema users, cache, jobs, teknologi, kategori,
│                                  # portofolio, pivot portofolio-teknologi, dan blog
└── seeders/                       # Data contoh: teknologi, kategori, portofolio, blog

deploy-kit/                        # Paket pindah perangkat: DB, dump SQL, media, restore.ps1

public/
├── css/app.css                    # Seluruh styling (publik + admin), tema gelap
├── js/app.js                      # Navbar, sidebar, modal hapus, pratinjau gambar, flash
└── storage/                       # Symlink ke storage/app/public (hasil storage:link)

resources/views/
├── layouts/{public,admin}.blade.php
├── components/                    # card, empty-state, flash, pagination, section-heading, icon
├── home.blade.php
├── portfolios/, blog/
├── admin/                         # dashboard, portfolios/, blogs/
└── errors/404.blade.php

routes/web.php                     # Route publik + grup /admin
tests/Feature/                     # Feature test publik dan admin
```

---

## Persyaratan

- **PHP 8.2** atau lebih baru dengan ekstensi `pdo_sqlite` (atau `pdo_mysql`),
  `fileinfo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, dan `json`.
- **Composer 2**.
- Tidak perlu Node.js/NPM karena CSS dan JS ditulis manual.
- Opsional: MySQL/MariaDB, Nginx atau Apache bila ingin di-deploy.

> Di komputer lab, PHP terpasang di `C:\Server\php\php.exe` dan belum masuk
> `PATH`. Bila perintah `php` tidak dikenali, jalankan dengan path lengkap
> (contoh `C:\Server\php\php.exe artisan serve`) atau tambahkan folder tersebut
> ke Environment Variable `Path` terlebih dahulu.

---

## Menjalankan di Lokal

```bash
# 1. Ambil dependensi PHP
composer install

# 2. Siapkan file environment
copy .env.example .env        # Windows
# cp .env.example .env        # macOS / Linux

# 3. Buat application key
php artisan key:generate

# 4. Buat symbolic link agar gambar di storage/app/public bisa diakses publik
php artisan storage:link

# 5. Buat tabel + isi data contoh
php artisan migrate:fresh --seed

# 6. Jalankan server pengembangan
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Jika memakai path PHP lengkap (Windows):

```powershell
C:\Server\php\php.exe artisan key:generate
C:\Server\php\php.exe artisan storage:link
C:\Server\php\php.exe artisan migrate:fresh --seed
C:\Server\php\php.exe artisan serve
```

Cara cepat (opsional): `composer setup` menjalankan seluruh langkah di atas —
menyalin `.env`, membuat key, menyiapkan file SQLite, membuat symlink storage,
serta menjalankan migrasi dan seeder.

Halaman yang bisa langsung dicoba:

- `http://127.0.0.1:8000/` — beranda
- `http://127.0.0.1:8000/portofolio` — daftar portofolio
- `http://127.0.0.1:8000/blog` — daftar artikel
- `http://127.0.0.1:8000/admin` — dashboard pengelolaan

---

## Konfigurasi Identitas Website

Data profil pemilik website berada di `config/site.php`: nama, peran, tagline,
bio, lokasi, email, status ketersediaan, dan tautan sosial media. Nilai yang
paling sering diubah juga dapat diatur lewat `.env`:

```env
APP_NAME="Personal Branding"
SITE_NAME="Angga Saputra"
SITE_ROLE="Profesional Manufaktur Elektromedis · Mahasiswa Universitas Ciputra"
SITE_EMAIL=angga.saputra@example.com
SITE_GITHUB=https://github.com/anggasaputra
SITE_LINKEDIN=https://www.linkedin.com/in/anggasaputra
SITE_INSTAGRAM=https://instagram.com/anggasaputra
```

`.env` bawaan juga menyetel `APP_LOCALE=id` dan `APP_FAKER_LOCALE=id_ID` agar
format tanggal dan data dummy seeder konsisten dalam Bahasa Indonesia.

> `.env` **menimpa** nilai default di `config/site.php`. Jika mengubah `.env`
> tetapi halaman belum berubah, jalankan `php artisan config:clear` (atau
> `php artisan optimize:clear`).

`config('site.bio')` dipakai sebagai *meta description* halaman beranda,
sedangkan nama dan peran tampil pada `<title>`, header, dan footer.

---

## Database: SQLite atau MySQL

Secara bawaan proyek memakai SQLite (`database/database.sqlite`) supaya bisa
langsung dijalankan tanpa konfigurasi tambahan. Bila dosen/penguji meminta
MySQL, ubah blok database pada `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=personal_branding
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan database `personal_branding` sudah dibuat (misalnya lewat phpMyAdmin
atau `CREATE DATABASE personal_branding;`), lalu jalankan ulang migrasi:

```bash
php artisan config:clear
php artisan migrate:fresh --seed
```

Tabel `sessions`, `cache`, dan `jobs` ikut dibuat oleh migrasi bawaan Laravel,
sehingga `SESSION_DRIVER=database` dan `CACHE_STORE=database` tetap bekerja.
Bila ingin lebih sederhana, ubah keduanya menjadi `file`.

---

## Deploy

### Checklist Singkat

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --force --seed
php artisan storage:link
php artisan optimize          # cache config, route, dan view
```

Isi `.env` produksi minimal:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.com
```

### A. Nginx + PHP FastCGI di Windows (komputer lab)

Di komputer lab, nginx dan PHP sudah tersedia di `C:\Server`. Proyek ini
diletakkan di `C:\Server\nginx\html`, dan `nginx.conf` memiliki blok server
untuk Laravel pada **port 8090** dengan `root` diarahkan ke folder `public/`.

1. Jalankan PHP sebagai FastCGI (biarkan jendela terminal tetap terbuka):

   ```powershell
   C:\Server\php\php-cgi.exe -b 127.0.0.1:9000 -c C:\Server\php\php.ini
   ```

2. Jalankan nginx:

   ```powershell
   C:\Server\nginx\nginx.exe -p C:\Server\nginx\ -c conf/nginx.conf
   ```

3. Buka `http://localhost:8090`. Pastikan `APP_URL=http://localhost:8090` di
   `.env` dan `public/storage` sudah dibuat dengan `php artisan storage:link`.

4. Menghentikan layanan: `C:\Server\nginx\nginx.exe -s stop`, lalu hentikan
   proses `php-cgi.exe` melalui Task Manager.

> Blok nginx memakai `try_files $uri $uri/ /index.php?$query_string;` dan
> meneruskan `.php` ke `fastcgi_pass 127.0.0.1:9000`, sehingga URL cantik,
> aset `public/css` + `public/js`, serta halaman 404 kustom tetap bekerja.

### B. VPS Linux (Ubuntu/Debian) + Nginx + PHP-FPM

```bash
# 1. Dependensi sistem (contoh PHP 8.3; sesuaikan versi yang tersedia)
sudo apt update
sudo apt install nginx php8.3-fpm php8.3-sqlite3 php8.3-mbstring \
     php8.3-xml php8.3-curl php8.3-zip unzip git
# untuk MySQL gunakan php8.3-mysql

# 2. Ambil kode dan dependensi
cd /var/www
sudo git clone <url-repositori> personal-branding
cd personal-branding
composer install --no-dev --optimize-autoloader

# 3. Siapkan environment
cp .env.example .env
php artisan key:generate

# 4. Siapkan database + gambar + cache
touch database/database.sqlite     # lewati bila memakai MySQL
php artisan migrate --force --seed
php artisan storage:link
php artisan optimize

# 5. Izin folder yang ditulis aplikasi
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R ug+rwX storage bootstrap/cache
```

Konfigurasi nginx (`/etc/nginx/sites-available/personal-branding`):

```nginx
server {
    listen 80;
    server_name domain-anda.com;
    root /var/www/personal-branding/public;

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan lalu muat ulang nginx:

```bash
sudo ln -s /etc/nginx/sites-available/personal-branding /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

Tambahkan HTTPS (opsional namun disarankan): `sudo certbot --nginx -d domain-anda.com`.

### C. Shared Hosting / cPanel

1. Unggah proyek (ZIP lalu ekstrak) ke direktori di luar `public_html`,
   misalnya `~/personal-branding`.
2. Arahkan **document root** domain/subdomain ke `~/personal-branding/public`.
3. Bila document root tidak bisa diubah, pindahkan isi folder `public/` ke
   `public_html/`, lalu sesuaikan dua baris berikut pada `public_html/index.php`:
   `require __DIR__.'/../vendor/autoload.php';` dan
   `$app = require_once __DIR__.'/../bootstrap/app.php';` menjadi path yang
   menunjuk ke folder proyek.
4. Jalankan `composer install --no-dev --optimize-autoloader` dari Terminal
   cPanel (atau unggah folder `vendor/` bila Composer tidak tersedia).
5. Pilih versi PHP 8.2+ dan aktifkan ekstensi `pdo_sqlite`/`pdo_mysql`,
   `fileinfo`, `mbstring`, `openssl`.
6. Jalankan `php artisan key:generate`, `php artisan migrate --force --seed`,
   `php artisan storage:link`. Bila symlink diblokir, salin isi
   `storage/app/public` ke `public/storage` dan ulangi setiap kali ada unggahan.
7. Isi `.env` sesuai kredensial hosting, lalu `php artisan optimize`.

### Memperbarui Aplikasi yang Sudah Ter-deploy

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
```

### Jika Terjadi Masalah

| Gejala                              | Penyebab & solusi                                                          |
| ----------------------------------- | -------------------------------------------------------------------------- |
| Halaman 500 setelah deploy          | Cek `storage/logs/laravel.log`, izin `storage` & `bootstrap/cache`, `APP_KEY` |
| Gambar tidak muncul                 | `php artisan storage:link` belum dijalankan                                |
| Semua URL selain `/` menjadi 404    | Blok nginx belum memakai `try_files ... /index.php?$query_string`          |
| Perubahan `.env` tidak berefek      | `php artisan optimize:clear`                                               |
| Tampilan lama masih muncul          | Hard refresh (Ctrl+F5); CSS publik memakai cache-buster `?v=filemtime`     |
| Data/gambar hilang setelah pindah   | Salin database dan ekstrak `deploy-kit/media-public.zip` (lihat bagian berikut) |

---

## Pindah ke Perangkat Lain

Selain kode, ada dua hal yang **tidak** ikut terbawa saat proyek disalin ke
perangkat lain: **database** dan **gambar** di `storage/app/public`. Folder
`deploy-kit/` menyiapkan keduanya beserta skrip pemulihan.

| Berkas                             | Isi                                               |
| ---------------------------------- | ------------------------------------------------- |
| `deploy-kit/database.sqlite`       | Salinan database SQLite siap pakai                |
| `deploy-kit/personal_branding.sql` | Dump SQL: `CREATE TABLE` + `INSERT` seluruh tabel  |
| `deploy-kit/media-public.zip`      | Isi `storage/app/public` (gambar portofolio)      |
| `deploy-kit/restore.ps1`           | Salin DB + ekstrak gambar + `storage:link`         |

### Membuat ulang paket (di perangkat asal)

```powershell
php artisan app:export-sql --path=deploy-kit/personal_branding.sql
Copy-Item database\database.sqlite deploy-kit\database.sqlite -Force
Compress-Archive -Path storage\app\public\* -DestinationPath deploy-kit\media-public.zip -Force
```

Perintah `app:export-sql` menulis skema + seluruh data ke satu berkas `.sql`
(mendukung SQLite dan MySQL). Tanpa `--path`, hasilnya disimpan ke
`database/exports/sqlite-YYYYmmdd-HHMMSS.sql`; tambahkan `--schema-only` bila
hanya ingin struktur tabelnya.

### Memasang di perangkat baru

```powershell
composer install --no-dev --optimize-autoloader
Copy-Item .env.example .env      # atau salin .env lama agar APP_KEY tetap sama
php artisan key:generate
powershell -ExecutionPolicy Bypass -File .\deploy-kit\restore.ps1 -Target . -Force
php artisan optimize:clear
php artisan serve
```

Impor manual bila tidak memakai skrip:

```powershell
# SQLite
sqlite3 database\database.sqlite < deploy-kit\personal_branding.sql
# MySQL (buat dulu database-nya, atur .env)
mysql -u root -p personal_branding < deploy-kit\personal_branding.sql
```

Wajib dibawa: kode proyek, `.env`, database, dan `storage/app/public`. Tidak perlu
dibawa: `vendor/` (cukup `composer install`), `storage/framework/*`,
`storage/logs/*`, dan `bootstrap/cache/*` karena dibuat ulang otomatis.

Panduan langkah demi langkah — termasuk perangkat tanpa internet, konversi ke
MySQL, dan penanganan masalah — ada di `deploy-kit/README.md`.

---

## Tema dan Aset

Seluruh tampilan memakai **tema gelap (dark)** dengan latar biru malam
(`#0b1120`) dan aksen indigo. Warna tidak ditulis berulang di setiap komponen,
tetapi dipusatkan sebagai CSS variable di bagian `:root` pada
`public/css/app.css`:

```css
:root {
    color-scheme: dark;
    --bg: #0b1120;
    --surface: #111a2e;
    --surface-soft: #16203a;
    --ink: #e8eefc;
    --ink-soft: #c3cee0;
    --muted: #94a3b8;
    --line: #23304a;
    --brand: #4f46e5;
    --brand-dark: #a5b4fc;
    --link: #a5b4fc;
}
```

Untuk mengubah tema cukup mengganti nilai variable tersebut — seluruh halaman
publik dan admin ikut berubah. `color-scheme: dark` membuat kontrol bawaan
browser (scrollbar, date picker, dropdown) juga tampil gelap.

- CSS dimuat dengan cache-buster otomatis: `?v=filemtime`, jadi perubahan file
  langsung terpakai tanpa perlu build.
- Font memakai **Plus Jakarta Sans** dari Google Fonts.
- Gambar disimpan di `storage/app/public/{portfolios|blogs}` dan diakses lewat
  symlink `public/storage`.

---

## Daftar Route

### Publik

| Method | URI                  | Name               | Keterangan                  |
| ------ | -------------------- | ------------------ | --------------------------- |
| GET    | `/`                  | `home`             | Beranda                     |
| GET    | `/portofolio`        | `portfolios.index` | Daftar portofolio + filter  |
| GET    | `/portofolio/{slug}` | `portfolios.show`  | Detail portofolio           |
| GET    | `/blog`              | `blog.index`       | Daftar artikel + filter     |
| GET    | `/blog/{slug}`       | `blog.show`        | Detail artikel              |

### Pengelolaan (tanpa login)

| Method    | URI                           | Name                       | Keterangan          |
| --------- | ----------------------------- | -------------------------- | ------------------- |
| GET       | `/admin`                      | `admin.dashboard`          | Dashboard ringkasan |
| GET       | `/admin/portfolios`           | `admin.portfolios.index`   | Tabel portofolio    |
| GET       | `/admin/portfolios/create`    | `admin.portfolios.create`  | Form tambah         |
| POST      | `/admin/portfolios`           | `admin.portfolios.store`   | Simpan portofolio   |
| GET       | `/admin/portfolios/{id}/edit` | `admin.portfolios.edit`    | Form edit           |
| PUT/PATCH | `/admin/portfolios/{id}`      | `admin.portfolios.update`  | Perbarui portofolio |
| DELETE    | `/admin/portfolios/{id}`      | `admin.portfolios.destroy` | Hapus portofolio    |
| GET       | `/admin/blogs`                | `admin.blogs.index`        | Tabel artikel       |
| GET       | `/admin/blogs/create`         | `admin.blogs.create`       | Form tambah         |
| POST      | `/admin/blogs`                | `admin.blogs.store`        | Simpan artikel      |
| GET       | `/admin/blogs/{id}/edit`      | `admin.blogs.edit`         | Form edit           |
| PUT/PATCH | `/admin/blogs/{id}`           | `admin.blogs.update`       | Perbarui artikel    |
| DELETE    | `/admin/blogs/{id}`           | `admin.blogs.destroy`      | Hapus artikel       |

Cek seluruh route dengan `php artisan route:list`.

---

## Pengujian

```bash
php artisan test
# hanya salah satu berkas
php artisan test --filter=PortfolioPageTest
```

Hasil terakhir: **35 test, 150 assertion, semuanya lulus**.

Test dijalankan pada database SQLite in-memory (lihat `phpunit.xml`) sehingga
**tidak mengubah** `database/database.sqlite` yang dipakai aplikasi. Berkas uji
memakai `RefreshDatabase` dan `Storage::fake('public')`, jadi gambar tidak
benar-benar ditulis ke `storage/app/public`.

| Berkas                              | Yang diuji                                                            |
| ----------------------------------- | --------------------------------------------------------------------- |
| `HomePageTest.php`                  | Beranda, identitas (nama/peran), 3 data terbaru, database kosong, 404 |
| `PortfolioPageTest.php`             | Daftar, pencarian, pengurutan, fallback sort, pagination, detail slug |
| `BlogPageTest.php`                  | Daftar, pencarian, pagination, detail artikel, artikel terkait, 404   |
| `Admin/DashboardTest.php`           | Ringkasan angka dashboard dan kondisi database kosong                 |
| `Admin/PortfolioManagementTest.php` | CRUD portofolio, unggah/ganti/hapus gambar, validasi                  |
| `Admin/BlogManagementTest.php`      | CRUD artikel, sampul, dan validasi                                    |

---

## Catatan Penting

1. **Area admin tanpa login.** Sesuai ketentuan tugas, `/admin` dibuka tanpa
   autentikasi agar mudah dinilai. Untuk penggunaan nyata, bungkus grup route
   `admin` dengan middleware `auth` dan sediakan halaman login.
2. **`php artisan storage:link` wajib dijalankan** agar gambar portofolio dan
   sampul artikel tampil. Tanpa symlink, gambar tetap tersimpan tetapi tidak
   dapat diakses browser.
3. **Slug dibuat otomatis** dari judul melalui trait `HasSlug` (model event
   `saving`). Judul yang sama akan mendapat akhiran angka, dan slug lama tetap
   dipertahankan saat judul diubah agar URL tidak rusak. Karena itu seeder
   **tidak** memakai `WithoutModelEvents`.
4. **Batas unggahan gambar:** JPG, JPEG, PNG, atau WEBP dengan ukuran maksimal
   5 MB. Berkas disimpan di `storage/app/public/{portfolios|blogs}` dan hanya
   path relatifnya yang disimpan di database.
5. **Gambar dihapus otomatis:** mengganti gambar akan menghapus berkas lama, dan
   menghapus data akan menghapus gambarnya.
6. **Tanpa build step.** CSS dan JS dimuat langsung melalui `asset()`, sehingga
   `npm install` / `npm run dev` tidak diperlukan.
7. **Jika perubahan `.env` belum terasa,** jalankan `php artisan optimize:clear`
   (atau `config:clear` dan `view:clear`).
8. **Tanpa fitur komentar.** Kolom komentar tidak disediakan baik di halaman
   publik maupun panel admin; diskusi diarahkan ke email atau media sosial.
