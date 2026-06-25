# WORKFLOW: HMIF ERP — Phase 5: Inventory & Asset Module
**Agent:** Claude / Gemini via Antigravity IDE  
**Prereq:** Phase 1–4 selesai (Member, Org Structure, Event, Financial sudah jalan)

---

## CONTEXT

Modul terakhir — mengelola aset fisik organisasi (laptop, proyektor, kamera, dll)
dan mencatat siapa yang meminjam, untuk event apa, dan kapan dikembalikan.

Status aset berubah otomatis berdasarkan peminjaman aktif:
- Tidak ada peminjaman aktif → `available`
- Ada peminjaman aktif (belum dikembalikan) → `borrowed`
- Diset manual oleh pengurus → `maintenance`

> **ponytail:** status `available`/`borrowed` tidak perlu disimpan di kolom —
> bisa dihitung dari relasi loan aktif. Tapi untuk performa query index dan
> filter yang cepat, simpan sebagai kolom dan update saat loan berubah.
> Ini trade-off yang disengaja, bukan anti-pattern.

---

## SCHEMA

### Migration: `assets`
```php
Schema::create('assets', function (Blueprint $table) {
    $table->id();
    $table->string('code')->unique();        // contoh: "AST-001"
    $table->string('name');                  // contoh: "Laptop ASUS VivoBook"
    $table->string('category')->nullable();  // contoh: "Elektronik", "Furnitur"
    $table->integer('quantity')->default(1);
    $table->enum('condition', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
    $table->enum('status', ['available', 'borrowed', 'maintenance'])->default('available');
    $table->text('notes')->nullable();
    $table->softDeletes();
    $table->timestamps();
});
```

### Migration: `asset_loans`
```php
Schema::create('asset_loans', function (Blueprint $table) {
    $table->id();
    $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
    $table->foreignId('member_id')->constrained()->restrictOnDelete();
    $table->foreignId('event_id')->nullable()->constrained()->nullOnDelete();
    $table->date('borrowed_at');
    $table->date('due_date');
    $table->date('returned_at')->nullable(); // null = belum dikembalikan
    $table->text('notes')->nullable();
    $table->timestamps();
});
```

---

## MODELS

### Asset
```php
class Asset extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code', 'name', 'category', 'quantity',
        'condition', 'status', 'notes',
    ];

    const CONDITIONS = ['baik', 'rusak_ringan', 'rusak_berat'];
    const STATUSES   = ['available', 'borrowed', 'maintenance'];

    public function loans(): HasMany
    {
        return $this->hasMany(AssetLoan::class);
    }

    // Loan yang belum dikembalikan
    public function activeLoans(): HasMany
    {
        return $this->hasMany(AssetLoan::class)->whereNull('returned_at');
    }

    // Helper: apakah aset bisa dipinjam
    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }
}
```

### AssetLoan
```php
class AssetLoan extends Model
{
    protected $fillable = [
        'asset_id', 'member_id', 'event_id',
        'borrowed_at', 'due_date', 'returned_at', 'notes',
    ];

    protected $casts = [
        'borrowed_at'  => 'date',
        'due_date'     => 'date',
        'returned_at'  => 'date',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    // Scope: peminjaman yang belum dikembalikan
    public function scopeActive($query)
    {
        return $query->whereNull('returned_at');
    }

    // Scope: peminjaman yang sudah melewati due date
    public function scopeOverdue($query)
    {
        return $query->whereNull('returned_at')
                     ->whereDate('due_date', '<', today());
    }

    public function isOverdue(): bool
    {
        return is_null($this->returned_at) && $this->due_date->isPast();
    }
}
```

---

## CONTROLLERS

### AssetController (resource)

```php
class AssetController extends Controller
{
    public function index(): View
    {
        $assets = Asset::query()
            ->withCount(['activeLoans'])  // untuk tampil badge "dipinjam N"
            ->when(request('status'), fn($q, $v) => $q->where('status', $v))
            ->when(request('category'), fn($q, $v) => $q->where('category', $v))
            ->when(request('search'), fn($q, $v) =>
                $q->where('name', 'like', "%{$v}%")
                  ->orWhere('code', 'like', "%{$v}%")
            )
            ->latest()
            ->paginate(20);

        return view('inventory.index', compact('assets'));
    }

    public function show(Asset $asset): View
    {
        $asset->load(['activeLoans.member', 'activeLoans.event']);

        $loanHistory = $asset->loans()
            ->with(['member', 'event'])
            ->whereNotNull('returned_at')
            ->latest('returned_at')
            ->limit(10)
            ->get();

        return view('inventory.show', compact('asset', 'loanHistory'));
    }

    public function store(StoreAssetRequest $request): RedirectResponse
    {
        Asset::create($request->validated());

        return redirect()->route('inventory.index')
            ->with('success', 'Aset berhasil ditambahkan.');
    }

    public function update(UpdateAssetRequest $request, Asset $asset): RedirectResponse
    {
        // Jangan izinkan ubah status ke 'available' manual jika masih ada loan aktif
        if ($request->status === 'available' && $asset->activeLoans()->exists()) {
            return back()->withErrors([
                'status' => 'Aset masih dipinjam. Kembalikan dulu sebelum mengubah status.'
            ]);
        }

        $asset->update($request->validated());

        return redirect()->route('inventory.show', $asset)
            ->with('success', 'Aset berhasil diperbarui.');
    }

    public function destroy(Asset $asset): RedirectResponse
    {
        abort_if(
            $asset->activeLoans()->exists(),
            403,
            'Aset sedang dipinjam dan tidak dapat dihapus.'
        );

        $asset->delete();

        return redirect()->route('inventory.index')
            ->with('success', 'Aset dihapus.');
    }
}
```

### AssetLoanController

```php
class AssetLoanController extends Controller
{
    // Form pinjam aset
    public function create(Asset $asset): View
    {
        abort_unless($asset->isAvailable(), 403, 'Aset tidak tersedia untuk dipinjam.');

        $members = Member::where('status', 'aktif')->orderBy('name')->get(['id', 'name']);
        $events  = Event::whereIn('status', ['approved', 'running'])->orderBy('name')->get(['id', 'name']);

        return view('inventory.loan.create', compact('asset', 'members', 'events'));
    }

    public function store(StoreAssetLoanRequest $request, Asset $asset): RedirectResponse
    {
        abort_unless($asset->isAvailable(), 403, 'Aset tidak tersedia untuk dipinjam.');

        // Buat loan
        $asset->loans()->create($request->validated());

        // Update status aset
        $asset->update(['status' => 'borrowed']);

        return redirect()->route('inventory.show', $asset)
            ->with('success', 'Peminjaman aset berhasil dicatat.');
    }

    // Kembalikan aset
    public function returnAsset(AssetLoan $loan): RedirectResponse
    {
        abort_if($loan->returned_at !== null, 422, 'Aset ini sudah dikembalikan.');

        $loan->update(['returned_at' => today()]);

        // Cek apakah masih ada loan aktif lain untuk aset yang sama
        $stillBorrowed = $loan->asset->activeLoans()->exists();
        $loan->asset->update([
            'status' => $stillBorrowed ? 'borrowed' : 'available'
        ]);

        return redirect()->route('inventory.show', $loan->asset)
            ->with('success', 'Aset berhasil dikembalikan.');
    }
}
```

---

## ROUTES

```php
Route::middleware(['auth'])->prefix('inventory')->name('inventory.')->group(function () {

    // View — semua role
    Route::get('/', [AssetController::class, 'index'])->name('index');
    Route::get('/{asset}', [AssetController::class, 'show'])->name('show');

    // CUD aset + kelola loan — pengurus ke atas
    Route::middleware('role:superadmin|pengurus')->group(function () {
        Route::resource('assets', AssetController::class)
             ->except(['index', 'show'])
             ->names([
                 'create' => 'assets.create',
                 'store'  => 'assets.store',
                 'edit'   => 'assets.edit',
                 'update' => 'assets.update',
                 'destroy'=> 'assets.destroy',
             ]);

        // Peminjaman
        Route::get('/{asset}/loan/create', [AssetLoanController::class, 'create'])
             ->name('loan.create');
        Route::post('/{asset}/loan', [AssetLoanController::class, 'store'])
             ->name('loan.store');

        // Kembalikan
        Route::patch('/loans/{loan}/return', [AssetLoanController::class, 'returnAsset'])
             ->name('loan.return');
    });
});
```

---

## FORM REQUESTS

### StoreAssetRequest
```php
public function rules(): array
{
    return [
        'code'      => 'required|string|max:20|unique:assets,code',
        'name'      => 'required|string|max:200',
        'category'  => 'nullable|string|max:100',
        'quantity'  => 'required|integer|min:1',
        'condition' => 'required|in:baik,rusak_ringan,rusak_berat',
        'notes'     => 'nullable|string',
    ];
}
```

### StoreAssetLoanRequest
```php
public function rules(): array
{
    return [
        'member_id'   => 'required|exists:members,id',
        'event_id'    => 'nullable|exists:events,id',
        'borrowed_at' => 'required|date',
        'due_date'    => 'required|date|after_or_equal:borrowed_at',
        'notes'       => 'nullable|string',
    ];
}
```

---

## VIEWS (Blade)

### `inventory/index.blade.php`

```
[Search...] [Filter Status ▼] [Filter Kategori ▼]        [+ Tambah Aset]

┌────────────────────────────────────────────────────────────────────┐
│ Kode    │ Nama Aset          │ Kategori   │ Kondisi  │ Status      │
│─────────┼────────────────────┼────────────┼──────────┼─────────────│
│ AST-001 │ Laptop ASUS        │ Elektronik │ Baik     │ [available] │
│ AST-002 │ Proyektor Epson    │ Elektronik │ Baik     │ [borrowed]  │
│ AST-003 │ Meja Lipat (x5)    │ Furnitur   │ Baik     │ [available] │
└────────────────────────────────────────────────────────────────────┘
```

**Badge warna status:**
```php
$statusColors = [
    'available'   => 'bg-green-100 text-green-700',
    'borrowed'    => 'bg-yellow-100 text-yellow-700',
    'maintenance' => 'bg-red-100 text-red-700',
];
```

### `inventory/show.blade.php`

```
[AST-002] Proyektor Epson                    Status: [borrowed]

Kategori: Elektronik  |  Jumlah: 1  |  Kondisi: Baik

--- Sedang Dipinjam ---
┌──────────────────────────────────────────────────────────┐
│ Peminjam   │ Event      │ Tgl Pinjam │ Jatuh Tempo │     │
│ Budi       │ INFENTRA   │ 01/06/26   │ 05/06/26    │ [!] │ ← overdue badge
└──────────────────────────────────────────────────────────┘
[Catat Pengembalian]

--- Riwayat Peminjaman ---
┌──────────────────────────────────────────────────────────┐
│ Peminjam   │ Event      │ Dipinjam   │ Dikembalikan      │
│ Andi       │ Workshop   │ 10/05/26   │ 12/05/26          │
└──────────────────────────────────────────────────────────┘
```

**Overdue badge:**
```blade
@if($loan->isOverdue())
    <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded-full">
        Terlambat {{ today()->diffInDays($loan->due_date) }} hari
    </span>
@endif
```

**Tombol kembalikan:**
```blade
@role('superadmin|pengurus')
<form method="POST" action="{{ route('inventory.loan.return', $loan) }}">
    @csrf @method('PATCH')
    <button type="submit"
            onclick="return confirm('Konfirmasi pengembalian aset ini?')"
            class="text-sm px-3 py-1 bg-green-600 text-white rounded">
        Catat Pengembalian
    </button>
</form>
@endrole
```

### `inventory/loan/create.blade.php`
Form fields:
- `member_id` → select (member aktif)
- `event_id` → select nullable ("Tidak terkait event")
- `borrowed_at` → date input
- `due_date` → date input (min: borrowed_at)
- `notes` → textarea nullable

---

## DASHBOARD FLAG — OVERDUE ALERT

Tambahkan ini ke halaman `/dashboard` (Phase 6 polish):

```php
// Di DashboardController atau view composer
$overdueLoans = AssetLoan::overdue()
    ->with(['asset', 'member'])
    ->get();
```

```blade
@if($overdueLoans->isNotEmpty())
<div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
    <h3 class="font-semibold text-red-700 mb-2">
        ⚠ {{ $overdueLoans->count() }} aset belum dikembalikan (melewati jatuh tempo)
    </h3>
    @foreach($overdueLoans as $loan)
    <p class="text-sm text-red-600">
        {{ $loan->asset->name }} — dipinjam oleh {{ $loan->member->name }},
        jatuh tempo {{ $loan->due_date->format('d M Y') }}
        ({{ today()->diffInDays($loan->due_date) }} hari lalu)
    </p>
    @endforeach
</div>
@endif
```

---

## ACCEPTANCE CRITERIA

Sebelum lanjut ke Phase 6 (Dashboard), pastikan semua ini jalan:

- [ ] CRUD aset lengkap berjalan
- [ ] Soft delete aset — tidak bisa hapus yang sedang dipinjam
- [ ] Catat peminjaman hanya bisa untuk aset berstatus `available`
- [ ] Status aset otomatis berubah ke `borrowed` saat dipinjam
- [ ] Status aset otomatis kembali ke `available` saat dikembalikan
- [ ] `isOverdue()` dan scope `overdue()` berfungsi — badge tampil di show
- [ ] Riwayat peminjaman tampil di halaman detail aset (max 10 terakhir)
- [ ] Filter by status dan kategori berfungsi di index
- [ ] Dashboard flag overdue muncul jika ada loan yang melewati due date

---

## CATATAN UNTUK AGENT

- `restrictOnDelete()` di FK `member_id` — member tidak bisa dihapus jika punya riwayat loan
- `returned_at` null = masih dipinjam; tidak null = sudah kembali. Jangan tambah kolom boolean terpisah
- `today()` adalah helper Carbon Laravel — pakai ini, bukan `Carbon::today()` atau `now()->startOfDay()`
- Saat `returnAsset()`, selalu cek ulang `activeLoans()->exists()` sebelum set status `available` — handle edge case quantity > 1
- Kode aset (`code`) di-generate manual oleh pengurus — tidak perlu auto-increment kode

---

## NEXT PHASE

Setelah Phase 5 selesai, semua modul inti sudah jalan.
Lanjut ke:
**Phase 6 — Dashboard & Polish**
(aggregasi semua modul, overdue alerts, ringkasan proker aktif,
saldo kas, navigasi antar modul, UI consistency pass)
