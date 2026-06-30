<x-app-layout>
    <x-slot name="title">Edit Anggota</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Anggota') }}
            </h2>
            <a href="{{ route('members.index') }}" class="text-gray-600 hover:text-gray-900 underline text-sm">Kembali ke daftar</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('members.update', $member) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @include('members._form', ['member' => $member])
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
