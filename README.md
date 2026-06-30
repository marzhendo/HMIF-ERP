# HMIF ERP — Sistem Informasi Organisasi Mahasiswa

> Enterprise Resource Planning berbasis web untuk Himpunan Mahasiswa Teknik Informatika (HMIF), dibangun dengan Laravel 11 + Blade + Tailwind CSS.

---

## Tentang Proyek

HMIF ERP adalah sistem informasi organisasi yang mengelola seluruh operasional HMIF dalam satu platform terintegrasi. Proyek ini dibangun sebagai portofolio untuk memahami pola pengembangan sistem ERP — khususnya relasi lintas modul, role-based access control, dan audit trail.

Yang membedakan sistem ini dari CRUD biasa adalah **keterhubungan antar modul**: satu data member menjadi anchor untuk event, keuangan, dan peminjaman aset. Perubahan di satu modul berdampak ke modul lain secara otomatis.

---

## Fitur Utama

### 🧑‍💼 Member Management
- CRUD data anggota dengan upload foto profil
- Filter by status (aktif / alumni / non-aktif) dan angkatan
- Soft delete — data tidak benar-benar terhapus dari database

### 🏛️ Organizational Structure
- Manajemen periode kepengurusan (hanya satu periode aktif di satu waktu)
- Struktur divisi dan jabatan per periode
- Org chart visual dengan grid responsif
- Eager loading untuk mencegah N+1 query

### 📋 Event & Program Kerja
- Status pipeline: `draft → approved → running → done → cancelled`
- Transisi status dengan validasi server-side (transisi tidak valid ditolak 403/422)
- Wajib mengisi evaluasi saat mark as done
- Manajemen susunan panitia via pivot table `event_members`
- Menggunakan `syncWithoutDetaching()` untuk mencegah duplikat panitia

### 💰 Financial Management
- Pencatatan transaksi pemasukan dan pengeluaran
- Saldo dihitung otomatis dari agregasi transaksi — tidak ada kolom saldo (prinsip akuntansi)
- Filter by tipe, event, dan rentang tanggal
- Summary cards yang mencerminkan data sesuai filter aktif
- Export laporan keuangan ke PDF dengan filter terusan
- Audit trail: transaksi tidak bisa diedit, hanya dihapus dan dibuat ulang

### 📦 Inventory & Asset
- CRUD aset dengan soft delete
- Sistem peminjaman: status aset berubah otomatis saat dipinjam/dikembalikan
- Menangani aset dengan quantity > 1 (status `borrowed` hanya kembali ke `available` jika semua loan aktif dikembalikan)
- Overdue detection: `scopeOverdue()` dan helper `isOverdue()` per loan
- Proteksi: aset tidak bisa dihapus jika masih ada loan aktif

### 📊 Dashboard
- Summary cards real-time: Anggota Aktif, Proker Berjalan, Saldo Kas, Aset Dipinjam
- Overdue alert otomatis jika ada aset melewati jatuh tempo
- Visualisasi data interaktif (Chart.js):
  - Bar chart: Pemasukan vs Pengeluaran (6 bulan terakhir)
  - Donut chart: Distribusi Status Proker
  - Bar chart: Distribusi Anggota per Divisi
  - Line chart: Tren Saldo Kas (Kumulatif)
- Tabel ringkasan 5 proker aktif dan 5 transaksi terbaru
- Greeting user + nama periode aktif di header

---

## Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | PHP 8.3 + Laravel 11 |
| Frontend | Blade Templating + Tailwind CSS |
| Database | MySQL (via Laragon) |
| Auth | Laravel Breeze (session-based) |
| RBAC | `spatie/laravel-permission` |
| PDF Export | `barryvdh/laravel-dompdf` |
| Chart | Chart.js (CDN) |

---

## Identitas Visual

Sistem menggunakan identitas visual HMIF: logo resmi di navbar dan halaman login, warna aksen kuning brand (`#F1CD50` / Tailwind `yellow-400`) untuk elemen interaktif (*active state*, tombol *primary*), dan *dynamic page title* per halaman.

---

## Arsitektur & Pola yang Diterapkan

**Role-Based Access Control**
Tiga role: `superadmin`, `pengurus`, `anggota`. Middleware Spatie diaplikasikan di level route group, bukan per controller method.

**Audit Trail Keuangan**
Tidak ada route `edit`/`update` untuk transaksi. Kesalahan input diselesaikan dengan hapus + catat ulang — mengikuti praktik pembukuan standar.

**Status Machine**
Event menggunakan `TRANSITIONS` map statis untuk mendefinisikan transisi yang valid per status. `canTransitionTo()` menjadi satu-satunya gate untuk perubahan status — tidak ada bypass via form biasa.

**Saldo sebagai Computed Value**
Saldo kas tidak disimpan sebagai kolom — selalu dihitung dari `SUM(income) - SUM(expense)`. Menghilangkan risiko inkonsistensi data.

**Eager Loading Konsisten**
Semua halaman yang menampilkan relasi menggunakan `->with([...])` untuk mencegah N+1 query. Diverifikasi manual selama development.

**Denormalisasi Terkontrol**
Status aset (`available`/`borrowed`) disimpan sebagai kolom untuk performa filter di index, tetapi selalu di-update secara sinkron di `AssetLoanController` saat loan dibuat atau dikembalikan.

---

## Schema Database

```
users              ──→ members (1:1)
periods            ──→ divisions (1:many)
divisions          ──→ positions (1:many)
positions          ──→ members (many:1)
divisions          ──→ events (1:many)
members            ──→ events (many:many via event_members)
events             ──→ transactions (1:many, nullable)
events             ──→ asset_loans (1:many, nullable)
members            ──→ transactions (1:many, recorded_by)
assets             ──→ asset_loans (1:many)
members            ──→ asset_loans (1:many)
```

---

## Cara Menjalankan

**Prasyarat:** PHP 8.2+, Composer, Node.js, MySQL (Laragon direkomendasikan)

```bash
# Clone repositori
git clone https://github.com/username/hmif-erp.git
cd hmif-erp

# Install dependencies
composer install
npm install && npm run build

# Setup environment
cp .env.example .env
php artisan key:generate

# Konfigurasi database di .env
# DB_DATABASE=hmif_erp

# Migrasi dan seeder
php artisan migrate
php artisan db:seed

# Storage link untuk upload file
php artisan storage:link

# Jalankan server
php artisan serve
```

**Default credentials setelah seeding:**
- Email: `admin@hmif.com`
- Password: `password`
- Role: `superadmin`

---

## Struktur Modul

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── MemberController.php
│   │   ├── OrganizationController.php
│   │   ├── PeriodController.php
│   │   ├── DivisionController.php
│   │   ├── PositionController.php
│   │   ├── EventController.php
│   │   ├── EventMemberController.php
│   │   ├── TransactionController.php
│   │   ├── AssetController.php
│   │   └── AssetLoanController.php
│   └── Requests/          # Form Request validation per aksi
└── Models/
    ├── Member.php
    ├── Period.php
    ├── Division.php
    ├── Position.php
    ├── Event.php
    ├── Transaction.php
    ├── Asset.php
    └── AssetLoan.php
```

---

## Panduan Pengguna

Untuk panduan penggunaan sistem (bukan untuk developer), lihat [USER_GUIDE.md](USER_GUIDE.md).

---

## Development Notes

Proyek ini dibangun menggunakan pendekatan **Spec Driven Development** dengan AI agent (Antigravity IDE). Setiap fase dimulai dengan PRD dan implementation plan yang diaudit sebelum eksekusi — memastikan arsitektur dipikirkan sebelum kode ditulis, bukan sebaliknya.

File `AGENTS.md` dan `SKILLS.md` di root proyek mendefinisikan konteks project dan pattern Laravel yang digunakan agent secara konsisten di seluruh fase.
