<x-app-layout>
    <x-slot name="title">Organization</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Struktur Organisasi') }}
            </h2>
            @role('superadmin|pengurus')
            <a href="{{ route('organization.periods.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                Kelola Periode
            </a>
            @endrole
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('success'))
                        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(!$activePeriod)
                        <div class="text-center py-10">
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada kepengurusan aktif</h3>
                            <p class="text-gray-500 mb-4">Silakan atur periode kepengurusan terlebih dahulu.</p>
                            @role('superadmin|pengurus')
                            <a href="{{ route('organization.periods.index') }}" class="text-indigo-600 hover:text-indigo-900 font-semibold">
                                &rarr; Kelola Periode Kepengurusan
                            </a>
                            @endrole
                        </div>
                    @else
                        <div class="mb-6 flex justify-between items-center border-b pb-4">
                            <div>
                                <h3 class="text-2xl font-bold">{{ $activePeriod->name }}</h3>
                                <p class="text-gray-600">Periode: {{ $activePeriod->year_start }} - {{ $activePeriod->year_end }}</p>
                            </div>
                            @role('superadmin|pengurus')
                            <a href="{{ route('organization.periods.divisions.create', $activePeriod) }}" class="inline-flex items-center px-3 py-1 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-500">
                                + Tambah Divisi
                            </a>
                            @endrole
                        </div>

                        @if($divisions->isEmpty())
                            <div class="text-center py-6 text-gray-500">Belum ada divisi di periode ini.</div>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach($divisions as $division)
                                    <div class="border rounded-lg shadow-sm bg-gray-50 overflow-hidden flex flex-col">
                                        <div class="bg-gray-200 px-4 py-3 flex justify-between items-center border-b">
                                            <h4 class="font-bold text-gray-800">{{ $division->name }}</h4>
                                            @role('superadmin|pengurus')
                                            <div class="flex gap-2">
                                                <a href="{{ route('organization.divisions.edit', $division) }}" class="text-yellow-600 hover:text-yellow-800 text-sm">Edit</a>
                                                <form action="{{ route('organization.divisions.destroy', $division) }}" method="POST" onsubmit="return confirm('Hapus divisi ini?');" class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Hapus</button>
                                                </form>
                                            </div>
                                            @endrole
                                        </div>
                                        <div class="p-4 flex-grow">
                                            @if($division->description)
                                                <p class="text-sm text-gray-600 mb-4">{{ $division->description }}</p>
                                            @endif
                                            
                                            <div class="space-y-2">
                                                @forelse($division->positions as $pos)
                                                    <div class="flex justify-between items-center text-sm py-2 border-b last:border-0 border-gray-200">
                                                        <div>
                                                            <span class="font-medium text-gray-700 block">{{ $pos->title }}</span>
                                                            <span class="text-gray-500">{{ $pos->member->name }}</span>
                                                        </div>
                                                        @role('superadmin|pengurus')
                                                        <div class="flex gap-2 opacity-50 hover:opacity-100 transition-opacity">
                                                            <a href="{{ route('organization.positions.edit', $pos) }}" class="text-blue-600 hover:underline">Edit</a>
                                                            <form action="{{ route('organization.positions.destroy', $pos) }}" method="POST" onsubmit="return confirm('Hapus jabatan ini?');" class="inline">
                                                                @csrf @method('DELETE')
                                                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                                            </form>
                                                        </div>
                                                        @endrole
                                                    </div>
                                                @empty
                                                    <p class="text-sm text-gray-400 italic">Belum ada jabatan</p>
                                                @endforelse
                                            </div>
                                        </div>
                                        @role('superadmin|pengurus')
                                        <div class="bg-white border-t p-3 text-center">
                                            <a href="{{ route('organization.divisions.positions.create', $division) }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                                                + Tambah Jabatan
                                            </a>
                                        </div>
                                        @endrole
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
