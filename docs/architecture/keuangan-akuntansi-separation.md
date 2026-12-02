# Pemisahan Modul Keuangan dan Akuntansi

Dokumen ini adalah catatan hasil akhir refactoring Tahap 1-5 dan verifikasi Tahap 5.

- Tanggal verifikasi akhir: 2026-12-02
- Branch: `main`
- Metode: inspeksi kode, `php artisan route:list --json`, `php artisan optimize:clear`, `php -l`, authenticated read-only GET request melalui HTTP kernel Laravel, dan query baca-saja ke tabel jurnal.
- Tidak ada commit yang dibuat pada Tahap 5. Tidak ada migrasi, seeder, atau perubahan data yang dijalankan.

## A. Latar Belakang

Sebelum refactoring, Akuntansi hidup di dalam Keuangan:

- Route lama: `/keuangan/akuntansi/*` dengan nama `keuangan.akuntansi.*`.
- Controller: `App\Http\Controllers\Keuangan\Akuntansi*`.
- Livewire: `App\Http\Livewire\Keuangan\Akuntansi*` dengan alias `keuangan.akuntansi-*`.
- Blade: `resources/views/keuangan/akuntansi/*`.

Akibatnya ada dua permukaan Akuntansi yang berjalan paralel: implementasi lama di Keuangan dan permukaan baru `akuntansi.*` yang sebagian masih memakai ulang controller/Livewire/Blade Keuangan. Pemisahan dilakukan agar:

- Transaksi operasional dan pencatatan akuntansi tidak tercampur.
- Namespace, route, view, dan PDF Akuntansi mandiri.
- Integrasi jurnal tetap satu pintu melalui `AccountingService`.

## B. Tujuan Arsitektur

### Keuangan

Bertanggung jawab atas transaksi operasional sekolah:

- Tagihan siswa, jenis/kategori tagihan, konfigurasi tagihan.
- Pembayaran dan kuitansi.
- Tabungan siswa dan pegawai.
- EduPay siswa dan pegawai.
- Dashboard Keuangan dan laporan operasional Keuangan.

### Akuntansi

Bertanggung jawab atas pencatatan dan pelaporan akuntansi:

- Konfigurasi jurnal, rekening, dan kelompok rekening.
- Transaksi Pendapatan dan Transaksi Pengeluaran operasional (pindah dari Keuangan).
- Jurnal Umum dan halaman kompatibilitas Jurnal Detail.
- Buku Besar, Neraca, Laba Rugi, Pendapatan, Pengeluaran, Arus Kas.
- Laporan PDF Akuntansi.
- Dashboard Akuntansi dan halaman demo Kas & Bank.

## C. Struktur Folder

### Controller

```text
app/Http/Controllers/
├── Keuangan/                     # 21 controller operasional Keuangan
└── Akuntansi/                    # 14 controller Akuntansi
    ├── AkuntansiController.php
    ├── AkuntansiDashboard.php
    ├── AkuntansiDaftarKasBank.php
    ├── AkuntansiKonfigurasiJurnal.php
    ├── AkuntansiJurnalDetail.php
    └── Laporan/                  # 7 controller laporan + PDF
```

### Livewire

```text
app/Http/Livewire/
├── Keuangan/                     # 139 komponen, alias keuangan.*
└── Akuntansi/                    # 25 komponen, alias akuntansi.*
    ├── Rekening/
    ├── KelompokRekening/
    └── Laporan/
        ├── JurnalUmum/
        ├── BukuBesar/
        ├── Neraca/
        ├── LabaRugi/
        ├── Pendapatan/
        ├── Pengeluaran/
        └── ArusKas/
```

### Blade

```text
resources/views/
├── keuangan/                     # halaman operasional Keuangan
├── akuntansi/                    # 22 halaman Akuntansi
├── livewire/
│   ├── keuangan/
│   └── akuntansi/                # 15 view Livewire Akuntansi
└── reports/
    ├── keuangan/
    └── akuntansi/                # 7 template PDF Akuntansi
```

Layout: Keuangan memakai `template_keuangan.v_template`; Akuntansi memakai `template_akuntansi.v_template`.

## D. Integrasi

Alur integrasi:

```text
Transaksi Keuangan
  -> AccountingService::create/update/reverse/delete
  -> akuntansi_jurnal
  -> akuntansi_jurnal_detail
  -> Laporan Akuntansi (HTML dan PDF)
```

- `App\Services\AccountingService` tetap di lokasi lama dan tidak diubah pada Tahap 5.
- Format nomor jurnal dipertahankan: `JVYYMMDD-0001` (contoh data aktual: `JV261201-0002`).
- `AccountingService::create` memvalidasi minimal 2 detail, nominal > 0, posisi debit/kredit, dan keseimbangan debit-kredit.
- `Akuntansi\TransaksiPendapatanLainnya\InputTransaksi` dan `Akuntansi\TransaksiPengeluaran\InputTransaksi` memanggil service; widget Keuangan membaca `AkuntansiJurnalDetail`.
- Akuntansi kini memiliki halaman transaksi operasional `/akuntansi/transaksi/pendapatan-lainnya` dan `/akuntansi/transaksi/pengeluaran`; Keuangan hanya menyediakan redirect kompatibilitas.

## E. Route

- Akuntansi: prefix `/akuntansi`, nama `akuntansi.*`, 26 route.
- Keuangan: prefix `/keuangan`, nama `keuangan.*`, 60 route.
- Route laporan Akuntansi: `akuntansi.laporan.*` dan `akuntansi.jurnal.*`; seluruh PDF memakai nama `akuntansi.*.pdf`.
- Middleware kedua modul sama: `web`, `auth`, `peran:SUPERADMIN,ADMIN,KEUANGAN,PETUGAS_PPDB`.
- Total route saat verifikasi: 159 (keuangan 60, akuntansi 26, ppdb 37, akademik 19, lainnya 17).
- Tidak ada route name duplikat dan tidak ada URI+method duplikat pada hasil `route:list`.

### Kompatibilitas

16 route `keuangan.akuntansi.*` sengaja dipertahankan:

- `keuangan.akuntansi.konfigurasi` -> redirect 302 ke `akuntansi.konfigurasi.jurnal`.
- `keuangan.akuntansi.laporan.*` (HTML dan PDF) -> redirect 302 ke route `akuntansi.*` yang setara, query string diteruskan.
- `keuangan.akuntansi.jurnal-detail` -> tetap endpoint nyata yang merender `akuntansi.jurnal.detail`.

Redirect dipertahankan karena belum ada bukti bahwa URL lama tidak dipakai bookmark/integrasi eksternal. Jangan menghapusnya tanpa persetujuan.

## F. Livewire

- Namespace: `App\Http\Livewire\Akuntansi`.
- Alias otomatis: `akuntansi.rekening.*`, `akuntansi.kelompok-rekening.*`, `akuntansi.laporan.*.index`.
- View: `resources/views/livewire/akuntansi/...`.
- Halaman Akuntansi memakai `@livewire('akuntansi....')`; tidak ada `<livewire:...>`.
- Filter laporan tetap memakai komponen bersama Keuangan: `keuangan.parameter.informasi-tahun-ajar` dan `keuangan.parameter.jenjang`.
- Event yang dipakai: `parameterUpdated` (filter -> komponen laporan), `refreshAkuntansiRekening` dan `refreshAkuntansiKelompokRekening` (CRUD -> index), `openNewTab` (buka PDF), serta event browser `alertify-success`, `alertify-error`, dan event modal.
- Tidak ada registrasi `Livewire::component()` manual; alias mengandalkan auto-discovery Livewire 2.

## G. Alur Jurnal

1. Pengguna menyimpan transaksi di halaman Keuangan.
2. `InputTransaksi` memulai transaksi database.
3. `AccountingService::create()` membuat header `akuntansi_jurnal` dan detail `akuntansi_jurnal_detail`.
4. ID jurnal disimpan pada transaksi sumber.
5. Update transaksi memanggil `AccountingService::update()`; pembatalan/penghapusan mengikuti mekanisme yang sudah ada (`reverse()`/`delete()`).
6. Laporan Akuntansi membaca jurnal dan detail melalui report service masing-masing.
7. PDF memakai report service yang sama dengan halaman HTML, sehingga filter dan data konsisten.

## H. Kompatibilitas

Yang dipertahankan:

- 16 route `keuangan.akuntansi.*`.
- Route `keuangan.akuntansi.jurnal-detail` sebagai halaman kompatibilitas.
- Komponen filter `keuangan.parameter.*` sebagai dependensi bersama.
- `AccountingService` dan model jurnal sebagai integrasi bersama.

Yang dihapus pada Tahap 5 (setelah terbukti tidak dipakai):

- `resources/views/livewire/keuangan/akuntansi-mutasi-bank/index.blade.php`.
- `resources/views/livewire/keuangan/akuntansi-mutasi-kas/index.blade.php`.
- Method `AkuntansiController` yang tidak dirutekan dan/atau menunjuk view yang sudah tidak ada (`dashboard`, `daftarKasBank`, `bukuBesar`, `pendapatan`, `pengeluaran`, `jurnalUmum`, `laporanKeuangan`).

## I. Hasil Pengujian

### Route dan struktur

| Pengujian | Hasil | Keterangan |
| --- | --- | --- |
| `php artisan route:list --json` | Lulus | 156 route; 23 `akuntansi.*`; 60 `keuangan.*`; tidak ada duplikasi nama/URI |
| Namespace controller Akuntansi | Lulus | Seluruh route `akuntansi.*` menunjuk `App\Http\Controllers\Akuntansi\*` |
| Alias Livewire Akuntansi | Lulus | Semua alias `akuntansi.*` yang dipakai halaman berhasil di-resolve saat render |
| View/PDF path | Lulus | Seluruh `view()` dan `Pdf::loadView()` controller/Livewire Akuntansi menemukan file |
| `php -l` | Lulus | Tidak ada syntax error pada controller Akuntansi dan `routes/web.php` |
| `php artisan optimize:clear` | Lulus | Cache route/view/config dibersihkan |

### Halaman (authenticated read-only GET)

| Halaman | Hasil |
| --- | --- |
| `/akuntansi` | 200 |
| `/akuntansi/kas-bank`, `/ringkasan`, `/mutasi`, `/transfer`, `/rekonsiliasi` | 200 |
| `/akuntansi/konfigurasi` | 200 |
| `/akuntansi/jurnal` | 200 |
| `/akuntansi/laporan/{buku-besar,pendapatan,pengeluaran,laba-rugi,neraca,arus-kas}` | 200 |
| `/keuangan` | 200 |
| `/keuangan/tagihan/{jenis,konfigurasi,siswa}` | 200 |
| `/keuangan/transaksi/{tagihan-siswa,tabungan-siswa,edupay-siswa,edupay-pegawai,tabungan-pegawai,pendapatan-lainnya,pengeluaran}` | 200 |
| `/keuangan/laporan/{siswa.edupay,siswa.tabungan,pegawai.edupay,pegawai.tabungan,pembayaran.tagihan-siswa,tagihan.siswa,rekapitulasi-keuangan-siswa}` | 200 |
| `/keuangan/sistem/jenjang-tahun-ajar` | 500 (KI-02 lama, bukan regresi refactoring) |

### Redirect kompatibilitas

| URL | Hasil |
| --- | --- |
| `/keuangan/akuntansi/konfigurasi` | 302 -> `/akuntansi/konfigurasi` |
| `/keuangan/akuntansi/laporan/*` | 302 -> route `akuntansi.laporan.*` |
| `/keuangan/akuntansi/laporan/*/pdf?query` | 302 -> route PDF Akuntansi, query diteruskan |
| `/akuntansi/transaksi/pendapatan` | 302 -> `/akuntansi/transaksi/pendapatan-lainnya` |
| `/akuntansi/transaksi/pendapatan-lainnya` | 200 (halaman transaksi Akuntansi) |
| `/akuntansi/transaksi/pengeluaran` | 200 (halaman transaksi Akuntansi) |
| `/keuangan/transaksi/pendapatan-lainnya` | 302 -> `/akuntansi/transaksi/pendapatan-lainnya` |
| `/keuangan/transaksi/pengeluaran` | 302 -> `/akuntansi/transaksi/pengeluaran` |
| `/keuangan/akuntansi/jurnal-detail` | 200 |

### PDF Akuntansi

Seluruh tujuh PDF diuji dengan parameter jenjang/periode dan mengembalikan `application/pdf`:

| PDF | Hasil |
| --- | --- |
| Jurnal Umum | 200 |
| Buku Besar | 200 |
| Neraca | 200 |
| Laba Rugi | 200 |
| Pendapatan | 200 |
| Pengeluaran | 200 |
| Arus Kas | 200 |

### Data jurnal (baca-saja)

| Pemeriksaan | Hasil |
| --- | --- |
| `akuntansi_jurnal` | 223 baris |
| `akuntansi_jurnal_detail` | 478 baris |
| `akuntansi_rekening` | 45 baris |
| `akuntansi_kelompok_rekening` | 6 baris |
| Jurnal tanpa detail | 0 |
| Nomor jurnal duplikat | 0 |
| Jurnal tidak balance | 0 dari 223 |
| Jurnal tanpa `ms_jenjang_id` | 6 (temuan data lama, tidak diubah) |

### Belum diuji / keterbatasan

- Interaksi Livewire di browser sungguhan (klik filter, modal CRUD, round-trip event) belum dijalankan; verifikasi terbatas pada render server-side dan inspeksi listener.
- Pembuatan/update/reverse jurnal baru tidak dijalankan untuk menghindari penulisan data. Integrasi diverifikasi dari kode dan data historis yang sudah ada.
- Seluruh PDF operasional Keuangan tidak diuji satu per satu; fokus Tahap 5 adalah PDF Akuntansi.
- `composer dump-autoload` dan `vendor/bin/pint --test` untuk seluruh repository dicoba tetapi tidak selesai dalam batas waktu 180 detik di lingkungan ini. Autoload diverifikasi melalui `vendor/autoload.php` + `class_exists` dan `route:list`; sintaks PHP diverifikasi dengan `php -l`. `pint --test` yang diarahkan ke file yang diubah (`AkuntansiController.php`) lulus.
- Tampilan visual (logo, font, orientasi kertas) tidak diperiksa secara visual; hanya status, content-type, dan keberhasilan render PDF yang diverifikasi.

## J. Catatan Teknis

- Tagihan, tabungan, dan EduPay tetap di Keuangan. Transaksi Pendapatan dan Pengeluaran berada di Akuntansi; jangan menduplikasi halaman input di Keuangan.
- Jangan menduplikasi logika jurnal di luar `AccountingService`.
- Jangan menghapus redirect `keuangan.akuntansi.*` tanpa memastikan tidak ada pemakai eksternal.
- `AkuntansiController` kini hanya berisi empat method Kas & Bank yang dirutekan. Method lain yang tidak terpakai sudah dihapus.
- Halaman Kas & Bank masih demo statis dan memakai badge Demo; jangan menganggapnya membaca saldo live.
- Enam jurnal tanpa `ms_jenjang_id` adalah temuan data lama. Jangan memperbaikinya sebagai bagian dari refactoring struktur.
- `AkuntansiJurnalDetail::totalPendapatan()` dan `AkuntansiRekening::saldo_akhir()` masih memiliki risiko lama yang belum diverifikasi; lihat `docs/known-issues.md`.
