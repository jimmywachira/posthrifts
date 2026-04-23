<x-layouts::app :title="__('POS Terminal')">
    <div
        x-data="{
            checkoutOpen: false,
            isDark: document.documentElement.classList.contains('dark'),
            toggleDark() {
                this.isDark = !this.isDark;
                document.documentElement.classList.toggle('dark', this.isDark);
                localStorage.setItem('pos-theme-dark', this.isDark ? '1' : '0');
            },
            init() {
                const persisted = localStorage.getItem('pos-theme-dark');
                if (persisted !== null) {
                    this.isDark = persisted === '1';
                    document.documentElement.classList.toggle('dark', this.isDark);
                }
            }
        }"
        @keyup.window.f2.prevent="checkoutOpen = true"
        @keyup.window.f4.prevent="$refs.search.focus()"
        @checkout-complete.window="checkoutOpen = false"
        class="relative min-h-full"
    >
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(216,180,92,0.14),transparent_40%),radial-gradient(circle_at_bottom_left,_rgba(121,96,44,0.18),transparent_45%)]"></div>

        <div class="relative flex flex-col gap-6 p-4 sm:p-6 lg:p-8">
            <section class="rounded-2xl border border-amber-200/60 bg-white/90 p-5 shadow-sm backdrop-blur-sm dark:border-zinc-700 dark:bg-zinc-900/90">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="font-serif text-sm uppercase tracking-[0.22em] text-zinc-500 dark:text-zinc-400">Boutique Operations</p>
                        <h1 class="mt-1 font-serif text-2xl text-zinc-900 dark:text-zinc-100">High-End Thrift POS</h1>
                        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">F2 for checkout, F4 to focus search, optimized for speed at the counter.</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <label class="inline-flex items-center gap-2 rounded-full border border-zinc-200 px-3 py-2 text-xs uppercase tracking-widest text-zinc-500 dark:border-zinc-700 dark:text-zinc-300">
                            Tax
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                max="1"
                                wire:model.live="taxRate"
                                class="w-20 rounded-md border-zinc-300 bg-transparent text-right text-sm text-zinc-900 focus:border-zinc-900 focus:ring-zinc-900 dark:border-zinc-700 dark:text-zinc-100 dark:focus:border-zinc-300 dark:focus:ring-zinc-300"
                            />
                        </label>

                        <button
                            type="button"
                            @click="toggleDark"
                            class="rounded-lg border border-zinc-200 px-4 py-2 text-sm font-medium text-zinc-700 transition hover:border-zinc-900 hover:text-zinc-900 dark:border-zinc-700 dark:text-zinc-200 dark:hover:border-zinc-200 dark:hover:text-zinc-100"
                        >
                            <span x-text="isDark ? 'Light Mode' : 'Dark Mode'"></span>
                        </button>

                        <button
                            type="button"
                            @click="checkoutOpen = true"
                            class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-zinc-700 dark:bg-amber-200 dark:text-zinc-900 dark:hover:bg-amber-100"
                        >
                            Checkout (F2)
                        </button>
                    </div>
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-5">
                <article class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900 lg:col-span-3">
                    <div class="flex flex-col gap-3 md:flex-row md:items-center">
                        <input
                            x-ref="search"
                            type="text"
                            wire:model.live.debounce.250ms="search"
                            wire:keydown.enter.prevent="quickScan"
                            placeholder="Search by name, brand, category, SKU, or barcode"
                            class="w-full rounded-lg border-zinc-300 bg-zinc-50 px-4 py-3 text-sm text-zinc-900 focus:border-zinc-900 focus:bg-white focus:ring-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 dark:focus:border-zinc-400"
                        />

                        <select wire:model.live="brandFilter" class="rounded-lg border-zinc-300 bg-zinc-50 px-3 py-3 text-sm text-zinc-900 focus:border-zinc-900 focus:ring-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 dark:focus:border-zinc-400">
                            <option value="">All Brands</option>
                            @foreach ($this->brands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>

                        <select wire:model.live="categoryFilter" class="rounded-lg border-zinc-300 bg-zinc-50 px-3 py-3 text-sm text-zinc-900 focus:border-zinc-900 focus:ring-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 dark:focus:border-zinc-400">
                            <option value="">All Categories</option>
                            @foreach ($this->categories as $category)
                                <option value="{{ $category }}">{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-4 grid max-h-[36rem] gap-3 overflow-y-auto pr-1">
                        @forelse ($this->products as $product)
                            <button
                                type="button"
                                wire:click="addToCart({{ $product->id }})"
                                class="group rounded-xl border border-zinc-200 bg-zinc-50 p-4 text-left transition hover:border-zinc-900 hover:bg-white dark:border-zinc-700 dark:bg-zinc-800 dark:hover:border-zinc-500 dark:hover:bg-zinc-700"
                            >
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="font-medium text-zinc-900 dark:text-zinc-100">{{ $product->name }}</p>
                                        <p class="mt-1 text-xs uppercase tracking-wide text-zinc-500 dark:text-zinc-400">{{ $product->brand->name }} · {{ $product->condition_rating }}</p>
                                        <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">SKU: {{ $product->sku }}{{ $product->barcode ? ' · Barcode: '.$product->barcode : '' }}</p>
                                        @if ($product->authentication_method)
                                            <p class="mt-2 inline-flex rounded-full border border-emerald-300/70 px-2 py-0.5 text-[11px] font-medium uppercase tracking-wider text-emerald-700 dark:border-emerald-500/40 dark:text-emerald-300">
                                                Auth: {{ $product->authentication_method }}
                                            </p>
                                        @endif
                                    </div>

                                    <p class="font-serif text-lg text-zinc-900 dark:text-zinc-100">${{ number_format($product->price, 2) }}</p>
                                </div>
                            </button>
                        @empty
                            <div class="rounded-xl border border-dashed border-zinc-300 p-8 text-center text-sm text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                                No available products match your search.
                            </div>
                        @endforelse
                    </div>
                </article>

                <article class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900 lg:col-span-2">
                    <div class="flex items-center justify-between">
                        <h2 class="font-serif text-xl text-zinc-900 dark:text-zinc-100">Cart</h2>
                        <button type="button" wire:click="clearCart" class="text-xs uppercase tracking-[0.18em] text-zinc-500 transition hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-zinc-100">Clear</button>
                    </div>

                    <div class="mt-4 grid max-h-[24rem] gap-3 overflow-y-auto pr-1">
                        @forelse ($cart as $line)
                            <div class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ $line['name'] }}</p>
                                        <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $line['brand'] }} · {{ $line['condition_rating'] }}</p>
                                        @if ($line['commission_rate'] !== null)
                                            <p class="text-[11px] text-amber-700 dark:text-amber-300">Consignment: {{ number_format($line['commission_rate'], 2) }}% payout</p>
                                        @endif
                                    </div>

                                    <div class="text-right">
                                        <p class="font-medium text-zinc-900 dark:text-zinc-100">${{ number_format($line['subtotal'], 2) }}</p>
                                        <button
                                            type="button"
                                            wire:click="removeFromCart({{ $line['product_id'] }})"
                                            class="mt-1 text-xs text-zinc-500 transition hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-zinc-100"
                                        >
                                            Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="rounded-lg border border-dashed border-zinc-300 p-6 text-center text-sm text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">Scan or click an item to add it to the cart.</p>
                        @endforelse
                    </div>

                    <div class="mt-6 space-y-2 rounded-xl border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-700 dark:bg-zinc-800">
                        <div class="flex items-center justify-between text-sm text-zinc-600 dark:text-zinc-300">
                            <span>Subtotal</span>
                            <span>${{ number_format($this->subtotal, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm text-zinc-600 dark:text-zinc-300">
                            <span>Tax</span>
                            <span>${{ number_format($this->taxAmount, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between border-t border-zinc-200 pt-2 font-serif text-lg text-zinc-900 dark:border-zinc-700 dark:text-zinc-100">
                            <span>Total</span>
                            <span>${{ number_format($this->total, 2) }}</span>
                        </div>
                    </div>
                </article>
            </section>
        </div>

        <div
            x-cloak
            x-show="checkoutOpen"
            x-transition.opacity
            class="fixed inset-0 z-40 bg-black/45"
            @click="checkoutOpen = false"
        ></div>

        <aside
            x-cloak
            x-show="checkoutOpen"
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="fixed inset-y-0 right-0 z-50 w-full max-w-md border-l border-zinc-200 bg-white p-6 shadow-2xl dark:border-zinc-700 dark:bg-zinc-900"
        >
            <h3 class="font-serif text-2xl text-zinc-900 dark:text-zinc-100">Checkout</h3>
            <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">Complete sale and print receipt to thermal printer.</p>

            <div class="mt-6 space-y-4">
                <label class="block">
                    <span class="text-xs uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">Payment Method</span>
                    <select wire:model="paymentMethod" class="mt-2 w-full rounded-lg border-zinc-300 bg-zinc-50 px-3 py-2 text-sm text-zinc-900 focus:border-zinc-900 focus:ring-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 dark:focus:border-zinc-400">
                        <option value="card">Card</option>
                        <option value="cash">Cash</option>
                        <option value="transfer">Transfer</option>
                        <option value="mixed">Mixed</option>
                    </select>
                </label>

                <div class="space-y-2 rounded-xl border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-700 dark:bg-zinc-800">
                    <div class="flex items-center justify-between text-sm text-zinc-600 dark:text-zinc-300">
                        <span>Subtotal</span>
                        <span>${{ number_format($this->subtotal, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm text-zinc-600 dark:text-zinc-300">
                        <span>Tax</span>
                        <span>${{ number_format($this->taxAmount, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-zinc-200 pt-2 font-serif text-xl text-zinc-900 dark:border-zinc-700 dark:text-zinc-100">
                        <span>Total</span>
                        <span>${{ number_format($this->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-8 grid gap-3">
                <button
                    type="button"
                    wire:click="checkout"
                    class="rounded-lg bg-zinc-900 px-4 py-3 text-sm font-medium text-white transition hover:bg-zinc-700 disabled:cursor-not-allowed disabled:opacity-50 dark:bg-amber-200 dark:text-zinc-900 dark:hover:bg-amber-100"
                    @disabled(count($cart) === 0)
                >
                    Confirm & Print Receipt
                </button>

                <button
                    type="button"
                    @click="checkoutOpen = false"
                    class="rounded-lg border border-zinc-300 px-4 py-3 text-sm font-medium text-zinc-700 transition hover:border-zinc-900 hover:text-zinc-900 dark:border-zinc-700 dark:text-zinc-200 dark:hover:border-zinc-300"
                >
                    Cancel
                </button>
            </div>
        </aside>
    </div>
</x-layouts::app>
