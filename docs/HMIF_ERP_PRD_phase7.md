# PRD — Phase 7: Dashboard Charts
**HMIF ERP | Laravel 11 + Blade + Chart.js**
**Prereq:** Phase 1–6 selesai, dashboard sudah berjalan

---

## 1. Tujuan

Menambahkan visualisasi data ke dashboard yang sudah ada. Ini fase tambahan
(bukan kebutuhan inti ERP) yang meningkatkan nilai presentasi sistem —
terutama untuk demo ke pengurus HMIF atau portfolio interview.

**Prinsip:** chart melengkapi summary cards yang sudah ada, tidak menggantikannya.
Tidak ada perubahan skema database — semua data sudah tersedia dari Phase 1-6.

---

## 2. Chart yang Ditambahkan

### 2.1 Bar Chart — Pemasukan vs Pengeluaran per Bulan

**Tujuan:** menunjukkan tren keuangan, bukan cuma saldo akhir saat ini.

**Data:** agregasi `transactions` dikelompokkan per bulan (6 bulan terakhir), dipisah income vs expense.

**Query:**
```php
$monthlyFinance = Transaction::selectRaw("
        DATE_FORMAT(date, '%Y-%m') as month,
        SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income,
        SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense
    ")
    ->where('date', '>=', now()->subMonths(6))
    ->groupBy('month')
    ->orderBy('month')
    ->get();
```

**Tipe chart:** grouped bar chart, 2 dataset (income hijau, expense merah).

### 2.2 Donut Chart — Distribusi Status Proker

**Tujuan:** persentase proker per status, visual cepat tanpa baca tabel.

**Data:**
```php
$eventStatusDistribution = Event::selectRaw('status, COUNT(*) as total')
    ->groupBy('status')
    ->pluck('total', 'status');
```

**Tipe chart:** donut chart, warna mengikuti badge status yang sudah ada
(draft abu, approved biru, running kuning, done hijau, cancelled merah).

### 2.3 Bar Chart — Anggota per Divisi

**Tujuan:** distribusi anggota di tiap divisi, dari period aktif.

**Data:**
```php
$membersByDivision = Division::where('period_id', Period::active()?->id)
    ->withCount('positions')
    ->get(['id', 'name']);
```

**Tipe chart:** horizontal bar chart, satu warna kuning brand HMIF.

### 2.4 Line Chart — Tren Saldo Kas (opsional, prioritas terakhir)

**Tujuan:** saldo kumulatif dari waktu ke waktu — apakah organisasi surplus
atau defisit musiman.

**Data:** running total dari transaksi diurutkan tanggal, dihitung di PHP
(bukan SQL window function, agar kompatibel dengan MySQL versi lama):

```php
$transactions = Transaction::orderBy('date')->get();
$runningBalance = 0;
$balanceTrend = $transactions->map(function ($t) use (&$runningBalance) {
    $runningBalance += $t->type === 'income' ? $t->amount : -$t->amount;
    return ['date' => $t->date->format('Y-m-d'), 'balance' => $runningBalance];
});
```

> Chart ini bersifat opsional — implementasikan terakhir, hanya jika
> 2.1–2.3 sudah selesai dan stabil.

---

## 3. Layout Dashboard — Penempatan Chart

Chart ditambahkan **di bawah** tabel Proker Aktif & Transaksi Terbaru yang sudah ada,
bukan menggantikan apa pun:

```
[Summary cards — sudah ada]
[Overdue alert — sudah ada]
[Proker Aktif | Transaksi Terbaru — sudah ada, 2 kolom]

──────── BARU: Section Charts ────────

┌─────────────────────────┐ ┌─────────────────────────┐
│  Pemasukan vs Pengeluaran│ │  Distribusi Status Proker│
│  [bar chart]              │ │  [donut chart]            │
└─────────────────────────┘ └─────────────────────────┘

┌───────────────────────────────────────────────────┐
│  Anggota per Divisi                                 │
│  [horizontal bar chart]                              │
└───────────────────────────────────────────────────┘
```

Grid: `grid grid-cols-1 lg:grid-cols-2 gap-6` untuk dua chart pertama,
chart ketiga full-width di bawahnya.

---

## 4. Implementasi Teknis

### 4.1 Library

Gunakan **Chart.js** via CDN (tidak perlu npm install, konsisten dengan
pendekatan vanilla JS yang sudah dipakai di modal evaluasi Phase 3):

```html
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
```

Tambahkan di `layouts/app.blade.php` sebelum closing `</body>`, atau
khusus di `dashboard.blade.php` jika hanya dipakai di situ — pilih yang
terakhir untuk menghindari load library di halaman yang tidak butuh.

### 4.2 DashboardController — Tambahan

```php
public function index(): View
{
    // ... data yang sudah ada dari Phase 6 ...

    // Chart data
    $monthlyFinance = Transaction::selectRaw("
            DATE_FORMAT(date, '%Y-%m') as month,
            SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income,
            SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense
        ")
        ->where('date', '>=', now()->subMonths(6))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

    $eventStatusDistribution = Event::selectRaw('status, COUNT(*) as total')
        ->groupBy('status')
        ->pluck('total', 'status');

    $membersByDivision = Division::where('period_id', Period::active()?->id)
        ->withCount('positions')
        ->get(['id', 'name']);

    return view('dashboard', compact(
        // ... variabel Phase 6 ...
        'monthlyFinance',
        'eventStatusDistribution',
        'membersByDivision',
    ));
}
```

### 4.3 Pass Data ke Chart.js — JSON Encode

Di Blade, encode data PHP ke JSON untuk dikonsumsi Chart.js:

```blade
<script>
    const monthlyFinanceData = @json($monthlyFinance);
    const eventStatusData = @json($eventStatusDistribution);
    const membersByDivisionData = @json($membersByDivision);
</script>
```

### 4.4 Render Chart — Contoh Bar Chart Pemasukan vs Pengeluaran

```html
<div class="bg-white rounded-lg shadow p-4">
    <h3 class="font-semibold mb-4">Pemasukan vs Pengeluaran (6 Bulan Terakhir)</h3>
    <canvas id="financeChart" height="200"></canvas>
</div>

<script>
    const financeCtx = document.getElementById('financeChart');
    new Chart(financeCtx, {
        type: 'bar',
        data: {
            labels: monthlyFinanceData.map(d => d.month),
            datasets: [
                {
                    label: 'Pemasukan',
                    data: monthlyFinanceData.map(d => d.income),
                    backgroundColor: '#22C55E'
                },
                {
                    label: 'Pengeluaran',
                    data: monthlyFinanceData.map(d => d.expense),
                    backgroundColor: '#EF4444'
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
</script>
```

### 4.5 Render Chart — Donut Status Proker

```html
<div class="bg-white rounded-lg shadow p-4">
    <h3 class="font-semibold mb-4">Distribusi Status Proker</h3>
    <canvas id="statusChart" height="200"></canvas>
</div>

<script>
    const statusColors = {
        draft: '#9CA3AF',
        approved: '#3B82F6',
        running: '#FACC15',
        done: '#22C55E',
        cancelled: '#EF4444'
    };
    const statusLabels = Object.keys(eventStatusData);

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: Object.values(eventStatusData),
                backgroundColor: statusLabels.map(s => statusColors[s])
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
```

---

## 5. Empty State untuk Chart

Jika data kosong (belum ada transaksi / event / divisi), chart tidak boleh
crash atau tampil blank canvas membingungkan. Tambahkan kondisi di Blade:

```blade
@if($monthlyFinance->isEmpty())
    <div class="bg-white rounded-lg shadow p-4 flex items-center justify-center h-64">
        <p class="text-gray-400 italic">Belum ada data transaksi untuk ditampilkan.</p>
    </div>
@else
    {{-- canvas chart --}}
@endif
```

Terapkan pola yang sama untuk ketiga chart.

---

## 6. Acceptance Criteria

- [ ] Chart.js berhasil di-load via CDN tanpa konflik dengan script lain
- [ ] Bar chart pemasukan vs pengeluaran tampil dengan data 6 bulan terakhir
- [ ] Warna income hijau, expense merah — konsisten dengan badge transaksi yang sudah ada
- [ ] Donut chart status proker menggunakan warna yang sama dengan badge status di halaman Events
- [ ] Bar chart anggota per divisi menggunakan warna kuning brand HMIF
- [ ] Semua chart responsive — tidak overflow di layar kecil
- [ ] Empty state muncul untuk chart tanpa data, tidak crash atau blank
- [ ] Dashboard tetap load cepat — query chart tidak menyebabkan N+1 atau query berat
- [ ] Summary cards dan tabel yang sudah ada dari Phase 6 tidak berubah atau rusak

---

## 7. Out of Scope

- Chart interaktif dengan filter tanggal custom (cukup fixed 6 bulan terakhir)
- Export chart sebagai gambar/PDF
- Real-time update chart tanpa refresh halaman
- Chart di halaman selain dashboard
