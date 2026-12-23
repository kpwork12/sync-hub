<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'external_reference' => fake()->unique()->uuid(),
            'customer_email' => fake()->safeEmail(),
            'currency' => fake()->randomElement(['USD', 'EUR', 'GBP']),
            'total_cents' => fake()->numberBetween(100, 100000),
            'status' => 'pending',
        ];
    }
}
