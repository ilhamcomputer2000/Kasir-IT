<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Transaksi Penjualan</h2>
            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" class="flex items-center gap-2">
                    <label class="text-sm text-gray-600">Items</label>
                    <select name="per_page" onchange="this.form.submit()" class="rounded-md border border-gray-300 pl-2 pr-8 py-1 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach([10,25,50,100] as $size)
                            <option value="{{ $size }}" @selected(($perPage ?? 10) == $size)>{{ $size }}</option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('sales.create') }}" class="w-full px-3 py-2 bg-indigo-600 text-white rounded-md text-sm text-center sm:w-auto">Transaksi Baru</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
            @endif
            <div class="space-y-3 md:hidden">
                @forelse($sales as $sale)
                    <div class="bg-white border rounded-lg shadow-sm p-4 space-y-3">
                        <div class="space-y-1">
                            <p class="text-xs text-gray-500">Invoice</p>
                            <p class="font-semibold text-gray-900 break-words">{{ $sale->invoice_no }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <p class="text-xs text-gray-500">Tanggal</p>
                                <p class="text-gray-800">{{ $sale->sale_date }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Status</p>
                                <p class="text-gray-800">{{ strtoupper($sale->status) }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Pelanggan</p>
                                <p class="text-gray-800 break-words">{{ $sale->customer?->name ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Kasir</p>
                                <p class="text-gray-800 break-words">{{ $sale->cashier?->name ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="pt-1 border-t border-gray-100">
                            <p class="text-xs text-gray-500">Total</p>
                            <p class="font-semibold text-gray-900">Rp {{ number_format($sale->total, 0, ',', '.') }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 pt-1">
                            <a href="{{ route('sales.show', $sale) }}"
                               class="inline-flex items-center justify-center p-2 rounded-md bg-indigo-50 text-indigo-600 hover:bg-indigo-100"
                               title="Detail">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7S3.732 16.057 2.458 12z" />
                                </svg>
                            </a>
                            <a href="{{ route('sales.invoice', $sale) }}" target="_blank"
                               class="inline-flex items-center justify-center p-2 rounded-md bg-emerald-50 text-emerald-600 hover:bg-emerald-100"
                               title="Invoice PDF">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11V7m0 4l-3-3m3 3l3-3M4 17h16" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            </a>
                            @if(!empty($sale->customer?->phone))
                                <form method="POST" action="{{ route('sales.send-whatsapp', $sale) }}">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center justify-center p-2 rounded-md bg-green-50 text-green-600 hover:bg-green-100"
                                            title="Kirim WA Cepat">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M20.52 3.48A11.86 11.86 0 0012.05 0C5.52 0 .2 5.3.2 11.83c0 2.08.54 4.12 1.57 5.92L0 24l6.43-1.68a11.8 11.8 0 005.62 1.43h.01c6.53 0 11.85-5.31 11.85-11.84 0-3.16-1.23-6.13-3.39-8.43zM12.06 21.7h-.01a9.85 9.85 0 01-5.02-1.37l-.36-.21-3.82 1 1.02-3.72-.23-.38a9.8 9.8 0 01-1.5-5.2c0-5.44 4.43-9.87 9.88-9.87 2.64 0 5.12 1.03 6.98 2.89a9.8 9.8 0 012.89 6.98c0 5.45-4.43 9.88-9.83 9.88zm5.41-7.39c-.3-.15-1.8-.89-2.08-.99-.28-.1-.48-.15-.69.15-.2.3-.79.99-.97 1.19-.18.2-.36.23-.66.08-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.79-1.68-2.09-.18-.3-.02-.46.14-.61.14-.14.3-.36.45-.53.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.69-1.66-.94-2.28-.25-.59-.5-.51-.69-.52h-.58c-.2 0-.53.08-.81.38-.28.3-1.06 1.03-1.06 2.51s1.09 2.91 1.24 3.11c.15.2 2.14 3.28 5.19 4.59.73.31 1.29.49 1.74.62.73.23 1.4.2 1.93.12.59-.09 1.8-.74 2.05-1.46.25-.72.25-1.34.18-1.47-.08-.13-.28-.2-.58-.35z"/>
                                        </svg>
                                    </button>
                                </form>
                            @endif
                            @if($sale->status === 'draft')
                                <form method="POST" action="{{ route('sales.mark-paid', $sale) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="paid_amount" value="{{ $sale->total }}">
                                    <button type="submit"
                                            class="inline-flex items-center justify-center p-2 rounded-md bg-blue-50 text-blue-600 hover:bg-blue-100"
                                            title="Set PAID">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                </form>
                            @endif
                            @if($sale->status !== 'cancelled')
                                <form method="POST" action="{{ route('sales.cancel', $sale) }}" onsubmit="return confirm('Yakin ingin cancel invoice ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="inline-flex items-center justify-center p-2 rounded-md bg-amber-50 text-amber-600 hover:bg-amber-100"
                                            title="Cancel Invoice">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </form>
                            @endif
                            @if(auth()->user()->hasAnyRole(['super_user', 'super_admin']))
                                <form method="POST" action="{{ route('sales.destroy', $sale) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center justify-center p-2 rounded-md bg-rose-50 text-rose-600 hover:bg-rose-100"
                                            title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7L5 7M10 11v6M14 11v6M9 7l1-2h4l1 2M6 7l1 13h10l1-13" />
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="bg-white border rounded-lg shadow-sm p-4 text-center text-gray-500">Belum ada transaksi.</div>
                @endforelse
            </div>

            <div class="hidden md:block bg-white border rounded-lg shadow-sm overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-3 text-left">Invoice</th>
                            <th class="p-3 text-left">Tanggal</th>
                            <th class="p-3 text-left">Pelanggan</th>
                            <th class="p-3 text-left">Kasir</th>
                            <th class="p-3 text-left">Total</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                            <tr class="border-t">
                                <td class="p-3">{{ $sale->invoice_no }}</td>
                                <td class="p-3">{{ $sale->sale_date }}</td>
                                <td class="p-3">{{ $sale->customer?->name ?? '-' }}</td>
                                <td class="p-3">{{ $sale->cashier?->name ?? '-' }}</td>
                                <td class="p-3">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                                <td class="p-3">{{ strtoupper($sale->status) }}</td>
                                <td class="p-3 align-top">
                                    <div class="flex items-center gap-2 flex-nowrap whitespace-nowrap">
                                    <a href="{{ route('sales.show', $sale) }}"
                                       class="inline-flex items-center justify-center p-2 rounded-md bg-indigo-50 text-indigo-600 hover:bg-indigo-100"
                                       title="Detail">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7S3.732 16.057 2.458 12z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('sales.invoice', $sale) }}" target="_blank"
                                       class="inline-flex items-center justify-center p-2 rounded-md bg-emerald-50 text-emerald-600 hover:bg-emerald-100"
                                       title="Invoice PDF">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 11V7m0 4l-3-3m3 3l3-3M4 17h16" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                    </a>
                                    @if(!empty($sale->customer?->phone))
                                        <form method="POST" action="{{ route('sales.send-whatsapp', $sale) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center p-2 rounded-md bg-green-50 text-green-600 hover:bg-green-100"
                                                    title="Kirim WA Cepat">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M20.52 3.48A11.86 11.86 0 0012.05 0C5.52 0 .2 5.3.2 11.83c0 2.08.54 4.12 1.57 5.92L0 24l6.43-1.68a11.8 11.8 0 005.62 1.43h.01c6.53 0 11.85-5.31 11.85-11.84 0-3.16-1.23-6.13-3.39-8.43zM12.06 21.7h-.01a9.85 9.85 0 01-5.02-1.37l-.36-.21-3.82 1 1.02-3.72-.23-.38a9.8 9.8 0 01-1.5-5.2c0-5.44 4.43-9.87 9.88-9.87 2.64 0 5.12 1.03 6.98 2.89a9.8 9.8 0 012.89 6.98c0 5.45-4.43 9.88-9.83 9.88zm5.41-7.39c-.3-.15-1.8-.89-2.08-.99-.28-.1-.48-.15-.69.15-.2.3-.79.99-.97 1.19-.18.2-.36.23-.66.08-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.79-1.68-2.09-.18-.3-.02-.46.14-.61.14-.14.3-.36.45-.53.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.69-1.66-.94-2.28-.25-.59-.5-.51-.69-.52h-.58c-.2 0-.53.08-.81.38-.28.3-1.06 1.03-1.06 2.51s1.09 2.91 1.24 3.11c.15.2 2.14 3.28 5.19 4.59.73.31 1.29.49 1.74.62.73.23 1.4.2 1.93.12.59-.09 1.8-.74 2.05-1.46.25-.72.25-1.34.18-1.47-.08-.13-.28-.2-.58-.35z"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                    @if($sale->status === 'draft')
                                        <form method="POST" action="{{ route('sales.mark-paid', $sale) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="paid_amount" value="{{ $sale->total }}">
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center p-2 rounded-md bg-blue-50 text-blue-600 hover:bg-blue-100"
                                                    title="Set PAID">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                    @if($sale->status !== 'cancelled')
                                        <form method="POST" action="{{ route('sales.cancel', $sale) }}" onsubmit="return confirm('Yakin ingin cancel invoice ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center p-2 rounded-md bg-amber-50 text-amber-600 hover:bg-amber-100"
                                                    title="Cancel Invoice">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                    @if(auth()->user()->hasAnyRole(['super_user', 'super_admin']))
                                    <form method="POST" action="{{ route('sales.destroy', $sale) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center justify-center p-2 rounded-md bg-rose-50 text-rose-600 hover:bg-rose-100"
                                                title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7L5 7M10 11v6M14 11v6M9 7l1-2h4l1 2M6 7l1 13h10l1-13" />
                                            </svg>
                                        </button>
                                    </form>
                                    @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="p-3 text-center text-gray-500">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $sales->links() }}</div>
        </div>
    </div>
</x-app-layout>
