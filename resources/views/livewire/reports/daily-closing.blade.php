<x-layouts::app :title="__('Daily Closing Report')">
    <div class="min-h-full p-4 sm:p-6 lg:p-8">
        <div class="mx-auto max-w-6xl rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs uppercase tracking-[0.25em] text-zinc-500 dark:text-zinc-400">Operations</p>
                    <h1 class="mt-1 font-serif text-2xl text-zinc-900 dark:text-zinc-100">Daily Closing Report</h1>
                </div>

                <div class="flex items-center gap-3">
                    <input type="date" wire:model.live="date" class="rounded-lg border-zinc-300 bg-zinc-50 px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100" />
                    <button type="button" wire:click="downloadPdf" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white dark:bg-amber-200 dark:text-zinc-900">Export PDF</button>
                </div>
            </div>

            <div class="mt-5 grid gap-4 md:grid-cols-3 xl:grid-cols-6">
                <div class="rounded-xl border border-zinc-200 p-4 dark:border-zinc-700"><div class="text-xs uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">Sales</div><div class="mt-2 font-serif text-2xl text-zinc-900 dark:text-zinc-100">{{ $this->summary['sales_count'] }}</div></div>
                <div class="rounded-xl border border-zinc-200 p-4 dark:border-zinc-700"><div class="text-xs uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">Items</div><div class="mt-2 font-serif text-2xl text-zinc-900 dark:text-zinc-100">{{ $this->summary['items_count'] }}</div></div>
                <div class="rounded-xl border border-zinc-200 p-4 dark:border-zinc-700"><div class="text-xs uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">Subtotal</div><div class="mt-2 font-serif text-2xl text-zinc-900 dark:text-zinc-100">${{ number_format($this->summary['subtotal'], 2) }}</div></div>
                <div class="rounded-xl border border-zinc-200 p-4 dark:border-zinc-700"><div class="text-xs uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">Tax</div><div class="mt-2 font-serif text-2xl text-zinc-900 dark:text-zinc-100">${{ number_format($this->summary['tax'], 2) }}</div></div>
                <div class="rounded-xl border border-zinc-200 p-4 dark:border-zinc-700"><div class="text-xs uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">Store Cut</div><div class="mt-2 font-serif text-2xl text-zinc-900 dark:text-zinc-100">${{ number_format($this->summary['store_cut'], 2) }}</div></div>
                <div class="rounded-xl border border-zinc-200 p-4 dark:border-zinc-700"><div class="text-xs uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">Payouts</div><div class="mt-2 font-serif text-2xl text-zinc-900 dark:text-zinc-100">${{ number_format($this->summary['payouts'], 2) }}</div></div>
            </div>

            <div class="mt-6 overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/80">
                        <tr class="text-left text-xs uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">
                            <th class="px-4 py-3">Receipt</th>
                            <th class="px-4 py-3">Amount</th>
                            <th class="px-4 py-3">Tax</th>
                            <th class="px-4 py-3">Method</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @foreach ($this->sales as $sale)
                            <tr class="bg-white dark:bg-zinc-900">
                                <td class="px-4 py-3 text-sm text-zinc-900 dark:text-zinc-100">{{ $sale->receipt_number }}</td>
                                <td class="px-4 py-3 text-sm text-zinc-700 dark:text-zinc-300">${{ number_format($sale->total_amount, 2) }}</td>
                                <td class="px-4 py-3 text-sm text-zinc-700 dark:text-zinc-300">${{ number_format($sale->tax_amount, 2) }}</td>
                                <td class="px-4 py-3 text-sm text-zinc-700 dark:text-zinc-300">{{ ucfirst($sale->payment_method) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts::app>
