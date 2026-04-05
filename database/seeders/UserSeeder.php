<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Branch;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@physiofit.com',
                'password' => 'password123',
                'phone_number' => '+1234567890',
                'address' => '123 Admin Street',
                'role_name' => Role::SUPER_ADMIN,
                'branch_code' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@physiofit.com',
                'password' => 'password123',
                'phone_number' => '+1234567891',
                'address' => '124 Admin Street',
                'role_name' => Role::ADMIN,
                'branch_code' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Lagos Care Staff',
                'email' => 'care.lagos@physiofit.com',
                'password' => 'password123',
                'phone_number' => '+1234567892',
                'address' => '125 Care Street, Lagos',
                'role_name' => Role::CARE_STAFF,
                'branch_code' => 'LAG01',
                'is_active' => true,
            ],
            [
                'name' => 'Lagos Branch Super User',
                'email' => 'superuser.lagos@physiofit.com',
                'password' => 'password123',
                'phone_number' => '+1234567800',
                'address' => '128 Branch Street, Lagos',
                'role_name' => Role::SUPER_USER,
                'branch_code' => 'LAG01',
                'is_active' => true,
            ],
            [
                'name' => 'Lagos Cashier',
                'email' => 'cashier.lagos@physiofit.com',
                'password' => 'password123',
                'phone_number' => '+1234567893',
                'address' => '126 Cashier Street, Lagos',
                'role_name' => Role::CASHIER,
                'branch_code' => 'LAG01',
                'is_active' => true,
            ],
            [
                'name' => 'Lagos Accountant',
                'email' => 'account.lagos@physiofit.com',
                'password' => 'password123',
                'phone_number' => '+1234567894',
                'address' => '127 Account Street, Lagos',
                'role_name' => Role::ACCOUNT,
                'branch_code' => 'LAG01',
                'is_active' => true,
            ],
            [
                'name' => 'Abuja Care Staff',
                'email' => 'care.abuja@physiofit.com',
                'password' => 'password123',
                'phone_number' => '+1234567895',
                'address' => '20 Care Street, Abuja',
                'role_name' => Role::CARE_STAFF,
                'branch_code' => 'ABJ01',
                'is_active' => true,
            ],
            [
                'name' => 'Abuja Cashier',
                'email' => 'cashier.abuja@physiofit.com',
                'password' => 'password123',
                'phone_number' => '+1234567896',
                'address' => '21 Cashier Street, Abuja',
                'role_name' => Role::CASHIER,
                'branch_code' => 'ABJ01',
                'is_active' => true,
            ],
            [
                'name' => 'Abuja Accountant',
                'email' => 'account.abuja@physiofit.com',
                'password' => 'password123',
                'phone_number' => '+1234567897',
                'address' => '22 Account Street, Abuja',
                'role_name' => Role::ACCOUNT,
                'branch_code' => 'ABJ01',
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            $roleId = Role::where('name', $user['role_name'])->value('id');
            $branchId = !empty($user['branch_code'])
                ? Branch::where('branch_code', $user['branch_code'])->value('id')
                : null;

            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make($user['password']),
                    'phone_number' => $user['phone_number'],
                    'address' => $user['address'],
                    'role_id' => $roleId,
                    'branch_id' => $branchId,
                    'is_active' => $user['is_active'],
                    'password_changed_at' => now(),
                ]
            );
        }
    }
}

