<?php

namespace Database\Seeders;

use App\Models\BillingCounter;
use Illuminate\Database\Seeder;

class BillingCounterSeeder extends Seeder
{
    public function run(): void
    {
        $counters = [
            [
                'name' => 'Counter 1',
                'counter_code' => 'CTR-001',
                'location' => 'Main Entrance - Lane 1',
                'is_active' => true,
            ],
            [
                'name' => 'Counter 2',
                'counter_code' => 'CTR-002',
                'location' => 'Main Entrance - Lane 2',
                'is_active' => true,
            ],
            [
                'name' => 'Counter 3',
                'counter_code' => 'CTR-003',
                'location' => 'Express Checkout - Lane 3',
                'is_active' => true,
            ],
            [
                'name' => 'Counter 4 (Maintenance)',
                'counter_code' => 'CTR-004',
                'location' => 'Seasonal Desk',
                'is_active' => false,
            ],
        ];

        foreach ($counters as $counter) {
            BillingCounter::firstOrCreate(
                ['counter_code' => $counter['counter_code']],
                $counter
            );
        }
    }
}
