<x-app-layout>
    <x-slot name="title">Finance</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen Keuangan') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('finance.export', request()->all()) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500">
                    Export PDF
                </a>
                @role('superadmin|pengurus')
                <a href="{{ route('finance.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                    + Catat Transaksi
                </a>
                @endrole
            </div>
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

            @php
                $cardData = [
                    ['label' => 'Total Pemasukan', 'value' => $summary['total_income'],  'color' => 'green'],
                    ['label' => 'Total Pengeluaran','value' => $summary['total_expense'], 'color' => 'red'],
                    ['label' => 'Saldo Akhir (Filter Aktif)', 'value' => $summary['balance'], 'color' => $summary['balance'] >= 0 ? 'blue' : 'red'],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                @foreach($cardData as $card)
                <div class="bg-white border rounded-lg p-4 shadow-sm">
                    <p class="text-sm text-gray-500 font-medium">{{ $card['label'] }}</p>
                    <p class="text-2xl font-bold text-{{ $card['color'] }}-600">
                        Rp {{ number_format($card['value'], 0, ',', '.') }}
                    </p>
                </div>
                @endforeach
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-4 border-b bg-gray-50 text-gray-900">
                    <form method="GET" action="{{ route('finance.index') }}" class="flex flex-wrap gap-4 items-end">
                        <div>
                            <x-input-label for="type" :value="__('Tipe Transaksi')" />
                            <select name="type" id="type" class="mt-1 block border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm w-40">
                                <option value="">Semua Tipe</option>
                                <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>Pemasukan</option>
                                <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="event_id" :value="__('Terkait Event')" />
                            <select name="event_id" id="event_id" class="mt-1 block border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm w-48">
                                <option value="">Semua Event</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                        {{ $event->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="date_from" :value="__('Dari Tanggal')" />
                            <x-text-input id="date_from" name="date_from" type="date" class="mt-1 block text-sm w-40" :value="request('date_from')" />
                        </div>
                        <div>
                            <x-input-label for="date_to" :value="__('Sampai Tanggal')" />
                            <x-text-input id="date_to" name="date_to" type="date" class="mt-1 block text-sm w-40" :value="request('date_to')" />
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm hover:bg-gray-700">Terapkan</button>
                            <a href="{{ route('finance.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm hover:bg-gray-300">Reset</a>
                        </div>
                    </form>
                </div>

                <div class="p-6">
                    @if($transactions->isEmpty())
                        <div class="text-center py-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-1">Belum ada transaksi</h3>
                            <div class="italic text-gray-500 text-sm">Data keuangan yang sesuai dengan filter tidak ditemukan.</div>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse whitespace-nowrap">
                                <thead>
                                    <tr class="bg-gray-100 border-b">
                                        <th class="p-3 text-sm font-semibold">Tanggal</th>
                                        <th class="p-3 text-sm font-semibold">Keterangan</th>
                                        <th class="p-3 text-sm font-semibold">Event</th>
                                        <th class="p-3 text-sm font-semibold text-center">Tipe</th>
                                        <th class="p-3 text-sm font-semibold text-right">Nominal</th>
                                        <th class="p-3 text-sm font-semibold">Bukti</th>
                                        @role('superadmin|pengurus')
                                        <th class="p-3 text-sm font-semibold text-center">Aksi</th>
                                        @endrole
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transactions as $transaction)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="p-3 text-sm">{{ $transaction->date->format('d M Y') }}</td>
                                            <td class="p-3 text-sm font-medium">{{ $transaction->description }}<br><span class="text-xs text-gray-400 font-normal">Oleh: {{ $transaction->recorder->name ?? '-' }}</span></td>
                                            <td class="p-3 text-sm text-gray-600">{{ $transaction->event->name ?? '-' }}</td>
                                            <td class="p-3 text-center">
                                                @if($transaction->type === 'income')
                                                    <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">+ Masuk</span>
                                                @else
                                                    <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded-full font-semibold">- Keluar</span>
                                                @endif
                                            </td>
                                            <td class="p-3 text-right text-sm font-medium {{ $transaction->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                            </td>
                                            <td class="p-3 text-sm text-center">
                                                @if($transaction->proof)
                                                    <a href="{{ Storage::url($transaction->proof) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 underline">Lihat</a>
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                            @role('superadmin|pengurus')
                                            <td class="p-3 text-center">
                                                <form method="POST" action="{{ route('finance.destroy', $transaction) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini? Tindakan ini tidak dapat dibatalkan.');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium">Hapus</button>
                                                </form>
                                            </td>
                                            @endrole
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{ $transactions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
