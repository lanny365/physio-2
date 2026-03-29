<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;
use App\Models\Ward;

class WardSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::pluck('id', 'branch_code');

        $wards = [
            [
                'branch_code' => 'LAG01',
                'ward_name' => 'Lagos Shared Ward',
                'ward_type' => 'shared',
                'description' => 'General physiotherapy ward for standard patients',
                'capacity' => 2,
                'inward_charge' => 5000,
                'outward_charge' => 2000,
                'discount_rate' => 0,
                'is_active' => true,
            ],
            [
                'branch_code' => 'LAG01',
                'ward_name' => 'Lagos Private Ward',
                'ward_type' => 'private',
                'description' => 'Premium ward with better facilities',
                'capacity' => 1,
                'inward_charge' => 10000,
                'outward_charge' => 4000,
                'discount_rate' => 5,
                'is_active' => true,
            ],
            [
                'branch_code' => 'ABJ01',
                'ward_name' => 'Abuja Shared Ward',
                'ward_type' => 'shared',
                'description' => 'Shared ward for Abuja patients',
                'capacity' => 2,
                'inward_charge' => 6000,
                'outward_charge' => 2500,
                'discount_rate' => 0,
                'is_active' => true,
            ],
            [
                'branch_code' => 'ABJ01',
                'ward_name' => 'Abuja Private Ward',
                'ward_type' => 'private',
                'description' => 'Private ward for Abuja patients',
                'capacity' => 1,
                'inward_charge' => 11000,
                'outward_charge' => 4500,
                'discount_rate' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($wards as $ward) {
            $branchId = $branches[$ward['branch_code']] ?? null;
            unset($ward['branch_code']);
            $ward['branch_id'] = $branchId;

            Ward::updateOrCreate(
                ['ward_name' => $ward['ward_name'], 'branch_id' => $branchId],
                $ward
            );
        }
    }
}
