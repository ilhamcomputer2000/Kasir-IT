<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Penjualan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <form method="GET" class="bg-white border rounded-lg p-4 grid grid-cols-1 md:grid-cols-5 gap-3">
                <div>
                    <label class="block text-sm mb-1">Dari</label>
                    <input type="date" name="from" value="{{ $from }}" class="w-full border rounded-md px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm mb-1">Sampai</label>
                    <input type="date" name="to" value="{{ $to }}" class="w-full border rounded-md px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm mb-1 font-medium text-slate-600">Items per page</label>
                    <select name="per_page" class="w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach([10,25,50,100] as $size)
                            <option value="{{ $size }}" @selected(($perPage ?? 20) == $size)>{{ $size }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button class="w-full px-4 py-2 bg-indigo-600 text-white rounded-md md:w-auto">Filter</button>
                </div>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div class="bg-white border rounded-lg p-4"><p class="text-xs text-gray-500">Jumlah Transaksi</p><p class="font-semibold">{{ $summary['total_transactions'] }}</p></div>
                <div class="bg-white border rounded-lg p-4"><p class="text-xs text-gray-500">Gross Sales</p><p class="font-semibold">Rp {{ number_format($summary['gross_sales'],0,',','.') }}</p></div>
                <div class="bg-white border rounded-lg p-4"><p class="text-xs text-gray-500">Total Diskon</p><p class="font-semibold">Rp {{ number_format($summary['total_discount'],0,',','.') }}</p></div>
                <div class="bg-white border rounded-lg p-4"><p class="text-xs text-gray-500">Net Sales</p><p class="font-semibold">Rp {{ number_format($summary['net_sales'],0,',','.') }}</p></div>
            </div>

            <div class="bg-white border rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-3 text-left">Tanggal</th>
                            <th class="p-3 text-left">Invoice</th>
                            <th class="p-3 text-left">Pelanggan</th>
                            <th class="p-3 text-left">Kasir</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-left">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                            <tr class="border-t">
                                <td class="p-3">{{ $sale->sale_date }}</td>
                                <td class="p-3">{{ $sale->invoice_no }}</td>
                                <td class="p-3">{{ $sale->customer?->name ?? '-' }}</td>
                                <td class="p-3">{{ $sale->cashier?->name ?? '-' }}</td>
                                <td class="p-3">{{ strtoupper($sale->status) }}</td>
                                <td class="p-3">Rp {{ number_format($sale->total,0,',','.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-3 text-center text-gray-500">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>{{ $sales->links() }}</div>
        </div>
    </div>
</x-app-layout>
