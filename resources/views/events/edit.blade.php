<x-app-layout>
    <x-slot name="title">Edit Event</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-4">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Edit Program Kerja: {{ $event->name }}
                </h2>
                <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-bold border">
                    Status saat ini: {{ ucfirst($event->status) }}
                </span>
            </div>
            <a href="{{ route('events.show', $event) }}" class="text-gray-600 hover:text-gray-900 underline text-sm">Kembali ke detail</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 bg-blue-50 text-blue-800 p-3 rounded text-sm">
                        <p class="font-semibold">Perhatian:</p>
                        <p>Status event hanya dapat diubah melalui tombol transisi di halaman detail event.</p>
                    </div>

                    <form method="POST" action="{{ route('events.update', $event) }}">
                        @csrf
                        @method('PUT')
                        @include('events._form', ['event' => $event])
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
