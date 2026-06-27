<div class="mb-4">
    <x-input-label for="title" :value="__('Jabatan/Posisi')" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $position->title ?? '')" required autofocus placeholder="Ketua, Wakil Ketua, Anggota..." />
    <x-input-error class="mt-2" :messages="$errors->get('title')" />
</div>

<div class="mb-4">
    <x-input-label for="member_id" :value="__('Anggota')" />
    <select id="member_id" name="member_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        <option value="">-- Pilih Anggota --</option>
        @foreach($members as $member)
            <option value="{{ $member->id }}" {{ old('member_id', $position->member_id ?? '') == $member->id ? 'selected' : '' }}>
                {{ $member->name }} ({{ $member->nim }})
            </option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('member_id')" />
</div>

<div class="flex items-center gap-4 mt-6">
    <x-primary-button>{{ __('Simpan Jabatan') }}</x-primary-button>
    <a href="{{ route('organization.index') }}" class="text-gray-600 hover:text-gray-900 text-sm">Batal</a>
</div>
