<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Consignor;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'name' => Str::title($name),
            'brand_id' => Brand::factory(),
            'consignor_id' => Consignor::factory(),
            'sku' => strtoupper(fake()->unique()->bothify('SKU-####')),
            'barcode' => fake()->unique()->ean13(),
            'price' => fake()->randomFloat(2, 75, 2500),
            'status' => 'available',
            'condition_rating' => fake()->randomElement(['mint', 'good', 'pre-loved']),
            'category' => fake()->randomElement(['Handbags', 'Watches', 'Shoes', 'Outerwear', 'Jewelry']),
            'authentication_method' => fake()->randomElement(['Entrupy', 'In-house', 'Third-party', null]),
            'authenticated_at' => fake()->optional()->dateTimeBetween('-6 months', 'now'),
            'sold_at' => null,
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function sold(): static
    {
        return $this->state(fn() => [
            'status' => 'sold',
            'sold_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ]);
    }
}
