<x-layouts::app :title="__('Sales History')">
    <div class="min-h-full p-4 sm:p-6 lg:p-8">
        <div class="mx-auto grid max-w-7xl gap-6 lg:grid-cols-3">
            <section class="lg:col-span-2 rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs uppercase tracking-[0.25em] text-zinc-500 dark:text-zinc-400">Transactions</p>
                        <h1 class="mt-1 font-serif text-2xl text-zinc-900 dark:text-zinc-100">Sales History</h1>
                    </div>
                    <div class="flex gap-3">
                        <input type="date" wire:model.live="date" class="rounded-lg border-zinc-300 bg-zinc-50 px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100" />
                        <input type="search" wire:model.live.debounce.250ms="search" placeholder="Search receipt or cashier" class="rounded-lg border-zinc-300 bg-zinc-50 px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100" />
                    </div>
                </div>

                <div class="mt-5 overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700">
                    <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
                        <thead class="bg-zinc-50 dark:bg-zinc-800/80">
                            <tr class="text-left text-xs uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">
                                <th class="px-4 py-3">Receipt</th>
                                <th class="px-4 py-3">Cashier</th>
                                <th class="px-4 py-3">Method</th>
                                <th class="px-4 py-3">Amount</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                            @foreach ($this->sales as $sale)
                                <tr class="bg-white dark:bg-zinc-900">
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-zinc-900 dark:text-zinc-100">{{ $sale->receipt_number }}</div>
                                        <div class="text-xs text-zinc-500 dark:text-zinc-400">{{ $sale->sold_at->format('M d, Y H:i') }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-zinc-700 dark:text-zinc-300">{{ $sale->user->name }}</td>
                                    <td class="px-4 py-3 text-sm text-zinc-700 dark:text-zinc-300">{{ ucfirst($sale->payment_method) }}</td>
                                    <td class="px-4 py-3 text-sm text-zinc-700 dark:text-zinc-300">${{ number_format($sale->total_amount, 2) }}</td>
                                    <td class="px-4 py-3 text-right text-sm space-x-3">
                                        <button wire:click="selectSale({{ $sale->id }})" class="text-zinc-700 hover:text-zinc-950 dark:text-zinc-300 dark:hover:text-white">View</button>
                                        <button wire:click="downloadReceipt({{ $sale->id }})" class="text-amber-700 hover:text-amber-900 dark:text-amber-300 dark:hover:text-amber-200">PDF</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <aside class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                @if ($this->selectedSale)
                    <div>
                        <p class="text-xs uppercase tracking-[0.25em] text-zinc-500 dark:text-zinc-400">Receipt Detail</p>
                        <h2 class="mt-1 font-serif text-2xl text-zinc-900 dark:text-zinc-100">{{ $this->selectedSale->receipt_number }}</h2>
                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Cashier: {{ $this->selectedSale->user->name }}</p>
                    </div>

                    <div class="mt-5 space-y-3">
                        @foreach ($this->selectedSale->items as $item)
                            <div class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ $item->product->name }}</p>
                                        <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $item->product->brand->name }}</p>
                                    </div>
                                    <p class="text-sm text-zinc-900 dark:text-zinc-100">${{ number_format($item->subtotal, 2) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 space-y-2 rounded-xl border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-700 dark:bg-zinc-800">
                        <div class="flex items-center justify-between text-sm text-zinc-600 dark:text-zinc-300"><span>Subtotal</span><span>${{ number_format($this->selectedSale->subtotal_amount, 2) }}</span></div>
                        <div class="flex items-center justify-between text-sm text-zinc-600 dark:text-zinc-300"><span>Tax</span><span>${{ number_format($this->selectedSale->tax_amount, 2) }}</span></div>
                        <div class="flex items-center justify-between font-serif text-lg text-zinc-900 dark:text-zinc-100"><span>Total</span><span>${{ number_format($this->selectedSale->total_amount, 2) }}</span></div>
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-zinc-300 p-8 text-center text-sm text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                        Select a sale to view the receipt detail.
                    </div>
                @endif
            </aside>
        </div>
    </div>
</x-layouts::app>
