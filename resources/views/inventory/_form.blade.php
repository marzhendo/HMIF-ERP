<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <x-input-label for="code" :value="__('Kode Aset (Unik)')" />
        <x-text-input id="code" name="code" type="text" class="mt-1 block w-full" :value="old('code', $asset->code)" required placeholder="Contoh: AST-001" />
        <x-input-error class="mt-2" :messages="$errors->get('code')" />
    </div>

    <div>
        <x-input-label for="name" :value="__('Nama Aset')" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $asset->name)" required placeholder="Contoh: Proyektor Epson" />
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>

    <div>
        <x-input-label for="category" :value="__('Kategori')" />
        <x-text-input id="category" name="category" type="text" class="mt-1 block w-full" :value="old('category', $asset->category)" placeholder="Contoh: Elektronik" />
        <x-input-error class="mt-2" :messages="$errors->get('category')" />
    </div>

    <div>
        <x-input-label for="quantity" :value="__('Jumlah (Quantity)')" />
        <x-text-input id="quantity" name="quantity" type="number" min="1" class="mt-1 block w-full" :value="old('quantity', $asset->quantity ?? 1)" required />
        <x-input-error class="mt-2" :messages="$errors->get('quantity')" />
    </div>

    <div>
        <x-input-label for="condition" :value="__('Kondisi')" />
        <select id="condition" name="condition" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            <option value="baik" {{ old('condition', $asset->condition) === 'baik' ? 'selected' : '' }}>Baik</option>
            <option value="rusak_ringan" {{ old('condition', $asset->condition) === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
            <option value="rusak_berat" {{ old('condition', $asset->condition) === 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('condition')" />
    </div>

    @if($asset->exists)
    <div>
        <x-input-label for="status" :value="__('Status')" />
        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            <option value="available" {{ old('status', $asset->status) === 'available' ? 'selected' : '' }}>Available</option>
            <option value="borrowed" {{ old('status', $asset->status) === 'borrowed' ? 'selected' : '' }}>Borrowed</option>
            <option value="maintenance" {{ old('status', $asset->status) === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
        </select>
        <p class="text-xs text-gray-500 mt-1">Hanya set ke Maintenance jika diperlukan. Available/Borrowed diatur sistem.</p>
        <x-input-error class="mt-2" :messages="$errors->get('status')" />
    </div>
    @endif
</div>

<div class="mt-4">
    <x-input-label for="notes" :value="__('Catatan Tambahan (Opsional)')" />
    <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('notes', $asset->notes) }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('notes')" />
</div>
