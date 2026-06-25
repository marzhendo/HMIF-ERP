# SKILLS.md — HMIF ERP Laravel Skills

Kumpulan skill cards yang digunakan agent saat mengerjakan modul tertentu.
Invoke secara eksplisit dengan menyebut nama skill, atau agent akan memilih
otomatis berdasarkan konteks task.

---

## SKILL: laravel-migration

**Invoke when:** membuat atau mengedit migration file

**Rules:**
- Gunakan `$table->foreignId('x_id')->constrained()->cascadeOnDelete()` untuk FK standar
- Gunakan `->nullOnDelete()` jika FK boleh null (contoh: `user_id` di members)
- Selalu tambah `$table->softDeletes()` untuk tabel: members, assets
- Selalu tambah `$table->timestamps()`
- Nama tabel: plural snake_case (`event_members`, `asset_loans`)
- Nama kolom enum: gunakan nilai bahasa Indonesia yang konsisten dengan PRD
  (contoh: status member = `aktif|alumni|non-aktif`)

**Example:**
```php
// BENAR — FK nullable dengan nullOnDelete
$table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

// BENAR — FK required dengan cascade
$table->foreignId('division_id')->constrained()->cascadeOnDelete();

// SALAH — jangan pakai unsigned integer manual
$table->unsignedBigInteger('member_id');
$table->foreign('member_id')->references('id')->on('members');
```

---

## SKILL: laravel-model

**Invoke when:** membuat atau mengedit Eloquent model

**Rules:**
- Gunakan `$fillable` bukan `$guarded = []`
- Definisikan relasi hanya yang dibutuhkan task saat ini (YAGNI)
- Gunakan `SoftDeletes` trait hanya untuk: `Member`, `Asset`
- Cast enum/status sebagai string, bukan PHP enum (biar simple)
- Jangan tambah accessor/mutator kecuali diminta

**Relasi yang sudah didefinisikan di PRD:**
```php
// Member
public function user(): BelongsTo        // FK: user_id
public function events(): BelongsToMany  // pivot: event_members
public function assetLoans(): HasMany    // FK: member_id

// Event
public function division(): BelongsTo   // FK: division_id
public function pic(): BelongsTo        // FK: pic_member_id → members
public function members(): BelongsToMany // pivot: event_members
public function transactions(): HasMany  // FK: event_id
public function assetLoans(): HasMany   // FK: event_id

// Asset
public function loans(): HasMany         // FK: asset_id
```

---

## SKILL: laravel-controller

**Invoke when:** membuat controller baru

**Rules:**
- Selalu gunakan resource controller (`--resource` flag)
- Gunakan Form Request untuk validasi (`--request` bisa manual, tapi pisahkan)
- Method `index()` harus support filter query string via `request()->query()`
- Gunakan `route model binding` di method `show`, `edit`, `update`, `destroy`
- Return ke Blade view dengan `view('module.action', compact('var'))`
- Flash message dengan `session()->flash('success', '...')` setelah CUD

**Boilerplate `store()` yang benar:**
```php
public function store(StoreMemberRequest $request): RedirectResponse
{
    $data = $request->validated();

    if ($request->hasFile('photo')) {
        $data['photo'] = $request->file('photo')
            ->store('photos', 'public');
    }

    Member::create($data);

    return redirect()->route('members.index')
        ->with('success', 'Anggota berhasil ditambahkan.');
}
```

---

## SKILL: laravel-blade

**Invoke when:** membuat atau mengedit Blade view

**Rules:**
- Semua view extend `layouts.app` (sudah disediakan Breeze)
- Gunakan Tailwind utility class — jangan inline style
- Form selalu punya `@csrf`
- Method spoofing untuk PUT/DELETE: `@method('PUT')` di dalam form
- Tampilkan flash message dari session di layout atau component
- Gunakan `$loop->index` bukan manual counter di @foreach
- Komponen Blade (`x-`) hanya jika dipakai 3+ tempat (ponytail: YAGNI)

**Struktur view per modul:**
```
resources/views/
├── members/
│   ├── index.blade.php   ← tabel + filter + tombol tambah
│   ├── create.blade.php  ← form
│   ├── edit.blade.php    ← form (reuse partials jika perlu)
│   └── show.blade.php    ← detail
```

**Flash message snippet (taruh di layouts/app.blade.php):**
```blade
@if(session('success'))
    <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
        {{ session('success') }}
    </div>
@endif
```

---

## SKILL: laravel-auth-role

**Invoke when:** menambah proteksi route atau cek permission

**Rules:**
- Proteksi route via middleware group, bukan per-controller method
- Gunakan sintaks Spatie: `->middleware('role:superadmin|pengurus')`
- Untuk cek di Blade: `@role('superadmin')` ... `@endrole`
- Jangan duplikasi cek role di controller jika sudah ada di route middleware
- `superadmin` punya akses semua — jangan hardcode exception di controller

**Route pattern yang benar:**
```php
// routes/web.php
Route::middleware(['auth'])->group(function () {

    // Semua role bisa lihat
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::get('/members/{member}', [MemberController::class, 'show'])->name('members.show');

    // Hanya superadmin & pengurus yang bisa CUD
    Route::middleware('role:superadmin|pengurus')->group(function () {
        Route::resource('members', MemberController::class)->except(['index', 'show']);
    });
});
```

---

## SKILL: laravel-file-upload

**Invoke when:** ada fitur upload foto atau dokumen

**Rules:**
- Simpan ke disk `public` via `Storage::disk('public')`
- Path tersimpan di DB adalah relative path (contoh: `photos/abc123.jpg`)
- Di Blade, akses dengan `asset(Storage::url($member->photo))`
- Jalankan `php artisan storage:link` sekali saat setup
- Validasi: `'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'`
- Hapus file lama saat update: `Storage::disk('public')->delete($oldPath)`

---

## SKILL: laravel-query-filter

**Invoke when:** membuat fitur search/filter di halaman index

**Rules:**
- Filter via query string, bukan session atau POST
- Gunakan Eloquent query chaining dengan `when()`
- Jangan bikin filter class/scope kecuali diminta

**Pattern:**
```php
// Controller index()
$members = Member::query()
    ->when(request('status'), fn($q, $v) => $q->where('status', $v))
    ->when(request('angkatan'), fn($q, $v) => $q->where('angkatan', $v))
    ->when(request('search'), fn($q, $v) =>
        $q->where('name', 'like', "%{$v}%")
          ->orWhere('nim', 'like', "%{$v}%")
    )
    ->latest()
    ->paginate(20);
```

**Di Blade, pertahankan filter saat paginasi:**
```blade
{{ $members->withQueryString()->links() }}
```
