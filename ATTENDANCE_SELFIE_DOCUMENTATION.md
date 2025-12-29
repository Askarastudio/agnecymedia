# Dokumentasi Sistem Absensi Digital (Selfie + GPS)

## 📋 Gambaran Umum

Sistem absensi telah diubah dari metode QR Code menjadi sistem absensi digital berbasis **Selfie + GPS** yang lebih modern dan user-friendly. Sistem ini dirancang untuk bekerja di semua perangkat (Desktop, iOS, Android) dengan antarmuka yang responsif.

### Fitur Utama:
1. **Absensi Selfie** - Karyawan mengambil foto selfie dengan timestamp dan lokasi
2. **Validasi GPS** - Verifikasi lokasi karyawan berada dalam radius kantor
3. **Aturan Per Departemen** - Admin dapat mengatur jam absensi berbeda untuk setiap departemen
4. **Deteksi Keterlambatan** - Sistem otomatis menandai jika karyawan terlambat
5. **Responsive Design** - Kompatibel dengan semua ukuran layar (Mobile, Tablet, Desktop)
6. **Public Access** - Karyawan tidak perlu login ke admin, hanya input ID karyawan

---

## 🚀 Fitur-Fitur Sistem

### 1. **Halaman Absensi Publik** 
URL: `/attendance/form`

Ini adalah interface utama yang diakses oleh karyawan. Tidak perlu autentikasi.

#### Langkah-Langkah Absensi:

**Step 1: Verifikasi ID Karyawan**
- Input ID Karyawan (misal: EMP-001)
- Sistem verifikasi melalui API `/attendance/api/verify-employee`
- Jika valid, tampilkan data karyawan dan aturan absensi

**Step 2: Konfirmasi Data**
- Tampilkan data karyawan (nama, departemen, ID)
- Tampilkan jam absensi untuk hari ini (check-in dan check-out)
- Tampilkan status absensi hari ini (sudah/belum check-in/check-out)
- Tombol mulai check-in atau check-out

**Step 3: Capture Selfie + GPS**
- Aktivkan kamera perangkat
- Tampilkan Live GPS status (hijau = aktif, merah = tidak aktif)
- Tampilkan koordinat latitude, longitude, dan akurasi
- User ambil foto selfie
- Foto akan dilengkapi timestamp dan koordinat GPS

**Step 4: Hasil Sukses**
- Konfirmasi absensi berhasil
- Tampilkan waktu check-in/checkout
- Jika terlambat, tampilkan pesan "STATUS TERLAMBAT: X menit"
- Tombol "Selesai" untuk kembali ke step 2

### 2. **Admin Panel - Pengaturan Aturan Absensi**
URL: `/attendance-rules` (Hanya HRD + Super Admin)

#### CRUD Operations:

**CREATE** (`/attendance-rules/create`)
- Pilih departemen (hanya departemen yang belum ada aturan)
- Set jam check-in (misal: 06:00 - 08:00)
- Set jam check-out (misal: 16:30 - 18:00)
- Konfigurasi GPS (wajib/opsional, radius dalam meter)
- Konfigurasi Selfie (wajib/opsional)

**READ** (`/attendance-rules`)
- Tabel semua aturan per departemen
- Kolom: Departemen, Check-in, Check-out, Radius GPS, Selfie, Status, Aksi

**UPDATE** (`/attendance-rules/{id}/edit`)
- Edit semua parameter aturan absensi
- Toggle aktif/nonaktif

**DELETE** (`/attendance-rules/{id}`)
- Hapus aturan (dengan konfirmasi)

### 3. **Data yang Disimpan (Model: Attendance)**

Setiap kali karyawan melakukan absensi, data berikut disimpan:

```
attendance_id
employee_id
attendance_date
checkin_at                  // Timestamp check-in
checkout_at                 // Timestamp check-out
status                      // present, late, absent
checkin_lat / checkin_lng   // GPS check-in
checkout_lat / checkout_lng // GPS check-out
checkin_selfie_path         // Path foto selfie check-in
checkout_selfie_path        // Path foto selfie check-out
is_checkin_late             // Boolean terlambat
late_minutes                // Jumlah menit terlambat
```

---

## 🔐 Sistem Validasi

### GPS Validation (Server-Side)
```
1. Client kirim: latitude, longitude, accuracy
2. Server ambil AttendanceRule untuk department karyawan
3. Hitung distance menggunakan Haversine formula
4. Jika distance > radius → TOLAK ("Anda di luar radius X meter")
5. Jika distance <= radius → TERIMA
```

### Time Validation
```
1. GET current time
2. Cek apakah dalam window check-in/checkout
3. Jika sebelum jam mulai → TOLAK ("Waktu belum dibuka")
4. Jika setelah jam berakhir → TERIMA tetapi tandai "LATE"
5. Jika dalam window → TERIMA sebagai "PRESENT"
```

### GPS Active Check
```
- Browser harus punya akses GPS (navigator.geolocation)
- GPS harus ON di device
- Akurasi harus reasonable (< 50m ideal)
- Jika tidak: Tampilkan warning dan BLOCK submit
```

---

## 📁 Struktur File

### Models:
- `AttendanceRule` - Aturan absensi per departemen
- `Attendance` - Record absensi karyawan
- `Department` - Hubungan dengan aturan
- `Employee` - Hubungan dengan absensi

### Controllers:
- `PublicAttendanceController` - API publik (verifikasi, selfie, GPS)
- `AttendanceRuleController` - CRUD aturan absensi

### Services:
- `AttendanceSelfieService` - Business logic absensi
  - `processCheckIn()` - Handle check-in dengan validasi
  - `processCheckOut()` - Handle check-out dengan validasi
  - `validateGpsLocation()` - Validasi GPS vs aturan
  - `calculateDistance()` - Haversine formula

### Views:
- `public/attendance-form.blade.php` - Form publik (Alpine.js)
- `attendance-rules/index.blade.php` - List aturan
- `attendance-rules/create.blade.php` - Form tambah aturan
- `attendance-rules/edit.blade.php` - Form edit aturan

### Routes:
```php
// Public routes (no auth)
Route::prefix('attendance')->group(function () {
    Route::get('form', 'PublicAttendanceController@form');
    Route::post('api/verify-employee', 'PublicAttendanceController@verifyEmployee');
    Route::post('api/get-status', 'PublicAttendanceController@getStatus');
    Route::post('api/check-in', 'PublicAttendanceController@processCheckIn');
    Route::post('api/check-out', 'PublicAttendanceController@processCheckOut');
});

// Admin routes (auth + permission)
Route::middleware('auth')->group(function () {
    Route::resource('attendance-rules', 'AttendanceRuleController');
});
```

### Migrations:
- `2024_12_29_create_attendance_rules_table` - Buat tabel rules
- `2024_12_29_add_selfie_to_attendances_table` - Tambah kolom selfie

### Seeders:
- `AttendanceRuleSeeder` - Seed default rules untuk setiap departemen
- `CreateAttendanceRulePermissionsSeeder` - Buat permissions
- `RolePermissionSeeder` (updated) - Assign permissions ke roles

---

## 🔄 User Flow

### Karyawan (Employee)
```
1. Buka browser → https://insiamedia.local/attendance/form
2. Input ID Karyawan (EMP-001)
3. Verifikasi berhasil → Lihat data & jam absensi
4. Click "Mulai Check-in"
5. Browser minta akses GPS → Izinkan
6. Lihat live GPS status (berubah hijau ketika terdeteksi)
7. Click "Ambil Foto"
8. Ambil selfie (dengan smartphone di posisi sudut ~45°)
9. Preview foto muncul
10. Click "Submit Check-in"
11. Konfirmasi sukses muncul
12. (Siang/sore) Repeat untuk check-out
```

### Admin (HRD)
```
1. Login → Dashboard
2. Sidebar: Manajemen Absensi → Aturan Absensi
3. Click "Tambah Aturan"
4. Pilih Departemen
5. Set jam check-in (06:00 - 08:00)
6. Set jam check-out (16:30 - 18:00)
7. Konfigurasi GPS radius (100m)
8. Wajibkan selfie (checklist)
9. Save
10. Lihat list semua aturan
11. Edit/Delete sesuai kebutuhan
```

---

## 🎨 UI/UX Features

### Responsive Design
- **Mobile** (< 768px): Full-width, touch-friendly buttons, stacked layout
- **Tablet** (768px - 1024px): 2-column layout untuk form
- **Desktop** (> 1024px): Centered max-width 2xl container

### Accessibility
- High contrast colors (indigo brand)
- Large touch targets (buttons min 48x48px)
- Clear error messages
- Form validation feedback
- GPS status indicator (visual + text)

### Performance
- Alpine.js untuk interaktivitas (lightweight)
- Base64 image compression untuk selfie
- Lazy load camera stream
- No page refresh (SPA-like experience)

---

## 🔧 Konfigurasi Database

### AttendanceRule Table
```sql
CREATE TABLE attendance_rules (
    id BIGINT PRIMARY KEY
    department_id BIGINT UNIQUE (FK)
    checkin_start_time TIME
    checkin_end_time TIME
    checkout_start_time TIME
    checkout_end_time TIME
    require_gps BOOLEAN DEFAULT true
    gps_radius_meters DECIMAL(8,2) DEFAULT 100
    require_selfie BOOLEAN DEFAULT true
    is_active BOOLEAN DEFAULT true
    timestamps
)
```

### Updated Attendance Table
```
+ checkin_selfie_path VARCHAR
+ checkout_selfie_path VARCHAR
+ checkin_note VARCHAR
+ checkout_note VARCHAR
+ is_checkin_late BOOLEAN
+ late_minutes INT
```

---

## 📊 Permissions & Roles

### HRD Role
- ✅ attendance-rule.view
- ✅ attendance-rule.create
- ✅ attendance-rule.edit
- ✅ attendance-rule.delete

### Finance Role
- ❌ Tidak ada akses (opsional ditambahkan)

### Manager Role
- ✅ attendance.view

### Staff Role
- ❌ Tidak ada (hanya public access)

### Super Admin
- ✅ Semua permissions

---

## 🚨 Validation Errors & Messages

### GPS Errors
```
❌ "GPS tidak tersedia atau dinonaktifkan. Harap aktifkan GPS untuk melanjutkan."
❌ "Anda berada di luar radius kantor. Jarak: 250m, Radius: 100m"
❌ "Tidak dapat mengakses kamera: [error message]"
```

### Time Errors
```
❌ "Waktu check-in belum dibuka atau sudah berakhir. Waktu: 06:00 - 08:00"
❌ "Anda sudah melakukan check-in hari ini."
```

### Employee Errors
```
❌ "ID Karyawan tidak ditemukan atau tidak aktif"
❌ "Aturan absensi belum dikonfigurasi untuk departemen Anda"
```

### Success Messages
```
✅ "Check-in berhasil"
✅ "Check-in berhasil (TERLAMBAT 15 menit)"
✅ "Check-out berhasil"
```

---

## 📱 Testing Checklist

### Desktop
- [ ] Form load dan responsif
- [ ] Camera access prompt muncul
- [ ] GPS coordinates update live
- [ ] Selfie capture works
- [ ] Submit check-in/checkout success

### Mobile (iOS)
- [ ] Landscape mode responsive
- [ ] Safari camera access works
- [ ] GPS accuracy acceptable
- [ ] Touch buttons work

### Mobile (Android)
- [ ] Chrome camera works
- [ ] GPS permissions granted
- [ ] Form fields accessible via keyboard
- [ ] Submit buttons work

### Offline Mode
- [ ] Form loads (assets cached)
- [ ] Camera still accessible
- [ ] GPS tries to update
- [ ] Clear error if submit without connection

---

## 🔄 Migration dari QR Code System

### Apa yang dihapus:
- ❌ QR Code generation
- ❌ AttendanceQrSession model
- ❌ QR code scanning views
- ❌ `processScan()` endpoint

### Apa yang bertahan:
- ✅ Attendance model (ditambah selfie fields)
- ✅ GPS validation logic
- ✅ Admin attendance management
- ✅ Attendance reports

### Data yang ada:
- ✅ Semua attendance records lama tetap tersimpan
- ✅ Bisa ambil laporan dari qr-sessions lama atau attendance records

---

## 📞 Support & Troubleshooting

### GPS tidak terdeteksi
1. Cek settings browser → Privacy → Location
2. Allow akses GPS ke website
3. Cek GPS phone aktif
4. Tunggu 5-10 detik untuk fix position

### Foto tidak terupload
1. Cek browser permission untuk camera
2. Cek storage space device cukup
3. Cek bandwidth connection

### Error "Di luar radius kantor"
1. Pastikan dekat dengan lokasi kantor
2. Check admin apakah radius GPS di-set dengan benar
3. Cek accuracy GPS (lebih baik jika outdoor)

---

## 🎓 Contoh Setup Awal

```bash
# 1. Run migrations
php artisan migrate

# 2. Seed data
php artisan db:seed --class=AttendanceRuleSeeder

# 3. Create permissions
php artisan db:seed --class=CreateAttendanceRulePermissionsSeeder

# 4. Assign to roles
php artisan db:seed --class=RolePermissionSeeder

# 5. Done! Karyawan bisa buka /attendance/form
```

---

**Version**: 1.0  
**Last Updated**: 2025-12-29  
**Author**: INSIAMEDIA Development Team
