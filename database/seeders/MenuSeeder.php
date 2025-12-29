<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Role;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Dashboard',
                'code' => 'dashboard',
                'icon' => 'home',
                'route' => 'dashboard',
                'parent_id' => null,
                'sort_order' => 1,
            ],
            [
                'name' => 'User Management',
                'code' => 'user-management',
                'icon' => 'users',
                'route' => null,
                'parent_id' => null,
                'sort_order' => 2,
            ],
            [
                'name' => 'Human Resource',
                'code' => 'hr',
                'icon' => 'user-group',
                'route' => null,
                'parent_id' => null,
                'sort_order' => 3,
            ],
            [
                'name' => 'Attendance',
                'code' => 'attendance',
                'icon' => 'clock',
                'route' => null,
                'parent_id' => null,
                'sort_order' => 4,
            ],
            [
                'name' => 'Payroll',
                'code' => 'payroll',
                'icon' => 'currency-dollar',
                'route' => null,
                'parent_id' => null,
                'sort_order' => 5,
            ],
        ];

        foreach ($menus as $menuData) {
            $menu = Menu::firstOrCreate(['code' => $menuData['code']], $menuData);

            // Create sub-menus
            if ($menuData['code'] === 'user-management') {
                Menu::firstOrCreate(['code' => 'users'], [
                    'name' => 'Users',
                    'code' => 'users',
                    'icon' => null,
                    'route' => 'users.index',
                    'parent_id' => $menu->id,
                    'sort_order' => 1,
                ]);
                Menu::firstOrCreate(['code' => 'roles'], [
                    'name' => 'Roles',
                    'code' => 'roles',
                    'icon' => null,
                    'route' => 'roles.index',
                    'parent_id' => $menu->id,
                    'sort_order' => 2,
                ]);
                Menu::firstOrCreate(['code' => 'permissions'], [
                    'name' => 'Permissions',
                    'code' => 'permissions',
                    'icon' => null,
                    'route' => 'permissions.index',
                    'parent_id' => $menu->id,
                    'sort_order' => 3,
                ]);
                Menu::firstOrCreate(['code' => 'menus'], [
                    'name' => 'Menus',
                    'code' => 'menus',
                    'icon' => null,
                    'route' => 'menus.index',
                    'parent_id' => $menu->id,
                    'sort_order' => 4,
                ]);
            }

            if ($menuData['code'] === 'hr') {
                Menu::firstOrCreate(['code' => 'employees'], [
                    'name' => 'Employees',
                    'code' => 'employees',
                    'icon' => null,
                    'route' => 'employees.index',
                    'parent_id' => $menu->id,
                    'sort_order' => 1,
                ]);
                Menu::firstOrCreate(['code' => 'companies'], [
                    'name' => 'Companies',
                    'code' => 'companies',
                    'icon' => 'building',
                    'route' => 'companies.index',
                    'parent_id' => $menu->id,
                    'sort_order' => 2,
                ]);
                Menu::firstOrCreate(['code' => 'departments'], [
                    'name' => 'Departments',
                    'code' => 'departments',
                    'icon' => null,
                    'route' => 'departments.index',
                    'parent_id' => $menu->id,
                    'sort_order' => 3,
                ]);
                Menu::firstOrCreate(['code' => 'positions'], [
                    'name' => 'Positions',
                    'code' => 'positions',
                    'icon' => null,
                    'route' => 'positions.index',
                    'parent_id' => $menu->id,
                    'sort_order' => 4,
                ]);
            }

            if ($menuData['code'] === 'attendance') {
                Menu::firstOrCreate(['code' => 'qr-sessions'], [
                    'name' => 'Generate QR Session',
                    'code' => 'qr-sessions',
                    'icon' => null,
                    'route' => 'qr-sessions.index',
                    'parent_id' => $menu->id,
                    'sort_order' => 1,
                ]);
                Menu::firstOrCreate(['code' => 'attendance-log'], [
                    'name' => 'Attendance Log',
                    'code' => 'attendance-log',
                    'icon' => null,
                    'route' => 'attendances.index',
                    'parent_id' => $menu->id,
                    'sort_order' => 2,
                ]);
                Menu::firstOrCreate(['code' => 'office-locations'], [
                    'name' => 'Office Locations',
                    'code' => 'office-locations',
                    'icon' => null,
                    'route' => 'office-locations.index',
                    'parent_id' => $menu->id,
                    'sort_order' => 3,
                ]);
                Menu::firstOrCreate(['code' => 'scan-qr'], [
                    'name' => 'Scan QR',
                    'code' => 'scan-qr',
                    'icon' => null,
                    'route' => 'attendance.scan',
                    'parent_id' => $menu->id,
                    'sort_order' => 4,
                ]);
            }

            if ($menuData['code'] === 'payroll') {
                Menu::firstOrCreate(['code' => 'payroll-periods'], [
                    'name' => 'Periods',
                    'code' => 'payroll-periods',
                    'icon' => null,
                    'route' => 'payroll-periods.index',
                    'parent_id' => $menu->id,
                    'sort_order' => 1,
                ]);
                Menu::firstOrCreate(['code' => 'payroll-components'], [
                    'name' => 'Components',
                    'code' => 'payroll-components',
                    'icon' => null,
                    'route' => 'payroll-components.index',
                    'parent_id' => $menu->id,
                    'sort_order' => 2,
                ]);
            }
        }

        // Assign menus to roles
        $superAdmin = Role::where('code', 'super-admin')->first();
        $allMenus = Menu::all();
        $superAdmin->menus()->sync($allMenus->pluck('id'));

        $hrd = Role::where('code', 'hrd')->first();
        $hrdMenus = Menu::whereIn('code', [
            'dashboard', 'hr', 'employees', 'companies', 'departments', 'positions',
            'attendance', 'qr-sessions', 'attendance-log', 'office-locations', 'scan-qr'
        ])->get();
        $hrd->menus()->sync($hrdMenus->pluck('id'));

        $finance = Role::where('code', 'finance')->first();
        $financeMenus = Menu::whereIn('code', [
            'dashboard', 'payroll', 'payroll-periods', 'payroll-components'
        ])->get();
        $finance->menus()->sync($financeMenus->pluck('id'));

        $manager = Role::where('code', 'manager')->first();
        $managerMenus = Menu::whereIn('code', [
            'dashboard', 'hr', 'employees', 'companies', 'attendance', 'attendance-log', 'payroll', 'payroll-periods'
        ])->get();
        $manager->menus()->sync($managerMenus->pluck('id'));

        $staff = Role::where('code', 'staff')->first();
        $staffMenus = Menu::whereIn('code', ['dashboard', 'attendance', 'scan-qr'])->get();
        $staff->menus()->sync($staffMenus->pluck('id'));
    }
}
