<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $sale->invoice_no }}</title>
</head>
<body style="font-family: Arial, sans-serif; color: #0f172a; line-height: 1.6;">
    <p>Halo {{ $sale->customer?->name ?? 'Pelanggan' }},</p>
    <p>Terima kasih telah menggunakan layanan i-TechSol. Invoice Anda terlampir pada email ini.</p>

    <p>
        <strong>No Invoice:</strong> {{ $sale->invoice_no }}<br>
        <strong>Tanggal:</strong> {{ $sale->sale_date }}<br>
        <strong>Metode Pembayaran:</strong> {{ $paymentMethodLabel }}<br>
        <strong>Status:</strong> {{ $paymentLabel }}<br>
        <strong>Total:</strong> Rp {{ number_format((float) $sale->total, 0, ',', '.') }}
    </p>

    <p>Jika ada pertanyaan, silakan balas email ini.</p>
    <p>Salam,<br>Kasir IT Service &amp; Maintenance i-TechSol</p>
</body>
</html>
