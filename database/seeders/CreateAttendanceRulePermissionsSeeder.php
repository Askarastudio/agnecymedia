<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class CreateAttendanceRulePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'attendance-rule.view', 'code' => 'attendance_rule_view'],
            ['name' => 'attendance-rule.create', 'code' => 'attendance_rule_create'],
            ['name' => 'attendance-rule.edit', 'code' => 'attendance_rule_edit'],
            ['name' => 'attendance-rule.delete', 'code' => 'attendance_rule_delete'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission['name']], $permission);
        }
    }
}
