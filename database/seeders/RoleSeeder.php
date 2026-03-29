<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => Role::SUPER_ADMIN,
                'description' => 'Super Administrator - Full system access',
            ],
            [
                'name' => Role::ADMIN,
                'description' => 'Administrator - System management',
            ],
            [
                'name' => Role::SUPER_USER,
                'description' => 'Branch Super User - Branch-wide operational access',
            ],
            [
                'name' => Role::CARE_STAFF,
                'description' => 'Care Staff - Patient management',
            ],
            [
                'name' => Role::PHYSIOTHERAPIST,
                'description' => 'Physiotherapist - Clinical assessment and treatment planning',
            ],
            [
                'name' => Role::CASHIER,
                'description' => 'Cashier - Payment processing',
            ],
            [
                'name' => Role::ACCOUNT,
                'description' => 'Account Staff - Financial reporting',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                ['description' => $role['description']]
            );
        }
    }
}
