# Paket Deploy — Personal Branding

Folder ini berisi **data dan gambar** yang tidak ikut terbawa saat kode proyek
disalin ke perangkat lain, supaya hasil di perangkat baru identik dengan
perangkat asal.

| Berkas                  | Isi                                                          |
| ----------------------- | ------------------------------------------------------------ |
| `database.sqlite`       | Salinan database SQLite siap pakai (25 artikel, 4 portofolio) |
| `personal_branding.sql` | Dump SQL: `CREATE TABLE` + `INSERT` seluruh tabel             |
| `media-public.zip`      | Isi `storage/app/public` (gambar portofolio & sampul blog)    |
| `restore.ps1`           | Skrip bantu: salin database, ekstrak gambar, `storage:link`   |

> Berkas di folder ini adalah **potret (snapshot)**. Setiap kali ada data baru di
> perangkat asal, buat ulang paket ini sebelum pindah perangkat (bagian 1).

---

## 0. Yang harus dibawa ke perangkat baru

| Bagian                     | Wajib | Cara membawa                                                 |
| -------------------------- | :---: | ------------------------------------------------------------ |
| Kode proyek                |  ya   | Salin/zip seluruh folder proyek **kecuali** `vendor/`, `node_modules/`, `storage/logs/*` |
| `vendor/` (dependency)     | tidak | Jalankan `composer install` di perangkat baru; salin hanya bila tanpa internet |
| `.env`                     |  ya   | Salin manual (berisi `APP_KEY` dan `SITE_*`), atau buat dari `.env.example` |
| `database/database.sqlite` |  ya   | Pakai `database.sqlite` dari folder ini, atau impor `personal_branding.sql` |
| `storage/app/public/`      |  ya   | Ekstrak `media-public.zip` (gambar **tidak** disimpan di database) |
| `public/storage` (symlink) |  ya   | Dibuat ulang di perangkat baru: `php artisan storage:link`    |
| `public/css`, `public/js`  |  ya   | Sudah ada di dalam kode (tanpa build step, tidak perlu `npm`)  |

Tidak perlu dibawa: `storage/framework/cache/*`, `storage/framework/sessions/*`,
`storage/framework/views/*`, `storage/logs/*`, `bootstrap/cache/*` — semuanya
dibuat ulang otomatis.

---

## 1. Di perangkat lama — membuat ulang paket

```powershell
# 1. Ekspor database ke SQL (cadangan + bisa dipakai untuk MySQL)
C:\Server\php\php.exe artisan app:export-sql --path=deploy-kit/personal_branding.sql

# 2. Salin file database SQLite apa adanya
Copy-Item database\database.sqlite deploy-kit\database.sqlite -Force

# 3. Bungkus semua gambar
Compress-Archive -Path storage\app\public\* -DestinationPath deploy-kit\media-public.zip -Force
```

Cek isi hasil ekspor sebelum dibawa:

```powershell
(Select-String -Path deploy-kit\personal_branding.sql -Pattern 'CREATE TABLE').Count   # harus 14
(Select-String -Path deploy-kit\personal_branding.sql -Pattern 'INSERT INTO "blogs"').Count
```

---

## 2. Di perangkat baru — urutan pemasangan

```powershell
# 1. Pastikan PHP 8.2+ dan Composer tersedia
php -v
composer -V

# 2. Salin folder proyek ke perangkat baru, lalu masuk ke foldernya
cd D:\laragon\www\personal-branding

# 3. Pasang dependency
composer install --no-dev --optimize-autoloader

# 4. Siapkan environment
Copy-Item .env.example .env
php artisan key:generate

# 5. Pulihkan data + gambar (database, media, symlink)
powershell -ExecutionPolicy Bypass -File .\deploy-kit\restore.ps1 -Target . -Force

# 6. Bersihkan cache lama (config lama bisa menunjuk path perangkat asal)
php artisan optimize:clear

# 7. Jalankan
php artisan serve            # http://127.0.0.1:8000
```

Jika memilih impor lewat SQL (bukan menyalin `database.sqlite`):

```powershell
# SQLite
New-Item database\database.sqlite -ItemType File -Force
sqlite3 database\database.sqlite < deploy-kit\personal_branding.sql

# MySQL (buat dulu database-nya, atur .env, lalu)
php artisan config:clear
mysql -u root -p personal_branding < deploy-kit\personal_branding.sql
```

---

## 3. Verifikasi setelah pemulihan

```powershell
php artisan test                       # 35 test harus lulus
php artisan tinker --execute="echo App\Models\Blog::count().' blog / '.App\Models\Portfolio::count().' portofolio';"
```

- Buka `/`, `/portofolio`, `/blog`, `/admin` → harus **200**.
- Pastikan gambar portofolio tampil (tanda `storage:link` + media zip berhasil).
- Buka detail portofolio/artikel → slug lama tetap sama, jadi tautan tidak rusak.

---

## 4. Perangkat baru tanpa internet

Ikutkan folder `vendor/` ke dalam zip proyek (ukurannya puluhan MB, tetapi
`composer install` tidak lagi diperlukan di tujuan). Font Google Fonts akan gagal
dimuat saat offline, namun tata letak tetap terbaca karena CSS memakai fallback
`Segoe UI` / `system-ui`.

---

## 5. Soal `APP_KEY`

`APP_KEY` dipakai untuk enkripsi cookie, session, dan token CSRF.

- **Disarankan menyalin `.env` lama** (termasuk `APP_KEY`) agar session/cookie
  yang sudah ada tetap valid.
- Jika membuat key baru (`php artisan key:generate`), session lama menjadi tidak
  valid — pengguna hanya perlu memuat ulang halaman. Data di database tidak
  terpengaruh karena proyek ini tidak menyimpan data terenkripsi.

---

## 6. Pindah dari SQLite ke MySQL

1. Buat database, misalnya `CREATE DATABASE personal_branding;`.
2. Ubah `.env`: `DB_CONNECTION=mysql`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`,
   `DB_PASSWORD`.
3. `php artisan config:clear`
4. Pilih salah satu:
   - impor dump: `mysql -u root -p personal_branding < deploy-kit\personal_branding.sql`
   - atau bangun ulang dari nol: `php artisan migrate:fresh --seed`
5. Gambar tetap di `storage/app/public` — tidak perlu diubah.

---

## 7. Jika ada masalah

| Gejala                         | Penyebab & solusi                                                         |
| ------------------------------ | ------------------------------------------------------------------------- |
| Halaman 500 setelah pindah     | `APP_KEY` kosong → `php artisan key:generate`, lalu `optimize:clear`      |
| Gambar portofolio tidak muncul | `media-public.zip` belum diekstrak, atau `public/storage` belum ada → `php artisan storage:link` |
| Data kosong / tabel tidak ada  | `database/database.sqlite` belum disalin → jalankan `restore.ps1` atau impor SQL |
| `could not find driver`        | Ekstensi `pdo_sqlite` (atau `pdo_mysql`) belum aktif di `php.ini`         |
| CSS berbeda dari perangkat asal | Browser memakai cache → hard refresh (Ctrl+F5)                           |
| Perubahan `.env` tidak terasa  | Cache config → `php artisan optimize:clear`                               |
