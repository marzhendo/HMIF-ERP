<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <x-input-label for="nim" value="NIM" />
        <x-text-input id="nim" name="nim" type="text" class="mt-1 block w-full" :value="old('nim', $member->nim ?? '')" required autofocus />
        <x-input-error class="mt-2" :messages="$errors->get('nim')" />
    </div>

    <div>
        <x-input-label for="name" value="Nama" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $member->name ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>

    <div>
        <x-input-label for="angkatan" value="Angkatan" />
        <x-text-input id="angkatan" name="angkatan" type="text" class="mt-1 block w-full" :value="old('angkatan', $member->angkatan ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('angkatan')" />
    </div>

    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="aktif" {{ old('status', $member->status ?? '') === 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="alumni" {{ old('status', $member->status ?? '') === 'alumni' ? 'selected' : '' }}>Alumni</option>
            <option value="non-aktif" {{ old('status', $member->status ?? '') === 'non-aktif' ? 'selected' : '' }}>Non-Aktif</option>
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('status')" />
    </div>

    <div>
        <x-input-label for="division" value="Divisi" />
        <x-text-input id="division" name="division" type="text" class="mt-1 block w-full" :value="old('division', $member->division ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('division')" />
    </div>

    <div>
        <x-input-label for="position" value="Jabatan" />
        <x-text-input id="position" name="position" type="text" class="mt-1 block w-full" :value="old('position', $member->position ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('position')" />
    </div>

    <div>
        <x-input-label for="phone" value="No. Telepon" />
        <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $member->phone ?? '')" />
        <x-input-error class="mt-2" :messages="$errors->get('phone')" />
    </div>

    <div>
        <x-input-label for="photo" value="Foto" />
        <input id="photo" name="photo" type="file" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100" />
        <x-input-error class="mt-2" :messages="$errors->get('photo')" />
        @if(isset($member) && $member->photo)
            <div class="mt-2">
                <img src="{{ Storage::url($member->photo) }}" alt="Photo" class="h-20 w-20 object-cover rounded shadow">
            </div>
        @endif
    </div>
</div>

<div class="flex items-center justify-end mt-6">
    <a href="{{ route('members.index') }}" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-4">
        Batal
    </a>
    <x-primary-button>
        {{ isset($member) ? 'Update Anggota' : 'Simpan Anggota' }}
    </x-primary-button>
</div>
