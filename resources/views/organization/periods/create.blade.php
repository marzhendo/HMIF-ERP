<x-app-layout>
    <x-slot name="title">Periode</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tambah Periode') }}
            </h2>
            <a href="{{ route('organization.periods.index') }}" class="text-gray-600 hover:text-gray-900 underline text-sm">Kembali ke daftar</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('organization.periods.store') }}">
                        @csrf
                        @include('organization.periods._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
