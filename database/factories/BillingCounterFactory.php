<?php

namespace Database\Factories;

use App\Models\BillingCounter;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BillingCounter>
 */
class BillingCounterFactory extends Factory
{
    protected $model = BillingCounter::class;

    public function definition(): array
    {
        return [
            'name' => 'Counter ' . fake()->unique()->numberBetween(10, 99),
            'counter_code' => strtoupper(fake()->unique()->bothify('CTR-###')),
            'location' => fake()->randomElement(['Ground Floor - Front', 'Ground Floor - East', 'First Floor - Express']),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'is_active' => false,
        ]);
    }
}
