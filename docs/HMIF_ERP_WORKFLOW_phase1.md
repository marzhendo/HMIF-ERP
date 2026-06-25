# WORKFLOW: HMIF ERP — Phase 1: Project Setup & Member Module
**Agent:** Claude / Gemini via Antigravity IDE  
**Target Stack:** Laravel 11, Blade, Tailwind CSS, MySQL, Spatie Permission  
**Prereq:** PHP 8.2+, Composer, Node.js, MySQL running locally

---

## CONTEXT

Kamu adalah senior Laravel developer yang membantu membangun HMIF ERP — sistem informasi organisasi mahasiswa berbasis web. Sistem ini adalah ERP skala kecil dengan 5 modul yang saling berelasi: Member, Organization, Event, Finance, Inventory.

Fase ini mencakup:
1. Setup project Laravel dari awal
2. Instalasi dependency
3. Konfigurasi auth + role
4. Implementasi Modul Member (CRUD lengkap)

---

## CHECKLIST PHASE 1

### [ ] 1. Inisialisasi Project

```bash
composer create-project laravel/laravel hmif-erp
cd hmif-erp
```

Install dependencies:
```bash
composer require laravel/breeze spatie/laravel-permission
npm install -D tailwindcss @tailwindcss/forms
php artisan breeze:install blade
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
```

### [ ] 2. Konfigurasi Database

Edit `.env`:
```
DB_DATABASE=hmif_erp
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `hmif_erp` di MySQL, lalu:
```bash
php artisan migrate
```

### [ ] 3. Setup Role & Permission

Buat seeder `RoleSeeder`:
```php
// database/seeders/RoleSeeder.php
// Buat 3 role: superadmin, pengurus, anggota
// Assign semua permission ke superadmin
```

Jalankan seeder:
```bash
php artisan db:seed --class=RoleSeeder
```

### [ ] 4. Tambahkan HasRoles ke User Model

```php
// app/Models/User.php
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable {
    use HasRoles;
}
```

---

## SCHEMA: MEMBER MODULE

Buat migration untuk tabel `members`:

```php
Schema::create('members', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
    $table->string('nim', 20)->unique();
    $table->string('name');
    $table->string('angkatan', 4); // contoh: "2023"
    $table->string('division')->nullable(); // nama divisi saat ini
    $table->string('position')->nullable(); // jabatan saat ini
    $table->enum('status', ['aktif', 'alumni', 'non-aktif'])->default('aktif');
    $table->string('phone', 20)->nullable();
    $table->string('photo')->nullable(); // path file
    $table->softDeletes();
    $table->timestamps();
});
```

---

## IMPLEMENTASI: MEMBER MODULE

### Model

```php
// app/Models/Member.php
class Member extends Model {
    use SoftDeletes;
    
    protected $fillable = [
        'user_id', 'nim', 'name', 'angkatan',
        'division', 'position', 'status', 'phone', 'photo'
    ];
    
    // Relasi ke user (auth)
    public function user(): BelongsTo { ... }
    
    // Relasi ke events (pivot)
    public function events(): BelongsToMany { ... }
    
    // Relasi ke asset loans
    public function assetLoans(): HasMany { ... }
}
```

### Controller

Buat `MemberController` dengan method:
- `index()` — list semua anggota + filter by status/angkatan/division
- `create()` — form tambah anggota
- `store()` — validasi + simpan + upload foto
- `show($id)` — detail anggota
- `edit($id)` — form edit
- `update($id)` — update data
- `destroy($id)` — soft delete

Validasi di `store()` dan `update()`:
```php
$request->validate([
    'nim'      => 'required|string|max:20|unique:members,nim,' . $id,
    'name'     => 'required|string|max:100',
    'angkatan' => 'required|digits:4',
    'status'   => 'required|in:aktif,alumni,non-aktif',
    'photo'    => 'nullable|image|max:2048',
]);
```

### Routes

```php
// routes/web.php
Route::middleware(['auth', 'role:superadmin|pengurus'])->group(function () {
    Route::resource('members', MemberController::class);
});
```

### Views (Blade)

Buat views di `resources/views/members/`:
- `index.blade.php` — tabel anggota + search bar + filter dropdown + tombol tambah
- `create.blade.php` — form input
- `edit.blade.php` — form edit (reuse component form)
- `show.blade.php` — halaman detail anggota (foto, info, riwayat event)

---

## ACCEPTANCE CRITERIA

Sebelum lanjut ke Phase 2, pastikan semua ini berjalan:

- [ ] Login/logout berjalan via Breeze
- [ ] Role `superadmin`, `pengurus`, `anggota` sudah terbuat
- [ ] Akses `/members` redirect ke login jika belum auth
- [ ] CRUD member lengkap bisa dijalankan oleh superadmin
- [ ] Filter by status dan angkatan berfungsi di halaman index
- [ ] Upload foto tersimpan di `storage/app/public/photos`
- [ ] Soft delete — data tidak benar-benar terhapus dari DB
- [ ] Tampilan menggunakan Tailwind (minimal layout + table yang rapih)

---

## CATATAN UNTUK AGENT

- Gunakan Laravel resource controller (`php artisan make:controller MemberController --resource`)
- Gunakan Form Request untuk validasi (`php artisan make:request StoreMemberRequest`)
- Untuk upload foto, gunakan `Storage::disk('public')->put(...)` dan jalankan `php artisan storage:link`
- Jangan hardcode permission string, buat konstanta atau enum
- Setiap Blade view harus extend layout `layouts.app` yang sudah disediakan Breeze
- Middleware role menggunakan sintaks Spatie: `->middleware('role:superadmin|pengurus')`

---

## NEXT PHASE

Setelah Phase 1 selesai, lanjut ke:
**Phase 2 — Organizational Structure Module**
(periods, divisions, positions, org chart view)
