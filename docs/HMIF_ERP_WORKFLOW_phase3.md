# WORKFLOW: HMIF ERP — Phase 3: Event & Program Kerja Module
**Agent:** Claude / Gemini via Antigravity IDE  
**Prereq:** Phase 1 (Member) + Phase 2 (Org Structure) selesai dan jalan

---

## CONTEXT

Modul Event adalah titik temu semua modul lain:
- Diselenggarakan oleh **Division** (dari Phase 2)
- Dijalankan oleh **Member** sebagai PIC dan panitia (dari Phase 1)
- Punya **transaksi keuangan** (Phase 4)
- Bisa meminjam **aset** (Phase 5)

Status pipeline proker: `draft → approved → running → done → cancelled`

---

## SCHEMA

### Migration: `events`
```php
Schema::create('events', function (Blueprint $table) {
    $table->id();
    $table->foreignId('division_id')->constrained()->cascadeOnDelete();
    $table->foreignId('pic_member_id')->constrained('members')->nullOnDelete();
    $table->string('name');
    $table->text('description')->nullable();
    $table->date('start_date')->nullable();
    $table->date('end_date')->nullable();
    $table->enum('status', ['draft', 'approved', 'running', 'done', 'cancelled'])
          ->default('draft');
    $table->text('evaluation')->nullable(); // catatan pasca-event, diisi saat done
    $table->timestamps();
});
```

### Migration: `event_members` (pivot panitia)
```php
Schema::create('event_members', function (Blueprint $table) {
    $table->id();
    $table->foreignId('event_id')->constrained()->cascadeOnDelete();
    $table->foreignId('member_id')->constrained()->cascadeOnDelete();
    $table->string('role')->default('panitia'); // contoh: "panitia", "sie acara", "sie konsumsi"
    $table->timestamps();

    $table->unique(['event_id', 'member_id']); // satu member satu role per event
});
```

---

## MODELS

### Event
```php
class Event extends Model
{
    protected $fillable = [
        'division_id', 'pic_member_id', 'name', 'description',
        'start_date', 'end_date', 'status', 'evaluation',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    // Status constants — hindari typo string di seluruh codebase
    const STATUSES = ['draft', 'approved', 'running', 'done', 'cancelled'];

    // Valid transitions per status
    const TRANSITIONS = [
        'draft'     => ['approved', 'cancelled'],
        'approved'  => ['running', 'cancelled'],
        'running'   => ['done', 'cancelled'],
        'done'      => [],
        'cancelled' => [],
    ];

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function pic(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'pic_member_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'event_members')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    public function transactions(): HasMany  // dipakai Phase 4
    {
        return $this->hasMany(Transaction::class);
    }

    public function assetLoans(): HasMany    // dipakai Phase 5
    {
        return $this->hasMany(AssetLoan::class);
    }

    // Helper: cek apakah transisi status valid
    public function canTransitionTo(string $newStatus): bool
    {
        return in_array($newStatus, self::TRANSITIONS[$this->status] ?? []);
    }
}
```

---

## CONTROLLER

### EventController (resource)

```php
class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->with(['division', 'pic'])
            ->when(request('status'), fn($q, $v) => $q->where('status', $v))
            ->when(request('division_id'), fn($q, $v) => $q->where('division_id', $v))
            ->when(request('search'), fn($q, $v) =>
                $q->where('name', 'like', "%{$v}%")
            )
            ->latest()
            ->paginate(15);

        $divisions = Division::where('period_id', Period::active()?->id)->get();

        return view('events.index', compact('events', 'divisions'));
    }

    public function show(Event $event): View
    {
        $event->load(['division', 'pic', 'members']);
        return view('events.show', compact('event'));
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $event = Event::create($request->validated());

        return redirect()->route('events.show', $event)
            ->with('success', 'Program kerja berhasil dibuat.');
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->validated());

        return redirect()->route('events.show', $event)
            ->with('success', 'Program kerja berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        // Hanya event berstatus draft atau cancelled yang boleh dihapus
        abort_if(
            !in_array($event->status, ['draft', 'cancelled']),
            403,
            'Hanya event draft atau cancelled yang dapat dihapus.'
        );

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Program kerja dihapus.');
    }

    // Transisi status
    public function transition(Request $request, Event $event): RedirectResponse
    {
        $newStatus = $request->input('status');

        abort_unless($event->canTransitionTo($newStatus), 422, 'Transisi status tidak valid.');

        $data = ['status' => $newStatus];

        // Wajib isi evaluasi saat mark as done
        if ($newStatus === 'done') {
            $request->validate([
                'evaluation' => 'required|string|min:10',
            ]);
            $data['evaluation'] = $request->input('evaluation');
        }

        $event->update($data);

        return redirect()->route('events.show', $event)
            ->with('success', "Status diubah ke '{$newStatus}'.");
    }
}
```

### EventMemberController (kelola panitia)

```php
class EventMemberController extends Controller
{
    // Tambah panitia ke event
    public function store(Request $request, Event $event): RedirectResponse
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'role'      => 'required|string|max:100',
        ]);

        // attach() otomatis skip jika sudah ada (karena unique constraint)
        $event->members()->syncWithoutDetaching([
            $request->member_id => ['role' => $request->role]
        ]);

        return back()->with('success', 'Panitia berhasil ditambahkan.');
    }

    // Hapus panitia dari event
    public function destroy(Event $event, Member $member): RedirectResponse
    {
        $event->members()->detach($member->id);

        return back()->with('success', 'Panitia dihapus dari event.');
    }
}
```

---

## ROUTES

```php
Route::middleware(['auth'])->group(function () {

    // View untuk semua role
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

    // CUD hanya pengurus ke atas
    Route::middleware('role:superadmin|pengurus')->group(function () {
        Route::resource('events', EventController::class)
             ->except(['index', 'show']);

        // Transisi status
        Route::patch('/events/{event}/transition', [EventController::class, 'transition'])
             ->name('events.transition');

        // Kelola panitia
        Route::post('/events/{event}/members', [EventMemberController::class, 'store'])
             ->name('events.members.store');
        Route::delete('/events/{event}/members/{member}', [EventMemberController::class, 'destroy'])
             ->name('events.members.destroy');
    });
});
```

---

## FORM REQUESTS

### StoreEventRequest
```php
public function rules(): array
{
    return [
        'division_id'   => 'required|exists:divisions,id',
        'pic_member_id' => 'nullable|exists:members,id',
        'name'          => 'required|string|max:200',
        'description'   => 'nullable|string',
        'start_date'    => 'nullable|date',
        'end_date'      => 'nullable|date|after_or_equal:start_date',
    ];
}
```

### UpdateEventRequest
```php
// Sama dengan Store, tapi status tidak bisa diubah via form biasa
// Status hanya berubah via route transition
public function rules(): array
{
    return [
        'division_id'   => 'required|exists:divisions,id',
        'pic_member_id' => 'nullable|exists:members,id',
        'name'          => 'required|string|max:200',
        'description'   => 'nullable|string',
        'start_date'    => 'nullable|date',
        'end_date'      => 'nullable|date|after_or_equal:start_date',
    ];
}
```

---

## VIEWS (Blade)

### `events/index.blade.php`
```
[Search...] [Filter Status ▼] [Filter Divisi ▼]   [+ Tambah Proker]

┌─────────────────────────────────────────────────────────────────┐
│ Nama Proker       │ Divisi      │ PIC    │ Tanggal  │ Status    │
│───────────────────┼─────────────┼────────┼──────────┼───────────│
│ INFENTRA 2026     │ BPH         │ Andi   │ Des 2026 │ [draft]   │
│ Workshop Git      │ Div Akademik│ Budi   │ Jul 2026 │ [approved]│
└─────────────────────────────────────────────────────────────────┘
```

**Badge warna per status (Tailwind):**
```php
// ponytail: helper array, bukan class/method tersendiri
$statusColors = [
    'draft'     => 'bg-gray-100 text-gray-700',
    'approved'  => 'bg-blue-100 text-blue-700',
    'running'   => 'bg-yellow-100 text-yellow-700',
    'done'      => 'bg-green-100 text-green-700',
    'cancelled' => 'bg-red-100 text-red-700',
];
```

Taruh di controller sebagai `$statusColors` atau definisikan langsung di view.

### `events/show.blade.php`
Layout halaman detail event:

```
[Nama Event]                          Status: [running] → [Mark as Done]

Divisi: BPH    PIC: Andi    Tanggal: 10–12 Des 2026

Deskripsi:
...

--- Panitia ---
┌──────────────────────────────────┐
│ Nama Member    │ Role      │ [x] │
│ Budi           │ Sie Acara │ [x] │
│ Cici           │ Konsumsi  │ [x] │
└──────────────────────────────────┘
[+ Tambah Panitia]

--- Evaluasi (muncul jika status = done) ---
...
```

### Tombol transisi status di `show.blade.php`
```blade
@role('superadmin|pengurus')
@foreach(App\Models\Event::TRANSITIONS[$event->status] as $nextStatus)
    <form method="POST" action="{{ route('events.transition', $event) }}" class="inline">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="{{ $nextStatus }}">

        {{-- Jika next status adalah 'done', tampilkan modal/textarea evaluasi --}}
        @if($nextStatus === 'done')
            <button type="button" onclick="document.getElementById('modal-done').classList.remove('hidden')"
                    class="px-3 py-1 bg-green-600 text-white rounded text-sm">
                Mark as Done
            </button>
        @else
            <button type="submit"
                    class="px-3 py-1 bg-blue-600 text-white rounded text-sm">
                {{ ucfirst($nextStatus) }}
            </button>
        @endif
    </form>
@endforeach
@endrole

{{-- Modal evaluasi untuk mark as done --}}
<div id="modal-done" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <form method="POST" action="{{ route('events.transition', $event) }}"
          class="bg-white rounded-lg p-6 w-full max-w-md">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="done">
        <h3 class="font-semibold mb-3">Evaluasi Program Kerja</h3>
        <textarea name="evaluation" rows="4" required minlength="10"
                  placeholder="Tuliskan evaluasi singkat..."
                  class="w-full border rounded p-2 text-sm"></textarea>
        <div class="flex justify-end gap-2 mt-4">
            <button type="button"
                    onclick="document.getElementById('modal-done').classList.add('hidden')"
                    class="px-4 py-2 text-gray-600 text-sm">Batal</button>
            <button type="submit"
                    class="px-4 py-2 bg-green-600 text-white rounded text-sm">Simpan & Selesai</button>
        </div>
    </form>
</div>
```

> **ponytail:** modal ini pakai vanilla JS (classList toggle) — tidak perlu
> Alpine.js atau Livewire untuk interaksi sesederhana ini.

### `events/create.blade.php` & `edit.blade.php`
Form fields: name, division_id (select), pic_member_id (select, nullable),
description (textarea), start_date, end_date.

---

## SEEDER (opsional, untuk dev/testing)

```php
// database/seeders/EventSeeder.php
Event::create([
    'division_id'   => 1,
    'pic_member_id' => 1,
    'name'          => 'INFENTRA 2026',
    'description'   => 'Kompetisi dan seminar informatika tahunan HMIF.',
    'start_date'    => '2026-12-01',
    'end_date'      => '2026-12-03',
    'status'        => 'draft',
]);
```

---

## ACCEPTANCE CRITERIA

Sebelum lanjut ke Phase 4, pastikan semua ini jalan:

- [ ] CRUD event lengkap berjalan (create, edit, delete hanya draft/cancelled)
- [ ] Status pipeline berjalan: transisi valid diterima, transisi invalid ditolak 403/422
- [ ] Mark as Done wajib mengisi evaluasi (validasi server-side)
- [ ] Panitia bisa ditambah dan dihapus dari event (pivot `event_members`)
- [ ] Filter by status dan divisi berfungsi di halaman index
- [ ] Eager loading `with(['division', 'pic', 'members'])` di show — tidak ada N+1
- [ ] Anggota hanya bisa view; pengurus & superadmin bisa CUD + transisi
- [ ] Badge status tampil dengan warna yang benar

---

## CATATAN UNTUK AGENT

- `Event::TRANSITIONS` adalah map statis — jangan ganti dengan DB table kecuali diminta
- `syncWithoutDetaching()` di EventMemberController lebih aman dari `attach()` karena tidak error jika sudah ada
- Modal done pakai classList vanilla JS — jangan install Alpine.js hanya untuk ini
- `abort_if()` dan `abort_unless()` adalah helper Laravel — pakai ini, bukan throw Exception manual
- Kolom `evaluation` nullable di DB, tapi wajib diisi via validasi saat transisi ke `done`

---

## NEXT PHASE

Setelah Phase 3 selesai, lanjut ke:
**Phase 4 — Financial Management Module**
(transaksi kas, relasi ke event, laporan keuangan, export PDF)
