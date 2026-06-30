<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Selamat datang, ') }} {{ auth()->user()->name }}
            </h2>
            <div class="text-sm text-gray-600 font-medium">
                @if($activePeriod)
                    {{ $activePeriod->name }}
                @else
                    <span class="text-red-500 italic">Belum ada periode aktif</span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-blue-500">
                    <div class="p-6">
                        <div class="text-sm font-medium text-gray-500 uppercase tracking-wide">Anggota Aktif</div>
                        <div class="mt-2 text-3xl font-bold text-gray-900">{{ $totalActiveMembers }}</div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-yellow-500">
                    <div class="p-6">
                        <div class="text-sm font-medium text-gray-500 uppercase tracking-wide">Proker Berjalan</div>
                        <div class="mt-2 text-3xl font-bold text-gray-900">{{ $totalRunningEvents }}</div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 {{ $cashBalance >= 0 ? 'border-green-500' : 'border-red-500' }}">
                    <div class="p-6">
                        <div class="text-sm font-medium text-gray-500 uppercase tracking-wide">Saldo Kas</div>
                        <div class="mt-2 text-2xl font-bold {{ $cashBalance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            Rp {{ number_format($cashBalance, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-gray-500">
                    <div class="p-6">
                        <div class="text-sm font-medium text-gray-500 uppercase tracking-wide">Aset Dipinjam</div>
                        <div class="mt-2 text-3xl font-bold text-gray-900">{{ $totalBorrowedAssets }}</div>
                    </div>
                </div>
            </div>

            <!-- Overdue Alert -->
            @if(isset($overdueLoans) && $overdueLoans->isNotEmpty())
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <h3 class="font-semibold text-red-700 mb-2">
                    ⚠ {{ $overdueLoans->count() }} aset belum dikembalikan (melewati jatuh tempo)
                </h3>
                @foreach($overdueLoans as $loan)
                <p class="text-sm text-red-600">
                    {{ $loan->asset->name }} — dipinjam oleh {{ $loan->member->name }},
                    jatuh tempo {{ $loan->due_date->format('d M Y') }}
                    (terlambat {{ $loan->due_date->diffInDays(today()) }} hari)
                </p>
                @endforeach
            </div>
            @endif

            <!-- 2-Column Tables -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Proker Aktif -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900">Proker Aktif</h3>
                    </div>
                    @if($activeEvents->isEmpty())
                        <div class="p-6 text-center text-gray-500 text-sm italic">
                            Tidak ada proker aktif.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm whitespace-nowrap">
                                <thead>
                                    <tr class="bg-gray-50 border-b">
                                        <th class="px-6 py-3 font-medium text-gray-600">Nama Proker</th>
                                        <th class="px-6 py-3 font-medium text-gray-600">Divisi</th>
                                        <th class="px-6 py-3 font-medium text-gray-600 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $statusColors = [
                                            'draft'     => 'bg-gray-100 text-gray-800',
                                            'approved'  => 'bg-blue-100 text-blue-800',
                                            'running'   => 'bg-yellow-100 text-yellow-800',
                                        ];
                                    @endphp
                                    @foreach($activeEvents as $event)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-6 py-4 font-medium text-gray-900">{{ $event->name }}</td>
                                            <td class="px-6 py-4 text-gray-600">{{ $event->division->name ?? '-' }}</td>
                                            <td class="px-6 py-4 text-center">
                                                <span class="px-2 py-1 text-xs rounded-full font-semibold {{ $statusColors[$event->status] ?? 'bg-gray-100' }}">
                                                    {{ ucfirst($event->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="p-4 border-t bg-gray-50 text-right">
                            <a href="{{ route('events.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">Lihat semua &rarr;</a>
                        </div>
                    @endif
                </div>

                <!-- Transaksi Terbaru -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900">Transaksi Terbaru</h3>
                    </div>
                    @if($recentTransactions->isEmpty())
                        <div class="p-6 text-center text-gray-500 text-sm italic">
                            Belum ada transaksi dicatat.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm whitespace-nowrap">
                                <thead>
                                    <tr class="bg-gray-50 border-b">
                                        <th class="px-6 py-3 font-medium text-gray-600">Tanggal</th>
                                        <th class="px-6 py-3 font-medium text-gray-600">Keterangan</th>
                                        <th class="px-6 py-3 font-medium text-gray-600 text-right">Nominal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentTransactions as $tx)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-6 py-4 text-gray-600">{{ $tx->date->format('d/m/y') }}</td>
                                            <td class="px-6 py-4 text-gray-900">{{ str($tx->description)->limit(20) }}</td>
                                            <td class="px-6 py-4 text-right font-medium {{ $tx->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $tx->type === 'income' ? '+' : '-' }}Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="p-4 border-t bg-gray-50 text-right">
                            <a href="{{ route('finance.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">Lihat semua &rarr;</a>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
