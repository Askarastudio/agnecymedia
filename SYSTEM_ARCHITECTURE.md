# 📋 SYSTEM ARCHITECTURE - ATTENDANCE SELFIE + GPS

```
┌─────────────────────────────────────────────────────────────────────┐
│                     INSIAMEDIA HR ERP - ATTENDANCE v2.0              │
└─────────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────────┐
│                           PUBLIC LAYER (No Auth)                      │
├──────────────────────────────────────────────────────────────────────┤
│                                                                        │
│  ┌─────────────────────────────────────────────────────────────────┐ │
│  │  /attendance/form  (PublicAttendanceController)                 │ │
│  │  ┌───────────┐   ┌───────────┐   ┌───────────┐  ┌───────────┐ │ │
│  │  │  Step 1   │ → │  Step 2   │ → │  Step 3   │→ │  Step 4   │ │ │
│  │  │ Verify ID │   │ Confirm   │   │ Selfie +  │  │  Success  │ │ │
│  │  │ Employee  │   │   Data    │   │    GPS    │  │  Message  │ │ │
│  │  └───────────┘   └───────────┘   └───────────┘  └───────────┘ │ │
│  │                                                                  │ │
│  │  ALPINE.JS Component:                                           │ │
│  │  ├─ Camera Access (navigator.mediaDevices)                     │ │
│  │  ├─ GPS Monitoring (navigator.geolocation.watchPosition)      │ │
│  │  ├─ Photo Capture (Canvas + Base64)                           │ │
│  │  ├─ Distance Calculation (Haversine Formula)                   │ │
│  │  └─ Form Validation                                            │ │
│  │                                                                  │ │
│  │  API Endpoints:                                                │ │
│  │  POST /attendance/api/verify-employee                          │ │
│  │  POST /attendance/api/get-status                              │ │
│  │  POST /attendance/api/check-in                                │ │
│  │  POST /attendance/api/check-out                               │ │
│  └─────────────────────────────────────────────────────────────────┘ │
│                                                                        │
└──────────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────────┐
│                    ADMIN LAYER (Auth + Permission)                    │
├──────────────────────────────────────────────────────────────────────┤
│                                                                        │
│  ┌─────────────────────────────────────────────────────────────────┐ │
│  │  /attendance-rules (AttendanceRuleController)                   │ │
│  │                                                                  │ │
│  │  ┌────────────┐  ┌────────────┐  ┌────────────┐               │ │
│  │  │  INDEX     │→ │  CREATE    │→ │   EDIT     │→ DELETE       │ │
│  │  │            │  │            │  │            │                │ │
│  │  │ List Rules │  │ New Rule   │  │ Update     │                │ │
│  │  │ per Dept   │  │ by Dept    │  │ Settings   │                │ │
│  │  └────────────┘  └────────────┘  └────────────┘               │ │
│  │                                                                  │ │
│  │  Features:                                                       │ │
│  │  • Set check-in window (06:00 - 08:00)                         │ │
│  │  • Set checkout window (16:30 - 18:00)                        │ │
│  │  • Configure GPS radius (100m default)                         │ │
│  │  • Toggle selfie requirement (mandatory/optional)             │ │
│  │  • Activate/Deactivate rules                                   │ │
│  │                                                                  │ │
│  └─────────────────────────────────────────────────────────────────┘ │
│                                                                        │
│  Permissions Required:                                                │
│  • attendance-rule.view                                               │
│  • attendance-rule.create                                             │
│  • attendance-rule.edit                                               │
│  • attendance-rule.delete                                             │
│                                                                        │
└──────────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────────┐
│                        BUSINESS LOGIC LAYER                            │
├──────────────────────────────────────────────────────────────────────┤
│                                                                        │
│  AttendanceSelfieService                                              │
│  ├─ processCheckIn($employee, $rule, $lat, $lng, $selfie)           │
│  │  ├─ Validate GPS location                                         │
│  │  ├─ Validate time window                                          │
│  │  ├─ Detect if late                                                │
│  │  ├─ Save selfie to storage                                        │
│  │  └─ Create attendance record                                      │
│  │                                                                    │
│  ├─ processCheckOut($employee, $rule, $lat, $lng, $selfie)          │
│  │  ├─ Validate GPS location                                         │
│  │  ├─ Validate time window                                          │
│  │  ├─ Save selfie to storage                                        │
│  │  └─ Update attendance record                                      │
│  │                                                                    │
│  ├─ validateGpsLocation($lat, $lng, $rule)                          │
│  │  ├─ Get office location from department                           │
│  │  ├─ Calculate distance (Haversine)                                │
│  │  └─ Compare with rule.gps_radius_meters                           │
│  │                                                                    │
│  ├─ calculateDistance($lat1, $lng1, $officeLocation)                │
│  │  └─ Haversine formula (Earth radius: 6371km)                     │
│  │                                                                    │
│  ├─ isValidCheckInTime($rule)                                       │
│  │  └─ Check if now between checkin_start - checkin_end            │
│  │                                                                    │
│  └─ isCheckInLate($rule)                                            │
│     └─ Check if now > checkin_end                                   │
│                                                                        │
└──────────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────────┐
│                       DATA ACCESS LAYER (Models)                      │
├──────────────────────────────────────────────────────────────────────┤
│                                                                        │
│  AttendanceRule                                                       │
│  ├─ id (PK)                                                           │
│  ├─ department_id (FK, UNIQUE)                                       │
│  ├─ checkin_start_time, checkin_end_time                            │
│  ├─ checkout_start_time, checkout_end_time                          │
│  ├─ require_gps (boolean)                                            │
│  ├─ gps_radius_meters (decimal)                                      │
│  ├─ require_selfie (boolean)                                         │
│  ├─ is_active (boolean)                                              │
│  └─ relationships:                                                    │
│     └─ department() → Department                                      │
│                                                                        │
│  Attendance (UPDATED)                                                │
│  ├─ id (PK)                                                           │
│  ├─ employee_id (FK)                                                 │
│  ├─ attendance_date (date)                                           │
│  ├─ checkin_at, checkout_at (timestamps)                            │
│  ├─ checkin_lat, checkin_lng (GPS)                                  │
│  ├─ checkout_lat, checkout_lng (GPS)                                │
│  ├─ [NEW] checkin_selfie_path (string)                              │
│  ├─ [NEW] checkout_selfie_path (string)                             │
│  ├─ [NEW] is_checkin_late (boolean)                                 │
│  ├─ [NEW] late_minutes (integer)                                    │
│  ├─ status (enum: present, late, absent, leave, sick, duty, off)    │
│  └─ relationships:                                                    │
│     ├─ employee() → Employee                                          │
│     └─ session() → AttendanceQrSession (optional)                    │
│                                                                        │
│  Department (UPDATED)                                                │
│  └─ relationships:                                                    │
│     ├─ attendanceRule() → AttendanceRule (1:1)                       │
│     └─ officeLocations() → OfficeLocation (hasManyThrough)          │
│                                                                        │
│  Employee                                                             │
│  └─ relationships:                                                    │
│     └─ attendances() → Attendance (1:N)                              │
│                                                                        │
└──────────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────────┐
│                         STORAGE LAYER                                  │
├──────────────────────────────────────────────────────────────────────┤
│                                                                        │
│  Directory: storage/app/public/attendance-selfies/                   │
│  Structure: YYYY/MM/DD/selfie_{employee_id}_{type}_{timestamp}.jpg  │
│                                                                        │
│  Example:                                                             │
│  storage/app/public/attendance-selfies/2025/12/29/                  │
│  ├─ selfie_1_checkin_20251229_085432.jpg                           │
│  └─ selfie_1_checkout_20251229_173215.jpg                          │
│                                                                        │
└──────────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────────┐
│                      VALIDATION FLOW                                   │
├──────────────────────────────────────────────────────────────────────┤
│                                                                        │
│  CHECK-IN FLOW:                                                       │
│  ───────────────                                                      │
│                                                                        │
│  User Input:                                                          │
│  ├─ employee_id                                                       │
│  ├─ latitude, longitude                                              │
│  ├─ accuracy                                                          │
│  └─ selfie_image (base64)                                            │
│           │                                                            │
│           ▼                                                            │
│  ┌─ GPS Already Tracked? ─────────────────────────────┐              │
│  │ YES: Continue                                       │              │
│  │ NO:  REJECT "GPS not detected"                     │              │
│  └───────────────────────────────────────────────────┘              │
│           │                                                            │
│           ▼                                                            │
│  ┌─ Employee Found & Active? ───────────────────────┐               │
│  │ YES: Continue                                    │               │
│  │ NO:  REJECT "Employee not found"                 │               │
│  └───────────────────────────────────────────────────┘              │
│           │                                                            │
│           ▼                                                            │
│  ┌─ Valid Time Window? ──────────────────────────────┐              │
│  │ YES (06:00-08:00): Continue                       │              │
│  │ NO:  REJECT "Check-in time not open"             │              │
│  └───────────────────────────────────────────────────┘              │
│           │                                                            │
│           ▼                                                            │
│  ┌─ GPS Within Radius? ──────────────────────────────┐              │
│  │ YES (< 100m): Continue                            │              │
│  │ NO:  REJECT "Outside office radius (250m)"       │              │
│  └───────────────────────────────────────────────────┘              │
│           │                                                            │
│           ▼                                                            │
│  ┌─ Already Checked In? ─────────────────────────────┐              │
│  │ YES: REJECT "Already checked in"                 │              │
│  │ NO:  Continue                                    │              │
│  └───────────────────────────────────────────────────┘              │
│           │                                                            │
│           ▼                                                            │
│  ✅ ACCEPT:                                                           │
│  ├─ Save selfie to storage/app/public/attendance-selfies/           │
│  ├─ Create/Update attendance record                                  │
│  ├─ Set is_checkin_late = true/false                                │
│  ├─ Calculate late_minutes if late                                  │
│  ├─ Set status = 'present' or 'late'                               │
│  └─ Return success + time + status                                  │
│                                                                        │
└──────────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────────┐
│                        FILE STRUCTURE                                  │
├──────────────────────────────────────────────────────────────────────┤
│                                                                        │
│  app/                                                                 │
│  ├─ Http/Controllers/                                               │
│  │  ├─ PublicAttendanceController.php [NEW]                         │
│  │  ├─ AttendanceRuleController.php [NEW]                           │
│  │  └─ AttendanceController.php [EXISTING]                          │
│  ├─ Models/                                                          │
│  │  ├─ AttendanceRule.php [NEW]                                     │
│  │  ├─ Attendance.php [UPDATED]                                     │
│  │  └─ Department.php [UPDATED]                                     │
│  ├─ Services/                                                        │
│  │  ├─ AttendanceSelfieService.php [NEW]                            │
│  │  └─ AttendanceService.php [LEGACY - QR Code]                    │
│  └─ Policies/                                                        │
│     └─ AttendanceRulePolicy.php [NEW]                               │
│                                                                        │
│  database/                                                            │
│  ├─ migrations/                                                      │
│  │  ├─ 2024_12_29_create_attendance_rules_table.php [NEW]           │
│  │  └─ 2024_12_29_add_selfie_to_attendances_table.php [NEW]        │
│  └─ seeders/                                                         │
│     ├─ AttendanceRuleSeeder.php [NEW]                               │
│     ├─ CreateAttendanceRulePermissionsSeeder.php [NEW]              │
│     └─ RolePermissionSeeder.php [UPDATED]                           │
│                                                                        │
│  resources/views/                                                    │
│  ├─ public/                                                          │
│  │  └─ attendance-form.blade.php [NEW - Main Form]                  │
│  └─ attendance-rules/                                                │
│     ├─ index.blade.php [NEW]                                        │
│     ├─ create.blade.php [NEW]                                       │
│     └─ edit.blade.php [NEW]                                         │
│                                                                        │
│  routes/                                                              │
│  └─ web.php [UPDATED - New routes]                                 │
│                                                                        │
└──────────────────────────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────────────────────┐
│                      PERMISSIONS HIERARCHY                             │
├──────────────────────────────────────────────────────────────────────┤
│                                                                        │
│  Super Admin                                                          │
│  └─ ✅ ALL permissions including:                                    │
│     └─ attendance-rule.* (view, create, edit, delete)              │
│                                                                        │
│  HRD Role                                                             │
│  └─ ✅ attendance-rule.* (view, create, edit, delete)              │
│     └─ Can manage aturan absensi per departemen                    │
│                                                                        │
│  Finance Role                                                         │
│  └─ ❌ No attendance-rule permissions                               │
│                                                                        │
│  Manager Role                                                         │
│  └─ ✅ attendance-rule.view (read-only)                            │
│     └─ Can view rules tapi tidak edit                              │
│                                                                        │
│  Staff Role                                                           │
│  └─ ❌ No admin access                                               │
│     └─ Hanya bisa akses public form: /attendance/form               │
│                                                                        │
└──────────────────────────────────────────────────────────────────────┘
```

## 🔌 Integration Points

```
┌─────────────────────────────────┐
│   BROWSER (Client-Side)         │
│   ├─ Alpine.js                  │
│   ├─ Camera API                 │
│   ├─ Geolocation API            │
│   └─ Canvas API                 │
└──────────────┬──────────────────┘
               │
               ▼
    ┌──────────────────────┐
    │  Laravel Backend     │
    ├──────────────────────┤
    │  • Validation        │
    │  • GPS Distance Calc │
    │  • Business Logic    │
    │  • File Storage      │
    └──────────────────────┘
               │
               ▼
    ┌──────────────────────┐
    │  MySQL Database      │
    ├──────────────────────┤
    │  • attendance_rules  │
    │  • attendances       │
    │  • employees         │
    │  • departments       │
    └──────────────────────┘
               │
               ▼
    ┌──────────────────────┐
    │  File Storage        │
    ├──────────────────────┤
    │  • Selfie Photos     │
    │  • Path Tracking     │
    └──────────────────────┘
```

---

**Architecture v2.0 - Selfie + GPS System**  
**Last Updated: 2025-12-29**
