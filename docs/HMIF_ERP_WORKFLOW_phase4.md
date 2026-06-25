# WORKFLOW: HMIF ERP — Phase 4: Financial Management Module
**Agent:** Claude / Gemini via Antigravity IDE  
**Prereq:** Phase 1–3 selesai (Member, Org Structure, Event sudah jalan)

---

## CONTEXT

Modul keuangan mencatat semua transaksi kas organisasi — pemasukan dan pengeluaran.
Setiap transaksi bisa dikaitkan ke event (opsional) dan dicatat oleh member tertentu.
Saldo dihitung otomatis dari agregasi transaksi — tidak ada kolom saldo terpisah.

**Prinsip utama:** single source of truth. Saldo = SUM(pemasukan) - SUM(pengeluaran).
Jangan simpan saldo di kolom — itu anti-pattern ERP yang menyebabkan inkonsistensi data.

---

## SCHEMA

### Migration: `transactions`
```php
Schema::create('transactions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('event_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('recorded_by')->constrained('members')->restrictOnDelete();
    $table->enum('type', ['income', 'expense']);
    $table->decimal('amount', 15, 2);
    $table->string('description');
    $table->date('date');
    $table->string('proof')->nullable(); // path bukti transfer/nota
    $table->timestamps();
});
```

> **ponytail:** `restrictOnDelete()` untuk `recorded_by` — jangan biarkan
> member terhapus jika masih punya transaksi. Ini proteksi audit trail.

---

## MODEL

### Transaction
```php
class Transaction extends Model
{
    protected $fillable = [
        'event_id', 'recorded_by', 'type', 'amount',
        'description', 'date', 'proof',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'date'   => 'date',
    ];

    const TYPES = ['income', 'expense'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'recorded_by');
    }

    // Scope helper — dipakai di query laporan
    public function scopeIncome($query)
    {
        return $query->where('type', 'income');
    }

    public function scopeExpense($query)
    {
        return $query->where('type', 'expense');
    }
}
```

---

## CONTROLLER

### TransactionController (resource)

```php
class TransactionController extends Controller
{
    public function index(): View
    {
        $query = Transaction::query()->with(['event', 'recorder']);

        // Filter
        $query
            ->when(request('type'), fn($q, $v) => $q->where('type', $v))
            ->when(request('event_id'), fn($q, $v) => $q->where('event_id', $v))
            ->when(request('date_from'), fn($q, $v) => $q->whereDate('date', '>=', $v))
            ->when(request('date_to'), fn($q, $v) => $q->whereDate('date', '<=', $v));

        $transactions = $query->latest('date')->paginate(20);

        // Summary untuk periode yang difilter
        $filteredQuery = clone $query; // ponytail: clone before paginate untuk summary
        $summary = [
            'total_income'  => (clone $filteredQuery)->income()->sum('amount'),
            'total_expense' => (clone $filteredQuery)->expense()->sum('amount'),
        ];
        $summary['balance'] = $summary['total_income'] - $summary['total_expense'];

        $events = Event::orderBy('name')->get(['id', 'name']);

        return view('finance.index', compact('transactions', 'summary', 'events'));
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['recorded_by'] = auth()->user()->member->id;

        if ($request->hasFile('proof')) {
            $data['proof'] = $request->file('proof')
                ->store('proofs', 'public');
        }

        Transaction::create($data);

        return redirect()->route('finance.index')
            ->with('success', 'Transaksi berhasil dicatat.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        if ($transaction->proof) {
            Storage::disk('public')->delete($transaction->proof);
        }

        $transaction->delete();

        return redirect()->route('finance.index')
            ->with('success', 'Transaksi dihapus.');
    }

    // Export laporan PDF
    public function export(Request $request): Response
    {
        $request->validate([
            'date_from' => 'nullable|date',
            'date_to'   => 'nullable|date|after_or_equal:date_from',
            'event_id'  => 'nullable|exists:events,id',
        ]);

        $transactions = Transaction::query()
            ->with(['event', 'recorder'])
            ->when($request->date_from, fn($q, $v) => $q->whereDate('date', '>=', $v))
            ->when($request->date_to, fn($q, $v) => $q->whereDate('date', '<=', $v))
            ->when($request->event_id, fn($q, $v) => $q->where('event_id', $v))
            ->latest('date')
            ->get();

        $summary = [
            'total_income'  => $transactions->where('type', 'income')->sum('amount'),
            'total_expense' => $transactions->where('type', 'expense')->sum('amount'),
        ];
        $summary['balance'] = $summary['total_income'] - $summary['total_expense'];

        $pdf = Pdf::loadView('finance.export', compact('transactions', 'summary', 'request'));

        return $pdf->download('laporan-keuangan-hmif-' . now()->format('Ymd') . '.pdf');
    }
}
```

---

## ROUTES

```php
Route::middleware(['auth'])->prefix('finance')->name('finance.')->group(function () {

    // View — semua role
    Route::get('/', [TransactionController::class, 'index'])->name('index');
    Route::get('/export', [TransactionController::class, 'export'])->name('export');

    // CUD — pengurus ke atas
    Route::middleware('role:superadmin|pengurus')->group(function () {
        Route::get('/create', [TransactionController::class, 'create'])->name('create');
        Route::post('/', [TransactionController::class, 'store'])->name('store');
        Route::delete('/{transaction}', [TransactionController::class, 'destroy'])->name('destroy');
    });
});
```

> **ponytail:** tidak ada route `edit`/`update` untuk transaksi.
> Transaksi keuangan tidak diedit — dihapus lalu dibuat ulang jika salah.
> Ini praktik akuntansi standar (audit trail).

---

## FORM REQUEST

### StoreTransactionRequest
```php
public function rules(): array
{
    return [
        'type'        => 'required|in:income,expense',
        'amount'      => 'required|numeric|min:1|max:999999999.99',
        'description' => 'required|string|max:255',
        'date'        => 'required|date|before_or_equal:today',
        'event_id'    => 'nullable|exists:events,id',
        'proof'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ];
}
```

---

## VIEWS (Blade)

### `finance/index.blade.php`

Layout:
```
┌──────────────┐  ┌──────────────┐  ┌──────────────┐
│  Pemasukan   │  │ Pengeluaran  │  │    Saldo     │
│  Rp 5.000.000│  │  Rp 3.200.000│  │  Rp 1.800.000│
└──────────────┘  └──────────────┘  └──────────────┘

[Filter: Tipe ▼] [Filter: Event ▼] [Dari: ___] [Sampai: ___] [Terapkan]
                                                     [Export PDF] [+ Catat Transaksi]

┌────────────────────────────────────────────────────────────────────────┐
│ Tanggal  │ Keterangan          │ Event       │ Tipe      │ Nominal     │
│──────────┼─────────────────────┼─────────────┼───────────┼─────────────│
│ 20/06/26 │ Iuran anggota       │ -           │ [+masuk]  │ Rp 500.000  │
│ 18/06/26 │ Sewa venue          │ INFENTRA    │ [-keluar] │ Rp 2.000.000│
└────────────────────────────────────────────────────────────────────────┘
```

**Summary cards:**
```blade
@php
$cardData = [
    ['label' => 'Total Pemasukan', 'value' => $summary['total_income'],  'color' => 'green'],
    ['label' => 'Total Pengeluaran','value' => $summary['total_expense'], 'color' => 'red'],
    ['label' => 'Saldo',           'value' => $summary['balance'],        'color' => $summary['balance'] >= 0 ? 'blue' : 'red'],
];
@endphp

<div class="grid grid-cols-3 gap-4 mb-6">
    @foreach($cardData as $card)
    <div class="bg-white border rounded-lg p-4">
        <p class="text-sm text-gray-500">{{ $card['label'] }}</p>
        <p class="text-xl font-bold text-{{ $card['color'] }}-600">
            Rp {{ number_format($card['value'], 0, ',', '.') }}
        </p>
    </div>
    @endforeach
</div>
```

**Badge tipe transaksi:**
```blade
@if($transaction->type === 'income')
    <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">+ Masuk</span>
@else
    <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded-full">- Keluar</span>
@endif
```

### `finance/create.blade.php`
Form fields:
- `type` → radio atau select: Pemasukan / Pengeluaran
- `amount` → number input
- `description` → text input
- `date` → date input (max: today)
- `event_id` → select nullable ("Tidak terkait event")
- `proof` → file input (jpg/png/pdf)

### `finance/export.blade.php` (Blade PDF template)
```blade
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background: #f3f4f6; }
        .summary { margin-top: 16px; }
        .income { color: #16a34a; }
        .expense { color: #dc2626; }
    </style>
</head>
<body>
    <h2>Laporan Keuangan HMIF</h2>
    <p>
        Periode: {{ $request->date_from ?? '-' }} s/d {{ $request->date_to ?? '-' }}
        @if($request->event_id)
            | Event: {{ $transactions->first()?->event?->name ?? '-' }}
        @endif
    </p>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Event</th>
                <th>Tipe</th>
                <th>Nominal</th>
                <th>Dicatat oleh</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $t)
            <tr>
                <td>{{ $t->date->format('d/m/Y') }}</td>
                <td>{{ $t->description }}</td>
                <td>{{ $t->event?->name ?? '-' }}</td>
                <td class="{{ $t->type === 'income' ? 'income' : 'expense' }}">
                    {{ $t->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                </td>
                <td>Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                <td>{{ $t->recorder->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <p>Total Pemasukan: <span class="income">Rp {{ number_format($summary['total_income'], 0, ',', '.') }}</span></p>
        <p>Total Pengeluaran: <span class="expense">Rp {{ number_format($summary['total_expense'], 0, ',', '.') }}</span></p>
        <p><strong>Saldo: Rp {{ number_format($summary['balance'], 0, ',', '.') }}</strong></p>
    </div>
</body>
</html>
```

---

## SETUP PDF (barryvdh/laravel-dompdf)

```bash
composer require barryvdh/laravel-dompdf
```

Di controller, import:
```php
use Barryvdh\DomPDF\Facade\Pdf;
```

Tidak perlu konfigurasi tambahan — langsung bisa dipakai.

> **ponytail:** dompdf sudah cukup untuk laporan tabular sederhana seperti ini.
> Jangan pakai wkhtmltopdf atau headless Chrome hanya untuk tabel angka.

---

## RELASI KE USER (penting)

Phase ini butuh `auth()->user()->member` — pastikan relasi ini ada di `User` model:

```php
// app/Models/User.php
public function member(): HasOne
{
    return $this->hasOne(Member::class);
}
```

Dan saat pengurus login dan input transaksi, `recorded_by` otomatis terisi dari
member yang berelasi dengan user yang sedang login.

> Jika user superadmin belum punya record di tabel `members`, buat dulu via
> Member Management sebelum mencatat transaksi.

---

## ACCEPTANCE CRITERIA

Sebelum lanjut ke Phase 5, pastikan semua ini jalan:

- [ ] Catat transaksi pemasukan dan pengeluaran berhasil tersimpan
- [ ] `recorded_by` otomatis terisi dari member yang login — tidak bisa dimanipulasi user
- [ ] Saldo dihitung otomatis dari sum — tidak ada kolom saldo di DB
- [ ] Filter by tipe, event, dan rentang tanggal berfungsi
- [ ] Summary cards (pemasukan, pengeluaran, saldo) update sesuai filter aktif
- [ ] Transaksi tidak bisa diedit, hanya dihapus (audit trail)
- [ ] Upload bukti (foto/PDF) tersimpan di `storage/app/public/proofs`
- [ ] Export PDF menghasilkan file yang bisa didownload dengan data yang benar
- [ ] `number_format` rupiah tampil konsisten di seluruh view

---

## CATATAN UNTUK AGENT

- Saldo TIDAK disimpan di DB — selalu hitung dari transaksi (`sum()`)
- `restrictOnDelete()` di FK `recorded_by` — jangan ubah ke cascade, ini disengaja
- Clone query sebelum paginate untuk summary: `$filteredQuery = clone $query`
- Tidak ada route edit/update — ini by design, bukan yang terlupakan
- `Pdf::loadView()` bukan `PDF::` — perhatikan case (facade alias di config/app.php)
- Format rupiah: `number_format($amount, 0, ',', '.')` — titik sebagai pemisah ribuan

---

## NEXT PHASE

Setelah Phase 4 selesai, lanjut ke:
**Phase 5 — Inventory & Asset Module**
(CRUD aset, peminjaman, status available/borrowed/maintenance, relasi ke member & event)
