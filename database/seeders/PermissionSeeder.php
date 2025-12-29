<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Dashboard
            ['name' => 'View Dashboard', 'code' => 'dashboard.view', 'group' => 'Dashboard'],
            
            // User Management
            ['name' => 'View Users', 'code' => 'user.view', 'group' => 'User Management'],
            ['name' => 'Create User', 'code' => 'user.create', 'group' => 'User Management'],
            ['name' => 'Edit User', 'code' => 'user.edit', 'group' => 'User Management'],
            ['name' => 'Delete User', 'code' => 'user.delete', 'group' => 'User Management'],
            
            // Role Management
            ['name' => 'View Roles', 'code' => 'role.view', 'group' => 'Role Management'],
            ['name' => 'Create Role', 'code' => 'role.create', 'group' => 'Role Management'],
            ['name' => 'Edit Role', 'code' => 'role.edit', 'group' => 'Role Management'],
            ['name' => 'Delete Role', 'code' => 'role.delete', 'group' => 'Role Management'],
            
            // Permission Management
            ['name' => 'View Permissions', 'code' => 'permission.view', 'group' => 'Permission Management'],
            ['name' => 'Create Permission', 'code' => 'permission.create', 'group' => 'Permission Management'],
            ['name' => 'Edit Permission', 'code' => 'permission.edit', 'group' => 'Permission Management'],
            ['name' => 'Delete Permission', 'code' => 'permission.delete', 'group' => 'Permission Management'],
            
            // Menu Management
            ['name' => 'View Menus', 'code' => 'menu.view', 'group' => 'Menu Management'],
            ['name' => 'Create Menu', 'code' => 'menu.create', 'group' => 'Menu Management'],
            ['name' => 'Edit Menu', 'code' => 'menu.edit', 'group' => 'Menu Management'],
            ['name' => 'Delete Menu', 'code' => 'menu.delete', 'group' => 'Menu Management'],
            
            // Employee Management
            ['name' => 'View Employees', 'code' => 'employee.view', 'group' => 'HR'],
            ['name' => 'Create Employee', 'code' => 'employee.create', 'group' => 'HR'],
            ['name' => 'Edit Employee', 'code' => 'employee.edit', 'group' => 'HR'],
            ['name' => 'Delete Employee', 'code' => 'employee.delete', 'group' => 'HR'],
            
            // Department Management
            ['name' => 'View Departments', 'code' => 'department.view', 'group' => 'HR'],
            ['name' => 'Create Department', 'code' => 'department.create', 'group' => 'HR'],
            ['name' => 'Edit Department', 'code' => 'department.edit', 'group' => 'HR'],
            ['name' => 'Delete Department', 'code' => 'department.delete', 'group' => 'HR'],
            
            // Position Management
            ['name' => 'View Positions', 'code' => 'position.view', 'group' => 'HR'],
            ['name' => 'Create Position', 'code' => 'position.create', 'group' => 'HR'],
            ['name' => 'Edit Position', 'code' => 'position.edit', 'group' => 'HR'],
            ['name' => 'Delete Position', 'code' => 'position.delete', 'group' => 'HR'],

            // Company Management
            ['name' => 'View Companies', 'code' => 'company.view', 'group' => 'HR'],
            ['name' => 'Create Company', 'code' => 'company.create', 'group' => 'HR'],
            ['name' => 'Edit Company', 'code' => 'company.edit', 'group' => 'HR'],
            ['name' => 'Delete Company', 'code' => 'company.delete', 'group' => 'HR'],
            
            // Office Location Management
            ['name' => 'View Office Locations', 'code' => 'office-location.view', 'group' => 'HR'],
            ['name' => 'Create Office Location', 'code' => 'office-location.create', 'group' => 'HR'],
            ['name' => 'Edit Office Location', 'code' => 'office-location.edit', 'group' => 'HR'],
            ['name' => 'Delete Office Location', 'code' => 'office-location.delete', 'group' => 'HR'],
            
            // Employee Documents
            ['name' => 'View Documents', 'code' => 'document.view', 'group' => 'HR'],
            ['name' => 'Upload Document', 'code' => 'document.upload', 'group' => 'HR'],
            ['name' => 'Download Document', 'code' => 'document.download', 'group' => 'HR'],
            ['name' => 'Delete Document', 'code' => 'document.delete', 'group' => 'HR'],
            
            // Attendance
            ['name' => 'View Attendance', 'code' => 'attendance.view', 'group' => 'Attendance'],
            ['name' => 'Create Attendance', 'code' => 'attendance.create', 'group' => 'Attendance'],
            ['name' => 'Edit Attendance', 'code' => 'attendance.edit', 'group' => 'Attendance'],
            ['name' => 'Delete Attendance', 'code' => 'attendance.delete', 'group' => 'Attendance'],
            ['name' => 'Scan QR', 'code' => 'attendance.scan', 'group' => 'Attendance'],
            
            // QR Session Management
            ['name' => 'View QR Sessions', 'code' => 'qr-session.view', 'group' => 'Attendance'],
            ['name' => 'Create QR Session', 'code' => 'qr-session.create', 'group' => 'Attendance'],
            ['name' => 'Edit QR Session', 'code' => 'qr-session.edit', 'group' => 'Attendance'],
            ['name' => 'Delete QR Session', 'code' => 'qr-session.delete', 'group' => 'Attendance'],
            
            // Payroll Period Management
            ['name' => 'View Payroll Periods', 'code' => 'payroll-period.view', 'group' => 'Payroll'],
            ['name' => 'Create Payroll Period', 'code' => 'payroll-period.create', 'group' => 'Payroll'],
            ['name' => 'Edit Payroll Period', 'code' => 'payroll-period.edit', 'group' => 'Payroll'],
            ['name' => 'Delete Payroll Period', 'code' => 'payroll-period.delete', 'group' => 'Payroll'],
            
            // Payroll Component Management
            ['name' => 'View Payroll Components', 'code' => 'payroll-component.view', 'group' => 'Payroll'],
            ['name' => 'Create Payroll Component', 'code' => 'payroll-component.create', 'group' => 'Payroll'],
            ['name' => 'Edit Payroll Component', 'code' => 'payroll-component.edit', 'group' => 'Payroll'],
            ['name' => 'Delete Payroll Component', 'code' => 'payroll-component.delete', 'group' => 'Payroll'],
            
            // Payroll General
            ['name' => 'View Payroll', 'code' => 'payroll.view', 'group' => 'Payroll'],
            ['name' => 'Generate Payroll', 'code' => 'payroll.generate', 'group' => 'Payroll'],
            ['name' => 'Approve Payroll', 'code' => 'payroll.approve', 'group' => 'Payroll'],
            ['name' => 'Process Payment', 'code' => 'payroll.payment', 'group' => 'Payroll'],
            ['name' => 'Download Slip', 'code' => 'payroll.slip', 'group' => 'Payroll'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['code' => $permission['code']], $permission);
        }

        // Assign all permissions to Super Admin
        $superAdmin = Role::where('code', 'super-admin')->first();
        $allPermissions = Permission::all();
        $superAdmin->permissions()->sync($allPermissions->pluck('id'));

        // Assign HRD permissions
        $hrd = Role::where('code', 'hrd')->first();
        $hrdPermissions = Permission::whereIn('group', ['Dashboard', 'HR', 'Attendance'])->get();
        $hrd->permissions()->sync($hrdPermissions->pluck('id'));

        // Assign Finance permissions
        $finance = Role::where('code', 'finance')->first();
        $financePermissions = Permission::whereIn('group', ['Dashboard', 'Payroll'])->get();
        $finance->permissions()->sync($financePermissions->pluck('id'));

        // Assign Manager permissions
        $manager = Role::where('code', 'manager')->first();
        $managerPermissions = Permission::whereIn('code', [
            'dashboard.view', 'employee.view', 'attendance.view', 'payroll.view'
        ])->get();
        $manager->permissions()->sync($managerPermissions->pluck('id'));

        // Assign Staff permissions
        $staff = Role::where('code', 'staff')->first();
        $staffPermissions = Permission::whereIn('code', [
            'dashboard.view', 'attendance.scan', 'payroll.slip'
        ])->get();
        $staff->permissions()->sync($staffPermissions->pluck('id'));
    }
}
