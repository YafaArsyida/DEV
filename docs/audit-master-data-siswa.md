# Audit Master Data Siswa & Penempatan — TemanSekolah

- **Tanggal audit:** 2026-12-21
- **Sifat audit:** READ-ONLY terhadap kode dan database. Tidak ada migration, refactor, atau perubahan perilaku aplikasi yang dilakukan.
- **Lingkungan yang diperiksa:**
  - Kode: `app/`, `routes/`, `resources/`, `database/`
  - Database live: MySQL `myarrimayah` (koneksi `mysql`, `127.0.0.1:3306`). Inspecti dilakukan dengan `SHOW CREATE TABLE`, `SHOW INDEX`, `information_schema`, dan `SELECT` agregat saja.
  - Repo: `C:\laragon\www\MyArrimayah` (Laravel 10, Livewire 2, Blade, MySQL).
- **Legenda bukti:** **[F]** = Fakta hasil pemeriksaan kode/DB; **[A]** = Asumsi/interpretasi yang perlu konfirmasi.

---

## 1. Ringkasan Eksekutif

**[F]** Master data siswa di TemanSekolah saat ini terpecah menjadi dua tabel inti tanpa relasi foreign key fisik:

1. `ms_siswa` — model `App\Models\Siswa`; hanya menyimpan identitas dasar (nama, NISN, TTL, JK, alamat, nama ayah/ibu, telepon, deskripsi).
2. `ms_penempatan_siswa` — model `App\Models\PenempatanSiswa`; menyimpan penempatan siswa ke `ms_kelas_id`, `ms_tahun_ajar_id`, `ms_jenjang_id`, dan `ms_pengguna_id`.

**[F]** Tidak ada migration yang membuat `ms_siswa` maupun `ms_penempatan_siswa`; keduanya adalah tabel legacy yang tidak dapat direproduksi dengan `php artisan migrate` dari database kosong.

**[F]** Database live berisi **482 siswa** dan **482 penempatan** (relasi 1:1 saat ini), **0 soft-deleted**, **0 orphan**, **0 siswa tanpa penempatan**, dan **0 penempatan ganda per (siswa, tahun ajar)**. Namun kualitas datanya sangat terbatas: **seluruh 482 siswa memiliki `nisn = NULL`, `tempat_lahir = NULL`, `tanggal_lahir = NULL`, `alamat = NULL`, `nama_ayah = NULL`, `nama_ibu = NULL`, `telepon = NULL`, dan `jenis_kelamin` semuanya bernilai default `'Laki - Laki'`**. Hanya `nama_siswa` yang tampak terisi.

**[F]** Modul SPMB/PPDB belum memiliki implementasi konversi calon siswa menjadi siswa aktif. Kolom `ppdb_pendaftaran.ms_siswa_id` sudah ada (nullable), tetapi **0 dari 149 pendaftaran** yang terisi, termasuk **0 dari 134 pendaftaran berstatus `diterima`**. Method penerimaan (`App\Http\Livewire\PPDB\Admin\Verifikasi\Diterima::terimaPendaftaran`) hanya mengubah `status`, `current_step`, `submitted_by`, dan `submitted_at`.

**[F]** Dependensi sangat luas: **236 file** di `app/`, `routes/`, `resources/`, `database/` menyebut `Siswa`/`PenempatanSiswa`/tabelnya; **88 file** menyebut `PenempatanSiswa` sebagai model; **116 file** menyebut tabel `ms_penempatan_siswa`; **163 file** menyebut tabel `ms_siswa`. Modul aktif yang bergantung: **Akademik, Keuangan, Ekstrakurikuler, dan Gtk (Gelar Tutur Karya)**; modul PPDB baru terhubung lewat relasi `PPDBPendaftaran::ms_siswa()`. Modul dormant yang masih mereferensikan: **SmartCanteen, KoperasiPintar, SmartPass**.

**[F]** Risiko terbesar untuk redesign MDS:
- Perubahan nama kolom / PK `ms_siswa_id` dan `ms_penempatan_siswa_id` akan memutus puluhan query join dan relasi di Keuangan, Akademik, Ekstrakurikuler, dan Gtk.
- Tidak ada FK/index/unique constraint pada `ms_penempatan_siswa`; konsistensi hanya dijaga di aplikasi.
- Ketergantungan ganda pada `ms_siswa_id` (langsung) dan `ms_penempatan_siswa_id` (tagihan, transaksi, ekstrakurikuler, presensi).
- Konvensi polimorfik `user_id` + `user_type = 'siswa'` untuk tabungan/EduPay/kantin, yang berarti `ms_siswa_id` dipakai sebagai identitas transaksi lintas modul.
- Perbedaan enum `jenis_kelamin`: `ms_siswa` memakai `'Laki - Laki'`, sedangkan `ppdb_calon_siswa` memakai `'Laki-Laki'`.
- NISN unik di `ms_siswa` (`UNIQUE ms_siswa_nisn_unique`) tetapi data SPMB berisi NISN dummy duplikat (`0000000000` ×17, `1234567890` ×2).

**[A]** Karena banyak nama tabel dan kolom legacy juga muncul di query yang sudah berjalan, redesign MDS sebaiknya dilakukan **secara aditif** (kolom/tabel baru, backfill, lalu migrasi bertahap) dan mempertahankan `ms_siswa_id` serta `ms_penempatan_siswa_id` sebagai identitas stabil.

---

## 2. Struktur Model Siswa

File: `app/Models/Siswa.php` (155 baris).

### 2.1 Konfigurasi model

| Attribute | Nilai | Bukti |
| --- | --- | --- |
| Namespace | `App\Models` | `Siswa.php:3` |
| Class | `Siswa extends Model` | `Siswa.php:9` |
| Traits | `HasFactory`, `SoftDeletes` | `Siswa.php:11-12` |
| `$table` | `ms_siswa` | `Siswa.php:14` |
| `$primaryKey` | `ms_siswa_id` | `Siswa.php:15` |
| `$fillable` | `nama_siswa`, `nisn`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `nama_ayah`, `nama_ibu`, `telepon`, `deskripsi` | `Siswa.php:17-28` |
| `$guarded` | tidak didefinisikan | — |
| `$casts` | tidak didefinisikan | — |
| `$hidden` / `$appends` | tidak didefinisikan | — |
| Factory | `HasFactory` dipakai, tetapi **tidak ada** `SiswaFactory` di `database/factories` | `database/factories` |
| Observer / boot event | tidak ada `boot()` / `booted()` / observer | `Siswa.php`; tidak ada `app/Observers` |

### 2.2 Accessor & Mutator

- **Mutator:** `setNamaSiswaAttribute($value)` — mengubah `nama_siswa` menjadi uppercase (`mb_strtoupper($value, 'UTF-8')`), null tetap null. Bukti: `Siswa.php:30-35`.
- **Accessor:** tidak ada accessor `get*Attribute`.

### 2.3 Relationship

| Method | Tipe | FK (tabel ini / tabel tujuan) | Catatan |
| --- | --- | --- | --- |
| `ms_penempatan_siswa()` | `hasMany(PenempatanSiswa)` | `ms_penempatan_siswa.ms_siswa_id` → `ms_siswa.ms_siswa_id` | induk penempatan |
| `ms_tagihan_siswa()` | `hasManyThrough(TagihanSiswa, PenempatanSiswa)` | `ms_tagihan_siswa.ms_penempatan_siswa_id` via `ms_penempatan_siswa.ms_siswa_id` | tagihan lewat penempatan |
| `ms_saldo_tabungan()` | `hasOne(SaldoTabungan)` | `user_id` → `ms_siswa_id` + `where user_type='siswa'` | polimorfik-by-convention |
| `ms_transaksi_tabungan()` | `hasMany(TransaksiTabungan)` | `user_id` → `ms_siswa_id` + `where user_type='siswa'` | polimorfik-by-convention |
| `ms_saldo_edupay()` | `hasOne(SaldoEduPay)` | `user_id` → `ms_siswa_id` + `where user_type='siswa'` | polimorfik-by-convention |
| `ms_transaksi_edupay()` | `hasMany(TransaksiEduPay)` | `user_id` → `ms_siswa_id` + `where user_type='siswa'` | polimorfik-by-convention |
| `ms_educard()` | `hasOne(EduCard)` | `ms_educard.ms_siswa_id` → `ms_siswa.ms_siswa_id` + `where jenis_pemilik='siswa'` | kartu siswa |
| `ms_transaksi_smartcanteen()` | `hasMany(TransaksiSmartCanteen)` | `user_id` → `ms_siswa_id` + `where user_type='siswa'` | modul dormant |

### 2.4 Custom method / scope

Tidak ada scope (`scopeX`) dan tidak ada method query statis. Method agregat yang tersedia:

- Tabungan: `total_kredit_tabungan()`, `total_debit_tabungan()`, `saldo_tabungan_siswa()` (`Siswa.php:61-82`).
- EduPay: `total_pemasukan_edupay()`, `total_penarikan_edupay()`, `total_pembayaran_edupay()`, `total_pembayaran_kantin()`, `total_pengeluaran_edupay()`, `saldo_edupay_siswa()` (`Siswa.php:95-130`).
- SmartCanteen: `total_transaksi_smartcanteen()` (`Siswa.php:150-153`) — modul tidak punya route aktif.

---

## 3. Struktur Model PenempatanSiswa

File: `app/Models/PenempatanSiswa.php` (154 baris).

### 3.1 Konfigurasi model

| Attribute | Nilai | Bukti |
| --- | --- | --- |
| Namespace | `App\Models` | `PenempatanSiswa.php:3` |
| Class | `PenempatanSiswa extends Model` | `PenempatanSiswa.php:9` |
| Traits | `HasFactory`, `SoftDeletes` | `PenempatanSiswa.php:11-12` |
| `$table` | `ms_penempatan_siswa` | `PenempatanSiswa.php:14` |
| `$primaryKey` | `ms_penempatan_siswa_id` | `PenempatanSiswa.php:15` |
| `$fillable` | `ms_siswa_id`, `ms_kelas_id`, `ms_tahun_ajar_id`, `ms_jenjang_id`, `ms_pengguna_id` | `PenempatanSiswa.php:17-23` |
| `$guarded` / `$casts` | tidak didefinisikan | — |
| Factory | `HasFactory` dipakai, tetapi tidak ada `PenempatanSiswaFactory` | `database/factories` |
| Observer / event | tidak ada | `PenempatanSiswa.php` |

### 3.2 Relationship

| Method | Tipe | FK / local key | Catatan |
| --- | --- | --- | --- |
| `ms_siswa()` | `belongsTo(Siswa)` | `ms_siswa_id` → `ms_siswa_id` | siswa |
| `ms_kelas()` | `belongsTo(Kelas)` | `ms_kelas_id` → `ms_kelas_id` | kelas |
| `ms_tahun_ajar()` | `belongsTo(TahunAjar)` | `ms_tahun_ajar_id` → `ms_tahun_ajar_id` | tahun ajar |
| `ms_jenjang()` | `belongsTo(Jenjang)` | `ms_jenjang_id` → `ms_jenjang_id` | jenjang |
| `ms_pengguna()` | `belongsTo(User)` | `ms_pengguna_id` → `ms_pengguna_id` | petugas |
| `ms_penempatan_ekstrakurikuler()` | `hasOne(PenempatanEkstrakurikuler)` | `ms_penempatan_siswa_id` | secara model `hasOne`; DB tidak membatasi unique |
| `ms_tagihan_siswa()` | `hasMany(TagihanSiswa)` | `ms_penempatan_siswa_id` | tagihan |
| `ms_transaksi_tagihan_siswa()` | `hasMany(TransaksiTagihanSiswa)` | `ms_penempatan_siswa_id` | transaksi tagihan |
| `dt_transaksi_tagihan_siswa()` | `hasManyThrough(DetailTransaksiTagihanSiswa, TransaksiTagihanSiswa)` | via `ms_penempatan_siswa_id` | detail transaksi |

### 3.3 Helper / business logic

- `total_tagihan_siswa()`, `total_dibayarkan()`, `total_kekurangan()` — agregasi di level koleksi (`PenempatanSiswa.php:118-133`).
- `jumlah_jenis_tagihan_siswa()` — `distinct('ms_jenis_tagihan_siswa_id')->count(...)` (`PenempatanSiswa.php:141-146`).
- `sudahDinaikkan($tahunAjarBerikutId)` — cek `exists()` penempatan siswa pada tahun ajar berikut (`PenempatanSiswa.php:148-153`).

---

## 4. Struktur Aktual Database

Diperoleh dari `SHOW CREATE TABLE` pada database live `myarrimayah` (2026-12-21). **Tidak ada migration** untuk kedua tabel ini.

### 4.1 Tabel `ms_siswa`

```sql
CREATE TABLE `ms_siswa` (
  `ms_siswa_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_siswa` varchar(100) NOT NULL,
  `nisn` varchar(20) DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('Laki - Laki','Perempuan') DEFAULT 'Laki - Laki',
  `alamat` text,
  `nama_ayah` varchar(150) DEFAULT NULL,
  `nama_ibu` varchar(150) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `deskripsi` text,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`ms_siswa_id`) USING BTREE,
  UNIQUE KEY `ms_siswa_nisn_unique` (`nisn`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=734 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

| Aspek | Temuan [F] |
| --- | --- |
| PK | `ms_siswa_id` bigint unsigned auto-increment |
| Kolom wajib | `nama_siswa` NOT NULL; `jenis_kelamin` NOT NULL default `'Laki - Laki'` |
| Nullable | `nisn`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `nama_ayah`, `nama_ibu`, `telepon`, `deskripsi`, timestamp |
| Unique | `ms_siswa_nisn_unique` pada `nisn` (NULL boleh banyak di MySQL) |
| Index lain | tidak ada |
| Foreign key | **tidak ada** |
| Soft delete | `deleted_at` ada, cocok dengan `SoftDeletes` |
| Timestamp | `created_at`, `updated_at` ada |
| Baris | 482 (0 terhapus) |
| AUTO_INCREMENT | 734 (menunjukkan riwayat ID yang tidak berurutan / pernah ada penghapusan fisik atau insert gagal sebelumnya) **[A]** |

**Catatan enum:** `ms_siswa.jenis_kelamin` menggunakan `'Laki - Laki'` (spasi sebelum/sesudah tanda hubung), berbeda dari `ppdb_calon_siswa` yang memakai `'Laki-Laki'`.

### 4.2 Tabel `ms_penempatan_siswa`

```sql
CREATE TABLE `ms_penempatan_siswa` (
  `ms_penempatan_siswa_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ms_siswa_id` bigint unsigned NOT NULL,
  `ms_kelas_id` bigint unsigned NOT NULL,
  `ms_tahun_ajar_id` bigint unsigned NOT NULL,
  `ms_jenjang_id` bigint unsigned NOT NULL,
  `ms_pengguna_id` varchar(50) DEFAULT '',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`ms_penempatan_siswa_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=734 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

| Aspek | Temuan [F] |
| --- | --- |
| PK | `ms_penempatan_siswa_id` bigint unsigned auto-increment |
| Kolom wajib | `ms_siswa_id`, `ms_kelas_id`, `ms_tahun_ajar_id`, `ms_jenjang_id` NOT NULL |
| `ms_pengguna_id` | `varchar(50) DEFAULT ''` — **tipe tidak cocok** dengan `ms_pengguna.ms_pengguna_id` (bigint unsigned). Relasi `belongsTo(User, 'ms_pengguna_id', 'ms_pengguna_id')` memakai perbandingan string vs integer. |
| Index | **hanya PRIMARY KEY**; tidak ada index pada `ms_siswa_id`, `ms_kelas_id`, `ms_tahun_ajar_id`, `ms_jenjang_id`, `ms_pengguna_id` |
| Unique | **tidak ada** — tidak ada constraint yang mencegah penempatan ganda `(ms_siswa_id, ms_tahun_ajar_id)` |
| Foreign key | **tidak ada** |
| Soft delete | `deleted_at` ada, cocok dengan `SoftDeletes` |
| Timestamp | `created_at`, `updated_at` ada |
| Baris | 482 (0 terhapus) |
| AUTO_INCREMENT | 734 |

### 4.3 Tabel yang mereferensikan ID siswa / penempatan

Kolom `ms_siswa_id` ditemukan di:

| Tabel | Tipe / Null | Modul |
| --- | --- | --- |
| `ms_penempatan_siswa` | bigint unsigned NOT NULL | Akademik |
| `ms_educard` | bigint unsigned nullable | Keuangan/Akademik |
| `ms_presensi_siswa` | bigint unsigned nullable | SmartPass (dormant) |
| `gtk_pemesanan` | bigint unsigned NOT NULL | Gtk (aktif) |
| `ppdb_pendaftaran` | bigint unsigned nullable | PPDB (belum dipakai) |

Kolom `ms_penempatan_siswa_id` ditemukan di:

| Tabel | Tipe / Null | Modul |
| --- | --- | --- |
| `ms_penempatan_ekstrakurikuler` | bigint unsigned NOT NULL | Ekstrakurikuler |
| `ms_tagihan_siswa` | bigint unsigned NOT NULL | Keuangan |
| `ms_transaksi_tagihan_siswa` | bigint unsigned NOT NULL | Keuangan |
| `ms_keranjang_tagihan_siswa` | bigint unsigned NOT NULL | Keuangan |
| `ms_transaksi_tabungan` | bigint unsigned nullable | Keuangan |
| `ms_transaksi_edupay` | bigint nullable | Keuangan |
| `ms_presensi_siswa` | bigint unsigned nullable | SmartPass (dormant) |
| `ms_transaksi_penjualan_produk_koperasi` (model, dormant) | — (tabel belum diverifikasi live) | KoperasiPintar (dormant) |

Tabel dengan pola polimorfik `user_type` + `user_id` (siswa memakai `user_id = ms_siswa_id`):
`ms_saldo_tabungan`, `ms_transaksi_tabungan`, `ms_saldo_edupay`, `ms_transaksi_edupay`, `ms_keranjang_kantin`, `ms_transaksi_kantin`.

**Kesimpulan [F]:** Integritas referensial sepenuhnya bergantung pada aplikasi. Tidak ada FK constraint sama sekali.

---

## 5. Daftar Relationship

### 5.1 Peta relasi inti (terverifikasi di kode)

```
ms_siswa (1) ──< (n) ms_penempatan_siswa >── (1) ms_kelas
                                              ├── (1) ms_tahun_ajar
                                              ├── (1) ms_jenjang
                                              └── (1) ms_pengguna (User)

ms_siswa (1) ──< (n) ms_penempatan_siswa ──< (n) ms_tagihan_siswa ──< (n) dt_transaksi_tagihan_siswa
                                              └──< (n) ms_transaksi_tagihan_siswa ──< (n) dt_transaksi_tagihan_siswa

ms_siswa (1) ── (1) ms_saldo_tabungan        (user_id = ms_siswa_id, user_type='siswa')
    ├──< (n) ms_transaksi_tabungan           (user_id = ms_siswa_id, user_type='siswa')
    ├── (1) ms_saldo_edupay                  (user_id = ms_siswa_id, user_type='siswa')
    ├──< (n) ms_transaksi_edupay             (user_id = ms_siswa_id, user_type='siswa')
    └── (1) ms_educard                       (ms_siswa_id, jenis_pemilik='siswa')

ms_penempatan_siswa (1) ── (1) ms_penempatan_ekstrakurikuler >── (1) ms_ekstrakurikuler
ms_siswa (1) ──< (n) gtk_pemesanan          (ms_siswa_id, langsung ke siswa)
ppdb_pendaftaran (1) ── (1) ppdb_calon_siswa / ppdb_orangtua / ppdb_alamat / ppdb_pendidikan
ppdb_pendaftaran.ms_siswa_id  ──>  ms_siswa.ms_siswa_id   (nullable, belum digunakan)
```

### 5.2 Tabel relasi terverifikasi

| Dari | Ke | Method | Bukti |
| --- | --- | --- | --- |
| `Siswa` | `PenempatanSiswa` | `ms_penempatan_siswa()` | `Siswa.php:38-41` |
| `Siswa` | `TagihanSiswa` | `ms_tagihan_siswa()` (hasManyThrough) | `Siswa.php:44-47` |
| `Siswa` | `SaldoTabungan`/`TransaksiTabungan` | `ms_saldo_tabungan()`, `ms_transaksi_tabungan()` | `Siswa.php:49-59` |
| `Siswa` | `SaldoEduPay`/`TransaksiEduPay` | `ms_saldo_edupay()`, `ms_transaksi_edupay()` | `Siswa.php:85-94` |
| `Siswa` | `EduCard` | `ms_educard()` | `Siswa.php:136-140` |
| `Siswa` | `TransaksiSmartCanteen` | `ms_transaksi_smartcanteen()` | `Siswa.php:144-148` |
| `PenempatanSiswa` | `Siswa`, `Kelas`, `TahunAjar`, `Jenjang`, `User` | `ms_siswa()`, `ms_kelas()`, `ms_tahun_ajar()`, `ms_jenjang()`, `ms_pengguna()` | `PenempatanSiswa.php:30-77` |
| `PenempatanSiswa` | `PenempatanEkstrakurikuler` | `ms_penempatan_ekstrakurikuler()` | `PenempatanSiswa.php:38-45` |
| `PenempatanSiswa` | `TagihanSiswa`, `TransaksiTagihanSiswa`, `DetailTransaksiTagihanSiswa` | `ms_tagihan_siswa()`, `ms_transaksi_tagihan_siswa()`, `dt_transaksi_tagihan_siswa()` | `PenempatanSiswa.php:84-110` |
| `Kelas` | `PenempatanSiswa`, `TagihanSiswa` | `ms_penempatan_siswa()`, `ms_tagihan_siswa()` | `Kelas.php:47-82` |
| `PPDBPendaftaran` | `Siswa` | `ms_siswa()` | `PPDBPendaftaran.php:93-98` |
| `PPDBPendaftaran` | calon/orangtua/alamat/pendidikan/berkas/jawaban | `ppdb_calon_siswa()`, `ppdb_orangtua()`, `ppdb_alamat()`, `ppdb_pendidikan()`, `ppdb_berkas()`, `ppdb_jawaban()` | `PPDBPendaftaran.php:100-139` |
| `PPDBCalonSiswa`/`PPDBOrangTua`/`PPDBAlamat`/`PPDBPendidikan` | `PPDBPendaftaran` | `ppdb_pendaftaran()` | model masing-masing |
| `TransaksiTabungan`/`TransaksiEduPay` | `Siswa` dan `PenempatanSiswa` | `ms_siswa()`, `ms_penempatan_siswa()` | `TransaksiTabungan.php:45,50`; `TransaksiEduPay.php:42,47` |
| `PenempatanEkstrakurikuler` | `PenempatanSiswa`, `Ekstrakurikuler` | `ms_penempatan_siswa()`, `ms_ekstrakurikuler()` | `PenempatanEkstrakurikuler.php:24-40` |
| `PresensiSiswa` (dormant) | `Siswa`, `PenempatanSiswa` | `ms_siswa()`, `ms_penempatan_siswa()` | `SmartPass/PresensiSiswa.php:37,44` |

---

## 6. Daftar Modul yang Menggunakan Siswa

**Ukuran permukaan [F]:** 26 file di `app/`, `routes/`, `resources/`, `database/` secara eksplisit menggunakan model `Siswa` (`App\Models\Siswa`, `Siswa::`, `use App\Models\Siswa;`); 163 file menyebut tabel `ms_siswa`. Total file yang menyebut salah satu dari `Siswa`/`PenempatanSiswa`/tabelnya: **236 file**.

### 6.1 Akademik (aktif)

| Area | File / Class | Penggunaan |
| --- | --- | --- |
| CRUD Siswa | `app/Http/Livewire/Akademik/Siswa/Create.php` | `SiswaModel::create(...)` + `PenempatanSiswaModel::create(...)` dalam satu transaksi; validasi `nama_siswa`, `telepon`, `ms_kelas_id`, `ms_jenjang_id`, `ms_tahun_ajar_id` |
| | `.../Siswa/Edit.php` | Memuat `PenempatanSiswa` beserta `ms_siswa`, mengupdate data siswa dan penempatan |
| | `.../Siswa/Delete.php` | Hapus penempatan + guard relasi tagihan/tabungan/edupay, lalu cleanup `Siswa` bila yatim |
| | `.../Siswa/BulkDelete.php` | Versi massal dari Delete |
| | `.../Siswa/Detail.php`, `Index.php` | Tampilan detail/list berbasis `PenempatanSiswa` join `ms_siswa` |
| | `.../Siswa/Import.php` | Import nama + telepon, dedup berdasarkan `nama_siswa`, buat `Siswa` + `PenempatanSiswa` |
| | `.../Siswa/ImportTelepon.php`, `ImportEduCard.php` | Update telepon/EduCard berbasis `ms_siswa_id` |
| | `.../Siswa/Export.php`, `app/Exports/ExportSiswa.php`, `ExportTeleponSiswa.php` | Export Excel |
| | `app/Imports/ImportSiswa.php`, `ImportTeleponSiswa.php`, `ImportEduCardSiswa.php` | Pembacaan Excel |
| Penempatan | `Akademik/PenempatanSiswa/*`, `Akademik/Kelas/Promote.php`, `Kelas/Change.php` | Lihat Section 7 |
| Guard hapus master | `Akademik/Jenjang/Delete.php`, `Akademik/Kelas/Delete.php`, `Akademik/TahunAjaran/Delete.php` | Cek `PenempatanSiswa::where(...)->exists()` sebelum hapus |
| Ekstrakurikuler | `Akademik/PenempatanEkstrakurikuler/*`, `app/Http/Livewire/FormulirEkstrakurikuler/Index.php` | `Siswa::query()` dan `PenempatanSiswa` |
| Dashboard | `app/Services/Akademik/AkademikDashboardDataService.php` | `PenempatanSiswa::query()` statistik |

### 6.2 Keuangan (aktif)

| Area | File / Class | Penggunaan |
| --- | --- | --- |
| Administrasi penempatan | `app/Http/Livewire/Keuangan/PenempatanSiswa/{Kelas,Siswa}/*`, `Keuangan/PenempatanSiswaController.php` | Query `PenempatanSiswa` + join `ms_siswa`, agregasi tagihan via `withCount`/`withSum` |
| Tagihan | `Keuangan/TagihanSiswa/*`, `Keuangan/TagihanJenis/*`, `Keuangan/TransaksiTagihanSiswa/*`, controller `Keuangan/TransaksiTagihanSiswa.php` | Memakai `PenempatanSiswa` dan relasi `ms_siswa`; query langsung ke `ms_penempatan_siswa` |
| Tabungan / EduPay | `Keuangan/TransaksiTabunganSiswa/*`, `Keuangan/TransaksiEduPaySiswa/*`, controller terkait | `user_id`/`ms_siswa_id`, `ms_penempatan_siswa_id` |
| Laporan | `Keuangan/Laporan{Tagihan,Tabungan,EduPay,RekapitulasiKeuangan}Siswa/*`, `Services/Reports/*` | Sebagian besar query berbasis `PenempatanSiswa::with(['ms_siswa', ...])` |
| Parameter | `Keuangan/Parameter/Siswa.php`, `JenjangTahunAjarSiswa.php` | Search/select siswa |
| Widget | `Keuangan/Widget/KartuJumlahSiswa.php` | `PenempatanSiswa::where('ms_jenjang_id', ...)->count()` |
| PDF/Kuitansi | `Controllers/Keuangan/TransaksiTagihanSiswa.php:83`, `TransaksiTabunganSiswa.php:278`, `TransaksiEduPaySiswa.php:202`, `LaporanTagihanSiswa.php` | Cetak nama siswa via relasi `ms_penempatan_siswa->ms_siswa` / `ms_siswa` |
| Export | `app/Exports/Export{Siswa,TabunganSiswa,SaldoTabunganSiswa,SaldoEduPay,TeleponSiswa,EduCardSiswa,PembayaranTagihanSiswa,RekapTabunganSiswa}.php` | Export Excel |
| Service laporan | `TagihanSiswaReportService`, `LaporanTagihanSiswaReportService`, `LaporanTabunganSiswaReportService`, `LaporanEduPaySiswaReportService`, dll. | `PenempatanSiswa::query()` |

### 6.3 PPDB / SPMB (aktif, relasi belum dipakai untuk konversi)

| Area | File / Class | Penggunaan |
| --- | --- | --- |
| Model | `app/Models/PPDBPendaftaran.php:93-98` | Relasi `ms_siswa()` (belongsTo `Siswa`) |
| Penerimaan | `app/Http/Livewire/PPDB/Admin/Verifikasi/Diterima.php` | Set `status='diterima'`, **tidak** membuat `ms_siswa` |
| Admin pendaftar | `app/Http/Livewire/PPDB/Admin/Pendaftar/Create.php:1380` | Set `ms_siswa_id => null` |
| | `app/Http/Livewire/PPDB/Admin/Pendaftar/Edit.php:218` | Eager-load `ms_siswa` (read-only) |
| Laporan | `app/Services/Reports/PPDBLaporanPendataanReportService.php:41` | Filter `status = 'diterima'` |

### 6.4 Gtk — Gelar Tutur Karya (aktif)

| Area | File / Class | Penggunaan |
| --- | --- | --- |
| Service | `app/Services/Gtk/GtkPublicPortalService.php` | `Siswa::query()`, `PenempatanSiswa::query()`, `studentData(Siswa, PenempatanSiswa)` |
| | `app/Services/Gtk/RekapDataService.php` | `PenempatanSiswa::query()` |
| | `app/Services/Gtk/GtkDashboardService.php`, `JadwalKelasReportService.php` | query `ms_siswa` |
| Livewire | `Gtk/Admin/Monitoring/*`, `Gtk/Admin/Pemesanan/*`, `Gtk/Jadwal/Index.php` | `Siswa::query()` / `ms_siswa` |
| Data | `gtk_pemesanan` | 473 baris, semuanya `ms_siswa_id` NOT NULL dan terisi |

### 6.5 Modul dormant

| Modul | File | Catatan |
| --- | --- | --- |
| SmartCanteen | `app/Models/SmartCanteen/TransaksiSmartCanteen.php`, `KeranjangSmartCanteen.php`, `app/Http/Livewire/SmartCanteen/TransaksiProduk/*`, `SmartCanteenLaporanTransaksi.php` | Route commented out (`routes/web.php:266-303` per AGENTS) |
| SmartPass | `app/Models/SmartPass/PresensiSiswa.php`, tabel `ms_presensi_siswa` | Route dormant |
| KoperasiPintar | `app/Models/KoperasiPintar/TransaksiPenjualanProdukKoperasi.php` | Route dormant; memakai `ms_penempatan_siswa_id` |

---

## 7. Daftar Modul yang Menggunakan Penempatan

**Ukuran permukaan [F]:** 88 file menyebut model `PenempatanSiswa`; 116 file menyebut tabel `ms_penempatan_siswa`. Distribusi folder untuk referensi penempatan (`PenempatanSiswa` atau `ms_penempatan_siswa`): 75 file `app/Http/Livewire`, 30 file `resources/views/livewire`, 9 `app/Services/Reports`, 7 `app/Http/Controllers`, 2 `app/Services/Gtk`, 2 `resources/views/EXPORTS`, 2 `app/Http/Requests`, 1 `app/Services/Akademik`, 11 model, 1 route.

### 7.1 Duplikasi komponen Akademik vs Keuangan

**[F]** Terdapat dua set komponen Livewire paralel untuk penempatan:

- Akademik:
  - `app/Http/Livewire/Akademik/PenempatanSiswa/Kelas/{Index,Change,Promote,Detail}.php`
  - `app/Http/Livewire/Akademik/PenempatanSiswa/Siswa/{Index}.php`
- Keuangan:
  - `app/Http/Livewire/Keuangan/PenempatanSiswa/Kelas/{Index,Detail}.php`
  - `app/Http/Livewire/Keuangan/PenempatanSiswa/Siswa/{Index,Detail}.php`
- Akademik juga memiliki versi lama yang masih direferensikan dari view `resources/views/akademik/kelas.blade.php`:
  - `app/Http/Livewire/Akademik/Kelas/{Change,Promote}.php` (logika hampir identik dengan `PenempatanSiswa/Kelas/{Change,Promote}.php`).

**[F]** View mapping berdasarkan `@livewire(...)`:
- `resources/views/akademik/siswa.blade.php` → `akademik.siswa.*` + parameter jenjang/tahun ajar.
- `resources/views/akademik/penempatan-siswa.blade.php` → `akademik.penempatan-siswa.kelas.*`, `akademik.penempatan-siswa.siswa.index`, `akademik.kelas.create`, komponen siswa CRUD.
- `resources/views/akademik/kelas.blade.php` → `akademik.kelas.{change,promote,...}`.
- `resources/views/keuangan/administrasi/penempatan-siswa.blade.php` → `keuangan.penempatan-siswa.kelas.*`, `keuangan.penempatan-siswa.siswa.*`.

### 7.2 Cara sistem menangani siklus penempatan saat ini

| Skenario | Penanganan saat ini [F] | Bukti |
| --- | --- | --- |
| Siswa baru | `Akademik/Siswa/Create::save()` membuat `Siswa` lalu `PenempatanSiswa` (kelas, tahun ajar, jenjang, petugas) dalam `DB::beginTransaction()` | `Create.php:100-186` |
| Import siswa baru | `Import::createPenempatan()` membuat `Siswa` + `PenempatanSiswa`; dedup hanya berdasarkan `nama_siswa` (case-sensitive pada array PHP) | `Import.php:93-158` |
| Kenaikan kelas | `PenempatanSiswa\Kelas\Promote::naikKelasSiswa()` / `Kelas\Promote::naikKelasSiswa()`: mencari tahun ajar berikut (`ms_tahun_ajar_id > selected`), cek duplikat `(ms_siswa_id, tahun_ajar_id)`, lalu **bulk insert** `ms_penempatan_siswa` untuk tahun berikutnya. Penempatan lama **tidak dihapus** (riwayat per tahun). | `PenempatanSiswa/Kelas/Promote.php:60-152`; `Kelas/Promote.php:61-153` |
| Pembatalan kenaikan | `batalNaikKelasSiswa($siswaId)` soft-delete penempatan tahun berikut; gagal jika ada tagihan | `Promote.php:154-210` |
| Perpindahan kelas | `Change::pindahkanSiswa()`: **bulk update** `ms_kelas_id` pada penempatan yang dipilih; validasi hanya `kelasTujuan != selectedKelas` | `PenempatanSiswa/Kelas/Change.php:51-100`; `Kelas/Change.php:52-101` |
| Perpindahan jenjang | Tidak ada aksi khusus. Perpindahan jenjang hanya bisa lewat edit `PenempatanSiswa` atau `Edit` siswa yang mengubah `ms_jenjang_id` tanpa memvalidasi konsistensi dengan kelas | `Edit.php:154-162`; tidak ada method khusus |
| Perpindahan tahun ajar | Tidak ada aksi "pindah tahun" selain `Promote` (membuat penempatan di tahun berikut). Edit penempatan bisa mengubah `ms_tahun_ajar_id` bebas | `Edit.php:154-162` |
| Siswa keluar / pindah sekolah | Tidak ada status siswa (aktif/lulus/keluar/pindah). Satu-satunya mekanisme adalah hapus penempatan (`Delete`/`BulkDelete`) lalu hapus siswa jika tidak ada penempatan/tagihan. Tidak ada kolom status/keluar/tanggal keluar | `Siswa/Delete.php`, `Siswa/BulkDelete.php`; skema `ms_siswa` |
| Penempatan ganda | Pencegahan hanya di `Promote` (cek `existing` per tahun ajar) dan `sudahDinaikkan()`. **Tidak ada unique constraint DB**, dan `Create`/`Edit`/`Import` tidak mengecek penempatan ganda per tahun ajar | `Promote.php:96-99`; `PenempatanSiswa.php:148-153`; skema DB |

### 7.3 Ringkasan modul pemakai penempatan

| Modul | Pemakaian utama |
| --- | --- |
| Akademik | CRUD siswa, kenaikan/pindah kelas, penempatan ekstrakurikuler, dashboard, guard delete master |
| Keuangan | Administrasi penempatan, tagihan, transaksi tagihan, tabungan, EduPay, laporan, widget, kuitansi PDF, export |
| Ekstrakurikuler | `ms_penempatan_ekstrakurikuler.ms_penempatan_siswa_id`, `FormulirEkstrakurikuler`, laporan ekstrakurikuler |
| Gtk | `RekapDataService`, `GtkPublicPortalService` (query penempatan) |
| SmartPass (dormant) | `ms_presensi_siswa.ms_penempatan_siswa_id` |
| KoperasiPintar (dormant) | `TransaksiPenjualanProdukKoperasi.ms_penempatan_siswa_id` |

---

## 8. Hubungan Data SPMB

### 8.1 Struktur tabel SPMB (live)

Terverifikasi lewat `SHOW CREATE TABLE`:

- `ppdb_pendaftaran`: PK `ppdb_pendaftaran_id`; kolom penting `ms_pengguna_id`, `ppdb_periode_id`, `ppdb_gelombang_id`, `ppdb_jalur_id`, **`ms_siswa_id` (nullable, tanpa index/FK)**, `nomor_pendaftaran` (unique), `current_step`, `status enum('draft','diterima','pengecekan','perbaikan')`, `submitted_at`, `submitted_by`, `catatan_perbaikan`, `created_by`, timestamps, `deleted_at`.
- `ppdb_calon_siswa`: PK `ppdb_calon_siswa_id`; `ppdb_pendaftaran_id` **UNIQUE** (relasi 1:1); kolom lengkap: `nama_siswa`, `nisn` (index), `no_kk`, `nik` (index), `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin enum('Laki-Laki','Perempuan')`, `agama`, `anak_ke`, `nama_panggilan`, `cita_cita`, `hobi`, `kewarganegaraan`, saudara kandung/tiri, `status_yatim_piatu`, `berkebutuhan_khusus`, `penyakit`, `alergi`, `tinggi_badan`, `berat_badan`, `ukuran_baju`, `penerima_bantuan_sosial`, `nomor_bantuan_sosial`, timestamps, `deleted_at`.
- `ppdb_alamat`: PK `ppdb_alamat_id`; `ppdb_pendaftaran_id` UNIQUE; `alamat_lengkap`, `provinsi`, `kabupaten`, `kecamatan`, `kelurahan_desa`, `rt`, `rw`, `kode_pos`, `jenis_tempat_tinggal`, `jarak_ke_sekolah`, `waktu_tempuh_ke_sekolah`, `moda_transportasi`.
- `ppdb_orangtua`: PK `ppdb_orangtua_id`; `ppdb_pendaftaran_id` UNIQUE; data ayah/ibu/wali lengkap (nama, NIK, tempat/tanggal lahir, pendidikan, pekerjaan, penghasilan, telepon, berkebutuhan khusus), `bersedia_orang_tua_asuh`.
- `ppdb_pendidikan`: PK `ppdb_pendidikan_id`; `ppdb_pendaftaran_id` UNIQUE; `asal_sekolah`, `npsn_asal_sekolah`, `alamat_asal_sekolah`, `jenjang_asal`, `tahun_lulus`, `nomor_ijazah`.
- `ppdb_berkas`: 368 baris; `ppdb_jawaban`: 715 baris.
- `ppdb_periode`: live memiliki `ms_jenjang_id` (nullable), **tidak** memiliki `ms_tahun_ajar_id` (berbeda dari catatan migration di `docs/architecture/database.md`).

### 8.2 Relasi antar tabel SPMB

```
ppdb_periode (ms_jenjang_id) ──< ppdb_gelombang
                       └──< ppdb_jalur
ppdb_pendaftaran ──(1:1)── ppdb_calon_siswa
                 ├─(1:1)── ppdb_orangtua
                 ├─(1:1)── ppdb_alamat
                 ├─(1:1)── ppdb_pendidikan
                 ├─(1:n)── ppdb_berkas
                 ├─(1:n)── ppdb_jawaban
                 └─(n:1)── ms_jenjang (via ppdb_periode)
ppdb_pendaftaran.ms_siswa_id ──> ms_siswa.ms_siswa_id  (nullable, belum diisi)
```

### 8.3 Kelengkapan data SPMB (live)

| Metrik | Nilai [F] |
| --- | --- |
| Total `ppdb_pendaftaran` | 149 |
| Status `diterima` | 134 |
| Status `pengecekan` | 8 |
| Status `draft` | 6 |
| Status `perbaikan` | 1 |
| `ppdb_pendaftaran.ms_siswa_id` terisi | **0** |
| `diterima` yang sudah tertaut ke `ms_siswa` | **0** |
| `ppdb_calon_siswa` dengan NISN terisi | 22 dari 145 |
| NISN 10 digit | 22 |
| NISN `0000000000` | 17 |
| NISN `1234567890` | 2 |
| `ppdb_alamat` | 143 baris |
| `ppdb_orangtua` | 143 baris |
| `ppdb_pendidikan` | 142 baris |
| `ppdb_berkas` | 368 baris |
| `ppdb_jawaban` | 715 baris |
| Pendaftaran dengan `nik` calon terisi | 145 |
| Pendaftaran dengan `tempat_lahir` terisi | 145 |
| Pendaftaran dengan `tanggal_lahir` terisi | 145 |
| Jenis kelamin calon | 67 `Laki-Laki`, 78 `Perempuan` |

### 8.4 Potensi mapping ke `ms_siswa`

| Kolom `ms_siswa` | Sumber SPMB yang tersedia | Catatan mapping |
| --- | --- | --- |
| `nama_siswa` | `ppdb_calon_siswa.nama_siswa` | Keduanya uppercase via mutator; kompatibel |
| `nisn` | `ppdb_calon_siswa.nisn` | **Bentrok unique**: `ms_siswa.nisn` UNIQUE dan data SPMB berisi NISN duplikat/dummy. Perlu normalisasi/dedup sebelum insert |
| `tempat_lahir` | `ppdb_calon_siswa.tempat_lahir` | Langsung |
| `tanggal_lahir` | `ppdb_calon_siswa.tanggal_lahir` | Langsung |
| `jenis_kelamin` | `ppdb_calon_siswa.jenis_kelamin` | **Enum mismatch**: `'Laki-Laki'` tidak ada di enum `ms_siswa` (`'Laki - Laki'`). Perlu transformasi atau perubahan enum (dengan analisis dampak) |
| `alamat` | `ppdb_alamat.alamat_lengkap` | Hanya alamat lengkap yang muat; detail wilayah/RT/RW/kode pos/jarak/moda transportasi tidak punya kolom di `ms_siswa` |
| `nama_ayah` | `ppdb_orangtua.nama_ayah` | NIK/pekerjaan/pendidikan/penghasilan/tanggal lahir ayah tidak tertampung |
| `nama_ibu` | `ppdb_orangtua.nama_ibu` | Sama seperti ayah |
| `telepon` | `ppdb_orangtua.telepon_ayah` / `telepon_ibu` / `telepon_wali` | Ada 3 kandidat; belum ada aturan prioritas |
| `deskripsi` | — | Tidak ada sumber langsung |
| Penempatan: `ms_kelas_id` | tidak ada di SPMB | Perlu dipilih admin / aturan penempatan |
| Penempatan: `ms_tahun_ajar_id` | tidak ada di `ppdb_periode` live | Perlu dipilih admin / mapping periode → tahun ajar |
| Penempatan: `ms_jenjang_id` | `ppdb_periode.ms_jenjang_id` | Tersedia |
| Penempatan: `ms_pengguna_id` | — | Petugas proses konversi |

### 8.5 Potensi kehilangan informasi saat konversi

**[F]** Data SPMB yang **tidak memiliki padanan** di `ms_siswa` saat ini:

- Identitas: `nik`, `no_kk`, `agama`, `kewarganegaraan`, `nama_panggilan`, `anak_ke`, `cita_cita`, `hobi`, `status_yatim_piatu`, jumlah saudara kandung/tiri.
- Kesehatan/kondisi: `berkebutuhan_khusus`, `penyakit`, `alergi`, `tinggi_badan`, `berat_badan`, `ukuran_baju`.
- Bantuan sosial: `penerima_bantuan_sosial`, `nomor_bantuan_sosial`.
- Alamat detail: `provinsi`, `kabupaten`, `kecamatan`, `kelurahan_desa`, `rt`, `rw`, `kode_pos`, `jenis_tempat_tinggal`, `jarak_ke_sekolah`, `waktu_tempuh_ke_sekolah`, `moda_transportasi`.
- Orang tua/wali lengkap: NIK, tempat/tanggal lahir, pendidikan, pekerjaan, penghasilan, telepon, berkebutuhan khusus, `bersedia_orang_tua_asuh`.
- Pendidikan asal: `asal_sekolah`, `npsn_asal_sekolah`, `alamat_asal_sekolah`, `jenjang_asal`, `tahun_lulus`, `nomor_ijazah`.
- Berkas (368) dan jawaban (715) sepenuhnya di luar `ms_siswa`.

**[A]** Jika konversi hanya menyalin field `ms_siswa` yang ada, maka informasi penting untuk raport/administrasi (NIK, KK, agama, alamat detail, data orang tua, asal sekolah, berkas) akan hilang dari data induk siswa kecuali tetap diakses melalui relasi `ppdb_pendaftaran`.

### 8.6 Mekanisme mencegah konversi ganda & implementasi saat ini

**[F]**
- Kolom `ppdb_pendaftaran.ms_siswa_id` (nullable) adalah satu-satunya penanda tautan yang tersedia, dan sudah ada di `$fillable` serta relasi `ms_siswa()`.
- **Belum ada** implementasi konversi calon siswa → `ms_siswa` maupun → `ms_penempatan_siswa`. Pencarian di `app/Http/Controllers/PPDB`, `app/Http/Livewire/PPDB`, dan `app/Services/PPDB` tidak menemukan `Siswa::create` atau `PenempatanSiswa::create` untuk data PPDB.
- `Verifikasi\Diterima::terimaPendaftaran()` hanya mengubah status menjadi `diterima`.
- Tidak ada unique constraint / index pada `ms_siswa_id` di `ppdb_pendaftaran`, dan tidak ada kolom `converted_at` / `converted_by`.
- **[A] Risiko:** Tanpa guard transaksi + pengecekan `ms_siswa_id IS NULL` (atau penanda idempoten lain), implementasi konversi nanti sangat rawan membuat siswa ganda, terutama karena tombol aksi bisa dipicu berulang.

---

## 9. Alur Pengelolaan Siswa Saat Ini

### 9.1 Siswa baru (manual)

`resources/views/akademik/siswa.blade.php` → `@livewire('akademik.siswa.create')` → event `showCreateSiswa(jenjang, tahunAjar)` → `Akademik\Siswa\Create::save()`:

1. Validasi inline (`nama_siswa`, `telepon`, `ms_kelas_id`, `ms_jenjang_id`, `ms_tahun_ajar_id`).
2. `DB::beginTransaction()`.
3. `Siswa::create(...)` (nama di-uppercase oleh mutator; telepon dinormalisasi `HelperController::normalizePhoneNumber`).
4. `PenempatanSiswa::create(...)` dengan `ms_pengguna_id = auth()->id()`.
5. `EduCard::updateOrCreate(...)` bila `form.educard` diisi.
6. `DB::commit()`, emit `refreshSiswas`.

Bukti: `app/Http/Livewire/Akademik/Siswa/Create.php:100-186`.

### 9.2 Import siswa

`Akademik\Siswa\Import`:
- `ImportSiswa` (`ToCollection`, `WithHeadingRow`) membaca kolom `nama` dan `telepon`.
- `createPenempatan()` mengecek duplikasi nama terhadap `Siswa::pluck('nama_siswa')` (seluruh tabel, bukan per jenjang/kelas), lalu membuat `Siswa` + `PenempatanSiswa` per baris.
- Tidak menyimpan NISN, TTL, JK, alamat, orang tua.
- Bukti: `Import.php:93-158`, `app/Imports/ImportSiswa.php:29-39`.

### 9.3 Edit / detail

- `Edit::loadDataSiswa($id)` menerima `ms_penempatan_siswa_id`, memuat `PenempatanSiswa` + `ms_siswa.ms_educard` + `ms_jenjang`, `ms_tahun_ajar`, `ms_kelas`, `ms_pengguna`.
- `updateSiswa()` mengupdate data `ms_siswa` dan data penempatan (`ms_kelas_id`, `ms_jenjang_id`, `ms_tahun_ajar_id`, `ms_pengguna_id`) dalam transaksi.
- Bukti: `Edit.php:45-226`.

### 9.4 Hapus

- `Delete::deleteSiswa()` menerima `ms_penempatan_siswa_id`, menolak jika ada `TagihanSiswa`, `TransaksiTabungan`, atau `TransaksiEduPay` untuk siswa; lalu soft-delete penempatan; `cleanupSiswa()` menghapus `ms_siswa` hanya jika sudah tidak ada penempatan lain dan tidak ada tagihan.
- `BulkDelete` melakukan hal serupa secara massal.
- Bukti: `Delete.php:28-104`, `BulkDelete.php:26-135`.

### 9.5 Kenaikan kelas / mutasi kelas / tahun ajar

- `Promote` (dua implementasi: `Akademik\Kelas\Promote` dan `Akademik\PenempatanSiswa\Kelas\Promote`): mencari tahun ajar berikut berdasarkan `ms_tahun_ajar_id > selected` (bukan `urutan`), lalu insert penempatan baru di tahun berikut untuk siswa terpilih; penempatan lama tetap ada.
- `Change` (dua implementasi): update `ms_kelas_id` pada penempatan terpilih.
- Tidak ada penanganan khusus untuk perpindahan jenjang atau siswa keluar/pindah sekolah.
- Bukti: `PenempatanSiswa/Kelas/Promote.php`, `PenempatanSiswa/Kelas/Change.php`, `Kelas/Promote.php`, `Kelas/Change.php`.

### 9.6 Penerimaan SPMB → siswa aktif

**[F]** Belum tersedia. Alur PPDB berhenti pada `status = 'diterima'` (`Verifikasi/Diterima.php:69-76`). Kolom `ppdb_pendaftaran.ms_siswa_id` masih kosong untuk seluruh 149 pendaftaran.

### 9.7 Alur alternatif (legacy/paralel)

- `resources/views/akademik/kelas.blade.php` memakai `akademik.kelas.{change,promote}` untuk mutasi/kenaikan kelas (paralel dengan menu Penempatan Siswa).
- `Keuangan/PenempatanSiswa/*` menampilkan data penempatan dari sisi Keuangan (read/agregasi), tanpa operasi mutasi kelas/kenaikan.
- Dashboard Gtk memilih siswa langsung berdasarkan `ms_siswa_id` (bukan `ms_penempatan_siswa_id`) dan menyimpan `gtk_pemesanan.ms_siswa_id` (473 baris).

---

## 10. Temuan Integritas Data

Seluruh angka di bawah adalah hasil query `SELECT` read-only pada database live `myarrimayah` (2026-12-21).

### 10.1 Ringkasan kuantitatif

| Pemeriksaan | Hasil [F] |
| --- | --- |
| Jumlah `ms_siswa` | 482 |
| `ms_siswa` soft-deleted | 0 |
| Jumlah `ms_penempatan_siswa` | 482 |
| `ms_penempatan_siswa` soft-deleted | 0 |
| Relasi siswa↔penempatan | 482 vs 482 (1:1 saat ini) |
| Siswa tanpa penempatan | 0 |
| Penempatan tanpa siswa (orphan) | 0 |
| Penempatan tanpa kelas valid | 0 |
| Penempatan tanpa tahun ajar valid | 0 |
| Penempatan tanpa jenjang valid | 0 |
| Penempatan ganda per `(ms_siswa_id, ms_tahun_ajar_id)` | 0 |
| Penempatan dengan jenjang ≠ jenjang kelas | 0 |
| Penempatan dengan tahun ajar ≠ tahun ajar kelas | 0 |
| `ms_siswa.nisn` terisi | **0** (semua NULL) |
| NISN duplikat (non-null) | tidak ada baris |
| Duplikat nama + tanggal lahir | tidak ada |
| Duplikat identitas lengkap (nama, JK, TTL, ayah, ibu) | tidak ada |

### 10.2 Kualitas isi `ms_siswa`

| Kolom | Jumlah kosong (NULL/string kosong) dari 482 |
| --- | --- |
| `nisn` | 482 |
| `tempat_lahir` | 482 |
| `tanggal_lahir` | 482 |
| `jenis_kelamin` | 0 (semua `'Laki - Laki'`, nilai default) |
| `alamat` | 482 |
| `nama_ayah` | 482 |
| `nama_ibu` | 482 |
| `telepon` | 482 |

**[F]** Artinya dataset siswa saat ini hanya berisi `nama_siswa` (dan jenis kelamin default), belum layak sebagai data induk lengkap untuk raport/administrasi.

### 10.3 Distribusi penempatan

- Tahun ajar: seluruh 482 berada pada `ms_tahun_ajar_id = 1` (`2026- 2027`).
- Jenjang: 251 siswa di jenjang 1 (SD), 171 di jenjang 3 (TK), 60 di jenjang 4 (KB).
- Kelas: 21 kelas terisi (SD 12 kelas, TK 6 kelas, KB 3 kelas) dengan jumlah siswa per kelas 14–30.
- `ms_pengguna_id` penempatan: seluruh 482 bernilai `'7'` (string), hanya 1 petugas.

### 10.4 Data SPMB (lihat juga Section 8)

- 149 pendaftaran, 134 `diterima`, 0 tertaut ke `ms_siswa`.
- `ppdb_calon_siswa` NISN: 123 kosong dari 145, 17 bernilai `0000000000`, 2 bernilai `1234567890`. Hanya 22 baris memiliki NISN 10 digit dan hanya sebagian kecil yang tampak valid.
- Duplikasi NISN di level SPMB: `0000000000` ×17, `1234567890` ×2.
- 4 pendaftaran belum memiliki data calon siswa (dari 149 vs 145 dengan data calon).

### 10.5 Data referensi lain yang terisi

| Tabel | Baris [F] |
| --- | --- |
| `ms_educard` | 2 (menunjuk `ms_siswa_id` 1 dan 4) |
| `ms_kuitansi_pembayaran_tagihan_siswa` | 3 (template) |
| `ms_whatsapp_tagihan_siswa` | 1 (template) |
| `ms_whatsapp_pembayaran_tagihan_siswa` | 1 (template) |
| `gtk_pemesanan` | 473 (semua `ms_siswa_id` terisi) |
| `ms_tagihan_siswa`, `ms_transaksi_tagihan_siswa`, `dt_transaksi_tagihan_siswa` | 0 |
| `ms_penempatan_ekstrakurikuler` | 0 |
| `ms_presensi_siswa` | 0 |
| `ms_saldo_tabungan`, `ms_transaksi_tabungan`, `ms_saldo_edupay`, `ms_transaksi_edupay`, `ms_transaksi_kantin` | 0 |
| `ms_ekstrakurikuler` | 10 |

---

## 11. Potensi Masalah dan Risiko

### 11.1 Risiko data

1. **[F] Database belum memiliki constraint integritas.** `ms_penempatan_siswa` tidak memiliki FK, index sekunder, atau unique constraint. Penempatan ganda hanya dicegah manual di `Promote` dan `sudahDinaikkan()`, tidak di `Create`/`Edit`/`Import`.
2. **[F] Tidak ada status siswa.** Skema tidak menangani siswa aktif/lulus/keluar/pindah sekolah. Satu-satunya cara "keluar" adalah soft-delete penempatan, dan `cleanupSiswa()` dapat menghapus `ms_siswa` bila tidak ada penempatan/tagihan. Ini berisiko menghilangkan jejak alumni.
3. **[F] NISN belum terkelola.** Semua NISN siswa kosong; SPMB berisi NISN dummy duplikat, sementara `ms_siswa` memiliki `UNIQUE` pada `nisn`. Insert SPMB mentah akan gagal untuk duplikat.
4. **[F] Enum jenis kelamin tidak konsisten.** `'Laki - Laki'` vs `'Laki-Laki'`. Copy langsung berpotensi error/truncation pada mode strict.
5. **[F] `ms_pengguna_id` penempatan bertipe `varchar(50)`.** Tidak cocok dengan PK `ms_pengguna_id` (bigint unsigned); relasi membandingkan string dengan integer.
6. **[F] Satu siswa bisa punya banyak penempatan lintas tahun (by design), tetapi kode Read (Keuangan/Akademik Index) mengasumsikan filter `ms_jenjang_id`/`ms_tahun_ajar_id` pada `ms_penempatan_siswa`.** Jika suatu saat ada 2 tahun ajar, query yang tidak memfilter tahun dengan benar bisa menggandakan siswa. Catatan: `PenempatanSiswa/Kelas/Index.php:71-74` menghitung `totalSiswa` lewat `whereHas('ms_kelas', ...)` yang mempercayai `ms_kelas`, sedangkan query lain memakai kolom penempatan langsung.
7. **[F] Inkonsistensi sumber jenjang/tahun ajar.** Data live saat ini konsisten (0 mismatch `penempatan.ms_jenjang_id` vs `ms_kelas.ms_jenjang_id`), tetapi `Promote` menyimpan `ms_jenjang_id` dari penempatan lama (`$p->ms_jenjang_id`), bukan dari kelas tujuan. Jika jenjang/kelas tidak sinkron, akan tercipta inkonsistensi baru.

### 11.2 Risiko perubahan struktur terhadap modul berjalan

- **[F] Query `join('ms_siswa', 'ms_penempatan_siswa.ms_siswa_id', '=', 'ms_siswa.ms_siswa_id')`** muncul di banyak Livewire (mis. `Akademik/Siswa/Index.php:129`, `Keuangan/PenempatanSiswa/Siswa/Index.php:129`, `Akademik/Kelas/Change.php:115`). Nama tabel/kolom/PK tidak bisa diubah tanpa menyentuh semua query ini.
- **[F] Agregasi/relasi `hasManyThrough` dan `withSum` di Keuangan** bergantung pada `ms_penempatan_siswa_id` dan kolom relasi (`ms_tagihan_siswa.ms_penempatan_siswa_id`, `ms_transaksi_tagihan_siswa`, `dt_transaksi_tagihan_siswa`). Bukti: `Keuangan/PenempatanSiswa/Siswa/Index.php:135-174`.
- **[F] Pola polimorfik `user_id` + `user_type='siswa'`** dipakai lintas Keuangan/SmartCanteen (`Siswa.php:49-94`, `144-148`). Perubahan makna `ms_siswa_id` akan merusak transaksi tabungan/EduPay/kantin.
- **[F] Gtk (`gtk_pemesanan.ms_siswa_id`) menaut langsung ke siswa, bukan penempatan.** Perubahan identitas siswa atau penggabungan siswa (merge) berdampak pada 473 pemesanan Gtk.
- **[F] `ppdb_pendaftaran.ms_siswa_id`** sudah ada tetapi belum punya index/FK; penambahan FK nanti akan gagal jika ada data orphan.

### 11.3 Risiko UX/operasional

- **[F] Duplikasi komponen** `Akademik\Kelas\*` vs `Akademik\PenempatanSiswa\Kelas\*` berisiko perbaikan tidak sinkron (keduanya sudah berbeda: versi `PenempatanSiswa` punya import `Auth`, versi `Kelas` memakai helper `auth()`).
- **[F] Import siswa dedup hanya berdasarkan nama** (`Import.php:113`), sehingga dua siswa bernama sama (mis. nama umum) akan salah satu dilewati.
- **[F] `Promote` menentukan tahun ajar berikut dengan `ms_tahun_ajar_id > selected`** (`Promote.php:44-46`), bukan `urutan`/tanggal. Jika ID tahun ajar tidak berurutan kronologis, kenaikan kelas bisa salah tujuan.
- **[F] `Promote` tidak mengunci `ms_kelas`/penempatan dan tidak memakai `SoftDeletes` saat cek duplikat?** Query `PenempatanSiswa::whereIn(...)` memakai global scope `SoftDeletes`, jadi penempatan yang sudah di-soft-delete tidak dihitung; insert ulang bisa menghasilkan dua baris dengan tahun ajar sama (satu terhapus). Bukan bug fatal, tetapi perlu dipahami saat redesign.
- **[F] Edit penempatan memungkinkan ubah `ms_jenjang_id`/`ms_tahun_ajar_id` bebas** tanpa memvalidasi konsistensi terhadap kelas (`Edit.php:154-162`).
- **[F] `GetContent`/view `akademik/penempatan-siswa.blade.php` memuat `akademik.siswa.detail`, `create`, `edit`, `delete`, `import`, `import-telepon`, `import-edu-card`**, sehingga perubahan komponen siswa berdampak ke dua halaman.

---

## 12. Ketergantungan Legacy

### 12.1 Skema tanpa migration

**[F]** Tidak ada migration yang membuat `ms_siswa` atau `ms_penempatan_siswa`. Daftar migration di `database/migrations/` hanya mencakup framework, PPDB, periode akademik, mata pelajaran, penugasan guru, jadwal mengajar, dan tabel Gtk (`kegiatan`, `periode_jenjang`, `sesi`, `jadwal`, `pemesanans`, `riwayat_pemesanans`). Karena itu:

- `php artisan migrate` pada database kosong tidak menghasilkan `ms_siswa`, `ms_penempatan_siswa`, `ms_kelas`, `ms_jenjang`, `ms_tahun_ajar`.
- Perubahan skema MDS harus memakai migration **additif** terhadap database yang sudah ada, dan tidak boleh mengandalkan `migrate:fresh`.

### 12.2 Kolom/nama legacy yang menjadi kontrak

| Kontrak legacy | Dipakai oleh | Catatan |
| --- | --- | --- |
| PK `ms_siswa.ms_siswa_id` | `Siswa`, `PenempatanSiswa`, `PPDBPendaftaran`, `EduCard`, `PresensiSiswa`, `Gtk`, tabel transaksi `user_id` | Identitas stabil; jangan diganti |
| PK `ms_penempatan_siswa.ms_penempatan_siswa_id` | `PenempatanSiswa` + `hasManyThrough` Keuangan, `ms_tagihan_siswa`, `ms_transaksi_tagihan_siswa`, `ms_keranjang_tagihan_siswa`, `ms_penempatan_ekstrakurikuler`, `ms_presensi_siswa` | Prefix `ms_` dan snake_case |
| Kolom `ms_jenjang_id`, `ms_tahun_ajar_id` **di dua tempat** (`ms_penempatan_siswa` dan `ms_kelas`) | Query filter Akademik/Keuangan; `Kelas.php` | Redundan; live saat ini sinkron (0 mismatch), tetapi berisiko drift |
| `user_id` + `user_type='siswa'` | `Siswa.php` relasi tabungan/EduPay/kantin | Bukan morph standar Laravel |
| Enum `'Laki - Laki'` | `ms_siswa`, data 482 siswa | Berbeda dari SPMB |
| `ms_pengguna_id` varchar di penempatan | `PenempatanSiswa::ms_pengguna()`, audit petugas | Tipe tidak konsisten |
| Nama method relasi snake_case | `ms_siswa`, `ms_kelas`, `ms_tahun_ajar`, `ms_jenjang`, `ms_pengguna`, `ms_penempatan_siswa` | Dipakai di eager-load string `with([...])`; rename akan memutus banyak class |
| Kolom non-model di query mentah | `resources/views/EXPORTS/*.blade.php` | Lihat daftar file di Section 14 |

### 12.3 Ketergantungan query mentah / builder

- `DB::table('ms_penempatan_siswa')->insert($insertData)` di `Akademik/Kelas/Promote.php:124` dan `Akademik/PenempatanSiswa/Kelas/Promote.php:123` — bypass Eloquent event/mutator.
- `PenempatanSiswa::whereIn(...)->update(...)` di `Change.php` (tanpa `updated_at`? Eloquent mass update otomatis mengisi `updated_at`; query builder murni tidak).
- `join('ms_siswa', ...)` di banyak komponen.
- Raw SQL di `Kelas::totalEstimasi()` / `totalDibayarkan()` yang join tabel legacy `ms_tagihan` dan `dt_transaksi` (`Kelas.php:89-102`) — **[F] tabel-tabel ini tidak termasuk audit utama tetapi menunjukkan pola legacy yang sama**.
- `withCount`/`withSum` di `Keuangan/PenempatanSiswa/Siswa/Index.php:135-174` bergantung pada kolom status transaksi dan FK `ms_penempatan_siswa_id`.

### 12.4 `HasFactory` tanpa factory

**[F]** `Siswa` dan `PenempatanSiswa` sama-sama `use HasFactory`, tetapi `database/factories` tidak memiliki `SiswaFactory` maupun `PenempatanSiswaFactory`. Ini konsisten dengan AGENTS (semua factory yang ada berisi `definition()` kosong untuk model lain). Tidak ada test suite (`tests/` tidak ada), sehingga perubahan struktur tidak terlindungi regression test.

---

## 13. Rekomendasi Arsitektur Master Data Siswa

> Seluruh rekomendasi bersifat **usulan rancangan**, bukan implementasi. Tidak ada perubahan yang dilakukan pada audit ini.

### 13.1 Prinsip

1. **Pertahankan identitas stabil** `ms_siswa.ms_siswa_id` dan `ms_penempatan_siswa.ms_penempatan_siswa_id` agar seluruh query/relasi yang sudah berjalan tetap kompatibel.
2. **Aditif, bukan destruktif.** Tambahkan kolom/tabel baru; jangan hapus/rename kolom lama pada tahap awal.
3. **Satu sumber kebenaran identitas siswa.** `ms_siswa` tetap menjadi master identitas; `ppdb_pendaftaran.ms_siswa_id` menjadi tautan konversi (dengan guard idempoten).
4. **Pisahkan identitas dari penempatan.** Identitas (biodata) di `ms_siswa` (atau tabel profil turunan); penempatan akademik per tahun di `ms_penempatan_siswa`. Jangan menyimpan status akademik penting hanya di penempatan.
5. **Transaksi & audit.** Semua mutasi lintas tabel dalam `DB::transaction`/`DB::beginTransaction` sesuai pola file terdekat, dan catat petugas.
6. **Jangan mengandalkan migration untuk membentuk skema legacy.** Migration baru harus `Schema::hasColumn`/`hasTable` guard atau ditulis sebagai perubahan aditif yang aman.

### 13.2 Usulan struktur data (bertahap)

**Tahap A — Hardening tanpa mengubah kontrak:**

- Tambahkan index pada `ms_penempatan_siswa` (`ms_siswa_id`, `ms_kelas_id`, `ms_tahun_ajar_id`, `ms_jenjang_id`) dan pertimbangkan unique index `(ms_siswa_id, ms_tahun_ajar_id, deleted_at)` atau setara untuk mencegah penempatan ganda (perlu analisis apakah satu siswa boleh dua penempatan dalam satu tahun ajar, mis. pindah jenjang di tahun yang sama).
- Tambahkan index pada `ppdb_pendaftaran.ms_siswa_id`.
- Normalisasi tipe `ms_penempatan_siswa.ms_pengguna_id` (analisis dampak data `'7'` → bigint) atau dokumentasikan sebagai string.
- Jangan ubah enum `jenis_kelamin` langsung; sediakan strategi mapping di layer aplikasi/konversi, atau perubahan enum terencana yang mencakup data 482 siswa.

**Tahap B — Melengkapi Master Data Siswa (aditif):**

- Tambahkan kolom identitas yang saat ini hilang dari SPMB: `nik`, `no_kk`, `agama`, `kewarganegaraan`, `nama_panggilan`, `anak_ke`, `jenis_kelamin` konsisten, `status_siswa` (aktif/lulus/keluar/pindah), `tanggal_masuk`, `tanggal_keluar`, `foto`, dll. — setelah memetakan kebutuhan modul (raport, administrasi, Dapodik).
- Pertimbangkan tabel profil turunan (mis. `ms_siswa_alamat`, `ms_siswa_ortu`, `ms_siswa_pendidikan_sebelumnya`) atau kolom JSON untuk data kaya, agar informasi SPMB tidak hilang dan master tetap ringkas.
- Pertimbangkan tabel riwayat status siswa (`ms_riwayat_status_siswa`) untuk alumni/keluar/pindah.

**Tahap C — Konversi SPMB idempoten (desain, belum implementasi):**

- Alur konversi berbasis `ppdb_pendaftaran` berstatus `diterima`:
  1. Validasi `ms_siswa_id IS NULL` di dalam transaksi (kunci baris dengan `lockForUpdate`).
  2. Normalisasi NISN: kosongkan/dedup NISN dummy; tangani konflik unique `ms_siswa.nisn` dengan kebijakan (mis. tolak/isi manual/ubah constraint).
  3. Transformasi `jenis_kelamin` (`'Laki-Laki'` → `'Laki - Laki'` atau sebaliknya).
  4. Buat `ms_siswa` + `ms_penempatan_siswa` (kelas, tahun ajar, jenjang dipilih admin; `ms_jenjang_id` dari `ppdb_periode` sebagai default).
  5. Set `ppdb_pendaftaran.ms_siswa_id`, `converted_at`, `converted_by` (kolom audit baru).
  6. Idempoten: cek `ms_siswa_id` dan/atau unique guard.
- Pertahankan seluruh data SPMB di tabel `ppdb_*`; jangan hapus setelah konversi.
- Union/integrasi siswa legacy (482 nama kosong) dengan siswa hasil konversi perlu aturan dedup berbasis identitas (nama + TTL + NIK/KK), bukan nama saja.

**Tahap D — Konsolidasi komponen (setelah data stabil):**

- Satukan `Akademik\Kelas\*` dan `Akademik\PenempatanSiswa\Kelas\*`; pilih satu route/navigasi supaya tidak ada dua pintu mutasi.
- Pastikan semua query penempatan memfilter `ms_tahun_ajar_id` secara eksplisit.
- Ganti `Promote` agar memakai `urutan`/tanggal tahun ajar, dan validasi `ms_jenjang_id` mengikuti kelas tujuan.

**Tahap E — Test & observability:**

- Tambahkan test feature untuk skenario: siswa baru, kenaikan kelas, pindah kelas, pindah jenjang, penempatan ganda, konversi ganda, siswa keluar, hapus siswa yang punya tagihan/transaksi.
- Tambahkan pengecekan integritas terjadwal (query orphan, duplikasi, mismatch jenjang/tahun).

---

## 14. Daftar File Penting beserta Path

### 14.1 Model & konfigurasi inti

- `app/Models/Siswa.php`
- `app/Models/PenempatanSiswa.php`
- `app/Models/Kelas.php`
- `app/Models/Jenjang.php`
- `app/Models/TahunAjar.php`
- `app/Models/PenempatanEkstrakurikuler.php`
- `app/Models/EduCard.php`
- `app/Models/TagihanSiswa.php`
- `app/Models/TransaksiTagihanSiswa.php`
- `app/Models/KeranjangTagihanSiswa.php`
- `app/Models/TransaksiTabungan.php`
- `app/Models/TransaksiEduPay.php`
- `app/Models/SmartPass/PresensiSiswa.php`
- `app/Models/SmartCanteen/TransaksiSmartCanteen.php`
- `app/Models/SmartCanteen/KeranjangSmartCanteen.php`
- `app/Models/KoperasiPintar/TransaksiPenjualanProdukKoperasi.php`

### 14.2 Model SPMB/PPDB

- `app/Models/PPDBPendaftaran.php`
- `app/Models/PPDBCalonSiswa.php`
- `app/Models/PPDBOrangTua.php`
- `app/Models/PPDBAlamat.php`
- `app/Models/PPDBPendidikan.php`
- `app/Models/PPDBPeriode.php`
- `app/Models/PPDBGelombang.php`
- `app/Models/PPDBJalur.php`
- `app/Models/PPDBBerkas.php`
- `app/Models/PPDBJawaban.php`
- `app/Models/PPDBPertanyaan.php`

### 14.3 Controller

- `app/Http/Controllers/Akademik/SiswaController.php`
- `app/Http/Controllers/Akademik/PenempatanSiswaController.php`
- `app/Http/Controllers/Keuangan/PenempatanSiswaController.php`
- `app/Http/Controllers/Keuangan/LaporanTagihanSiswa.php`
- `app/Http/Controllers/Keuangan/TransaksiTagihanSiswa.php`
- `app/Http/Controllers/Keuangan/TransaksiTabunganSiswa.php`
- `app/Http/Controllers/Keuangan/TransaksiEduPaySiswa.php`
- `app/Http/Controllers/PPDB/PPDBAdminController.php`
- `app/Http/Controllers/PPDB/PPDBOrangTuaController.php`

### 14.4 Livewire — Akademik

- `app/Http/Livewire/Akademik/Siswa/Create.php`
- `app/Http/Livewire/Akademik/Siswa/Edit.php`
- `app/Http/Livewire/Akademik/Siswa/Delete.php`
- `app/Http/Livewire/Akademik/Siswa/BulkDelete.php`
- `app/Http/Livewire/Akademik/Siswa/Detail.php`
- `app/Http/Livewire/Akademik/Siswa/Index.php`
- `app/Http/Livewire/Akademik/Siswa/Import.php`
- `app/Http/Livewire/Akademik/Siswa/ImportTelepon.php`
- `app/Http/Livewire/Akademik/Siswa/ImportEduCard.php`
- `app/Http/Livewire/Akademik/Siswa/Export.php`
- `app/Http/Livewire/Akademik/PenempatanSiswa/Kelas/{Index,Change,Promote,Detail}.php`
- `app/Http/Livewire/Akademik/PenempatanSiswa/Siswa/Index.php`
- `app/Http/Livewire/Akademik/Kelas/{Change,Promote,Delete,Index,Detail}.php`
- `app/Http/Livewire/Akademik/Jenjang/Delete.php`
- `app/Http/Livewire/Akademik/TahunAjaran/Delete.php`
- `app/Http/Livewire/Akademik/PenempatanEkstrakurikuler/*`
- `app/Http/Livewire/FormulirEkstrakurikuler/Index.php`

### 14.5 Livewire — Keuangan

- `app/Http/Livewire/Keuangan/PenempatanSiswa/Kelas/{Index,Detail}.php`
- `app/Http/Livewire/Keuangan/PenempatanSiswa/Siswa/{Index,Detail}.php`
- `app/Http/Livewire/Keuangan/TagihanSiswa/{Create,Edit,Delete,Index,Detail,Manage}.php`
- `app/Http/Livewire/Keuangan/TransaksiTagihanSiswa/{Index,DataSiswa,DataTagihan,DataKeranjang,AksiTambah,Cicilan,Detail,Histori,Delete}.php`
- `app/Http/Livewire/Keuangan/TransaksiTabunganSiswa/{DataSiswa,DataTabungan}.php`
- `app/Http/Livewire/Keuangan/TransaksiEduPaySiswa/{DataSiswa,DataEduPay,Delete}.php`
- `app/Http/Livewire/Keuangan/Laporan{Tagihan,Tabungan,EduPay,RekapitulasiKeuangan}Siswa/*`
- `app/Http/Livewire/Keuangan/Parameter/{Siswa,JenjangTahunAjarSiswa}.php`
- `app/Http/Livewire/Keuangan/Widget/KartuJumlahSiswa.php`

### 14.6 Livewire — PPDB & Gtk

- `app/Http/Livewire/PPDB/Admin/Verifikasi/Diterima.php`
- `app/Http/Livewire/PPDB/Admin/Pendaftar/Create.php`
- `app/Http/Livewire/PPDB/Admin/Pendaftar/Edit.php`
- `app/Http/Livewire/PPDB/Pendaftaran/{FormSiswa,DetailSiswa,EditSiswa}.php`
- `app/Http/Livewire/Gtk/Admin/Monitoring/*`
- `app/Http/Livewire/Gtk/Admin/Pemesanan/*`
- `app/Http/Livewire/Gtk/Jadwal/Index.php`

### 14.7 Services

- `app/Services/Akademik/AkademikDashboardDataService.php`
- `app/Services/Reports/TagihanSiswaReportService.php`
- `app/Services/Reports/LaporanTagihanSiswaReportService.php`
- `app/Services/Reports/TagihanSiswaDetailReportService.php`
- `app/Services/Reports/LaporanTabunganSiswaReportService.php`
- `app/Services/Reports/LaporanEduPaySiswaReportService.php`
- `app/Services/Reports/EkstrakurikulerSiswaReportService.php`
- `app/Services/Reports/DaftarSiswaEkstrakurikulerReportService.php`
- `app/Services/Reports/JenisTagihanSiswaReportService.php`
- `app/Services/Reports/LaporanPembayaranTagihanSiswaReportService.php`
- `app/Services/Gtk/GtkPublicPortalService.php`
- `app/Services/Gtk/RekapDataService.php`
- `app/Services/Gtk/GtkDashboardService.php`
- `app/Services/Gtk/JadwalKelasReportService.php`

### 14.8 Routes & Views

- `routes/web.php` (Akademik `siswa`, `penempatan-siswa`; Keuangan `administrasi.penempatan-siswa`; PPDB; Gtk)
- `resources/views/akademik/siswa.blade.php`
- `resources/views/akademik/penempatan-siswa.blade.php`
- `resources/views/akademik/kelas.blade.php`
- `resources/views/keuangan/administrasi/penempatan-siswa.blade.php`
- `resources/views/livewire/akademik/siswa/*.blade.php`
- `resources/views/livewire/akademik/penempatan-siswa/**/*.blade.php`
- `resources/views/livewire/akademik/kelas/{change,promote}.blade.php`
- `resources/views/livewire/keuangan/penempatan-siswa/**/*.blade.php`
- `resources/views/livewire/keuangan/{laporan-*,parameter,tagihan-siswa,transaksi-tagihan-siswa}/...`
- `resources/views/EXPORTS/{siswa-export,educard-siswa-export,telepon-siswa-export,saldo-edupay-siswa,saldo-tabungan-siswa-export,laporan-rekap-edupay,rekap-tabungan-siswa-export}.blade.php`

### 14.9 Import / Export / Request / Migration

- `app/Imports/{ImportSiswa,ImportTeleponSiswa,ImportEduCardSiswa}.php`
- `app/Exports/{ExportSiswa,ExportTeleponSiswa,ExportEduCardSiswa,ExportTabunganSiswa,ExportSaldoTabunganSiswa,ExportSaldoEduPay,ExportTagihanSiswa,ExportPembayaranTagihanSiswa,ExportRekapTabunganSiswa,ExportOverviewTabungan,ExportOverviewPembayaran,ExportPembayaranJenis,ExportPembayaranKategori,TemplateImportSiswa}.php`
- `app/Http/Requests/{StorePenempatanSiswaRequest,UpdatePenempatanSiswaRequest}.php` (stub; tidak memvalidasi)
- `database/migrations/` — **tidak ada** migration untuk `ms_siswa`/`ms_penempatan_siswa`; PPDB tables ada di `2026_10_09_*` s.d. `2026_10_15_*`; kolom `ms_siswa_id` di `ppdb_pendaftaran` berasal dari `2026_10_10_232358_create_ppdb_pendaftaran_table.php`
- `docs/architecture/database.md` (referensi arsitektur DB; catatan: live `ppdb_periode` memakai `ms_jenjang_id`, bukan `ms_tahun_ajar_id`)
- `docs/known-issues.md`

---

## 15. Kesimpulan dan Tahapan Pengembangan

### 15.1 Kesimpulan

**[F]**
1. **Model `Siswa`** adalah model Eloquent ringan tanpa cast, hanya memiliki mutator uppercase nama, soft delete, dan relasi ke penempatan, tagihan (through), tabungan, EduPay, EduCard, dan SmartCanteen. Skema live: `ms_siswa` tanpa FK, UNIQUE `nisn`, enum `jenis_kelamin` dengan nilai `'Laki - Laki'`, 482 baris yang **hanya terisi nama** (seluruh field lain kosong/default). Tidak ada migration.
2. **Model `PenempatanSiswa`** menghubungkan siswa ke kelas, tahun ajar, jenjang, dan petugas. Skema live: `ms_penempatan_siswa` tanpa FK, tanpa index selain PK, tanpa unique constraint; `ms_pengguna_id` bertipe `varchar(50)`. 482 baris, relasi 1:1 dengan siswa, 0 orphan, 0 duplikat, seluruhnya di tahun ajar 1.
3. **Dependensi:** 236 file menyentuh `Siswa`/`PenempatanSiswa`; 4 modul aktif (Akademik, Keuangan, Ekstrakurikuler, Gtk) dan 3 modul dormant (SmartCanteen, KoperasiPintar, SmartPass). PPDB baru memiliki relasi `ms_siswa()` yang belum dipakai.
4. **Temuan risiko terbesar:**
   - Tidak ada FK/index/unique di `ms_penempatan_siswa` → integritas hanya di aplikasi; penempatan ganda bisa terjadi lewat `Create`/`Edit`/`Import`.
   - Tidak ada status siswa → siswa keluar/pindah sekolah hanya ditangani dengan soft-delete dan cleanup siswa.
   - Kualitas data `ms_siswa` sangat rendah (hanya nama) dan NISN seluruhnya kosong.
   - Ketergantungan luas pada nama kolom/PK legacy dan join langsung (`ms_siswa_id`, `ms_penempatan_siswa_id`, `user_id`+`user_type`) → rename/drop berbahaya.
   - `ppdb_pendaftaran.ms_siswa_id` ada tetapi tanpa konversi, tanpa guard idempoten, tanpa index.
   - Enum `jenis_kelamin` berbeda antara `ms_siswa` dan `ppdb_calon_siswa`.
   - Duplikasi komponen penempatan (`Akademik\Kelas\*` vs `Akademik\PenempatanSiswa\Kelas\*`).
5. **Kesenjangan SPMB vs data induk siswa:**
   - SPMB kaya data (identitas, NIK/KK, agama, alamat detail, orang tua/wali, pendidikan asal, berkas, jawaban) sedangkan `ms_siswa` miskin kolom.
   - Mapping langsung hanya memungkinkan sebagian kecil field; banyak informasi akan hilang kecuali disimpan di tabel/kolom profil turunan atau tetap dirujuk lewat `ppdb_pendaftaran`.
   - SPMB tidak menyediakan kelas/tahun ajar tujuan penempatan; hanya `ppdb_periode.ms_jenjang_id`.
   - Data NISN SPMB tidak layak langsung masuk ke unique constraint `ms_siswa.nisn`.

### 15.2 Tahapan pengembangan yang disarankan

| Tahap | Fokus | Prasyarat keputusan |
| --- | --- | --- |
| 0. Konsolidasi keputusan | Putuskan lingkup MDS, definisi siswa aktif/lulus/keluar, aturan penempatan ganda, sumber kebenaran biodata | Lihat 15.3 |
| 1. Hardening skema (aditif) | Index `ms_penempatan_siswa`, index `ppdb_pendaftaran.ms_siswa_id`, keputusan unique/guard penempatan dan tipe `ms_pengguna_id` | Apakah 1 siswa boleh >1 penempatan per tahun? |
| 2. Perluasan profil siswa | Tambah kolom/tabel identitas yang hilang dari SPMB (NIK, KK, agama, alamat detail, ortu, pendidikan asal, status siswa, riwayat status) | Kebutuhan modul raport/administrasi/Dapodik |
| 3. Konversi SPMB idempoten | Desain alur konversi `diterima` → `ms_siswa` + `ms_penempatan_siswa` + set `ms_siswa_id`, guard transaksi, audit `converted_at/by` | Aturan penentuan kelas/tahun ajar; kebijakan NISN; transformasi enum JK |
| 4. Deduplikasi & backfill data legacy | Lengkapi 482 siswa placeholder dan tangani duplikasi identitas (nama+TTL+NIK/KK), NISN | Sumber data valid untuk backfill |
| 5. Konsolidasi komponen & navigasi | Satukan `Akademik\Kelas\*` dan `Akademik\PenempatanSiswa\Kelas\*`, filter tahun ajar eksplisit, perbaiki `Promote` (urutan/tahun, jenjang dari kelas tujuan) | — |
| 6. Testing & monitoring | Feature test alur siswa/penempatan/konversi; query integritas berkala | — |

### 15.3 Hal yang perlu diputuskan sebelum migration

1. **Identitas siswa:** apakah `ms_siswa_id` tetap menjadi ID tunggal siswa untuk semua modul (termasuk Gtk dan transaksi `user_id`)? (Rekomendasi: ya, pertahankan.)
2. **Model penempatan:** bolehkah satu siswa memiliki lebih dari satu penempatan dalam satu tahun ajar (mis. pindah jenjang di tahun berjalan)? Keputusan ini menentukan unique constraint.
3. **Status siswa:** apakah perlu kolom `status_siswa` dan riwayat (aktif/lulus/keluar/pindah)? Bagaimana perilaku hapus siswa yang sudah punya riwayat transaksi?
4. **Kebijakan NISN:** apakah NISN wajib unik dan boleh kosong? Bagaimana menangani NISN dummy/duplikat dari SPMB?
5. **Enum jenis kelamin:** menyeragamkan ke `'Laki-Laki'`/`'Perempuan'` (mengubah enum `ms_siswa` dan data 482 baris) atau menormalkan di layer aplikasi/konversi?
6. **Kedalaman profil:** apakah biodata SPMB yang kaya dipindahkan ke `ms_siswa` (kolom/tabel turunan) atau tetap di PPDB dan hanya diakses lewat relasi? Ini menentukan risiko kehilangan informasi.
7. **Aturan penempatan saat konversi:** siapa/di mana kelas dan tahun ajar tujuan ditentukan? Apakah `ppdb_periode.ms_jenjang_id` otomatis dipakai sebagai jenjang?
8. **Relasi `ppdb_pendaftaran.ms_siswa_id`:** apakah ditambah kolom audit (`converted_at`, `converted_by`) dan bagaimana guard idempotensinya?
9. **Tipe `ms_penempatan_siswa.ms_pengguna_id`:** normalisasi ke bigint atau pertahankan varchar? Perlu migrasi data `'7'` → `7` bila diubah.
10. **Konsolidasi duplikasi komponen:** komponen mana yang menjadi kanonik (`Akademik\Kelas\*` atau `Akademik\PenempatanSiswa\Kelas\*`)?
11. **Dukungan modul dormant:** apakah SmartCanteen/KoperasiPintar/SmartPass akan dihidupkan lagi? Jika ya, perubahan skema harus mengakomodasi `user_id`+`user_type` dan `ms_presensi_siswa`.
12. **Ketergantungan Gtk:** `gtk_pemesanan.ms_siswa_id` (473 baris) menaut langsung ke siswa; pastikan strategi migrasi/merge siswa tidak memutus data ini.

---

*Laporan ini disusun berdasarkan pemeriksaan read-only kode dan database live. Tidak ada file aplikasi, migration, atau data yang diubah selain pembuatan dokumen ini.*
