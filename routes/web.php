<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDocumentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\OfficeLocationController;
use App\Http\Controllers\AttendanceQrSessionController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceRuleController;
use App\Http\Controllers\PublicAttendanceController;
use App\Http\Controllers\PayrollPeriodController;
use App\Http\Controllers\PayrollComponentController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // User Management
    Route::middleware('can:user.view')->group(function () {
        Route::resource('users', UserController::class);
    });

    Route::middleware('can:role.view')->group(function () {
        Route::resource('roles', RoleController::class);
    });

    Route::middleware('can:permission.view')->group(function () {
        Route::resource('permissions', PermissionController::class);
    });

    Route::middleware('can:menu.view')->group(function () {
        Route::resource('menus', MenuController::class);
    });

    // HR Management
    Route::middleware('can:company.view')->group(function () {
        Route::resource('companies', CompanyController::class);
    });

    Route::middleware('can:employee.view')->group(function () {
        Route::resource('employees', EmployeeController::class);
        Route::get('api/employees/office-locations/{companyId}', [EmployeeController::class, 'getOfficeLocationsByCompany']);
        Route::resource('departments', DepartmentController::class);
        Route::resource('positions', PositionController::class);
    });

    // Employee Documents
    Route::middleware('can:document.view')->group(function () {
        Route::get('employees/{employee}/documents', [EmployeeDocumentController::class, 'index'])
            ->name('employee-documents.index');
        Route::post('employees/{employee}/documents', [EmployeeDocumentController::class, 'store'])
            ->name('employee-documents.store');
        Route::get('employee-documents/{document}/download', [EmployeeDocumentController::class, 'download'])
            ->name('employee-documents.download');
        Route::delete('employee-documents/{document}', [EmployeeDocumentController::class, 'destroy'])
            ->name('employee-documents.destroy');
    });

    // Attendance
    Route::middleware('can:attendance.view')->group(function () {
        Route::resource('office-locations', OfficeLocationController::class);
        Route::resource('qr-sessions', AttendanceQrSessionController::class);
        Route::resource('attendances', AttendanceController::class);
    });

    // Attendance Scan (staff can access)
    Route::middleware('can:attendance.scan')->group(function () {
        Route::get('attendance/scan', [AttendanceController::class, 'scan'])->name('attendance.scan');
        Route::post('attendance/scan', [AttendanceController::class, 'processScan'])->name('attendance.process-scan');
        Route::post('api/validate-qr', [AttendanceController::class, 'validateQrCode'])->name('api.validate-qr');
    });

    // Payroll
    Route::middleware('can:payroll.view')->group(function () {
        Route::resource('payroll-periods', PayrollPeriodController::class);
        Route::post('payroll-periods/{period}/generate', [PayrollPeriodController::class, 'generatePayroll'])
            ->name('payroll-periods.generate');
        Route::post('payroll-periods/{period}/approve', [PayrollPeriodController::class, 'approve'])
            ->name('payroll-periods.approve');
        Route::get('payroll-periods/{period}/items', [PayrollPeriodController::class, 'items'])
            ->name('payroll-periods.items');
        Route::get('payroll-items/{item}/slip', [PayrollPeriodController::class, 'downloadSlip'])
            ->name('payroll-items.slip');
        
        Route::resource('payroll-components', PayrollComponentController::class);

        // Attendance Rules Management (Admin)
        Route::middleware('can:attendance-rule.view')->group(function () {
            Route::resource('attendance-rules', AttendanceRuleController::class);
        });
    });
});

// Public Attendance Routes (No Authentication Required)
Route::prefix('attendance')->name('attendance.')->group(function () {
    Route::get('form', [PublicAttendanceController::class, 'form'])->name('public-form');
    Route::post('api/verify-employee', [PublicAttendanceController::class, 'verifyEmployee'])->name('api.verify-employee');
    Route::post('api/get-status', [PublicAttendanceController::class, 'getStatus'])->name('api.get-status');
    Route::post('api/check-in', [PublicAttendanceController::class, 'processCheckIn'])->name('api.check-in');
    Route::post('api/check-out', [PublicAttendanceController::class, 'processCheckOut'])->name('api.check-out');
});
