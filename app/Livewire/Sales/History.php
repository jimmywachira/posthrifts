<?php

namespace App\Livewire\Sales;

use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Sales History')]
class History extends Component
{
    public string $search = '';

    public string $date = '';

    public ?int $selectedSaleId = null;

    public function mount(): void
    {
        $this->date = now()->toDateString();
    }

    public function getSalesProperty()
    {
        return Sale::query()
            ->with(['user:id,name', 'items.product.brand'])
            ->when($this->date !== '', fn($query) => $query->whereDate('sold_at', $this->date))
            ->when($this->search !== '', function ($query) {
                $term = trim($this->search);

                $query->where(function ($inner) use ($term) {
                    $inner->where('receipt_number', 'like', "%{$term}%")
                        ->orWhereHas('user', fn($userQuery) => $userQuery->where('name', 'like', "%{$term}%"));
                });
            })
            ->latest('sold_at')
            ->get();
    }

    public function selectSale(int $saleId): void
    {
        $this->selectedSaleId = $saleId;
    }

    public function getSelectedSaleProperty(): ?Sale
    {
        if (! $this->selectedSaleId) {
            return $this->sales->first();
        }

        return Sale::query()->with(['user:id,name', 'items.product.brand', 'items.product.consignor'])->find($this->selectedSaleId);
    }

    public function downloadReceipt(int $saleId)
    {
        $sale = Sale::query()->with(['user:id,name', 'items.product.brand', 'items.product.consignor'])->findOrFail($saleId);

        $pdf = Pdf::loadView('pdf.receipt', [
            'sale' => $sale,
        ])->setPaper('a4');

        return response()->streamDownload(
            fn() => print($pdf->output()),
            'receipt-' . $sale->receipt_number . '.pdf',
        );
    }

    public function render()
    {
        return view('livewire.sales.history');
    }
}
