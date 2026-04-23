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
    <h1>Daily Closing</h1>
    <div class="muted">{{ \Illuminate\Support\Carbon::parse($date)->format('M d, Y') }}</div>
    <table>
        <tr><td>Sales</td><td class="right">{{ $summary['sales_count'] }}</td></tr>
        <tr><td>Items</td><td class="right">{{ $summary['items_count'] }}</td></tr>
        <tr><td>Subtotal</td><td class="right">${{ number_format($summary['subtotal'], 2) }}</td></tr>
        <tr><td>Tax</td><td class="right">${{ number_format($summary['tax'], 2) }}</td></tr>
        <tr><td>Store Cut</td><td class="right">${{ number_format($summary['store_cut'], 2) }}</td></tr>
        <tr><td>Payouts</td><td class="right">${{ number_format($summary['payouts'], 2) }}</td></tr>
        <tr><td>Total</td><td class="right">${{ number_format($summary['total'], 2) }}</td></tr>
    </table>
    <table>
        <thead>
            <tr><th>Receipt</th><th>Method</th><th class="right">Amount</th></tr>
        </thead>
        <tbody>
            @foreach ($sales as $sale)
                <tr>
                    <td>{{ $sale->receipt_number }}</td>
                    <td>{{ ucfirst($sale->payment_method) }}</td>
                    <td class="right">${{ number_format($sale->total_amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
