<div>
    <label class="block text-sm mb-1">Nama</label>
    <input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}" class="w-full border rounded-md px-3 py-2" required>
    @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
</div>
<div>
    <label class="block text-sm mb-1">Telepon</label>
    <input type="text" name="phone" value="{{ old('phone', $customer->phone ?? '') }}" class="w-full border rounded-md px-3 py-2">
</div>
<div>
    <label class="block text-sm mb-1">Email</label>
    <input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}" class="w-full border rounded-md px-3 py-2">
</div>
<div>
    <label class="block text-sm mb-1">Alamat</label>
    <textarea name="address" rows="3" class="w-full border rounded-md px-3 py-2">{{ old('address', $customer->address ?? '') }}</textarea>
</div>
<label class="inline-flex items-center gap-2">
    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $customer->is_active ?? true) ? 'checked' : '' }}>
    <span class="text-sm">Aktif</span>
</label>
