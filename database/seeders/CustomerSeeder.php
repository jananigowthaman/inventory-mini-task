<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['name' => 'John Doe', 'email' => 'john@example.com'],
            ['name' => 'Priya Sharma', 'email' => 'priya.sharma@example.com'],
            ['name' => 'Arun Kumar', 'email' => 'arun.kumar@example.com'],
            ['name' => 'Meera Nair', 'email' => 'meera.nair@example.com'],
            ['name' => 'Karthik Raja', 'email' => 'karthik.raja@example.com'],
            ['name' => 'Divya Menon', 'email' => 'divya.menon@example.com'],
            ['name' => 'Vikram Singh', 'email' => 'vikram.singh@example.com'],
            ['name' => 'Ananya Iyer', 'email' => 'ananya.iyer@example.com'],
            ['name' => 'Suresh Babu', 'email' => 'suresh.babu@example.com'],
            ['name' => 'Lakshmi Narayan', 'email' => 'lakshmi.narayan@example.com'],
        ];

        foreach ($customers as $customer) {
            Customer::firstOrCreate(
                ['email' => Customer::normalizeEmail($customer['email'])],
                ['name' => $customer['name']]
            );
        }
    }
}
