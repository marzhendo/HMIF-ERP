<div class="mb-4">
    <x-input-label for="name" :value="__('Division Name')" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $division->name ?? '')" required autofocus placeholder="BPH, Divisi Akademik..." />
    <x-input-error class="mt-2" :messages="$errors->get('name')" />
</div>

<div class="mb-4">
    <x-input-label for="description" :value="__('Description (Optional)')" />
    <x-text-input id="description" name="description" type="text" class="mt-1 block w-full" :value="old('description', $division->description ?? '')" />
    <x-input-error class="mt-2" :messages="$errors->get('description')" />
</div>

<div class="flex items-center gap-4 mt-6">
    <x-primary-button>{{ __('Save Division') }}</x-primary-button>
    <a href="{{ route('organization.index') }}" class="text-gray-600 hover:text-gray-900 text-sm">Cancel</a>
</div>
