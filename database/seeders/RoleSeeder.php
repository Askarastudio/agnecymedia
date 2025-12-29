<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Super Admin', 'code' => 'super-admin', 'description' => 'Full system access'],
            ['name' => 'HRD', 'code' => 'hrd', 'description' => 'Human Resource Department'],
            ['name' => 'Finance', 'code' => 'finance', 'description' => 'Finance Department'],
            ['name' => 'Manager', 'code' => 'manager', 'description' => 'Department Manager'],
            ['name' => 'Staff', 'code' => 'staff', 'description' => 'Regular Staff'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['code' => $role['code']], $role);
        }
    }
}
