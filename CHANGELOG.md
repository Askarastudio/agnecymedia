# Changelog

All notable changes to the INSIA Media ERP System will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2024-01-15

### 🎉 Initial Release - Production Ready!

#### Added
- **Authentication System**
  - Login with username/email + password
  - Remember me functionality
  - Logout with session cleanup
  - Last login tracking

- **Dashboard Module**
  - Real-time KPI cards (total employees, attendance today, payroll this month)
  - 7-day attendance chart using Chart.js
  - Responsive card layout
  - Dynamic greeting based on time

- **User Management Module**
  - CRUD operations for users
  - Multiple roles assignment per user
  - Active/inactive status toggle
  - Search by name, username, email
  - Filter by role and status
  - Prevent self-deletion
  - Password validation with confirmation

- **RBAC (Role-Based Access Control)**
  - 4 default roles: Super Admin, HRD, Finance, Employee
  - 50+ granular permissions
  - Dynamic menu system based on roles
  - Custom Blade directives: @role(), @hasanyrole()
  - Permission middleware for route protection
  - Many-to-many relationships (User-Role-Permission)

- **Human Resource Management**
  - **Master Data:**
    - Department CRUD with employee relationship validation
    - Position CRUD with employee relationship validation
    - Office Location CRUD with GPS coordinates and geofence radius
  
  - **Employee Management:**
    - Auto-generated employee code (EMP-001, EMP-002, etc.)
    - Complete personal data (NIK, NPWP, birth info, address, contact)
    - Employment data (department, position, join date, salary, status)
    - Soft delete for historical data
    - Advanced search (name, NIK, email, phone)
    - Filter by department and status
    - Sorting and pagination
  
  - **Employee Documents:**
    - Upload documents (KTP, NPWP, Ijazah, etc.)
    - Private storage security
    - File type validation (PDF, images)
    - File size validation (max 5MB)
    - Secure download with permission check
    - Document metadata tracking

- **Attendance System**
  - **QR Code Generation:**
    - Generate unique QR code per session
    - Set validity period (valid_from - valid_until)
    - Auto-expiry after time limit
    - Link to specific office location
    - QR display in browser for employee scanning
  
  - **Mobile QR Scanner:**
    - Scan QR using smartphone camera (ZXing Library)
    - WebRTC camera access
    - Real-time QR detection
    - Manual input fallback
    - GPS location capture (Geolocation API)
    - GPS accuracy indicator
  
  - **Geofence Validation:**
    - Haversine formula for distance calculation
    - Validate maximum radius from office location
    - Error message with actual distance
    - GPS coordinates stored for audit trail
  
  - **Attendance Logic:**
    - Check-in validation (QR valid, location valid, not checked in today)
    - Check-out validation (already checked in, not checked out)
    - Automatic late detection (check-in time > work start time)
    - Calculate late duration in minutes
    - Status tracking (present, late, absent, leave)
    - Unique constraint: 1 attendance per employee per day
    - Timestamp tracking for check-in and check-out

- **Payroll Management**
  - **Payroll Period:**
    - Create payroll period (monthly, weekly, custom)
    - Status workflow: Draft → Approved → Paid
    - Mass generate for all active employees
    - View summary (total amount, total employees)
  
  - **Auto-Calculation (PayrollService):**
    - Base salary from employee master data
    - Allowances from payroll components (type: allowance)
    - Deductions from payroll components (type: deduction)
    - Late deduction based on attendance data (configurable per minute)
    - Absence deduction based on attendance data (configurable per day)
    - Automatic net salary calculation: base + allowances - deductions
  
  - **Payroll Components:**
    - CRUD for allowance/deduction components
    - Type: allowance (tunjangan) / deduction (potongan)
    - Amount type: fixed / percentage of base salary
    - Active/inactive status
  
  - **Payroll Slip:**
    - Generate PDF using Barryvdh/laravel-dompdf
    - Professional template with company header
    - Detail breakdown: earnings, deductions, net salary
    - Attendance info (present, late, absent, leave days)
    - Signature area
    - Download per employee
    - Permission-based access control

#### Database
- Created 17 migration files covering all modules
- Implemented proper relationships and foreign keys
- Added indexes for query optimization
- Soft delete on employees table for historical tracking
- Unique constraints for data integrity

#### Models
- 15 Eloquent models with full relationships
- Scopes for common queries (active, search)
- Accessors for formatted data
- Helper methods for business logic

#### Controllers
- 12 resource controllers with CRUD operations
- Service layer for complex business logic
- Validation using Form Requests
- Consistent response patterns

#### Views
- Responsive Blade templates using Tailwind CSS
- Alpine.js for interactive components
- Dynamic sidebar based on user permissions
- Mobile-optimized layouts
- Accessibility considerations

#### Seeders
- RoleSeeder: 4 default roles
- PermissionSeeder: 50+ permissions with role assignments
- MenuSeeder: Dynamic menu with icons and ordering
- UserSeeder: 4 default users (admin, hrd, finance, employee)
- DepartmentSeeder: 2 sample departments
- PositionSeeder: 3 sample positions
- OfficeLocationSeeder: 1 sample office location

#### Documentation
- README.md: Main documentation
- INSTALLATION.md: Step-by-step installation guide
- QUICKSTART.md: Quick start guide with credentials
- PROJECT_SUMMARY.md: Comprehensive project overview
- API_DOCUMENTATION.md: Complete API reference
- DEPLOYMENT.md: Production deployment guide
- FINAL_SUMMARY.md: Project completion summary
- TODO.md: Development checklist

#### Security
- Password hashing with bcrypt
- CSRF protection on all forms
- XSS protection (escaped output)
- SQL Injection protection (Eloquent ORM)
- File upload validation (type & size)
- Private storage for documents
- Permission-based access control
- Middleware route protection
- Input validation

#### Performance
- Eloquent eager loading to prevent N+1 queries
- Database indexes on foreign keys
- Pagination on all list views
- Vite for fast asset bundling
- Query optimization

#### Dependencies
- **Backend:**
  - Laravel 11.x
  - SimpleSoftwareIO/simple-qrcode: ^4.2
  - Barryvdh/laravel-dompdf: ^2.0
  
- **Frontend:**
  - Tailwind CSS: ^3.4
  - Alpine.js: ^3.13
  - Chart.js: ^4.4
  - @tailwindcss/forms: ^0.5.7

### Changed
- N/A (Initial release)

### Deprecated
- N/A (Initial release)

### Removed
- N/A (Initial release)

### Fixed
- N/A (Initial release)

### Security
- Implemented comprehensive security measures (see Security section above)

---

## [Unreleased]

### Planned for v1.1.0
- Leave/Cuti management module
- Overtime tracking and calculation
- Shift scheduling system
- Email notifications for payroll distribution
- Export Excel/CSV for reports
- Advanced filtering on reports

### Planned for v2.0.0
- RESTful API for mobile app
- Mobile application (React Native/Flutter)
- Biometric integration (fingerprint)
- Face recognition for attendance
- Multi-company support
- Multi-language support

---

## Version History

- **v1.0.0** (2024-01-15): Initial production-ready release
- More versions will be documented as development continues...

---

## How to Update

### From Development to Production
```bash
# Pull latest changes
git pull origin main

# Update dependencies
composer install --optimize-autoloader --no-dev
npm ci && npm run build

# Run migrations
php artisan migrate --force

# Clear and cache
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Restart services
sudo systemctl restart php8.2-fpm
sudo systemctl restart insiamedia-queue
```

### Database Migrations
Always backup database before running migrations:
```bash
# Backup
mysqldump -u username -p database_name > backup_$(date +%Y%m%d_%H%M%S).sql

# Run migrations
php artisan migrate --force
```

---

## Breaking Changes

- None yet (v1.0.0 is initial release)

---

## Contributors

- Development Team @ INSIA Media
- AI Assistant (Architecture & Implementation)

---

For detailed changes in each module, please refer to the commit history in the Git repository.
