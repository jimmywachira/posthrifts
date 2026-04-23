<?php

namespace Database\Factories;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Sale>
 */
class SaleFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 150, 2500);
        $tax = round($subtotal * 0.08, 2);

        return [
            'user_id' => User::factory(),
            'subtotal_amount' => $subtotal,
            'tax_amount' => $tax,
            'total_amount' => round($subtotal + $tax, 2),
            'payment_method' => fake()->randomElement(['cash', 'card', 'transfer', 'mixed']),
            'receipt_number' => 'RCP-' . Str::upper(fake()->bothify('########')),
            'sold_at' => fake()->dateTimeBetween('-14 days', 'now'),
        ];
    }
}
