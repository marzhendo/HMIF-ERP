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

            <!-- Section Charts Phase 7 -->
            <div class="mt-8 mb-4">
                <h3 class="text-xl font-bold text-gray-900 border-b pb-2">Visualisasi Data</h3>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Pemasukan vs Pengeluaran -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Pemasukan vs Pengeluaran (6 Bulan)</h3>
                    </div>
                    @if($monthlyFinance->isEmpty())
                        <div class="p-6 flex items-center justify-center h-64 bg-gray-50">
                            <p class="text-gray-400 italic">Belum ada data transaksi untuk ditampilkan.</p>
                        </div>
                    @else
                        <div class="p-4">
                            <canvas id="financeChart" height="200"></canvas>
                        </div>
                    @endif
                </div>

                <!-- Distribusi Status Proker -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Distribusi Status Proker</h3>
                    </div>
                    @if($eventStatusDistribution->isEmpty())
                        <div class="p-6 flex items-center justify-center h-64 bg-gray-50">
                            <p class="text-gray-400 italic">Belum ada proker untuk ditampilkan.</p>
                        </div>
                    @else
                        <div class="p-4 flex justify-center">
                            <canvas id="statusChart" height="200"></canvas>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Anggota per Divisi -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Distribusi Anggota per Divisi (Periode Aktif)</h3>
                </div>
                @if($membersByDivision->isEmpty())
                    <div class="p-6 flex items-center justify-center h-48 bg-gray-50">
                        <p class="text-gray-400 italic">Belum ada divisi atau anggota di periode aktif ini.</p>
                    </div>
                @else
                    <div class="p-4">
                        <canvas id="membersChart" height="100"></canvas>
                    </div>
                @endif
            </div>

            <!-- Tren Saldo Kas -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Tren Saldo Kas (Kumulatif)</h3>
                </div>
                @if($balanceTrend->isEmpty())
                    <div class="p-6 flex items-center justify-center h-48 bg-gray-50">
                        <p class="text-gray-400 italic">Belum ada transaksi untuk ditampilkan.</p>
                    </div>
                @else
                    <div class="p-4">
                        <canvas id="balanceChart" height="100"></canvas>
                    </div>
                @endif
            </div>
            
        </div>
    </div>

    <!-- Chart.js CDN (Loaded only in Dashboard) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        const monthlyFinanceData = @json($monthlyFinance);
        const eventStatusData = @json($eventStatusDistribution);
        const membersByDivisionData = @json($membersByDivision);
        const balanceTrendData = @json($balanceTrend);

        // 1. Finance Chart (Pemasukan vs Pengeluaran)
        if (monthlyFinanceData.length > 0) {
            const financeCtx = document.getElementById('financeChart');
            if (financeCtx) {
                new Chart(financeCtx, {
                    type: 'bar',
                    data: {
                        labels: monthlyFinanceData.map(d => d.month),
                        datasets: [
                            {
                                label: 'Pemasukan',
                                data: monthlyFinanceData.map(d => d.income),
                                backgroundColor: '#22C55E' // green-500
                            },
                            {
                                label: 'Pengeluaran',
                                data: monthlyFinanceData.map(d => d.expense),
                                backgroundColor: '#EF4444' // red-500
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { position: 'bottom' } },
                        scales: {
                            y: {
                                ticks: {
                                    callback: (value) => 'Rp ' + value.toLocaleString('id-ID')
                                }
                            }
                        }
                    }
                });
            }
        }

        // 2. Status Proker (Donut)
        if (Object.keys(eventStatusData).length > 0) {
            const statusCtx = document.getElementById('statusChart');
            if (statusCtx) {
                // Tailwind colors matched exactly from events/index.blade.php (badge colors)
                const statusColors = {
                    draft: '#6B7280',     // gray-500
                    approved: '#3B82F6',  // blue-500
                    running: '#EAB308',   // yellow-500
                    done: '#22C55E',      // green-500
                    cancelled: '#EF4444'  // red-500
                };
                const statusLabels = Object.keys(eventStatusData);
                
                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: statusLabels.map(s => s.charAt(0).toUpperCase() + s.slice(1)),
                        datasets: [{
                            data: Object.values(eventStatusData),
                            backgroundColor: statusLabels.map(s => statusColors[s] || '#9CA3AF')
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom' } }
                    }
                });
            }
        }

        // 3. Anggota per Divisi (Horizontal Bar)
        if (membersByDivisionData.length > 0) {
            const membersCtx = document.getElementById('membersChart');
            if (membersCtx) {
                new Chart(membersCtx, {
                    type: 'bar',
                    data: {
                        labels: membersByDivisionData.map(d => d.name),
                        datasets: [{
                            label: 'Jumlah Anggota',
                            data: membersByDivisionData.map(d => d.positions_count),
                            backgroundColor: '#F1CD50' // HMIF Brand Yellow
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        plugins: { legend: { position: 'bottom' } },
                        scales: {
                            x: {
                                ticks: { stepSize: 1 }
                            }
                        }
                    }
                });
            }
        }

        // 4. Tren Saldo Kas (Line)
        if (balanceTrendData.length > 0) {
            const balanceCtx = document.getElementById('balanceChart');
            if (balanceCtx) {
                new Chart(balanceCtx, {
                    type: 'line',
                    data: {
                        labels: balanceTrendData.map(d => d.date),
                        datasets: [{
                            label: 'Saldo Kas Kumulatif',
                            data: balanceTrendData.map(d => d.balance),
                            borderColor: '#3B82F6', // blue-500
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            fill: true,
                            tension: 0.2
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { position: 'bottom' } },
                        scales: {
                            y: {
                                ticks: {
                                    callback: (value) => 'Rp ' + value.toLocaleString('id-ID')
                                }
                            }
                        }
                    }
                });
            }
        }
    </script>
</x-app-layout>
