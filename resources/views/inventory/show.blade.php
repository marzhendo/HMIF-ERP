<x-app-layout>
    <x-slot name="title">Detail Aset</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Aset: ') }} {{ $asset->name }}
            </h2>
            <div class="flex gap-2">
                @role('superadmin|pengurus')
                    <a href="{{ route('inventory.assets.edit', $asset) }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-300">
                        Edit
                    </a>
                @endrole
                <a href="{{ route('inventory.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500">
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">[{{ $asset->code }}] {{ $asset->name }}</h3>
                        <p class="text-gray-600 mt-1">Kategori: {{ $asset->category ?? '-' }} | Jumlah: {{ $asset->quantity }} | Kondisi: {{ ucfirst(str_replace('_', ' ', $asset->condition)) }}</p>
                        @if($asset->notes)
                            <p class="text-sm text-gray-500 mt-2 bg-gray-50 p-2 rounded">Catatan: {{ $asset->notes }}</p>
                        @endif
                    </div>
                    <div>
                        @php
                            $statusColors = [
                                'available'   => 'bg-green-100 text-green-700',
                                'borrowed'    => 'bg-yellow-100 text-yellow-700',
                                'maintenance' => 'bg-red-100 text-red-700',
                            ];
                        @endphp
                        <span class="px-3 py-1 text-sm rounded-full font-semibold {{ $statusColors[$asset->status] }}">
                            Status: {{ ucfirst($asset->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Peminjaman Aktif -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-lg font-semibold text-gray-900 border-b pb-2 w-full">Sedang Dipinjam</h4>
                        @role('superadmin|pengurus')
                            @if($asset->isAvailable())
                                <a href="{{ route('inventory.loan.create', $asset) }}" class="ml-4 whitespace-nowrap px-3 py-1 bg-indigo-600 text-white text-xs font-medium rounded hover:bg-indigo-500">
                                    + Pinjamkan
                                </a>
                            @endif
                        @endrole
                    </div>

                    @if($asset->activeLoans->isEmpty())
                        <p class="text-sm text-gray-500 italic">Tidak ada peminjaman aktif.</p>
                    @else
                        <div class="space-y-4">
                            @foreach($asset->activeLoans as $loan)
                                <div class="bg-yellow-50 border border-yellow-200 rounded p-3 text-sm">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <p class="font-semibold text-gray-900">{{ $loan->member->name }}</p>
                                            <p class="text-gray-600 text-xs">Event: {{ $loan->event->name ?? '-' }}</p>
                                        </div>
                                        @if($loan->isOverdue())
                                            <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded-full font-semibold">
                                                Terlambat {{ $loan->due_date->diffInDays(today()) }} hari
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-gray-600 text-xs mb-3">Tgl Pinjam: {{ $loan->borrowed_at->format('d/m/Y') }} | Jatuh Tempo: <span class="font-medium {{ $loan->isOverdue() ? 'text-red-600' : '' }}">{{ $loan->due_date->format('d/m/Y') }}</span></p>
                                    
                                    @role('superadmin|pengurus')
                                    <form method="POST" action="{{ route('inventory.loan.return', $loan) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" onclick="return confirm('Konfirmasi pengembalian aset ini?')" class="px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-500">
                                            Catat Pengembalian
                                        </button>
                                    </form>
                                    @endrole
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Riwayat Peminjaman -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h4 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-4">Riwayat Peminjaman</h4>
                    
                    @if($loanHistory->isEmpty())
                        <p class="text-sm text-gray-500 italic">Belum ada riwayat peminjaman yang sudah selesai.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm border-collapse">
                                <thead>
                                    <tr class="border-b text-gray-600 bg-gray-50">
                                        <th class="p-2 font-medium">Peminjam</th>
                                        <th class="p-2 font-medium">Event</th>
                                        <th class="p-2 font-medium">Dipinjam</th>
                                        <th class="p-2 font-medium">Dikembalikan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($loanHistory as $history)
                                        <tr class="border-b">
                                            <td class="p-2">{{ $history->member->name }}</td>
                                            <td class="p-2">{{ $history->event->name ?? '-' }}</td>
                                            <td class="p-2">{{ $history->borrowed_at->format('d/m/y') }}</td>
                                            <td class="p-2 text-green-600">{{ $history->returned_at->format('d/m/y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
