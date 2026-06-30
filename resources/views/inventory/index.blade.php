<x-app-layout>
    <x-slot name="title">Inventory</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Inventaris & Aset') }}
            </h2>
            @role('superadmin|pengurus')
            <a href="{{ route('inventory.assets.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                + Tambah Aset
            </a>
            @endrole
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-4 border-b bg-gray-50 text-gray-900">
                    <form method="GET" action="{{ route('inventory.index') }}" class="flex flex-wrap gap-4 items-end">
                        <div>
                            <x-input-label for="search" :value="__('Cari')" />
                            <x-text-input id="search" name="search" type="text" class="mt-1 block text-sm w-48" :value="request('search')" placeholder="Kode / Nama Aset" />
                        </div>
                        <div>
                            <x-input-label for="status" :value="__('Filter Status')" />
                            <select name="status" id="status" class="mt-1 block border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm w-40">
                                <option value="">Semua Status</option>
                                <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                                <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                                <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Perbaikan</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="category" :value="__('Filter Kategori')" />
                            <x-text-input id="category" name="category" type="text" class="mt-1 block text-sm w-40" :value="request('category')" placeholder="Kategori" />
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm hover:bg-gray-700">Terapkan</button>
                            <a href="{{ route('inventory.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm hover:bg-gray-300">Reset</a>
                        </div>
                    </form>
                </div>

                <div class="p-6">
                    @if($assets->isEmpty())
                        <div class="text-center py-8">
                            <div class="italic text-gray-500 text-sm">Tidak ada aset yang ditemukan.</div>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse whitespace-nowrap">
                                <thead>
                                    <tr class="bg-gray-100 border-b">
                                        <th class="p-3 text-sm font-semibold">Kode</th>
                                        <th class="p-3 text-sm font-semibold">Nama Aset</th>
                                        <th class="p-3 text-sm font-semibold">Kategori</th>
                                        <th class="p-3 text-sm font-semibold text-center">Kondisi</th>
                                        <th class="p-3 text-sm font-semibold text-center">Status</th>
                                        <th class="p-3 text-sm font-semibold text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $statusColors = [
                                            'available'   => 'bg-green-100 text-green-700',
                                            'borrowed'    => 'bg-yellow-100 text-yellow-700',
                                            'maintenance' => 'bg-red-100 text-red-700',
                                        ];
                                    @endphp
                                    @foreach($assets as $asset)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="p-3 text-sm font-medium">{{ $asset->code }}</td>
                                            <td class="p-3 text-sm">
                                                {{ $asset->name }} 
                                                @if($asset->quantity > 1)
                                                <span class="text-xs text-gray-500">(x{{ $asset->quantity }})</span>
                                                @endif
                                            </td>
                                            <td class="p-3 text-sm text-gray-600">{{ $asset->category ?? '-' }}</td>
                                            <td class="p-3 text-center text-sm capitalize">{{ str_replace('_', ' ', $asset->condition) }}</td>
                                            <td class="p-3 text-center">
                                                <span class="text-xs {{ $statusColors[$asset->status] }} px-2 py-0.5 rounded-full font-semibold">
                                                    {{ ucfirst($asset->status) }}
                                                    @if($asset->status === 'borrowed' && $asset->active_loans_count > 0)
                                                        ({{ $asset->active_loans_count }})
                                                    @endif
                                                </span>
                                            </td>
                                            <td class="p-3 text-center">
                                                <a href="{{ route('inventory.show', $asset) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Detail</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{ $assets->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
