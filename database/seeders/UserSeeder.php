<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@store.com',
                'password' => Hash::make('password'),
                'role' => User::ROLE_SUPERADMIN,
                'is_active' => true,
            ],
            [
                'name' => 'Store Manager',
                'email' => 'manager@store.com',
                'password' => Hash::make('password'),
                'role' => User::ROLE_MANAGER,
                'is_active' => true,
            ],
            [
                'name' => 'Ravi Biller',
                'email' => 'biller1@store.com',
                'password' => Hash::make('password'),
                'role' => User::ROLE_BILLER,
                'is_active' => true,
            ],
            [
                'name' => 'Kavya Biller',
                'email' => 'biller2@store.com',
                'password' => Hash::make('password'),
                'role' => User::ROLE_BILLER,
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
