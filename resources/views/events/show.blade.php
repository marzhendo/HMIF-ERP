<x-app-layout>
    <x-slot name="title">Detail Event</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $event->name }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('events.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900">Kembali</a>
                @role('superadmin|pengurus')
                <a href="{{ route('events.edit', $event) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-md text-sm font-semibold hover:bg-yellow-600">Edit</a>
                @if(in_array($event->status, ['draft', 'cancelled']))
                    <form method="POST" action="{{ route('events.destroy', $event) }}" class="inline" onsubmit="return confirm('Hapus program kerja ini?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md text-sm font-semibold hover:bg-red-700">Hapus</button>
                    </form>
                @endif
                @endrole
            </div>
        </div>
    </x-slot>

    @php
        $statusColors = [
            'draft'     => 'bg-gray-100 text-gray-700',
            'approved'  => 'bg-blue-100 text-blue-700',
            'running'   => 'bg-yellow-100 text-yellow-700',
            'done'      => 'bg-green-100 text-green-700',
            'cancelled' => 'bg-red-100 text-red-700',
        ];
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-6 border-b pb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">{{ $event->name }}</h3>
                            <p class="text-gray-600 mt-1">Divisi: <span class="font-semibold">{{ $event->division->name ?? '-' }}</span></p>
                        </div>
                        <div class="flex flex-col items-end gap-2">
                            <span class="px-3 py-1 rounded-full text-sm font-bold {{ $statusColors[$event->status] ?? 'bg-gray-100' }}">
                                Status: {{ ucfirst($event->status) }}
                            </span>
                            
                            @role('superadmin|pengurus')
                            <div class="flex gap-2 mt-2">
                                @foreach(App\Models\Event::TRANSITIONS[$event->status] as $nextStatus)
                                    <form method="POST" action="{{ route('events.transition', $event) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $nextStatus }}">
                                        
                                        @if($nextStatus === 'done')
                                            <button type="button" onclick="document.getElementById('modal-done').classList.remove('hidden')"
                                                    class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white rounded text-sm shadow-sm transition">
                                                Mark as Done
                                            </button>
                                        @else
                                            <button type="submit"
                                                    class="px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white rounded text-sm shadow-sm transition"
                                                    onsubmit="return confirm('Ubah status ke {{ $nextStatus }}?');">
                                                Set {{ ucfirst($nextStatus) }}
                                            </button>
                                        @endif
                                    </form>
                                @endforeach
                            </div>
                            @endrole
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold text-gray-700 mb-2">Detail</h4>
                            <table class="w-full text-sm">
                                <tr>
                                    <td class="py-1 text-gray-500 w-32">PIC:</td>
                                    <td class="py-1 font-medium">{{ $event->pic->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="py-1 text-gray-500">Mulai:</td>
                                    <td class="py-1 font-medium">{{ $event->start_date ? $event->start_date->format('d M Y') : '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="py-1 text-gray-500">Selesai:</td>
                                    <td class="py-1 font-medium">{{ $event->end_date ? $event->end_date->format('d M Y') : '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-700 mb-2">Deskripsi</h4>
                            <p class="text-sm text-gray-600 whitespace-pre-line">{{ $event->description ?: 'Tidak ada deskripsi.' }}</p>
                        </div>
                    </div>

                    @if($event->status === 'done' && $event->evaluation)
                        <div class="mt-6 bg-blue-50 border border-blue-200 rounded p-4">
                            <h4 class="font-semibold text-blue-800 mb-2">Evaluasi Program Kerja</h4>
                            <p class="text-sm text-blue-900 whitespace-pre-line">{{ $event->evaluation }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Susunan Panitia -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">Susunan Panitia</h3>
                    
                    @role('superadmin|pengurus')
                    <form method="POST" action="{{ route('events.members.store', $event) }}" class="mb-6 flex gap-4 items-end bg-gray-50 p-4 rounded border">
                        @csrf
                        <div class="flex-1">
                            <x-input-label for="member_id" :value="__('Anggota')" />
                            <select id="member_id" name="member_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">-- Pilih Anggota --</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-1">
                            <x-input-label for="role" :value="__('Role/Jabatan')" />
                            <x-text-input id="role" name="role" type="text" class="mt-1 block w-full" required placeholder="Sie Acara, Konsumsi..." />
                        </div>
                        <div>
                            <x-primary-button>Tambah</x-primary-button>
                        </div>
                    </form>
                    @endrole

                    @if($event->members->isEmpty())
                        <p class="text-gray-500 italic text-sm">Belum ada panitia terdaftar.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-100 border-b">
                                        <th class="p-2 text-sm">Nama</th>
                                        <th class="p-2 text-sm">Role</th>
                                        @role('superadmin|pengurus')
                                        <th class="p-2 text-sm text-right">Aksi</th>
                                        @endrole
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($event->members as $member)
                                        <tr class="border-b">
                                            <td class="p-2 text-sm font-medium">{{ $member->name }}</td>
                                            <td class="p-2 text-sm text-gray-600">{{ $member->pivot->role }}</td>
                                            @role('superadmin|pengurus')
                                            <td class="p-2 text-sm text-right">
                                                <form method="POST" action="{{ route('events.members.destroy', [$event, $member]) }}" onsubmit="return confirm('Hapus dari panitia?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                                </form>
                                            </td>
                                            @endrole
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

    <!-- Modal Evaluasi -->
    <div id="modal-done" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <form method="POST" action="{{ route('events.transition', $event) }}" class="bg-white rounded-lg p-6 w-full max-w-md shadow-xl" onsubmit="return validateEvaluation(this);">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="done">
            <h3 class="font-bold text-lg mb-4">Evaluasi Program Kerja</h3>
            <p class="text-sm text-gray-600 mb-3">Mohon isi laporan evaluasi sebelum menandai proker ini sebagai selesai.</p>
            
            <textarea id="evaluation-text" name="evaluation" rows="5" required minlength="10"
                      placeholder="Tuliskan evaluasi pelaksanaan..."
                      class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"></textarea>
            
            <div class="flex justify-end gap-3 mt-5">
                <button type="button"
                        onclick="document.getElementById('modal-done').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded text-sm font-medium transition">Batal</button>
                <button type="submit"
                        class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded text-sm font-medium transition shadow-sm">Simpan & Selesai</button>
            </div>
        </form>
    </div>

    <script>
        function validateEvaluation(form) {
            const evalText = document.getElementById('evaluation-text').value.trim();
            if(evalText.length < 10) {
                alert("Evaluasi minimal 10 karakter.");
                return false;
            }
            return true;
        }
    </script>
</x-app-layout>
