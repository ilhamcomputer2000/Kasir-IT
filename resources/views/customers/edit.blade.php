<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Pelanggan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('customers.update', $customer) }}" class="bg-white border rounded-lg p-6 space-y-4">
                @csrf
                @method('PUT')
                @include('customers.form', ['customer' => $customer])
                <div class="flex gap-2">
                    <button class="px-4 py-2 bg-indigo-600 text-white rounded-md">Update</button>
                    <a href="{{ route('customers.index') }}" class="px-4 py-2 bg-gray-200 rounded-md">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
