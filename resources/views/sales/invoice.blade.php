<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $sale->invoice_no }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        .header { margin-bottom: 14px; }
        .title { font-size: 24px; font-weight: bold; margin-bottom: 2px; }
        .top { width: 100%; margin-bottom: 8px; }
        .top td { border: none; padding: 0; vertical-align: top; }
        .brand { color: #374151; }
        .logo-box { width: 145px; }
        .logo-wrap { margin-left: -48px; margin-top: -6px; }
        .logo { width: 175px; max-height: 125px; object-fit: contain; display: block; }
        .heading-wrap { margin-left: -40px; }
        .payment-badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; }
        .paid { background: #dcfce7; color: #166534; }
        .unpaid { background: #fee2e2; color: #991b1b; }
        .meta { margin-bottom: 12px; line-height: 1.45; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
        .right { text-align: right; }
        .summary { margin-top: 16px; width: 40%; margin-left: auto; }
    </style>
</head>
<body>
    <div class="header">
        <table class="top">
            <tr>
                <td class="logo-box">
                    @if(!empty($logoPath))
                        <div class="logo-wrap">
                            <img src="{{ $logoPath }}" class="logo" alt="Logo">
                        </div>
                    @endif
                </td>
                <td>
                    <div class="heading-wrap">
                        <div class="title">INVOICE</div>
                        <div class="brand">Kasir IT Service & Maintenance i-TechSol</div>
                    </div>
                </td>
                <td class="right" style="width: 90px;">
                    <span class="payment-badge {{ $paymentLabel === 'PAID' ? 'paid' : 'unpaid' }}">{{ $paymentLabel }}</span>
                </td>
            </tr>
        </table>
    </div>

    <div class="meta">
        <div><strong>No Invoice:</strong> {{ $sale->invoice_no }}</div>
        <div><strong>Tanggal:</strong> {{ $sale->sale_date }}</div>
        <div><strong>Pelanggan:</strong> {{ $sale->customer?->name ?? 'Umum / Walk-in' }}</div>
        <div><strong>Kasir:</strong> {{ $sale->cashier?->name ?? '-' }}</div>
        <div><strong>Metode Pembayaran:</strong> {{ $paymentMethodLabel ?? strtoupper($sale->payment_method) }}</div>
        <div><strong>Status Pembayaran:</strong> {{ $paymentLabel }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th class="right">Qty</th>
                <th class="right">Harga</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
                <tr>
                    <td>{{ $item->item_name }}</td>
                    <td class="right">{{ $item->qty }}</td>
                    <td class="right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($item->line_total, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary">
        <tr><td>Subtotal</td><td class="right">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</td></tr>
        <tr><td>Diskon</td><td class="right">Rp {{ number_format($sale->discount, 0, ',', '.') }}</td></tr>
        <tr><td><strong>Total</strong></td><td class="right"><strong>Rp {{ number_format($sale->total, 0, ',', '.') }}</strong></td></tr>
        <tr><td>Bayar</td><td class="right">Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</td></tr>
        <tr><td>Kembalian</td><td class="right">Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</td></tr>
    </table>
</body>
</html>
