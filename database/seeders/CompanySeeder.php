<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        Company::firstOrCreate(
            ['code' => 'CMP-001'],
            [
                'name' => 'Perusahaan Utama',
                'phone' => '021-000000',
                'address' => 'Alamat kantor pusat',
                'is_active' => true,
            ]
        );
    }
}
