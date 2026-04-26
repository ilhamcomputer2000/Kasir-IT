<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Layanan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('service-items.update', $serviceItem) }}" class="bg-white border rounded-lg p-6 space-y-4">
                @csrf
                @method('PUT')
                @include('service-items.form', ['serviceItem' => $serviceItem])
                <div class="flex gap-2">
                    <button class="px-4 py-2 bg-emerald-600 text-white rounded-md">Update</button>
                    <a href="{{ route('service-items.index') }}" class="px-4 py-2 bg-gray-200 rounded-md">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
