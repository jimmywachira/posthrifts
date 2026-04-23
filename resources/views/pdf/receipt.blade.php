<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        h1, h2 { margin: 0; }
        .muted { color: #6b7280; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 8px 0; border-bottom: 1px solid #e5e7eb; text-align: left; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <h1>Receipt {{ $sale->receipt_number }}</h1>
    <div class="muted">Cashier: {{ $sale->user->name }} · {{ $sale->sold_at->format('M d, Y H:i') }}</div>
    <table>
        <thead>
            <tr><th>Item</th><th>Brand</th><th class="right">Subtotal</th></tr>
        </thead>
        <tbody>
            @foreach ($sale->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->product->brand->name }}</td>
                    <td class="right">${{ number_format($item->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <table>
        <tr><td>Subtotal</td><td class="right">${{ number_format($sale->subtotal_amount, 2) }}</td></tr>
        <tr><td>Tax</td><td class="right">${{ number_format($sale->tax_amount, 2) }}</td></tr>
        <tr><td>Total</td><td class="right">${{ number_format($sale->total_amount, 2) }}</td></tr>
    </table>
</body>
</html>
