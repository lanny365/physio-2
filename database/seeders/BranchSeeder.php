<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            [
                'branch_name' => 'Head Office',
                'branch_code' => 'LAG01',
                'address' => '12 Allen Avenue, Ikeja, Lagos',
                'manager_name' => 'Ade Manager',
                'is_active' => true,
            ],
            [
                'branch_name' => 'Abuja Branch',
                'branch_code' => 'ABJ01',
                'address' => '25 Garki Road, Abuja',
                'manager_name' => 'Grace Manager',
                'is_active' => true,
            ],
        ];

        foreach ($branches as $branch) {
            Branch::updateOrCreate(
                ['branch_code' => $branch['branch_code']],
                $branch
            );
        }
    }
}
