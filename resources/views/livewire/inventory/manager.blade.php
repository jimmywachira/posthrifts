<x-layouts::app :title="__('Inventory Manager')">
    <div
        x-data="{ drawerOpen: @entangle('drawerOpen').live }"
        class="relative min-h-full p-4 sm:p-6 lg:p-8"
    >
        <div class="mx-auto max-w-7xl">
            <div class="rounded-[2rem] border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <div class="border-b border-zinc-200 px-5 py-5 dark:border-zinc-700 sm:px-6">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.28em] text-zinc-500 dark:text-zinc-400">Boutique Inventory</p>
                            <h1 class="mt-1 font-serif text-3xl text-zinc-900 dark:text-zinc-100">Tabbed Workspace</h1>
                            <p class="mt-1 max-w-2xl text-sm text-zinc-600 dark:text-zinc-300">Manage products, brands, and consignors from a focused workspace with slide-over editing drawers.</p>
                        </div>

                        <div class="rounded-full border border-zinc-200 px-4 py-2 text-sm text-zinc-600 dark:border-zinc-700 dark:text-zinc-300">
                            {{ $productCount }} products tracked
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <button type="button" wire:click="$set('activeTab', 'products')" class="rounded-full px-4 py-2 text-sm transition {{ $activeTab === 'products' ? 'bg-zinc-900 text-white dark:bg-amber-200 dark:text-zinc-900' : 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300' }}">Products</button>
                        <button type="button" wire:click="$set('activeTab', 'brands')" class="rounded-full px-4 py-2 text-sm transition {{ $activeTab === 'brands' ? 'bg-zinc-900 text-white dark:bg-amber-200 dark:text-zinc-900' : 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300' }}">Brands</button>
                        <button type="button" wire:click="$set('activeTab', 'consignors')" class="rounded-full px-4 py-2 text-sm transition {{ $activeTab === 'consignors' ? 'bg-zinc-900 text-white dark:bg-amber-200 dark:text-zinc-900' : 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300' }}">Consignors</button>
                    </div>
                </div>

                <div class="grid gap-0 xl:grid-cols-[1.4fr_0.9fr]">
                    <div class="border-b border-zinc-200 p-5 dark:border-zinc-700 sm:p-6 xl:border-b-0 xl:border-r">
                        @if ($activeTab === 'products')
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <h2 class="font-serif text-2xl text-zinc-900 dark:text-zinc-100">Products</h2>
                                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Search, filter, and edit items from the catalog.</p>
                                </div>
                                <button type="button" wire:click="newProduct" class="rounded-full bg-zinc-900 px-4 py-2 text-sm font-medium text-white dark:bg-amber-200 dark:text-zinc-900">New Product</button>
                            </div>

                            <div class="mt-4 grid gap-3 md:grid-cols-2">
                                <input wire:model.live.debounce.250ms="productSearch" placeholder="Search products, SKU, brand, category" class="rounded-xl border-zinc-300 bg-zinc-50 px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100" />
                                <select wire:model.live="productStatusFilter" class="rounded-xl border-zinc-300 bg-zinc-50 px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                                    <option value="">All statuses</option>
                                    <option value="available">Available</option>
                                    <option value="sold">Sold</option>
                                </select>
                            </div>

                            <div class="mt-5 overflow-hidden rounded-2xl border border-zinc-200 dark:border-zinc-700">
                                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
                                    <thead class="bg-zinc-50 dark:bg-zinc-800/80">
                                        <tr class="text-left text-xs uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">
                                            <th class="px-4 py-3">Item</th>
                                            <th class="px-4 py-3">Brand</th>
                                            <th class="px-4 py-3">State</th>
                                            <th class="px-4 py-3">Price</th>
                                            <th class="px-4 py-3"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                                        @forelse ($this->products as $product)
                                            <tr class="bg-white dark:bg-zinc-900">
                                                <td class="px-4 py-3">
                                                    <div class="font-medium text-zinc-900 dark:text-zinc-100">{{ $product->name }}</div>
                                                    <div class="text-xs text-zinc-500 dark:text-zinc-400">SKU {{ $product->sku }}{{ $product->barcode ? ' · '.$product->barcode : '' }}</div>
                                                    @if ($product->authentication_method)
                                                        <div class="mt-1 inline-flex rounded-full border border-emerald-300/70 px-2 py-0.5 text-[11px] font-medium uppercase tracking-wider text-emerald-700 dark:border-emerald-500/40 dark:text-emerald-300">
                                                            Auth {{ $product->authentication_method }}
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3 text-sm text-zinc-700 dark:text-zinc-300">{{ $product->brand->name ?? '—' }}</td>
                                                <td class="px-4 py-3 text-sm text-zinc-700 dark:text-zinc-300">{{ ucfirst($product->status) }} · {{ $product->condition_rating }}</td>
                                                <td class="px-4 py-3 text-sm text-zinc-700 dark:text-zinc-300">${{ number_format($product->price, 2) }}</td>
                                                <td class="px-4 py-3 text-right text-sm space-x-3">
                                                    <button type="button" wire:click="editProduct({{ $product->id }})" class="text-zinc-700 hover:text-zinc-950 dark:text-zinc-300 dark:hover:text-white">Edit</button>
                                                    <button type="button" wire:click="deleteProduct({{ $product->id }})" class="text-rose-600 hover:text-rose-700 dark:text-rose-400">Delete</button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-zinc-500 dark:text-zinc-400">No products found.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @elseif ($activeTab === 'brands')
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <h2 class="font-serif text-2xl text-zinc-900 dark:text-zinc-100">Brands</h2>
                                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Keep premium labels organized.</p>
                                </div>
                                <button type="button" wire:click="newBrand" class="rounded-full bg-zinc-900 px-4 py-2 text-sm font-medium text-white dark:bg-amber-200 dark:text-zinc-900">New Brand</button>
                            </div>

                            <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($brands as $brand)
                                    <button type="button" wire:click="editBrand({{ $brand->id }})" class="rounded-2xl border border-zinc-200 bg-zinc-50 p-4 text-left transition hover:border-zinc-900 hover:bg-white dark:border-zinc-700 dark:bg-zinc-800 dark:hover:border-zinc-500">
                                        <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ $brand->name }}</div>
                                        <div class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ $brand->slug }}</div>
                                    </button>
                                @endforeach
                            </div>
                        @else
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <h2 class="font-serif text-2xl text-zinc-900 dark:text-zinc-100">Consignors</h2>
                                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Track customer payouts and commissions.</p>
                                </div>
                                <button type="button" wire:click="newConsignor" class="rounded-full bg-zinc-900 px-4 py-2 text-sm font-medium text-white dark:bg-amber-200 dark:text-zinc-900">New Consignor</button>
                            </div>

                            <div class="mt-5 space-y-3">
                                @foreach ($consignors as $consignor)
                                    <button type="button" wire:click="editConsignor({{ $consignor->id }})" class="flex w-full items-center justify-between rounded-2xl border border-zinc-200 bg-zinc-50 p-4 text-left transition hover:border-zinc-900 hover:bg-white dark:border-zinc-700 dark:bg-zinc-800 dark:hover:border-zinc-500">
                                        <div>
                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ $consignor->name }}</div>
                                            <div class="text-xs text-zinc-500 dark:text-zinc-400">{{ $consignor->email ?? 'No email' }}</div>
                                        </div>
                                        <div class="text-sm text-zinc-600 dark:text-zinc-300">{{ number_format($consignor->commission_rate, 2) }}%</div>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="p-5 sm:p-6">
                        <div class="rounded-3xl border border-zinc-200 bg-zinc-50 p-5 dark:border-zinc-700 dark:bg-zinc-800/70">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-xs uppercase tracking-[0.25em] text-zinc-500 dark:text-zinc-400">Editing Drawer</p>
                                    <h2 class="mt-1 font-serif text-2xl text-zinc-900 dark:text-zinc-100">{{ $drawerType === 'brand' ? 'Brand' : ($drawerType === 'consignor' ? 'Consignor' : 'Product') }}</h2>
                                </div>
                                <button type="button" wire:click="closeDrawer" class="text-xs uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">Close</button>
                            </div>

                            <div class="mt-5" x-show="drawerOpen" x-transition>
                                @if ($drawerType === 'product')
                                    <div class="grid gap-3">
                                        <input wire:model="productName" placeholder="Product name" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100" />
                                        <select wire:model="brandId" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                                            <option value="">Select brand</option>
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                            @endforeach
                                        </select>
                                        <select wire:model="consignorId" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                                            <option value="">No consignor</option>
                                            @foreach ($consignors as $consignor)
                                                <option value="{{ $consignor->id }}">{{ $consignor->name }}</option>
                                            @endforeach
                                        </select>
                                        <input wire:model="sku" placeholder="SKU" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100" />
                                        <input wire:model="barcode" placeholder="Barcode (optional)" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100" />
                                        <input wire:model="price" type="number" step="0.01" placeholder="Price" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100" />
                                        <select wire:model="status" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                                            <option value="available">Available</option>
                                            <option value="sold">Sold</option>
                                        </select>
                                        <select wire:model="conditionRating" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                                            <option value="mint">Mint</option>
                                            <option value="good">Good</option>
                                            <option value="pre-loved">Pre-loved</option>
                                        </select>
                                        <input wire:model="category" placeholder="Category" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100" />
                                        <input wire:model="authenticationMethod" placeholder="Authentication method" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100" />
                                        <input wire:model="authenticatedAt" type="datetime-local" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100" />
                                        <textarea wire:model="notes" rows="4" placeholder="Notes" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100"></textarea>
                                        <button type="button" wire:click="saveProduct" class="rounded-full bg-zinc-900 px-4 py-3 text-sm font-medium text-white dark:bg-amber-200 dark:text-zinc-900">Save Product</button>
                                    </div>
                                @elseif ($drawerType === 'brand')
                                    <div class="grid gap-3">
                                        <input wire:model="brandName" placeholder="Brand name" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100" />
                                        <input wire:model="brandSlug" placeholder="Optional slug" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100" />
                                        <button type="button" wire:click="saveBrand" class="rounded-full bg-zinc-900 px-4 py-3 text-sm font-medium text-white dark:bg-amber-200 dark:text-zinc-900">Save Brand</button>
                                    </div>
                                @else
                                    <div class="grid gap-3">
                                        <input wire:model="consignorName" placeholder="Consignor name" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100" />
                                        <input wire:model="consignorEmail" placeholder="Email" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100" />
                                        <input wire:model="consignorPhone" placeholder="Phone" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100" />
                                        <input wire:model="commissionRate" type="number" step="0.01" placeholder="Commission rate %" class="rounded-xl border-zinc-300 bg-white px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100" />
                                        <button type="button" wire:click="saveConsignor" class="rounded-full bg-zinc-900 px-4 py-3 text-sm font-medium text-white dark:bg-amber-200 dark:text-zinc-900">Save Consignor</button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
