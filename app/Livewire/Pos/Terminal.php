<?php

namespace App\Livewire\Pos;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Services\ThermalReceiptPrinter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('POS Terminal')]
class Terminal extends Component
{
    public string $search = '';

    public string $brandFilter = '';

    public string $categoryFilter = '';

    public string $paymentMethod = 'card';

    public float $taxRate = 0.08;

    /**
     * @var array<int, array{product_id:int,name:string,sku:string,brand:string,category:?string,condition_rating:string,authentication_method:?string,price:float,subtotal:float,commission_rate:?float}>
     */
    public array $cart = [];

    public function mount(): void
    {
        $this->taxRate = (float) config('pos.default_tax_rate', 0.08);
    }

    #[Computed]
    public function brands()
    {
        return Brand::query()->orderBy('name')->get(['id', 'name']);
    }

    #[Computed]
    public function categories()
    {
        return Product::query()
            ->where('status', 'available')
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
    }

    #[Computed]
    public function products()
    {
        return Product::query()
            ->with(['brand:id,name', 'consignor:id,commission_rate'])
            ->where('status', 'available')
            ->when($this->brandFilter !== '', fn($query) => $query->where('brand_id', $this->brandFilter))
            ->when($this->categoryFilter !== '', fn($query) => $query->where('category', $this->categoryFilter))
            ->when($this->search !== '', function ($query) {
                $term = trim($this->search);

                $query->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', "%{$term}%")
                        ->orWhere('sku', 'like', "%{$term}%")
                        ->orWhere('barcode', 'like', "%{$term}%")
                        ->orWhereHas('brand', fn($brandQuery) => $brandQuery->where('name', 'like', "%{$term}%"))
                        ->orWhere('category', 'like', "%{$term}%");
                });
            })
            ->orderBy('updated_at', 'desc')
            ->limit(40)
            ->get();
    }

    #[Computed]
    public function subtotal(): float
    {
        return round(array_sum(array_column($this->cart, 'subtotal')), 2);
    }

    #[Computed]
    public function taxAmount(): float
    {
        return round($this->subtotal * $this->taxRate, 2);
    }

    #[Computed]
    public function total(): float
    {
        return round($this->subtotal + $this->taxAmount, 2);
    }

    public function addToCart(int $productId): void
    {
        if ($this->isInCart($productId)) {
            return;
        }

        $product = Product::query()
            ->with(['brand:id,name', 'consignor:id,commission_rate'])
            ->where('status', 'available')
            ->find($productId);

        if (! $product) {
            $this->dispatch('toast', message: 'Product unavailable or already sold.', type: 'error');

            return;
        }

        $this->cart[] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'brand' => $product->brand->name,
            'category' => $product->category,
            'condition_rating' => $product->condition_rating,
            'authentication_method' => $product->authentication_method,
            'price' => (float) $product->price,
            'subtotal' => (float) $product->price,
            'commission_rate' => $product->consignor?->commission_rate !== null
                ? (float) $product->consignor->commission_rate
                : null,
        ];
    }

    public function removeFromCart(int $productId): void
    {
        $this->cart = array_values(array_filter(
            $this->cart,
            fn(array $line) => $line['product_id'] !== $productId,
        ));
    }

    public function clearCart(): void
    {
        $this->cart = [];
    }

    public function quickScan(): void
    {
        if ($this->search === '') {
            return;
        }

        $product = Product::query()
            ->where('status', 'available')
            ->where(function ($query) {
                $query->where('barcode', $this->search)
                    ->orWhere('sku', $this->search);
            })
            ->first();

        if ($product) {
            $this->addToCart($product->id);
            $this->search = '';
        }
    }

    public function checkout(ThermalReceiptPrinter $printer): void
    {
        if ($this->cart === []) {
            $this->dispatch('toast', message: 'Cart is empty.', type: 'error');

            return;
        }

        try {
            DB::transaction(function () use ($printer) {
                $products = Product::query()
                    ->whereIn('id', array_column($this->cart, 'product_id'))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($this->cart as $line) {
                    $product = $products->get($line['product_id']);

                    if (! $product || $product->status !== 'available') {
                        throw new \RuntimeException("{$line['name']} is no longer available.");
                    }
                }

                $sale = Sale::query()->create([
                    'user_id' => Auth::id(),
                    'subtotal_amount' => $this->subtotal,
                    'tax_amount' => $this->taxAmount,
                    'total_amount' => $this->total,
                    'payment_method' => $this->paymentMethod,
                    'receipt_number' => 'RCP-' . Str::upper(Str::random(10)),
                    'sold_at' => now(),
                ]);

                foreach ($this->cart as $line) {
                    $payout = $line['commission_rate'] !== null
                        ? round($line['subtotal'] * ($line['commission_rate'] / 100), 2)
                        : 0;

                    SaleItem::query()->create([
                        'sale_id' => $sale->id,
                        'product_id' => $line['product_id'],
                        'unit_price' => $line['price'],
                        'subtotal' => $line['subtotal'],
                        'consignor_payout' => $payout,
                        'store_cut' => round($line['subtotal'] - $payout, 2),
                    ]);
                }

                Product::query()
                    ->whereIn('id', array_column($this->cart, 'product_id'))
                    ->update([
                        'status' => 'sold',
                        'sold_at' => now(),
                    ]);

                $sale->load('items.product.brand', 'user');
                $printer->printSale($sale);
            });
        } catch (\Throwable $exception) {
            report($exception);
            $this->dispatch('toast', message: $exception->getMessage(), type: 'error');

            return;
        }

        $this->clearCart();
        $this->dispatch('checkout-complete');
        $this->dispatch('toast', message: 'Sale completed successfully.', type: 'success');
    }

    public function render()
    {
        return view('livewire.pos.terminal');
    }

    private function isInCart(int $productId): bool
    {
        foreach ($this->cart as $line) {
            if ($line['product_id'] === $productId) {
                return true;
            }
        }

        return false;
    }
}
