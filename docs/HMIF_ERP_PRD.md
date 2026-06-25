# PRD — HMIF ERP (Sistem Informasi Organisasi HMIF)
**Version:** 0.1.0  
**Tech Stack:** Laravel 11 + Blade + Tailwind CSS + MySQL  
**Scope:** MVP — 3 modul inti dengan relasi antar modul

---

## 1. Overview

HMIF ERP adalah sistem informasi berbasis web untuk mengelola operasional organisasi Himpunan Mahasiswa Teknik Informatika. Sistem ini dirancang agar data anggota, struktur organisasi, kegiatan/proker, keuangan, dan aset saling terhubung — bukan sekedar CRUD terpisah.

**Goal utama proyek ini:** Memahami pola ERP (relasi lintas modul, role-based access, audit trail) menggunakan Laravel sebagai entry point ke dunia Enterprise.

---

## 2. User Roles

| Role | Deskripsi |
|---|---|
| `superadmin` | Akses penuh semua modul |
| `pengurus` | Akses modul sesuai divisinya + view modul lain |
| `anggota` | View-only profil sendiri, daftar event, aset yang dipinjam |

---

## 3. Modul

### Modul 1 — Member Management

**Tujuan:** Menyimpan dan mengelola data seluruh anggota HMIF sebagai entitas pusat.

**Fitur:**
- CRUD data anggota (NIM, nama, angkatan, divisi, jabatan, status: aktif/alumni/non-aktif)
- Upload foto profil
- Filter & search by angkatan, divisi, status
- Riwayat jabatan (anggota bisa pernah jadi panitia/pengurus di periode berbeda)

**Relasi ke modul lain:**
- Satu anggota bisa terlibat di banyak event (pivot `event_members`)
- Satu anggota bisa pegang aset (relasi ke Inventory)
- Satu anggota punya satu jabatan dalam struktur org

---

### Modul 2 — Organizational Structure

**Tujuan:** Merepresentasikan hierarki HMIF per periode kepengurusan.

**Fitur:**
- Manajemen periode kepengurusan (tahun/semester)
- Struktur divisi (BPH, Divisi Akademik, Divisi Kreatif, dll)
- Assign anggota ke jabatan per periode
- Tampilan org chart (tree view sederhana di Blade)

**Relasi ke modul lain:**
- Setiap divisi punya proker di modul Event
- Ketua/PIC event harus anggota aktif di struktur

---

### Modul 3 — Event & Program Kerja

**Tujuan:** Melacak semua kegiatan dan program kerja organisasi dari planning sampai selesai.

**Fitur:**
- CRUD proker (nama, divisi penyelenggara, tanggal, deskripsi, status)
- Status pipeline: `draft` → `approved` → `running` → `done` → `cancelled`
- Assign PIC dan panitia dari daftar anggota
- Catatan evaluasi pasca-event

**Relasi ke modul lain:**
- Setiap event punya anggaran di modul Financial
- Setiap event bisa request aset dari modul Inventory
- PIC event = anggota aktif (FK ke member)

---

### Modul 4 — Financial Management

**Tujuan:** Mencatat pemasukan dan pengeluaran kas organisasi per event atau divisi.

**Fitur:**
- CRUD transaksi (tanggal, jenis: pemasukan/pengeluaran, nominal, keterangan)
- Relasi transaksi ke event (opsional — bisa juga transaksi umum kas organisasi)
- Saldo otomatis (hitung dari transaksi)
- Export laporan keuangan (PDF sederhana)
- Pencatat transaksi: anggota yang input (FK ke member)

**Relasi ke modul lain:**
- Setiap event bisa punya banyak transaksi
- Laporan keuangan bisa difilter per divisi/event

---

### Modul 5 — Inventory & Asset

**Tujuan:** Mengelola aset organisasi dan status peminjaman.

**Fitur:**
- CRUD aset (nama, kode aset, kondisi, jumlah)
- Peminjaman aset: siapa pinjam, untuk event apa, kapan kembali
- Status aset: `available` / `borrowed` / `maintenance`
- Notifikasi sederhana jika aset belum dikembalikan (flag di dashboard)

**Relasi ke modul lain:**
- Peminjam = anggota aktif (FK ke member)
- Peminjaman bisa dikaitkan ke event

---

## 4. Database Schema (Ringkasan)

```
users              → auth (role: superadmin/pengurus/anggota)
members            → data anggota (FK: user_id)
periods            → periode kepengurusan
divisions          → divisi organisasi (FK: period_id)
positions          → jabatan dalam divisi (FK: division_id, member_id)
events             → program kerja (FK: division_id, pic_member_id)
event_members      → pivot anggota ↔ event (sebagai panitia)
transactions       → keuangan (FK: event_id nullable, member_id)
assets             → daftar aset
asset_loans        → peminjaman (FK: asset_id, member_id, event_id nullable)
```

---

## 5. UI Pages (Blade)

| Halaman | Route |
|---|---|
| Dashboard (ringkasan semua modul) | `/dashboard` |
| Daftar & detail anggota | `/members` |
| Struktur organisasi | `/organization` |
| Daftar & detail event/proker | `/events` |
| Laporan keuangan | `/finance` |
| Daftar & peminjaman aset | `/inventory` |
| Manajemen user & role | `/settings/users` |

---

## 6. Non-Functional Requirements

- Auth menggunakan Laravel Breeze (session-based, bukan API)
- Role & permission menggunakan `spatie/laravel-permission`
- Semua form pakai CSRF token (default Laravel)
- Responsive menggunakan Tailwind CSS
- Soft delete untuk data anggota dan aset

---

## 7. Out of Scope (MVP)

- Notifikasi email/WhatsApp
- Mobile app
- Multi-organisasi (sistem ini hanya untuk 1 HMIF)
- Integrasi SSO kampus

---

## 8. Urutan Development

1. Setup Laravel + Breeze + Spatie Permission + Tailwind
2. Modul Member (fondasi, semua modul FK ke sini)
3. Modul Organizational Structure
4. Modul Event & Proker
5. Modul Financial
6. Modul Inventory
7. Dashboard agregasi + polish UI
