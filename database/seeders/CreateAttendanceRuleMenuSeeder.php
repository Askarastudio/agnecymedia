<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class CreateAttendanceRuleMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get parent Attendance menu
        $attendanceParent = Menu::where('code', 'attendance')->first();

        if ($attendanceParent) {
            // Get max sort order for this parent
            $maxSort = Menu::where('parent_id', $attendanceParent->id)->max('sort_order') ?? 0;

            Menu::firstOrCreate(
                ['code' => 'attendance_rules'],
                [
                    'name' => 'Aturan Absensi',
                    'icon' => 'settings',
                    'route' => 'attendance-rules.index',
                    'parent_id' => $attendanceParent->id,
                    'sort_order' => $maxSort + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
