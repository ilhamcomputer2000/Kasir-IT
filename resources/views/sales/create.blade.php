<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Transaksi Penjualan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('sales.store') }}" class="bg-white border rounded-lg p-6 space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm mb-1">Tanggal</label>
                        <input type="date" name="sale_date" value="{{ old('sale_date', now()->toDateString()) }}" class="w-full border rounded-md px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-sm mb-1">Pelanggan</label>
                        <select name="customer_id" class="w-full border rounded-md px-3 py-2">
                            <option value="">Umum / Walk-in</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm mb-1">Metode Bayar</label>
                        <select name="payment_method" class="w-full border rounded-md px-3 py-2">
                            <option value="cash">Cash</option>
                            <option value="transfer">Transfer</option>
                            <option value="qris">QRIS</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm">Item Layanan</label>
                    <div id="items-wrapper" class="space-y-2">
                        <div class="grid grid-cols-1 md:grid-cols-6 gap-2 item-row">
                            <div class="md:col-span-4">
                                <select name="items[0][service_item_id]" class="w-full border rounded-md px-3 py-2" required>
                                    <option value="">Pilih Layanan</option>
                                    @foreach($serviceItems as $item)
                                        <option value="{{ $item->id }}">{{ $item->code }} - {{ $item->name }} (Rp {{ number_format($item->price,0,',','.') }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <input type="number" name="items[0][qty]" min="1" value="1" class="w-full border rounded-md px-3 py-2" required>
                            </div>
                            <div class="flex items-center">
                                <button type="button" class="remove-row w-full px-3 py-2 bg-red-100 text-red-700 rounded-md md:w-auto">Hapus</button>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="add-row" class="px-3 py-2 bg-gray-100 rounded-md text-sm">+ Tambah Item</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm mb-1">Diskon</label>
                        <input type="number" step="0.01" min="0" name="discount" value="0" class="w-full border rounded-md px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm mb-1">Bayar</label>
                        <input type="number" step="0.01" min="0" name="paid_amount" value="0" class="w-full border rounded-md px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm mb-1">Status</label>
                        <select name="status" class="w-full border rounded-md px-3 py-2">
                            <option value="paid">Paid</option>
                            <option value="draft">Draft</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm mb-1">Catatan</label>
                    <textarea name="notes" rows="2" class="w-full border rounded-md px-3 py-2"></textarea>
                </div>

                <div class="flex flex-col gap-2 sm:flex-row">
                    <button class="w-full px-4 py-2 bg-indigo-600 text-white rounded-md sm:w-auto">Simpan Transaksi</button>
                    <a href="{{ route('sales.index') }}" class="w-full px-4 py-2 bg-gray-200 rounded-md text-center sm:w-auto">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const wrapper = document.getElementById('items-wrapper');
            const addRowButton = document.getElementById('add-row');
            let index = 1;

            addRowButton.addEventListener('click', () => {
                const row = document.querySelector('.item-row').cloneNode(true);
                row.querySelectorAll('select, input').forEach((el) => {
                    if (el.name.includes('[service_item_id]')) {
                        el.name = `items[${index}][service_item_id]`;
                        el.value = '';
                    } else if (el.name.includes('[qty]')) {
                        el.name = `items[${index}][qty]`;
                        el.value = 1;
                    }
                });
                wrapper.appendChild(row);
                index++;
            });

            wrapper.addEventListener('click', (e) => {
                if (!e.target.classList.contains('remove-row')) return;
                if (wrapper.querySelectorAll('.item-row').length === 1) return;
                e.target.closest('.item-row').remove();
            });
        })();
    </script>
</x-app-layout>
