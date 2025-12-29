<?php

namespace Database\Seeders;

use App\Models\AttendanceRule;
use App\Models\Department;
use Illuminate\Database\Seeder;

class AttendanceRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all departments
        $departments = Department::all();

        // Default rules for each department
        $defaultRules = [
            'checkin_start_time' => '06:00',
            'checkin_end_time' => '08:00',
            'checkout_start_time' => '16:30',
            'checkout_end_time' => '18:00',
            'require_gps' => true,
            'gps_radius_meters' => 100,
            'require_selfie' => true,
            'is_active' => true,
        ];

        foreach ($departments as $dept) {
            AttendanceRule::firstOrCreate(
                ['department_id' => $dept->id],
                $defaultRules
            );
        }
    }
}
