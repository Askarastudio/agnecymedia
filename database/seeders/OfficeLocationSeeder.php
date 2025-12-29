<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\OfficeLocation;
use Illuminate\Database\Seeder;

class OfficeLocationSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::where('code', 'CMP-001')->first();

        if (!$company) {
            return;
        }

        $officeLocations = [
            [
                'company_id' => $company->id,
                'name' => 'Kantor Pusat Jakarta',
                'code' => 'LOC-JKT-001',
                'address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => -6.208763,
                'longitude' => 106.845599,
                'radius_meters' => 100,
                'is_active' => true,
            ],
            [
                'company_id' => $company->id,
                'name' => 'Kantor Cabang Bandung',
                'code' => 'LOC-BDG-001',
                'address' => 'Jl. Asia Afrika No. 45, Bandung',
                'latitude' => -6.921553,
                'longitude' => 107.606888,
                'radius_meters' => 100,
                'is_active' => true,
            ],
            [
                'company_id' => $company->id,
                'name' => 'Kantor Cabang Surabaya',
                'code' => 'LOC-SBY-001',
                'address' => 'Jl. Tunjungan No. 67, Surabaya',
                'latitude' => -7.257472,
                'longitude' => 112.752090,
                'radius_meters' => 100,
                'is_active' => true,
            ],
        ];

        foreach ($officeLocations as $locationData) {
            OfficeLocation::firstOrCreate(
                ['code' => $locationData['code']],
                $locationData
            );
        }
    }
}
