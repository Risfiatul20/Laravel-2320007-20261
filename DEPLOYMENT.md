# Panduan Deploy Backend Laravel ke Railway

Panduan ini mengikuti builder **Railpack** yang sekarang dipakai Railway. Jangan memakai `php artisan serve` untuk production dan jangan memakai `nixpacks.toml` lama.

## 1. Persiapan yang sudah ada di repo

- `php.ini` root untuk upload foto 5 MB (`upload_max_filesize = 8M`, `post_max_size = 10M`).
- `composer.json` sudah mewajibkan `ext-gd`, `ext-exif`, `ext-fileinfo`, dan `ext-pdo_mysql`, sehingga Railpack memasang ekstensi tersebut otomatis.
- `storage:link`, migrasi, dan optimasi cache Laravel dijalankan otomatis oleh Railpack saat container start.
- File `nixpacks.toml` dan `Procfile` lama sudah dihapus karena tidak dipakai Railpack.

## 2. Push backend ke GitHub

Railway melakukan deploy dari repository GitHub, bukan dari file lokal yang belum di-commit.

```bash
cd RisfiatulAppApi
git add .
git commit -m "Siapkan backend untuk deploy Railway"
git push origin main
```

Pastikan file berikut ikut ter-push:

- `app/Http/Controllers/Api/ProfileController.php`
- `app/Services/ProfilePhotoService.php`
- `routes/api.php`
- `php.ini`
- `composer.json` dan `composer.lock`

## 3. Buat project Railway

1. Buka https://railway.com dan login dengan GitHub.
2. Klik **New Project** → **Deploy from GitHub repo**.
3. Pilih repository backend: `Laravel-2320007-20261`.
4. Railway akan mendeteksi Laravel lewat file `artisan`.
5. Klik **Deploy**.

## 4. Tambahkan MySQL

1. Di canvas project, klik **+ New** → **Database** → **MySQL**.
2. Tunggu sampai service MySQL berstatus aktif.
3. Buka service Laravel → tab **Variables**, lalu tambahkan variabel berikut. Nilai `${{...}}` akan mengambil variabel dari service MySQL.

```env
APP_NAME=RisfiatulApp
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:GANTI_DENGAN_HASIL_KEY_GENERATE
APP_URL=https://domain-backend-anda.up.railway.app

DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}

FILESYSTEM_DISK=public
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

LOG_CHANNEL=stderr
LOG_LEVEL=warning
RAILPACK_PHP_EXTENSIONS=gd,exif,zip
```

> Nama service MySQL bisa berbeda. Sesuaikan `MySQL` pada `${{...}}` dengan nama service yang muncul di Railway.

### Generate APP_KEY

Jalankan di lokal, lalu copy hasilnya ke variable `APP_KEY`:

```bash
php artisan key:generate --show
```

Jangan memakai `APP_KEY` dari `.env` lokal untuk production.

## 5. Tambahkan volume untuk foto profil

Railway memakai filesystem sementara. Tanpa volume, foto yang diupload akan hilang saat redeploy.

1. Buka service Laravel → **Settings** → **Volumes**.
2. Klik **Add Volume**.
3. Mount path: `/app/storage/app/public`.
4. Simpan dan redeploy.

Dengan volume ini, `Storage::disk('public')` dan symlink `public/storage` tetap menyimpan foto meskipun container restart.

## 6. Buat domain publik

1. Buka service Laravel → **Settings** → **Networking**.
2. Klik **Generate Domain**.
3. Copy domain yang didapat, misalnya `https://risfiatul-app.up.railway.app`.
4. Kembali ke **Variables**, ubah `APP_URL` menjadi domain tersebut.
5. Redeploy.

## 7. Verifikasi backend

Buka di browser:

```text
https://domain-backend-anda.up.railway.app/up
```

Respons yang diharapkan: HTTP 200.

Test endpoint API dengan Postman/Insomnia:

```text
POST https://domain-backend-anda.up.railway.app/api/register
POST https://domain-backend-anda.up.railway.app/api/login
GET  https://domain-backend-anda.up.railway.app/api/profile
```

Gunakan header:

```text
Accept: application/json
Authorization: Bearer <token>
Content-Type: application/json
```

## 8. Hubungkan frontend

Setelah backend punya domain HTTPS, isi `EXPO_PUBLIC_API_URL` di `eas.json` pada profile `preview` dan `production`:

```json
"env": {
  "EXPO_PUBLIC_API_URL": "https://domain-backend-anda.up.railway.app/api"
}
```

Lalu build APK:

```bash
npx eas-cli login
npx eas-cli init
npx eas-cli build --platform android --profile preview
```

## 9. Troubleshooting

### `No application encryption key has been specified`

`APP_KEY` belum diisi atau formatnya salah. Generate ulang dengan `php artisan key:generate --show`.

### Build gagal karena ekstensi PHP

Pastikan `composer.json` sudah berisi `ext-gd`, `ext-exif`, `ext-fileinfo`, dan `ext-pdo_mysql`, lalu push ulang. Railway akan rebuild dari awal.

### Upload foto gagal / foto hilang

- Pastikan volume sudah dimount ke `/app/storage/app/public`.
- Pastikan `php.ini` ikut ter-commit.
- Cek log Railway: **Deployments** → **View Logs**.

### Migrasi gagal

- Pastikan service MySQL sudah aktif.
- Cek kembali `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
- Jangan set `RAILPACK_SKIP_MIGRATIONS=true` kecuali memang ingin menjalankan migrasi manual.

### Log tidak muncul

Gunakan `LOG_CHANNEL=stderr` agar log Laravel langsung masuk ke Railway.
