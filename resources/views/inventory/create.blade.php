<x-app-layout>
    <x-slot name="title">Tambah Aset</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tambah Aset Baru') }}
            </h2>
            <a href="{{ route('inventory.index') }}" class="text-gray-600 hover:text-gray-900 underline text-sm">Kembali ke daftar</a>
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

                    <form method="POST" action="{{ route('inventory.assets.store') }}">
                        @csrf
                        @include('inventory._form', ['asset' => new \App\Models\Asset])

                        <div class="mt-6 flex items-center gap-4">
                            <x-primary-button>{{ __('Simpan Aset') }}</x-primary-button>
                            <a href="{{ route('inventory.index') }}" class="text-gray-600 hover:text-gray-900 text-sm font-medium">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
