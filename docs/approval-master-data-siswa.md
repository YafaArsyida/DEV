# Approval dan Kesiapan Implementasi Master Data Siswa

Dokumen ini adalah keluaran **STAGE 4 - Approval & Implementation Readiness** untuk proyek Master Data Siswa (MDS) TemanSekolah. Dokumen ini tidak mengubah kode, migration, database, konfigurasi, atau data. Semua rekomendasi teknis berasal dari `docs/audit-master-data-siswa.md`, `docs/desain-master-data-siswa.md`, dan `docs/architecture-decision-master-data-siswa.md`.

- Tanggal: 21 Desember 2026
- Status dokumen: menunggu persetujuan pemilik sistem
- Sumber keputusan: `docs/architecture-decision-master-data-siswa.md` Bagian 2, 3, 9, dan 10
- Status implementasi: belum ada migration, perubahan kode, atau perubahan data
- Status persetujuan: belum ada keputusan bisnis yang diberikan; seluruh keputusan di Bagian 1 berstatus `MENUNGGU PERSETUJUAN`

## 1. Daftar Keputusan yang Membutuhkan Persetujuan

Sebanyak 18 keputusan berstatus `RECOMMENDED` dan cukup disetujui secara teknis melalui UAT. Sebanyak 26 keputusan memiliki status `NEEDS APPROVAL` atau `NEEDS INVESTIGATION`; keputusan yang membutuhkan pemilik bisnis/data dirangkum di bawah ini. Rincian lengkap 26 keputusan ada di ADR.

### 1.1 Ringkasan keputusan

| ID | Keputusan yang diminta | Rekomendasi teknis | Pihak berwenang | Status |
| --- | --- | --- | --- | --- |
| D-06 | Apakah `CALON` dihapus dari MDS dan konversi SPMB selalu bersamaan dengan penempatan? | MDS memakai `AKTIF`, `LULUS`, `PINDAH`, `KELUAR`, `NONAKTIF`; `CALON` tetap di SPMB; konversi + penempatan satu transaksi | Pemilik sistem, Kepala Sekolah, Admin Akademik | `MENUNGGU PERSETUJUAN` |
| D-09 | Apakah 482 siswa dengan JK default diubah menjadi `NULL` dan dari mana data diverifikasi? | Set `NULL` setelah persetujuan; verifikasi provenance; jangan inferensi dari nama | Pemilik data, Kepala Sekolah | `MENUNGGU PERSETUJUAN` |
| D-11 | Bagaimana penanganan NIK dummy/duplikat dan kapan unique NIK boleh dipasang? | Tambah `nik` nullable + index biasa; dummy/invalid menjadi `NULL`; unique ditunda sampai data bersih | Pemilik data, Admin, Keuangan | `MENUNGGU PERSETUJUAN` |
| D-16 | Apakah riwayat bantuan adalah dokumen audit yang tidak boleh ikut terhapus? | `ms_bantuan_siswa` memakai ON DELETE `RESTRICT` | Pemilik sistem, Keuangan | `MENUNGGU PERSETUJUAN` |
| D-18 | Apakah satu orang boleh memiliki lebih dari satu pendaftaran SPMB lintas periode, dan apakah 17 pendaftaran `diterima` soft-deleted adalah data nyata/uji? | Jangan pasang unique global `ms_siswa_id`; index biasa + idempotensi per pendaftaran; unique ditunda | Pemilik sistem, Petugas SPMB | `MENUNGGU PERSETUJUAN` |
| D-19 | Siapa kontak utama: ibu, ayah, atau wali? Apakah admin boleh memilih dan `telepon` boleh dilebarkan? | Simpan semua telepon keluarga; default ibu -> ayah -> wali; admin dapat memilih; `is_kontak_utama`; `ms_siswa.telepon` minimal `varchar(25)`, disarankan 30; normalisasi format | Kepala Sekolah, Admin, SPMB | `MENUNGGU PERSETUJUAN` |
| D-20 | Apakah setelah konversi SPMB dibekukan dan MDS menjadi satu-satunya sumber perubahan? | MDS sumber kebenaran; SPMB arsip; tanpa sinkronisasi dua arah; mirror legacy satu arah | Pemilik sistem, SPMB, Admin | `MENUNGGU PERSETUJUAN` |
| D-24 | Siapa yang boleh melihat dan mengubah data kesehatan? Apakah `ORANG_TUA` boleh melihat data anak? | `SUPERADMIN`/`ADMIN` untuk pengelolaan; `KEUANGAN`/`PETUGAS_SPMB` tidak; peran lain butuh persetujuan; gunakan middleware `peran` | Pemilik sistem, Kepala Sekolah | `MENUNGGU PERSETUJUAN` |
| X-01 | Apakah audit perubahan identitas (nama/NISN/NIK/no_kk) ditambahkan sebagai tabel ke-12? | Tambahkan `ms_riwayat_identitas_siswa` atau log audit minimal sebelum edit identitas dibuka | Pemilik sistem, Admin | `MENUNGGU PERSETUJUAN` |
| X-05 | Untuk pindah jenjang dalam tahun ajar yang sama: update penempatan in-place atau buat penempatan baru? | Update in-place dengan riwayat `PINDAH_JENJANG`; tahun ajar berbeda membuat penempatan baru | Kepala Sekolah, Admin Akademik | `MENUNGGU PERSETUJUAN` |
| Turunan D-06/D-24 | Siapa yang berwenang menetapkan `LULUS`, `PINDAH`, `KELUAR`, `NONAKTIF`, dan membatalkan/mengoreksi status? | Tetapkan role matrix terpisah; jangan mengandalkan FormRequest/policy stub | Pemilik sistem, Kepala Sekolah | `MENUNGGU PERSETUJUAN` |

### 1.2 Rincian keputusan

#### D-06 - Status siswa (`MENUNGGU PERSETUJUAN`)

- **Kondisi saat ini:** Desain awal memuat enam status termasuk `CALON`. Aplikasi Akademik membaca `ms_penempatan_siswa`; siswa tanpa penempatan tidak tampil di daftar siswa dan tidak dapat memakai alur Keuangan yang membutuhkan `ms_penempatan_siswa_id`. Belum ada kolom `status_siswa` di `ms_siswa`; seluruh 482 siswa belum memiliki status. SPMB sudah menjadi wadah pendaftar `diterima` yang belum dikonversi.
- **Rekomendasi teknis:** MDS memakai lima status: `AKTIF`, `LULUS`, `PINDAH`, `KELUAR`, `NONAKTIF`. `CALON` tidak disimpan di MDS. Pendaftar `diterima` yang belum ditempatkan tetap di `ppdb_pendaftaran`; konversi ke `ms_siswa` dan pembuatan penempatan dilakukan dalam satu transaksi. Backfill 482 siswa menjadi `AKTIF` dengan `status_berlaku_sejak` dari `COALESCE(created_at, CURRENT_DATE)` dan riwayat status awal.
- **Alternatif:** Mempertahankan `CALON` di MDS. Alternatif ini hanya boleh dipilih bila bisnis tetap membutuhkannya, dengan syarat seluruh endpoint/laporan tanpa penempatan dibuat null-safe, alur tanpa penempatan diuji, `CALON` tidak muncul di daftar aktif/Keuangan, dan aturan kapan membuat `CALON` vs `AKTIF` ditetapkan.
- **Konsekuensi tiap alternatif:** Tanpa `CALON`, penerimaan SPMB tidak boleh mengonversi sebelum kelas/tahun ajar siap, sehingga proses penerimaan bergantung pada kesiapan penempatan. Dengan `CALON`, ada dua sumber kebenaran antara SPMB dan MDS serta banyak jalur khusus tanpa penempatan yang harus diuji.
- **Risiko jika tidak ditetapkan:** Enum `status_siswa` tidak dapat dikunci pada Fase 2; pembuatan enum dengan `CALON` berisiko memerlukan migration enum tambahan; alur siswa tanpa penempatan tidak terdefinisi dan berisiko merusak daftar siswa/Keuangan.
- **Pihak berwenang:** Pemilik sistem, Kepala Sekolah, Admin Akademik.
- **Tahap terdampak:** Struktur tabel (enum `status_siswa`), normalisasi data, model/service, konversi SPMB.

#### D-09 - 482 siswa dengan JK default (`MENUNGGU PERSETUJUAN`)

- **Kondisi saat ini:** `ms_siswa` memiliki 482 baris, seluruhnya `jenis_kelamin = 'Laki - Laki'` (nilai default). Tidak ada NISN, NIK, Nomor KK, atau status; field identitas lain selain nama `NULL`. Data dibuat 2026-12-11 (46 baris) dan 2026-12-12 (436 baris). Nama tampak nyata, 0 duplikat nama, dan beberapa nama lazimnya perempuan. Provenance batch belum diketahui.
- **Rekomendasi teknis:** Setelah persetujuan pemilik data, ubah seluruh 482 `jenis_kelamin` menjadi `NULL`, verifikasi provenance dan sumber data resmi, lalu lengkapi dari sumber resmi. Jangan menebak jenis kelamin dari nama.
- **Alternatif:** Membiarkan nilai default `'Laki - Laki'` atau mengubah sebagian berdasarkan asumsi nama. Keduanya tidak direkomendasikan karena menghasilkan data palsu.
- **Konsekuensi tiap alternatif:** Mengubah ke `NULL` membutuhkan verifikasi/re-input data dan memastikan laporan/listing null-safe. Membiarkan default membuat laporan jenis kelamin salah dan migrasi enum tidak aman.
- **Risiko jika tidak ditetapkan:** Data jenis kelamin tetap tidak dapat dipercaya; laporan gender salah; 482 baris dapat dianggap data tervalidasi padahal hanya default.
- **Pihak berwenang:** Pemilik data, Kepala Sekolah.
- **Tahap terdampak:** Normalisasi data (Fase 3).

#### D-11 - NIK unik (`MENUNGGU PERSETUJUAN`)

- **Kondisi saat ini:** `ms_siswa` belum memiliki kolom `nik`. Di `ppdb_calon_siswa` terdapat 145 baris; 10 baris terlibat duplikasi NIK: `1111111111111111` (4), `8888888888888888` (2), `3309142305220001` (2, `ASYRAF RADITYA MAHENDRA PUTRA` dan nama sama dengan spasi ekstra), dan `3309171505960001` (2, `ANIS MARSELA` dan `SELA`; nilai ini juga menjadi `no_kk` untuk keduanya).
- **Rekomendasi teknis:** Tambahkan `ms_siswa.nik` nullable + index biasa; **jangan** pasang unique sekarang. Validasi NIK 16 digit, bukan angka berulang/placeholder, dan tidak sama dengan Nomor KK. Nilai dummy/invalid di MDS menjadi `NULL`; nilai mentah tetap di arsip SPMB. Duplikat direview manual. Unique nullable dapat dipertimbangkan setelah data bersih dan disetujui.
- **Alternatif:** Langsung memasang unique NIK. Alternatif ini akan gagal atau memaksa pembersihan data otomatis yang berisiko salah; tidak direkomendasikan. Alternatif lain adalah tanpa unique selamanya; ini memungkinkan duplikasi lolos tanpa review, sehingga tidak direkomendasikan.
- **Konsekuensi tiap alternatif:** Tanpa unique sementara, duplikasi NIK dapat lolos sampai review manual dan constraint ditambahkan. Dengan unique langsung, data dummy/duplikat membuat migration gagal atau data sah terpaksa diubah tanpa bukti.
- **Risiko jika tidak ditetapkan:** Penanganan NIK pada konversi tidak jelas; unique NIK tidak dapat direncanakan; risiko duplikasi identitas siswa dan konflik deduplikasi.
- **Pihak berwenang:** Pemilik data, Admin, Keuangan.
- **Tahap terdampak:** Struktur tabel (kolom/index NIK), konversi SPMB, pembersihan dan constraint lanjutan.

#### D-16 - `ms_bantuan_siswa` ON DELETE (`MENUNGGU PERSETUJUAN`)

- **Kondisi saat ini:** Tabel `ms_bantuan_siswa` belum dibuat. SPMB memiliki 1 baris bantuan (`penerima_bantuan_sosial='KPS'`, `nomor_bantuan_sosial='0'`); 144 baris kosong. Desain mengusulkan tabel bantuan sebagai bagian dari profil/riwayat siswa.
- **Rekomendasi teknis:** Gunakan ON DELETE `RESTRICT`. Bantuan berpotensi bersifat finansial/audit dan tidak boleh hilang diam-diam saat siswa dihapus permanen. Soft delete tetap menjadi jalur utama.
- **Alternatif:** ON DELETE `CASCADE`, bila pemilik sistem menilai bantuan sebagai bagian profil yang boleh ikut terhapus permanen. Pilihan ini harus dicatat dan diuji.
- **Konsekuensi tiap alternatif:** `RESTRICT` dapat menolak penghapusan permanen siswa yang memiliki data bantuan; alur hapus permanen harus melalui prosedur terpisah. `CASCADE` menghilangkan riwayat bantuan saat siswa dihapus permanen.
- **Risiko jika tidak ditetapkan:** FK bantuan dipilih default tanpa dasar; risiko kehilangan audit bantuan atau alur hapus tertahan tanpa prosedur.
- **Pihak berwenang:** Pemilik sistem, Keuangan.
- **Tahap terdampak:** Struktur tabel/relasi (Fase 2).

#### D-18 - Unique `ppdb_pendaftaran.ms_siswa_id` (`MENUNGGU PERSETUJUAN`)

- **Kondisi saat ini:** `ppdb_pendaftaran` memiliki `ms_siswa_id` nullable tanpa index/FK dan tanpa unique; 0 baris terisi. Terdapat 149 pendaftaran, 27 soft-deleted (17 di antaranya `diterima`), dan pendaftaran lintas periode dimungkinkan oleh kode. Rincian investigasi ada di Bagian 2.
- **Rekomendasi teknis:** Jangan pasang unique global sekarang. Tambahkan index biasa dan terapkan idempotensi per `ppdb_pendaftaran_id` dengan lock baris dan cek `ms_siswa_id IS NULL`. Unique hanya dipertimbangkan setelah aturan satu siswa per periode dan perlakuan soft-delete disetujui.
- **Alternatif:** Unique global pada `ms_siswa_id`; berisiko memblokir satu siswa yang memiliki pendaftaran sah lintas jenjang/periode atau pendaftaran lama yang soft-deleted. Alternatif unique per `(ms_siswa_id, ppdb_periode_id)` membutuhkan kebijakan soft-delete dan pembersihan data terlebih dahulu.
- **Konsekuensi tiap alternatif:** Tanpa unique, tautan ganda secara teknis masih mungkin dan harus dicegah di aplikasi + audit. Unique global menjamin satu siswa satu pendaftaran tetapi dapat menolak data sah dan menyulitkan pendaftaran ulang. Unique per periode memungkinkan riwayat lintas periode tetapi tidak boleh dipasang selama baris soft-deleted belum ditangani.
- **Risiko jika tidak ditetapkan:** Tautan siswa ke lebih dari satu pendaftaran tidak memiliki aturan yang disepakati; unique tidak boleh dipasang; risiko data ganda atau konversi ulang.
- **Pihak berwenang:** Pemilik sistem, Petugas SPMB.
- **Tahap terdampak:** Index `ms_siswa_id` (Fase 2) tidak terblokir; unique (perubahan terpisah pasca-go-live) dan konversi SPMB (Fase 7).

#### D-19 - Kontak utama telepon (`MENUNGGU PERSETUJUAN`)

- **Kondisi saat ini:** Data live memiliki 141 telepon ayah, 141 telepon ibu, dan 1 telepon wali; semua nama ayah/ibu terisi; tidak ada nilai lebih dari 20 karakter. `ms_siswa.telepon` bertipe `varchar(20)`, sedangkan `ppdb_orangtua.telepon` bertipe `varchar(25)`. Tabel keluarga MDS belum dibuat.
- **Rekomendasi teknis:** Simpan semua telepon keluarga di `ms_keluarga_siswa`; tandai satu baris `is_kontak_utama=1`. Urutan default `telepon_ibu` -> `telepon_ayah` -> `telepon_wali`, tetapi admin dapat memilih kontak utama saat konversi. Mirror `ms_siswa.telepon` diisi dari kontak utama. Perlebar `ms_siswa.telepon` menjadi minimal `varchar(25)` (disarankan `varchar(30)` untuk ruang normalisasi) dan normalisasi spasi/tanda hubung/format `+62`.
- **Alternatif:** Memakai prioritas tetap tanpa pilihan admin (lebih sederhana tetapi bisa salah untuk keluarga tertentu). Alternatif lain menunda pelebaran kolom; berisiko nomor SPMB terpotong meskipun data saat ini belum melebihi 20 karakter.
- **Konsekuensi tiap alternatif:** Prioritas tetap mengurangi langkah saat konversi tetapi mengabaikan kondisi keluarga; pilihan admin lebih fleksibel tetapi membutuhkan UI dan validasi. Tanpa pelebaran, normalisasi nomor dapat menghasilkan nilai terpotong.
- **Risiko jika tidak ditetapkan:** Mirror telepon dapat memakai kontak yang salah prioritas atau nomor terpotong; aturan konversi kontak tidak konsisten.
- **Pihak berwenang:** Kepala Sekolah, Admin, SPMB.
- **Tahap terdampak:** Struktur tabel/kolom telepon, integrasi biodata/kontak, konversi SPMB.

#### D-20 - Sumber kebenaran setelah konversi (`MENUNGGU PERSETUJUAN`)

- **Kondisi saat ini:** Belum ada konversi SPMB ke siswa. Data SPMB masih dapat diedit pada status tertentu (misalnya `diterima`/`pengecekan`), dan belum ada mekanisme pembekuan atau sinkronisasi dua arah. Kolom legacy `ms_siswa` masih ditulis oleh form lama.
- **Rekomendasi teknis:** Setelah konversi berhasil, MDS adalah sumber kebenaran; SPMB adalah arsip. Perubahan biodata siswa dilakukan di MDS; tidak ada sinkronisasi dua arah. Mirror legacy (`alamat`, `nama_ayah`, `nama_ibu`, `telepon`) ditulis satu arah dari MDS ke `ms_siswa`.
- **Alternatif:** Membiarkan SPMB tetap dapat diedit dan melakukan sinkronisasi dua arah. Alternatif ini membutuhkan aturan konflik, audit, dan pengujian jauh lebih besar; tidak direkomendasikan.
- **Konsekuensi tiap alternatif:** Pembekuan SPMB mencegah konflik tetapi mengubah kebiasaan petugas yang masih memperbaiki data di PPDB. Sinkronisasi dua arah memungkinkan perubahan dari dua tempat tetapi berisiko saling menimpa dan menghasilkan data tidak konsisten.
- **Risiko jika tidak ditetapkan:** Data siswa dan SPMB dapat menyimpang; perubahan setelah konversi tidak tercermin di MDS; konversi tidak boleh go-live dengan aman.
- **Pihak berwenang:** Pemilik sistem, SPMB, Admin.
- **Tahap terdampak:** Integrasi aplikasi, konversi SPMB, kompatibilitas legacy.

#### D-24 - Akses data kesehatan (`MENUNGGU PERSETUJUAN`)

- **Kondisi saat ini:** Tabel kesehatan MDS belum dibuat. Data sensitif di SPMB mencakup penyakit (66 baris), alergi (75 baris), berkebutuhan khusus (145 baris, seluruhnya `Tidak`), dan data fisik (114 baris). Repo tidak memiliki enforcement policy/Gate yang aktif: 146 FormRequest adalah stub, 7 policy adalah stub, `AuthServiceProvider::$policies` kosong. Otorisasi aktif hanya middleware `peran` dengan role `SUPERADMIN`, `ADMIN`, `KEUANGAN`, `PETUGAS_SPMB`, `ORANG_TUA`.
- **Rekomendasi teknis:** Data kesehatan tidak ditampilkan di daftar siswa umum, ekspor default, atau halaman Keuangan/SPMB. Akses hanya melalui route/komponen khusus dengan middleware `peran` atau role check eksplisit di Livewire. Role teknis yang diusulkan: `SUPERADMIN` dan `ADMIN` untuk pengelolaan; `KEUANGAN` dan `PETUGAS_SPMB` tidak boleh melihat; `ORANG_TUA` hanya jika route dan kepemilikan anak dibangun (saat ini route orang tua hanya PPDB); `GURU`, `BK`, `KEPALA_SEKOLAH`, `TATA_USAHA` tidak aktif di route dan tidak boleh diasumsikan memiliki akses.
- **Alternatif:** Membuka data kesehatan di halaman siswa umum/ekspor untuk peran admin dan keuangan. Alternatif ini tidak aman dan tidak direkomendasikan. Alternatif lain melibatkan `GURU`/`BK`/`KEPALA_SEKOLAH`, tetapi membutuhkan route dan role matrix baru yang eksplisit.
- **Konsekuensi tiap alternatif:** Pembatasan ketat mencegah kebocoran data sensitif tetapi dapat mengubah alur kerja petugas yang terbiasa melihat semuanya. Akses terbuka berisiko privasi dan kepatuhan.
- **Risiko jika tidak ditetapkan:** Data penyakit/alergi/berkebutuhan khusus dapat terekspos ke peran yang tidak berhak; atau akses petugas yang sah terhambat tanpa aturan.
- **Pihak berwenang:** Pemilik sistem, Kepala Sekolah.
- **Tahap terdampak:** Integrasi aplikasi (Fase 4-5) sebelum tampilan data kesehatan dan sebelum konversi go-live.

#### X-01 - Audit perubahan identitas (`MENUNGGU PERSETUJUAN`)

- **Kondisi saat ini:** Desain 11 tabel belum memiliki tabel riwayat perubahan `nama_siswa`, `nisn`, `nik`, atau `no_kk`. Perubahan identitas belum dapat dilacak. NIK/NISN akan menjadi kunci deduplikasi dan identitas hukum.
- **Rekomendasi teknis:** Tambahkan `ms_riwayat_identitas_siswa` pada Fase 2 atau minimal audit log aplikasi sebelum fitur edit identitas dibuka. Struktur usulan: `ms_riwayat_identitas_siswa_id`, `ms_siswa_id`, `field`, `nilai_lama`, `nilai_baru`, `alasan`, `ms_pengguna_id`, `created_at`.
- **Alternatif:** Tidak menambah tabel dan mengandalkan log aplikasi umum. Alternatif ini hanya memadai jika log tersebut benar-benar mencatat nilai lama/baru, pelaku, dan alasan, serta dapat diaudit.
- **Konsekuensi tiap alternatif:** Menambah tabel berarti satu tabel di luar 11 tabel desain dan menambah scope Fase 2/5. Tanpa audit, perubahan identitas tidak dapat dipertanggungjawabkan dan sengketa data sulit diselesaikan.
- **Risiko jika tidak ditetapkan:** Perubahan nama/NISN/NIK/no_kk tidak dapat diaudit; risiko salah ubah dan sengketa identitas.
- **Pihak berwenang:** Pemilik sistem, Admin.
- **Tahap terdampak:** Struktur tabel dan integrasi aplikasi.

#### X-05 - Pindah jenjang dalam tahun ajar sama (`MENUNGGU PERSETUJUAN`)

- **Kondisi saat ini:** Desain menetapkan satu penempatan per `(ms_siswa_id, ms_tahun_ajar_id)`. Belum ada aturan untuk siswa yang pindah jenjang dalam tahun ajar yang sama. Data penempatan saat ini: 482 baris, 0 duplikat, 0 orphan, 0 soft-deleted.
- **Rekomendasi teknis:** Update penempatan in-place selama tahun ajar sama dan tidak ada pemisahan transaksi, dengan riwayat `PINDAH_JENJANG`; jika tahun ajar berbeda, buat penempatan baru. ID penempatan dipertahankan untuk tahun ajar yang sama agar transaksi tetap tertaut.
- **Alternatif:** Membuat penempatan baru untuk pindah jenjang dalam tahun ajar yang sama. Alternatif ini melanggar unique `(ms_siswa_id, ms_tahun_ajar_id)` kecuali unique dilonggarkan atau ada pengecualian khusus.
- **Konsekuensi tiap alternatif:** Update in-place menjaga ID dan unique tetapi mengubah sejarah jenjang pada baris yang sama sehingga riwayat wajib mencatat perubahan. Penempatan baru memisahkan riwayat secara alami tetapi membutuhkan perubahan constraint dan berisiko double-count laporan/transaksi.
- **Risiko jika tidak ditetapkan:** Terjadi bentrok unique atau laporan penempatan double-count saat siswa pindah jenjang dalam tahun ajar yang sama.
- **Pihak berwenang:** Kepala Sekolah, Admin Akademik.
- **Tahap terdampak:** Integrasi penempatan dan riwayat.

#### Otorisasi perubahan status siswa (`MENUNGGU PERSETUJUAN`)

- **Kondisi saat ini:** Transisi status diusulkan pada D-06, tetapi belum ada role matrix yang menetapkan siapa yang boleh menetapkan `LULUS`, `PINDAH`, `KELUAR`, `NONAKTIF`, serta membatalkan/mengoreksi status. Otorisasi aktif hanya middleware `peran`; FormRequest dan policy adalah stub dan tidak boleh diandalkan.
- **Rekomendasi teknis:** Tetapkan role matrix terpisah untuk setiap transisi dan koreksi status. Implementasikan melalui middleware `peran` dan/atau role check eksplisit di komponen Livewire/controller, dengan pencatatan pelaku dan alasan pada riwayat status. Jangan mengandalkan FormRequest/policy yang ada.
- **Alternatif:** Mengizinkan semua peran aktif (`SUPERADMIN`, `ADMIN`, `KEUANGAN`, `PETUGAS_SPMB`, `ORANG_TUA`) mengubah status. Alternatif ini tidak aman dan tidak direkomendasikan. Alternatif lain membatasi hanya `SUPERADMIN`; lebih aman tetapi dapat menghambat operasional Admin Akademik.
- **Konsekuensi tiap alternatif:** Role matrix yang jelas menambah konfigurasi dan pengujian negatif tetapi membuat perubahan status terkontrol. Tanpa pembatasan, perubahan status dapat dilakukan pihak yang tidak berwenang dan sulit diaudit.
- **Risiko jika tidak ditetapkan:** Perubahan status siswa tidak terkontrol; riwayat status tidak menunjukkan pelaku yang sah; risiko siswa dinonaktifkan/diluluskan tanpa dasar.
- **Pihak berwenang:** Pemilik sistem, Kepala Sekolah.
- **Tahap terdampak:** Integrasi aplikasi (Fase 4-5) dan deployment operasional.

## 2. Investigasi D-18 - `ppdb_pendaftaran.ms_siswa_id`

### 2.1 Pertanyaan investigasi

1. Apakah riwayat pendaftaran lintas periode/jenjang harus dapat ditautkan ke siswa yang sama?
2. Apakah 17 pendaftaran `diterima` yang soft-deleted adalah data uji, data dibersihkan, atau data nyata yang perlu dipertahankan tautannya?
3. Apakah pendaftaran ulang setelah ditolak/dibatalkan harus ditautkan ke siswa yang sama?
4. Apakah aturan bisnis mengizinkan satu siswa memiliki lebih dari satu pendaftaran dalam periode yang sama (misalnya setelah soft delete)?

### 2.2 Bukti skema live

`SHOW CREATE TABLE ppdb_pendaftaran` menunjukkan:

- Primary key: `ppdb_pendaftaran_id`.
- `ms_pengguna_id bigint unsigned NULL` (kolom lama `user_id` pada file migration tidak ada di live).
- `ppdb_periode_id` dan `ppdb_gelombang_id` NOT NULL; `ppdb_jalur_id bigint NULL`.
- `ms_siswa_id bigint unsigned NULL`, **tanpa index, tanpa FK, tanpa unique**.
- Unique hanya pada `nomor_pendaftaran`.
- Index biasa: `(ms_pengguna_id, status)`, `(ppdb_periode_id, status)`, `(ppdb_gelombang_id, status)`.
- Soft delete melalui `deleted_at`; model `PPDBPendaftaran` memakai `SoftDeletes`.
- `ppdb_periode` memiliki `ms_jenjang_id` (bukan `ms_tahun_ajar_id`); satu periode terikat pada satu jenjang.

Catatan: file migration `2026_10_10_232358_create_ppdb_pendaftaran_table.php` tidak sama dengan skema live (misalnya `user_id` dan tidak adanya `ppdb_jalur_id`/`ms_pengguna_id`). Database live adalah sumber kebenaran; migration tidak boleh dianggap mereproduksi skema aktual.

### 2.3 Bukti kode aplikasi

- `app/Http/Livewire/PPDB/Pendaftaran/PilihJalur.php:49-134` membuat pendaftaran dalam transaksi dan mengunci periode.
- `PilihJalur.php:64-76` mencegah pengguna yang sama memiliki pendaftaran pada **periode yang sama** dengan query `PPDBPendaftaran::query()->where('ms_pengguna_id', Auth::id())->where('ppdb_periode_id', ...)->exists()`. Query model memakai SoftDeletes, sehingga pendaftaran soft-deleted tidak dianggap ada; pengguna dapat mendaftar lagi di periode yang sama setelah data lamanya dihapus.
- Pengecekan tersebut hanya per pengguna + periode; tidak ada pengecekan lintas periode/jenjang dan tidak ada pengecekan identitas calon siswa (NIK/NISN/nama+TTL).
- Tidak ada unique database pada `(ms_pengguna_id, ppdb_periode_id)`; pengecekan hanya di aplikasi.
- `app/Services/PPDB/PPDBPendaftaranService.php:39-85` menghapus pendaftaran beserta seluruh formulirnya dengan soft delete dalam satu transaksi.
- `app/Http/Livewire/PPDB/Admin/Verifikasi/Diterima.php:43-92` hanya mengubah `status` menjadi `diterima`; belum ada pembuatan `ms_siswa`, penempatan, atau pengisian `ms_siswa_id`. Konversi SPMB belum ada di kode.
- Model `PPDBPendaftaran` memiliki relasi `ms_siswa()` ke `Siswa` melalui `ms_siswa_id` (belongsTo), serta relasi formulir `hasOne`/`hasMany` ke calon siswa, orang tua, alamat, pendidikan, berkas, dan jawaban.

### 2.4 Bukti data live

- Total `ppdb_pendaftaran`: 149 baris.
  - Aktif (tidak soft-deleted): 122 baris = 117 `diterima`, 3 `pengecekan`, 1 `draft`, 1 `perbaikan`.
  - Soft-deleted: 27 baris = 17 `diterima`, 5 `draft`, 5 `pengecekan`.
- `ms_siswa_id` terisi: 0 dari 149 baris.
- Pendaftaran per pengguna: hanya 3 grup dengan total >1 baris; semuanya sudah soft-deleted.
  - `ms_pengguna_id=69`: 2 pendaftaran pada periode 1 (SD) dan periode 2 (TK), keduanya soft-deleted.
  - `ms_pengguna_id=85`: 3 pendaftaran pada periode 2 (TK), 3 (KB B), dan 4 (KB A), semuanya soft-deleted.
  - `ms_pengguna_id=NULL`: 2 pendaftaran pada periode 1, keduanya soft-deleted (data tanpa pengguna).
- Tidak ada pengguna aktif yang saat ini memiliki lebih dari satu pendaftaran aktif; 122 pendaftaran aktif tersebar dengan aturan aplikasi satu pendaftaran per pengguna per periode.
- 17 pendaftaran `diterima` soft-deleted dimiliki 15 pengguna berbeda; **0** di antaranya memiliki pendaftaran aktif lain. Pola penghapusan terkonsentrasi pada 2026-12-04 15:13-15:23 untuk periode 2-4, sedangkan periode 1 tersebar 2026-11-13 s.d. 2026-11-24. Pola ini konsisten dengan pembersihan data uji, tetapi bukan bukti pasti tanpa konfirmasi pemilik data.
- Di antara pendaftaran aktif, tidak ditemukan duplikasi NIK; ditemukan 17 NISN `0000000000` yang merupakan dummy. Tidak ada aturan identitas unik di level SPMB.
- `ppdb_periode` aktif: 4 periode dengan jenjang berbeda (SD, TK, KB B, KB A). Satu pengguna dapat berpindah periode dan jenjang karena setiap periode terikat jenjang.

### 2.5 Analisis opsi constraint

| Opsi | Kelebihan | Kekurangan | Kesiapan |
| --- | --- | --- | --- |
| Unique global `ms_siswa_id` | Menjamin satu siswa maksimal satu pendaftaran | Memblokir siswa yang mendaftar lagi di jenjang/periode berbeda; baris soft-deleted tetap dihitung; bertentangan dengan kemampuan kode saat ini | Tidak direkomendasikan |
| Unique `(ms_siswa_id, ppdb_periode_id)` | Mengizinkan riwayat lintas periode, satu pendaftaran per periode | Baris soft-deleted pada periode yang sama tetap dapat memblokir; membutuhkan kebijakan soft-delete/pembersihan dan kemungkinan unique parsial/generated column yang versi MySQL produksinya belum diverifikasi | Ditunda sampai keputusan bisnis dan data bersih |
| Index biasa + idempotensi per pendaftaran | Tidak memblokir data sah; konversi idempoten per baris; aman untuk 27 baris soft-deleted | Tidak mencegah tautan ganda secara database; harus dijaga di aplikasi dan audit | Direkomendasikan untuk sekarang |

### 2.6 Kesimpulan investigasi

1. **Rekomendasi teknis tetap:** index biasa pada `ms_siswa_id`, tanpa unique global; idempotensi dilakukan per `ppdb_pendaftaran_id` dengan lock baris dan cek `ms_siswa_id IS NULL` dalam transaksi.
2. **Bukti kode dan data menunjukkan** satu pengguna dapat memiliki pendaftaran lintas periode/jenjang; unique global berisiko memblokir kebutuhan riwayat tersebut. Karena itu unique global tidak boleh dipasang.
3. **D-18 belum dapat ditutup sebagai keputusan bisnis:** pertanyaan mengenai pendaftaran lintas periode dan status 17 pendaftaran `diterima` soft-deleted masih membutuhkan konfirmasi pemilik sistem/SPMB. Pola data mengarah ke pembersihan/uji, tetapi tidak dapat dipastikan dari data saja.
4. **Dampak:** D-18 tidak memblokir penambahan index biasa dan kolom audit konversi; D-18 memblokir pemasangan unique `ms_siswa_id` dan menjadi gate sebelum konversi massal/go-live.

## 3. Matriks Kesiapan

Legenda status:

- `READY`: bahan/desain/data pendukung sudah cukup dan pekerjaan dapat dijadwalkan tanpa keputusan baru.
- `BLOCKED`: tidak boleh dilanjutkan sebelum keputusan atau prasyarat terpenuhi.
- `INVESTIGATION`: masih membutuhkan bukti atau jawaban bisnis sebelum status dapat ditetapkan.
- `DEFERRED`: secara sadar ditunda ke tahap/proyek terpisah.

### 3.1 Matriks per area/komponen terdampak

| Area/komponen | Kondisi saat ini | Status | Dependensi/blocker |
| --- | --- | --- | --- |
| Keputusan bisnis dan role matrix | 11 keputusan belum diputuskan; role aktif hanya 5 peran | `BLOCKED` | D-06, D-09, D-11, D-16, D-18, D-19, D-20, D-24, X-01, X-05, otorisasi status |
| Backup, baseline, dan versi MySQL produksi | Prosedur sudah dirancang; backup dan verifikasi versi produksi belum dijalankan | `READY` untuk persiapan | Wajib sebelum DDL pertama; versi MySQL produksi harus diverifikasi |
| Struktur kolom existing (`ms_siswa`: nik, no_kk, nama_panggilan, status, telepon) | Desain dan tipe data sudah ditetapkan; kolom belum ada | `BLOCKED` | D-06 (status), D-11 (nik), D-19 (lebar telepon); D-12 dapat mengikuti |
| Struktur tabel profil dan riwayat (11 tabel + audit) | Nama tabel, kolom, dan FK sudah dirancang; belum ada DDL | `BLOCKED` | D-16 (FK bantuan), X-01 (tabel ke-12), D-05 teknis |
| Struktur penempatan (`ms_penempatan_siswa`) | 482 baris, 0 duplikat, 0 orphan, 0 soft-deleted; tipe FK live perlu diselaraskan | `READY` dengan prasyarat | Kode restore-first/guard dan UAT harus siap sebelum unique; D-03/D-04 teknis |
| Struktur `ppdb_pendaftaran` (kolom audit + index `ms_siswa_id`) | `ms_siswa_id` 0 terisi; belum ada index/FK/kolom konversi | `READY` untuk index aditif | Unique `ms_siswa_id` tidak termasuk; D-17 teknis |
| Unique `ppdb_pendaftaran.ms_siswa_id` | 0 tautan; 27 soft-deleted; pendaftaran lintas periode dimungkinkan | `INVESTIGATION` | D-18; tetap `DEFERRED` sampai aturan bisnis jelas |
| Normalisasi JK 482 siswa dan enum | Semua 482 memakai default `'Laki - Laki'`; belum ada kolom status | `BLOCKED` | D-09 (ubah ke NULL), D-07/D-08 teknis, laporan null-safe |
| Normalisasi NIK/no_kk/NISN SPMB | 20 NISN dummy, 10 baris NIK duplikat, 4 grup no_kk duplikat, 1 nomor bantuan `'0'` | `BLOCKED` | D-11 dan review manual; butuh UI/keputusan kandidat duplikat |
| Backfill status siswa dan riwayat status awal | 482 siswa belum punya status; riwayat belum ada | `BLOCKED` | D-06; harus setelah enum dan tabel riwayat siap |
| Model dan service MDS | Desain service/guard dan relasi sudah ada; kode belum dibuat | `BLOCKED` | D-06, D-11, D-19, D-20, D-21; D-01/D-03/D-04/D-21 teknis |
| Pengelolaan biodata siswa (Create/Edit/Import/Delete) | Form lama masih menulis kolom legacy; field MDS belum ada | `BLOCKED` | D-11, D-19, D-20, X-01; D-12/D-13/D-14/D-15 teknis |
| Pengelolaan data kesehatan dan akses | Tabel belum ada; data SPMB sensitif; belum ada role matrix | `BLOCKED` | D-24 |
| Penempatan dan riwayat penempatan | Komponen `Kelas` dan `PenempatanSiswa` duplikat; belum ada riwayat | `BLOCKED` | X-05 (bisnis), D-23 (konsolidasi teknis), D-03/D-04 |
| Konversi SPMB | Belum ada kode konversi; 117 pendaftaran aktif `diterima` menunggu | `BLOCKED` | D-06, D-10/D-11, D-18, D-20, D-21, D-24 |
| Kompatibilitas legacy/mirror | 236 file menyentuh Siswa/Penempatan; form edit lama hanya menulis legacy | `BLOCKED` | D-20, D-25; rencana read/write-through harus disetujui |
| Audit identitas | Belum ada mekanisme audit nama/NISN/NIK/no_kk | `BLOCKED` | X-01 |
| Pengujian integrasi dan UAT | Skenario desain/ADR tersedia; UAT lintas modul belum disusun | `READY` untuk penyusunan rencana | UAT baru bisa dijalankan setelah struktur/kode tersedia; perlu data uji dan lingkungan salinan |
| Foreign key legacy/Keuangan/Gtk | Tipe `ms_transaksi_edupay.ms_penempatan_siswa_id` signed vs unsigned; alur legacy kompleks | `DEFERRED` | D-22; proyek terpisah setelah UAT MDS |
| Kamus referensi (agama, pekerjaan, pendidikan, bantuan) | Data SPMB belum bersih; kebutuhan kamus belum mendesak | `DEFERRED` | D-26; evaluasi setelah data bersih |
| Deployment dan rollback | Belum ada checklist go-live khusus MDS | `READY` untuk penyusunan rencana | Gate keputusan, backup, UAT, dan verifikasi produksi harus lulus |

### 3.2 Ringkasan kesiapan per tahap

| Fase | Status | Alasan utama |
| --- | --- | --- |
| 1. Persiapan dan konsolidasi keputusan | `BLOCKED` | 11 keputusan belum diputuskan; backup dan versi MySQL produksi belum diverifikasi |
| 2. Struktur tabel dan relasi | `BLOCKED` | D-06, D-11, D-16, D-19, X-01; DDL tidak boleh dimulai tanpa keputusan ini |
| 3. Normalisasi data lama | `BLOCKED` | D-09, D-06, D-11; perlu schema dan aplikasi null-safe |
| 4. Model dan service MDS | `BLOCKED` | D-06, D-11, D-19, D-20; desain tersedia tetapi kode belum boleh ditulis |
| 5. Pengelolaan biodata dan data sensitif | `BLOCKED` | D-19, D-20, D-24, X-01 |
| 6. Penempatan dan riwayat | `BLOCKED` | X-05; D-23 teknis harus dikonsolidasikan lebih dulu |
| 7. Konversi SPMB | `BLOCKED` | D-06, D-11, D-18, D-20, D-21, D-24; belum ada kode konversi |
| 8. Kompatibilitas legacy | `BLOCKED` | D-20; form edit lama belum diarahkan ke MDS |
| 9. Pengujian, verifikasi, dan deployment | `BLOCKED` | Bergantung seluruh gate fase sebelumnya dan UAT; rencana pengujian dapat disusun sekarang |

## 4. Tahapan Implementasi Bertahap

Tahapan berikut adalah urutan yang direkomendasikan setelah persetujuan. Tidak ada tahap yang boleh dijalankan pada dokumen ini. Setiap tahap wajib memiliki backup, salinan database uji, baseline jumlah baris/checksum, migration kecil, query verifikasi, UAT, dan rencana rollback.

### Fase 1 - Persiapan, keputusan, backup, dan baseline

- Kumpulkan keputusan D-06, D-09, D-11, D-16, D-18, D-19, D-20, D-24, X-01, X-05, dan role matrix status.
- Verifikasi versi MySQL produksi dan dukungan DDL yang direncanakan.
- Backup penuh database; catat baseline jumlah baris, distribusi status, dan checksum ringkas; siapkan salinan database uji.
- Tetapkan pemilik data 482 siswa dan prosedur verifikasi identitas.
- **Gate keluar:** seluruh keputusan yang memblokir Fase 2 sudah `DISETUJUI`/`DITOLAK` dengan catatan, atau ditunda secara eksplisit; backup tersedia.
- **Blocker:** seluruh keputusan bisnis dan verifikasi lingkungan.

### Fase 2 - Struktur tabel dan relasi

- Hardening aditif `ms_siswa`: tambah `nik`, `no_kk`, `nama_panggilan`, `status_siswa`, `status_berlaku_sejak`; perlebar `nama_siswa` ke `varchar(150)` dan `telepon` sesuai D-19/X-02; tambah index yang disetujui. Jangan ubah enum JK dan jangan pasang unique NIK pada fase ini.
- Selaraskan `ms_penempatan_siswa`: tipe FK `int unsigned`, `ms_pengguna_id` menjadi `bigint unsigned NULL`, tambah unique `(ms_siswa_id, ms_tahun_ajar_id)` setelah restore-first siap, dan FK sesuai D-05.
- Buat tabel profil/riwayat sesuai desain: `ms_biodata_siswa`, `ms_alamat_siswa`, `ms_keluarga_siswa`, `ms_kesehatan_siswa`, `ms_pemeriksaan_kesehatan_siswa`, `ms_pendidikan_siswa`, `ms_bantuan_siswa`, `ms_riwayat_penempatan_siswa`, `ms_riwayat_status_siswa`; tambahkan `ms_riwayat_identitas_siswa` hanya jika X-01 disetujui.
- Terapkan FK D-05: profil CASCADE; riwayat/pemeriksaan/pendidikan/penempatan RESTRICT; bantuan sesuai D-16; petugas SET NULL; tautan PPDB SET NULL; master penempatan RESTRICT.
- Tambah `converted_at`, `converted_by`, index `ms_siswa_id` dan index `converted_by` pada `ppdb_pendaftaran`; jangan pasang unique `ms_siswa_id`.
- Riwayat dibuat append-only sesuai X-04; batasi aksi hapus di UI.
- **Gate keluar:** DDL berhasil di salinan; query integritas berjalan; tidak ada perubahan pada data produksi selain kolom baru default/nullable; seluruh FK baru tervalidasi.
- **Blocker:** D-06, D-11, D-16, D-19, X-01.

### Fase 3 - Normalisasi data lama

- Jenis kelamin: perluas enum, ubah nilai sesuai D-09, set 482 siswa menjadi `NULL` bila disetujui, lalu persempit enum ke `('Laki-Laki','Perempuan') NULL DEFAULT NULL`. Pastikan form/laporan null-safe sebelum shrink.
- Status: isi `status_siswa='AKTIF'` dan `status_berlaku_sejak` dari `COALESCE(created_at, CURRENT_DATE)`; buat riwayat status awal untuk setiap siswa.
- Data lain: jangan mengisi NISN/NIK/no_kk dummy; biarkan `NULL` sampai data resmi tersedia.
- Backup sebelum perubahan enum dan shrink; verifikasi jumlah baris, distribusi status/JK, dan riwayat.
- **Gate keluar:** 482 siswa memiliki status dan riwayat awal; JK tidak lagi berisi default palsu; laporan null-safe lulus UAT.
- **Blocker:** D-06, D-09; aplikasi null-safe siap.

### Fase 4 - Model, service, dan guard MDS

- Buat model Eloquent untuk tabel MDS dengan `$table`, `$primaryKey`, `$fillable`, relasi snake_case, dan SoftDeletes hanya pada tabel yang disepakati.
- Buat service/guard terpusat untuk pembuatan siswa, penempatan, riwayat, validasi transisi status, dan penulisan mirror legacy.
- Implementasikan restore-first + lock + unique conflict handling untuk penempatan; jangan menyebar logika ke banyak Livewire.
- Implementasikan validasi inline sesuai pola repo (`rules()`/`$messages` di Livewire, `$request->validate()` di controller); jangan mengandalkan FormRequest/policy stub.
- Implementasikan deduplikasi NIK/NISN/nama+TTL tanpa auto-merge.
- **Gate keluar:** unit/integration test service lulus pada salinan; guard menolak penempatan ganda; tidak ada perubahan perilaku legacy sebelum Fase 5-8 siap.
- **Blocker:** D-06, D-11, D-19, D-20; Fase 2 selesai.

### Fase 5 - Pengelolaan biodata dan data sensitif

- Integrasikan Create/Edit/Import/Delete siswa ke MDS dan mirror legacy; dukung `nama_panggilan`, `no_kk`, `nik`, JK nullable, telepon ternormalisasi.
- Terapkan D-13 (flag asuh di biodata), D-14 (status bantuan `NULL`), D-15 (pemeriksaan awal tanpa tanggal), X-03 (normalisasi `no_kk` dummy).
- Terapkan D-19: simpan semua kontak keluarga, satu `is_kontak_utama`, mirror telepon dari kontak utama.
- Batasi akses data kesehatan sesuai D-24: route/komponen khusus, middleware `peran`/role check eksplisit, uji negatif untuk `KEUANGAN`/`PETUGAS_SPMB`.
- Buka audit identitas X-01 bila disetujui sebelum fitur edit identitas dibuka.
- **Gate keluar:** UAT form/edit/import/delete lulus; data kesehatan tidak muncul di daftar/ekspor umum; peran yang ditolak mendapat 403/401; tidak ada drift mirror.
- **Blocker:** D-19, D-20, D-24, X-01; Fase 4 selesai.

### Fase 6 - Penempatan dan riwayat

- Konsolidasikan komponen duplikat sesuai D-23: jadikan `akademik.penempatan-siswa.kelas.{change,promote}` kanonik; arahkan `kelas.blade.php` ke komponen yang sama; pensiunkan komponen lama setelah UAT.
- Terapkan D-03/D-04: satu penempatan per siswa per tahun ajar, restore-first, update in-place untuk pindah kelas, riwayat `PINDAH_KELAS`/`KENAIKAN_KELAS`.
- Terapkan X-05 untuk pindah jenjang dalam tahun ajar sama; tahun ajar berbeda membuat penempatan baru.
- Pastikan ID penempatan stabil untuk transaksi Keuangan/Gtk/ekstrakurikuler.
- **Gate keluar:** Promote/Change/Import/Delete/restore lulus UAT; tidak ada duplikat/orphan; laporan Keuangan dan Gtk tidak regresi.
- **Blocker:** X-05; D-23 dan Fase 2/5 selesai.

### Fase 7 - Konversi SPMB

- Hanya proses `status='diterima'` dan `deleted_at IS NULL`; kunci baris `ppdb_pendaftaran` dengan `FOR UPDATE`.
- Idempotensi: jika `ms_siswa_id` terisi, kembalikan ID existing; jangan insert baru.
- Tentukan penempatan (kelas, tahun ajar, jenjang) bersamaan dengan konversi sesuai D-06; jika belum tersedia, jangan konversi atau ikuti keputusan `CALON` yang disetujui.
- Normalisasi NISN/NIK/no_kk; dummy/invalid menjadi `NULL`; NIK tidak sama dengan no_kk; nilai mentah tetap di arsip SPMB.
- Pra-cek duplikat NIK/NISN/nama+TTL; jika kandidat ditemukan, hentikan pendaftaran dan minta keputusan admin; tanpa auto-merge.
- Mapping ke 11 tabel (dan tabel audit identitas jika X-01 disetujui): hanya buat baris jika data relevan; `status_bantuan=NULL`; `tanggal_pemeriksaan=NULL`; `ukuran_baju`/nomor dummy menjadi `NULL`; simpan kontak keluarga sesuai D-19.
- Isi mirror legacy, riwayat status/penempatan, `ms_siswa_id`, `converted_at`, `converted_by` dalam transaksi yang sama.
- Uji pilot pada salinan data; rekonsiliasi jumlah `ms_siswa`, penempatan, riwayat, dan pendaftaran tertaut; siapkan laporan kegagalan per pendaftaran.
- **Gate keluar:** pilot dan UAT lulus; D-06, D-11, D-18, D-20, D-24 selesai; D-21 teknis diterapkan.
- **Blocker:** D-06, D-11, D-18, D-20, D-24; Fase 2-6 selesai.

### Fase 8 - Kompatibilitas legacy

- Terapkan D-25: pertahankan kolom `ms_siswa.alamat`, `nama_ayah`, `nama_ibu`, `telepon` sebagai mirror; tulis-through dalam transaksi; baca dengan prioritas tabel baru lalu fallback legacy selama transisi.
- Ubah form `Akademik/Siswa/Edit` legacy atau bekukan field legacy agar tidak menimpa data MDS; uji drift dua arah.
- Jangan drop kolom legacy, jangan rename tabel, jangan ubah tipe `ms_transaksi_edupay.ms_penempatan_siswa_id` pada tahap ini.
- Tunda FK legacy/Keuangan/Gtk sesuai D-22.
- **Gate keluar:** uji drift nol pada skenario create/edit/import/delete/konversi; seluruh modul pembaca legacy lulus UAT.
- **Blocker:** D-20; Fase 5 dan 7 selesai.

### Fase 9 - Pengujian integrasi, verifikasi, deployment, dan rollback

- Susun dan jalankan UAT lintas modul: Akademik, Keuangan, Gtk, PPDB, laporan, dan halaman sensitif.
- Verifikasi minimal: jumlah siswa/penempatan/riwayat/tautan PPDB; 0 orphan FK baru; 0 duplikat penempatan aktif; 0 siswa `AKTIF` tanpa penempatan; distribusi JK; tidak ada string kosong pada `ukuran_baju`/telepon; NISN/NIK dummy tidak masuk MDS; unique conflict tertangani; akses kesehatan ditolak untuk peran tidak berwenang.
- Deployment bertahap: backup final, maintenance window, migration kecil per langkah, verifikasi pasca-migration, UAT smoke test, monitoring error/log, dan rencana rollback per langkah.
- Rollback: hentikan deployment, pulihkan dari backup/salinan bila DDL gagal, jangan melanjutkan fase berikutnya; perubahan data dibalik dengan prosedur yang disetujui, bukan `migrate:fresh`/`migrate:reset`.
- **Gate keluar:** checklist go-live ditandatangani; monitoring dan prosedur eskalasi aktif.
- **Tindak lanjut pasca-go-live:** pembersihan NIK/no_kk/NISN, unique NIK, dan unique `ppdb_pendaftaran.ms_siswa_id` dilakukan sebagai perubahan terpisah setelah data bersih dan keputusan D-11/D-18 disetujui; jangan digabung dengan go-live inti.
- **Blocker:** seluruh gate Fase 1-8 dan UAT.

## 5. Pertanyaan untuk Pemilik Sistem

Pertanyaan berikut sengaja dibuat singkat dan tidak teknis; satu pertanyaan utama per keputusan.

1. **D-06:** Apakah siswa baru baru boleh masuk daftar siswa resmi setelah mendapat kelas/penempatan?
2. **D-09:** Apakah jenis kelamin 482 siswa yang saat ini masih nilai default dikosongkan dulu, lalu dilengkapi dari data resmi?
3. **D-11:** Apakah NIK siswa harus langsung unik, atau boleh dicek manual dulu sementara duplikat/dummy dibersihkan?
4. **D-16:** Apakah riwayat bantuan siswa harus tetap tersimpan walaupun siswa dihapus permanen?
5. **D-18:** Apakah satu orang boleh memiliki lebih dari satu pendaftaran SPMB di periode berbeda, dan apakah 17 pendaftaran `diterima` yang sudah dihapus itu data uji?
6. **D-19:** Apakah ibu menjadi kontak utama terlebih dahulu (lalu ayah, lalu wali), atau admin yang memilih kontak utama siswa?
7. **D-20:** Setelah data siswa resmi dibuat, apakah data di SPMB dikunci dan semua perubahan dilakukan di menu siswa?
8. **D-24:** Siapa saja yang boleh melihat dan mengubah data kesehatan siswa, dan apakah orang tua boleh melihat data kesehatan anaknya?
9. **X-01:** Apakah perubahan nama, NISN, NIK, dan nomor KK siswa perlu disimpan riwayatnya?
10. **X-05:** Jika siswa pindah jenjang dalam tahun ajaran yang sama, apakah data penempatannya diubah atau dibuat penempatan baru?
11. **Otorisasi status:** Siapa yang boleh mengubah status siswa menjadi lulus, pindah, keluar, atau nonaktif, dan siapa yang boleh mengoreksinya?

## 6. Kesimpulan Readiness

**Kesimpulan keseluruhan: BELUM SIAP untuk memulai migration Master Data Siswa secara penuh.** Kesiapan bersifat **bersyarat**: desain, bukti data, dan urutan teknis sudah lengkap, tetapi migration pertama dan tahap berikutnya bergantung pada keputusan pemilik sistem/data yang belum diberikan.

Blocker sebelum migration pertama (Fase 2 - struktur tabel dan relasi):

1. **D-06** - enum `status_siswa` tidak dapat dikunci tanpa keputusan apakah `CALON` dihapus dari MDS.
2. **D-11** - penambahan `nik`/index dan kebijakan unique NIK belum disetujui.
3. **D-16** - perilaku ON DELETE untuk `ms_bantuan_siswa` belum diputuskan.
4. **D-19** - pelebaran `ms_siswa.telepon` dan aturan kontak utama belum disetujui.
5. **X-01** - apakah tabel audit identitas ke-12 termasuk scope Fase 2.
6. **Prasyarat lingkungan** - backup penuh, baseline, dan verifikasi versi MySQL produksi belum dijalankan.

Blocker sebelum tahap data, aplikasi, dan go-live:

- **D-09** memblokir normalisasi 482 jenis kelamin.
- **D-18** dan **D-11** memblokir pembersihan identitas dan pemasangan unique; D-18 tidak memblokir index biasa.
- **D-24** memblokir tampilan/akses data kesehatan.
- **D-20** memblokir konversi SPMB go-live dan pembekuan SPMB.
- **X-05** memblokir integrasi riwayat pindah jenjang.
- **Otorisasi status** memblokir perubahan status siswa yang terkontrol.

Tidak ada perubahan kode, migration, database, atau data yang dilakukan dalam penyusunan dokumen ini. Implementasi hanya boleh dimulai setelah keputusan di Bagian 1 disetujui dan gate Fase 1 terpenuhi.
