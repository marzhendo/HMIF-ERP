<x-app-layout>
    <x-slot name="title">Members</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Members') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                        <form method="GET" action="{{ route('members.index') }}" class="flex flex-wrap gap-4 w-full md:w-auto">
                            <input type="text" name="search" placeholder="Cari nama atau NIM..." value="{{ request('search') }}" class="border-gray-300 rounded-md shadow-sm flex-grow md:w-auto">
                            
                            <select name="status" class="border-gray-300 rounded-md shadow-sm">
                                <option value="">Semua Status</option>
                                <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="alumni" {{ request('status') === 'alumni' ? 'selected' : '' }}>Alumni</option>
                                <option value="non-aktif" {{ request('status') === 'non-aktif' ? 'selected' : '' }}>Non-Aktif</option>
                            </select>

                            <input type="text" name="angkatan" placeholder="Angkatan" value="{{ request('angkatan') }}" class="w-24 border-gray-300 rounded-md shadow-sm">
                            
                            <x-primary-button type="submit">Filter</x-primary-button>
                            @if(request()->hasAny(['search', 'status', 'angkatan']))
                                <a href="{{ route('members.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">Reset</a>
                            @endif
                        </form>

                        <a href="{{ route('members.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 whitespace-nowrap">
                            Tambah Anggota
                        </a>
                    </div>

                    @if(session('success'))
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
                                <tr class="bg-gray-100">
                                    <th class="p-4 border-b">NIM</th>
                                    <th class="p-4 border-b">Nama</th>
                                    <th class="p-4 border-b">Angkatan</th>
                                    <th class="p-4 border-b">Divisi</th>
                                    <th class="p-4 border-b">Status</th>
                                    <th class="p-4 border-b text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($members as $member)
                                    <tr class="hover:bg-gray-50">
                                        <td class="p-4 border-b">{{ $member->nim }}</td>
                                        <td class="p-4 border-b">{{ $member->name }}</td>
                                        <td class="p-4 border-b">{{ $member->angkatan }}</td>
                                        <td class="p-4 border-b">{{ $member->division ?? '-' }}</td>
                                        <td class="p-4 border-b">
                                            <span class="px-2 py-1 rounded text-xs text-white {{ $member->status === 'aktif' ? 'bg-green-500' : ($member->status === 'alumni' ? 'bg-blue-500' : 'bg-gray-500') }}">
                                                {{ ucfirst($member->status) }}
                                            </span>
                                        </td>
                                        <td class="p-4 border-b text-right space-x-2">
                                            <a href="{{ route('members.show', $member) }}" class="text-blue-600 hover:underline">Detail</a>
                                            <a href="{{ route('members.edit', $member) }}" class="text-yellow-600 hover:underline">Edit</a>
                                            <form action="{{ route('members.destroy', $member) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus anggota ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="p-4 text-center text-gray-500 border-b">
                                            <div class="italic">Tidak ada anggota yang ditemukan.</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $members->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
