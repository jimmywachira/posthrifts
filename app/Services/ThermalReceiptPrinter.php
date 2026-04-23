<?php

namespace App\Services;

use App\Models\Sale;
use Illuminate\Support\Facades\Log;

class ThermalReceiptPrinter
{
    public function printSale(Sale $sale): void
    {
        if (! config('pos.thermal_printer.enabled')) {
            return;
        }

        if (! class_exists(\Mike42\Escpos\Printer::class)) {
            Log::warning('mike42/escpos-php is not installed. Skipping thermal print.');

            return;
        }

        try {
            $connector = $this->buildConnector();
            $printer = new \Mike42\Escpos\Printer($connector);

            $device = (string) config('pos.thermal_printer.device_name', 'Boutique POS');

            $printer->setJustification(\Mike42\Escpos\Printer::JUSTIFY_CENTER);
            $printer->text($device . PHP_EOL);
            $printer->text('Receipt ' . $sale->receipt_number . PHP_EOL);
            $printer->text(now()->format('Y-m-d H:i') . PHP_EOL);
            $printer->text(str_repeat('-', 36) . PHP_EOL);

            $printer->setJustification(\Mike42\Escpos\Printer::JUSTIFY_LEFT);
            foreach ($sale->items as $item) {
                $name = $item->product->name;
                $line = sprintf('%-22s %10.2f', mb_strimwidth($name, 0, 22, ''), (float) $item->subtotal);
                $printer->text($line . PHP_EOL);
            }

            $printer->text(str_repeat('-', 36) . PHP_EOL);
            $printer->text(sprintf("Subtotal:%26.2f\n", (float) $sale->subtotal_amount));
            $printer->text(sprintf("Tax:%31.2f\n", (float) $sale->tax_amount));
            $printer->text(sprintf("Total:%29.2f\n", (float) $sale->total_amount));
            $printer->text(PHP_EOL . 'Thank you for shopping with us.' . PHP_EOL . PHP_EOL);

            $printer->cut();
            $printer->close();
        } catch (\Throwable $exception) {
            Log::error('Thermal printing failed.', [
                'sale_id' => $sale->id,
                'error' => $exception->getMessage(),
            ]);
        }
    }

    private function buildConnector(): object
    {
        $driver = config('pos.thermal_printer.connector');

        if ($driver === 'network') {
            return new \Mike42\Escpos\PrintConnectors\NetworkPrintConnector(
                (string) config('pos.thermal_printer.host'),
                (int) config('pos.thermal_printer.port', 9100),
            );
        }

        return new \Mike42\Escpos\PrintConnectors\FilePrintConnector(
            (string) config('pos.thermal_printer.path', 'php://stdout'),
        );
    }
}
