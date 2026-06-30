<x-app-layout>
    <x-slot name="title">Catat Transaksi</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Catat Transaksi Baru') }}
            </h2>
            <a href="{{ route('finance.index') }}" class="text-gray-600 hover:text-gray-900 underline text-sm">Kembali ke daftar</a>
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
                        <p class="font-semibold">Informasi:</p>
                        <p>Transaksi yang telah dicatat tidak dapat diedit demi menjaga rekam jejak keuangan (audit trail). Pastikan data yang dimasukkan sudah benar. Jika ada kesalahan, transaksi harus dihapus dan dicatat ulang.</p>
                    </div>

                    <form method="POST" action="{{ route('finance.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4">
                            <x-input-label :value="__('Tipe Transaksi')" />
                            <div class="mt-2 flex gap-6">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="type" value="income" class="text-indigo-600 border-gray-300 focus:ring-indigo-500" {{ old('type') === 'income' ? 'checked' : '' }} required>
                                    <span class="ml-2">Pemasukan</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="type" value="expense" class="text-indigo-600 border-gray-300 focus:ring-indigo-500" {{ old('type') === 'expense' ? 'checked' : '' }} required>
                                    <span class="ml-2">Pengeluaran</span>
                                </label>
                            </div>
                            <x-input-error class="mt-2" :messages="$errors->get('type')" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="amount" :value="__('Nominal (Rp)')" />
                            <x-text-input id="amount" name="amount" type="number" step="0.01" min="1" class="mt-1 block w-full" :value="old('amount')" required placeholder="Contoh: 150000" />
                            <x-input-error class="mt-2" :messages="$errors->get('amount')" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="description" :value="__('Keterangan')" />
                            <x-text-input id="description" name="description" type="text" class="mt-1 block w-full" :value="old('description')" required placeholder="Contoh: Beli perlengkapan lomba" />
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="date" :value="__('Tanggal Transaksi')" />
                            <x-text-input id="date" name="date" type="date" max="{{ date('Y-m-d') }}" class="mt-1 block w-full" :value="old('date', date('Y-m-d'))" required />
                            <x-input-error class="mt-2" :messages="$errors->get('date')" />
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

                        <div class="mb-6">
                            <x-input-label for="proof" :value="__('Bukti Transaksi (Opsional)')" />
                            <input type="file" id="proof" name="proof" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                            <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, PDF. Maks 2MB.</p>
                            <x-input-error class="mt-2" :messages="$errors->get('proof')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Simpan Transaksi') }}</x-primary-button>
                            <a href="{{ route('finance.index') }}" class="text-gray-600 hover:text-gray-900 text-sm font-medium">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
