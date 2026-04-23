<?php

namespace App\Livewire\Reports;

use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Daily Closing Report')]
class DailyClosing extends Component
{
    public string $date;

    public function mount(): void
    {
        $this->date = now()->toDateString();
    }

    public function getSalesProperty(): Collection
    {
        return Sale::query()
            ->with(['items.product.consignor'])
            ->whereDate('sold_at', $this->date)
            ->get();
    }

    public function getSummaryProperty(): array
    {
        $sales = $this->sales;
        $items = $sales->flatMap->items;

        return [
            'sales_count' => $sales->count(),
            'items_count' => $items->count(),
            'subtotal' => round($sales->sum('subtotal_amount'), 2),
            'tax' => round($sales->sum('tax_amount'), 2),
            'total' => round($sales->sum('total_amount'), 2),
            'store_cut' => round($items->sum('store_cut'), 2),
            'payouts' => round($items->sum('consignor_payout'), 2),
        ];
    }

    public function downloadPdf()
    {
        $pdf = Pdf::loadView('pdf.daily-closing', [
            'date' => $this->date,
            'sales' => $this->sales,
            'summary' => $this->summary,
        ])->setPaper('a4');

        return response()->streamDownload(
            fn() => print($pdf->output()),
            'daily-closing-' . $this->date . '.pdf',
        );
    }

    public function render()
    {
        return view('livewire.reports.daily-closing');
    }
}
