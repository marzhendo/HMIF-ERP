# PRD — Phase 6: Dashboard & Polish
**HMIF ERP | Laravel 11 + Blade + Tailwind CSS**
**Prereq:** Phase 1–5 selesai dan semua modul berjalan

---

## 1. Tujuan Phase Ini

Phase 6 bukan modul baru — ini adalah fase integrasi dan polish. Tujuannya:

1. **Dashboard** yang menjadi "command center" — satu halaman yang menampilkan ringkasan seluruh sistem
2. **UI consistency pass** — rapikan inkonsistensi visual antar modul yang berkembang selama 5 fase
3. **Minor bug fixes** yang ditemukan selama testing (termasuk label "Event Tidak Ditemukan" di PDF export)

---

## 2. Dashboard (`/dashboard`)

`DashboardController` sudah dibuat di Phase 5. Phase ini melengkapi isinya.

### 2.1 Summary Cards — Baris Pertama

Empat kartu ringkasan utama, data real-time dari DB:

| Kartu | Data | Warna |
|---|---|---|
| Total Anggota Aktif | `Member::where('status', 'aktif')->count()` | Biru |
| Proker Berjalan | `Event::where('status', 'running')->count()` | Kuning |
| Saldo Kas | `income - expense` dari semua transaksi | Hijau/Merah |
| Aset Dipinjam | `AssetLoan::whereNull('returned_at')->count()` | Abu |

### 2.2 Overdue Alert Block

Sudah ada logika di Phase 5. Tampilkan di bawah summary cards:

```
⚠ 2 aset belum dikembalikan (melewati jatuh tempo)
- Laptop ASUS — dipinjam oleh Budi, jatuh tempo 20 Jun 2026 (7 hari lalu)
- Proyektor Epson — dipinjam oleh Andi, jatuh tempo 22 Jun 2026 (5 hari lalu)
```

Hanya tampil jika ada overdue loan. Jika tidak ada, tidak perlu placeholder.

### 2.3 Proker Aktif — Tabel Ringkasan

Tabel event dengan status `draft`, `approved`, atau `running` dari period aktif:

| Kolom | Source |
|---|---|
| Nama Proker | `events.name` |
| Divisi | `division.name` |
| PIC | `pic.name` |
| Status | badge warna |
| Tanggal Mulai | `events.start_date` |

Max 5 baris, dengan link "Lihat semua" ke `/events`.

Query:
```php
Event::whereIn('status', ['draft', 'approved', 'running'])
    ->with(['division', 'pic'])
    ->latest()
    ->limit(5)
    ->get();
```

### 2.4 Transaksi Terbaru — Tabel Ringkasan

5 transaksi terbaru (tanpa filter):

| Kolom | Source |
|---|---|
| Tanggal | `transactions.date` |
| Keterangan | `transactions.description` |
| Tipe | badge +Masuk / -Keluar |
| Nominal | format rupiah |

Max 5 baris, dengan link "Lihat semua" ke `/finance`.

Query:
```php
Transaction::with(['event', 'recorder'])
    ->latest('date')
    ->limit(5)
    ->get();
```

### 2.5 Layout Dashboard

```
┌─────────────────────────────────────────────────────────────┐
│  Selamat datang, [nama user]          Astravia 2026-2027    │
└─────────────────────────────────────────────────────────────┘

┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐
│  Anggota │ │  Proker  │ │  Saldo   │ │  Aset    │
│  Aktif   │ │ Berjalan │ │  Kas     │ │ Dipinjam │
│    12    │ │    3     │ │ Rp 1.8jt │ │    2     │
└──────────┘ └──────────┘ └──────────┘ └──────────┘

[⚠ Overdue alert — hanya jika ada]

┌──────────────────────────┐ ┌──────────────────────────┐
│   Proker Aktif           │ │   Transaksi Terbaru      │
│   [tabel 5 baris]        │ │   [tabel 5 baris]        │
│   Lihat semua →          │ │   Lihat semua →          │
└──────────────────────────┘ └──────────────────────────┘
```

Grid 2 kolom untuk dua tabel di bawah — `grid grid-cols-1 lg:grid-cols-2 gap-6`.

---

## 3. UI Consistency Pass

Lakukan review dan perbaikan pada item berikut. Ini tidak menambah fitur baru, hanya merapikan yang sudah ada.

### 3.1 Bug Fixes

| Bug | Lokasi | Fix |
|---|---|---|
| "Event Tidak Ditemukan" di PDF export | `finance/export.blade.php` | Ganti fallback: jika `event_id` kosong tampilkan "Semua Event", jika ada tapi transaksi kosong tampilkan nama event |
| Navbar tidak punya link "Inventory" aktif state | `navigation.blade.php` | Pastikan `:active="request()->routeIs('inventory.*')"` |

### 3.2 Consistency Checks

Pastikan semua halaman punya:

- [ ] Flash message success/error tampil konsisten (warna, posisi, format teks)
- [ ] Empty state yang informatif di semua halaman index (bukan hanya blank table)
- [ ] Tombol "Kembali" atau breadcrumb di semua halaman show/create/edit
- [ ] Konfirmasi delete via `onclick="return confirm(...)"` di semua tombol Hapus
- [ ] Format rupiah konsisten: `Rp 1.800.000` (bukan `Rp1800000` atau `Rp 1,800,000`)
- [ ] Bahasa konsisten: semua label UI dalam Bahasa Indonesia, bukan campuran

### 3.3 Navbar Order

Urutan link navbar yang konsisten:
```
Dashboard | Members | Organization | Events | Finance | Inventory
```

---

## 4. DashboardController — Final Implementation

```php
class DashboardController extends Controller
{
    public function index(): View
    {
        // Summary cards
        $totalActiveMembers = Member::where('status', 'aktif')->count();
        $totalRunningEvents = Event::where('status', 'running')->count();
        $totalIncome        = Transaction::income()->sum('amount');
        $totalExpense       = Transaction::expense()->sum('amount');
        $cashBalance        = $totalIncome - $totalExpense;
        $totalBorrowedAssets = AssetLoan::whereNull('returned_at')->count();

        // Overdue loans (dari Phase 5, pastikan tidak error jika tabel kosong)
        $overdueLoans = AssetLoan::overdue()
            ->with(['asset', 'member'])
            ->get();

        // Proker aktif (period aktif)
        $activeEvents = Event::whereIn('status', ['draft', 'approved', 'running'])
            ->with(['division', 'pic'])
            ->latest()
            ->limit(5)
            ->get();

        // Transaksi terbaru
        $recentTransactions = Transaction::with(['event', 'recorder'])
            ->latest('date')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalActiveMembers',
            'totalRunningEvents',
            'cashBalance',
            'totalBorrowedAssets',
            'overdueLoans',
            'activeEvents',
            'recentTransactions',
        ));
    }
}
```

---

## 5. Acceptance Criteria

### Dashboard
- [ ] 4 summary cards tampil dengan data real dari DB
- [ ] Overdue alert muncul jika ada loan overdue, tidak muncul jika tidak ada
- [ ] Tabel proker aktif tampil max 5 baris + link "Lihat semua"
- [ ] Tabel transaksi terbaru tampil max 5 baris + link "Lihat semua"
- [ ] Nama user yang login tampil di greeting ("Selamat datang, Super Admin")
- [ ] Nama period aktif tampil di header dashboard
- [ ] Dashboard tidak error jika salah satu tabel masih kosong (edge case: belum ada transaksi, belum ada event, dll)

### UI Consistency
- [ ] Bug "Event Tidak Ditemukan" di PDF export sudah diperbaiki
- [ ] Navbar order sudah benar dan active state semua link berfungsi
- [ ] Flash message format konsisten di semua modul
- [ ] Format rupiah konsisten di semua halaman
- [ ] Semua tombol Hapus punya konfirmasi dialog
- [ ] Semua halaman show/create/edit punya navigasi kembali

---

## 6. Out of Scope Phase 6

- Chart/grafik (bar chart, pie chart) — bisa ditambah sebagai Phase 7 jika diperlukan
- Notifikasi real-time
- Fitur baru di modul yang sudah ada
- Perubahan skema database
