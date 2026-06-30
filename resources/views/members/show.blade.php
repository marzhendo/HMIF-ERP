<x-app-layout>
    <x-slot name="title">Detail Anggota</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Member Details') }}
            </h2>
            <a href="{{ route('members.index') }}" class="text-gray-600 hover:text-gray-900 underline text-sm">Back to list</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 flex flex-col md:flex-row gap-6">
                    <div class="md:w-1/3 flex flex-col items-center">
                        @if($member->photo)
                            <img src="{{ Storage::url($member->photo) }}" alt="Photo" class="w-48 h-48 object-cover rounded-full shadow-md">
                        @else
                            <div class="w-48 h-48 bg-gray-200 rounded-full flex items-center justify-center text-gray-500 shadow-md">
                                Tidak Ada Foto
                            </div>
                        @endif
                        <span class="mt-4 px-3 py-1 rounded-full text-sm text-white {{ $member->status === 'aktif' ? 'bg-green-500' : ($member->status === 'alumni' ? 'bg-blue-500' : 'bg-gray-500') }}">
                            {{ ucfirst($member->status) }}
                        </span>
                    </div>
                    
                    <div class="md:w-2/3">
                        <table class="w-full text-left">
                            <tbody>
                                <tr class="border-b">
                                    <th class="py-3 text-gray-600 w-1/3">Nama</th>
                                    <td class="py-3 font-semibold">{{ $member->name }}</td>
                                </tr>
                                <tr class="border-b">
                                    <th class="py-3 text-gray-600">NIM</th>
                                    <td class="py-3">{{ $member->nim }}</td>
                                </tr>
                                <tr class="border-b">
                                    <th class="py-3 text-gray-600">Angkatan</th>
                                    <td class="py-3">{{ $member->angkatan }}</td>
                                </tr>
                                <tr class="border-b">
                                    <th class="py-3 text-gray-600">Divisi</th>
                                    <td class="py-3">{{ $member->division ?? '-' }}</td>
                                </tr>
                                <tr class="border-b">
                                    <th class="py-3 text-gray-600">Jabatan</th>
                                    <td class="py-3">{{ $member->position ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th class="py-3 text-gray-600">No. Telepon</th>
                                    <td class="py-3">{{ $member->phone ?? '-' }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="mt-6 flex gap-2">
                            <a href="{{ route('members.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-400">
                                Kembali
                            </a>
                            <a href="{{ route('members.edit', $member) }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-500">
                                Edit
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
