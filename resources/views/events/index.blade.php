<x-app-layout>
    <x-slot name="title">Events</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Program Kerja & Events') }}
            </h2>
            @role('superadmin|pengurus')
            <a href="{{ route('events.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                + Tambah Proker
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
                    
                    @if(session('error'))
                        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Filters -->
                    <form method="GET" action="{{ route('events.index') }}" class="mb-6 flex gap-4">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama proker..." class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        
                        <select name="status" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Semua Status</option>
                            @foreach(App\Models\Event::STATUSES as $status)
                                <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>

                        <select name="division_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Semua Divisi (Periode Aktif)</option>
                            @foreach($divisions as $division)
                                <option value="{{ $division->id }}" {{ request('division_id') == $division->id ? 'selected' : '' }}>
                                    {{ $division->name }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm hover:bg-gray-700">Filter</button>
                        <a href="{{ route('events.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm hover:bg-gray-300">Reset</a>
                    </form>

                    @php
                        $statusColors = [
                            'draft'     => 'bg-gray-100 text-gray-700',
                            'approved'  => 'bg-blue-100 text-blue-700',
                            'running'   => 'bg-yellow-100 text-yellow-700',
                            'done'      => 'bg-green-100 text-green-700',
                            'cancelled' => 'bg-red-100 text-red-700',
                        ];
                    @endphp

                    @if($events->isEmpty())
                        <div class="text-center py-10">
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada program kerja</h3>
                            <div class="italic text-gray-500">Silakan tambahkan program kerja baru untuk periode ini.</div>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-100 border-b">
                                        <th class="p-3">Nama Proker</th>
                                        <th class="p-3">Divisi</th>
                                        <th class="p-3">PIC</th>
                                        <th class="p-3">Tanggal</th>
                                        <th class="p-3">Status</th>
                                        <th class="p-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($events as $event)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="p-3 font-medium">{{ $event->name }}</td>
                                            <td class="p-3">{{ $event->division->name ?? '-' }}</td>
                                            <td class="p-3">{{ $event->pic->name ?? '-' }}</td>
                                            <td class="p-3">
                                                @if($event->start_date && $event->end_date)
                                                    {{ $event->start_date->format('M Y') }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="p-3">
                                                <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusColors[$event->status] ?? 'bg-gray-100' }}">
                                                    {{ ucfirst($event->status) }}
                                                </span>
                                            </td>
                                            <td class="p-3">
                                                <a href="{{ route('events.show', $event) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-semibold">Detail</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{ $events->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
