<?php

namespace App\Livewire\Inventory;

use App\Models\Brand;
use App\Models\Consignor;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Inventory Manager')]
class Manager extends Component
{
    public string $activeTab = 'products';

    public bool $drawerOpen = false;

    public string $drawerType = 'product';

    public string $productSearch = '';

    public string $productStatusFilter = '';

    public ?int $productId = null;

    public string $productName = '';

    public ?int $brandId = null;

    public ?int $consignorId = null;

    public string $sku = '';

    public ?string $barcode = null;

    public string $price = '0.00';

    public string $status = 'available';

    public string $conditionRating = 'good';

    public ?string $category = null;

    public ?string $authenticationMethod = null;

    public ?string $authenticatedAt = null;

    public ?string $notes = null;

    public ?int $brandFormId = null;

    public string $brandName = '';

    public ?string $brandSlug = null;

    public ?int $consignorFormId = null;

    public string $consignorName = '';

    public ?string $consignorEmail = null;

    public ?string $consignorPhone = null;

    public string $commissionRate = '50.00';

    public function mount(): void
    {
        $this->resetProductForm();
        $this->resetBrandForm();
        $this->resetConsignorForm();
    }

    public function openDrawer(string $type): void
    {
        $this->drawerType = $type;
        $this->drawerOpen = true;
        $this->activeTab = $type === 'brand' ? 'brands' : ($type === 'consignor' ? 'consignors' : 'products');
    }

    public function closeDrawer(): void
    {
        $this->drawerOpen = false;
    }

    public function getProductsProperty()
    {
        return Product::query()
            ->with(['brand:id,name', 'consignor:id,name,commission_rate'])
            ->when($this->productSearch !== '', function ($query) {
                $term = trim($this->productSearch);

                $query->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', "%{$term}%")
                        ->orWhere('sku', 'like', "%{$term}%")
                        ->orWhere('barcode', 'like', "%{$term}%")
                        ->orWhere('category', 'like', "%{$term}%")
                        ->orWhereHas('brand', fn($brandQuery) => $brandQuery->where('name', 'like', "%{$term}%"));
                });
            })
            ->when($this->productStatusFilter !== '', fn($query) => $query->where('status', $this->productStatusFilter))
            ->latest()
            ->limit(100)
            ->get();
    }

    public function saveBrand(): void
    {
        $validated = $this->validate([
            'brandName' => ['required', 'string', 'max:255'],
            'brandSlug' => ['nullable', 'string', 'max:255', Rule::unique('brands', 'slug')->ignore($this->brandFormId)],
        ]);

        Brand::query()->updateOrCreate(
            ['id' => $this->brandFormId],
            [
                'name' => $validated['brandName'],
                'slug' => $validated['brandSlug'] ?: Str::slug($validated['brandName']),
            ],
        );

        $this->resetBrandForm();
        $this->closeDrawer();
        $this->dispatch('toast', message: 'Brand saved.', type: 'success');
    }

    public function editBrand(int $brandId): void
    {
        $brand = Brand::query()->findOrFail($brandId);

        $this->brandFormId = $brand->id;
        $this->brandName = $brand->name;
        $this->brandSlug = $brand->slug;
        $this->drawerType = 'brand';
        $this->drawerOpen = true;
        $this->activeTab = 'brands';
    }

    public function deleteBrand(int $brandId): void
    {
        Brand::query()->whereKey($brandId)->delete();
        $this->resetBrandForm();
        $this->dispatch('toast', message: 'Brand deleted.', type: 'success');
    }

    public function saveConsignor(): void
    {
        $validated = $this->validate([
            'consignorName' => ['required', 'string', 'max:255'],
            'consignorEmail' => ['nullable', 'email', 'max:255'],
            'consignorPhone' => ['nullable', 'string', 'max:50'],
            'commissionRate' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        Consignor::query()->updateOrCreate(
            ['id' => $this->consignorFormId],
            [
                'name' => $validated['consignorName'],
                'email' => $validated['consignorEmail'],
                'phone' => $validated['consignorPhone'],
                'commission_rate' => $validated['commissionRate'],
            ],
        );

        $this->resetConsignorForm();
        $this->closeDrawer();
        $this->dispatch('toast', message: 'Consignor saved.', type: 'success');
    }

    public function editConsignor(int $consignorId): void
    {
        $consignor = Consignor::query()->findOrFail($consignorId);

        $this->consignorFormId = $consignor->id;
        $this->consignorName = $consignor->name;
        $this->consignorEmail = $consignor->email;
        $this->consignorPhone = $consignor->phone;
        $this->commissionRate = (string) $consignor->commission_rate;
        $this->drawerType = 'consignor';
        $this->drawerOpen = true;
        $this->activeTab = 'consignors';
    }

    public function deleteConsignor(int $consignorId): void
    {
        Consignor::query()->whereKey($consignorId)->delete();
        $this->resetConsignorForm();
        $this->dispatch('toast', message: 'Consignor deleted.', type: 'success');
    }

    public function saveProduct(): void
    {
        $validated = $this->validate([
            'productName' => ['required', 'string', 'max:255'],
            'brandId' => ['required', 'exists:brands,id'],
            'consignorId' => ['nullable', 'exists:consignors,id'],
            'sku' => ['required', 'string', 'max:255', Rule::unique('products', 'sku')->ignore($this->productId)],
            'barcode' => ['nullable', 'string', 'max:255', Rule::unique('products', 'barcode')->ignore($this->productId)],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['available', 'sold'])],
            'conditionRating' => ['required', Rule::in(['mint', 'good', 'pre-loved'])],
            'category' => ['nullable', 'string', 'max:255'],
            'authenticationMethod' => ['nullable', 'string', 'max:255'],
            'authenticatedAt' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        Product::query()->updateOrCreate(
            ['id' => $this->productId],
            [
                'name' => $validated['productName'],
                'brand_id' => $validated['brandId'],
                'consignor_id' => $validated['consignorId'],
                'sku' => $validated['sku'],
                'barcode' => $validated['barcode'],
                'price' => $validated['price'],
                'status' => $validated['status'],
                'condition_rating' => $validated['conditionRating'],
                'category' => $validated['category'],
                'authentication_method' => $validated['authenticationMethod'],
                'authenticated_at' => $validated['authenticatedAt'],
                'notes' => $validated['notes'],
            ],
        );

        $this->resetProductForm();
        $this->closeDrawer();
        $this->dispatch('toast', message: 'Product saved.', type: 'success');
    }

    public function editProduct(int $productId): void
    {
        $product = Product::query()->findOrFail($productId);

        $this->productId = $product->id;
        $this->productName = $product->name;
        $this->brandId = $product->brand_id;
        $this->consignorId = $product->consignor_id;
        $this->sku = $product->sku;
        $this->barcode = $product->barcode;
        $this->price = (string) $product->price;
        $this->status = $product->status;
        $this->conditionRating = $product->condition_rating;
        $this->category = $product->category;
        $this->authenticationMethod = $product->authentication_method;
        $this->authenticatedAt = $product->authenticated_at?->format('Y-m-d\TH:i');
        $this->notes = $product->notes;
        $this->drawerType = 'product';
        $this->drawerOpen = true;
        $this->activeTab = 'products';
    }

    public function deleteProduct(int $productId): void
    {
        Product::query()->whereKey($productId)->delete();
        $this->resetProductForm();
        $this->dispatch('toast', message: 'Product deleted.', type: 'success');
    }

    public function resetProductForm(): void
    {
        $this->productId = null;
        $this->productName = '';
        $this->brandId = Brand::query()->value('id');
        $this->consignorId = Consignor::query()->value('id');
        $this->sku = '';
        $this->barcode = null;
        $this->price = '0.00';
        $this->status = 'available';
        $this->conditionRating = 'good';
        $this->category = null;
        $this->authenticationMethod = null;
        $this->authenticatedAt = null;
        $this->notes = null;
    }

    public function resetBrandForm(): void
    {
        $this->brandFormId = null;
        $this->brandName = '';
        $this->brandSlug = null;
    }

    public function resetConsignorForm(): void
    {
        $this->consignorFormId = null;
        $this->consignorName = '';
        $this->consignorEmail = null;
        $this->consignorPhone = null;
        $this->commissionRate = '50.00';
    }

    public function render()
    {
        return view('livewire.inventory.manager', [
            'brands' => Brand::query()->orderBy('name')->get(),
            'consignors' => Consignor::query()->orderBy('name')->get(),
            'productCount' => Product::query()->count(),
        ]);
    }

    public function newProduct(): void
    {
        $this->resetProductForm();
        $this->drawerType = 'product';
        $this->drawerOpen = true;
        $this->activeTab = 'products';
    }

    public function newBrand(): void
    {
        $this->resetBrandForm();
        $this->drawerType = 'brand';
        $this->drawerOpen = true;
        $this->activeTab = 'brands';
    }

    public function newConsignor(): void
    {
        $this->resetConsignorForm();
        $this->drawerType = 'consignor';
        $this->drawerOpen = true;
        $this->activeTab = 'consignors';
    }
}
