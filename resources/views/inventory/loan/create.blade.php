<x-app-layout>
    <x-slot name="title">Peminjaman Aset</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Pinjamkan Aset: ') }} {{ $asset->name }}
            </h2>
            <a href="{{ route('inventory.show', $asset) }}" class="text-gray-600 hover:text-gray-900 underline text-sm">Kembali ke detail</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-6 bg-blue-50 text-blue-800 p-3 rounded text-sm border border-blue-100">
                        Aset ini memiliki stok <strong>{{ $asset->quantity }}</strong>. Saat ini sedang dipinjam: <strong>{{ $asset->activeLoans->count() }}</strong>.
                    </div>

                    <form method="POST" action="{{ route('inventory.loan.store', $asset) }}">
                        @csrf
                        
                        <div class="mb-4">
                            <x-input-label for="member_id" :value="__('Peminjam (Anggota Aktif)')" />
                            <select id="member_id" name="member_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">-- Pilih Anggota --</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                        {{ $member->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('member_id')" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="event_id" :value="__('Terkait Event (Opsional)')" />
                            <select id="event_id" name="event_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">-- Tidak terkait event --</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                        {{ $event->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('event_id')" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <x-input-label for="borrowed_at" :value="__('Tanggal Pinjam')" />
                                <x-text-input id="borrowed_at" name="borrowed_at" type="date" class="mt-1 block w-full" :value="old('borrowed_at', date('Y-m-d'))" required />
                                <x-input-error class="mt-2" :messages="$errors->get('borrowed_at')" />
                            </div>
                            <div>
                                <x-input-label for="due_date" :value="__('Tanggal Jatuh Tempo')" />
                                <x-text-input id="due_date" name="due_date" type="date" class="mt-1 block w-full" :value="old('due_date', \Carbon\Carbon::tomorrow()->format('Y-m-d'))" required />
                                <x-input-error class="mt-2" :messages="$errors->get('due_date')" />
                            </div>
                        </div>

                        <div class="mb-6">
                            <x-input-label for="notes" :value="__('Catatan (Opsional)')" />
                            <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('notes') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Catat Peminjaman') }}</x-primary-button>
                            <a href="{{ route('inventory.show', $asset) }}" class="text-gray-600 hover:text-gray-900 text-sm font-medium">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
