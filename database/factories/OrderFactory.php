<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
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
            'invoice_number' => 'INV-' . date('Ymd') . '-' . fake()->unique()->numberBetween(1000, 9999),
            'total_price' => 0,
            'status' => fake()->randomElement(['pending', 'processing', 'shipping', 'completed', 'cancelled']),
            'payment_status' => fake()->randomElement(['unpaid', 'paid']),
            'shipping_address' => fake('id_ID')->address(),
            'user_id' => \App\Models\User::factory(),
            'created_at' => fake()->dateTimeBetween('-3 months', 'now'),
        ];
    }
}
