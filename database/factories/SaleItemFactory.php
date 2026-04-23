<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SaleItem>
 */
class SaleItemFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 75, 1200);
        $payout = fake()->randomFloat(2, 0, $subtotal * 0.6);

        return [
            'sale_id' => Sale::factory(),
            'product_id' => Product::factory(),
            'unit_price' => $subtotal,
            'subtotal' => $subtotal,
            'consignor_payout' => $payout,
            'store_cut' => round($subtotal - $payout, 2),
        ];
    }
}
