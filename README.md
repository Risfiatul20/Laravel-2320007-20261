# Laravel-2320007-20261

Backend API Laravel 13 untuk Aplikasi Mobile 2 - Minimarket App

Praktikum Modul 11 - Pemrograman Mobile 2

## Teknologi yang Digunakan
- Laravel 13
- MySQL
- Laravel Sanctum (API Authentication)
- PHP 8.2+

## Fitur API
- **POST /api/register** - Registrasi user baru
- **POST /api/login** - Login dan dapatkan token
- **GET /api/profile** - Ambil data user (perlu token)
- **POST /api/logout** - Logout dan hapus token

## Database
- Database: `db_risfiatul_app`
- Table: `users` (id, name, email, no_hp, foto, password, timestamps)

## Cara Menjalankan
```bash
# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate key
php artisan key:generate

# Setup database di .env
DB_DATABASE=db_risfiatul_app
DB_USERNAME=root
DB_PASSWORD=

# Jalankan migrasi
php artisan migrate

# Jalankan server (untuk mobile perlu bind 0.0.0.0)
php artisan serve --host=0.0.0.0 --port=8000
```

## API Authentication
Menggunakan Laravel Sanctum dengan Bearer Token.

Header yang diperlukan:
```
Authorization: Bearer {token}
Accept: application/json
Content-Type: application/json
```
