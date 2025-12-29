<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin - all permissions
        $superAdmin = Role::where('code', 'super-admin')->first();
        if ($superAdmin) {
            $allPermissions = Permission::all();
            $superAdmin->permissions()->sync($allPermissions->pluck('id'));
        }

        // HRD - employee and company management
        $hrd = Role::where('code', 'hrd')->first();
        if ($hrd) {
            $hrdPermissions = Permission::whereIn('code', [
                'employee.view', 'employee.create', 'employee.edit', 'employee.delete',
                'company.view', 'company.create', 'company.edit', 'company.delete',
                'department.view', 'department.create', 'department.edit', 'department.delete',
                'position.view', 'position.create', 'position.edit', 'position.delete',
                'office-location.view', 'office-location.create', 'office-location.edit', 'office-location.delete',
                'attendance.view', 'attendance.create', 'attendance.edit', 'attendance.delete',
                'qr-session.view', 'qr-session.create', 'qr-session.edit', 'qr-session.delete',
                'document.view', 'document.create', 'document.edit', 'document.delete',
                'attendance-rule.view', 'attendance-rule.create', 'attendance-rule.edit', 'attendance-rule.delete',
            ])->get();
            $hrd->permissions()->syncWithoutDetaching($hrdPermissions->pluck('id'));
        }

        // Finance - payroll management
        $finance = Role::where('code', 'finance')->first();
        if ($finance) {
            $financePermissions = Permission::whereIn('code', [
                'payroll.view', 'payroll.create', 'payroll.edit', 'payroll.delete',
                'payroll-component.view', 'payroll-component.create', 'payroll-component.edit', 'payroll-component.delete',
            ])->get();
            $finance->permissions()->syncWithoutDetaching($financePermissions->pluck('id'));
        }

        // Manager - viewing and some editing
        $manager = Role::where('code', 'manager')->first();
        if ($manager) {
            $managerPermissions = Permission::whereIn('code', [
                'employee.view', 'employee.edit',
                'company.view',
                'attendance.view', 'attendance.edit',
                'payroll.view',
            ])->get();
            $manager->permissions()->syncWithoutDetaching($managerPermissions->pluck('id'));
        }

        // Staff - limited access
        $staff = Role::where('code', 'staff')->first();
        if ($staff) {
            $staffPermissions = Permission::whereIn('code', [
                'attendance.scan',
            ])->get();
            $staff->permissions()->syncWithoutDetaching($staffPermissions->pluck('id'));
        }
    }
}
