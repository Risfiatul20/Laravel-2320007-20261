# 🚀 Panduan Deploy Backend Laravel ke Railway.app

## Persiapan Sudah Selesai ✅
- Procfile ✅
- nixpacks.toml ✅
- .gitignore sudah benar ✅

## Langkah Deploy ke Railway

### 1. Sign Up Railway
1. Buka https://railway.app
2. Click **Login** → **Login with GitHub**
3. Authorize Railway ke GitHub account Anda

### 2. Create New Project
1. Di dashboard Railway, click **New Project**
2. Pilih **Deploy from GitHub repo**
3. Authorize Railway untuk akses repositories
4. Pilih repository: **Laravel-2320007-20261**
5. Click **Deploy Now**

### 3. Add MySQL Database
1. Click **+ New** di project
2. Pilih **Database** → **Add MySQL**
3. Database akan otomatis dibuat dan connected

### 4. Configure Environment Variables
Click tab **Variables** di Laravel service, tambahkan:

```env
APP_NAME=RisfiatulAdawiyah
APP_ENV=production
APP_KEY=base64:GENERATE_INI_NANTI
APP_DEBUG=false
APP_URL=${{RAILWAY_PUBLIC_DOMAIN}}

DB_CONNECTION=mysql
DB_HOST=${{MYSQLHOST}}
DB_PORT=${{MYSQLPORT}}
DB_DATABASE=${{MYSQLDATABASE}}
DB_USERNAME=${{MYSQLUSER}}
DB_PASSWORD=${{MYSQLPASSWORD}}

FILESYSTEM_DISK=public
SESSION_DRIVER=database
QUEUE_CONNECTION=database
```

**PENTING:** Railway akan auto-inject variabel MySQL (MYSQLHOST, MYSQLPORT, dll)

### 5. Generate APP_KEY
Di terminal lokal:
```bash
cd d:\mobile2_2320007_20262\mobile2_2320007_20262\RisfiatulAppApi
php artisan key:generate --show
```
Copy hasilnya (misal: `base64:xxxxx`) dan paste ke variable `APP_KEY`

### 6. Enable Public Domain
1. Di Laravel service, click tab **Settings**
2. Scroll ke **Networking**
3. Click **Generate Domain**
4. Dapat URL seperti: `risfiatul-app-production.up.railway.app`
5. Copy URL ini untuk update mobile app nanti

### 7. Deploy & Monitor
1. Railway akan otomatis build & deploy (5-10 menit)
2. Monitor di tab **Deployments**
3. Jika sukses, status akan **Success ✓**
4. Check logs di tab **Logs**

### 8. Test API Endpoints
Buka browser dan test:
- `https://your-app.up.railway.app/api/register` (POST)
- `https://your-app.up.railway.app/api/login` (POST)

Gunakan Postman/Insomnia untuk test POST requests.

## Troubleshooting

### Error "No application encryption key"
- Generate APP_KEY dengan `php artisan key:generate --show`
- Tambahkan ke Railway Variables

### Error "Storage link failed"
- Sudah ditangani di Procfile dengan `php artisan storage:link --force`

### Error "Class not found"
- Railway akan auto-run `composer install`
- Check logs untuk detail error

### Database Migration Error
- Check MySQL service sudah running
- Check DB credentials di Variables

## Update Backend (Setelah Deploy)
Setiap kali push ke GitHub:
```bash
git add .
git commit -m "Update backend"
git push origin main
```
Railway akan otomatis re-deploy!

## URL Production
Setelah deploy berhasil, Anda akan dapat:
- Backend URL: `https://your-app.up.railway.app`
- API Base: `https://your-app.up.railway.app/api`

## Next Steps
1. ✅ Deploy backend berhasil
2. ⏳ Update API_BASE_URL di mobile app
3. ⏳ Test API dari mobile app
4. ⏳ Deploy mobile app dengan EAS
