# 🚀 Quick Start Guide - INSIA Media ERP

## Instalasi Cepat (5 Menit!)

### 1. Install Dependencies
```bash
cd d:/Projects/INSIAMEDIA
composer install
npm install
```

### 2. Setup Database
```bash
# Buat database
mysql -u root -p
CREATE DATABASE insiamedia_erp;
EXIT;

# Copy environment
copy .env.example .env

# Edit .env, sesuaikan:
# DB_DATABASE=insiamedia_erp
# DB_USERNAME=root
# DB_PASSWORD=

# Generate key
php artisan key:generate
```

### 3. Migrate & Seed
```bash
php artisan migrate --seed
```

### 4. Install QR & PDF Package
```bash
composer require simplesoftwareio/simple-qrcode
composer require barryvdh/laravel-dompdf
```

### 5. Setup Storage
```bash
php artisan storage:link
mkdir storage\app\private\employee-documents
```

### 6. Build & Run
```bash
# Terminal 1: Build assets
npm run dev

# Terminal 2: Run server
php artisan serve
```

### 7. Login
```
URL: http://localhost:8000
Email: admin@insiamedia.com
Password: password
```

## 🎯 Default Accounts

| Role | Email | Password | Access |
|------|-------|----------|--------|
| Super Admin | admin@insiamedia.com | password | Full Access |
| HRD | hrd@insiamedia.com | password | HR + Attendance |
| Finance | finance@insiamedia.com | password | Payroll |
| Manager | manager@insiamedia.com | password | View Only |
| Staff | staff@insiamedia.com | password | Scan QR + View Slip |

## 📋 Menu Struktur

```
Dashboard
├── KPI Cards (Total Karyawan, Hadir, Terlambat, Payroll)
├── Chart Absensi 7 Hari
└── Recent Attendance

User Management (Super Admin Only)
├── Users
├── Roles
├── Permissions
└── Menus

Human Resource (HRD)
├── Employees (CRUD + Search + Pagination)
├── Departments
└── Positions

Attendance (HRD + All Staff)
├── Generate QR Session
├── Scan QR (Check-in/Check-out)
├── Attendance Log
└── Office Locations

Payroll (Finance)
├── Periods (CRUD + Generate + Approve)
├── Components
└── Download Slip Gaji
```

## 🔑 Permission System

Format: `module.action`

Examples:
- `employee.view` - Lihat list karyawan
- `employee.create` - Tambah karyawan
- `attendance.scan` - Scan QR
- `payroll.generate` - Generate payroll
- `payroll.approve` - Approve payroll

## 📱 Mobile Access (Attendance)

1. Buka browser mobile
2. Login sebagai Staff
3. Menu: Attendance → Scan QR
4. Izinkan akses kamera & lokasi
5. Input kode karyawan
6. Pilih Check-in / Check-out
7. Scan QR Code

## 🛠️ Development Tips

### Membuat Controller Baru
```php
php artisan make:controller NamaController
```

Copy pattern dari `EmployeeController.php` untuk CRUD lengkap.

### Membuat View Baru
Copy dari `employees/index.blade.php` dan sesuaikan:
- Search form
- Table columns
- Pagination

### Testing Permission
```php
@can('permission.code')
    <!-- Content -->
@endcan
```

### Testing Role
```php
@role('role-code')
    <!-- Content -->
@endrole
```

## 🐛 Common Issues

### Assets 404
```bash
npm run dev
```

### Permission Denied
Pastikan storage writable

### QR Scanner Tidak Jalan
- HTTPS required (atau localhost)
- Izinkan camera permission
- Check browser compatibility

## 📞 Troubleshooting

**Database Connection Failed**
- Check `.env` DB settings
- Pastikan MySQL running
- Database sudah dibuat

**Menu Tidak Muncul**
- Clear cache: `php artisan config:clear`
- Re-seed: `php artisan db:seed --class=MenuSeeder`

**Permission Denied**
- Check user role
- Re-seed permissions: `php artisan db:seed --class=PermissionSeeder`

## 🎨 Customize

### Logo
Edit di `resources/views/layouts/app.blade.php` line 28

### Colors
Edit di `tailwind.config.js`

### Default Permissions
Edit di `database/seeders/PermissionSeeder.php`

### Payroll Rules
Edit di `app/Services/PayrollService.php`

---

**Happy Coding! 🚀**

Jika ada masalah, lihat dokumentasi lengkap di:
- `INSTALLATION.md` - Panduan instalasi detail
- `TODO.md` - Daftar file yang perlu dibuat
- `PROJECT_SUMMARY.md` - Summary lengkap proyek
