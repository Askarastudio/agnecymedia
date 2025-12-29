<?php

namespace Database\Seeders;

use App\Models\PayrollComponent;
use Illuminate\Database\Seeder;

class PayrollComponentSeeder extends Seeder
{
    public function run(): void
    {
        $components = [
            // Allowances
            ['name' => 'Tunjangan Transport', 'code' => 'TRN', 'type' => 'allowance', 'description' => 'Transport Allowance'],
            ['name' => 'Tunjangan Makan', 'code' => 'MEAL', 'type' => 'allowance', 'description' => 'Meal Allowance'],
            ['name' => 'Tunjangan Kesehatan', 'code' => 'HEALTH', 'type' => 'allowance', 'description' => 'Health Allowance'],
            ['name' => 'Tunjangan Jabatan', 'code' => 'POS', 'type' => 'allowance', 'description' => 'Position Allowance'],
            ['name' => 'Bonus', 'code' => 'BONUS', 'type' => 'allowance', 'description' => 'Bonus'],
            
            // Deductions
            ['name' => 'Potongan Alpha', 'code' => 'ABS', 'type' => 'deduction', 'description' => 'Absence Deduction'],
            ['name' => 'Potongan Keterlambatan', 'code' => 'LATE', 'type' => 'deduction', 'description' => 'Late Deduction'],
            ['name' => 'BPJS Kesehatan', 'code' => 'BPJS-KES', 'type' => 'deduction', 'description' => 'BPJS Health'],
            ['name' => 'BPJS Ketenagakerjaan', 'code' => 'BPJS-TK', 'type' => 'deduction', 'description' => 'BPJS Employment'],
            ['name' => 'PPh 21', 'code' => 'PPH21', 'type' => 'deduction', 'description' => 'Income Tax'],
            ['name' => 'Pinjaman', 'code' => 'LOAN', 'type' => 'deduction', 'description' => 'Loan Deduction'],
        ];

        foreach ($components as $component) {
            PayrollComponent::firstOrCreate(['code' => $component['code']], $component);
        }
    }
}
