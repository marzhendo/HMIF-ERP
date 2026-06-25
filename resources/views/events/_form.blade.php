<div class="mb-4">
    <x-input-label for="name" :value="__('Nama Event/Proker')" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $event->name ?? '')" required autofocus placeholder="Contoh: Malam Keakraban" />
    <x-input-error class="mt-2" :messages="$errors->get('name')" />
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
    <div>
        <x-input-label for="division_id" :value="__('Divisi Penyelenggara')" />
        <select id="division_id" name="division_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            <option value="">-- Pilih Divisi --</option>
            @foreach($divisions as $division)
                <option value="{{ $division->id }}" {{ old('division_id', $event->division_id ?? '') == $division->id ? 'selected' : '' }}>
                    {{ $division->name }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('division_id')" />
    </div>
    
    <div>
        <x-input-label for="pic_member_id" :value="__('Penanggung Jawab (PIC)')" />
        <select id="pic_member_id" name="pic_member_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="">-- Tidak Ada / Belum Ditentukan --</option>
            @foreach($members as $member)
                <option value="{{ $member->id }}" {{ old('pic_member_id', $event->pic_member_id ?? '') == $member->id ? 'selected' : '' }}>
                    {{ $member->name }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('pic_member_id')" />
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
    <div>
        <x-input-label for="start_date" :value="__('Tanggal Mulai')" />
        <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date', optional($event->start_date ?? null)->format('Y-m-d'))" />
        <x-input-error class="mt-2" :messages="$errors->get('start_date')" />
    </div>
    
    <div>
        <x-input-label for="end_date" :value="__('Tanggal Selesai')" />
        <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date', optional($event->end_date ?? null)->format('Y-m-d'))" />
        <x-input-error class="mt-2" :messages="$errors->get('end_date')" />
    </div>
</div>

<div class="mb-4">
    <x-input-label for="description" :value="__('Deskripsi Singkat')" />
    <textarea id="description" name="description" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Jelaskan secara singkat tujuan dan kegiatan...">{{ old('description', $event->description ?? '') }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('description')" />
</div>

<div class="flex items-center gap-4 mt-6">
    <x-primary-button>{{ __('Simpan Event') }}</x-primary-button>
    <a href="{{ route('events.index') }}" class="text-gray-600 hover:text-gray-900 text-sm font-medium">Batal</a>
</div>
