<?php

namespace Database\Seeders;

use App\Models\BillingCounter;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $counter1Id = BillingCounter::where('counter_code', 'CTR-001')->value('id');
        $counter2Id = BillingCounter::where('counter_code', 'CTR-002')->value('id');

        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@store.com',
                'password' => Hash::make('password'),
                'role' => User::ROLE_SUPERADMIN,
                'is_active' => true,
                'billing_counter_id' => null,
            ],
            [
                'name' => 'Store Manager',
                'email' => 'manager@store.com',
                'password' => Hash::make('password'),
                'role' => User::ROLE_MANAGER,
                'is_active' => true,
                'billing_counter_id' => null,
            ],
            [
                'name' => 'Ravi Biller',
                'email' => 'biller1@store.com',
                'password' => Hash::make('password'),
                'role' => User::ROLE_BILLER,
                'is_active' => true,
                'billing_counter_id' => $counter1Id,
            ],
            [
                'name' => 'Kavya Biller',
                'email' => 'biller2@store.com',
                'password' => Hash::make('password'),
                'role' => User::ROLE_BILLER,
                'is_active' => true,
                'billing_counter_id' => $counter2Id,
            ],
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );

            if ($user->billing_counter_id === null && $userData['billing_counter_id'] !== null) {
                $user->update(['billing_counter_id' => $userData['billing_counter_id']]);
            }
        }
    }
}
