<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Master Layanan</h2>
            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" class="flex items-center gap-2">
                    <label class="text-sm text-gray-600">Items</label>
                    <select name="per_page" onchange="this.form.submit()" class="rounded-md border border-gray-300 pl-2 pr-8 py-1 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach([10,25,50,100] as $size)
                            <option value="{{ $size }}" @selected(($perPage ?? 10) == $size)>{{ $size }}</option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('service-items.create') }}" class="w-full px-3 py-2 bg-emerald-600 text-white rounded-md text-sm text-center sm:w-auto">Tambah</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
            @endif
            <div class="bg-white border rounded-lg shadow-sm overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-3 text-left">Kode</th>
                            <th class="p-3 text-left">Nama</th>
                            <th class="p-3 text-left">Kategori</th>
                            <th class="p-3 text-left">Harga</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($serviceItems as $item)
                            <tr class="border-t">
                                <td class="p-3">{{ $item->code }}</td>
                                <td class="p-3">{{ $item->name }}</td>
                                <td class="p-3">{{ ucfirst($item->category) }}</td>
                                <td class="p-3">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="p-3">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                                <td class="p-3 flex gap-2">
                                    <a href="{{ route('service-items.edit', $item) }}" class="text-indigo-600">Edit</a>
                                    <form method="POST" action="{{ route('service-items.destroy', $item) }}" onsubmit="return confirm('Hapus layanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-3 text-center text-gray-500">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $serviceItems->links() }}</div>
        </div>
    </div>
</x-app-layout>
