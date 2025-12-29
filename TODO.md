# 📋 Daftar File yang Perlu Dibuat Manual

Berikut adalah file-file controller, view, dan helper tambahan yang perlu dibuat untuk melengkapi sistem ERP INSIA Media:

## 🎯 Controllers (app/Http/Controllers/)

### User Management
1. **UserController.php** - CRUD user management dengan assign role
2. **RoleController.php** - CRUD role dengan sync permissions
3. **PermissionController.php** - CRUD permissions
4. **MenuController.php** - CRUD menu dengan parent-child relationship

### HR Management  
5. **DepartmentController.php** - CRUD departments
6. **PositionController.php** - CRUD positions
7. **EmployeeDocumentController.php** - Upload, download, delete employee documents

### Attendance
8. **OfficeLocationController.php** - CRUD office locations dengan lat/lng
9. **AttendanceQrSessionController.php** - Generate QR session, show QR code
10. **AttendanceController.php** - Scan QR, check-in/out dengan geofence validation

### Payroll
11. **PayrollPeriodController.php** - CRUD periods, generate payroll, approve, download slip
12. **PayrollComponentController.php** - CRUD payroll components

## 📄 Views (resources/views/)

### Employees
- `employees/create.blade.php` - Form tambah karyawan
- `employees/edit.blade.php` - Form edit karyawan
- `employees/show.blade.php` - Detail karyawan + dokumen

### Users
- `users/index.blade.php` - List users dengan search & pagination
- `users/create.blade.php` - Form create user + assign role
- `users/edit.blade.php` - Form edit user + ubah role

### Roles & Permissions
- `roles/index.blade.php` - List roles
- `roles/create.blade.php` - Form create role
- `roles/edit.blade.php` - Form edit role + sync permissions
- `permissions/index.blade.php` - List permissions
- `permissions/create.blade.php` - Form create permission
- `permissions/edit.blade.php` - Form edit permission

### Menus
- `menus/index.blade.php` - List menus tree view
- `menus/create.blade.php` - Form create menu
- `menus/edit.blade.php` - Form edit menu + assign to roles

### Departments & Positions
- `departments/index.blade.php` - List departments
- `departments/create.blade.php` - Form create department
- `departments/edit.blade.php` - Form edit department
- `positions/index.blade.php` - List positions
- `positions/create.blade.php` - Form create position
- `positions/edit.blade.php` - Form edit position

### Office Locations
- `office-locations/index.blade.php` - List lokasi kantor
- `office-locations/create.blade.php` - Form create location + map
- `office-locations/edit.blade.php` - Form edit location

### Attendance
- `qr-sessions/index.blade.php` - List QR sessions
- `qr-sessions/create.blade.php` - Form generate QR session
- `qr-sessions/show.blade.php` - Display QR code
- `attendances/index.blade.php` - List attendance dengan filter
- `attendances/scan.blade.php` - QR Scanner page dengan camera + GPS

### Payroll
- `payroll-periods/index.blade.php` - List payroll periods
- `payroll-periods/create.blade.php` - Form create period
- `payroll-periods/show.blade.php` - Detail period + list items
- `payroll-periods/items.blade.php` - List payroll items per period
- `payroll-components/index.blade.php` - List components
- `payroll-components/create.blade.php` - Form create component
- `payroll-components/edit.blade.php` - Form edit component

### PDF
- `pdf/payroll-slip.blade.php` - Template slip gaji PDF

## 🛠️ Helpers & Services

### App/Services/
1. **AttendanceService.php** - Logic untuk validasi geofence, check-in/out
2. **PayrollService.php** - Logic generate payroll, calculate salary
3. **QrCodeService.php** - Generate QR code untuk attendance

### App/Helpers/
1. **helpers.php** - Global helper functions (format currency, date, etc)

## 📱 Responsive Components

### resources/views/components/
1. **table.blade.php** - Reusable responsive table component
2. **pagination.blade.php** - Custom pagination links
3. **modal.blade.php** - Modal component
4. **alert.blade.php** - Alert notification component

## 🔐 Blade Directives (Sudah ada di User model)

Gunakan di views:
```blade
@can('permission.code')
    <!-- Content -->
@endcan

@role('role-code')
    <!-- Content -->
@endrole
```

## 📦 Package Tambahan yang Perlu Diinstall

```bash
composer require simplesoftwareio/simple-qrcode
composer require barryvdh/laravel-dompdf
```

## ⚙️ Konfigurasi Storage

Buat symbolic link untuk storage:
```bash
php artisan storage:link
```

Buat folder private storage:
```bash
mkdir storage/app/private
mkdir storage/app/private/employee-documents
```

## 🎨 Assets Tambahan

### resources/js/
1. **qr-scanner.js** - QR Scanner logic menggunakan WebRTC
2. **geolocation.js** - GPS tracking logic
3. **charts.js** - Chart configurations

### public/
- Logo aplikasi
- Favicon
- Placeholder images

## 📝 Database Indexes (Opsional untuk Performance)

Tambahkan di migration jika diperlukan:
```php
$table->index(['employee_id', 'attendance_date']);
$table->index(['status', 'created_at']);
```

## 🚀 Fitur Lanjutan (Opsional)

1. **Export Excel** - Export data ke Excel menggunakan Laravel Excel
2. **Import Excel** - Import karyawan bulk dari Excel  
3. **Notifications** - Email/SMS notifikasi untuk payroll, attendance
4. **Audit Log** - Track semua perubahan data
5. **API** - RESTful API untuk mobile app
6. **2FA** - Two Factor Authentication
7. **Password Reset** - Forgot password functionality
8. **Profile Management** - User dapat update profile sendiri
9. **Settings** - System settings (company info, payroll rules, etc)

## 📊 Testing

Buat unit tests untuk:
- Model relationships
- Permission checking
- Geofence validation
- Payroll calculation

## 📖 Documentation

Buat API documentation menggunakan:
- Scribe
- Swagger/OpenAPI

---

**Note**: Semua file di atas mengikuti pattern yang sama dengan file yang sudah dibuat (EmployeeController, dashboard, dll). Gunakan sebagai template dan sesuaikan dengan kebutuhan masing-masing modul.
