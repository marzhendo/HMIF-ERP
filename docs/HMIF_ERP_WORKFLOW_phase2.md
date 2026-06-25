# WORKFLOW: HMIF ERP — Phase 2: Organizational Structure Module
**Agent:** Claude / Gemini via Antigravity IDE  
**Prereq:** Phase 1 selesai (Member module + auth + role sudah jalan)

---

## CONTEXT

Modul ini merepresentasikan hierarki kepengurusan HMIF per periode.
Relasinya: satu Period punya banyak Division, satu Division punya banyak Position,
satu Position dipegang oleh satu Member.

Ini fondasi untuk modul Event (divisi menyelenggarakan proker) dan
Financial (proker punya anggaran per divisi).

---

## SCHEMA

### Migration: `periods`
```php
Schema::create('periods', function (Blueprint $table) {
    $table->id();
    $table->string('name');          // contoh: "Kepengurusan 2024/2025"
    $table->year('year_start');
    $table->year('year_end');
    $table->boolean('is_active')->default(false); // hanya 1 yang aktif
    $table->timestamps();
});
```

### Migration: `divisions`
```php
Schema::create('divisions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('period_id')->constrained()->cascadeOnDelete();
    $table->string('name');          // contoh: "BPH", "Divisi Akademik"
    $table->string('description')->nullable();
    $table->timestamps();
});
```

### Migration: `positions`
```php
Schema::create('positions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('division_id')->constrained()->cascadeOnDelete();
    $table->foreignId('member_id')->constrained()->cascadeOnDelete();
    $table->string('title');         // contoh: "Ketua", "Wakil Ketua", "Anggota"
    $table->timestamps();
});
```

> **ponytail:** 3 tabel terpisah lebih jelas daripada satu tabel `org_nodes`
> rekursif yang belum tentu dibutuhkan di skala ini.

---

## MODELS

### Period
```php
class Period extends Model
{
    protected $fillable = ['name', 'year_start', 'year_end', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function divisions(): HasMany
    {
        return $this->hasMany(Division::class);
    }

    // Helper: ambil period aktif, cached di query
    public static function active(): ?self
    {
        return static::where('is_active', true)->first();
    }
}
```

### Division
```php
class Division extends Model
{
    protected $fillable = ['period_id', 'name', 'description'];

    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    public function positions(): HasMany
    {
        return $this->hasMany(Position::class);
    }

    public function events(): HasMany   // dipakai Phase 3
    {
        return $this->hasMany(Event::class);
    }
}
```

### Position
```php
class Position extends Model
{
    protected $fillable = ['division_id', 'member_id', 'title'];

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
```

---

## CONTROLLERS

### PeriodController (resource)
Method yang dibutuhkan:
- `index()` — list semua period, badge "Aktif" untuk is_active = true
- `create()` / `store()` — form tambah period
- `edit()` / `update()` — edit nama/tahun
- `destroy()` — hapus period (cascade ke divisions & positions)
- `activate($id)` — set period ini jadi aktif, non-aktifkan yang lain

**Logika `activate()`:**
```php
public function activate(Period $period): RedirectResponse
{
    Period::where('is_active', true)->update(['is_active' => false]);
    $period->update(['is_active' => true]);

    return redirect()->route('organization.index')
        ->with('success', "Period '{$period->name}' sekarang aktif.");
}
```

### DivisionController (resource, nested di bawah period)
- `index($periodId)` — list divisi dalam period tertentu
- `create($periodId)` / `store()` — tambah divisi ke period
- `edit()` / `update()` — edit nama divisi
- `destroy()` — hapus divisi (cascade ke positions)

### PositionController (resource, nested di bawah division)
- `index($divisionId)` — list posisi dalam divisi (dengan nama member)
- `create($divisionId)` / `store()` — assign member ke jabatan
- `update()` — ganti member atau title
- `destroy()` — hapus posisi

---

## ROUTES

```php
// routes/web.php
Route::middleware(['auth'])->prefix('organization')->name('organization.')->group(function () {

    // Period
    Route::get('/', [PeriodController::class, 'index'])->name('index');
    Route::middleware('role:superadmin|pengurus')->group(function () {
        Route::resource('periods', PeriodController::class)->except(['index', 'show']);
        Route::patch('periods/{period}/activate', [PeriodController::class, 'activate'])
            ->name('periods.activate');

        // Division (nested)
        Route::resource('periods.divisions', DivisionController::class)
            ->except(['show'])
            ->shallow(); // ponytail: shallow nesting, hindari /periods/{p}/divisions/{d}/edit

        // Position (nested di division)
        Route::resource('divisions.positions', PositionController::class)
            ->except(['show'])
            ->shallow();
    });
});
```

---

## VIEWS (Blade)

### `organization/index.blade.php`
Tampilan utama — org chart sederhana untuk period aktif.

Layout yang direkomendasikan:
```
[ Period Aktif: Kepengurusan 2024/2025 ]  [Ganti Period ▼]

┌─────────────┐   ┌─────────────────┐   ┌──────────────────┐
│     BPH     │   │ Divisi Akademik │   │  Divisi Kreatif  │
│─────────────│   │─────────────────│   │──────────────────│
│ Ketua: Andi │   │ Ketua: Budi     │   │ Ketua: Cici      │
│ Wakil: ...  │   │ Anggota: ...    │   │ Anggota: ...     │
└─────────────┘   └─────────────────┘   └──────────────────┘
```

Implementasi dengan Tailwind grid:
```blade
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    @foreach($divisions as $division)
        <div class="border rounded-lg p-4">
            <h3 class="font-semibold text-lg mb-2">{{ $division->name }}</h3>
            @foreach($division->positions as $pos)
                <div class="flex justify-between text-sm py-1 border-b last:border-0">
                    <span class="text-gray-500">{{ $pos->title }}</span>
                    <span>{{ $pos->member->name }}</span>
                </div>
            @endforeach
            {{-- Tombol tambah posisi (superadmin/pengurus only) --}}
            @role('superadmin|pengurus')
            <a href="{{ route('organization.divisions.positions.create', $division) }}"
               class="text-xs text-blue-600 mt-2 inline-block">+ Tambah jabatan</a>
            @endrole
        </div>
    @endforeach
</div>
```

### `organization/periods/index.blade.php`
Tabel semua period + badge aktif + tombol "Jadikan Aktif".

### `organization/periods/create.blade.php` & `edit.blade.php`
Form sederhana: name, year_start, year_end.

### `organization/divisions/create.blade.php` & `edit.blade.php`
Form: name, description. Period sudah di-pass dari route.

### `organization/positions/create.blade.php` & `edit.blade.php`
Form: title (text input), member_id (select dari daftar member aktif).

---

## QUERY UNTUK ORG CHART (eager loading)

Di `OrganizationController@index` atau `PeriodController@index`:

```php
$activePeriod = Period::active();

$divisions = $activePeriod
    ? Division::where('period_id', $activePeriod->id)
        ->with(['positions.member'])  // eager load — hindari N+1
        ->get()
    : collect();
```

> **ponytail:** `with(['positions.member'])` sudah cukup untuk org chart.
> Jangan tambah `withCount` atau scope tambahan sampai dibutuhkan.

---

## VALIDATION (Form Requests)

### StorePeriodRequest
```php
public function rules(): array
{
    return [
        'name'       => 'required|string|max:100',
        'year_start' => 'required|digits:4|integer',
        'year_end'   => 'required|digits:4|integer|gte:year_start',
    ];
}
```

### StorePositionRequest
```php
public function rules(): array
{
    return [
        'member_id' => 'required|exists:members,id',
        'title'     => 'required|string|max:100',
    ];
}
```

---

## ACCEPTANCE CRITERIA

Sebelum lanjut ke Phase 3, pastikan semua ini jalan:

- [ ] Bisa buat period baru dan set sebagai aktif (hanya 1 aktif di satu waktu)
- [ ] Bisa tambah divisi ke dalam period
- [ ] Bisa assign member ke jabatan dalam divisi
- [ ] Org chart tampil benar di `/organization` untuk period aktif
- [ ] Eager loading jalan — tidak ada N+1 query (bisa cek dengan Laravel Debugbar)
- [ ] Route `periods.activate` bekerja dan update flag dengan benar
- [ ] Superadmin bisa CUD semua; anggota hanya bisa view
- [ ] Jika belum ada period aktif, halaman org chart tampil pesan kosong yang informatif

---

## TIPS UNTUK PEMULA LARAVEL

**Shallow nesting** — `->shallow()` di route resource berarti:
- `index`, `create`, `store` → nested: `/periods/{period}/divisions`
- `edit`, `update`, `destroy` → flat: `/divisions/{division}` (bukan `/periods/{period}/divisions/{division}`)
- Ini mencegah URL terlalu panjang dan menyederhanakan route generation di Blade

**`@role` directive** — dari Spatie, hanya muncul jika user punya role itu. Jangan
confused dengan `@can` (untuk permission spesifik). Di scope proyek ini, cukup pakai `@role`.

**`->shallow()`** vs **`->except(['show'])`** — keduanya bisa dikombinasikan.

---

## NEXT PHASE

Setelah Phase 2 selesai, lanjut ke:
**Phase 3 — Event & Program Kerja Module**
(CRUD proker, status pipeline draft→done, assign panitia dari member, relasi ke division)
