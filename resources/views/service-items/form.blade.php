<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm mb-1">Kode</label>
        <input type="text" name="code" value="{{ old('code', $serviceItem->code ?? '') }}" class="w-full border rounded-md px-3 py-2" required>
        @error('code') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm mb-1">Nama Layanan</label>
        <input type="text" name="name" value="{{ old('name', $serviceItem->name ?? '') }}" class="w-full border rounded-md px-3 py-2" required>
    </div>
    <div>
        <label class="block text-sm mb-1">Kategori</label>
        <select name="category" class="w-full border rounded-md px-3 py-2" required>
            @php($category = old('category', $serviceItem->category ?? 'service'))
            <option value="service" @selected($category === 'service')>Service</option>
            <option value="maintenance" @selected($category === 'maintenance')>Maintenance</option>
            <option value="other" @selected($category === 'other')>Lainnya</option>
        </select>
    </div>
    <div>
        <label class="block text-sm mb-1">Harga</label>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $serviceItem->price ?? 0) }}" class="w-full border rounded-md px-3 py-2" required>
    </div>
</div>
<div>
    <label class="block text-sm mb-1">Deskripsi</label>
    <textarea name="description" rows="3" class="w-full border rounded-md px-3 py-2">{{ old('description', $serviceItem->description ?? '') }}</textarea>
</div>
<label class="inline-flex items-center gap-2">
    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $serviceItem->is_active ?? true) ? 'checked' : '' }}>
    <span class="text-sm">Aktif</span>
</label>
