<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            ['name' => 'Director', 'code' => 'DIR', 'description' => 'Director'],
            ['name' => 'Manager', 'code' => 'MGR', 'description' => 'Manager'],
            ['name' => 'Supervisor', 'code' => 'SPV', 'description' => 'Supervisor'],
            ['name' => 'Senior Staff', 'code' => 'SR-STAFF', 'description' => 'Senior Staff'],
            ['name' => 'Staff', 'code' => 'STAFF', 'description' => 'Staff'],
            ['name' => 'Intern', 'code' => 'INTERN', 'description' => 'Intern'],
        ];

        foreach ($positions as $position) {
            Position::firstOrCreate(['code' => $position['code']], $position);
        }
    }
}
