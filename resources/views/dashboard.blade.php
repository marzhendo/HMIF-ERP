<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(isset($overdueLoans) && $overdueLoans->isNotEmpty())
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
