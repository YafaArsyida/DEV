# Architecture Decision Review: Master Data Siswa

**Status:** Draft untuk persetujuan pemilik sistem  
**Tanggal:** 2026-12-21  
**Lingkup:** Review kritis 26 keputusan pra-implementasi Master Data Siswa (MDS), tanpa perubahan kode, migration, database, atau data.  
**Referensi utama:** `docs/audit-master-data-siswa.md`, `docs/desain-master-data-siswa.md`, hasil verifikasi read-only database live `myarrimayah`, dan pembacaan route/view/Livewire terkait.

**Legenda status:**

- `RECOMMENDED`: rekomendasi teknis sudah kuat dan dapat dijadikan dasar implementasi setelah verifikasi teknis/UAT yang disebutkan.
- `NEEDS APPROVAL`: membutuhkan keputusan bisnis/pemilik sistem sebelum DDL, perubahan data, atau implementasi alur.
- `NEEDS INVESTIGATION`: membutuhkan investigasi data/teknis tambahan sebelum constraint atau aturan dikunci.

**Legenda bukti:**

- `[F]` fakta yang sudah diverifikasi langsung dari database live, route, view, atau file aplikasi.
- `[A]` asumsi, data yang belum lengkap, atau kesimpulan yang masih membutuhkan verifikasi.

---

## 1. Executive Summary

### 1.1 Tujuan review

Dokumen ini tidak mengulang desain. Review ini menguji apakah 26 keputusan di Bagian 16 `docs/desain-master-data-siswa.md` tetap layak setelah fakta data live dan kompatibilitas legacy diperiksa lebih dalam. Fokus review:

1. Apakah ada keputusan yang sebaiknya diubah, dibatalkan, atau ditunda.
2. Apakah ada risiko data yang belum terlihat pada desain awal.
3. Keputusan mana yang benar-benar teknis dan mana yang membutuhkan persetujuan bisnis.
4. Tahapan implementasi mana yang masih terblokir.

### 1.2 Kesimpulan utama

**Desain inti dipertahankan:** `ms_siswa_id` tetap satu-satunya identitas siswa; 11 tabel inti MDS tetap menjadi kerangka target; penempatan tetap berbasis `ms_penempatan_siswa` dengan satu penempatan aktif per `(ms_siswa_id, ms_tahun_ajar_id)`; NISN/NIK dinormalisasi dan tidak semua unique constraint dipaksakan sekarang; kolom legacy dipertahankan sebagai mirror.

**Ada lima perubahan/rekomendasi kritis terhadap desain:**

1. **Status `CALON` sebaiknya dikeluarkan dari MDS (D-06).** Semua modul existing mengasumsikan siswa memiliki penempatan. Daftar siswa Akademik membaca `ms_penempatan_siswa` yang di-join ke `ms_siswa`. Jika siswa `CALON` tanpa penempatan dibuat di MDS, ia tidak terlihat di alur utama, tidak dapat ditagih, dan menjadi sumber kebenaran kedua di samping SPMB. Rekomendasi: konversi SPMB ke MDS dilakukan bersamaan dengan pembuatan penempatan; pendaftar yang sudah diterima tetapi belum ditempatkan tetap berada di SPMB. Jika bisnis tetap membutuhkan `CALON`, keputusan itu harus disertai audit seluruh alur tanpa penempatan dan persetujuan eksplisit.
2. **Jangan menambahkan unique global pada `ppdb_pendaftaran.ms_siswa_id` (D-18).** `ppdb_pendaftaran` memiliki `ppdb_periode_id`; satu orang dapat memiliki lebih dari satu pendaftaran lintas periode, dan sudah ada 27 pendaftaran soft-deleted (17 di antaranya berstatus `diterima`). Unique global berisiko memblokir pendaftaran sah dan baris terhapus. Cukup index + idempotensi per `ppdb_pendaftaran_id`; unique hanya jika bisnis membuktikan aturan satu-siswa-satu-pendaftaran.
3. **NIK belum boleh dibuat unique, dan data NIK SPMB memang kotor (D-11).** Dari data live, 10 baris terlibat duplikasi NIK: `1111111111111111` (4 baris), `8888888888888888` (2), `3309142305220001` (2, nama sama dengan spasi ekstra), dan `3309171505960001` (2, sekaligus dipakai sebagai Nomor KK). Ini bukan hanya dummy; ada indikasi duplikat pendaftaran dan nilai yang tertukar dengan Nomor KK. Unique NIK harus ditunda sampai data dibersihkan dan pemilik data memutuskan penanganannya.
4. **Nomor KK tidak boleh unique.** Terverifikasi 4 grup duplikat `no_kk`, termasuk saudara kandung yang berbagi KK (`ALZENA HERRA RAMANDITA` dan `ARKANA RAYYAN MOIEN`). Ini mengonfirmasi aturan desain, tetapi juga menunjukkan bahwa duplikat KK bukan otomatis data salah.
5. **Perilaku `ON DELETE` untuk tabel riwayat/bantuan sebaiknya `RESTRICT`, bukan `CASCADE` (D-05 dan D-16).** Profil 1:1/1:N murni boleh `CASCADE`, tetapi riwayat pemeriksaan, pendidikan, bantuan, penempatan, dan riwayat status adalah dokumen audit. Untuk `ms_bantuan_siswa`, rekomendasi final adalah `RESTRICT` dengan persetujuan bisnis; jika bantuan dianggap bagian dari profil yang boleh hilang saat siswa dihapus permanen, `CASCADE` dapat dipilih secara sadar.

**Dua temuan data yang mengubah cara membaca keputusan JK dan NISN:**

- **482 siswa bukan sekadar nama dummy yang seragam.** Nama tampak nyata, misalnya `ADAM FAIQ RAFANDRA`, `ADZKIYA MUMTAZAH`, `ALEA DYANDRA`, `ARSYILA MOZA SALSABELLA`, `HANIFAH`, `KEIYUNA`; tidak ada nama berpola `SISWA%` atau angka. Namun semua 482 hanya memiliki `nama_siswa`; `nisn`, tempat/tanggal lahir, alamat, nama ayah/ibu, dan telepon semuanya `NULL`; seluruh 482 berjenis kelamin default `'Laki - Laki'`; data dibuat dalam batch 2026-12-11 (46 baris) dan 2026-12-12 (436 baris). Beberapa nama lazimnya perempuan. Karena itu: **jangan menganggap 482 siswa sebagai data demo yang aman diabaikan, dan jangan menganggap `'Laki - Laki'` sebagai nilai valid.** Provenance dan validitas data harus diverifikasi; rekomendasi JK adalah `NULL` setelah persetujuan (D-09).
- **NISN SPMB berisi 20 dummy, bukan 19 seperti catatan awal.** Dari 22 NISN terisi di `ppdb_calon_siswa`: 17 `0000000000`, 2 `1234567890`, 1 `8888888888` (total 20 dummy); 2 nilai tampak valid tetapi belum diverifikasi (`0133809724`, `8434512121`); 123 kosong. Deteksi dummy harus mencakup angka berulang dan placeholder berurutan.

### 1.3 Ringkasan status 26 keputusan

| Status | Jumlah | ID |
| --- | ---: | --- |
| `RECOMMENDED` | 18 | D-01, D-02, D-03, D-04, D-05, D-07, D-08, D-10, D-12, D-13, D-14, D-15, D-17, D-21, D-22, D-23, D-25, D-26 |
| `NEEDS APPROVAL` | 7 | D-06, D-09, D-11, D-16, D-19, D-20, D-24 |
| `NEEDS INVESTIGATION` | 1 | D-18 |

D-05 memiliki penyesuaian teknis (RESTRICT untuk riwayat) yang tetap berstatus `RECOMMENDED`; D-11 membutuhkan persetujuan sekaligus verifikasi data; D-18 membutuhkan investigasi aturan bisnis dan data periode. Terdapat rekomendasi tambahan di luar 26 keputusan: `X-01` (audit perubahan identitas), `X-02` (pelebaran dan normalisasi telepon), `X-03` (normalisasi `no_kk` dummy), `X-04` (riwayat audit append-only), dan `X-05` (aturan pindah jenjang dalam tahun ajar yang sama).

### 1.4 Yang tidak dilakukan

- Tidak ada migration yang dijalankan.
- Tidak ada perubahan model, controller, service, Livewire, view, route, atau konfigurasi.
- Tidak ada perubahan data, penghapusan kolom, refactor, atau implementasi konversi SPMB.
- Semua query database pada review ini read-only.

---

## 2. Daftar 26 Keputusan

Tabel ini adalah indeks keputusan dengan format yang diminta. Rincian alasan dan prasyarat ada di Bagian 3. ID `D-01` sampai `D-26` mengikuti urutan keputusan 1 sampai 26 pada Bagian 16.1 desain.

| ID | Topik | Rekomendasi | Alasan | Dampak | Status |
| --- | --- | --- | --- | --- | --- |
| D-01 | Identitas tunggal siswa | Pertahankan `ms_siswa_id` sebagai satu-satunya ID siswa; tanpa ID baru dan tanpa auto-merge | 236 file menyentuh Siswa/Penempatan; 163 file menyebut `ms_siswa`; 116 menyebut `ms_penempatan_siswa`; Gtk, transaksi, dan polimorfik `user_id` bergantung pada ID ini | Jika diubah, besar kemungkinan memutus relasi, transaksi, dan histori; tidak boleh dilakukan | `RECOMMENDED` |
| D-02 | Nama tabel dan pemisahan | Setujui 11 tabel inti sesuai desain; usulkan tabel audit identitas `ms_riwayat_identitas_siswa` sebagai tambahan di luar 11 (`X-01`) | Pemisahan profil, alamat, keluarga, kesehatan, pendidikan, bantuan, penempatan, dan riwayat sudah sesuai kebutuhan; namun perubahan NISN/NIK/nama belum memiliki audit | 11 tabel menambah join tetapi menjaga data sensitif dan audit; tanpa audit identitas, perubahan identitas tidak dapat dilacak | `RECOMMENDED` |
| D-03 | Penempatan per tahun | Satu penempatan aktif per `(ms_siswa_id, ms_tahun_ajar_id)`; pindah kelas update in-place; riwayat di tabel riwayat | Data live 0 duplikat dan 0 orphan; mencegah double-count Keuangan/laporan; ID penempatan harus stabil untuk transaksi | Unique dapat menolak insert ganda yang selama ini mungkin lolos; perlu UAT Promote/Import/Change | `RECOMMENDED` |
| D-04 | Soft delete + unique penempatan | Pakai plain unique `(ms_siswa_id, ms_tahun_ajar_id)` + restore-first `withTrashed()` dalam transaksi/lock; jangan pakai generated column dulu | Data live 0 penempatan soft-deleted; restore-first menjaga ID penempatan dan kompatibilitas; generated column bergantung versi MySQL produksi yang belum diverifikasi | Insert baru setelah soft delete harus melalui restore/update, bukan insert; perlu error handling dan UAT | `RECOMMENDED` |
| D-05 | Perilaku ON DELETE FK | Profil (`ms_biodata`, `ms_alamat`, `ms_keluarga`, `ms_kesehatan`) CASCADE; riwayat/pendidikan/pemeriksaan/bantuan/penempatan RESTRICT; referensi petugas SET NULL; tautan PPDB SET NULL | Membedakan data profil dari dokumen audit; RESTRICT melindungi riwayat; data penempatan dan transaksi tidak boleh hilang karena hapus tidak sengaja | FK RESTRICT dapat memblokir hapus permanen kelas/tahun/jenjang/siswa; alur hapus existing harus diuji; soft delete tetap jalur utama | `RECOMMENDED` |
| D-06 | Status siswa | Enam status desain perlu diubah: rekomendasi MDS memakai `AKTIF`, `LULUS`, `PINDAH`, `KELUAR`, `NONAKTIF`; `CALON` tetap di SPMB dan konversi dilakukan bersamaan penempatan | Alur Akademik membaca penempatan; siswa tanpa penempatan tidak tampil di daftar dan tidak dapat memakai Keuangan; SPMB sudah menjadi wadah pendaftar diterima yang belum ditempatkan | Jika `CALON` dipertahankan, seluruh alur tanpa penempatan harus diaudit dan diuji; jika dihapus, proses penerimaan SPMB tidak boleh mengonversi sebelum penempatan siap | `NEEDS APPROVAL` |
| D-07 | Jenis kelamin kanonik | Gunakan `'Laki-Laki'` dan `'Perempuan'`; migrasi enum expand, update, shrink; normalisasi input aplikasi untuk variasi penulisan | SPMB sudah memakai `'Laki-Laki'`; tidak ditemukan perbandingan literal `'Laki - Laki'` di PHP; menyatukan nilai enum dan UI | Perubahan enum enum MySQL; perlu uji form/edit/import/laporan; data lama harus diubah sebelum shrink | `RECOMMENDED` |
| D-08 | Nullable jenis kelamin | Kolom DB `NULL DEFAULT NULL`; validasi wajib di UI hanya untuk data yang sudah diverifikasi | Menghindari data palsu; 482 siswa belum memiliki sumber JK yang dapat dipercaya; DB tetap menerima data lama yang belum lengkap | Laporan/listing harus null-safe; form baru harus mewajibkan pilihan; keputusan bisnis tetap diperlukan apakah JK wajib untuk siswa baru | `RECOMMENDED` |
| D-09 | 482 siswa dengan JK default | Set `jenis_kelamin = NULL` untuk seluruh 482 siswa setelah persetujuan; verifikasi provenance dan sumber data; jangan inferensi dari nama | Semua 482 memakai default `'Laki - Laki'`; beberapa nama lazimnya perempuan; nama tampak nyata dan dibuat dalam dua batch; default tidak dapat dipercaya | Mengubah 482 baris; jika ada laporan yang mengandalkan JK, perlu fallback; data harus dilengkapi dari sumber resmi | `NEEDS APPROVAL` |
| D-10 | NISN | Validasi 10 digit; nilai dummy/angka berulang/placeholder berurutan menjadi `NULL`; unique nullable existing dipertahankan; nilai mentah tetap di arsip SPMB | NISN SPMB berisi 20 dummy dari 22 nilai terisi; unique nullable sudah ada di `ms_siswa`; 0 NISN di `ms_siswa`; mencegah duplikasi identitas tanpa membuat konversi gagal | Konversi harus menormalkan dummy dan menahan duplikat untuk review manual; jangan auto-merge | `RECOMMENDED` |
| D-11 | NIK unik | Tambah kolom `nik` nullable + index biasa; unique nullable ditunda sampai data bersih dan disetujui; dummy/angka berulang menjadi `NULL`; NIK tidak boleh sama dengan Nomor KK; duplikat direview manual | Data live memiliki 10 baris duplikat NIK, termasuk dummy, nama duplikat, dan NIK yang sama dengan Nomor KK; unique langsung akan gagal atau salah | Tanpa unique, duplikasi NIK dapat lolos sementara; unique hanya bisa ditambahkan setelah pembersihan dan keputusan bisnis | `NEEDS APPROVAL` |
| D-12 | `nama_panggilan` | Tetap di `ms_siswa` sebagai `varchar(50)` nullable | Keputusan minor; menghindari join tambahan untuk identitas tampilan; SPMB sudah menyediakan field ini | Tidak ada dampak besar; perlu aturan normalisasi kapitalisasi/trim | `RECOMMENDED` |
| D-13 | `bersedia_orang_tua_asuh` | Simpan di `ms_biodata_siswa` sebagai enum `('Tidak','Ya')` nullable; bukan baris keluarga | SPMB hanya menyediakan flag kesediaan, bukan identitas orang tua asuh; 143 baris terisi (18 `Ya`, 125 `Tidak`) | Tidak membuat data identitas wali yang tidak ada; jika nanti dibutuhkan identitas asuh, perlu tabel/field tambahan | `RECOMMENDED` |
| D-14 | Status bantuan dari SPMB | `status_bantuan = NULL` sampai diverifikasi; buat baris bantuan hanya jika data sumber terisi; `nomor_bantuan` dummy seperti `'0'` menjadi `NULL` | SPMB hanya memberi klaim penerimaan, bukan status aktif; data live hanya 1 baris bantuan (`KPS`, nomor `0`) | Tidak mengarang status aktif; data bantuan asli harus diverifikasi terpisah | `RECOMMENDED` |
| D-15 | Pemeriksaan kesehatan dari SPMB | Buat satu baris pemeriksaan awal jika tinggi, berat, atau ukuran baju terisi; `tanggal_pemeriksaan = NULL`; nilai kosong/0 menjadi `NULL` | 114 baris memiliki data fisik; 52 `ukuran_baju` string kosong; data fisik awal tetap tersimpan tanpa mengarang tanggal | Baris pemeriksaan awal bukan hasil pemeriksaan klinis; 114 baris akan dibuat; perlu validasi numerik | `RECOMMENDED` |
| D-16 | `ms_bantuan_siswa` ON DELETE | Rekomendasi `RESTRICT` (bukan `CASCADE`) | Bantuan adalah dokumen audit/potensi dampak finansial; `RESTRICT` konsisten dengan riwayat; siswa aktif sudah terlindungi penempatan | Hapus permanen siswa dengan data bantuan akan ditolak; soft delete tetap tersedia; perlu persetujuan apakah bantuan dianggap audit | `NEEDS APPROVAL` |
| D-17 | Kolom audit `ppdb_pendaftaran` | Tambah `converted_at` dan `converted_by` nullable; `converted_by` FK ke `ms_pengguna` ON DELETE SET NULL; isi dalam transaksi yang sama | Audit siapa dan kapan konversi sangat penting untuk idempotensi dan penyelesaian sengketa data | Jika pengguna dihapus, `converted_by` menjadi `NULL`; jika audit nama petugas wajib permanen, perlu snapshot/log tambahan | `RECOMMENDED` |
| D-18 | Unique `ppdb_pendaftaran.ms_siswa_id` | Jangan pasang unique global sekarang; cukup index biasa dan idempotensi per pendaftaran; unique hanya jika aturan satu-siswa-satu-pendaftaran terbukti dan lingkup periode/soft-delete jelas | `ppdb_pendaftaran` memiliki `ppdb_periode_id`; ada 27 pendaftaran soft-deleted, 17 di antaranya `diterima`; satu orang dapat mendaftar lintas periode/jenjang | Tanpa unique global, satu siswa secara teknis dapat ditautkan ke lebih dari satu pendaftaran; dicegah di aplikasi dan audit; unique langsung berisiko memblokir data sah | `NEEDS INVESTIGATION` |
| D-19 | Kontak utama telepon | Default `telepon_ibu` -> `telepon_ayah` -> `telepon_wali`, tetapi admin dapat memilih saat konversi; simpan semua telepon keluarga; tandai `is_kontak_utama`; perlebar `ms_siswa.telepon` dan normalisasi format | Data live: 141 telepon ayah, 141 telepon ibu, 1 telepon wali; tidak ada nilai >20 karakter saat ini; prioritas ibu/ayah adalah kebijakan bisnis, bukan fakta teknis | Pilihan default dapat berbeda dari kebiasaan sekolah; tabel utama tetap menyimpan semua kontak; mirror legacy mengikuti kontak utama | `NEEDS APPROVAL` |
| D-20 | Sumber kebenaran setelah konversi | MDS menjadi sumber kebenaran; SPMB menjadi arsip; setelah konversi, perubahan biodata siswa dilakukan di MDS dan tidak ada sinkronisasi dua arah | Menghindari konflik data dan kebingungan operasional; mirror legacy ditulis satu arah | Perubahan pada SPMB setelah konversi harus dibekukan atau diarahkan ke MDS; perlu kebijakan dan otorisasi; jika tidak, data dapat menyimpang | `NEEDS APPROVAL` |
| D-21 | Deduplikasi/merge siswa | Tidak ada auto-merge; kandidat duplikat harus diverifikasi admin; ID existing tidak diubah; keputusan manual dicatat | Data SPMB sudah mengandung duplikat nama/NIK; auto-merge berisiko memutus Gtk, transaksi, dan polimorfik | Konversi harus berhenti dan meminta keputusan admin saat kandidat ditemukan; proses manual lebih lambat tetapi aman | `RECOMMENDED` |
| D-22 | FK tabel legacy/keuangan/Gtk | Tunda FK tabel legacy/keuangan/Gtk ke tahap lanjutan setelah UAT; jangan ubah tipe `ms_transaksi_edupay` sekarang | Tipe `ms_transaksi_edupay.ms_penempatan_siswa_id` signed vs unsigned, dan modul legacy memiliki alur sendiri; FK dini dapat memblokir operasi | Integritas referensial legacy belum ditegakkan; dicatat sebagai utang teknis; tidak mengganggu Tahap 1 MDS | `RECOMMENDED` |
| D-23 | Komponen penempatan duplikat | Konsolidasi terpisah; jadikan `akademik.penempatan-siswa.kelas.change` dan `.promote` kanonik, lalu arahkan `kelas.blade.php` ke sana | Diverifikasi: `Akademik/Kelas/Change` dan `PenempatanSiswa/Kelas/Change` identik kecuali namespace/import/view; Promote juga identik kecuali namespace/import/view; view penempatan-siswa lebih lengkap (modal-xl scrollable) | Menghindari dua logika riwayat; harus diuji event/modal dan route; jangan hapus komponen lama sebelum UAT | `RECOMMENDED` |
| D-24 | Akses data kesehatan | Batasi akses di route/Livewire dengan `peran` atau role check eksplisit; jangan tampilkan di halaman umum/ekspor; role matrix harus disetujui bisnis | FormRequest dan policy di repo adalah stub dan tidak enforce; satu-satunya authorization aktif adalah middleware `peran`; data penyakit/alergi/berkebutuhan khusus sensitif | Tanpa role matrix, data bisa terekspos ke admin/keuangan yang tidak berhak; membatasi dapat mengubah alur kerja petugas | `NEEDS APPROVAL` |
| D-25 | Kolom legacy | Pertahankan kolom legacy sebagai mirror; tulis-through dalam transaksi; jangan hapus tanpa persetujuan terpisah; integrasikan edit legacy pada Tahap 4 | 163 file menyebut `ms_siswa`, 116 menyebut `ms_penempatan_siswa`; form/edit/import/Keuangan masih bergantung pada kolom lama | Penghapusan sekarang akan memutus banyak alur; mirror berisiko drift jika edit lama tidak disatukan | `RECOMMENDED` |
| D-26 | Kamus master | Tetap `varchar`/free-text untuk agama, pekerjaan, pendidikan, jenis bantuan pada tahap ini; normalisasi/allowlist di aplikasi; kamus referensi ditunda | Data SPMB belum bersih; membuat tabel referensi sekarang menambah migrasi dan keputusan data; 236 file legacy tidak membutuhkannya | Kualitas data tetap bergantung validasi aplikasi; perlu revisi setelah data bersih | `RECOMMENDED` |

---

## 3. Rekomendasi Final Setiap Keputusan

Bagian ini menjelaskan keputusan final per ID, termasuk perubahan dari desain, bukti, dan prasyarat.

### 3.1 Identitas dan struktur tabel

**D-01 - Identitas tunggal siswa (`RECOMMENDED`).**  
`ms_siswa_id` (`bigint unsigned`) tetap menjadi satu-satunya ID siswa. Tidak ada ID baru, tidak ada tabel identitas alternatif, dan tidak ada penggantian ID ketika data digabung. Bukti: 236 file menyentuh Siswa/Penempatan; `gtk_pemesanan.ms_siswa_id` berisi 473 baris; transaksi Keuangan memakai `ms_penempatan_siswa_id` dan polimorfik `user_id` + `user_type='siswa'`. Prasyarat: tidak ada perubahan pada `ms_siswa_id` atau `ms_penempatan_siswa_id` sampai seluruh modul legacy diaudit.

**D-02 - Nama tabel dan pemisahan (`RECOMMENDED`, dengan tambahan `X-01`).**  
11 tabel inti dipertahankan: `ms_siswa`, `ms_biodata_siswa`, `ms_alamat_siswa`, `ms_keluarga_siswa`, `ms_kesehatan_siswa`, `ms_pemeriksaan_kesehatan_siswa`, `ms_pendidikan_siswa`, `ms_bantuan_siswa`, `ms_penempatan_siswa`, `ms_riwayat_penempatan_siswa`, `ms_riwayat_status_siswa`. Pemisahan ini menjaga tabel identitas tetap ramping, memisahkan data sensitif, dan menyediakan riwayat. **Gap yang ditemukan:** tidak ada mekanisme audit untuk perubahan `nisn`, `nik`, `nama_siswa`, atau `no_kk`. Rekomendasi tambahan `X-01`: tambahkan `ms_riwayat_identitas_siswa` pada Tahap 2 atau minimal event audit sebelum fitur edit identitas dibuka. `X-01` membutuhkan persetujuan karena menambah satu tabel di luar 11 tabel desain.

**D-03 - Penempatan per tahun (`RECOMMENDED`).**  
Satu penempatan aktif per `(ms_siswa_id, ms_tahun_ajar_id)`. Pindah kelas dalam tahun yang sama memperbarui baris penempatan yang sama agar `ms_penempatan_siswa_id` stabil untuk tagihan, tabungan, EduPay, dan ekstrakurikuler. Kenaikan kelas membuat baris tahun berikutnya. Data live: 482 penempatan, semua tahun ajar 1, 0 duplikat, 0 orphan, 0 soft-deleted. Prasyarat: semua jalur insert/update (`Create`, `Import`, `Promote`, `Change`, konversi SPMB) harus melalui satu service/guard yang sama; UAT wajib menguji penempatan ganda dan kenaikan berulang.

**D-04 - Soft delete + unique penempatan (`RECOMMENDED`).**  
Gunakan unique biasa pada `(ms_siswa_id, ms_tahun_ajar_id)` dan terapkan **restore-first**: cari `withTrashed()`, kunci baris, jika ditemukan baris terhapus maka restore dan update, bukan insert baru. ID penempatan lama dipertahankan sehingga transaksi yang pernah tertaut tidak terputus. Generated column `aktif_ref` ditunda karena versi MySQL produksi belum diverifikasi dan menambah kompleksitas DDL. Jika UAT membuktikan restore-first tidak memenuhi kebutuhan bisnis, generated column dapat dipertimbangkan sebagai perubahan terpisah. Prasyarat: transaksi + lock, pesan error yang jelas, dan tes untuk student restore serta placement restore.

### 3.2 FK dan perilaku hapus

**D-05 - Perilaku ON DELETE FK (`RECOMMENDED`, dengan penyesuaian).**  
Rekomendasi final:

| Kelompok | Tabel | ON DELETE |
| --- | --- | --- |
| Profil | `ms_biodata_siswa`, `ms_alamat_siswa`, `ms_keluarga_siswa`, `ms_kesehatan_siswa` | `CASCADE` |
| Riwayat/audit | `ms_pemeriksaan_kesehatan_siswa`, `ms_pendidikan_siswa`, `ms_bantuan_siswa`, `ms_penempatan_siswa`, `ms_riwayat_penempatan_siswa`, `ms_riwayat_status_siswa` | `RESTRICT` |
| Referensi petugas | `ms_pengguna_id`, `converted_by` | `SET NULL` |
| Tautan arsip | `ppdb_pendaftaran.ms_siswa_id` | `SET NULL` (arsip tetap ada; alternatif `RESTRICT` jika tautan harus selalu dipertahankan) |
| Master penempatan | `ms_penempatan_siswa` ke kelas/jenjang/tahun ajar | `RESTRICT` |

Alasan: `ms_pendidikan_siswa`, `ms_pemeriksaan_kesehatan_siswa`, dan `ms_bantuan_siswa` adalah catatan peristiwa, bukan sekadar atribut profil; `CASCADE` akan menghapus jejak audit saat siswa dihapus permanen. Karena aplikasi memakai soft delete dan penempatan sudah `RESTRICT`, pembatasan ini terutama melindungi siswa yang belum/tidak memiliki penempatan dan mencegah kehilangan data. Prasyarat: uji alur hapus kelas/jenjang/tahun ajar/siswa; jika ada alur bisnis yang memang harus menghapus permanen, buat prosedur terpisah dengan audit.

**D-16 - `ms_bantuan_siswa` ON DELETE (`NEEDS APPROVAL`).**  
Rekomendasi final: `RESTRICT`. Bantuan adalah data yang berpotensi bersifat finansial/audit; menghapus siswa tidak boleh menghapus riwayat bantuan secara diam-diam. Jika pemilik sistem menilai bantuan sebagai bagian dari profil yang boleh ikut terhapus saat siswa dihapus permanen, `CASCADE` dapat dipilih secara eksplisit; tetapi keputusan itu harus dicatat dan diuji. Prasyarat: keputusan bisnis; tidak mengubah alur soft delete.

### 3.3 Status siswa

**D-06 - Status siswa (`NEEDS APPROVAL`; rekomendasi mengubah desain).**  
Rekomendasi final: MDS menggunakan lima status: `AKTIF`, `LULUS`, `PINDAH`, `KELUAR`, `NONAKTIF`. `CALON` tidak disimpan di `ms_siswa`; pendaftar `diterima` yang belum ditempatkan tetap berada di `ppdb_pendaftaran` sampai konversi dan penempatan dilakukan dalam satu transaksi. Alasan:

1. `Akademik/Siswa/Index` membaca `PenempatanSiswa` dan join ke `ms_siswa`; siswa tanpa penempatan tidak akan tampil.
2. Keuangan membutuhkan `ms_penempatan_siswa_id`; tanpa penempatan, siswa `CALON` tidak dapat ditagih atau ditabung.
3. Menyimpan `CALON` di MDS menciptakan dua sumber kebenaran dengan SPMB dan menambah banyak jalur khusus tanpa penempatan.

Fallback yang hanya boleh dipilih bila bisnis tetap membutuhkan: pertahankan `CALON`, tetapi (a) dokumentasikan semua endpoint/laporan yang harus null-safe, (b) pastikan seluruh alur tanpa penempatan diuji, (c) `CALON` tidak boleh muncul di daftar siswa aktif/keuangan, dan (d) konversi SPMB harus memiliki aturan kapan membuat `CALON` vs `AKTIF`. Ini lebih mahal dan tidak direkomendasikan.

Aturan transisi yang direkomendasikan: `AKTIF -> LULUS` final; `AKTIF -> PINDAH/KELUAR/NONAKTIF`; `NONAKTIF/PINDAH/KELUAR -> AKTIF` hanya dengan riwayat baru dan alasan; `deleted_at` tidak dipakai sebagai status; backfill 482 siswa menjadi `AKTIF` dengan `status_berlaku_sejak` dari `COALESCE(created_at, CURRENT_DATE)` dan riwayat awal. Prasyarat: keputusan bisnis tentang waktu konversi SPMB (saat diterima atau saat penempatan), serta persetujuan apakah `CALON` benar-benar dihapus dari enum.

### 3.4 Identitas: jenis kelamin, NISN, NIK

**D-07 - Jenis kelamin kanonik (`RECOMMENDED`).**  
Gunakan `'Laki-Laki'` dan `'Perempuan'` untuk enum final. SPMB sudah memakai bentuk ini; `ms_siswa` saat ini memakai `'Laki - Laki'` dengan spasi. Tidak ditemukan perbandingan literal `'Laki - Laki'` di kode PHP, sehingga migrasi nilai dapat dilakukan dengan pendekatan expand -> update -> shrink. Aplikasi juga harus menormalkan input variasi (`Laki - Laki`, `laki-laki`, `L`, `P`, spasi berlebih) sebelum validasi enum. Prasyarat: migrasi enum di maintenance window, backup, uji form/edit/import/laporan/ekspor.

**D-08 - Nullable jenis kelamin (`RECOMMENDED`).**  
Kolom database `NULL DEFAULT NULL`. Validasi wajib di form hanya untuk siswa baru yang datanya sudah diverifikasi; data lama yang belum lengkap tetap `NULL`. Laporan, ekspor, dan tampilan harus null-safe. Jika sekolah mewajibkan JK untuk semua siswa baru, itu aturan aplikasi, bukan alasan mengisi default palsu di database. Prasyarat: keputusan UI apakah JK wajib saat input manual; uji laporan/ekspor dengan nilai `NULL`.

**D-09 - 482 siswa dengan JK default (`NEEDS APPROVAL`).**  
Data live: 482 siswa, semua `jenis_kelamin` = `'Laki - Laki'`; semua field identitas lain selain nama `NULL`; 0 NISN; 0 soft-deleted; dibuat 2026-12-11 (46) dan 2026-12-12 (436). Nama tampak nyata dan tidak duplikat, sehingga tidak aman menganggapnya data placeholder/demo. Beberapa nama lazimnya perempuan, sehingga default `'Laki - Laki'` tidak dapat dipercaya. Rekomendasi final: ubah seluruh 482 menjadi `NULL` setelah persetujuan pemilik data, lalu lengkapi dari sumber resmi. Jangan menebak JK dari nama. Prasyarat: persetujuan perubahan data, identifikasi provenance batch, rencana verifikasi/re-input, dan komunikasi dampak ke laporan.

**D-10 - NISN (`RECOMMENDED`).**  
Validasi NISN: tepat 10 digit angka; tolak placeholder angka berulang (`0000000000`, `8888888888`, `1111111111`, dst.) dan placeholder berurutan yang dikenal (`1234567890`); nilai dummy/invalid disimpan `NULL` di MDS, nilai mentah tetap di arsip SPMB. Unique nullable `ms_siswa_nisn_unique` dipertahankan. Data live: 123 NISN kosong; 22 terisi: 17 `0000000000`, 2 `1234567890`, 1 `8888888888` (20 dummy), 2 tampak valid (`0133809724`, `8434512121`) tetapi belum diverifikasi. `ms_siswa` saat ini 0 NISN. Prasyarat: daftar resmi pola dummy, pra-cek duplikat NISN terhadap `ms_siswa` dan sesama pending conversion, penanganan konflik unique tanpa auto-merge. Jika NISN valid tetapi duplikat, konversi harus berhenti dan meminta keputusan admin.

**D-11 - NIK unik (`NEEDS APPROVAL`).**  
Rekomendasi final: tambah `ms_siswa.nik` nullable + index biasa pada Tahap 1; **jangan** tambah unique sekarang. Validasi NIK: 16 digit angka, bukan angka berulang, bukan placeholder, dan tidak boleh sama dengan Nomor KK. Nilai dummy/invalid menjadi `NULL` di MDS; nilai mentah tetap diarsipkan di SPMB. Duplikat NIK harus direview manual; jangan auto-merge. Data live: 145 baris `ppdb_calon_siswa`; 10 baris terlibat duplikasi: `1111111111111111` (4), `8888888888888888` (2), `3309142305220001` (2, `ASYRAF RADITYA MAHENDRA PUTRA` dan nama sama dengan spasi ekstra), `3309171505960001` (2, `ANIS MARSELA` dan `SELA`; nilai ini juga menjadi `no_kk` untuk keduanya). Ini menunjukkan campuran dummy, duplikat pendaftaran, dan nilai tertukar. Unique nullable dapat ditambahkan pada Tahap 6 setelah data bersih, semua duplikat diputuskan, dan ada persetujuan bisnis. `ms_keluarga_siswa.nik` tetap **tidak unik** karena satu orang tua dapat memiliki beberapa anak.

### 3.5 Field SPMB dan audit konversi

**D-12 - `nama_panggilan` (`RECOMMENDED`).**  
Tetap di `ms_siswa` (`varchar(50) NULL`). Alasan: field identitas tampilan, menghindari join tambahan, dan SPMB sudah menyediakannya. Normalisasi: trim; pertahankan kapitalisasi atau ikuti aturan nama yang disepakati; mutator `Siswa` saat ini hanya mengubah `nama_siswa`.

**D-13 - `bersedia_orang_tua_asuh` (`RECOMMENDED`).**  
Simpan di `ms_biodata_siswa` sebagai enum `('Tidak','Ya')` nullable. Data live 143 baris terisi: 18 `Ya`, 125 `Tidak`; tidak ada identitas orang tua asuh di SPMB. Jika nanti sekolah membutuhkan identitas asuh, tambahkan data keluarga terpisah; jangan memaksakan flag ini menjadi baris `WALI` palsu.

**D-14 - Status bantuan dari SPMB (`RECOMMENDED`).**  
`ms_bantuan_siswa.status_bantuan` tetap `NULL` sampai diverifikasi. Buat baris hanya jika `penerima_bantuan_sosial` atau `nomor_bantuan_sosial` terisi. Data live: 144 kosong; 1 baris berisi `penerima_bantuan_sosial='KPS'`, `nomor_bantuan_sosial='0'`. Nilai `'0'` harus dinormalkan menjadi `NULL` untuk nomor bantuan; `'KPS'` dapat disimpan sebagai `jenis_bantuan='KPS'`, tetapi status aktif tetap belum diketahui. Jangan mengisi `AKTIF` tanpa verifikasi.

**D-15 - Pemeriksaan kesehatan dari SPMB (`RECOMMENDED`).**  
Buat satu baris `ms_pemeriksaan_kesehatan_siswa` jika minimal satu dari `tinggi_badan`, `berat_badan`, atau `ukuran_baju` terisi; `tanggal_pemeriksaan = NULL`; nilai fisik kosong/0/non-numerik menjadi `NULL`. Data live: 114 baris memiliki data fisik; 0 tinggi/berat bernilai 0; 108 tinggi terisi, 111 berat terisi; 52 `ukuran_baju` string kosong harus menjadi `NULL`; `ukuran_baju` tidak boleh menyimpan string kosong. Profil kesehatan (`ms_kesehatan_siswa`) dibuat bila ada data relevan; 145 baris memiliki `berkebutuhan_khusus='Tidak'`, 66 penyakit, 75 alergi. Prasyarat: validasi angka dan trim untuk `ukuran_baju`; jangan mengarang tanggal pemeriksaan.

**D-17 - Kolom audit `ppdb_pendaftaran` (`RECOMMENDED`).**  
Tambahkan `converted_at timestamp NULL` dan `converted_by bigint unsigned NULL`; FK `converted_by` ke `ms_pengguna.ms_pengguna_id` ON DELETE SET NULL; index. Isi keduanya dalam transaksi yang sama dengan `ms_siswa_id`. Jika audit nama petugas harus permanen meski user dihapus, tambahkan snapshot nama atau log terpisah; `SET NULL` mempertahankan referensi tanpa memblokir penghapusan user.

**D-18 - Unique `ppdb_pendaftaran.ms_siswa_id` (`NEEDS INVESTIGATION`).**  
Rekomendasi final saat ini: **index biasa, bukan unique global.** Alasan: `ppdb_pendaftaran` memiliki `ppdb_periode_id`; satu siswa dapat mendaftar lagi pada periode berbeda atau jenjang berbeda; ada 27 baris soft-deleted (17 `diterima`), yang dapat memblokir penautan baru jika unique biasa dipasang. Idempotensi dilakukan per `ppdb_pendaftaran_id` dengan lock baris dan cek `ms_siswa_id IS NULL`. Jika bisnis memastikan satu siswa maksimal satu pendaftaran, opsi unique harus mempertimbangkan soft delete dan periode, misalnya unique aktif per `(ms_siswa_id, ppdb_periode_id)` setelah diuji. Investigasi diperlukan: apakah riwayat pendaftaran lintas periode harus dapat ditautkan ke siswa yang sama; apakah 17 pendaftaran `diterima` yang soft-deleted adalah data uji atau nyata; apakah pendaftaran ulang setelah ditolak harus ditautkan.

### 3.6 Kontak, sumber kebenaran, deduplikasi

**D-19 - Kontak utama telepon (`NEEDS APPROVAL`).**  
Rekomendasi final: simpan semua telepon keluarga; tandai satu baris `ms_keluarga_siswa.is_kontak_utama=1`; urutan default `telepon_ibu` -> `telepon_ayah` -> `telepon_wali`, tetapi admin dapat memilih kontak utama saat konversi. Mirror `ms_siswa.telepon` diisi dari kontak utama. Data live: 141 telepon ayah, 141 telepon ibu, 1 telepon wali; semua nama ayah/ibu terisi; tidak ada panjang >20 karakter saat ini. Selain prioritas, ada perbaikan teknis yang harus disetujui: **perlebar `ms_siswa.telepon` dari `varchar(20)` menjadi minimal `varchar(25)`** mengikuti `ppdb_orangtua.telepon varchar(25)` (atau 30 untuk ruang normalisasi), serta normalisasi spasi/tanda hubung/format `+62`. Tanpa pelebaran, nomor dari SPMB berpotensi terpotong. Prasyarat: keputusan prioritas kontak; aturan normalisasi nomor; uji mirror.

**D-20 - Sumber kebenaran setelah konversi (`NEEDS APPROVAL`).**  
Rekomendasi final: setelah konversi berhasil, MDS adalah sumber kebenaran; SPMB adalah arsip. Perubahan biodata siswa dilakukan di MDS; tidak ada sinkronisasi dua arah. Mirror legacy (`alamat`, `nama_ayah`, `nama_ibu`, `telepon`) ditulis satu arah dari MDS ke `ms_siswa`. Prasyarat: kebijakan pembekuan/edit data SPMB setelah konversi, otorisasi perubahan, dan mekanisme jika sekolah masih mengedit data di PPDB. Tanpa pembekuan, konflik data tidak dapat dicegah.

**D-21 - Deduplikasi/merge siswa (`RECOMMENDED`).**  
Tidak ada auto-merge. Saat konversi, cari kandidat berdasarkan NIK valid, NISN valid, lalu kombinasi nama + tanggal lahir yang dinormalisasi (`trim`, uppercase, hapus spasi ganda). Jika ditemukan kandidat, transaksi dihentikan dan admin harus memilih: tautkan ke siswa existing (dengan audit) atau tolak. ID existing tidak diubah; data transaksi/Gtk/polimorfik tidak dipindahkan otomatis. Prasyarat: layar/aksi review duplikat; aturan bukti identitas; audit keputusan. Data duplikat SPMB saat ini (NIK dan nama) menunjukkan fitur ini penting sebelum konversi massal.

### 3.7 Kompatibilitas legacy dan akses

**D-22 - FK tabel legacy/keuangan/Gtk (`RECOMMENDED`).**  
Tunda FK tabel legacy/keuangan/Gtk ke tahap setelah UAT MDS. Tahap 1 hanya memasang FK inti MDS dan master penempatan. `ms_transaksi_edupay.ms_penempatan_siswa_id` bertipe `bigint` signed sedangkan PK `bigint unsigned`; jangan ubah tipe itu pada tahap MDS. Catat sebagai utang teknis dan rencanakan perubahan terpisah bersama modul Keuangan. Prasyarat: inventarisasi query dan alur hapus; UAT.

**D-23 - Komponen penempatan duplikat (`RECOMMENDED`).**  
Diverifikasi: `app/Http/Livewire/Akademik/Kelas/Change.php` dan `app/Http/Livewire/Akademik/PenempatanSiswa/Kelas/Change.php` identik secara logika; perbedaan hanya namespace, import `WithPagination` yang tidak terpakai, dan path view. `Promote` juga identik kecuali namespace/import/view. View `resources/views/livewire/akademik/penempatan-siswa/kelas/change.blade.php` dan `promote.blade.php` memakai modal-xl scrollable, sedangkan view `kelas` memakai modal-lg. View `resources/views/akademik/kelas.blade.php` memuat `akademik.kelas.change/promote`; `resources/views/akademik/penempatan-siswa.blade.php` memuat `akademik.penempatan-siswa.kelas.change/promote` dan `akademik.kelas.create`. Rekomendasi final: jadikan `akademik.penempatan-siswa.kelas.{change,promote}` kanonik (halaman penempatan dan view lebih lengkap), arahkan `kelas.blade.php` ke komponen yang sama, lalu pensiunkan `Akademik/Kelas/{Change,Promote}` setelah UAT. Konsolidasi dilakukan sebagai tugas teknis terpisah sebelum integrasi riwayat penempatan, agar logika riwayat tidak terpasang di dua tempat. Prasyarat: uji modal/event/route; jangan hapus komponen lama sebelum UAT.

**D-24 - Akses data kesehatan (`NEEDS APPROVAL`).**  
Rekomendasi final: data kesehatan (`ms_kesehatan_siswa`, `ms_pemeriksaan_kesehatan_siswa`) tidak ditampilkan di daftar siswa umum, ekspor default, atau halaman Keuangan/SPMB. Akses hanya melalui route/komponen khusus dengan middleware `peran` atau role check eksplisit di Livewire. Ini mengikuti kenyataan repo: 146 FormRequest adalah stub dengan `authorize()` false dan `rules()` kosong; 7 policy adalah stub; `AuthServiceProvider::$policies` kosong; tidak ada `Gate::`, `->authorize(`, `->can(`, atau `@can`; authorization aktif adalah middleware `peran` (`SUPERADMIN`, `ADMIN`, `KEUANGAN`, `PETUGAS_SPMB`, `ORANG_TUA`). Jangan mengandalkan policy baru tanpa membangun mekanismenya. Role yang diusulkan secara teknis: `SUPERADMIN` dan `ADMIN` untuk pengelolaan; `KEUANGAN` dan `PETUGAS_SPMB` tidak boleh melihat data kesehatan; `ORANG_TUA` hanya jika route dan kepemilikan anak dibangun (saat ini route ORANG_TUA hanya PPDB); `GURU`, `BK`, `KEPALA_SEKOLAH`, `TATA_USAHA` ada di data/kode tetapi tidak aktif di route, jadi tidak boleh diasumsikan punya akses. Prasyarat: role matrix disetujui; pencatatan akses; uji negatif untuk peran yang ditolak.

**D-25 - Kolom legacy (`RECOMMENDED`).**  
Kolom `ms_siswa.alamat`, `nama_ayah`, `nama_ibu`, `telepon` dipertahankan sebagai mirror. Penulisan dilakukan dalam transaksi yang sama dengan tabel baru. Pembacaan memakai prioritas tabel baru lalu fallback legacy selama transisi. Penghapusan kolom hanya dengan persetujuan terpisah setelah seluruh konsumen dimigrasikan. Risiko utama: form `Akademik/Siswa/Edit` lama hanya menulis kolom legacy; jika tabel baru sudah terisi, edit lama dapat membuat data menyimpang. Prasyarat: pada Tahap 4, edit lama harus menulis ke tabel baru atau field legacy dibekukan/diarahkan; uji sinkronisasi; jangan drop kolom.

**D-26 - Kamus master (`RECOMMENDED`).**  
Tunda pembuatan tabel referensi untuk agama, pekerjaan, pendidikan, dan jenis bantuan. Gunakan `varchar`/free-text dengan normalisasi trim dan validasi allowlist di aplikasi untuk nilai yang mudah distandardisasi (misalnya agama, pendidikan). Data SPMB belum bersih dan 236 file legacy tidak membutuhkan kamus. Prasyarat: dokumentasikan daftar nilai yang diterima di aplikasi; evaluasi kamus setelah data bersih.

### 3.8 Rekomendasi tambahan di luar 26 keputusan

**X-01 - Audit perubahan identitas (`NEEDS APPROVAL`, baru).**  
Desain belum memiliki riwayat perubahan `nama_siswa`, `nisn`, `nik`, atau `no_kk`. Padahal NIK/NISN akan menjadi kunci deduplikasi dan identitas hukum. Rekomendasi: tambahkan `ms_riwayat_identitas_siswa` (`ms_riwayat_identitas_siswa_id`, `ms_siswa_id`, `field`, `nilai_lama`, `nilai_baru`, `alasan`, `ms_pengguna_id`, `created_at`) atau minimal audit log aplikasi sebelum fitur edit identitas dibuka. Ini menambah satu tabel di luar 11 tabel inti; perlu persetujuan karena menambah scope Tahap 2/4.

**X-02 - Pelebaran dan normalisasi telepon (`RECOMMENDED`, teknis).**  
`ms_siswa.telepon` saat ini `varchar(20)`, sedangkan `ppdb_orangtua.telepon` `varchar(25)`. Perlebar mirror legacy menjadi minimal `varchar(25)` (disarankan 30) dan normalisasi format sebelum disimpan. Data live saat ini tidak memiliki nilai >20 karakter, jadi perubahan ini bersifat preventif.

**X-03 - Normalisasi `no_kk` dummy (`RECOMMENDED`, teknis).**  
`1111111111111111` muncul sebagai `no_kk` untuk 2 siswa; nilai dummy seperti ini harus dinormalkan menjadi `NULL` atau ditandai untuk verifikasi. `no_kk` tidak boleh unique; 4 grup duplikat sudah terbukti ada, termasuk saudara kandung. Nilai `no_kk` yang sama dengan NIK siswa merupakan indikasi data tertukar dan harus direview.

**X-03 - Normalisasi `no_kk` dummy (`RECOMMENDED`, teknis).**  
`1111111111111111` muncul sebagai `no_kk` untuk 2 siswa; nilai dummy seperti ini harus dinormalkan menjadi `NULL` atau ditandai untuk verifikasi. `no_kk` tidak boleh unique; 4 grup duplikat sudah terbukti ada, termasuk saudara kandung. Nilai `no_kk` yang sama dengan NIK siswa merupakan indikasi data tertukar dan harus direview.

**X-04 - Riwayat audit append-only (`RECOMMENDED`, teknis).**  
`ms_riwayat_penempatan_siswa` dan `ms_riwayat_status_siswa` adalah tabel audit. Desain memberi `deleted_at` (SoftDeletes), tetapi audit yang dapat dihapus dari UI melemahkan tujuan audit. Rekomendasi: jadikan riwayat append-only; koreksi dilakukan dengan baris kompensasi baru yang merujuk baris lama, bukan edit/hapus. Jika `deleted_at` tetap dipertahankan untuk konsistensi Laravel, jangan sediakan aksi hapus di UI dan batasi penggunaannya untuk koreksi darurat yang tercatat. Ini keputusan teknis yang perlu diterapkan saat implementasi Tahap 2/4.

**X-05 - Aturan pindah jenjang dalam tahun ajar yang sama (`NEEDS APPROVAL`, bisnis).**  
D-03 menyatakan satu penempatan per siswa per tahun ajar. Jika siswa pindah jenjang dalam tahun ajar yang sama, desain harus memilih: update penempatan in-place (ID tetap, riwayat `PINDAH_JENJANG`) atau membuat penempatan baru (melanggar unique kecuali ada pengecualian). Rekomendasi teknis: update in-place selama tahun ajar sama dan tidak ada pemisahan transaksi; jika tahun ajar berbeda, buat penempatan baru. Keputusan ini membutuhkan persetujuan bisnis karena berdampak pada laporan dan transaksi.

## 4. Keputusan Database

### 4.1 Prinsip dan batasan

1. **Tidak ada DDL pada review ini.** Semua keputusan di bawah adalah rekomendasi untuk tahap implementasi setelah persetujuan.
2. **Expand -> migrate/backfill -> contract.** Tidak ada `migrate:fresh`, `migrate:refresh`, `migrate:reset`, atau drop kolom. DDL MySQL auto-commit, sehingga migration harus dipecah kecil, backup penuh, dan diuji pada salinan database.
3. **Constraint yang belum aman ditunda.** Unique NIK dan unique global `ppdb_pendaftaran.ms_siswa_id` tidak dipasang pada Tahap 1. Index biasa tetap dibuat untuk pencarian dan FK.
4. **Versi MySQL produksi belum terverifikasi [A].** MySQL lokal adalah 8.4.3, tetapi generated column, functional index, dan perilaku DDL online tidak boleh diasumsikan sama di produksi. Karena itu restore-first dipilih untuk unique penempatan.
5. **FK legacy ditunda.** FK ke tabel Keuangan/Gtk/dormant tidak dipasang pada tahap MDS awal. FK inti MDS dan master penempatan tetap dipasang setelah tipe cocok.
6. **Audit append-only.** Tabel riwayat tidak boleh menjadi sumber data yang bisa diedit atau dihapus bebas; lihat X-04.

### 4.2 Tabel target dan status

| No | Tabel | Status | Fungsi | Catatan keputusan |
| ---: | --- | --- | --- | --- |
| 1 | `ms_siswa` | Existing, diperluas | Identitas inti, status, mirror legacy | Tambah `nik`, `no_kk`, `nama_panggilan`, `status_siswa`, `status_berlaku_sejak`; lebar `nama_siswa` 150; lebar `telepon` minimal 25; enum JK diubah Tahap 3 |
| 2 | `ms_biodata_siswa` | Baru | Profil 1:1: agama, kewarganegaraan, anak ke, saudara, yatim/piatu, cita-cita, hobi, bersedia orang tua asuh | PK = FK `ms_siswa_id`; CASCADE |
| 3 | `ms_alamat_siswa` | Baru | Alamat 1:N | `is_utama`, `is_aktif`, `jenis_alamat`; CASCADE |
| 4 | `ms_keluarga_siswa` | Baru | Ayah, ibu, wali 1:N | `is_kontak_utama`, `is_aktif`; `nik` tidak unik; CASCADE |
| 5 | `ms_kesehatan_siswa` | Baru | Profil kesehatan sensitif 1:1 | `berkebutuhan_khusus`, `penyakit`, `alergi`, `catatan_khusus`; CASCADE; akses dibatasi |
| 6 | `ms_pemeriksaan_kesehatan_siswa` | Baru | Riwayat pemeriksaan fisik 1:N | `tanggal_pemeriksaan` nullable; RESTRICT |
| 7 | `ms_pendidikan_siswa` | Baru | Riwayat pendidikan asal 1:N | RESTRICT |
| 8 | `ms_bantuan_siswa` | Baru | Riwayat bantuan 1:N | `status_bantuan` nullable; RESTRICT sesuai D-16 |
| 9 | `ms_penempatan_siswa` | Existing, hardening | Penempatan aktif per tahun | Ubah tipe FK; unique `(ms_siswa_id, ms_tahun_ajar_id)`; FK RESTRICT |
| 10 | `ms_riwayat_penempatan_siswa` | Baru | Audit perubahan penempatan | RESTRICT; append-only |
| 11 | `ms_riwayat_status_siswa` | Baru | Audit perubahan status | RESTRICT; append-only |
| 12 | `ms_riwayat_identitas_siswa` | Usulan `X-01`, belum disetujui | Audit perubahan nama/NISN/NIK/no_kk | Tambahan di luar 11 tabel; perlu persetujuan |

Kolom audit `ppdb_pendaftaran.converted_at` dan `converted_by` bersifat aditif dan tidak membentuk tabel baru.

### 4.3 Perubahan tabel existing

#### 4.3.1 `ms_siswa`

| Perubahan | Tipe target | Tahap | Alasan |
| --- | --- | --- | --- |
| Tambah `nik` | `varchar(20) NULL` | 1 | NIK siswa; index biasa dulu; unique ditunda (D-11) |
| Tambah `no_kk` | `varchar(20) NULL` | 1 | Nomor KK; tidak unik (D-11, X-03) |
| Tambah `nama_panggilan` | `varchar(50) NULL` | 1 | D-12 |
| Tambah `status_siswa` | enum lima status yang disetujui, NOT NULL DEFAULT `'AKTIF'` | 1 setelah D-06 | Jika D-06 menyetujui tanpa `CALON`, enum tidak memuat `CALON`; jika `CALON` dipertahankan, enum enam status |
| Tambah `status_berlaku_sejak` | `date NULL` | 1 | D-06; backfill Tahap 3 |
| Lebar `nama_siswa` | `varchar(150) NOT NULL` | 1 | Samakan dengan SPMB `varchar(150)` |
| Lebar `telepon` | `varchar(25)` atau `varchar(30) NULL` | 1 | X-02; sumber SPMB `varchar(25)`; normalisasi |
| Index `status_siswa` | index biasa | 1 | Filter daftar aktif |
| Index `nik` | index biasa | 1 | Pencarian/pra-cek duplikasi; bukan unique |
| Index `(nama_siswa, tanggal_lahir)` | index biasa | 1 | Pra-cek duplikasi nama + tanggal lahir |
| Ubah enum `jenis_kelamin` | enum `('Laki-Laki','Perempuan') NULL DEFAULT NULL` | 3 | D-07, D-08; expand/update/shrink; jangan sebelum D-09 diputuskan |

Catatan: `ms_siswa.nama_siswa` memiliki mutator uppercase di model `Siswa` (`setNamaSiswaAttribute()`). Konversi SPMB melalui model akan meng-uppercase nama; pencarian duplikasi harus menormalkan trim, case, dan spasi ganda. Jangan mengubah mutator pada tahap MDS tanpa keputusan kompatibilitas terpisah.

#### 4.3.2 `ms_penempatan_siswa`

| Perubahan | Target | Bukti / catatan |
| --- | --- | --- |
| `ms_kelas_id`, `ms_tahun_ajar_id`, `ms_jenjang_id` | `int unsigned NOT NULL` | Live `bigint unsigned`; PK referensi `int unsigned`; nilai existing kecil (21 kelas, tahun ajar 1) |
| `ms_pengguna_id` | `bigint unsigned NULL DEFAULT NULL` | Live `varchar(50)`, seluruh 482 bernilai `'7'`; user id 7 ada [F]; backfill `'7'` ke `7`; nilai non-numerik/tidak ditemukan menjadi `NULL` + log |
| Unique `(ms_siswa_id, ms_tahun_ajar_id)` | `ms_penempatan_siswa_siswa_tahun_unique` | 0 duplikat active, 0 soft-deleted saat ini [F]; restore-first wajib sebelum constraint aktif |
| Index FK | `ms_kelas_id`, `ms_tahun_ajar_id`, `ms_jenjang_id`, `ms_pengguna_id`; opsional `(ms_kelas_id, ms_tahun_ajar_id)` | Mendukung FK dan query |
| FK `ms_siswa_id` | `ms_siswa.ms_siswa_id`, ON DELETE RESTRICT | Melindungi penempatan/transaksi |
| FK `ms_kelas_id` | `ms_kelas.ms_kelas_id`, ON DELETE RESTRICT | Kelas terpakai tidak boleh dihapus |
| FK `ms_tahun_ajar_id` | `ms_tahun_ajar.ms_tahun_ajar_id`, ON DELETE RESTRICT | Tahun ajar terpakai tidak boleh dihapus |
| FK `ms_jenjang_id` | `ms_jenjang.ms_jenjang_id`, ON DELETE RESTRICT | Jenjang terpakai tidak boleh dihapus |
| FK `ms_pengguna_id` | `ms_pengguna.ms_pengguna_id`, ON DELETE SET NULL | Atribusi petugas opsional |

Urutan aman: pre-check data -> backup -> alter tipe -> backfill `ms_pengguna_id` -> verifikasi -> index/unique -> FK -> UAT alur Create/Edit/Import/Delete/Promote/Change dan delete master. Restore-first harus tersedia di kode sebelum unique mulai menolak insert; jika kode belum siap, jadwalkan constraint dan deploy kode dalam maintenance window yang sama atau tunda unique.

#### 4.3.3 `ppdb_pendaftaran`

| Perubahan | Target | Catatan |
| --- | --- | --- |
| `converted_at` | `timestamp NULL` | Diisi saat konversi berhasil |
| `converted_by` | `bigint unsigned NULL` | FK opsional ke `ms_pengguna`, ON DELETE SET NULL |
| Index `ms_siswa_id` | index biasa | **Bukan unique**; 27 soft-deleted, 17 `diterima`; `ppdb_periode_id` memungkinkan multi-periode |
| Index `converted_by` | index biasa | Mendukung FK |
| FK `ms_siswa_id` | opsional, ON DELETE SET NULL | Tautan arsip; jangan dipasang sebelum bersih dan UAT |
| Unique `ms_siswa_id` | **tidak dipasang** | D-18 `NEEDS INVESTIGATION` |

### 4.4 Matriks unique dan index

| Tabel | Kolom | Constraint | Status | Alasan |
| --- | --- | --- | --- | --- |
| `ms_siswa` | `nisn` | UNIQUE nullable existing | Pertahankan | NULL boleh banyak; dummy/invalid dinormalkan ke NULL (D-10) |
| `ms_siswa` | `nik` | INDEX biasa dulu; UNIQUE nullable kemudian | Tunda unique | 10 baris duplikat live, dummy, NIK = KK; butuh cleanup dan persetujuan (D-11) |
| `ms_siswa` | `no_kk` | Tidak unik | Tetap | 4 grup duplikat, termasuk saudara kandung; dummy dinormalkan (X-03) |
| `ms_penempatan_siswa` | `(ms_siswa_id, ms_tahun_ajar_id)` | UNIQUE | pasang Tahap 1 setelah restore-first siap | 0 duplikat/0 soft-deleted [F]; mencegah double-count |
| `ms_biodata_siswa` | `ms_siswa_id` | PK | Tahap 2 | 1:1 |
| `ms_kesehatan_siswa` | `ms_siswa_id` | PK | Tahap 2 | 1:1 |
| `ms_keluarga_siswa` | `nik` | Tidak unik | Tahap 2 | Satu orang tua dapat memiliki beberapa anak; nik ayah/ibu/wali dari SPMB |
| `ppdb_pendaftaran` | `ms_siswa_id` | INDEX biasa; unique global ditolak sementara | Tahap 1 index | D-18; multi-periode dan soft-delete |
| `ms_riwayat_*` | siswa/penempatan/waktu | Index bukan unique | Tahap 2 | Audit 1:N; tidak ada keunikan alami |

### 4.5 Matriks FK dan ON DELETE final

| Anak | Induk | ON DELETE | Status |
| --- | --- | --- | --- |
| `ms_biodata_siswa`, `ms_alamat_siswa`, `ms_keluarga_siswa`, `ms_kesehatan_siswa` | `ms_siswa` | CASCADE | D-05 |
| `ms_pemeriksaan_kesehatan_siswa`, `ms_pendidikan_siswa`, `ms_bantuan_siswa` | `ms_siswa` | RESTRICT | D-05; D-16 untuk bantuan |
| `ms_penempatan_siswa` | `ms_siswa`, `ms_kelas`, `ms_jenjang`, `ms_tahun_ajar` | RESTRICT | D-03, D-05 |
| `ms_penempatan_siswa.ms_pengguna_id` | `ms_pengguna` | SET NULL | D-05 |
| `ms_riwayat_penempatan_siswa`, `ms_riwayat_status_siswa` | `ms_siswa`, `ms_penempatan_siswa` | RESTRICT | D-05, X-04 |
| `ms_riwayat_*` master sebelum/sesudah | `ms_kelas`, `ms_jenjang`, `ms_tahun_ajar` | SET NULL | Audit tetap ada walau master dihapus |
| `ms_riwayat_*` / `ms_pemeriksaan_kesehatan_siswa` petugas | `ms_pengguna` | SET NULL | Atribusi opsional |
| `ppdb_pendaftaran.ms_siswa_id` | `ms_siswa` | SET NULL (opsional) | Arsip SPMB tetap ada |
| `ppdb_pendaftaran.converted_by` | `ms_pengguna` | SET NULL | Audit konversi |
| Tabel legacy/keuangan/Gtk | `ms_siswa`/`ms_penempatan_siswa` | Ditunda | D-22; bukan Tahap 1 |

Semua `ON UPDATE` menggunakan `RESTRICT` sesuai desain; tidak ada perubahan nilai PK.

### 4.6 Soft delete, restore, dan audit

1. `ms_siswa` dan `ms_penempatan_siswa` memakai SoftDeletes. `deleted_at` adalah mekanisme koreksi data, **bukan** status siswa.
2. Penempatan: saat membuat penempatan, cari `withTrashed()` untuk `(ms_siswa_id, ms_tahun_ajar_id)`; jika ada, restore/update baris tersebut dalam transaksi dan lock. Ini mencegah unique menolak insert setelah soft delete dan menjaga ID penempatan untuk transaksi.
3. `ms_siswa` soft-deleted: transaksi dan penempatan tetap ada; restore siswa tidak boleh membuat penempatan baru untuk tahun yang sama. Hapus permanen ditolak oleh FK RESTRICT selama ada penempatan/riwayat.
4. `ppdb_pendaftaran` memiliki 27 baris soft-deleted (17 `diterima`). Semua query konversi wajib `deleted_at IS NULL`; unique global tidak dipasang.
5. Riwayat (`ms_riwayat_penempatan_siswa`, `ms_riwayat_status_siswa`, usulan `ms_riwayat_identitas_siswa`) adalah append-only. Koreksi memakai baris kompensasi, bukan edit/hapus. Jika kolom `deleted_at` dipertahankan, jangan sediakan aksi hapus di UI (X-04).
6. Untuk `ppdb_pendaftaran.ms_siswa_id` jika kelak unique disetujui: tentukan apakah unique berlaku untuk baris soft-deleted; opsi aman adalah generated active-unique atau aturan restore-first, tetapi keduanya membutuhkan investigasi D-18 dan uji produksi.

### 4.7 Temuan data yang memengaruhi DDL

| Temuan | Angka / contoh | Dampak DDL |
| --- | --- | --- |
| Siswa existing | 482 baris; 0 soft-deleted; 0 NISN; semua field identitas lain NULL; semua JK `'Laki - Laki'`; 0 duplikat nama | JK harus nullable dan 482 perlu keputusan D-09; status backfill AKTIF |
| Batch import siswa | 46 baris 2026-12-11; 436 baris 2026-12-12 | Provenance belum diketahui; jangan anggap data demo |
| Penempatan | 482 baris; semua tahun ajar 1; user `'7'`; 0 orphan; 0 duplikat; 0 soft-deleted | Aman untuk tipe/unique setelah backup; FK RESTRICT dapat memblokir delete master |
| PPDB pendaftaran | 149 total: 117 `diterima` active, 17 `diterima` soft-deleted, 1 draft active, 5 draft deleted, 3 pengecekan active, 5 pengecekan deleted, 1 perbaikan active | Jangan unique global; konversi wajib filter deleted_at; 134 diterima total tetapi hanya 117 active |
| PPDB calon | 145 baris | Mapping 145 calon; 0 converted |
| NISN SPMB | 123 kosong; 17 `0000000000`; 2 `1234567890`; 1 `8888888888`; 2 valid-looking (`0133809724`, `8434512121`) | 20 dummy -> NULL; 2 perlu verifikasi; unique nullable existing |
| NIK SPMB | 10 baris duplikat: `1111111111111111` (4), `8888888888888888` (2), `3309142305220001` (2), `3309171505960001` (2, juga no_kk) | Jangan unique NIK; cleanup/manual review |
| No. KK SPMB | 4 grup duplikat: `1111111111111111`, `3309142310240003`, `3309142907200002` (saudara kandung), `3309171505960001` (sama dengan NIK) | Jangan unique no_kk; X-03 |
| Telepon SPMB | ayah 141, ibu 141, wali 1; tidak ada >20 karakter saat ini | Perlebar mirror `ms_siswa.telepon` preventif |
| Bantuan | 1 baris: `KPS`, nomor `0` | `nomor_bantuan` dummy `'0'` -> NULL; status NULL |
| Data fisik | 114 baris punya minimal satu data fisik; 108 tinggi, 111 berat, 52 ukuran baju kosong | Buat 114 pemeriksaan awal; trim/empty -> NULL |
| Pendidikan | 142 baris punya minimal satu field; 57 asal sekolah terisi | Buat baris hanya jika field relevan; 142 baris |
| Kesehatan | 145 baris `berkebutuhan_khusus='Tidak'`; 66 penyakit; 75 alergi | Profil kesehatan dapat dibuat untuk 145; akses sensitif |

### 4.8 Keputusan database yang masih terbuka

| ID | Pertanyaan | Dampak jika belum diputuskan |
| --- | --- | --- |
| D-06 | Enum `status_siswa` memuat `CALON` atau lima status? | Enum dibuat di Tahap 1; jika `CALON` dihapus belakangan perlu migration enum tambahan; jika dipertahankan perlu audit alur tanpa penempatan |
| D-11 | Kapan unique NIK dipasang dan bagaimana cleanup duplikat? | Jangan pasang unique sebelum disetujui; konversi tetap menormalkan dummy dan menahan duplikat |
| D-16 | `ms_bantuan_siswa` CASCADE atau RESTRICT? | FK tabel bantuan dibuat Tahap 2 |
| D-18 | Apakah `ppdb_pendaftaran.ms_siswa_id` boleh unique, dan pada lingkup apa? | Index aman; unique jangan dipasang |
| X-01 | Apakah audit identitas ditambahkan? | Jika tidak, perubahan NISN/NIK/nama tidak terlacak |
| X-05 | Aturan pindah jenjang dalam tahun ajar sama | Memengaruhi unique penempatan dan alur Promote/Change |
| Teknis | Versi MySQL produksi dan dukungan generated column | Generated column ditunda sampai terverifikasi; jangan jadikan syarat Tahap 1 |

---

## 5. Keputusan Business Rules

### 5.1 Konversi SPMB dan status awal

1. **Hanya pendaftaran aktif berstatus `diterima`** yang boleh dikonversi. Pendaftaran soft-deleted atau status lain ditolak.
2. **Rekomendasi D-06:** konversi membuat `ms_siswa` dan penempatan dalam satu transaksi; status awal `AKTIF`. Jika kelas/tahun ajar belum siap, pendaftaran tetap di SPMB dan belum dikonversi. Jangan membuat siswa tanpa penempatan di MDS.
3. Jika pemilik sistem memilih mempertahankan `CALON`, konversi boleh membuat `ms_siswa` tanpa penempatan, tetapi wajib ada aturan tertulis: daftar mana yang menampilkan `CALON`, bagaimana penagihan ditunda, bagaimana penempatan dibuat, dan siapa yang boleh melihat. Rekomendasi tetap: hindari opsi ini.
4. Konversi wajib idempoten: lock baris `ppdb_pendaftaran` (`FOR UPDATE`), cek `ms_siswa_id IS NULL`, jika sudah terisi kembalikan ID existing tanpa membuat data baru. `converted_at` dan `converted_by` diisi dalam transaksi yang sama.
5. Kandidat duplikat (NIK valid, NISN valid, atau nama + tanggal lahir ternormalisasi) menghentikan konversi dan meminta keputusan admin. Tidak ada auto-merge dan tidak ada penggantian ID.
6. Nilai dummy NISN/NIK/no_kk dinormalkan ke `NULL` di MDS; nilai mentah tetap di arsip SPMB. Konflik unique NISN yang valid menghentikan konversi pendaftaran tersebut, bukan seluruh batch.
7. Data bantuan: `status_bantuan` tetap `NULL` sampai diverifikasi; bantuan bukan klaim aktif otomatis.
8. Pemetaan lengkap mengikuti Bagian 11 desain; field `ppdb_berkas` dan `ppdb_jawaban` tetap di PPDB.

### 5.2 Status siswa

| Status | Arti | Transisi yang diizinkan | Catatan |
| --- | --- | --- | --- |
| `AKTIF` | Siswa aktif dan ditempatkan | Ke `LULUS`, `PINDAH`, `KELUAR`, `NONAKTIF` | Status awal siswa baru/import/konversi dengan penempatan |
| `LULUS` | Menyelesaikan jenjang | Final; koreksi hanya lewat riwayat baru dengan alasan | Tidak menghapus penempatan/transaksi |
| `PINDAH` | Mutasi keluar | Kembali `AKTIF` jika batal pindah, dengan riwayat baru | Memerlukan nomor berkas/alasan |
| `KELUAR` | Berhenti/putus sekolah | Kembali `AKTIF` jika mendaftar lagi, dengan riwayat baru | Memerlukan alasan |
| `NONAKTIF` | Tidak aktif karena cuti/ditangguhkan/data tidak valid | Kembali `AKTIF` atau status lain sesuai keputusan | Jangan pakai `deleted_at` untuk ini |
| `CALON` | Hanya jika D-06 mempertahankan | `AKTIF`, `KELUAR`, `NONAKTIF` | Tidak direkomendasikan untuk MDS |

Aturan:

- Setiap perubahan status dilakukan dalam satu transaksi: update `ms_siswa.status_siswa`, `status_berlaku_sejak`, lalu insert `ms_riwayat_status_siswa` dengan `status_sebelum`, `status_sesudah`, tanggal efektif, alasan, nomor berkas, dan petugas.
- Backfill 482 siswa existing: `status_siswa='AKTIF'`, `status_berlaku_sejak = DATE(COALESCE(created_at, CURRENT_DATE))`, riwayat awal dengan `status_sebelum=NULL`, alasan `Backfill data awal`.
- `status_siswa` tidak dicampur dengan status penempatan atau `deleted_at`; pindah kelas tidak mengubah status siswa.
- Siapa yang boleh mengubah `LULUS`, `PINDAH`, `KELUAR`, dan membatalkan transisi perlu ditetapkan dalam role matrix (lihat D-24 dan Bagian 9); jangan mengandalkan FormRequest/policy yang saat ini stub.

### 5.3 Penempatan dan riwayat

1. Satu penempatan aktif per siswa per tahun ajar. Kenaikan kelas membuat baris baru untuk tahun berikutnya; pindah kelas dalam tahun yang sama memperbarui baris yang sama.
2. Setiap create/change/promote menulis `ms_riwayat_penempatan_siswa` dalam transaksi yang sama: `PENEMPATAN_AWAL`, `KENAIKAN_KELAS`, `PINDAH_KELAS`, `PINDAH_JENJANG`, `MUTASI_MASUK`, `MUTASI_KELUAR`, atau `KOREKSI`.
3. `jenjang_id` dan `tahun_ajar_id` harus konsisten dengan kelas tujuan; saat ini tidak ada validasi DB dan 0 mismatch [F]. Aplikasi wajib memvalidasi sebelum insert/update.
4. Pindah jenjang dalam tahun ajar yang sama mengikuti X-05; rekomendasi update in-place dengan riwayat `PINDAH_JENJANG`. Jika bisnis menginginkan penempatan baru pada tahun yang sama, D-03 harus diubah dengan pengecualian yang jelas.
5. Promote tidak boleh membuat duplikat tahun yang sudah ada; jika penempatan tahun berikutnya sudah ada, tampilkan pesan atau gunakan restore-first. UAT wajib menguji Promote berulang.
6. Mutasi keluar/lulus tidak menghapus penempatan; riwayat dan transaksi tetap utuh. Jika siswa kembali pada tahun yang sama, penempatan yang ada dipertahankan/diperbarui, bukan diduplikasi.

### 5.4 Identitas siswa

1. `nama_siswa` di-uppercase oleh mutator existing; nama panggilan tidak wajib mengikuti aturan yang sama. Perbandingan duplikasi harus ternormalisasi (trim, uppercase, spasi ganda).
2. Jenis kelamin kanonik hanya `'Laki-Laki'` atau `'Perempuan'`; nilai belum diverifikasi `NULL`. Form siswa baru mewajibkan pilihan; laporan dan ekspor null-safe. Jangan mengisi default `'Laki-Laki'`.
3. 482 siswa existing: setelah persetujuan, set `jenis_kelamin = NULL`; lengkapi dari sumber resmi, bukan inferensi nama. Jika provenance tidak dapat diverifikasi, perlakukan sebagai data belum lengkap dan jangan dipakai untuk laporan resmi tanpa catatan.
4. NISN: 10 digit, bukan angka berulang/placeholder; invalid -> `NULL`; valid tetapi duplikat -> review manual. NISN boleh dikosongkan saat siswa dibuat dan dilengkapi kemudian.
5. NIK: 16 digit, bukan angka berulang/placeholder, tidak sama dengan Nomor KK; invalid -> `NULL`; duplikat -> review manual. NIK belum unique sampai D-11 disetujui; jangan auto-merge.
6. `no_kk` tidak unik; saudara kandung boleh berbagi. Nilai dummy dinormalkan (X-03); Nomor KK tidak boleh dipakai sebagai NIK.
7. Perubahan NISN/NIK/nama siswa dicatat di `ms_riwayat_identitas_siswa` (X-01) sebelum fitur edit identitas dibuka; jika X-01 ditolak, minimal log aplikasi yang tidak bisa dihapus pengguna.

### 5.5 Keluarga, kontak, kesehatan, dan bantuan

1. Semua telepon ayah/ibu/wali disimpan di `ms_keluarga_siswa`; satu kontak ditandai `is_kontak_utama=1`. Default ibu -> ayah -> wali, tetapi admin dapat memilih; keputusan prioritas bisnis ada di D-19.
2. `ms_siswa.telepon` adalah mirror kontak utama; normalisasi nomor sebelum disimpan; lebar kolom minimal 25. Jika semua kontak kosong, mirror `NULL`.
3. `ms_siswa.nama_ayah` dan `nama_ibu` adalah mirror baris `AYAH`/`IBU` aktif; baris `WALI` tidak mengisi kolom nama ayah/ibu.
4. `bersedia_orang_tua_asuh` adalah flag kesediaan di biodata, bukan identitas wali; jangan membuat baris wali palsu.
5. Data kesehatan sensitif hanya dilihat peran yang disetujui; `berkebutuhan_khusus`, penyakit, alergi, dan pemeriksaan fisik tidak boleh muncul di daftar umum/ekspor default/Keuangan/SPMB. Role matrix disetujui sebelum integrasi Tahap 4.
6. Bantuan: status `NULL` bila belum diverifikasi; jangan mengisi `AKTIF` dari klaim SPMB. Hapus permanen siswa dengan bantuan mengikuti D-16 (`RESTRICT` direkomendasikan).

### 5.6 Sumber kebenaran dan perubahan data

1. Setelah konversi, MDS adalah sumber kebenaran; SPMB adalah arsip. Perubahan biodata dilakukan di MDS dan tidak disinkronkan balik ke SPMB. Pembekuan/edit SPMB pasca-konversi membutuhkan persetujuan D-20.
2. Mirror legacy ditulis satu arah dari MDS dalam transaksi yang sama; pembacaan transisi memakai tabel baru lalu fallback legacy.
3. Semua akses edit mengikuti role middleware `peran` yang ada. Jangan menambah policy/Gate yang tidak terpasang; jika butuh role baru (mis. petugas UKS/BK), itu keputusan terpisah yang mencakup route dan middleware.
4. Kamus master tetap free-text dengan validasi aplikasi sampai data stabil (D-26). Jangan membuat tabel referensi baru pada tahap ini.

---

## 6. Keputusan Kompatibilitas Legacy

### 6.1 Kontrak yang tidak boleh diputus

| Kontrak | Pengguna | Keputusan |
| --- | --- | --- |
| `ms_siswa_id` | `ms_penempatan_siswa`, `gtk_pemesanan` (473), `ms_educard`, `ms_presensi_siswa`, polimorfik `user_id`, relasi `Siswa` | Tidak di-rename/di-replace/di-merge otomatis; tetap `bigint unsigned` |
| `ms_penempatan_siswa_id` | Tagihan, transaksi tagihan, keranjang tagihan, ekstrakurikuler, tabungan, EduPay, presensi | Tidak diganti; pindah kelas update in-place; ID stabil |
| `user_id` + `user_type='siswa'` | Tabungan, EduPay, modul dormant | Tetap berisi `ms_siswa_id` |
| Nama tabel `ms_siswa`, `ms_penempatan_siswa` | 163 dan 116 file | Tidak diganti |
| Kolom mirror `alamat`, `nama_ayah`, `nama_ibu`, `telepon` | Form, listing, import/export, Keuangan/Akademik | Dipertahankan; ditulis dari MDS; dihapus hanya dengan persetujuan terpisah |
| Relasi Eloquent existing | 26 file model `Siswa` | Nama method tidak diubah; relasi baru aditif |
| `ppdb_pendaftaran.ms_siswa_id` | `PPDBPendaftaran::ms_siswa()` | Kolom dipertahankan; index ditambah; unique tidak dipasang |

### 6.2 Dampak ke alur existing

| Alur | Komponen kunci | Dampak keputusan | Tindakan Tahap 4 / UAT |
| --- | --- | --- | --- |
| Create siswa manual | `Akademik/Siswa/Create` | Default `status_siswa='AKTIF'`; perlu riwayat status/penempatan; JK nullable; `nik/no_kk` opsional | Integrasi tulis tabel baru + riwayat; uji tanpa penempatan (harus tidak terjadi) |
| Edit siswa | `Akademik/Siswa/Edit` | Saat ini hanya menulis kolom legacy; berisiko drift dengan tabel baru; `jenjang/tahun` bebas diubah | Ubah menjadi write-through ke tabel baru atau bekukan field legacy selama transisi; validasi jenjang/kelas |
| Import siswa | `Akademik/Siswa/Import` | Dedup existing hanya nama [F]; perlu NIK/NISN/nama+TTL; unique penempatan dapat menolak duplikat | Perbaiki dedup; restore-first; error report per baris; jangan auto-merge |
| Delete/BulkDelete siswa | `Akademik/Siswa/Delete`, `BulkDelete` | Soft delete tetap; guard transaksi/tagihan; FK RESTRICT dapat menolak hapus permanen; riwayat/bantuan dilindungi | Uji soft delete, restore, hapus permanen; pesan error jelas |
| Promote | `Akademik/PenempatanSiswa/Kelas/Promote` dan `Akademik/Kelas/Promote` | Insert penempatan tahun berikut; unique dapat menolak jika sudah ada; perlu riwayat `KENAIKAN_KELAS`; validasi kelas tujuan | Konsolidasi komponen dulu; uji promote berulang, restore, siswa soft-deleted |
| Change kelas | Dua varian `Change` | Update in-place; ID tetap; perlu riwayat `PINDAH_KELAS`; validasi kelas tahun/jenjang sama | Uji pindah kelas, transaksi Keuangan tidak berubah, modal event |
| Hapus kelas/jenjang/tahun ajar | `Kelas/Delete`, `Jenjang/Delete`, `TahunAjaran/Delete` | FK RESTRICT dapat menolak hapus jika masih dipakai penempatan/riwayat | Uji semua delete; jika perlu soft delete master, itu keputusan terpisah |
| Keuangan | `Transaksi*Siswa`, `TagihanSiswa`, laporan | Skema target tidak mengubah FK legacy; `ms_transaksi_edupay.ms_penempatan_siswa_id` signed belum cocok untuk FK | Jangan ubah tipe sekarang; catat utang teknis; uji laporan/transaksi |
| Gtk | `gtk_pemesanan.ms_siswa_id` 473 baris | Tidak ada perubahan; merge siswa berisiko memutus data | Tidak ada auto-merge; uji relasi Gtk |
| PPDB | PPDB admin/verifikasi | Konversi belum ada; status `diterima` aktif 117, soft-deleted 17; `ppdb_periode` tidak punya `tahun_ajar_id` | Implementasi konversi Tahap 5; filter `deleted_at IS NULL`; pilih kelas/tahun eksplisit |
| Modul dormant | SmartCanteen, KoperasiPintar, SmartPass | Tidak diubah; tetap memakai ID existing | Jangan aktifkan route; jangan ubah FK dormant |

### 6.3 Sinkronisasi mirror dan konflik edit

Prioritas baca masa transisi:

| Data | Sumber utama | Fallback legacy | Penulisan |
| --- | --- | --- | --- |
| Alamat | `ms_alamat_siswa` utama aktif | `ms_siswa.alamat` | Mirror diisi dari alamat utama |
| Nama ayah/ibu | `ms_keluarga_siswa` `AYAH`/`IBU` aktif | `ms_siswa.nama_ayah`/`nama_ibu` | Mirror diisi dari keluarga |
| Telepon | `ms_keluarga_siswa` `is_kontak_utama=1` | `ms_siswa.telepon` | Mirror diisi dari kontak utama; normalisasi |
| JK | `ms_siswa.jenis_kelamin` | tidak ada | Enum kanonik; `NULL` sampai diverifikasi |

Konflik yang harus dicegah: `Akademik/Siswa/Edit` lama masih menulis `nama_ayah`, `nama_ibu`, `alamat`, `telepon` langsung. Jika tabel baru sudah terisi dan edit lama tidak diubah, perubahan pengguna akan masuk ke mirror tetapi tidak ke tabel baru, sehingga prioritas baca tabel baru akan menampilkan data lama. Solusi Tahap 4: (a) ubah Edit agar menulis ke tabel baru + mirror dalam transaksi, atau (b) bekukan field legacy tersebut di UI lama sampai integrasi selesai. Jangan membiarkan dua jalur tulis tanpa aturan.

### 6.4 Konsolidasi komponen penempatan

Temuan terverifikasi:

- `app/Http/Livewire/Akademik/Kelas/Change.php` dan `app/Http/Livewire/Akademik/PenempatanSiswa/Kelas/Change.php` berbeda hanya pada namespace, import `WithPagination` yang tidak dipakai, dan path view.
- `app/Http/Livewire/Akademik/Kelas/Promote.php` dan `app/Http/Livewire/Akademik/PenempatanSiswa/Kelas/Promote.php` berbeda hanya pada namespace, urutan import, dan path view.
- `resources/views/akademik/kelas.blade.php` memuat `akademik.kelas.change` dan `akademik.kelas.promote`.
- `resources/views/akademik/penempatan-siswa.blade.php` memuat `akademik.penempatan-siswa.kelas.{index,change,promote,detail}`, `akademik.kelas.create`, dan `akademik.penempatan-siswa.siswa.index`.
- View `penempatan-siswa.kelas.*` memakai modal-xl scrollable; view `kelas.*` memakai modal-lg.

Rencana:

1. Pilih `akademik.penempatan-siswa.kelas.{change,promote}` sebagai kanonik karena halaman penempatan adalah pemilik domain dan view lebih lengkap.
2. Arahkan include di `resources/views/akademik/kelas.blade.php` ke alias kanonik; pertahankan `akademik.kelas.create` dan komponen kelas lain yang belum diduplikasi.
3. Uji semua event Livewire, ID modal, tombol, validasi, dan redirect; pastikan tidak ada listener yang menunggu nama komponen lama.
4. Setelah UAT, pensiunkan `Akademik/Kelas/{Change,Promote}` dan view duplikatnya; jangan hapus sebelum yakin tidak ada view lain yang memuatnya.
5. Lakukan sebelum integrasi riwayat penempatan agar insert riwayat hanya ada di satu tempat. Ini tugas teknis terpisah, bukan bagian dari review ini.

### 6.5 Perubahan tipe dan constraint: risiko operasional

- Alter `ms_penempatan_siswa` menyentuh tabel yang dipakai Keuangan/Gtk; lakukan di maintenance window, backup, uji pada salinan. Pra-cek `MAX()` nilai dan orphan.
- Backfill `ms_pengguna_id` `'7'` -> `7`: data live seluruhnya `'7'`, user id 7 ada [F]. Tetap siapkan mapping nilai lain dan log nilai gagal; kolom menjadi nullable.
- FK RESTRICT dapat mengubah perilaku tombol hapus yang selama ini berhasil. Uji delete kelas, jenjang, tahun ajar, siswa; tampilkan pesan yang dapat dimengerti; jangan menonaktifkan FK diam-diam.
- Unique penempatan memerlukan restore-first; uji skenario soft delete lalu tambah penempatan. Jika kode belum siap, tunda unique atau deploy bersama.
- `ms_transaksi_edupay` signed vs unsigned tidak diubah; jangan menambahkan FK yang memaksa perubahan tipe pada tahap ini.
- Jangan gunakan `migrate:fresh`, `migrate:refresh`, `migrate:reset`, atau seeder; database existing adalah sumber skema. Tidak ada test suite di repo; verifikasi harus berupa checklist UAT dan query integritas.
- `ms_siswa.telepon` yang lebih lebar dan normalisasi nomor harus diuji dengan data SPMB nyata; jangan memotong nilai.

### 6.6 Kompatibilitas status dan laporan

- Tambahan `status_siswa` memiliki default `'AKTIF'` agar insert existing tetap berjalan. Consumer lama yang tidak memfilter status tetap melihat siswa nonaktif/lulus sampai Tahap 4 menambahkan filter di UI/laporan.
- Soft delete tetap dihormati oleh Eloquent global scope; laporan arsip/keuangan yang perlu melihat data terhapus harus memakai `withTrashed()` secara eksplisit.
- Status `LULUS`/`PINDAH`/`KELUAR` tidak menghapus penempatan, tagihan, tabungan, EduPay, atau Gtk; laporan historis tetap memakai penempatan lama.
- Laporan yang menampilkan JK harus menangani `NULL`; jangan mengasumsikan semua siswa memiliki JK setelah D-08/D-09.
- Tidak ada perubahan nama route, alias Livewire existing, atau signature method pada review ini.

## 7. Simulasi Skenario

Simulasi ini konseptual dan mengacu pada aturan final di Bagian 4-6. Tidak ada data yang diubah.

### 7.1 Skenario 1 - SPMB baru lolos seleksi

- **Kondisi:** pendaftaran `status='diterima'`, `deleted_at IS NULL`, `ms_siswa_id IS NULL`; data calon, alamat, orang tua, pendidikan tersedia. Admin memilih kelas dan tahun ajar.
- **Alur yang diharapkan:** lock baris pendaftaran; validasi status dan `deleted_at`; cek duplikat NIK/NISN/nama+TTL; dalam satu transaksi insert `ms_siswa` (status `AKTIF`), profil, alamat, keluarga, kesehatan, pemeriksaan (jika ada), pendidikan, bantuan (jika ada), penempatan, riwayat status awal, riwayat penempatan `PENEMPATAN_AWAL`; isi mirror; update `ppdb_pendaftaran.ms_siswa_id`, `converted_at`, `converted_by`; commit.
- **Keputusan terkait:** D-03, D-05, D-06, D-10, D-11, D-14, D-15, D-17, D-18, D-21.
- **Jika penempatan belum tersedia:** rekomendasi D-06: jangan konversi; pendaftaran tetap di SPMB. Jika `CALON` dipertahankan, buat siswa tanpa penempatan hanya dengan aturan yang disetujui.
- **Jika kandidat duplikat ditemukan:** rollback, tampilkan kandidat, minta admin memilih tautkan ke siswa existing (dengan audit) atau tolak; jangan auto-merge.

### 7.2 Skenario 2 - Naik kelas

- **Kondisi:** siswa `AKTIF` memiliki penempatan tahun ajar N; admin menjalankan Promote untuk tahun N+1.
- **Alur yang diharapkan:** validasi kelas tujuan sesuai jenjang dan tahun N+1; cek apakah penempatan `(ms_siswa_id, N+1)` sudah ada; jika belum, insert penempatan baru dan riwayat `KENAIKAN_KELAS` dengan data sebelum/sesudah; ID penempatan baru; penempatan tahun N tetap ada untuk histori.
- **Keputusan terkait:** D-03, D-04, D-23, X-05.
- **Jika Promote dijalankan ulang:** jangan insert duplikat; kembalikan pesan bahwa penempatan tahun tujuan sudah ada atau lakukan restore/update sesuai aturan. Status siswa tetap `AKTIF`; `ms_siswa_id` tidak berubah.

### 7.3 Skenario 3 - Pindah kelas

- **Kondisi:** siswa sudah ditempatkan di kelas A tahun ajar N; pindah ke kelas B pada tahun ajar yang sama.
- **Alur yang diharapkan:** validasi kelas B satu jenjang dan satu tahun ajar; update `ms_penempatan_siswa.ms_kelas_id` pada baris yang sama; `ms_penempatan_siswa_id` tetap; insert riwayat `PINDAH_KELAS` dengan kelas sebelum/sesudah; transaksi Keuangan tidak berubah.
- **Keputusan terkait:** D-03, D-23.
- **Risiko:** jika pindah kelas dilakukan dengan insert baris baru, unique `(ms_siswa_id, ms_tahun_ajar_id)` akan menolak; jangan mengakali unique dengan mengubah tahun ajar palsu. Status siswa tidak berubah.

### 7.4 Skenario 4 - Pindah jenjang

- **Kondisi:** siswa pindah dari satu jenjang ke jenjang lain, misalnya dari TK/KB ke SD atau dari SD ke SMP di unit yang sama.
- **Alur yang diharapkan:**
  - **Tahun ajar berbeda:** buat penempatan baru di jenjang/kelas tujuan, riwayat `PINDAH_JENJANG`; penempatan lama tetap untuk histori; ID penempatan baru.
  - **Tahun ajar sama (rekomendasi X-05):** update penempatan in-place ke kelas/jenjang tujuan; ID penempatan tetap; riwayat `PINDAH_JENJANG`; validasi konsistensi kelas-jenjang-tahun; status siswa tetap `AKTIF`.
- **Keputusan terkait:** D-03, D-23, X-05.
- **Jika bisnis menginginkan dua penempatan pada tahun yang sama:** D-03 harus diubah dengan pengecualian eksplisit; tanpa itu unique akan menolak dan laporan berisiko double-count. Ini titik keputusan bisnis yang belum selesai.

### 7.5 Skenario 5 - Lulus

- **Kondisi:** siswa menyelesaikan jenjang; admin menetapkan kelulusan.
- **Alur yang diharapkan:** transaksi update `status_siswa='LULUS'`, isi `status_berlaku_sejak`, insert `ms_riwayat_status_siswa` (`AKTIF` -> `LULUS`, tanggal, alasan, nomor berkas, petugas); penempatan terakhir tidak dihapus; tidak ada penempatan baru; laporan aktif mengecualikan `LULUS`; laporan historis dan transaksi tetap dapat diakses.
- **Keputusan terkait:** D-06.
- **Koreksi:** jika kelulusan salah, jangan hapus riwayat; buat riwayat kompensasi dengan alasan dan otorisasi. `LULUS` adalah final secara operasional.

### 7.6 Skenario 6 - Pindah sekolah

- **Kondisi:** siswa mutasi ke sekolah lain; sekolah mencatat surat pindah.
- **Alur yang diharapkan:** update `status_siswa='PINDAH'` + riwayat (nomor berkas, tanggal, alasan); penempatan terakhir dipertahankan; data siswa tidak dihapus; tagihan/tabungan/EduPay/Gtk tetap tertaut `ms_siswa_id`/`ms_penempatan_siswa_id`; arsip SPMB tetap ada.
- **Keputusan terkait:** D-05, D-06, D-20.
- **Jika siswa kembali:** buat riwayat status baru `PINDAH -> AKTIF` dengan alasan; jika kembali pada tahun ajar yang sama dan penempatan lama masih ada, gunakan/update baris yang sama (restore-first bila soft-deleted), jangan duplikasi. Jika tahun berbeda, buat penempatan baru.

### 7.7 Skenario 7 - Belum punya NISN

- **Kondisi:** siswa baru/konversi SPMB belum memiliki NISN; nilai kosong atau belum diterbitkan.
- **Alur yang diharapkan:** `ms_siswa.nisn = NULL`; unique nullable mengizinkan banyak `NULL`; konversi tetap berjalan selama field wajib lain valid; siswa dapat ditempatkan dan berstatus `AKTIF`.
- **Keputusan terkait:** D-10, D-08.
- **Pelengkapan kemudian:** admin menambahkan NISN valid 10 digit; sebelum update, cek format, dummy, dan duplikat; catat perubahan identitas (X-01); jika NISN duplikat, tolak dan minta review.

### 7.8 Skenario 8 - NISN dummy sama

- **Kondisi:** 17 calon memiliki NISN `0000000000`; 1 `8888888888`; 2 `1234567890`; dua nilai lain tampak valid.
- **Alur yang diharapkan:** seluruh nilai dummy (angka berulang dan placeholder berurutan) dinormalkan ke `NULL` di MDS; nilai mentah tetap tersimpan di `ppdb_calon_siswa`; tidak ada pelanggaran unique karena `NULL` boleh banyak; 2 nilai valid-looking diverifikasi dulu; jika keduanya valid dan sama untuk dua siswa, konversi ditahan untuk review manual.
- **Keputusan terkait:** D-10, D-21.
- **Hasil:** siswa dengan NISN dummy tetap dapat dikonversi dengan `nisn=NULL`; jangan mengisi angka dummy hanya agar kolom terisi.

### 7.9 Skenario 9 - Soft delete + restore

- **Kondisi:** admin menghapus (soft delete) siswa atau penempatan karena koreksi, lalu memulihkan.
- **Alur yang diharapkan:** soft delete mengisi `deleted_at`; data transaksi/riwayat tetap; saat membuat penempatan untuk tahun yang sama, cari `withTrashed()`, lock, restore/update baris yang ada; ID penempatan lama dipertahankan; riwayat koreksi dicatat; jika penempatan memiliki transaksi, guard hapus existing harus menolak atau menuntut penyelesaian.
- **Keputusan terkait:** D-04, D-05, X-04.
- **Risiko:** plain unique tetap melihat baris soft-deleted, jadi insert baru tanpa restore akan gagal. Jangan mengubah unique menjadi generated column tanpa verifikasi MySQL produksi. Hapus permanen siswa/penempatan ditolak FK RESTRICT selama ada riwayat.

### 7.10 Skenario 10 - Arsip siswa bertransaksi

- **Kondisi:** siswa memiliki tagihan, tabungan, EduPay, atau pesanan Gtk; siswa lulus/pindah/keluar atau datanya diarsipkan dengan soft delete.
- **Alur yang diharapkan:** gunakan status (`LULUS`/`PINDAH`/`KELUAR`) sebagai arsip operasional; soft delete hanya koreksi; jangan hapus permanen; `ms_siswa_id` dan `ms_penempatan_siswa_id` tetap; transaksi, riwayat, dan penempatan tetap ada; laporan keuangan historis memakai data tersebut; siswa tidak muncul di daftar aktif baru, tetapi tetap muncul di laporan arsip/histori dengan `withTrashed()` bila perlu.
- **Keputusan terkait:** D-01, D-03, D-05, D-06, D-16, D-22.
- **Risiko:** jika siswa dihapus permanen, FK penempatan/riwayat/bantuan RESTRICT akan menolak; jangan menonaktifkan FK untuk memaksa hapus. Akses data kesehatan siswa arsip tetap dibatasi.

### 7.11 Skenario 11 - Ganti telepon orang tua

- **Kondisi:** orang tua mengganti nomor telepon; kontak lama mungkin masih ada di arsip SPMB.
- **Alur yang diharapkan:** edit baris `ms_keluarga_siswa` terkait; jika baris itu `is_kontak_utama=1`, update `ms_siswa.telepon` dalam transaksi yang sama; jika kontak utama berpindah, ubah flag `is_kontak_utama` secara atomik (hanya satu utama aktif) dan update mirror; normalisasi format; lebar kolom mencukupi; catat perubahan bila audit tersedia.
- **Keputusan terkait:** D-19, D-20, D-25, X-02.
- **Catatan:** nilai di `ppdb_orangtua` tidak diubah (arsip); setelah konversi MDS yang menjadi sumber kebenaran. Jangan menimpa telepon ayah dengan telepon ibu; keduanya tersimpan di baris keluarga masing-masing.

### 7.12 Skenario 12 - Pindah alamat

- **Kondisi:** siswa pindah rumah; alamat lama masih diperlukan untuk histori.
- **Alur yang diharapkan:** buat baris `ms_alamat_siswa` baru sebagai alamat utama aktif; nonaktifkan atau pertahankan alamat lama dengan `is_aktif=0`/`is_utama=0`; minimal satu alamat utama aktif; update mirror `ms_siswa.alamat` dalam transaksi yang sama; jangan hapus baris lama; jika alamat lama belum lengkap, tetap simpan sebagai histori.
- **Keputusan terkait:** D-05, D-20, D-25.
- **Risiko:** jika ada dua baris `is_utama=1`, laporan dapat mengambil alamat acak; perlu guard aplikasi (index + validasi), belum tentu unique DB. Untuk saat ini gunakan guard aplikasi; generated unique hanya bila diperlukan dan terverifikasi.

### 7.13 Skenario 13 - Wali selain ayah/ibu

- **Kondisi:** siswa diasuh wali (kakek/nenek/paman/bukan keluarga) atau orang tua asuh; SPMB memiliki data wali.
- **Alur yang diharapkan:** buat baris `ms_keluarga_siswa` dengan `hubungan='WALI'` hanya jika minimal satu field wali terisi; simpan nama, NIK wali, hubungan wali, telepon, pekerjaan, penghasilan, tempat/tanggal lahir, berkebutuhan khusus; `pendidikan` wali `NULL` karena tidak ada di SPMB; `bersedia_orang_tua_asuh` tetap di biodata; `nama_ayah`/`nama_ibu` di mirror tidak diisi dari wali; telepon wali hanya menjadi fallback kontak utama jika ayah/ibu tidak memiliki telepon.
- **Keputusan terkait:** D-13, D-19, D-25.
- **Catatan:** akses `ORANG_TUA` untuk wali belum ada di route saat ini; jika nanti dibutuhkan, perlu aturan relasi/ownership dan route khusus, bukan sekadar menambah data wali.

### 7.14 Skenario 14 - Calon sudah dikonversi diproses ulang

- **Kondisi:** admin menekan proses konversi dua kali, atau dua petugas memproses pendaftaran yang sama.
- **Alur yang diharapkan:** transaksi pertama mengunci baris pendaftaran, membuat siswa, mengisi `ms_siswa_id`, `converted_at`, `converted_by`, commit. Proses kedua mendapatkan lock, melihat `ms_siswa_id IS NOT NULL`, mengembalikan ID siswa yang sama tanpa insert data baru; `converted_at`/`converted_by` tidak ditimpa tanpa alasan.
- **Keputusan terkait:** D-17, D-18, D-21.
- **Edge case:** jika pendaftaran sudah soft-deleted, tolak konversi. Jika `ms_siswa_id` terisi tetapi siswa sudah soft-deleted, jangan membuat siswa baru; minta admin memulihkan atau memutuskan. Jika `ms_siswa_id` terisi tetapi `converted_at`/`converted_by` kosong (data inconsistent), perbaiki audit dalam transaksi terpisah dan catat. Jangan auto-merge dengan siswa lain.

---

## 8. Risiko yang Belum Terselesaikan

| ID | Risiko | Bukti / status | Dampak | Mitigasi / tindak lanjut | Pemilik |
| --- | --- | --- | --- | --- | --- |
| R-01 | Provenance dan validitas 482 siswa | [F] 482 baris; hanya nama; 0 NISN; semua JK default; batch 2026-12-11/12; nama tampak nyata; beberapa nama lazimnya perempuan | Salah menganggap data demo atau data valid; JK/laporan salah; migrasi data salah | Verifikasi sumber batch; putuskan D-09; jangan pakai data untuk laporan resmi tanpa catatan | Pemilik data / Kepala Sekolah |
| R-02 | NIK kotor dan unique NIK ditunda | [F] 10 baris duplikat; dummy 1111/8888; nama duplikat; NIK = KK; 145 baris perlu revalidasi [A] | Duplikasi identitas; unique gagal; siswa ganda | Dummy -> NULL; manual review; unique hanya setelah bersih dan disetujui; no auto-merge | Admin data / Keuangan |
| R-03 | NISN dummy dan nilai valid belum terverifikasi | [F] 20 dummy dari 22 terisi; 2 valid-looking; 123 kosong; 0 di `ms_siswa` | Konversi gagal atau duplikasi NISN | Pola dummy; verifikasi 2 nilai; unique conflict -> tahan review | Petugas SPMB / Admin |
| R-04 | `no_kk` dummy dan tertukar dengan NIK | [F] 4 grup duplikat; `1111...`; `3309171505960001` sama dengan NIK; saudara kandung berbagi KK | Salah hapus/merge keluarga; constraint salah | Jangan unique; X-03; validasi NIK != no_kk; manual review | Admin data / SPMB |
| R-05 | Waktu konversi dan status `CALON` | [F] 0 konversi; 117 `diterima` active; modul Akademik/Keuangan butuh penempatan; D-06 belum diputuskan | Alur tanpa penempatan rusak; data MDS tidak terlihat; dua sumber kebenaran | Putuskan D-06 sebelum enum/DDL; rekomendasi hapus CALON; jika dipertahankan audit seluruh alur | Pemilik sistem / Kepala Sekolah / Admin Akademik |
| R-06 | Unique tautan PPDB vs multi-periode dan soft delete | [F] `ppdb_periode_id` ada; 27 soft-deleted (17 `diterima`); 0 konversi | Pendaftaran sah terblokir; arsip tertaut ganda | D-18 investigasi; index saja; idempotensi per pendaftaran; unique hanya jika aturan jelas | Pemilik sistem / SPMB |
| R-07 | Audit perubahan identitas belum ada | [F] tidak ada tabel riwayat identitas di desain 11 tabel | Perubahan NISN/NIK/nama tidak terlacak; sengketa data | X-01; minimal log; jangan buka edit identitas tanpa audit | Pemilik sistem / Admin |
| R-08 | Akses data kesehatan | [F] FormRequest/policy stub; hanya middleware `peran`; role `GURU`/`BK` tidak aktif di route; data penyakit/alergi sensitif | Kebocoran data pribadi anak; akses tidak sah | D-24 role matrix; route/komponen khusus; uji negatif; audit akses | Pemilik sistem / Kepala Sekolah |
| R-09 | Drift mirror legacy | [F] `Edit` lama menulis kolom legacy; tabel baru belum terisi; mirror akan diisi dari MDS | Data baru tertimpa/berbeda; laporan tidak konsisten | D-20/D-25; Tahap 4 write-through atau bekukan field legacy; uji sinkronisasi | Admin Akademik / Pengembang |
| R-10 | Konversi ganda/konkurensi dan kandidat duplikat | [F] belum ada konversi; SPMB sudah punya duplikat NIK/nama; 149 pendaftaran | Siswa ganda; transaksi salah taut; data hilang | Transaksi + `FOR UPDATE`; cek idempoten; hentikan pada kandidat; no auto-merge; audit | Pengembang / Petugas SPMB |
| R-11 | Alter tipe dan FK RESTRICT mengganggu alur existing | [F] tipe mismatch; DDL auto-commit; `ms_pengguna_id` semua `'7'`; 21 kelas; belum ada test suite | Migration gagal sebagian; hapus kelas/siswa error; data rusak | Backup; salinan DB; urutan DDL; maintenance window; UAT delete/promote; rollback per langkah | Pengembang / DBA |
| R-12 | Soft delete + unique penempatan | [F] 0 soft-deleted penempatan saat ini; masa depan bisa ada | Insert penempatan gagal setelah soft delete | D-04 restore-first + lock; UAT; generated column ditunda | Pengembang |
| R-13 | Keputusan ON DELETE bantuan | [F] 1 baris bantuan; D-16 belum diputuskan | Riwayat bantuan hilang atau hapus permanen tertahan | Putuskan D-16 sebelum Tahap 2; rekomendasi RESTRICT | Pemilik sistem / Keuangan |
| R-14 | Prioritas kontak dan panjang telepon | [F] 141 ayah, 141 ibu, 1 wali; tidak ada >20 karakter saat ini; `ms_siswa.telepon` 20 vs SPMB 25 | Kontak utama salah; nomor terpotong di masa depan | D-19; X-02; normalisasi; uji data nyata | Kepala Sekolah / SPMB |
| R-15 | Regresi konsolidasi komponen | [F] Change/Promote identik secara logika; view berbeda; dua halaman memuat alias berbeda | Modal/event/route rusak; dua logika riwayat | D-23; uji event/modal; pensiunkan komponen lama setelah UAT; jangan hapus dulu | Pengembang |
| R-16 | Aturan pindah jenjang tahun sama | D-03 vs X-05; belum ada aturan bisnis | Unique menolak atau double-count; laporan salah | Putuskan X-05 sebelum integrasi riwayat Tahap 4; dokumentasikan di UAT | Kepala Sekolah / Admin Akademik |
| R-17 | Status backfill dan filter laporan | [F] 482 akan menjadi `AKTIF`; consumer lama belum mengenal status | Siswa lulus/nonaktif masih muncul di daftar lama | Default `AKTIF`; filter bertahap; laporan historis tetap; uji laporan | Admin Akademik / Pengembang |
| R-18 | `ms_transaksi_edupay` signed vs unsigned | [F] `bigint` signed vs `bigint unsigned`; FK legacy ditunda | FK gagal atau butuh alter Keuangan | Jangan ubah sekarang; utang teknis; proyek Keuangan terpisah | Pengembang / Keuangan |
| R-19 | Audit riwayat dapat dihapus/diedit | Desain memakai SoftDeletes pada riwayat | Audit tidak dapat dipercaya | X-04 append-only; koreksi via baris kompensasi; batasi UI | Pengembang / Pemilik sistem |
| R-20 | Kualitas data master free-text | D-26 menunda kamus; data SPMB belum bersih | Laporan kelompok tidak konsisten | Validasi allowlist aplikasi; normalisasi; evaluasi kamus setelah data bersih | Admin data / Pengembang |
| R-21 | Versi MySQL produksi belum diketahui | Lokal 8.4.3; produksi [A] | DDL/generated column tidak sesuai rencana | Verifikasi versi produksi sebelum Stage 1/6; generated column ditunda | DBA / Pengembang |

---

## 9. Daftar Persetujuan Bisnis

### 9.1 Yang benar-benar membutuhkan persetujuan

Tabel ini hanya memuat keputusan yang membutuhkan pemilik bisnis/data. Keputusan teknis lain (`RECOMMENDED`) cukup melalui UAT dan persetujuan teknis, bukan persetujuan bisnis.

| No | ID | Pertanyaan keputusan | Rekomendasi | Pemilik keputusan | Tahap terblokir | Jika tidak diputuskan |
| ---: | --- | --- | --- | --- | --- | --- |
| 1 | D-06 | Apakah konversi SPMB dilakukan bersamaan dengan penempatan (tanpa `CALON` di MDS), atau siswa diterima boleh masuk MDS sebelum ditempatkan? | Konversi bersamaan penempatan; MDS lima status tanpa `CALON` | Pemilik sistem, Kepala Sekolah, Admin Akademik | Tahap 1 untuk enum `status_siswa`; Tahap 4/5 untuk alur | Enum dibuat dengan `CALON` lalu berisiko migration tambahan; alur tanpa penempatan tidak terdefinisi |
| 2 | D-09 | Apakah seluruh 482 siswa dengan JK default diubah menjadi `NULL` dan datanya diverifikasi ulang? Dari mana provenance batch 2026-12-11/12? | Set `NULL`; verifikasi sumber resmi; jangan inferensi nama | Pemilik data, Kepala Sekolah | Tahap 3 | Data JK tetap salah; laporan gender tidak dapat dipercaya; migrasi enum tidak aman |
| 3 | D-11 | Bagaimana penanganan NIK dummy/duplikat dan kapan unique NIK boleh dipasang? | Dummy -> NULL; duplikat direview manual; unique ditunda sampai data bersih | Pemilik data, Admin, Keuangan | Tahap 5 konversi; Tahap 6 unique | Unique NIK gagal atau data salah dibersihkan; duplikasi siswa |
| 4 | D-16 | Apakah riwayat bantuan adalah dokumen audit yang tidak boleh ikut terhapus? | `RESTRICT` | Pemilik sistem, Keuangan | Tahap 2 (FK tabel bantuan) | FK bantuan harus dipilih default; risiko kehilangan audit atau hapus tertahan |
| 5 | D-18 | Apakah satu siswa boleh memiliki lebih dari satu pendaftaran SPMB lintas periode? Apakah 17 pendaftaran `diterima` soft-deleted adalah data nyata/uji? | Jangan unique global; index dan idempotensi per pendaftaran; investigasi dulu | Pemilik sistem, Petugas SPMB | Sebelum unique (tidak memblokir index Tahap 1) | Jangan pasang unique; risiko tautan ganda tetap ada |
| 6 | D-19 | Prioritas kontak utama: ibu -> ayah -> wali, atau admin memilih? Apakah `ms_siswa.telepon` boleh dilebarkan? | Default ibu -> ayah -> wali + pilihan admin; lebar minimal 25 dan normalisasi | Kepala Sekolah, Admin, SPMB | Tahap 4 untuk aturan; pelebaran kolom teknis Tahap 1 | Mirror telepon salah prioritas atau terpotong |
| 7 | D-20 | Apakah setelah konversi SPMB dibekukan sebagai arsip dan MDS menjadi satu-satunya sumber perubahan? | Ya; SPMB arsip, tidak ada sinkronisasi dua arah | Pemilik sistem, SPMB, Admin | Tahap 4/5 sebelum konversi go-live | Konflik data; perubahan di PPDB tidak tercermin di MDS |
| 8 | D-24 | Siapa yang boleh melihat dan mengubah data kesehatan (penyakit, alergi, berkebutuhan khusus, pemeriksaan fisik)? Apakah `ORANG_TUA` boleh melihat data anak? | `SUPERADMIN`/`ADMIN` untuk pengelolaan; `KEUANGAN`/`PETUGAS_SPMB` tidak; peran lain butuh persetujuan; gunakan middleware `peran` | Pemilik sistem, Kepala Sekolah | Tahap 4 sebelum integrasi/tampilan data kesehatan | Data sensitif terekspos atau alur petugas terhambat |
| 9 | X-01 | Apakah audit perubahan identitas (nama/NISN/NIK/no_kk) ditambahkan sebagai tabel ke-12? | Ya, `ms_riwayat_identitas_siswa` atau log audit minimal | Pemilik sistem, Admin | Tahap 2/4 | Perubahan identitas tidak dapat diaudit |
| 10 | X-05 | Untuk pindah jenjang dalam tahun ajar yang sama: update penempatan in-place atau buat penempatan baru? | Update in-place dengan riwayat `PINDAH_JENJANG`; tahun berbeda membuat penempatan baru | Kepala Sekolah, Admin Akademik | Tahap 4 sebelum integrasi riwayat | Unique penempatan bentrok atau laporan double-count |
| 11 | Turunan D-06/D-24 | Siapa yang berwenang menetapkan `LULUS`, `PINDAH`, `KELUAR`, `NONAKTIF`, dan membatalkan/mengoreksi status? | Tetapkan role matrix terpisah; jangan mengandalkan FormRequest/policy stub | Pemilik sistem, Kepala Sekolah | Tahap 4 | Perubahan status tidak terkontrol; audit tidak jelas |

### 9.2 Yang tidak membutuhkan persetujuan bisnis (cukup keputusan teknis + UAT)

- D-01 identitas tunggal, D-02 kerangka 11 tabel inti, D-03 aturan satu penempatan per tahun, D-04 restore-first, D-05 perilaku FK selain bantuan, D-07 enum JK kanonik, D-08 nullable JK, D-10 normalisasi NISN, D-12 lokasi `nama_panggilan`, D-13 lokasi flag asuh, D-14 status bantuan NULL, D-15 pemeriksaan awal, D-17 kolom audit konversi, D-21 larangan auto-merge, D-22 penundaan FK legacy, D-23 konsolidasi komponen, D-25 mirror legacy, D-26 penundaan kamus.
- X-02 (pelebaran/normalisasi telepon), X-03 (normalisasi `no_kk` dummy), X-04 (riwayat append-only) adalah keputusan teknis, tetapi dampaknya perlu dikomunikasikan ke pemilik data.

### 9.3 Ringkasan untuk pemilik sistem

Jika hanya ada waktu untuk memutuskan lima hal, putuskan berurutan:

1. **D-06**: apakah `CALON` dihapus dari MDS dan konversi selalu bersama penempatan. Ini memengaruhi enum Tahap 1 dan seluruh alur penerimaan.
2. **D-09**: apakah 482 siswa dengan JK default diubah menjadi `NULL` dan dari mana data diverifikasi. Ini memengaruhi Tahap 3 dan kepercayaan data.
3. **D-11/D-18**: kebijakan NIK dan unique tautan PPDB. Keduanya tidak boleh dipaksakan sebelum data bersih; konfirmasi aturan bisnis diperlukan.
4. **D-24**: role matrix data kesehatan. Ini risiko privasi dan harus selesai sebelum integrasi Tahap 4.
5. **D-20**: pembekuan SPMB setelah konversi dan MDS sebagai sumber kebenaran. Ini menentukan apakah konversi boleh go-live.

---

## 10. Rekomendasi Tahapan Implementasi

### 10.1 Prinsip umum

- Tidak ada implementasi pada review ini. Tahapan di bawah adalah urutan yang direkomendasikan setelah persetujuan.
- Setiap tahap harus memiliki backup, rencana rollback, checklist UAT, dan query verifikasi. Database existing adalah sumber kebenaran; jangan gunakan `migrate:fresh`, `migrate:refresh`, `migrate:reset`, atau seeder.
- Jangan menggabungkan DDL besar dan perubahan kode besar dalam satu langkah tanpa UAT. MySQL DDL auto-commit; pecah migration per langkah kecil.
- Jangan menambah FK legacy/keuangan/Gtk pada tahap MDS awal.

### 10.2 Tahap 0 - Konsolidasi keputusan dan baseline

1. Putuskan D-06 sebelum membuat kolom `status_siswa` (enum). Jika belum diputuskan, tunda kolom status atau buat enum sementara dengan persetujuan; jangan mengunci enum tanpa keputusan.
2. Selesaikan investigasi D-18 (multi-periode/soft-deleted PPDB) dan verifikasi data R-01/R-02/R-03.
3. Backup penuh database, catat baseline jumlah baris dan checksum ringkas; siapkan salinan database untuk uji.
4. Verifikasi versi MySQL produksi dan dukungan DDL yang direncanakan.
5. Tetapkan role matrix kesehatan/status (D-24) dan pemilik data untuk 482 siswa (D-09).

**Gate keluar:** D-06, D-09, D-16, D-18, D-19, D-20, D-24, X-01, X-05 memiliki keputusan atau status ditunda yang eksplisit; backup tersedia.

### 10.3 Tahap 1 - Hardening aditif tabel existing

1. **`ms_siswa`:**
   - Tambah `nik`, `no_kk`, `nama_panggilan`, `status_siswa`, `status_berlaku_sejak` sesuai keputusan D-06/D-12.
   - Perlebar `nama_siswa` ke `varchar(150)`; perlebar `telepon` ke `varchar(25)` atau `30` (X-02).
   - Tambah index `status_siswa`, `nik`, `(nama_siswa, tanggal_lahir)`.
   - **Jangan** ubah enum JK dulu; itu Tahap 3. **Jangan** pasang unique NIK.
   - Isi `status_siswa` default `'AKTIF'`; `status_berlaku_sejak` dapat diisi pada Tahap 3.
2. **`ms_penempatan_siswa`:**
   - Pra-cek orphan, `MAX()` nilai, distribusi `ms_pengguna_id`, duplikat, dan soft-deleted.
   - Alter `ms_kelas_id`, `ms_tahun_ajar_id`, `ms_jenjang_id` menjadi `int unsigned`; alter `ms_pengguna_id` menjadi `bigint unsigned NULL` dan backfill `'7'` -> `7` (nilai gagal -> NULL + log).
   - Tambah unique `(ms_siswa_id, ms_tahun_ajar_id)` setelah restore-first siap; tambah index FK.
   - Tambah FK ke `ms_siswa`, `ms_kelas`, `ms_jenjang`, `ms_tahun_ajar` (RESTRICT) dan `ms_pengguna` (SET NULL).
   - Pastikan kode Create/Import/Promote/Change menangani restore-first dan error unique; jika belum siap, tunda unique atau deploy kode dalam maintenance window yang sama.
3. **`ppdb_pendaftaran`:**
   - Tambah `converted_at`, `converted_by`; tambah index `ms_siswa_id` dan `converted_by`.
   - FK opsional ke `ms_pengguna` dan `ms_siswa` setelah UAT; **jangan** unique `ms_siswa_id`.
4. **UAT Tahap 1:** Create/Edit/Import/Delete/BulkDelete siswa; Promote/Change; delete kelas/jenjang/tahun ajar; restore siswa/penempatan; pastikan tidak ada regresi Keuangan/Gtk. Rollback per langkah.

### 10.4 Tahap 2 - Pembuatan tabel profil dan riwayat

1. Buat `ms_biodata_siswa`, `ms_alamat_siswa`, `ms_keluarga_siswa`, `ms_kesehatan_siswa`, `ms_pemeriksaan_kesehatan_siswa`, `ms_pendidikan_siswa`, `ms_bantuan_siswa`, `ms_riwayat_penempatan_siswa`, `ms_riwayat_status_siswa` sesuai desain dan keputusan D-05/D-16/X-04.
2. Tambah `ms_riwayat_identitas_siswa` hanya jika X-01 disetujui.
3. Terapkan FK: profil CASCADE; pemeriksaan/pendidikan/bantuan/penempatan/riwayat RESTRICT; petugas SET NULL; master audit SET NULL.
4. Riwayat append-only; jika `deleted_at` tetap ada, batasi UI dan dokumentasikan sebagai koreksi darurat.
5. Tabel kosong belum memengaruhi modul existing; siapkan view/query verifikasi integritas.

**Gate keluar:** D-16 dan X-01 sudah diputuskan; DDL tabel berhasil di salinan; query integritas berjalan.

### 10.5 Tahap 3 - Normalisasi JK, status, dan data awal

1. **Jenis kelamin:** perluas enum -> update nilai `'Laki - Laki'` -> `'Perempuan'`/`'Laki-Laki'` -> set 482 siswa ke `NULL` sesuai D-09 -> persempit enum ke `('Laki-Laki','Perempuan') NULL DEFAULT NULL` (D-07/D-08). Pastikan form/laporan null-safe sebelum shrink.
2. **Status:** backfill 482 siswa `status_siswa='AKTIF'`, `status_berlaku_sejak = DATE(COALESCE(created_at, CURRENT_DATE))`; insert riwayat status awal (`status_sebelum=NULL`, `status_sesudah='AKTIF'`, alasan `Backfill data awal`, petugas sistem bila tersedia).
3. **Data lain:** tidak ada NISN/NIK/no_kk di `ms_siswa` yang perlu dibackfill saat ini [F]; jangan membuat nilai dummy.
4. Verifikasi jumlah baris, distribusi status, JK, dan riwayat; backup sebelum shrink enum.

### 10.6 Tahap 4 - Integrasi aplikasi dan kompatibilitas

1. **Create/Edit/Import/Delete:** tulis ke tabel MDS, mirror legacy, riwayat status/penempatan, dan guard transaksi; dedup NIK/NISN/nama+TTL; JK nullable; telepon normalisasi; `nama_panggilan`/`no_kk`/`nik`.
2. **Penempatan:** konsolidasi komponen (`D-23`) sebelum menambah logika riwayat; terapkan restore-first, validasi kelas-jenjang-tahun, riwayat `PINDAH_KELAS`/`KENAIKAN_KELAS`; tangani X-05.
3. **Mirror:** read precedence dan write-through; ubah Edit lama atau bekukan field legacy; uji drift.
4. **Status:** filter daftar aktif/laporan secara bertahap; transisi status sesuai role matrix; jangan menghapus data historis.
5. **Kesehatan:** route/komponen khusus dengan middleware `peran`; uji negatif untuk `KEUANGAN`/`PETUGAS_SPMB`; jangan tampilkan di daftar/ekspor umum.
6. **Kontak:** prioritas D-19, satu `is_kontak_utama`, mirror telepon; uji nomor panjang.
7. **Audit identitas:** X-01 jika disetujui; jangan buka edit identitas tanpa audit.
8. **UAT Tahap 4:** semua alur Akademik, Keuangan, Gtk, PPDB yang bersinggungan; laporan dengan `NULL` JK, siswa lulus/nonaktif, arsip; performa listing.

### 10.7 Tahap 5 - Implementasi konversi SPMB

1. Hanya `status='diterima'` dan `deleted_at IS NULL`; lock baris `ppdb_pendaftaran` `FOR UPDATE`.
2. Idempotensi: jika `ms_siswa_id` terisi, kembalikan ID existing; jangan insert baru.
3. Tentukan penempatan (kelas, tahun ajar, jenjang) pada saat konversi sesuai D-06; jika belum tersedia, jangan konversi atau ikuti keputusan `CALON` yang disetujui.
4. Normalisasi NISN/NIK/no_kk; dummy -> NULL; NIK != no_kk; validasi format; nilai mentah tetap di SPMB.
5. Pra-cek duplikat NIK/NISN/nama+TTL; jika kandidat ditemukan, hentikan pendaftaran tersebut dan minta keputusan admin; tanpa auto-merge.
6. Mapping lengkap ke 11 tabel; buat baris hanya jika data relevan; `ms_bantuan_siswa.status_bantuan=NULL`; `ms_pemeriksaan_kesehatan_siswa.tanggal_pemeriksaan=NULL`; `ukuran_baju`/nomor dummy -> NULL.
7. Isi mirror legacy, riwayat status/penempatan, `ms_siswa_id`, `converted_at`, `converted_by` dalam transaksi yang sama.
8. Uji pilot pada salinan data; rekonsiliasi jumlah `ms_siswa`, penempatan, riwayat, dan `ppdb_pendaftaran` yang tertaut; siapkan laporan kegagalan per pendaftaran.

**Gate keluar:** D-06, D-10, D-11, D-18, D-20, D-21, D-24 selesai; tidak ada konversi massal sebelum pilot dan UAT.

### 10.8 Tahap 6 - Pembersihan data dan constraint lanjutan

1. Bersihkan NIK/no_kk/NISN yang dummy atau duplikat; selesaikan review manual; dokumentasikan keputusan.
2. Tambahkan unique NIK hanya jika D-11 disetujui dan data bersih; jika belum, tetap index biasa.
3. Tambahkan unique `ppdb_pendaftaran.ms_siswa_id` hanya jika D-18 disetujui dengan lingkup yang jelas; jika tidak, tetap index + idempotensi per pendaftaran.
4. Evaluasi generated column/restore-first berdasarkan hasil UAT dan versi MySQL produksi.
5. Evaluasi FK legacy/Keuangan/Gtk sebagai proyek terpisah setelah UAT; termasuk `ms_transaksi_edupay` signed vs unsigned.
6. Jangan drop kolom legacy, jangan rename tabel, jangan hapus data historis.

### 10.9 Verifikasi dan rollback

- Setiap tahap: backup penuh, salinan uji, baseline count/checksum, migration kecil, verifikasi query, UAT, dan rencana rollback per langkah.
- Verifikasi minimal:
  - jumlah siswa, penempatan, riwayat, dan `ppdb_pendaftaran` yang tertaut;
  - 0 orphan FK baru; 0 duplikat penempatan aktif; 0 siswa tanpa penempatan pada status `AKTIF` (sesuai D-06);
  - distribusi JK setelah normalisasi; tidak ada string kosong pada `ukuran_baju`/telepon;
  - NISN/NIK dummy tidak masuk MDS; unique conflict tertangani;
  - alur hapus/restore/promote/change lulus;
  - laporan Keuangan/Gtk tetap membaca data historis;
  - akses kesehatan ditolak untuk peran yang tidak berwenang.
- Jika ada kegagalan di tengah DDL MySQL, hentikan, pulihkan dari backup/salinan, dan jangan melanjutkan tahap berikutnya.

---

*Dokumen ini adalah hasil review arsitektur dan rekomendasi keputusan. Tidak ada kode aplikasi, migration, perubahan database, perubahan data, penghapusan kolom, refactor, atau implementasi konversi SPMB yang dilakukan. Implementasi hanya boleh dimulai setelah keputusan bisnis yang tercantum di Bagian 9 disetujui dan tahapan di Bagian 10 direncanakan secara terpisah.*
