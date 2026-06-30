<x-app-layout>
    <x-slot name="title">Periode</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Periode') }}
            </h2>
            <div class="flex gap-4">
                <a href="{{ route('organization.index') }}" class="text-gray-600 hover:text-gray-900 underline text-sm py-2">Kembali ke Struktur</a>
                <a href="{{ route('organization.periods.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                    Tambah Periode
                </a>
            </div>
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
                    
                    @if(session('error'))
                        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100 border-b">
                                    <th class="p-3">Nama</th>
                                    <th class="p-3">Tahun</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($periods as $period)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="p-3 font-medium">{{ $period->name }}</td>
                                        <td class="p-3">{{ $period->year_start }} - {{ $period->year_end }}</td>
                                        <td class="p-3">
                                            @if($period->is_active)
                                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Aktif</span>
                                            @else
                                                <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-semibold">Tidak Aktif</span>
                                            @endif
                                        </td>
                                        <td class="p-3 flex items-center gap-3">
                                            @if(!$period->is_active)
                                                <form action="{{ route('organization.periods.activate', $period) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="text-indigo-600 hover:text-indigo-900 text-sm font-semibold">Jadikan Aktif</button>
                                                </form>
                                            @endif
                                            <a href="{{ route('organization.periods.edit', $period) }}" class="text-yellow-600 hover:underline text-sm">Edit</a>
                                            <form action="{{ route('organization.periods.destroy', $period) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus periode ini?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-3 text-center text-gray-500">
                                            <div class="italic">Belum ada periode yang ditemukan.</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
