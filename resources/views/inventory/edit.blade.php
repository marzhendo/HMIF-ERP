<x-app-layout>
    <x-slot name="title">Edit Aset</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Aset: ') }} {{ $asset->code }}
            </h2>
            <a href="{{ route('inventory.show', $asset) }}" class="text-gray-600 hover:text-gray-900 underline text-sm">Kembali ke detail</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('inventory.assets.update', $asset) }}">
                        @csrf
                        @method('PATCH')
                        @include('inventory._form', ['asset' => $asset])

                        <div class="mt-6 flex items-center gap-4">
                            <x-primary-button>{{ __('Perbarui Aset') }}</x-primary-button>
                            <a href="{{ route('inventory.show', $asset) }}" class="text-gray-600 hover:text-gray-900 text-sm font-medium">Batal</a>
                        </div>
                    </form>

                    <hr class="my-6">
                    <form method="POST" action="{{ route('inventory.assets.destroy', $asset) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus aset ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium">Hapus Aset</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
