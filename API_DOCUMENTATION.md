# API Documentation - INSIA Media ERP

## Table of Contents
1. [Authentication](#authentication)
2. [Dashboard API](#dashboard-api)
3. [User Management](#user-management)
4. [Employee Management](#employee-management)
5. [Attendance API](#attendance-api)
6. [Payroll API](#payroll-api)

## Authentication

### Login
```http
POST /login
```

**Request Body:**
```json
{
  "username": "admin",
  "password": "password123",
  "remember": true
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Login berhasil",
  "redirect": "/dashboard"
}
```

**Response Error (401):**
```json
{
  "success": false,
  "message": "Username atau password salah"
}
```

### Logout
```http
POST /logout
```

## Dashboard API

### Get Dashboard KPI
```http
GET /dashboard
```

**Response:**
```json
{
  "total_employees": 150,
  "total_present_today": 142,
  "total_late_today": 5,
  "total_absent_today": 3,
  "total_payroll_this_month": 750000000,
  "chart_data": {
    "labels": ["2024-01-01", "2024-01-02", "2024-01-03", ...],
    "present": [140, 142, 138, ...],
    "late": [8, 5, 10, ...],
    "absent": [2, 3, 4, ...]
  }
}
```

## User Management

### List Users
```http
GET /users?search={query}&status={active|inactive}&role={role_id}&page={page}
```

**Query Parameters:**
- `search` (optional): Search by name, username, or email
- `status` (optional): Filter by active/inactive
- `role` (optional): Filter by role ID
- `page` (optional): Page number for pagination

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "username": "admin",
      "name": "Super Admin",
      "email": "admin@insiamedia.com",
      "is_active": true,
      "last_login_at": "2024-01-15T10:30:00Z",
      "roles": [
        {
          "id": 1,
          "name": "Super Admin"
        }
      ]
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 50,
    "last_page": 4
  }
}
```

### Create User
```http
POST /users
```

**Request Body:**
```json
{
  "username": "johndoe",
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "roles": [2, 3],
  "is_active": true
}
```

### Update User
```http
PUT /users/{id}
```

**Request Body:** (same as create, password optional)

### Delete User
```http
DELETE /users/{id}
```

## Employee Management

### List Employees
```http
GET /employees?search={query}&department={dept_id}&status={status}&page={page}
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "employee_code": "EMP-001",
      "nik": "3201234567890123",
      "full_name": "Ahmad Fauzi",
      "email": "ahmad@insiamedia.com",
      "phone": "081234567890",
      "department": {
        "id": 1,
        "name": "IT Development"
      },
      "position": {
        "id": 1,
        "name": "Senior Developer"
      },
      "base_salary": 8000000,
      "join_date": "2023-01-15",
      "status": "active"
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 150
  }
}
```

### Create Employee
```http
POST /employees
```

**Request Body:**
```json
{
  "nik": "3201234567890123",
  "full_name": "Ahmad Fauzi",
  "email": "ahmad@example.com",
  "phone": "081234567890",
  "place_of_birth": "Jakarta",
  "date_of_birth": "1990-05-15",
  "gender": "male",
  "religion": "islam",
  "marital_status": "married",
  "address": "Jl. Contoh No. 123",
  "npwp": "12.345.678.9-012.000",
  "department_id": 1,
  "position_id": 1,
  "join_date": "2023-01-15",
  "base_salary": 8000000,
  "status": "active"
}
```

## Attendance API

### Scan QR Code (Check-In/Out)
```http
POST /attendance/scan
```

**Request Body:**
```json
{
  "qr_code": "QRS-20240115-ABC123",
  "latitude": -6.200000,
  "longitude": 106.816666,
  "type": "check_in"
}
```

**Response Success:**
```json
{
  "success": true,
  "message": "Check-in berhasil",
  "data": {
    "id": 1,
    "employee_name": "Ahmad Fauzi",
    "check_in_time": "2024-01-15T08:05:00Z",
    "status": "present",
    "is_late": false
  }
}
```

**Response Error - Invalid QR:**
```json
{
  "success": false,
  "message": "QR Code tidak valid atau sudah kadaluarsa"
}
```

**Response Error - Outside Geofence:**
```json
{
  "success": false,
  "message": "Lokasi Anda di luar jangkauan kantor (jarak: 550m dari lokasi)",
  "distance": 550,
  "max_distance": 500
}
```

**Response Error - Already Checked In:**
```json
{
  "success": false,
  "message": "Anda sudah melakukan check-in hari ini"
}
```

### Generate QR Session
```http
POST /attendance-qr-sessions
```

**Request Body:**
```json
{
  "office_location_id": 1,
  "session_name": "Check-In Pagi 15 Jan 2024",
  "valid_from": "2024-01-15 07:00:00",
  "valid_until": "2024-01-15 09:00:00"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "qr_code": "QRS-20240115-ABC123",
    "qr_image": "data:image/png;base64,iVBORw0KGgoAAAANS...",
    "session_name": "Check-In Pagi 15 Jan 2024",
    "valid_from": "2024-01-15T07:00:00Z",
    "valid_until": "2024-01-15T09:00:00Z",
    "office_location": {
      "name": "Kantor Pusat Jakarta"
    }
  }
}
```

### Get Attendance History
```http
GET /attendances?employee_id={id}&from={date}&to={date}
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "date": "2024-01-15",
      "employee": {
        "id": 1,
        "employee_code": "EMP-001",
        "full_name": "Ahmad Fauzi"
      },
      "check_in_time": "2024-01-15T08:05:00Z",
      "check_out_time": "2024-01-15T17:10:00Z",
      "status": "present",
      "is_late": false,
      "late_duration": 0,
      "work_duration": 540,
      "location": {
        "name": "Kantor Pusat Jakarta"
      }
    }
  ]
}
```

## Payroll API

### Generate Payroll
```http
POST /payroll-periods
```

**Request Body:**
```json
{
  "period_name": "Gaji Januari 2024",
  "start_date": "2024-01-01",
  "end_date": "2024-01-31",
  "payment_date": "2024-02-01"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Payroll berhasil digenerate untuk 150 karyawan",
  "data": {
    "id": 1,
    "period_name": "Gaji Januari 2024",
    "total_employees": 150,
    "total_amount": 750000000,
    "status": "draft"
  }
}
```

### Get Payroll Period
```http
GET /payroll-periods/{id}
```

**Response:**
```json
{
  "id": 1,
  "period_name": "Gaji Januari 2024",
  "start_date": "2024-01-01",
  "end_date": "2024-01-31",
  "payment_date": "2024-02-01",
  "status": "draft",
  "total_amount": 750000000,
  "items_count": 150,
  "items": [
    {
      "id": 1,
      "employee": {
        "employee_code": "EMP-001",
        "full_name": "Ahmad Fauzi"
      },
      "base_salary": 8000000,
      "allowance_total": 1500000,
      "deduction_total": 500000,
      "net_salary": 9000000,
      "total_present": 22,
      "total_late": 1,
      "total_absent": 0,
      "total_leave": 0
    }
  ]
}
```

### Update Payroll Item
```http
PUT /payroll-periods/{period_id}/items/{item_id}
```

**Request Body:**
```json
{
  "base_salary": 8000000,
  "allowance_total": 1500000,
  "deduction_total": 500000,
  "note": "Bonus kinerja + potongan pinjaman"
}
```

### Approve Payroll
```http
POST /payroll-periods/{id}/approve
```

**Response:**
```json
{
  "success": true,
  "message": "Payroll periode Gaji Januari 2024 berhasil di-approve"
}
```

### Download Payroll Slip
```http
GET /payroll-periods/{period_id}/items/{item_id}/download
```

**Response:** PDF file download

---

## Error Responses

All endpoints may return the following error responses:

### 401 Unauthorized
```json
{
  "message": "Unauthenticated"
}
```

### 403 Forbidden
```json
{
  "message": "You do not have permission to access this resource"
}
```

### 404 Not Found
```json
{
  "message": "Resource not found"
}
```

### 422 Validation Error
```json
{
  "message": "The given data was invalid",
  "errors": {
    "email": [
      "The email field is required."
    ],
    "password": [
      "The password must be at least 8 characters."
    ]
  }
}
```

### 500 Server Error
```json
{
  "message": "Server error",
  "error": "Detailed error message"
}
```

## Rate Limiting

API endpoints are rate-limited to prevent abuse:
- **Authentication endpoints:** 5 requests per minute
- **Other endpoints:** 60 requests per minute per user

When rate limit is exceeded:
```json
{
  "message": "Too Many Attempts.",
  "retry_after": 60
}
```

## Pagination

All list endpoints support pagination with the following query parameters:
- `page`: Page number (default: 1)
- `per_page`: Items per page (default: 15, max: 100)

Pagination metadata is returned in the `meta` object:
```json
{
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 10,
    "per_page": 15,
    "to": 15,
    "total": 150
  },
  "links": {
    "first": "http://api.example.com/employees?page=1",
    "last": "http://api.example.com/employees?page=10",
    "prev": null,
    "next": "http://api.example.com/employees?page=2"
  }
}
```
