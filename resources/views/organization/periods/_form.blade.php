<div class="mb-4">
    <x-input-label for="name" :value="__('Nama')" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $period->name ?? '')" required autofocus placeholder="Kepengurusan 2024/2025" />
    <x-input-error class="mt-2" :messages="$errors->get('name')" />
</div>

<div class="mb-4">
    <x-input-label for="year_start" :value="__('Tahun Mulai')" />
    <x-text-input id="year_start" name="year_start" type="number" class="mt-1 block w-full" :value="old('year_start', $period->year_start ?? date('Y'))" required placeholder="2024" />
    <x-input-error class="mt-2" :messages="$errors->get('year_start')" />
</div>

<div class="mb-4">
    <x-input-label for="year_end" :value="__('Tahun Selesai')" />
    <x-text-input id="year_end" name="year_end" type="number" class="mt-1 block w-full" :value="old('year_end', $period->year_end ?? date('Y')+1)" required placeholder="2025" />
    <x-input-error class="mt-2" :messages="$errors->get('year_end')" />
</div>

<div class="flex items-center gap-4 mt-6">
    <x-primary-button>{{ __('Simpan') }}</x-primary-button>
    <a href="{{ route('organization.periods.index') }}" class="text-gray-600 hover:text-gray-900 text-sm">Batal</a>
</div>
