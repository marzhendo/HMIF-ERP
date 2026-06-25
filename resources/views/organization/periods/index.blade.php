<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manage Periods') }}
            </h2>
            <div class="flex gap-4">
                <a href="{{ route('organization.index') }}" class="text-gray-600 hover:text-gray-900 underline text-sm py-2">Back to Org Chart</a>
                <a href="{{ route('organization.periods.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                    Add New Period
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('success'))
                        <div class="mb-4 font-medium text-sm text-green-600 bg-green-100 p-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100 border-b">
                                    <th class="p-3">Name</th>
                                    <th class="p-3">Year Range</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($periods as $period)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="p-3 font-medium">{{ $period->name }}</td>
                                        <td class="p-3">{{ $period->year_start }} - {{ $period->year_end }}</td>
                                        <td class="p-3">
                                            @if($period->is_active)
                                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Active</span>
                                            @else
                                                <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-semibold">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="p-3 flex items-center gap-3">
                                            @if(!$period->is_active)
                                                <form action="{{ route('organization.periods.activate', $period) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="text-indigo-600 hover:text-indigo-900 text-sm font-semibold">Jadikan Aktif</button>
                                                </form>
                                            @endif
                                            <a href="{{ route('organization.periods.edit', $period) }}" class="text-yellow-600 hover:underline text-sm">Edit</a>
                                            <form action="{{ route('organization.periods.destroy', $period) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline text-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-3 text-center text-gray-500">No periods found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
