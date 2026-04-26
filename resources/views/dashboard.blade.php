<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Kasir IT Service & Maintenance
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-4 rounded-lg shadow-sm border">
                    <p class="text-sm text-gray-500">Role Login</p>
                    <p class="text-lg font-semibold">{{ $myRole }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm border">
                    <p class="text-sm text-gray-500">Total Penjualan</p>
                    <p class="text-lg font-semibold">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm border">
                    <p class="text-sm text-gray-500">Jumlah Transaksi</p>
                    <p class="text-lg font-semibold">{{ $totalTransactions }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm border">
                    <p class="text-sm text-gray-500">Layanan Aktif</p>
                    <p class="text-lg font-semibold">{{ $totalServiceItems }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border">
                <div class="p-6 text-gray-900 space-y-2">
                    <p class="font-semibold">Akses cepat:</p>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('sales.index') }}" class="px-3 py-2 bg-indigo-600 text-white rounded-md text-sm">Transaksi Penjualan</a>
                        @if(auth()->user()->hasAnyRole(['super_user','super_admin']))
                            <a href="{{ route('customers.index') }}" class="px-3 py-2 bg-gray-700 text-white rounded-md text-sm">Data Pelanggan</a>
                            <a href="{{ route('service-items.index') }}" class="px-3 py-2 bg-emerald-600 text-white rounded-md text-sm">Master Layanan</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
