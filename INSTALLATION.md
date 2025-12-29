# 🚀 Panduan Instalasi INSIA Media ERP

## Prerequisites

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL >= 5.7 atau MariaDB >= 10.3
- Git

## Step 1: Clone & Setup Project

```bash
# Jika belum ada Laravel, install dulu
cd d:/Projects/INSIAMEDIA

# Install dependencies
composer install
npm install
```

## Step 2: Environment Configuration

```bash
# Copy file .env
copy .env.example .env

# Generate application key
php artisan key:generate
```

Edit file `.env` sesuaikan database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=insiamedia_erp
DB_USERNAME=root
DB_PASSWORD=
```

## Step 3: Database Setup

```bash
# Buat database di MySQL
mysql -u root -p
CREATE DATABASE insiamedia_erp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

# Jalankan migrations
php artisan migrate

# Jalankan seeders
php artisan db:seed
```

## Step 4: Storage & Permissions

```bash
# Buat symbolic link storage
php artisan storage:link

# Buat folder untuk private documents
mkdir storage\app\private
mkdir storage\app\private\employee-documents

# Set permissions (jika di Linux/Mac)
chmod -R 775 storage bootstrap/cache
```

## Step 5: Install QR Code & PDF Packages

```bash
composer require simplesoftwareio/simple-qrcode
composer require barryvdh/laravel-dompdf
```

Publish config untuk dompdf:
```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProviderLaravel11"
```

## Step 6: Build Assets

```bash
# Development
npm run dev

# Production
npm run build
```

## Step 7: Run Application

```bash
# Start Laravel development server
php artisan serve

# Akses aplikasi di browser
http://localhost:8000
```

## 🔐 Default Login Credentials

Setelah seeder berhasil dijalankan:

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@insiamedia.com | password |
| HRD | hrd@insiamedia.com | password |
| Finance | finance@insiamedia.com | password |
| Manager | manager@insiamedia.com | password |
| Staff | staff@insiamedia.com | password |

## 📋 Checklist After Installation

- [ ] Database berhasil di-migrate
- [ ] Seeders berhasil dijalankan
- [ ] Login sebagai Super Admin berhasil
- [ ] Menu sidebar muncul sesuai role
- [ ] Dashboard menampilkan KPI
- [ ] Storage link berhasil dibuat
- [ ] Private storage folder sudah dibuat
- [ ] Assets (CSS/JS) ter-compile dengan baik

## 🛠️ Troubleshooting

### Error: "No application encryption key has been specified"
```bash
php artisan key:generate
```

### Error: "SQLSTATE[HY000] [1049] Unknown database"
Buat database dulu di MySQL sesuai nama di `.env`

### Error: Storage link tidak berfungsi
```bash
# Hapus link lama jika ada
rmdir public\storage

# Buat ulang
php artisan storage:link
```

### Assets tidak ter-load (404)
```bash
# Pastikan Vite running untuk development
npm run dev

# Atau build untuk production
npm run build
```

### Permission denied di storage (Linux/Mac)
```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### QR Code tidak muncul
```bash
# Pastikan package terinstall
composer require simplesoftwareio/simple-qrcode

# Clear cache
php artisan config:clear
php artisan cache:clear
```

## 📦 Additional Setup (Optional)

### Setup Queue Worker (untuk background jobs)
```bash
php artisan queue:work
```

### Setup Task Scheduler (untuk cron jobs)
Tambahkan di crontab (Linux) atau Task Scheduler (Windows):
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### Setup Mail (untuk notifications)
Edit `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@insiamedia.com
MAIL_FROM_NAME="${APP_NAME}"
```

## 🔄 Update Application

```bash
# Pull latest code
git pull origin main

# Update dependencies
composer install
npm install

# Run migrations
php artisan migrate

# Clear cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Rebuild assets
npm run build
```

## 🐛 Debug Mode

Untuk development, set di `.env`:
```env
APP_ENV=local
APP_DEBUG=true
```

Untuk production, set:
```env
APP_ENV=production
APP_DEBUG=false
```

## 📞 Support

Jika ada masalah, hubungi:
- Email: support@insiamedia.com
- Developer: [Your Contact]

---

**Selamat! Aplikasi INSIA Media ERP sudah siap digunakan! 🎉**
