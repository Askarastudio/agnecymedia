# INSIA Media ERP System

ERP System untuk INSIA Media dengan Laravel 11 + MySQL + Tailwind CSS (AdminTW)

## Fitur Modul 1

### 1. Login & Dashboard
- Login dengan email/username + password
- Remember me
- Dashboard KPI (karyawan aktif, absensi, payroll)
- Grafik absensi
- Shortcut menu

### 2. Management User + RBAC
- User Management
- Role & Permission Management
- Menu Management dengan dynamic sidebar
- Akses kontrol granular

### 3. Human Resource
- Data Master Karyawan (NIK, nama, jabatan, departemen, dll)
- Upload & Manajemen Dokumen Karyawan (KTP, NPWP, Ijazah, dll)
- Department & Position Management

### 4. Absensi QR Code + Geofence
- Generate QR Code dinamis per sesi
- Validasi lokasi (radius dari kantor)
- Check-in/Check-out dengan GPS tracking
- Office Location Management
- Anti double-scan

### 5. Payroll
- Generate payroll bulanan
- Komponen: gaji pokok, tunjangan, potongan, lembur
- Integrasi dengan data absensi
- Generate slip gaji PDF
- Status: draft → approved → paid

## Instalasi

```bash
# Clone repository
git clone <repository-url>
cd INSIAMEDIA

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Setup database (edit .env terlebih dahulu)
php artisan migrate --seed

# Build assets
npm run dev

# Run server
php artisan serve
```

## Default Login

```
Super Admin:
Email: admin@insiamedia.com
Password: password

HRD:
Email: hrd@insiamedia.com
Password: password

Finance:
Email: finance@insiamedia.com
Password: password
```

## Teknologi

- **Backend**: Laravel 11
- **Database**: MySQL
- **Frontend**: Tailwind CSS (AdminTW Template)
- **QR Code**: SimpleSoftwareIO/simple-qrcode
- **PDF**: Barryvdh/laravel-dompdf
- **Icons**: Heroicons

## Struktur Database

### Auth & RBAC
- users
- roles
- permissions
- role_user
- permission_role
- menus
- menu_role

### HR
- employees
- employee_documents
- departments
- positions

### Attendance
- office_locations
- attendance_qr_sessions
- attendances

### Payroll
- payroll_periods
- payroll_items
- payroll_components
- payroll_item_components

## Fitur Standar

✅ Search + Pagination di semua tabel
✅ Responsive mobile (Android/iOS)
✅ Server-side processing
✅ RBAC dynamic menu
✅ File upload security
✅ GPS/Geofence validation
✅ QR Code security

## License

MIT License
