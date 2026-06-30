# Panduan Penggunaan HMIF ERP

Selamat datang di sistem Enterprise Resource Planning (ERP) Himpunan Mahasiswa Teknik Informatika (HMIF). Panduan ini dirancang khusus untuk Anda (pengurus HMIF) agar dapat memahami dan menggunakan sistem ini untuk operasional himpunan sehari-hari.

## Daftar Isi
1. [Login ke Sistem](#1-login-ke-sistem)
2. [Mengenal Dashboard](#2-mengenal-dashboard)
3. [Mengelola Anggota](#3-mengelola-anggota)
4. [Mengelola Struktur Organisasi](#4-mengelola-struktur-organisasi)
5. [Mengelola Program Kerja (Proker)](#5-mengelola-program-kerja-proker)
6. [Mengelola Keuangan](#6-mengelola-keuangan)
7. [Mengelola Inventaris/Aset](#7-mengelola-inventarisaset)
8. [Pertanyaan Umum (FAQ)](#8-pertanyaan-umum-faq)

---

## 1. Login ke Sistem
Sebelum mulai mengelola data, Anda perlu masuk (login) ke dalam sistem menggunakan akun yang telah didaftarkan.

[screenshot: halaman-login]

1. Buka *browser* (disarankan Google Chrome atau Mozilla Firefox).
2. Kunjungi alamat URL sistem HMIF ERP.
3. Masukkan **Email** dan **Password** Anda pada formulir login yang tersedia.
4. Klik tombol kuning bertuliskan **LOG IN**.

> ⚠️ **Penting:** Jika Anda lupa password, silakan hubungi administrator (Superadmin) sistem HMIF untuk melakukan reset kata sandi Anda.

---

## 2. Mengenal Dashboard
Setelah berhasil masuk, Anda akan langsung diarahkan ke halaman **Dashboard**. Halaman ini adalah pusat ringkasan informasi organisasi.

[screenshot: halaman-dashboard]

1. **Summary Cards:** Di bagian atas, terdapat empat kotak ringkasan:
   - **Anggota Aktif:** Menunjukkan total anggota HMIF yang saat ini aktif.
   - **Proker Berjalan:** Menunjukkan total program kerja yang sedang berjalan.
   - **Saldo Kas:** Menunjukkan total uang kas HMIF saat ini (Pemasukan dikurangi Pengeluaran).
   - **Aset Dipinjam:** Menunjukkan total inventaris yang sedang tidak ada di sekre karena dipinjam.
2. **Peringatan Keterlambatan Aset:** Jika ada anggota yang belum mengembalikan barang lewat dari tanggal jatuh tempo, sistem akan otomatis menampilkan peringatan blok berwarna merah di bawah summary cards.
3. **Tabel Ringkasan:** Di bawahnya, Anda dapat melihat sekilas 5 Proker Aktif terakhir dan 5 Transaksi Terbaru tanpa perlu masuk ke menu masing-masing.
4. **Visualisasi Data (Grafik):** 
   - **Pemasukan vs Pengeluaran:** Membandingkan uang masuk dan keluar 6 bulan terakhir.
   - **Distribusi Status Proker:** Melihat perbandingan proker yang masih draft, berjalan, selesai, dsb.
   - **Distribusi Anggota per Divisi:** Menunjukkan sebaran anggota aktif di tiap divisi pada periode ini.
   - **Tren Saldo Kas:** Melihat pergerakan naik turun saldo himpunan dari waktu ke waktu.

---

## 3. Mengelola Anggota
Menu **Members** digunakan untuk mendata seluruh anggota HMIF. Data anggota sangat penting karena nantinya akan dipakai untuk kepanitiaan dan peminjaman barang.

[screenshot: halaman-members]

1. Buka menu **Members** di navigasi sebelah kiri.
2. Untuk menambah anggota, klik tombol **+ TAMBAH ANGGOTA**. Isi form yang disediakan (NIM, Nama, Angkatan, dsb) lalu simpan.
3. Untuk mengubah data, cari nama anggota di tabel, lalu klik tombol **Edit** pada baris anggota tersebut.
4. Anda bisa mencari anggota menggunakan kolom pencarian (Cari nama/NIM) dan menyaring berdasarkan status menggunakan *dropdown* (Semua Status).

> ⚠️ **Penting:** Status anggota menentukan keterlibatan mereka. Anggota bersatus **Aktif** bisa dilibatkan di proker/jabatan, sedangkan **Alumni** atau **Non-aktif** hanya sebagai riwayat pendataan.

---

## 4. Mengelola Struktur Organisasi
Menu **Organization** memuat informasi tentang masa kepengurusan, divisi, dan susunan pengurus/jabatan.

[screenshot: halaman-organization]

1. Masuk ke menu **Organization**. 
2. Pada tab **Periode**, klik tombol **+ Tambah Periode** untuk membuat kepengurusan baru (contoh: "Kepengurusan 2026/2027").
3. Anda bisa mengaktifkan suatu periode dengan tombol **Set Aktif**. 
4. Pada tab **Divisi**, klik **+ Tambah Divisi** untuk menambah divisi baru yang terikat pada periode aktif.
5. Pada tab **Jabatan**, klik **+ Tambah Jabatan** untuk menetapkan seorang anggota ke divisi tertentu beserta nama jabatannya (misal: Kepala Divisi Ristek).

> ⚠️ **Penting:** Hanya boleh ada **satu periode aktif** pada satu waktu. Mengaktifkan periode baru akan otomatis mematikan (non-aktif) periode sebelumnya, dan sistem (termasuk grafik dashboard) akan langsung berfokus pada periode yang baru Anda aktifkan.

---

## 5. Mengelola Program Kerja (Proker)
Menu **Events** memfasilitasi pencatatan proker, dari tahap perencanaan hingga evaluasi akhir.

[screenshot: halaman-events]

1. Buka menu **Events**.
2. Klik tombol **+ TAMBAH PROKER** untuk mendaftarkan acara baru.
3. Klik tombol **Detail** pada proker untuk melihat halaman spesifik proker tersebut. Di sana, Anda bisa klik **+ Tambah Panitia** untuk memasukkan anggota HMIF ke susunan kepanitiaan.
4. Proker memiliki siklus status yang saling berurutan: 
   - **Draft** (Perencanaan awal) → **Approved** (Disetujui) → **Running** (Sedang berjalan) → **Done** (Selesai) atau **Cancelled** (Dibatalkan).
5. Ubah status proker melalui tombol aksi (misal: **Mark as Approved** atau **Mark as Running**) di halaman detail proker.

> ⚠️ **Penting:** Saat Anda ingin mengubah status proker menjadi **Done** (Selesai), sistem mewajibkan Anda untuk mengisi **Evaluasi**. Proker tidak bisa dianggap selesai jika laporan evaluasinya belum diisi.

---

## 6. Mengelola Keuangan
Menu **Finance** adalah tempat mencatat arus uang masuk (pemasukan) dan keluar (pengeluaran) himpunan.

[screenshot: halaman-finance]

1. Buka menu **Finance**.
2. Untuk mencatat uang masuk, klik tombol **+ Catat Pemasukan**. Untuk mencatat uang keluar, klik tombol **+ Catat Pengeluaran**.
3. Di dalam form, Anda bisa mengaitkan transaksi tersebut dengan Proker tertentu jika dananya memang khusus acara tersebut.
4. Anda bisa melihat saldo total himpunan pada Summary Card di halaman ini maupun Dashboard.
5. Gunakan form *Filter* (Bulan, Jenis, Proker) untuk merapikan tampilan daftar transaksi, lalu tekan **Filter**.
6. Klik tombol **Export ke PDF** jika Anda butuh mencetak laporan keuangan. Hasil PDF akan menyesuaikan dengan filter yang sedang Anda aktifkan.

> ⚠️ **Penting:** Sistem ini menerapkan prinsip akuntansi ketat. Transaksi yang sudah dicatat **tidak bisa diedit**. Jika terjadi salah ketik atau salah input nominal, Anda harus menghapus transaksi tersebut dan mencatat ulang transaksi yang benar.

---

## 7. Mengelola Inventaris/Aset
Menu **Inventory** mendata seluruh barang inventaris di sekre HMIF beserta status peminjamannya.

[screenshot: halaman-inventory]

1. Buka menu **Inventory**.
2. Untuk mendata barang baru (misal: Proyektor, Kamera), klik **+ TAMBAH ASET**.
3. Jika ada anggota yang ingin meminjam barang, klik menu **Peminjaman Aset** dan catat siapa peminjamnya beserta tanggal jatuh temponya. Status ketersediaan barang tersebut akan otomatis menyesuaikan stoknya.
4. Untuk mengembalikan barang, buka detail barang yang dipinjam, lalu tekan aksi **Kembalikan**. Status barang akan kembali tersedia (*available*).

> ⚠️ **Penting:** Jika barang melewati tanggal batas pinjam (jatuh tempo) namun belum dikembalikan ke sekre, sistem otomatis akan menampilkan alert Peringatan Merah di Dashboard admin, agar bisa langsung ditindaklanjuti/ditagih. Aset juga tidak bisa dihapus jika masih ada yang meminjamnya.

---

## 8. Pertanyaan Umum (FAQ)

**Q: Kenapa saya tidak bisa edit transaksi keuangan?**  
A: Demi transparansi dan integritas laporan keuangan, sistem ini menolak perubahan pada data yang sudah jadi. Jika Anda melakukan kesalahan, silakan hapus transaksinya (terekam di riwayat penghapusan) dan masukkan data baru yang benar.

**Q: Bagaimana cara membuat periode kepengurusan baru?**  
A: Masuk ke menu **Organization**, klik tab **Periode**, lalu klik **+ Tambah Periode**. Setelah dibuat, jangan lupa klik **Set Aktif** agar periode tersebut menjadi periode yang berlaku saat ini.

**Q: Saya salah input data anggota, bagaimana cara memperbaikinya?**  
A: Masuk ke menu **Members**, cari nama anggota bersangkutan, dan klik tombol **Edit**. Anda dapat memperbaiki nama, NIM, foto profil, angkatan, maupun mengubah statusnya.

**Q: Saya klik tombol selesai/done di proker tapi ditolak oleh sistem, apa yang salah?**  
A: Anda belum mengisi laporan Evaluasi. Sistem mengunci fitur penyelesaian acara hingga evaluasi hasil kerja (baik positif maupun evaluasi negatif) dimasukkan demi menjamin kualitas laporan kegiatan.

**Q: Siapa yang bisa mengakses fitur-fitur tertentu di dalam sistem?**  
A: Sistem memiliki 3 hak akses utama:
- **Superadmin:** Bisa melakukan apapun, termasuk mengubah pengaturan periode organisasi.
- **Pengurus:** Bisa mengelola modul tertentu sesuai wewenangnya (misal: pengurus BPH bisa mencatat transaksi kas, mengurus inventaris).
- **Anggota:** Hanya bisa melihat (*view-only*) data secara terbatas dan tidak bisa mengubah/menghapus data organisasi.
