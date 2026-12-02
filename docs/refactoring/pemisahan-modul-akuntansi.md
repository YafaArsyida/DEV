# Refactoring Plan: Pemisahan Modul Keuangan dan Akuntansi

- Status: **IMPLEMENTED** (Tahap 1-5). Dokumen ini dipertahankan sebagai rencana/histori audit. Hasil akhir dan verifikasi ada di `docs/architecture/keuangan-akuntansi-separation.md`.
- Tanggal audit: 2026-12-01
- Tanggal implementasi/verifikasi akhir: 2026-12-02
- Metode: pembacaan repository, `php artisan route:list --json`, pencarian statis (`Select-String`/grep), dan inspeksi Git (`git show df7c30f`). Tidak ada database yang di-query, tidak ada HTTP request, tidak ada kode yang diubah pada tahap ini.
- Cakupan: route, controller, Livewire, Blade, service, model, sidebar, dan titik integrasi Keuangan–Akuntansi.

> Dokumen ini adalah rencana teknis. Pada tahap audit ini **tidak ada** file route/controller/Livewire/Blade/database yang dipindahkan atau diubah. Implementasi menunggu persetujuan.

---

## 1. Ringkasan Kondisi Saat Ini

Repository saat ini memiliki **dua permukaan Akuntansi yang berjalan paralel**:

1. **Akuntansi lama di dalam Keuangan** — prefix `/keuangan/akuntansi`, route name `keuangan.akuntansi.*`.
   - Berisi Konfigurasi Jurnal, Jurnal Detail (rusak), dan 7 keluarga laporan akuntansi (HTML + PDF).
   - Controller berada di `app/Http/Controllers/Keuangan/Akuntansi*.php`.
   - Livewire berada di `app/Http/Livewire/Keuangan/Akuntansi*` dengan alias `keuangan.akuntansi-*`.
   - Blade berada di `resources/views/keuangan/akuntansi/*`.
   - **Ini adalah implementasi yang masih berfungsi** (konfigurasi rekening dan laporan memakai data `akuntansi_jurnal`).

2. **Akuntansi baru** — prefix `/akuntansi`, route name `akuntansi.*`.
   - Dibuat pada commit `df7c30f` ("mereuse modul akuntansi di keuangan ke akuntansi").
   - Dashboard dan Kas & Bank memakai `App\Http\Controllers\Akuntansi\AkuntansiController` dengan **Blade demo statis** (data hardcoded, tanpa Livewire, tanpa database).
   - Konfigurasi, Jurnal, Buku Besar, dan 5 laporan **memakai ulang controller/livewire/Blade milik Keuangan**.
   - `/akuntansi/transaksi/pendapatan` dan `/akuntansi/transaksi/pengeluaran` memakai ulang halaman transaksi operasional Keuangan.

3. **Kondisi route terverifikasi** (`php artisan route:list --json`, total 149 route):
   - `keuangan.*`: 60 route.
   - `akuntansi.*`: 16 route.
   - Route terkait akuntansi seluruhnya: 32 route (16 lama di `keuangan.akuntansi.*` + 16 baru di `akuntansi.*`).
   - Middleware kedua kelompok **identik**: `web`, `App\Http\Middleware\Authenticate`, `App\Http\Middleware\MiddlewarePeran:SUPERADMIN,ADMIN,KEUANGAN,PETUGAS_PPDB`.

4. **Temuan struktural utama**:
   - Route `keuangan.akuntansi.*` masih aktif dan masih ditautkan dari sidebar Keuangan.
   - Tidak ada namespace `App\Http\Livewire\Akuntansi` (0 file). Seluruh komponen akuntansi masih di `App\Http\Livewire\Keuangan`.
   - Sebagian besar route `akuntansi.*` menunjuk ke controller `App\Http\Controllers\Keuangan\*`.
   - Blade laporan akuntansi sudah dibuat “dual-layout” secara kondisional:
     `@extends(request()->routeIs('akuntansi.*') ? 'template_akuntansi.v_template' : 'template_keuangan.v_template')`.
   - PDF laporan **hanya tersedia** di route `keuangan.akuntansi.*.pdf`; tombol cetak di Livewire masih meng-hardcode route tersebut sehingga laporan yang dibuka dari `/akuntansi` akan mengarah ke `/keuangan/akuntansi/.../pdf`.
   - Sidebar Keuangan masih memuat menu akuntansi (Konfigurasi Akuntansi + 5 laporan + laporan pendapatan/pengeluaran).
   - Sidebar Akuntansi memuat menu “Transaksi Pendapatan/Pengeluaran” yang sebenarnya halaman transaksi operasional Keuangan.

5. **Fitur target yang belum tersedia / perlu diverifikasi**:
   - **Neraca Saldo**: tidak ditemukan route, controller, Livewire, view, atau service (pencarian `neraca-saldo`, `neraca_saldo`, `trial balance` = 0 hasil).
   - **Daftar Akun (Chart of Accounts) sebagai halaman mandiri**: tidak ada route/halaman. CRUD rekening hanya tertanam di halaman Konfigurasi Jurnal melalui komponen `keuangan.akuntansi-rekening.*`.
   - **Jurnal Detail yang berfungsi**: route ada (`keuangan.akuntansi.jurnal-detail`) tetapi Blade `jurnal-detail.blade.php` meng-extend layout yang tidak ada (`template_machine.v_template`) dan memakai alias Livewire yang tidak sesuai.
   - **Kas & Bank fungsional**: halaman Ringkasan, Daftar, Mutasi, Transfer, Rekonsiliasi ada, tetapi semuanya demo statis (lihat `resources/views/akuntansi/kas-bank/*` dan `resources/views/akuntansi/partials/demo-notice.blade.php`).

6. **STATUS BELUM TERVERIFIKASI**:
   - Skema database aktual untuk `akuntansi_jurnal`, `akuntansi_jurnal_detail`, `akuntansi_rekening`, dan kolom `is_canceled` (tidak ada query DB).
   - Apakah `AkuntansiRekening::saldo_akhir()` benar-benar berjalan (memakai `is_canceled` yang tidak ada di `$fillable`).
   - Apakah `AkuntansiJurnalDetail::totalPendapatan()` berjalan (relasi `ms_akuntansi_rekening` tidak cocok dengan relasi `akuntansi_rekening`).
   - Apakah ada pemakai eksternal/bookmark terhadap URL `/keuangan/akuntansi/*` di luar repository.

---

## 2. Pemetaan Seluruh Route Lama (Akuntansi)

### 2.1 Route lama di bawah `/keuangan/akuntansi` (16 route)

| Route name | URI | Action |
| --- | --- | --- |
| `keuangan.akuntansi.konfigurasi` | `GET /keuangan/akuntansi/konfigurasi` | `Keuangan\AkuntansiKonfigurasiJurnal@index` |
| `keuangan.akuntansi.jurnal-detail` | `GET /keuangan/akuntansi/jurnal-detail` | `Keuangan\AkuntansiJurnalDetail@index` |
| `keuangan.akuntansi.laporan.jurnal-umum` | `GET /keuangan/akuntansi/laporan/jurnal-umum` | `Keuangan\AkuntansiLaporanJurnalUmum@index` |
| `keuangan.akuntansi.laporan.jurnal-umum.pdf` | `GET /keuangan/akuntansi/laporan/jurnal-umum/pdf` | `Keuangan\AkuntansiLaporanJurnalUmum@cetakPDF` |
| `keuangan.akuntansi.laporan.buku-besar` | `GET /keuangan/akuntansi/laporan/buku-besar` | `Keuangan\AkuntansiLaporanBukuBesar@index` |
| `keuangan.akuntansi.laporan.buku-besar.pdf` | `GET /keuangan/akuntansi/laporan/buku-besar/pdf` | `Keuangan\AkuntansiLaporanBukuBesar@cetakPDF` |
| `keuangan.akuntansi.laporan.neraca` | `GET /keuangan/akuntansi/laporan/neraca` | `Keuangan\AkuntansiLaporanNeraca@index` |
| `keuangan.akuntansi.laporan.neraca.pdf` | `GET /keuangan/akuntansi/laporan/neraca/pdf` | `Keuangan\AkuntansiLaporanNeraca@cetakPDF` |
| `keuangan.akuntansi.laporan.laba-rugi` | `GET /keuangan/akuntansi/laporan/laba-rugi` | `Keuangan\AkuntansiLaporanLabaRugi@index` |
| `keuangan.akuntansi.laporan.laba-rugi.pdf` | `GET /keuangan/akuntansi/laporan/laba-rugi/pdf` | `Keuangan\AkuntansiLaporanLabaRugi@cetakPDF` |
| `keuangan.akuntansi.laporan.pendapatan` | `GET /keuangan/akuntansi/laporan/pendapatan` | `Keuangan\AkuntansiLaporanPendapatan@index` |
| `keuangan.akuntansi.laporan.pendapatan.pdf` | `GET /keuangan/akuntansi/laporan/pendapatan/pdf` | `Keuangan\AkuntansiLaporanPendapatan@cetakPDF` |
| `keuangan.akuntansi.laporan.pengeluaran` | `GET /keuangan/akuntansi/laporan/pengeluaran` | `Keuangan\AkuntansiLaporanPengeluaran@index` |
| `keuangan.akuntansi.laporan.pengeluaran.pdf` | `GET /keuangan/akuntansi/laporan/pengeluaran/pdf` | `Keuangan\AkuntansiLaporanPengeluaran@cetakPDF` |
| `keuangan.akuntansi.laporan.arus-kas` | `GET /keuangan/akuntansi/laporan/arus-kas` | `Keuangan\AkuntansiLaporanArusKas@index` |
| `keuangan.akuntansi.laporan.arus-kas.pdf` | `GET /keuangan/akuntansi/laporan/arus-kas/pdf` | `Keuangan\AkuntansiLaporanArusKas@cetakPDF` |

Catatan: `keuangan.akuntansi.jurnal-detail` **rusak** (meng-extend `template_machine.v_template` yang tidak ada dan memakai alias `parameter.jenjang-tahun-ajar` / `laporan-rekapitulasi-keuangan.index`).

### 2.2 Route baru di bawah `/akuntansi` (16 route)

| Route name | URI | Action | Catatan |
| --- | --- | --- | --- |
| `akuntansi.dashboard` | `GET /akuntansi` | `Akuntansi\AkuntansiController@dashboard` | Blade demo statis |
| `akuntansi.kas-bank.ringkasan` | `GET /akuntansi/kas-bank/ringkasan` | `AkuntansiController@ringkasanSaldo` | Demo statis |
| `akuntansi.kas-bank.index` | `GET /akuntansi/kas-bank` | `AkuntansiController@daftarKasBank` | Demo statis |
| `akuntansi.kas-bank.mutasi` | `GET /akuntansi/kas-bank/mutasi` | `AkuntansiController@mutasiKasBank` | Demo statis |
| `akuntansi.kas-bank.transfer` | `GET /akuntansi/kas-bank/transfer` | `AkuntansiController@transferKasBank` | Demo statis |
| `akuntansi.kas-bank.rekonsiliasi` | `GET /akuntansi/kas-bank/rekonsiliasi` | `AkuntansiController@rekonsiliasiKasBank` | Demo statis |
| `akuntansi.pendapatan.index` | `GET /akuntansi/transaksi/pendapatan` | `Keuangan\TransaksiPendapatanLainnya@index` | **Reuse transaksi operasional Keuangan** |
| `akuntansi.pengeluaran.index` | `GET /akuntansi/transaksi/pengeluaran` | `Keuangan\TransaksiPengeluaran@index` | **Reuse transaksi operasional Keuangan** |
| `akuntansi.konfigurasi` | `GET /akuntansi/konfigurasi` | `Keuangan\AkuntansiKonfigurasiJurnal@index` | Reuse controller lama |
| `akuntansi.jurnal.index` | `GET /akuntansi/jurnal` | `Keuangan\AkuntansiLaporanJurnalUmum@index` | Laporan Jurnal Umum |
| `akuntansi.buku-besar.index` | `GET /akuntansi/buku-besar` | `Keuangan\AkuntansiLaporanBukuBesar@index` | Reuse controller lama |
| `akuntansi.laporan.pendapatan` | `GET /akuntansi/laporan/pendapatan` | `Keuangan\AkuntansiLaporanPendapatan@index` | Reuse controller lama |
| `akuntansi.laporan.pengeluaran` | `GET /akuntansi/laporan/pengeluaran` | `Keuangan\AkuntansiLaporanPengeluaran@index` | Reuse controller lama |
| `akuntansi.laporan.laba-rugi` | `GET /akuntansi/laporan/laba-rugi` | `Keuangan\AkuntansiLaporanLabaRugi@index` | Reuse controller lama |
| `akuntansi.laporan.neraca` | `GET /akuntansi/laporan/neraca` | `Keuangan\AkuntansiLaporanNeraca@index` | Reuse controller lama |
| `akuntansi.laporan.arus-kas` | `GET /akuntansi/laporan/arus-kas` | `Keuangan\AkuntansiLaporanArusKas@index` | Reuse controller lama |

Catatan penting:
- **Tidak ada route PDF** di namespace `akuntansi.*`. PDF hanya ada di `keuangan.akuntansi.*.pdf`.
- `akuntansi.jurnal.index` menampilkan **Laporan Jurnal Umum**, bukan halaman daftar/detail jurnal transaksional.
- `akuntansi.buku-besar.index` menampilkan laporan buku besar, bukan halaman “Buku Besar” per akun terpisah.

### 2.3 Route operasional Keuangan yang tidak dipindahkan (60 route)

Seluruh 60 route `keuangan.*` (dashboard, sistem, administrasi, tagihan, transaksi, laporan) tetap di modul Keuangan. Yang harus **dipindahkan keluar** hanyalah 16 route `keuangan.akuntansi.*` di atas. Daftar lengkap ada di hasil `php artisan route:list --json`; nama-nama kunci:

- Dashboard: `keuangan.dashboard`.
- Sistem: `keuangan.sistem.jenjang-tahun-ajar`, `.dokumen-administrasi`, `.pengguna-jenjang`.
- Administrasi: `keuangan.administrasi.penempatan-siswa`.
- Tagihan: `keuangan.tagihan.konfigurasi`, `.siswa` (+`.pdf`, `.detail-pdf`), `.jenis` (+`.pdf`, `.detail-pdf`).
- Transaksi: `keuangan.transaksi.tagihan-siswa` (+`.kuitansi`), `.tabungan-siswa` (+`.kuitansi`), `.edupay-siswa` (+`.kuitansi`), `.tabungan-pegawai` (+`.kuitansi`), `.edupay-pegawai` (+`.kuitansi`), `.pendapatan-lainnya` (+`.pdf`), `.pengeluaran` (+`.pdf`).
- Laporan: `keuangan.laporan.pembayaran.tagihan-siswa` (+`.pdf`), `keuangan.laporan.tagihan.siswa` (+`.pdf`), `keuangan.laporan.tagihan.kelas.pdf`, `keuangan.laporan.siswa.tabungan` (+`.pdf`, `.saldo.pdf`), `keuangan.laporan.siswa.edupay` (+`.pdf`, `.saldo.pdf`), `keuangan.laporan.pegawai.tabungan` (+`.pdf`, `.saldo.pdf`), `keuangan.laporan.pegawai.edupay` (+`.pdf`, `.saldo.pdf`), `keuangan.laporan.rekapitulasi-keuangan-siswa`.

---

## 3. Target Route Baru

Prefix `/akuntansi`, name `akuntansi.*`. Semua PDF/export mengikuti namespace akuntansi.

### 3.1 Route yang sudah ada dan dipertahankan (setelah perbaikan)

| Target route | Sumber / tindakan |
| --- | --- |
| `akuntansi.dashboard` | Tetap. Ganti isi demo statis dengan data nyata pada tahap terpisah. |
| `akuntansi.kas-bank.ringkasan` | Tetap. Masih demo sampai fitur kas/bank dibangun. |
| `akuntansi.kas-bank.index` | Tetap. Masih demo. |
| `akuntansi.kas-bank.mutasi` | Tetap. Masih demo. |
| `akuntansi.kas-bank.transfer` | Tetap. Masih demo. |
| `akuntansi.kas-bank.rekonsiliasi` | Tetap. Masih demo. |
| `akuntansi.konfigurasi.jurnal` | Ganti nama dari `akuntansi.konfigurasi` (alias sementara dipertahankan). |
| `akuntansi.jurnal.index` | Tetap. Menampilkan Jurnal Umum. |
| `akuntansi.laporan.buku-besar` | Ganti nama dari `akuntansi.buku-besar.index`. |
| `akuntansi.laporan.pendapatan` | Tetap. |
| `akuntansi.laporan.pengeluaran` | Tetap. |
| `akuntansi.laporan.laba-rugi` | Tetap. |
| `akuntansi.laporan.neraca` | Tetap. |
| `akuntansi.laporan.arus-kas` | Tetap. |

### 3.2 Route PDF baru (wajib, untuk menggantikan route PDF lama)

| Target route | URI target | Controller target |
| --- | --- | --- |
| `akuntansi.jurnal.pdf` | `GET /akuntansi/jurnal/pdf` | `Akuntansi\Laporan\JurnalUmumController@cetakPDF` |
| `akuntansi.laporan.buku-besar.pdf` | `GET /akuntansi/laporan/buku-besar/pdf` | `Akuntansi\Laporan\BukuBesarController@cetakPDF` |
| `akuntansi.laporan.neraca.pdf` | `GET /akuntansi/laporan/neraca/pdf` | `Akuntansi\Laporan\NeracaController@cetakPDF` |
| `akuntansi.laporan.laba-rugi.pdf` | `GET /akuntansi/laporan/laba-rugi/pdf` | `Akuntansi\Laporan\LabaRugiController@cetakPDF` |
| `akuntansi.laporan.pendapatan.pdf` | `GET /akuntansi/laporan/pendapatan/pdf` | `Akuntansi\Laporan\PendapatanController@cetakPDF` |
| `akuntansi.laporan.pengeluaran.pdf` | `GET /akuntansi/laporan/pengeluaran/pdf` | `Akuntansi\Laporan\PengeluaranController@cetakPDF` |
| `akuntansi.laporan.arus-kas.pdf` | `GET /akuntansi/laporan/arus-kas/pdf` | `Akuntansi\Laporan\ArusKasController@cetakPDF` |

### 3.3 Route target yang BELUM ADA implementasinya (jangan ditambahkan sebelum fitur dibangun)

| Target route | Status |
| --- | --- |
| `akuntansi.akun.index` | **BELUM ADA**. Belum ada halaman daftar akun mandiri; CRUD rekening masih di dalam Konfigurasi Jurnal. |
| `akuntansi.jurnal.detail` | **BELUM BERFUNGSI**. Route lama rusak; perlu view/Livewire baru atau perbaikan. |
| `akuntansi.laporan.neraca-saldo` | **BELUM ADA**. Tidak ada kode sama sekali. |
| `akuntansi.kas-bank.*` (fungsional) | **BELUM ADA**. Hanya demo statis. |

### 3.4 Route yang harus DIHAPUS dari namespace Akuntansi

| Route | Alasan |
| --- | --- |
| `akuntansi.pendapatan.index` | Transaksi pendapatan adalah operasional Keuangan. Akuntansi tidak boleh punya input transaksi kedua. Arahkan pengguna ke `keuangan.transaksi.pendapatan-lainnya`. |
| `akuntansi.pengeluaran.index` | Sama; arahkan ke `keuangan.transaksi.pengeluaran`. |

Saran transisi: ganti dengan `Route::redirect('/akuntansi/transaksi/pendapatan', '/keuangan/transaksi/pendapatan-lainnya', 301)` selama satu rilis, lalu hapus.

### 3.5 Backward compatibility route lama

Untuk mencegah bookmark/tautan lama error:
- Pertahankan `keuangan.akuntansi.*` sebagai **redirect** ke route `akuntansi.*` yang baru selama masa transisi, **atau** hapus langsung bila dipastikan tidak ada pemakai eksternal (BELUM TERVERIFIKASI).
- Alternatif aman: definisikan route lama dengan nama lama yang mengembalikan `redirect()->route('akuntansi...')`.

---

## 4. Daftar File Controller yang Dipindahkan

Semua controller akuntansi lama berada di `app/Http/Controllers/Keuangan/` dan **hanya direferensikan oleh `routes/web.php`** (terverifikasi: tidak ada referensi lain di `app/` maupun `resources/`).

| Komponen | Lokasi Sekarang | Target | Tindakan | Risiko |
| --- | --- | --- | --- | --- |
| Konfigurasi Jurnal | `app/Http/Controllers/Keuangan/AkuntansiKonfigurasiJurnal.php` | `app/Http/Controllers/Akuntansi/KonfigurasiJurnalController.php` | Pindah + ubah namespace ke `App\Http\Controllers\Akuntansi`, update `use` di route | Rendah (hanya route) |
| Jurnal Detail | `app/Http/Controllers/Keuangan/AkuntansiJurnalDetail.php` | `app/Http/Controllers/Akuntansi/JurnalDetailController.php` | Pindah, perbaiki view target (masih rusak) | Sedang (route lama rusak) |
| Laporan Jurnal Umum | `app/Http/Controllers/Keuangan/AkuntansiLaporanJurnalUmum.php` | `app/Http/Controllers/Akuntansi/Laporan/JurnalUmumController.php` | Pindah + namespace, update `Pdf::loadView` | Sedang |
| Laporan Buku Besar | `app/Http/Controllers/Keuangan/AkuntansiLaporanBukuBesar.php` | `app/Http/Controllers/Akuntansi/Laporan/BukuBesarController.php` | Pindah + namespace, update view path | Sedang |
| Laporan Neraca | `app/Http/Controllers/Keuangan/AkuntansiLaporanNeraca.php` | `app/Http/Controllers/Akuntansi/Laporan/NeracaController.php` | Pindah + namespace, update view path | Sedang |
| Laporan Laba Rugi | `app/Http/Controllers/Keuangan/AkuntansiLaporanLabaRugi.php` | `app/Http/Controllers/Akuntansi/Laporan/LabaRugiController.php` | Pindah + namespace, update view path | Sedang |
| Laporan Pendapatan | `app/Http/Controllers/Keuangan/AkuntansiLaporanPendapatan.php` | `app/Http/Controllers/Akuntansi/Laporan/PendapatanController.php` | Pindah + namespace, update view path | Sedang |
| Laporan Pengeluaran | `app/Http/Controllers/Keuangan/AkuntansiLaporanPengeluaran.php` | `app/Http/Controllers/Akuntansi/Laporan/PengeluaranController.php` | Pindah + namespace, update view path | Sedang |
| Laporan Arus Kas | `app/Http/Controllers/Keuangan/AkuntansiLaporanArusKas.php` | `app/Http/Controllers/Akuntansi/Laporan/ArusKasController.php` | Pindah + namespace, update view path | Sedang |
| Dashboard & Kas Bank (demo) | `app/Http/Controllers/Akuntansi/AkuntansiController.php` | `app/Http/Controllers/Akuntansi/DashboardController.php` + `app/Http/Controllers/Akuntansi/KasBank/KasBankController.php` | Pecah controller; **jangan hapus** view demo. Bisa ditunda. | Rendah |
| Akuntansi (unrouted methods) | `app/Http/Controllers/Akuntansi/AkuntansiController.php:39-62` (`pendapatan`, `pengeluaran`, `jurnalUmum`, `bukuBesar`, `laporanKeuangan`) | — | **Tidak dirutekan**. Jangan hapus pada tahap ini; dokumentasikan sebagai dead code yang dapat dibersihkan setelah route final. | Rendah |

Catatan: jika memilih pendekatan bertahap paling aman, **Phase 1 tidak memindahkan file**; cukup memindahkan route/prefix/name. Pemindahan namespace controller dilakukan pada Phase 2 setelah Phase 1 stabil.

---

## 5. Daftar Komponen Livewire yang Dipindahkan

Saat ini **tidak ada** `app/Http/Livewire/Akuntansi`. Seluruh komponen akuntansi ada di `App\Http\Livewire\Keuangan`.

| Komponen | Lokasi Sekarang | Target | Tindakan | Risiko |
| --- | --- | --- | --- | --- |
| Kelompok Rekening (Index/Create/Edit/Delete) | `app/Http/Livewire/Keuangan/AkuntansiKelompokRekening/{Index,Create,Edit,Delete}.php` | `app/Http/Livewire/Akuntansi/KelompokRekening/{...}.php` | Pindah + ubah namespace; alias lama `keuangan.akuntansi-kelompok-rekening.*` → `akuntansi.kelompok-rekening.*`; update `@livewire` | Sedang (alias berubah) |
| Rekening / Daftar Akun (Index/Create/Edit/Delete) | `app/Http/Livewire/Keuangan/AkuntansiRekening/{Index,Create,Edit,Delete}.php` | `app/Http/Livewire/Akuntansi/Rekening/{...}.php` | Pindah + ubah namespace; update view path & alias | Sedang |
| Laporan Jurnal Umum | `app/Http/Livewire/Keuangan/AkuntansiLaporanJurnalUmum/Index.php` | `app/Http/Livewire/Akuntansi/Laporan/JurnalUmum/Index.php` | Pindah; update route PDF ke `akuntansi.jurnal.pdf` | Sedang |
| Laporan Buku Besar | `app/Http/Livewire/Keuangan/AkuntansiLaporanBukuBesar/Index.php` | `app/Http/Livewire/Akuntansi/Laporan/BukuBesar/Index.php` | Pindah; update route PDF | Sedang |
| Laporan Neraca | `app/Http/Livewire/Keuangan/AkuntansiLaporanNeraca/Index.php` | `app/Http/Livewire/Akuntansi/Laporan/Neraca/Index.php` | Pindah; update route PDF | Sedang |
| Laporan Laba Rugi | `app/Http/Livewire/Keuangan/AkuntansiLaporanLabaRugi/Index.php` | `app/Http/Livewire/Akuntansi/Laporan/LabaRugi/Index.php` | Pindah; update route PDF | Sedang |
| Laporan Pendapatan | `app/Http/Livewire/Keuangan/AkuntansiLaporanPendapatan/Index.php` | `app/Http/Livewire/Akuntansi/Laporan/Pendapatan/Index.php` | Pindah; update route PDF | Sedang |
| Laporan Pengeluaran | `app/Http/Livewire/Keuangan/AkuntansiLaporanPengeluaran/Index.php` | `app/Http/Livewire/Akuntansi/Laporan/Pengeluaran/Index.php` | Pindah; update route PDF | Sedang |
| Laporan Arus Kas | `app/Http/Livewire/Keuangan/AkuntansiLaporanArusKas/Index.php` | `app/Http/Livewire/Akuntansi/Laporan/ArusKas/Index.php` | Pindah; update route PDF | Sedang |

### Komponen yang TIDAK dipindahkan (shared / digunakan silang)

| Komponen | Lokasi | Alasan |
| --- | --- | --- |
| `Parameter\*` (15 komponen) | `app/Http/Livewire/Keuangan/Parameter/` | Dipakai halaman Keuangan **dan** Akuntansi. Tetap di Keuangan. |
| `Widget\KartuJumlahJurnalPendapatan`, `KartuJumlahJurnalPengeluaran`, `KartuTransaksiJurnal`, `KartuJurnalDetail` | `app/Http/Livewire/Keuangan/Widget/` | Dipakai `resources/views/keuangan/dashboard.blade.php`. Tetap di Keuangan pada tahap ini; opsi relokasi ke Akuntansi dicatat sebagai kandidat Phase 4. |
| `Widget\KartuTransaksiPendapatanLainnya`, `KartuTransaksiPengeluaran` | `app/Http/Livewire/Keuangan/Widget/` | Ringkasan transaksi operasional; tetap Keuangan. |

### View Livewire yang ikut dipindahkan

| Lokasi Sekarang | Target |
| --- | --- |
| `resources/views/livewire/keuangan/akuntansi-kelompok-rekening/*` | `resources/views/livewire/akuntansi/kelompok-rekening/*` |
| `resources/views/livewire/keuangan/akuntansi-rekening/*` | `resources/views/livewire/akuntansi/rekening/*` |
| `resources/views/livewire/keuangan/akuntansi-laporan-jurnal-umum/*` | `resources/views/livewire/akuntansi/laporan/jurnal-umum/*` |
| `resources/views/livewire/keuangan/akuntansi-laporan-buku-besar/*` | `resources/views/livewire/akuntansi/laporan/buku-besar/*` |
| `resources/views/livewire/keuangan/akuntansi-laporan-neraca/*` | `resources/views/livewire/akuntansi/laporan/neraca/*` |
| `resources/views/livewire/keuangan/akuntansi-laporan-laba-rugi/*` | `resources/views/livewire/akuntansi/laporan/laba-rugi/*` |
| `resources/views/livewire/keuangan/akuntansi-laporan-pendapatan/*` | `resources/views/livewire/akuntansi/laporan/pendapatan/*` |
| `resources/views/livewire/keuangan/akuntansi-laporan-pengeluaran/*` | `resources/views/livewire/akuntansi/laporan/pengeluaran/*` |
| `resources/views/livewire/keuangan/akuntansi-laporan-arus-kas/*` | `resources/views/livewire/akuntansi/laporan/arus-kas/*` |

> Catatan: `resources/views/livewire/keuangan/akuntansi-mutasi-kas/*` dan `akuntansi-mutasi-bank/*` adalah **view yatim** — tidak ada controller/Livewire yang merujuknya (terverifikasi). Jangan dipindahkan; tandai untuk pembersihan terpisah.

---

## 6. Daftar Blade yang Dipindahkan

### 6.1 Halaman akuntansi fungsional (dari Keuangan)

| Komponen | Lokasi Sekarang | Target | Tindakan | Risiko |
| --- | --- | --- | --- | --- |
| Konfigurasi Jurnal | `resources/views/keuangan/akuntansi/konfigurasi-jurnal.blade.php` | `resources/views/akuntansi/konfigurasi/jurnal.blade.php` | Pindah; hapus `@extends` kondisional, gunakan `template_akuntansi.v_template`; update alias Livewire | Sedang |
| Jurnal Detail | `resources/views/keuangan/akuntansi/jurnal-detail.blade.php` | `resources/views/akuntansi/jurnal/detail.blade.php` | Pindah + **perbaiki** extend dan alias (saat ini rusak) | Tinggi (fitur belum berfungsi) |
| Laporan Jurnal Umum | `resources/views/keuangan/akuntansi/laporan-jurnal-umum.blade.php` | `resources/views/akuntansi/laporan/jurnal-umum.blade.php` | Pindah; extends tetap `template_akuntansi` | Sedang |
| Laporan Buku Besar | `resources/views/keuangan/akuntansi/laporan-buku-besar.blade.php` | `resources/views/akuntansi/laporan/buku-besar.blade.php` | Pindah | Sedang |
| Laporan Neraca | `resources/views/keuangan/akuntansi/laporan-neraca.blade.php` | `resources/views/akuntansi/laporan/neraca.blade.php` | Pindah | Sedang |
| Laporan Laba Rugi | `resources/views/keuangan/akuntansi/laporan-laba-rugi.blade.php` | `resources/views/akuntansi/laporan/laba-rugi.blade.php` | Pindah | Sedang |
| Laporan Pendapatan | `resources/views/keuangan/akuntansi/laporan-pendapatan.blade.php` | `resources/views/akuntansi/laporan/pendapatan.blade.php` | Pindah | Sedang |
| Laporan Pengeluaran | `resources/views/keuangan/akuntansi/laporan-pengeluaran.blade.php` | `resources/views/akuntansi/laporan/pengeluaran.blade.php` | Pindah | Sedang |
| Laporan Arus Kas | `resources/views/keuangan/akuntansi/laporan-arus-kas.blade.php` | `resources/views/akuntansi/laporan/arus-kas.blade.php` | Pindah | Sedang |

### 6.2 Blade PDF (report)

| Lokasi Sekarang | Target |
| --- | --- |
| `resources/views/reports/keuangan/akuntansi-laporan-jurnal-umum.blade.php` | `resources/views/reports/akuntansi/laporan-jurnal-umum.blade.php` |
| `resources/views/reports/keuangan/akuntansi-laporan-buku-besar.blade.php` | `resources/views/reports/akuntansi/laporan-buku-besar.blade.php` |
| `resources/views/reports/keuangan/akuntansi-laporan-neraca.blade.php` | `resources/views/reports/akuntansi/laporan-neraca.blade.php` |
| `resources/views/reports/keuangan/akuntansi-laporan-laba-rugi.blade.php` | `resources/views/reports/akuntansi/laporan-laba-rugi.blade.php` |
| `resources/views/reports/keuangan/akuntansi-laporan-pendapatan.blade.php` | `resources/views/reports/akuntansi/laporan-pendapatan.blade.php` |
| `resources/views/reports/keuangan/akuntansi-laporan-pengeluaran.blade.php` | `resources/views/reports/akuntansi/laporan-pengeluaran.blade.php` |
| `resources/views/reports/keuangan/akuntansi-laporan-arus-kas.blade.php` | `resources/views/reports/akuntansi/laporan-arus-kas.blade.php` |

Update `Pdf::loadView('reports.keuangan.akuntansi-...')` di setiap controller menjadi `reports.akuntansi....`. Alternatif minim risiko: biarkan view PDF di lokasi lama dan hanya ubah pemanggilan route; tetapi target struktur menyarankan pemindahan.

### 6.3 Blade modul Akuntansi baru (demo statis) — TIDAK dipindahkan

| File | Status | Catatan |
| --- | --- | --- |
| `resources/views/akuntansi/dashboard.blade.php` | Demo statis | Tidak ada Livewire; data hardcoded. |
| `resources/views/akuntansi/kas-bank/index.blade.php` | Demo statis | Data hardcoded. |
| `resources/views/akuntansi/kas-bank/ringkasan.blade.php` | Demo statis | Data hardcoded. |
| `resources/views/akuntansi/kas-bank/mutasi.blade.php` | Demo statis | Data hardcoded. |
| `resources/views/akuntansi/kas-bank/transfer.blade.php` | Demo statis | Data hardcoded. |
| `resources/views/akuntansi/kas-bank/rekonsiliasi.blade.php` | Demo statis | Data hardcoded. |
| `resources/views/akuntansi/jurnal/index.blade.php` | Demo statis, **tidak terpakai** | `akuntansi.jurnal.index` justru memakai controller lama. |
| `resources/views/akuntansi/buku-besar/index.blade.php` | Demo statis, **tidak terpakai** | `akuntansi.buku-besar.index` memakai controller lama. |
| `resources/views/akuntansi/laporan/index.blade.php` | Demo statis, **tidak terpakai** | Tidak ada route yang menuju view ini. |
| `resources/views/akuntansi/pendapatan/index.blade.php` | Demo statis, **tidak terpakai** | Route memakai transaksi Keuangan. |
| `resources/views/akuntansi/pengeluaran/index.blade.php` | Demo statis, **tidak terpakai** | Route memakai transaksi Keuangan. |
| `resources/views/akuntansi/partials/*` | Partial demo | Digunakan halaman demo. |

Jangan menghapus file demo pada tahap pemisahan; putuskan nanti setelah halaman fungsional siap.

### 6.4 Blade Keuangan yang harus disesuaikan (tidak dipindahkan)

| File | Tindakan |
| --- | --- |
| `resources/views/keuangan/transaksi/pendapatan-lainnya.blade.php` | Kembalikan `@extends` menjadi `template_keuangan.v_template` setelah route `akuntansi.pendapatan.index` dihapus. |
| `resources/views/keuangan/transaksi/pengeluaran.blade.php` | Kembalikan `@extends` menjadi `template_keuangan.v_template`. |
| `resources/views/template_keuangan/v_sidebar.blade.php` | Hapus menu akuntansi (lihat §9). |
| `resources/views/template_akuntansi/v_sidebar.blade.php` | Update route name, hapus menu transaksi operasional, tambah menu yang tersedia. |
| `resources/views/akuntansi/dashboard.blade.php` | Pastikan link shortcut tetap valid setelah rename route. |
| `resources/views/akuntansi/kas-bank/index.blade.php`, `ringkasan.blade.php` | Link ke `akuntansi.kas-bank.mutasi` / `buku-besar`; sesuaikan bila route buku besar berubah. |

---

## 7. Daftar Service dan Model yang Tetap Digunakan Bersama

Tidak ada perubahan database, model, relasi, atau format data pada tahap ini.

### Service shared (jangan dipindahkan pada tahap awal)

| File | Peran | Pemakai |
| --- | --- | --- |
| `app/Services/AccountingService.php` | Membuat/mengubah/reverse/delete jurnal + generate nomor (`JVymd-####`). Static methods. | 40+ call site di Livewire Keuangan (tagihan, tabungan, EduPay, pendapatan, pengeluaran), widget, SmartCanteen (dormant). **Jangan pindahkan** agar tidak memutus semua transaksi operasional. |
| `app/Services/Reports/AkuntansiLaporanJurnalUmumReportService.php` | Laporan jurnal umum. | Controller + Livewire akuntansi. |
| `app/Services/Reports/AkuntansiLaporanBukuBesarReportService.php` | Buku besar. | Controller + Livewire akuntansi. |
| `app/Services/Reports/AkuntansiLaporanNeracaReportService.php` | Neraca. | Controller + Livewire akuntansi. |
| `app/Services/Reports/AkuntansiLaporanLabaRugiReportService.php` | Laba rugi. | Controller + Livewire akuntansi. |
| `app/Services/Reports/AkuntansiLaporanPendapatanReportService.php` | Laporan pendapatan (jurnal). | Controller + Livewire akuntansi. |
| `app/Services/Reports/AkuntansiLaporanPengeluaranReportService.php` | Laporan pengeluaran (jurnal). | Controller + Livewire akuntansi. |
| `app/Services/Reports/AkuntansiLaporanArusKasReportService.php` | Arus kas. | Controller + Livewire akuntansi. |

Rekomendasi (opsional, Phase 3+): pindahkan hanya kelas `AkuntansiLaporan*ReportService` ke `app/Services/Reports/Akuntansi/` dengan namespace baru. Ini menambah churn tanpa nilai fungsional; **tidak wajib** untuk pemisahan modul.

### Model shared (jangan dipindahkan, jangan ubah)

| Model | Tabel | Peran |
| --- | --- | --- |
| `app/Models/AkuntansiJurnal.php` | `akuntansi_jurnal` | Header jurnal. PK `akuntansi_jurnal_id`. |
| `app/Models/AkuntansiJurnalDetail.php` | `akuntansi_jurnal_detail` | Baris debit/kredit. |
| `app/Models/AkuntansiRekening.php` | `akuntansi_rekening` | Chart of Accounts (kode, nama, posisi normal). |
| `app/Models/AkuntansiKelompokRekening.php` | `akuntansi_kelompok_rekening` | Kelompok rekening. |
| `app/Models/TransaksiPendapatanLainnya.php` | `transaksi_pendapatan_lainnya` | Transaksi operasional; menyimpan `akuntansi_jurnal_id`. |
| `app/Models/TransaksiPengeluaran.php` | `transaksi_pengeluaran` | Transaksi operasional; menyimpan `akuntansi_jurnal_id`. |

Model transaksi tagihan/tabungan/EduPay juga tetap di Keuangan. Jangan mengubah relasi `AkuntansiJurnal::akuntansi_jurnal_detail()` dan `AkuntansiJurnalDetail::akuntansi_rekening()`.

### Known issues model yang ditemukan (jangan diperbaiki dalam task ini)

- `AkuntansiRekening::saldo_akhir()` memakai kolom `is_canceled` yang tidak ada di `$fillable` — status kolom **BELUM TERVERIFIKASI**.
- `AkuntansiJurnalDetail::totalPendapatan()` memakai relasi `ms_akuntansi_rekening` yang tidak didefinisikan (relasi sebenarnya `akuntansi_rekening`).
- `AkuntansiJurnal` tidak mendeklarasikan `status` di `$fillable`, padahal `AccountingService::reverse()` menulis `status`. **BELUM TERVERIFIKASI** apakah kolom ada.

---

## 8. Daftar Referensi Route yang Harus Diperbarui

Semua referensi `keuangan.akuntansi.*` yang terverifikasi (di luar `storage/framework` dan cache):

| File | Baris | Isi | Perubahan |
| --- | --- | --- | --- |
| `resources/views/template_keuangan/v_sidebar.blade.php` | 47-51 | `route('keuangan.akuntansi.konfigurasi')` + `routeIs` | Hapus dari sidebar Keuangan |
| `resources/views/template_keuangan/v_sidebar.blade.php` | 275-288 | Laporan Pendapatan & Pengeluaran akuntansi | Hapus |
| `resources/views/template_keuangan/v_sidebar.blade.php` | 290-330 | Jurnal Umum, Buku Besar, Laba Rugi, Neraca, Arus Kas | Hapus |
| `app/Http/Livewire/Keuangan/AkuntansiLaporanJurnalUmum/Index.php` | 91 | `route('keuangan.akuntansi.laporan.jurnal-umum.pdf', ...)` | Ubah ke `akuntansi.jurnal.pdf` |
| `app/Http/Livewire/Keuangan/AkuntansiLaporanBukuBesar/Index.php` | 106 | `route('keuangan.akuntansi.laporan.buku-besar.pdf', ...)` | Ubah ke `akuntansi.laporan.buku-besar.pdf` |
| `app/Http/Livewire/Keuangan/AkuntansiLaporanNeraca/Index.php` | 66 | `route('keuangan.akuntansi.laporan.neraca.pdf', ...)` | Ubah ke `akuntansi.laporan.neraca.pdf` |
| `app/Http/Livewire/Keuangan/AkuntansiLaporanLabaRugi/Index.php` | 82 | `route('keuangan.akuntansi.laporan.laba-rugi.pdf', ...)` | Ubah ke `akuntansi.laporan.laba-rugi.pdf` |
| `app/Http/Livewire/Keuangan/AkuntansiLaporanPendapatan/Index.php` | 85 | `route('keuangan.akuntansi.laporan.pendapatan.pdf', ...)` | Ubah ke `akuntansi.laporan.pendapatan.pdf` |
| `app/Http/Livewire/Keuangan/AkuntansiLaporanPengeluaran/Index.php` | 84 | `route('keuangan.akuntansi.laporan.pengeluaran.pdf', ...)` | Ubah ke `akuntansi.laporan.pengeluaran.pdf` |
| `app/Http/Livewire/Keuangan/AkuntansiLaporanArusKas/Index.php` | 115 | `route('keuangan.akuntansi.laporan.arus-kas.pdf', ...)` | Ubah ke `akuntansi.laporan.arus-kas.pdf` |
| `resources/views/akuntansi/dashboard.blade.php` | 102, 135 | `akuntansi.kas-bank.ringkasan`, `akuntansi.jurnal.index` | Tetap valid; verifikasi setelah rename |
| `resources/views/akuntansi/kas-bank/index.blade.php` | 99, 103 | `akuntansi.kas-bank.mutasi`, `akuntansi.buku-besar.index` | Ubah `buku-besar.index` → `akuntansi.laporan.buku-besar` |
| `resources/views/akuntansi/kas-bank/ringkasan.blade.php` | 96 | `akuntansi.kas-bank.mutasi` | Tetap |
| `resources/views/akuntansi/partials/page-title.blade.php` | 19 | `akuntansi.dashboard` | Tetap |
| `resources/views/portal/index.blade.php` | 428 | `akuntansi.dashboard` | Tetap |
| `routes/web.php` | 21-31 | `use` controller akuntansi | Update ke namespace `Akuntansi` baru |
| `routes/web.php` | 789-909 | Grup `keuangan.akuntansi.*` | Hapus / jadikan redirect |
| `routes/web.php` | 911-1008 | Grup `akuntansi.*` | Rapikan, tambah PDF, hapus transaksi, rename |

Catatan: file cache `bootstrap/cache/livewire-components.php` dan `storage/framework/views/*` juga memuat alias lama, tetapi itu artefak generate. Jangan diedit manual; jalankan `php artisan optimize:clear`, `php artisan view:clear`, dan/atau `php artisan livewire:discover` setelah perubahan.

---

## 9. Daftar Sidebar yang Harus Diperbarui

### 9.1 Sidebar Keuangan — `resources/views/template_keuangan/v_sidebar.blade.php`

| Baris/Blok | Menu sekarang | Tindakan target |
| --- | --- | --- |
| 44-52 | “Administrasi” → “Konfigurasi Akuntansi” (`keuangan.akuntansi.konfigurasi`) | **Hapus**; pindah ke sidebar Akuntansi sebagai “Konfigurasi Jurnal”. |
| 177 | Judul “Laporan Akademik/Jenjang” | Ganti menjadi “Laporan”. |
| 274-288 | Laporan Pendapatan & Pengeluaran (akuntansi) | **Hapus** dari Keuangan (jika tetap perlu, arahkan ke laporan Keuangan). |
| 290-330 | “Laporan Akuntansi”: Jurnal Umum, Buku Besar, Laba Rugi, Neraca, Arus Kas | **Hapus**; pindah ke sidebar Akuntansi. |
| 332-355 | “sistem”: Akses Petugas, Kuitansi dan Surat | Pertahankan di Keuangan. |
| — | Menu “Sistem > Jenjang & Tahun Ajaran” | Masih dikomentari (baris 334-339). Aktifkan hanya setelah KI-02 diperbaiki; jangan aktifkan sekarang. |

Sidebar Keuangan target (sesuai §Target Sidebar):
- Ringkasan (`keuangan.dashboard`)
- Sistem: Jenjang & Tahun Ajaran*, Pengguna Jenjang, Dokumen Administrasi
- Administrasi: Penempatan Siswa
- Tagihan: Konfigurasi Tagihan, Tagihan Siswa, Jenis Tagihan
- Transaksi: Pembayaran/Tagihan Siswa, Tabungan Siswa, EduPay Siswa, Tabungan Pegawai, EduPay Pegawai, Pendapatan Lainnya, Pengeluaran
- Laporan: Pembayaran, Tagihan, Tabungan, EduPay, Rekapitulasi

`*` Jenjang & Tahun Ajaran saat ini rusak (KI-02); jangan ditampilkan aktif sampai diperbaiki.

### 9.2 Sidebar Akuntansi — `resources/views/template_akuntansi/v_sidebar.blade.php`

| Baris/Blok | Menu sekarang | Tindakan target |
| --- | --- | --- |
| 33-44 | Dashboard Akuntansi | Pertahankan. |
| 46-89 | Kas & Bank (Ringkasan, Daftar, Mutasi, Transfer, Rekonsiliasi) | Pertahankan, tetapi beri penanda “demo” sampai fungsional. |
| 91-110 | **Transaksi Pendapatan/Pengeluaran** | **Hapus** dari Akuntansi; transaksi operasional milik Keuangan. Bila perlu, beri tautan silang ke `keuangan.transaksi.*`. |
| 112-123 | Pengaturan → Konfigurasi Akuntansi (`akuntansi.konfigurasi`) | Ganti label “Konfigurasi Jurnal” dan route ke `akuntansi.konfigurasi.jurnal`. |
| 125-184 | Laporan Akuntansi: Pendapatan, Pengeluaran, Jurnal Umum, Buku Besar, Laba Rugi, Neraca, Arus Kas | Rapikan: Jurnal Umum (`akuntansi.jurnal.index`), Buku Besar (`akuntansi.laporan.buku-besar`), Laba Rugi, Neraca, Arus Kas, Pendapatan, Pengeluaran. |
| — | Daftar Akun | **Jangan tambahkan** sebelum halaman `akuntansi.akun.index` dibuat. |
| — | Jurnal Detail | **Jangan tambahkan** sebelum route/view berfungsi. |
| — | Neraca Saldo | **Jangan tambahkan** sebelum fitur dibuat. |
| — | Transfer/Rekonsiliasi | Tampilkan hanya sebagai demo dengan label jelas, atau sembunyikan sampai fungsional. |

Sidebar Akuntansi target (sesuai fitur yang tersedia):
- Ringkasan
- Kas & Bank: Ringkasan Saldo, Daftar Kas & Bank, Mutasi, Transfer, Rekonsiliasi (demo)
- Pengaturan: Konfigurasi Jurnal
- Pencatatan: Jurnal Umum, Buku Besar
- Laporan Keuangan: Neraca, Laba Rugi, Arus Kas, Pendapatan, Pengeluaran
- Belum ditampilkan: Daftar Akun, Jurnal Detail, Neraca Saldo

### 9.3 Navigasi lintas modul

- `resources/views/portal/index.blade.php:428` sudah mengarah ke `akuntansi.dashboard` — pertahankan.
- `resources/views/template_akuntansi/v_template.blade.php` memakai header “Akuntansi {app.name}” dan logo ke `akuntansi.dashboard` — pertahankan.
- `resources/views/template_keuangan/v_template.blade.php` memakai header “Keuangan {app.name}” — pertahankan.
- Pertimbangkan menambahkan tautan silang Keuangan ↔ Akuntansi di header/dropdown agar pengguna dapat berpindah modul tanpa kembali ke portal. Ini opsional dan tidak mengubah layout.

---

## 10. Risiko Perubahan

| ID | Risiko | Dampak | Mitigasi |
| --- | --- | --- | --- |
| R-01 | PDF laporan memakai route name hardcode `keuangan.akuntansi.*.pdf` | Tombol cetak error 500/RouteNotFound setelah route lama dihapus | Update 7 Livewire sebelum/saat menghapus route, atau sediakan alias route lama |
| R-02 | Alias Livewire berubah saat namespace dipindahkan | `@livewire('keuangan.akuntansi-*')` gagal resolve, halaman blank | Pindahkan komponen + view + string alias dalam satu commit; jalankan `livewire:discover`/`optimize:clear` |
| R-03 | Cache hasil generate (`bootstrap/cache`, `storage/framework/views`) | Perilaku lama tetap muncul | Jangan edit manual; bersihkan cache setelah deploy |
| R-04 | Sidebar Keuangan kehilangan akses laporan akuntansi sebelum sidebar Akuntansi siap | Pengguna tidak menemukan laporan | Update kedua sidebar dalam commit yang sama |
| R-05 | Halaman `/akuntansi/transaksi/*` dihapus | Bookmark/menu lama 404 | Gunakan redirect 301 ke route Keuangan |
| R-06 | Halaman demo statis disalahartikan sebagai fitur nyata | Ekspektasi salah, keputusan bisnis keliru | Pertahankan `demo-notice`, beri label di sidebar; jangan menambah menu baru ke halaman demo |
| R-07 | Route name `akuntansi.buku-besar.index` → `akuntansi.laporan.buku-besar` | Link internal putus | Update `resources/views/akuntansi/kas-bank/index.blade.php:103` dan sidebar; sediakan alias |
| R-08 | Perubahan pada `template_keuangan/v_sidebar.blade.php` | Semua halaman Keuangan terpengaruh | Perubahan hanya menghapus blok menu; uji render dashboard |
| R-09 | Tidak ada test suite | Regresi tidak terdeteksi otomatis | Lakukan checklist manual §13 |
| R-10 | `AkuntansiJurnalDetail::totalPendapatan()` dan `AkuntansiRekening::saldo_akhir()` sudah berpotensi rusak | Laporan bisa error/tidak akurat | Di luar scope; catat sebagai bug terpisah, jangan diperbaiki di task pemisahan |
| R-11 | Middleware role sama untuk dua modul | Tidak ada pemisahan hak akses Akuntansi | Untuk saat ini pertahankan; perubahan role butuh keputusan bisnis terpisah |
| R-12 | Model `AkuntansiJurnal` tidak mengisi `status` di `$fillable` | Reversal mungkin gagal menyimpan status | BELUM TERVERIFIKASI; jangan ubah tanpa cek DB |

---

## 11. Dependensi Antar-Modul

### 11.1 Keuangan → Akuntansi (pembentukan jurnal)

Transaksi operasional Keuangan memanggil `App\Services\AccountingService::create()` untuk membentuk jurnal otomatis. Titik integrasi terverifikasi:

| Alur Keuangan | File | Aksi jurnal |
| --- | --- | --- |
| Pendapatan lainnya | `app/Http/Livewire/Keuangan/TransaksiPendapatanLainnya/InputTransaksi.php` | Debit kas/bank (11001/11002), kredit rekening pendapatan; menyimpan `akuntansi_jurnal_id` |
| Pengeluaran | `app/Http/Livewire/Keuangan/TransaksiPengeluaran/InputTransaksi.php` | Debit rekening pengeluaran, kredit kas/bank; menyimpan `akuntansi_jurnal_id` |
| Penghapusan pendapatan/pengeluaran | `.../TransaksiPendapatanLainnya/Delete.php`, `.../TransaksiPengeluaran/Delete.php` | Reverse/delete jurnal |
| Tagihan siswa | `TagihanJenis/Manage.php`, `TagihanSiswa/{Create,Edit,Delete,Manage}.php` | Jurnal tagihan/pembayaran |
| Tabungan siswa | `TransaksiTabunganSiswa/{DataSiswa,Delete,Edit}.php`, `LaporanTabunganSiswa/Withdraw.php` | Mutasi tabungan & penarikan |
| EduPay siswa | `TransaksiEduPaySiswa/{DataSiswa,Delete,Edit}.php`, `LaporanEduPaySiswa/Withdraw.php` | Mutasi EduPay & penarikan |
| Tabungan/EduPay pegawai | `TransaksiTabunganPegawai/DataPegawai.php`, `TransaksiEduPayPegawai/DataPegawai.php` | Mutasi pegawai |
| Widget dashboard | `Keuangan/Widget/KartuTransaksi*.php`, `KartuJumlahJurnal*.php` | Read-only ringkasan jurnal |

**Implikasi:** `AccountingService` dan model jurnal bersifat **shared**. Jangan memindahkan/mengubahnya pada tahap pemisahan modul.

### 11.2 Akuntansi → Keuangan (baca data)

Laporan akuntansi membaca `akuntansi_jurnal` / `akuntansi_jurnal_detail` yang dihasilkan oleh transaksi Keuangan. Laporan **tidak** membuat transaksi baru. Filter memakai `ms_jenjang_id` dan `ms_tahun_ajaran_id` yang dikirim dari komponen parameter Keuangan (`keuangan.parameter.*`).

### 11.3 Akademik ↔ Keuangan (shared yang tidak boleh diputus)

- `app/Http/Livewire/Keuangan/Parameter/*` dipakai di hampir semua halaman Akademik dan Keuangan.
- `akademik.siswa.create/edit` dipakai di halaman Keuangan.
- `keuangan.pengguna.reset-password` dipakai PPDB admin.
- Ini berada di luar lingkup pemisahan akuntansi; jangan dipindahkan.

### 11.4 Dormant modules

- SmartCanteen memanggil `AccountingService` (tanpa route aktif). Jangan ubah signature service.
- KoperasiPintar/SmartPass tidak relevan untuk pemisahan ini.

---

## 12. Urutan Implementasi

Gunakan urutan berikut. Setiap fase harus dapat di-deploy dan diuji sendiri.

### Phase 0 — Persiapan (tanpa perubahan fungsional)
1. Buat backup/branch; catat `php artisan route:list --json` sebagai baseline.
2. Pastikan `php artisan optimize:clear` dijalankan di lingkungan kerja.
3. Tambahkan test manual checklist §13.

### Phase 1 — Konsolidasi route & sidebar (paling aman, tanpa pindah file)
1. Tambahkan grup route `akuntansi.*` lengkap (termasuk PDF baru) dengan controller lama yang sudah ada.
2. Hapus `route` transaksi di `/akuntansi/transaksi/*`; tambahkan redirect 301 ke `keuangan.transaksi.*`.
3. Ubah `keuangan.akuntansi.*` menjadi redirect ke `akuntansi.*` (atau hapus setelah verifikasi).
4. Update sidebar Keuangan (hapus menu akuntansi) dan sidebar Akuntansi (hapus transaksi, rapikan nama).
5. Update 7 route PDF hardcode di Livewire ke `akuntansi.*.pdf`.
6. Perbaiki `@extends` pada 2 view transaksi Keuangan menjadi `template_keuangan`.
7. Uji semua route dengan `php artisan route:list` dan checklist §13.

### Phase 2 — Pindahkan controller ke namespace `Akuntansi`
1. Buat `app/Http/Controllers/Akuntansi/` dan subfolder `Laporan/`.
2. Pindahkan 9 controller dari `Keuangan` ke struktur target; ubah namespace.
3. Update `use` di `routes/web.php`.
4. Perbaiki path `Pdf::loadView` bila view PDF ikut dipindah.
5. Uji semua endpoint HTML + PDF.

### Phase 3 — Pindahkan Livewire & view
1. Buat `app/Http/Livewire/Akuntansi/`.
2. Pindahkan 15 komponen (rekening, kelompok rekening, 7 laporan); ubah namespace.
3. Pindahkan view Livewire sesuai tabel §5.
4. Update semua `@livewire(...)` di Blade akuntansi.
5. Jalankan `php artisan livewire:discover` / `optimize:clear`; uji komponen.

### Phase 4 — Pindahkan Blade halaman & PDF
1. Pindahkan 9 halaman dari `keuangan/akuntansi` ke `akuntansi/...` (tabel §6.1).
2. Pindahkan 7 view PDF ke `reports/akuntansi` (tabel §6.2) dan update `loadView`.
3. Hapus `@extends` kondisional; gunakan `template_akuntansi.v_template` langsung.
4. Uji render halaman + cetak PDF.

### Phase 5 — Pembersihan (setelah stabil)
1. Hapus route alias `keuangan.akuntansi.*` yang sudah tidak dipakai.
2. Hapus/menghidangkan `resources/views/akuntansi/*` demo yang tidak terpakai, atau sambungkan ke fitur nyata.
3. Hapus view yatim `livewire/keuangan/akuntansi-mutasi-kas|bank`.
4. Bersihkan method `AkuntansiController` yang tidak dirutekan.
5. Perbarui AGENTS.md / docs modul.

### Phase 6 — Fitur baru (terpisah, butuh persetujuan)
1. Daftar Akun mandiri (`akuntansi.akun.index`).
2. Jurnal Detail fungsional (`akuntansi.jurnal.detail`).
3. Neraca Saldo (`akuntansi.laporan.neraca-saldo`).
4. Kas & Bank fungsional (ganti demo).
5. Hak akses khusus Akuntansi (bila dibutuhkan).

---

## 13. Checklist Pengujian Regresi

Jalankan minimal secara manual setelah setiap phase. Tidak ada test suite otomatis (`tests/` tidak ada).

### 13.1 Route & akses
- [ ] `php artisan route:list` sukses tanpa exception.
- [ ] Tidak ada route name duplikat (`akuntansi.*` vs `keuangan.akuntansi.*`).
- [ ] Login sebagai SUPERADMIN/ADMIN/KEUANGAN/PETUGAS_PPDB dapat membuka `/keuangan` dan `/akuntansi`.
- [ ] Role di luar daftar ditolak 403; tamu ditolak 401.
- [ ] Redirect lama `/keuangan/akuntansi/*` bekerja (bila dipilih strategi redirect).
- [ ] `/akuntansi/transaksi/pendapatan` dan `/akuntansi/transaksi/pengeluaran` mengarah ke transaksi Keuangan (redirect) atau 404 yang disengaja.

### 13.2 Keuangan (tidak boleh berubah)
- [ ] Dashboard Keuangan dan seluruh widget tampil.
- [ ] Tagihan: konfigurasi, daftar, jenis, PDF, detail PDF.
- [ ] Transaksi: tagihan siswa, tabungan siswa, EduPay siswa, tabungan pegawai, EduPay pegawai, pendapatan lainnya, pengeluaran.
- [ ] Kuitansi PDF setiap transaksi.
- [ ] Laporan pembayaran, tagihan, tabungan, EduPay, rekapitulasi + PDF.
- [ ] Sidebar Keuangan tidak lagi menampilkan menu akuntansi.
- [ ] Jurnal otomatis tetap terbentuk saat transaksi pendapatan/pengeluaran/tagihan/tabungan/EduPay dibuat (cek record `akuntansi_jurnal`).

### 13.3 Akuntansi
- [ ] Dashboard Akuntansi tampil (demo notice sesuai kondisi).
- [ ] Kas & Bank: ringkasan, daftar, mutasi, transfer, rekonsiliasi tampil (dan diberi label demo).
- [ ] Konfigurasi Jurnal: CRUD kelompok rekening + CRUD rekening berfungsi (create, edit, delete, search).
- [ ] Jurnal Umum: filter jenjang/tanggal, daftar jurnal, PDF.
- [ ] Buku Besar: filter rekening/jenjang/periode, PDF.
- [ ] Neraca, Laba Rugi, Pendapatan, Pengeluaran, Arus Kas: tampil + PDF.
- [ ] PDF yang dibuka dari halaman `/akuntansi` menghasilkan URL `/akuntansi/.../pdf` (bukan `/keuangan/akuntansi/...`).
- [ ] Sidebar Akuntansi tidak menautkan halaman kosong/rusak.
- [ ] Tidak ada menu “Transaksi Pendapatan/Pengeluaran” di Akuntansi.

### 13.4 Integrasi
- [ ] Input pendapatan di Keuangan menghasilkan jurnal dan muncul di Jurnal Umum Akuntansi.
- [ ] Input pengeluaran di Keuangan menghasilkan jurnal dan muncul di laporan Akuntansi.
- [ ] Pembayaran tagihan/tabungan/EduPay memengaruhi laporan akuntansi sesuai rekening.
- [ ] Filter `ms_jenjang_id` konsisten antara Keuangan dan Akuntansi.
- [ ] Reversal/delete transaksi memengaruhi jurnal (jika fitur tersedia).

### 13.5 Teknis
- [ ] `vendor/bin/pint --test` (opsional; hanya jika menyentuh PHP).
- [ ] `php artisan optimize:clear`, `php artisan view:clear`.
- [ ] Tidak ada error di `storage/logs/laravel.log` saat membuka halaman.
- [ ] Tidak ada referensi tersisa ke alias `keuangan.akuntansi-*` atau route `keuangan.akuntansi.*` selain redirect yang disengaja (gunakan `Select-String`).
- [ ] Tidak ada perubahan skema database / migration pada seluruh phase pemisahan.

---

## 14. Ringkasan Temuan Kunci (untuk tiket Git)

1. **Dua sumber kebenaran Akuntansi**: `keuangan.akuntansi.*` (fungsional) vs `akuntansi.*` (sebagian demo). Route `akuntansi.*` masih menunjuk controller/livewire Keuangan.
2. **Route PDF belum ada di namespace Akuntansi**, sementara Livewire meng-hardcode route PDF Keuangan.
3. **Sidebar Keuangan masih mengekspos menu Akuntansi**; sidebar Akuntansi mengekspos transaksi operasional Keuangan.
4. **Tidak ada namespace Livewire Akuntansi**; 15 komponen harus dipindahkan bersama view-nya.
5. **Blade akuntansi fungsional masih berada di `resources/views/keuangan/akuntansi`** dengan `@extends` kondisional.
6. **Fitur target belum lengkap**: Neraca Saldo, Daftar Akun mandiri, Jurnal Detail, dan Kas & Bank fungsional.
7. **Tidak ada perubahan database/relasi** yang diperlukan untuk pemisahan; service dan model tetap shared.
8. **Risiko terbesar**: putusnya tombol PDF dan alias Livewire saat pemindahan; mitigasi dengan urutan phase dan update referensi bersamaan.

---

## 15. File yang Diperiksa (bukti audit)

Route/config:
- `routes/web.php` (grup `keuangan` baris 470-909, grup `akuntansi` baris 916-1008).
- `php artisan route:list --json` (149 route; 60 `keuangan.*`, 16 `akuntansi.*`).

Controller:
- `app/Http/Controllers/Keuangan/AkuntansiJurnalDetail.php`
- `app/Http/Controllers/Keuangan/AkuntansiKonfigurasiJurnal.php`
- `app/Http/Controllers/Keuangan/AkuntansiLaporan{ArusKas,BukuBesar,JurnalUmum,LabaRugi,Neraca,Pendapatan,Pengeluaran}.php`
- `app/Http/Controllers/Akuntansi/AkuntansiController.php`

Livewire:
- `app/Http/Livewire/Keuangan/AkuntansiRekening/*` (4)
- `app/Http/Livewire/Keuangan/AkuntansiKelompokRekening/*` (4)
- `app/Http/Livewire/Keuangan/AkuntansiLaporan{JurnalUmum,BukuBesar,Neraca,LabaRugi,Pendapatan,Pengeluaran,ArusKas}/Index.php` (7)

Blade:
- `resources/views/keuangan/akuntansi/*` (9)
- `resources/views/akuntansi/*` (termasuk `dashboard`, `kas-bank/*`, `partials/*`)
- `resources/views/livewire/keuangan/akuntansi-*/*`
- `resources/views/reports/keuangan/akuntansi-*.blade.php` (7)
- `resources/views/template_keuangan/v_sidebar.blade.php`
- `resources/views/template_akuntansi/v_sidebar.blade.php`
- `resources/views/template_akuntansi/v_template.blade.php`
- `resources/views/portal/index.blade.php`

Service/model:
- `app/Services/AccountingService.php`
- `app/Services/Reports/AkuntansiLaporan*ReportService.php` (7)
- `app/Models/AkuntansiJurnal.php`, `AkuntansiJurnalDetail.php`, `AkuntansiRekening.php`, `AkuntansiKelompokRekening.php`

Integrasi:
- `app/Http/Livewire/Keuangan/TransaksiPendapatanLainnya/InputTransaksi.php`
- `app/Http/Livewire/Keuangan/TransaksiPengeluaran/InputTransaksi.php`
- `app/Http/Livewire/Keuangan/Widget/Kartu*Jurnal*.php`

Referensi tambahan:
- `docs/known-issues.md` (KI-02, KI-03, KI-05, KI-13).
- `docs/architecture/modules.md`.
- `git show --stat df7c30f`.
