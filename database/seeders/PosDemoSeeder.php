<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Consignor;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PosDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = Brand::factory()->count(6)->create();
        $consignors = Consignor::factory()->count(5)->create();
        $cashier = User::query()->first() ?? User::factory()->create([
            'name' => 'POS Cashier',
            'email' => 'cashier@example.com',
        ]);

        $products = Product::factory()
            ->count(24)
            ->state(fn() => [
                'brand_id' => $brands->random()->id,
                'consignor_id' => fake()->boolean(70) ? $consignors->random()->id : null,
            ])
            ->create();

        Product::factory()->count(8)->sold()->create([
            'brand_id' => $brands->random()->id,
            'consignor_id' => $consignors->random()->id,
        ]);

        $availableProducts = $products->shuffle()->values();

        for ($saleIndex = 0; $saleIndex < 12 && $availableProducts->isNotEmpty(); $saleIndex++) {
            $saleProducts = $availableProducts->splice(0, min($availableProducts->count(), rand(1, 3)));

            if ($saleProducts->isEmpty()) {
                break;
            }

            $subtotal = 0;
            $sale = Sale::query()->create([
                'user_id' => $cashier->id,
                'subtotal_amount' => 0,
                'tax_amount' => 0,
                'total_amount' => 0,
                'payment_method' => fake()->randomElement(['cash', 'card', 'transfer', 'mixed']),
                'receipt_number' => 'RCP-' . Str::upper(Str::random(8)),
                'sold_at' => fake()->dateTimeBetween('-14 days', 'now'),
            ]);

            foreach ($saleProducts as $product) {
                $commissionRate = $product->consignor?->commission_rate ?? $consignors->random()->commission_rate;
                $lineSubtotal = (float) $product->price;
                $payout = round($lineSubtotal * ((float) $commissionRate / 100), 2);

                SaleItem::query()->create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'unit_price' => $lineSubtotal,
                    'subtotal' => $lineSubtotal,
                    'consignor_payout' => $payout,
                    'store_cut' => round($lineSubtotal - $payout, 2),
                ]);

                $product->forceFill([
                    'status' => 'sold',
                    'sold_at' => $sale->sold_at,
                ])->save();

                $subtotal += $lineSubtotal;
            }

            $tax = round($subtotal * 0.08, 2);

            $sale->update([
                'subtotal_amount' => round($subtotal, 2),
                'tax_amount' => $tax,
                'total_amount' => round($subtotal + $tax, 2),
            ]);
        }
    }
}
