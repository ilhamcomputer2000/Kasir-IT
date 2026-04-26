<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight break-words">Detail Transaksi {{ $sale->invoice_no }}</h2>
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3">
                @if(session('error'))
                    <span class="text-sm text-red-600 sm:col-span-2 lg:col-span-3">{{ session('error') }}</span>
                @endif
                @if($sale->status === 'draft')
                    <form method="POST" action="{{ route('sales.mark-paid', $sale) }}" class="flex flex-col gap-2 sm:flex-row sm:items-center sm:col-span-2 lg:col-span-3">
                        @csrf
                        @method('PATCH')
                        <input type="number" name="paid_amount" min="{{ (float) $sale->total }}" step="0.01" placeholder="Nominal bayar"
                               class="w-full border rounded-md px-3 py-2 text-sm sm:w-56">
                        <button type="submit" class="w-full px-3 py-2 bg-indigo-600 text-white rounded-md text-sm sm:w-auto">Ubah ke PAID</button>
                    </form>
                @endif
                @if($sale->status !== 'cancelled')
                    <form method="POST" action="{{ route('sales.cancel', $sale) }}" onsubmit="return confirm('Yakin ingin cancel invoice ini?')" class="w-full">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full px-3 py-2 bg-amber-600 text-white rounded-md text-sm">Cancel Invoice</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('sales.send-email', $sale) }}" class="w-full">
                    @csrf
                    <button type="submit" class="w-full px-3 py-2 bg-sky-600 text-white rounded-md text-sm">Kirim via Email</button>
                </form>
                <form method="POST" action="{{ route('sales.send-whatsapp', $sale) }}" class="w-full">
                    @csrf
                    <button type="submit" class="w-full px-3 py-2 bg-green-600 text-white rounded-md text-sm">Kirim WA Cepat</button>
                </form>
                <a href="{{ route('sales.invoice', $sale) }}" target="_blank" class="w-full px-3 py-2 bg-emerald-600 text-white rounded-md text-sm text-center">Cetak Invoice PDF</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <div class="p-3 rounded bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
            @endif
            <div class="bg-white border rounded-lg p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                <p class="break-words"><span class="font-semibold">Tanggal:</span> {{ $sale->sale_date }}</p>
                <p class="break-words"><span class="font-semibold">Pelanggan:</span> {{ $sale->customer?->name ?? '-' }}</p>
                <p class="break-words"><span class="font-semibold">Kasir:</span> {{ $sale->cashier?->name ?? '-' }}</p>
                <p class="break-words"><span class="font-semibold">Pembayaran:</span> {{ strtoupper($sale->payment_method) }}</p>
                <p class="break-words"><span class="font-semibold">Status:</span> {{ strtoupper($sale->status) }}</p>
            </div>

            <div class="bg-white border rounded-lg md:hidden">
                <div class="p-4 space-y-3">
                    @foreach($sale->items as $item)
                        <div class="rounded-lg border border-gray-200 p-3 space-y-1">
                            <p class="font-semibold text-gray-900 break-words">{{ $item->item_name }}</p>
                            <p class="text-sm text-gray-600">Qty: {{ $item->qty }}</p>
                            <p class="text-sm text-gray-600">Harga: Rp {{ number_format($item->unit_price,0,',','.') }}</p>
                            <p class="text-sm font-semibold text-gray-900">Total: Rp {{ number_format($item->line_total,0,',','.') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="hidden md:block bg-white border rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-3 text-left">Item</th>
                            <th class="p-3 text-left">Qty</th>
                            <th class="p-3 text-left">Harga</th>
                            <th class="p-3 text-left">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->items as $item)
                            <tr class="border-t">
                                <td class="p-3">{{ $item->item_name }}</td>
                                <td class="p-3">{{ $item->qty }}</td>
                                <td class="p-3">Rp {{ number_format($item->unit_price,0,',','.') }}</td>
                                <td class="p-3">Rp {{ number_format($item->line_total,0,',','.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-white border rounded-lg p-4 sm:p-5 text-sm space-y-2">
                <p class="flex items-center justify-between gap-3"><span class="font-semibold text-gray-600">Subtotal</span><span class="font-medium text-gray-900">Rp {{ number_format($sale->subtotal,0,',','.') }}</span></p>
                <p class="flex items-center justify-between gap-3"><span class="font-semibold text-gray-600">Diskon</span><span class="font-medium text-gray-900">Rp {{ number_format($sale->discount,0,',','.') }}</span></p>
                <p class="flex items-center justify-between gap-3 border-t border-gray-100 pt-2"><span class="font-semibold text-gray-800">Total</span><span class="font-bold text-gray-900">Rp {{ number_format($sale->total,0,',','.') }}</span></p>
                <p class="flex items-center justify-between gap-3"><span class="font-semibold text-gray-600">Bayar</span><span class="font-medium text-gray-900">Rp {{ number_format($sale->paid_amount,0,',','.') }}</span></p>
                <p class="flex items-center justify-between gap-3"><span class="font-semibold text-gray-600">Kembalian</span><span class="font-medium text-gray-900">Rp {{ number_format($sale->change_amount,0,',','.') }}</span></p>
            </div>
        </div>
    </div>
</x-app-layout>
