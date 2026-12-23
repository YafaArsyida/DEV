# Desain Master Data Siswa (MDS) — TemanSekolah

- **Tanggal:** 2026-12-21
- **Sifat:** Dokumen desain. **Belum ada** migration, perubahan model/controller/service, perubahan database, penghapusan kolom, refactor, atau implementasi konversi SPMB.
- **Sumber:** `docs/audit-master-data-siswa.md`, pemeriksaan read-only database live `myarrimayah`, dan kode aplikasi.
- **Legenda bukti:** **[F]** = fakta terverifikasi dari kode/database live; **[A]** = asumsi, interpretasi, atau keputusan yang masih perlu konfirmasi.
- **Tipe PK live yang terverifikasi:** `ms_siswa.ms_siswa_id` `bigint unsigned`; `ms_penempatan_siswa.ms_penempatan_siswa_id` `bigint unsigned`; `ms_pengguna.ms_pengguna_id` `bigint unsigned` (153 baris; id `7` ada); `ms_kelas.ms_kelas_id`, `ms_jenjang.ms_jenjang_id`, `ms_tahun_ajar.ms_tahun_ajar_id` semuanya **`int unsigned`**.

---

## 1. Tujuan dan Prinsip Desain

### 1.1 Tujuan

1. Menetapkan **satu identitas siswa yang stabil** untuk seluruh modul (Akademik, Keuangan, Ekstrakurikuler, Gtk, PPDB/SPMB, dan modul dormant).
2. Memisahkan data siswa berdasarkan sifat dan siklus hidupnya: identitas inti, profil umum, alamat, keluarga, kesehatan sensitif, riwayat pemeriksaan, pendidikan asal, bantuan, status siswa, dan penempatan.
3. Menyediakan struktur yang mampu menampung data SPMB yang kaya tanpa memaksa semua data masuk ke `ms_siswa`.
4. Menyediakan riwayat status siswa dan riwayat perubahan penempatan tanpa memutus ketergantungan Keuangan dan Akademik.
5. Menjaga kompatibilitas dengan kode dan data legacy: **tidak mengganti nama PK, tidak menghapus kolom lama, tidak memutus relasi `ms_siswa_id` / `ms_penempatan_siswa_id` / `user_id` + `user_type`**.
6. Menjadi dasar migration bertahap yang dapat diuji dan di-rollback.

### 1.2 Prinsip desain

| Prinsip | Implementasi dalam desain |
| --- | --- |
| **Identitas stabil** | `ms_siswa.ms_siswa_id` tetap PK tunggal siswa (`bigint unsigned`); `ms_penempatan_siswa.ms_penempatan_siswa_id` tetap PK penempatan dan tetap menjadi target referensi transaksi keuangan. |
| **Aditif dan bertahap** | Tabel/kolom/index/FK baru ditambahkan setelah pra-cek. Kolom legacy dipertahankan sebagai *mirror/deprecated column* sampai ada persetujuan terpisah untuk menghapusnya. |
| **Satu sumber kebenaran per domain** | Identitas dan status terkini di `ms_siswa`; profil 1:1 di tabel anak; data berulang/berriwayat di tabel 1:N. |
| **Integritas relasional** | FK fisik + unique + index diterapkan setelah tipe kolom FK dan data bersih. Tipe FK wajib identik dengan tipe PK yang direferensikan (termasuk signedness dan lebar integer). |
| **Riwayat tidak menghapus masa lalu** | Status siswa memakai tabel riwayat; perubahan penempatan memakai tabel audit; penempatan per tahun ajar tidak ditimpa lintas tahun; soft delete tidak dijadikan pengganti status. |
| **Keuangan dan Akademik aman lebih dulu** | `ms_penempatan_siswa` tetap satu baris per `(ms_siswa_id, ms_tahun_ajar_id)`; `ms_penempatan_siswa_id` tidak berubah saat pindah kelas dalam tahun yang sama. |
| **Tidak mengarang data** | Nilai tidak diketahui = `NULL`. Nilai dummy (mis. NISN `0000000000`) tidak dimigrasikan sebagai identitas valid. Tidak ada default palsu untuk jenis kelamin. |
| **Data sensitif dipisah** | Informasi kesehatan berada di tabel tersendiri, bukan di biodata umum. Pembatasan akses berbasis peran merupakan keputusan lanjutan. |
| **Idempoten dan transaksional** | Konversi SPMB dirancang dengan penguncian baris, pengecekan `ms_siswa_id IS NULL`, dan audit `converted_at` / `converted_by`. |
| **Tidak membuat duplikasi identitas** | Deduplikasi dilakukan dengan pra-cek NIK/NISN/nama+TTL; **tidak ada auto-merge** yang memindahkan referensi transaksi/Gtk secara diam-diam. |

---

## 2. Analisis Kebutuhan Data

### 2.1 Fakta kunci yang membentuk desain [F]

| Fakta | Implikasi desain |
| --- | --- |
| `ms_siswa` hanya punya `nama_siswa`, `nisn`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `nama_ayah`, `nama_ibu`, `telepon`, `deskripsi`. | Identitas hukum (NIK, KK), profil, alamat detail, keluarga lengkap, kesehatan, pendidikan asal, dan bantuan belum tertampung. |
| 482 siswa: seluruh `nisn`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `nama_ayah`, `nama_ibu`, `telepon` = `NULL`; hanya `nama_siswa` terisi; semua `jenis_kelamin = 'Laki - Laki'` (default enum). | Data lama tidak bisa dijadikan sumber backfill profil. Perlu kebijakan khusus untuk 482 baris placeholder. |
| `ms_penempatan_siswa` hanya punya PK, tanpa index/FK/unique; `ms_pengguna_id varchar(50)` berisi `'7'`; kolom `ms_kelas_id`, `ms_tahun_ajar_id`, `ms_jenjang_id` bertipe `bigint unsigned` sedangkan PK referensinya `int unsigned`. | Menambah FK memerlukan penyesuaian tipe kolom lebih dulu. Penempatan ganda belum dicegah DB. |
| 482 siswa dan 482 penempatan (1:1), 0 orphan, 0 penempatan ganda per `(ms_siswa_id, ms_tahun_ajar_id)`, 0 mismatch jenjang/tahun vs kelas. | Unique `(ms_siswa_id, ms_tahun_ajar_id)` dapat ditambahkan tanpa konflik data saat ini. |
| `ms_penempatan_siswa` direferensikan oleh `ms_tagihan_siswa`, `ms_transaksi_tagihan_siswa`, `ms_keranjang_tagihan_siswa`, `ms_penempatan_ekstrakurikuler`, `ms_transaksi_tabungan` (nullable), `ms_transaksi_edupay` (nullable), dan `ms_presensi_siswa` (dormant). | PK `ms_penempatan_siswa_id` harus stabil. Pindah kelas dalam tahun yang sama tidak boleh mengganti ID penempatan. |
| `ms_siswa_id` direferensikan langsung oleh `ms_penempatan_siswa`, `ms_educard`, `ms_presensi_siswa` (dormant), `gtk_pemesanan` (473 baris, NOT NULL), dan `ppdb_pendaftaran` (nullable, 0 terisi). | `ms_siswa_id` tidak boleh di-rename/di-merge otomatis. Gtk dan transaksi bergantung pada ID. |
| Modul dormant (SmartCanteen, KoperasiPintar, SmartPass) memakai `user_id` + `user_type='siswa'` dan/atau `ms_siswa_id` / `ms_penempatan_siswa_id`. | Perubahan bersifat aditif; jangan putus kontrak polimorfik. |
| SPMB kaya data: 145 calon siswa (NIK dan TTL terisi 145), 143 alamat, 143 orang tua, 142 pendidikan, 368 berkas, 715 jawaban. `ppdb_pendaftaran.ms_siswa_id` 0 terisi; 134 pendaftaran `diterima`. | Dibutuhkan tabel profil turunan dan matriks mapping SPMB. |
| NISN SPMB: 123 kosong, 22 terisi 10 digit, termasuk dummy `0000000000` (17) dan `1234567890` (2). | NISN divalidasi; dummy dikosongkan menjadi `NULL`; unique nullable tetap dipakai. |
| Enum JK: `ms_siswa` `'Laki - Laki','Perempuan'`; `ppdb_calon_siswa` `'Laki-Laki','Perempuan'`. Tidak ada kode PHP yang membandingkan literal `'Laki - Laki'`; Blade hanya menampilkan nilai. | Standardisasi ke `'Laki-Laki'` / `'Perempuan'` berisiko rendah di kode, tetapi memerlukan migration nilai enum. |
| `ppdb_periode` live hanya punya `ms_jenjang_id`, tidak punya `ms_tahun_ajar_id`. | Penempatan hasil konversi SPMB membutuhkan keputusan admin/aturan untuk kelas dan tahun ajar; jenjang dapat diambil dari periode. |
| Komponen pengelolaan penempatan terduplikasi (namespace `Akademik` `Kelas` vs `Akademik` `PenempatanSiswa` `Kelas`; juga di Keuangan). | Desain menyediakan tabel riwayat; penulisan riwayat sebaiknya dipusatkan di service pada tahap implementasi, bukan di banyak komponen. |

### 2.2 Kebutuhan data yang harus dipenuhi

| Domain | Kebutuhan | Tabel target |
| --- | --- | --- |
| Identitas hukum | Nama, nama panggilan, NISN, NIK, No. KK, tempat/tanggal lahir, jenis kelamin, status siswa, deskripsi. | `ms_siswa` |
| Profil umum | Agama, kewarganegaraan, anak ke, jumlah saudara kandung/tiri, status yatim piatu, cita-cita, hobi, kesediaan orang tua asuh. | `ms_biodata_siswa` |
| Alamat | Alamat lengkap, wilayah, RT/RW, kode pos, jenis tempat tinggal, jarak/waktu/moda transportasi; dukungan alamat KK dan riwayat. | `ms_alamat_siswa` |
| Keluarga | Ayah, ibu, wali: nama, NIK, TTL, pendidikan, pekerjaan, penghasilan, telepon, berkebutuhan khusus, hubungan wali, kontak utama. | `ms_keluarga_siswa` |
| Kesehatan sensitif | Berkebutuhan khusus, penyakit, alergi, catatan khusus, golongan darah (opsional). | `ms_kesehatan_siswa` |
| Pemeriksaan berkala | Tinggi/berat badan, ukuran baju, status gizi, catatan, tanggal, petugas, tahun ajar. | `ms_pemeriksaan_kesehatan_siswa` |
| Pendidikan asal | Asal sekolah, NPSN, alamat, jenjang, tahun lulus, nomor ijazah; dapat lebih dari satu riwayat. | `ms_pendidikan_siswa` |
| Bantuan | Jenis bantuan, nomor, penyelenggara, status, periode, keterangan; dapat lebih dari satu bantuan. | `ms_bantuan_siswa` |
| Status siswa | Status terkini dan riwayat perubahan status (calon, aktif, lulus, pindah, keluar, nonaktif). | `ms_siswa` + `ms_riwayat_status_siswa` |
| Penempatan | Penempatan per tahun ajar (kelas, jenjang, tahun ajar, petugas) + audit perubahan kelas/jenjang/kenaikan. | `ms_penempatan_siswa` + `ms_riwayat_penempatan_siswa` |
| Tautan SPMB | Satu pendaftaran yang diterima dapat ditautkan ke satu siswa hasil konversi. | `ppdb_pendaftaran.ms_siswa_id` + kolom audit |

### 2.3 Asumsi dan hal yang belum terverifikasi [A]

1. **[A]** 482 siswa saat ini adalah data placeholder/demo karena hanya nama yang terisi; status awalnya diasumsikan `AKTIF` karena semuanya punya penempatan.
2. **[A]** Satu siswa hanya memiliki satu pendaftaran SPMB yang dikonversi. Jika sekolah memungkinkan pendaftaran ulang/mutasi dengan pendaftaran baru, unique pada `ppdb_pendaftaran.ms_siswa_id` tidak boleh dibuat.
3. **[A]** Data SPMB setelah konversi tetap menjadi arsip historis dan tidak otomatis disinkronkan balik jika MDS diubah kemudian. Sumber kebenaran setelah konversi adalah MDS.
4. **[A]** `ms_siswa.nama_siswa` perlu diperlebar ke `varchar(150)` karena `ppdb_calon_siswa.nama_siswa` bertipe `varchar(150)`; saat ini `ms_siswa.nama_siswa` `varchar(100)`.
5. **[A]** Tabel dormant tidak akan diaktifkan bersamaan dengan migration MDS; jika diaktifkan, kontrak `user_id`/`user_type` tetap perlu dipertahankan.

---

## 3. Rekomendasi Struktur Tabel

### 3.1 Daftar tabel final

| No | Tabel | Jenis | Status | Fungsi utama |
| --- | --- | --- | --- | --- |
| 1 | `ms_siswa` | Master identitas | Existing, diperluas | Identitas inti, status terkini, kolom legacy mirror. |
| 2 | `ms_biodata_siswa` | Profil 1:1 | Baru | Biodata umum non-kesehatan. |
| 3 | `ms_alamat_siswa` | Profil 1:N | Baru | Alamat domisili/KK/lainnya + riwayat. |
| 4 | `ms_keluarga_siswa` | Profil 1:N | Baru | Anggota keluarga (ayah/ibu/wali/orang tua asuh). |
| 5 | `ms_kesehatan_siswa` | Profil sensitif 1:1 | Baru | Kondisi kesehatan terkini yang sensitif. |
| 6 | `ms_pemeriksaan_kesehatan_siswa` | Riwayat 1:N | Baru | Pemeriksaan fisik berkala (tinggi, berat, baju, gizi). |
| 7 | `ms_pendidikan_siswa` | Riwayat 1:N | Baru | Pendidikan sebelumnya/asal sekolah. |
| 8 | `ms_bantuan_siswa` | Riwayat 1:N | Baru | Bantuan sosial/biaya yang diterima siswa. |
| 9 | `ms_penempatan_siswa` | Transaksional akademik | Existing, diperketat | Penempatan siswa per tahun ajar; target transaksi keuangan. |
| 10 | `ms_riwayat_penempatan_siswa` | Audit 1:N | Baru | Jejak perubahan kelas/jenjang/tahun ajar/kenaikan. |
| 11 | `ms_riwayat_status_siswa` | Audit 1:N | Baru | Jejak perubahan status siswa. |

Tabel baru tambahan di luar 8 tabel target awal:
- **`ms_pemeriksaan_kesehatan_siswa`**: kebutuhan riwayat pemeriksaan berkala tidak dapat dipenuhi oleh satu baris `ms_kesehatan_siswa` tanpa menimpa data lama.
- **`ms_riwayat_penempatan_siswa`**: menjaga riwayat pindah kelas/kenaikan tanpa membuat penempatan ganda per tahun yang akan mengganggu Keuangan.
- **`ms_riwayat_status_siswa`**: audit status siswa; status terkini tetap disimpan di `ms_siswa` untuk query cepat.

### 3.2 Evaluasi pemisahan tabel

| Keputusan | Alternatif | Rekomendasi | Alasan |
| --- | --- | --- | --- |
| `ms_biodata_siswa` dipisah 1:1 dari `ms_siswa` | Semua kolom biodata digabung ke `ms_siswa` | **Pisah 1:1** | `ms_siswa` tetap ramping untuk join Keuangan/Gtk; biodata adalah profil opsional yang tidak selalu diakses. Satu baris per siswa, PK = FK. |
| `nama_panggilan` di `ms_siswa` atau `ms_biodata_siswa` | Pindah sepenuhnya ke biodata | **Tetap di `ms_siswa`** | Bagian dari identitas tampilan (kartu, presensi, daftar siswa) sehingga tidak perlu join tambahan. Tetap `NULL` bila tidak ada. Keputusan minor yang dapat diubah. |
| `ms_alamat_siswa` 1:N (bukan satu kolom `alamat`) | Satu baris alamat per siswa | **1:N** | Mendukung alamat domisili dan alamat KK sekaligus, serta riwayat pindah alamat. Kolom legacy `ms_siswa.alamat` dipertahankan sebagai mirror alamat utama. |
| `ms_keluarga_siswa` ternormalisasi per anggota | Satu baris dengan kolom `ayah_*`, `ibu_*`, `wali_*` | **1:N per anggota** | Mapping SPMB langsung 1:1 per peran; lebih mudah menambah wali/orang tua asuh dan menyimpan riwayat. Kelemahan: query ayah+ibu memerlukan join/pivot; dapat diatasi dengan relasi/aksesor aplikasi. |
| Kesehatan dipisah dari biodata | Gabung ke `ms_biodata_siswa` | **Pisah** | Data sensitif; akses dapat dibatasi terpisah; menghindari tabel biodata bercampur data medis. |
| Tinggi/berat/ukuran baju punya riwayat | Hanya kolom terkini di `ms_kesehatan_siswa` | **Riwayat di `ms_pemeriksaan_kesehatan_siswa`** | Pemeriksaan berkala (semester/tahun) membutuhkan beberapa titik waktu; data SPMB menjadi catatan awal, bukan menimpa. |
| `ms_pendidikan_siswa` 1:N | Satu baris asal sekolah di `ms_siswa` | **1:N** | Mendukung riwayat beberapa sekolah (pindah/mutasi) dan memetakan `ppdb_pendidikan`. |
| `ms_bantuan_siswa` 1:N | Satu kolom/tabel flat per siswa | **1:N** | Satu siswa dapat menerima lebih dari satu jenis bantuan pada periode berbeda; status bantuan dapat berubah. |
| Riwayat penempatan per kelas sebagai baris penempatan baru | Satu baris penempatan per perubahan kelas | **Tidak**; gunakan tabel audit terpisah | Query Keuangan dan laporan mengasumsikan satu penempatan per siswa per tahun. Menambah baris penempatan dalam tahun yang sama berpotensi menggandakan tagihan, saldo, dan laporan. |
| Status siswa disimpan di `ms_siswa` saja | Riwayat saja | **Kombinasi** `ms_siswa.status_siswa` + `ms_riwayat_status_siswa` | Query status terkini cepat tanpa join; riwayat tetap lengkap untuk audit. |

### 3.3 Yang tidak diubah

- Nama dan PK `ms_siswa`, `ms_penempatan_siswa`, `ms_kelas`, `ms_jenjang`, `ms_tahun_ajar`, `ms_pengguna`.
- Tabel Keuangan, Ekstrakurikuler, Gtk, PPDB, dan tabel modul dormant tidak diubah strukturnya pada desain inti ini, kecuali penambahan kolom audit pada `ppdb_pendaftaran` (Tahap 1) dan opsi FK di tahap lanjutan.
- `user_id` + `user_type` polimorfik tidak diubah.

## 4. ERD Mermaid

```mermaid
erDiagram
    ms_siswa ||--o| ms_biodata_siswa : "1:1 profil"
    ms_siswa ||--o| ms_kesehatan_siswa : "1:0..1 kesehatan"
    ms_siswa ||--o{ ms_alamat_siswa : "1:N alamat"
    ms_siswa ||--o{ ms_keluarga_siswa : "1:N keluarga"
    ms_siswa ||--o{ ms_pemeriksaan_kesehatan_siswa : "1:N pemeriksaan"
    ms_siswa ||--o{ ms_pendidikan_siswa : "1:N pendidikan"
    ms_siswa ||--o{ ms_bantuan_siswa : "1:N bantuan"
    ms_siswa ||--o{ ms_penempatan_siswa : "1:N penempatan"
    ms_siswa ||--o{ ms_riwayat_status_siswa : "1:N status"
    ms_siswa ||--o{ ppdb_pendaftaran : "tautan konversi nullable"
    ms_penempatan_siswa ||--o{ ms_riwayat_penempatan_siswa : "1:N audit"
    ms_penempatan_siswa }o--|| ms_kelas : "kelas"
    ms_penempatan_siswa }o--|| ms_jenjang : "jenjang"
    ms_penempatan_siswa }o--|| ms_tahun_ajar : "tahun ajar"
    ms_penempatan_siswa }o--|| ms_pengguna : "petugas"
    ms_penempatan_siswa ||--o{ ms_tagihan_siswa : "tagihan"
    ms_penempatan_siswa ||--o{ ms_transaksi_tagihan_siswa : "transaksi tagihan"
    ms_penempatan_siswa ||--o{ ms_transaksi_tabungan : "tabungan nullable"
    ms_penempatan_siswa ||--o{ ms_transaksi_edupay : "edupay nullable"
    ms_penempatan_siswa ||--o| ms_penempatan_ekstrakurikuler : "ekskul"
    ms_siswa ||--o| ms_educard : "kartu"
    ms_siswa ||--o{ gtk_pemesanan : "gtk"

    ms_siswa {
        bigint ms_siswa_id PK
        varchar nama_siswa
        varchar nama_panggilan
        varchar nisn UK
        varchar nik UK
        varchar no_kk
        varchar tempat_lahir
        date tanggal_lahir
        enum jenis_kelamin
        enum status_siswa
        date status_berlaku_sejak
        text deskripsi
        text alamat
        varchar nama_ayah
        varchar nama_ibu
        varchar telepon
        timestamp deleted_at
    }
    ms_biodata_siswa {
        bigint ms_siswa_id PK
        varchar agama
        varchar kewarganegaraan
        tinyint anak_ke
        tinyint jumlah_saudara_kandung
        tinyint jumlah_saudara_tiri
        varchar status_yatim_piatu
        varchar cita_cita
        varchar hobi
        enum bersedia_orang_tua_asuh
    }
    ms_alamat_siswa {
        bigint ms_alamat_siswa_id PK
        bigint ms_siswa_id FK
        enum jenis_alamat
        text alamat_lengkap
        varchar provinsi
        varchar kabupaten
        varchar kecamatan
        varchar kelurahan_desa
        varchar rt
        varchar rw
        varchar kode_pos
        varchar jenis_tempat_tinggal
        decimal jarak_ke_sekolah
        smallint waktu_tempuh_ke_sekolah
        varchar moda_transportasi
        boolean is_utama
        boolean is_aktif
    }
    ms_keluarga_siswa {
        bigint ms_keluarga_siswa_id PK
        bigint ms_siswa_id FK
        enum hubungan
        varchar nama
        varchar nik
        varchar tempat_lahir
        date tanggal_lahir
        varchar pendidikan
        varchar pekerjaan
        varchar penghasilan
        varchar telepon
        enum berkebutuhan_khusus
        varchar hubungan_wali
        boolean is_kontak_utama
        boolean is_aktif
    }
    ms_kesehatan_siswa {
        bigint ms_siswa_id PK
        enum berkebutuhan_khusus
        text penyakit
        text alergi
        text catatan_khusus
        varchar golongan_darah
    }
    ms_pemeriksaan_kesehatan_siswa {
        bigint ms_pemeriksaan_kesehatan_siswa_id PK
        bigint ms_siswa_id FK
        date tanggal_pemeriksaan
        decimal tinggi_badan
        decimal berat_badan
        varchar ukuran_baju
        varchar status_gizi
        text catatan
        bigint ms_pengguna_id FK
    }
    ms_pendidikan_siswa {
        bigint ms_pendidikan_siswa_id PK
        bigint ms_siswa_id FK
        varchar asal_sekolah
        varchar npsn_asal_sekolah
        varchar alamat_asal_sekolah
        varchar jenjang_asal
        smallint tahun_lulus
        varchar nomor_ijazah
    }
    ms_bantuan_siswa {
        bigint ms_bantuan_siswa_id PK
        bigint ms_siswa_id FK
        varchar jenis_bantuan
        varchar nomor_bantuan
        varchar penyelenggara
        enum status_bantuan
        date tanggal_mulai
        date tanggal_selesai
        text keterangan
    }
    ms_penempatan_siswa {
        bigint ms_penempatan_siswa_id PK
        bigint ms_siswa_id FK
        int ms_kelas_id FK
        int ms_tahun_ajar_id FK
        int ms_jenjang_id FK
        bigint ms_pengguna_id FK
    }
    ms_riwayat_penempatan_siswa {
        bigint ms_riwayat_penempatan_siswa_id PK
        bigint ms_siswa_id FK
        bigint ms_penempatan_siswa_id FK
        enum jenis_perubahan
        int ms_kelas_id_sebelum
        int ms_kelas_id_sesudah
        int ms_jenjang_id_sebelum
        int ms_jenjang_id_sesudah
        int ms_tahun_ajar_id_sebelum
        int ms_tahun_ajar_id_sesudah
        date tanggal_perubahan
        bigint ms_pengguna_id FK
        text keterangan
    }
    ms_riwayat_status_siswa {
        bigint ms_riwayat_status_siswa_id PK
        bigint ms_siswa_id FK
        enum status_sebelum
        enum status_sesudah
        date tanggal_efektif
        varchar alasan
        varchar nomor_berkas
        bigint ms_pengguna_id FK
    }
    ms_kelas {
        int ms_kelas_id PK
        int ms_jenjang_id
        int ms_tahun_ajar_id
    }
    ms_jenjang {
        int ms_jenjang_id PK
        varchar slug
    }
    ms_tahun_ajar {
        int ms_tahun_ajar_id PK
    }
    ms_pengguna {
        bigint ms_pengguna_id PK
    }
    ppdb_pendaftaran {
        bigint ppdb_pendaftaran_id PK
        bigint ms_siswa_id FK
        enum status
        timestamp converted_at
        bigint converted_by
    }
```

**Catatan ERD:**
- Semua tipe ID master akademik adalah `int unsigned` dan ID siswa/pengguna/penempatan adalah `bigint unsigned` (detail di Bagian 6 dan 8).
- Relasi ke `ms_tagihan_siswa`, `ms_transaksi_*`, `ms_educard`, `gtk_pemesanan` adalah relasi yang **sudah ada di kode/tabel** dan tidak diubah oleh desain ini.
- Tabel referensi lain (`ms_pegawai`, `ms_mapel`, dsb.) tidak digambarkan karena tidak terkait langsung dengan MDS.

---

## 5. Detail Kolom Setiap Tabel

Format tabel: **Nama kolom | Tipe | Null/Default | Keterangan**. Semua tabel baru memakai `ENGINE=InnoDB`, `utf8mb4`, `utf8mb4_unicode_ci` mengikuti tabel existing.

### 5.1 `ms_siswa` (existing + kolom baru)

| Kolom | Tipe | Null/Default | Keterangan |
| --- | --- | --- | --- |
| `ms_siswa_id` | `bigint unsigned` | NOT NULL, AUTO_INCREMENT | PK; identitas siswa untuk semua modul. **[F]** existing. |
| `nama_siswa` | `varchar(150)` | NOT NULL | Nama lengkap; di-uppercase oleh mutator `Siswa`. Lebar 150 disarankan agar cocok dengan `ppdb_calon_siswa.nama_siswa` (existing 100). |
| `nama_panggilan` | `varchar(50)` | NULL | Baru. Nama panggilan. |
| `nisn` | `varchar(20)` | NULL | Existing, UNIQUE `ms_siswa_nisn_unique`. Nilai valid 10 digit; dummy/kosong disimpan `NULL`. |
| `nik` | `varchar(20)` | NULL | Baru. NIK siswa; validasi 16 digit di aplikasi; unique nullable setelah data bersih. |
| `no_kk` | `varchar(20)` | NULL | Baru. Nomor Kartu Keluarga; tidak unik (saudara kandung berbagi KK). |
| `tempat_lahir` | `varchar(100)` | NULL | Existing. |
| `tanggal_lahir` | `date` | NULL | Existing. |
| `jenis_kelamin` | `enum('Laki-Laki','Perempuan')` | NULL DEFAULT NULL | Diubah dari `enum('Laki - Laki','Perempuan') DEFAULT 'Laki - Laki'`. Lihat Bagian 12. |
| `status_siswa` | `enum('CALON','AKTIF','LULUS','PINDAH','KELUAR','NONAKTIF')` | NOT NULL DEFAULT 'AKTIF' | Baru. Status terkini; lihat Bagian 9. |
| `status_berlaku_sejak` | `date` | NULL | Baru. Tanggal mulai berlakunya status terkini. |
| `alamat` | `text` | NULL | **Legacy mirror** alamat utama (`ms_alamat_siswa.alamat_lengkap`). Dipertahankan. |
| `nama_ayah` | `varchar(150)` | NULL | **Legacy mirror** nama ayah aktif. Dipertahankan. |
| `nama_ibu` | `varchar(150)` | NULL | **Legacy mirror** nama ibu aktif. Dipertahankan. |
| `telepon` | `varchar(20)` | NULL | **Legacy mirror** telepon kontak utama. Dipertahankan. |
| `deskripsi` | `text` | NULL | Existing. Catatan umum. |
| `created_at`, `updated_at` | `timestamp` | NULL | Existing. |
| `deleted_at` | `timestamp` | NULL | Existing; SoftDeletes. Tidak dipakai sebagai status siswa. |

### 5.2 `ms_biodata_siswa` (baru, 1:1)

PK sekaligus FK ke `ms_siswa`. Tidak memakai `SoftDeletes` karena siklus hidup mengikuti `ms_siswa` (hard delete mengikuti CASCADE; aplikasi memakai soft delete di `ms_siswa`).

| Kolom | Tipe | Null/Default | Keterangan |
| --- | --- | --- | --- |
| `ms_siswa_id` | `bigint unsigned` | NOT NULL, PK | FK ke `ms_siswa.ms_siswa_id`, ON DELETE CASCADE. |
| `agama` | `varchar(30)` | NULL | Dari `ppdb_calon_siswa.agama`. |
| `kewarganegaraan` | `varchar(50)` | NULL | Dari `ppdb_calon_siswa.kewarganegaraan`. |
| `anak_ke` | `tinyint unsigned` | NULL | Urutan anak. |
| `jumlah_saudara_kandung` | `tinyint unsigned` | NULL | Jumlah saudara kandung. |
| `jumlah_saudara_tiri` | `tinyint unsigned` | NULL | Jumlah saudara tiri. |
| `status_yatim_piatu` | `varchar(20)` | NULL | Free-text mengikuti sumber SPMB; standardisasi kamus dapat dilakukan kemudian. |
| `cita_cita` | `varchar(100)` | NULL | Nilai dari SPMB. |
| `hobi` | `varchar(100)` | NULL | Nilai dari SPMB. |
| `bersedia_orang_tua_asuh` | `enum('Tidak','Ya')` | NULL | Dipindah dari SPMB (`'ya'`/`'tidak'` menjadi `'Ya'`/`'Tidak'`). |
| `created_at`, `updated_at` | `timestamp` | NULL | Standar Laravel. |

### 5.3 `ms_alamat_siswa` (baru, 1:N)

| Kolom | Tipe | Null/Default | Keterangan |
| --- | --- | --- | --- |
| `ms_alamat_siswa_id` | `bigint unsigned` | NOT NULL, AUTO_INCREMENT | PK. |
| `ms_siswa_id` | `bigint unsigned` | NOT NULL | FK ke `ms_siswa.ms_siswa_id`, ON DELETE CASCADE. |
| `jenis_alamat` | `enum('DOMISILI','KK','LAINNYA')` | NOT NULL DEFAULT 'DOMISILI' | Klasifikasi alamat. |
| `alamat_lengkap` | `text` | NULL | Alamat lengkap. |
| `provinsi` | `varchar(100)` | NULL | Wilayah. |
| `kabupaten` | `varchar(100)` | NULL | Wilayah. |
| `kecamatan` | `varchar(100)` | NULL | Wilayah. |
| `kelurahan_desa` | `varchar(100)` | NULL | Wilayah. |
| `rt` | `varchar(3)` | NULL | Mengikuti sumber SPMB. |
| `rw` | `varchar(3)` | NULL | Mengikuti sumber SPMB. |
| `kode_pos` | `varchar(10)` | NULL | Kode pos. |
| `jenis_tempat_tinggal` | `varchar(50)` | NULL | Mis. milik sendiri/sewa. |
| `jarak_ke_sekolah` | `decimal(10,2)` | NULL | Satuan mengikuti konvensi aplikasi (km) **[A]**. |
| `waktu_tempuh_ke_sekolah` | `smallint` | NULL | Menit **[A]**; mengikuti sumber `ppdb_alamat`. |
| `moda_transportasi` | `varchar(50)` | NULL | Moda transportasi. |
| `is_utama` | `tinyint(1)`/`boolean` | NOT NULL DEFAULT 0 | Alamat utama yang dicerminkan ke `ms_siswa.alamat`; maksimal satu per siswa (guard aplikasi). |
| `is_aktif` | `tinyint(1)`/`boolean` | NOT NULL DEFAULT 1 | Alamat berlaku saat ini; riwayat lama di-set 0. |
| `berlaku_mulai` | `date` | NULL | Opsional; awal berlakunya alamat. |
| `berlaku_sampai` | `date` | NULL | Opsional; akhir berlakunya alamat. |
| `created_at`, `updated_at` | `timestamp` | NULL | Standar Laravel. |
| `deleted_at` | `timestamp` | NULL | SoftDeletes untuk koreksi/riwayat. |

### 5.4 `ms_keluarga_siswa` (baru, 1:N)

| Kolom | Tipe | Null/Default | Keterangan |
| --- | --- | --- | --- |
| `ms_keluarga_siswa_id` | `bigint unsigned` | NOT NULL, AUTO_INCREMENT | PK. |
| `ms_siswa_id` | `bigint unsigned` | NOT NULL | FK ke `ms_siswa.ms_siswa_id`, ON DELETE CASCADE. |
| `hubungan` | `enum('AYAH','IBU','WALI','ORANG_TUA_ASUH')` | NOT NULL | Peran anggota keluarga. |
| `nama` | `varchar(150)` | NULL | Nama lengkap anggota keluarga. |
| `nik` | `varchar(20)` | NULL | **Tidak unik**: satu NIK dapat menjadi ayah bagi beberapa siswa (saudara kandung). |
| `tempat_lahir` | `varchar(100)` | NULL | Tempat lahir. |
| `tanggal_lahir` | `date` | NULL | Tanggal lahir. |
| `pendidikan` | `varchar(30)` | NULL | Pendidikan terakhir. |
| `pekerjaan` | `varchar(100)` | NULL | Pekerjaan. |
| `penghasilan` | `varchar(30)` | NULL | Free-text mengikuti sumber SPMB; kamus dapat dibuat kemudian. |
| `telepon` | `varchar(25)` | NULL | Nomor telepon. |
| `berkebutuhan_khusus` | `enum('Tidak','Ya')` | NULL | Kondisi anggota keluarga. |
| `hubungan_wali` | `varchar(50)` | NULL | Hanya bermakna untuk `WALI`. |
| `is_kontak_utama` | `tinyint(1)`/`boolean` | NOT NULL DEFAULT 0 | Menentukan kandidat `ms_siswa.telepon` legacy. |
| `is_aktif` | `tinyint(1)`/`boolean` | NOT NULL DEFAULT 1 | Mendukung riwayat perubahan wali/keluarga. |
| `berlaku_mulai`, `berlaku_sampai` | `date` | NULL | Opsional. |
| `created_at`, `updated_at` | `timestamp` | NULL | Standar Laravel. |
| `deleted_at` | `timestamp` | NULL | SoftDeletes. |

**Aturan aplikasi:** maksimal satu `AYAH` aktif dan satu `IBU` aktif per siswa; `WALI` boleh lebih dari satu, dengan satu `is_kontak_utama`.

### 5.5 `ms_kesehatan_siswa` (baru, 1:1, sensitif)

| Kolom | Tipe | Null/Default | Keterangan |
| --- | --- | --- | --- |
| `ms_siswa_id` | `bigint unsigned` | NOT NULL, PK | FK ke `ms_siswa.ms_siswa_id`, ON DELETE CASCADE. |
| `berkebutuhan_khusus` | `enum('Tidak','Ya')` | NULL | Kondisi kebutuhan khusus. |
| `penyakit` | `text` | NULL | Riwayat penyakit yang perlu diketahui. |
| `alergi` | `text` | NULL | Alergi. |
| `catatan_khusus` | `text` | NULL | Detail kondisi khusus/medis. Sensitif. |
| `golongan_darah` | `varchar(3)` | NULL | Opsional; tidak berasal dari SPMB. |
| `created_at`, `updated_at` | `timestamp` | NULL | Standar Laravel. |

Tidak memakai `SoftDeletes` (profil 1:1). Akses baca sebaiknya dibatasi peran pada tahap kebijakan keamanan.

### 5.6 `ms_pemeriksaan_kesehatan_siswa` (baru, 1:N)

| Kolom | Tipe | Null/Default | Keterangan |
| --- | --- | --- | --- |
| `ms_pemeriksaan_kesehatan_siswa_id` | `bigint unsigned` | NOT NULL, AUTO_INCREMENT | PK. |
| `ms_siswa_id` | `bigint unsigned` | NOT NULL | FK ke `ms_siswa.ms_siswa_id`, ON DELETE CASCADE. |
| `tanggal_pemeriksaan` | `date` | NULL | Tidak diisi palsu jika tidak diketahui (SPMB tidak menyediakan tanggal pemeriksaan). |
| `tinggi_badan` | `decimal(10,2)` | NULL | cm **[A]**. |
| `berat_badan` | `decimal(10,2)` | NULL | kg **[A]**. |
| `ukuran_baju` | `varchar(5)` | NULL | Dari SPMB; `NULL` jika tidak tersedia/kosong. |
| `status_gizi` | `varchar(20)` | NULL | Opsional. |
| `catatan` | `text` | NULL | Catatan pemeriksaan. |
| `ms_pengguna_id` | `bigint unsigned` | NULL | FK ke `ms_pengguna.ms_pengguna_id`, ON DELETE SET NULL; petugas pencatat. |
| `ms_tahun_ajar_id` | `int unsigned` | NULL | Opsional; FK ke `ms_tahun_ajar.ms_tahun_ajar_id`, ON DELETE SET NULL. |
| `created_at`, `updated_at` | `timestamp` | NULL | Standar Laravel. |
| `deleted_at` | `timestamp` | NULL | SoftDeletes untuk koreksi. |

### 5.7 `ms_pendidikan_siswa` (baru, 1:N)

| Kolom | Tipe | Null/Default | Keterangan |
| --- | --- | --- | --- |
| `ms_pendidikan_siswa_id` | `bigint unsigned` | NOT NULL, AUTO_INCREMENT | PK. |
| `ms_siswa_id` | `bigint unsigned` | NOT NULL | FK ke `ms_siswa.ms_siswa_id`, ON DELETE CASCADE. |
| `asal_sekolah` | `varchar(100)` | NULL | Nama sekolah asal. |
| `npsn_asal_sekolah` | `varchar(20)` | NULL | NPSN sekolah asal. |
| `alamat_asal_sekolah` | `varchar(100)` | NULL | Alamat sekolah asal. |
| `jenjang_asal` | `varchar(50)` | NULL | Jenjang asal (free-text mengikuti SPMB). |
| `tahun_lulus` | `smallint unsigned` | NULL | Tahun lulus. |
| `nomor_ijazah` | `varchar(100)` | NULL | Nomor ijazah. |
| `created_at`, `updated_at` | `timestamp` | NULL | Standar Laravel. |
| `deleted_at` | `timestamp` | NULL | SoftDeletes. |

### 5.8 `ms_bantuan_siswa` (baru, 1:N)

| Kolom | Tipe | Null/Default | Keterangan |
| --- | --- | --- | --- |
| `ms_bantuan_siswa_id` | `bigint unsigned` | NOT NULL, AUTO_INCREMENT | PK. |
| `ms_siswa_id` | `bigint unsigned` | NOT NULL | FK ke `ms_siswa.ms_siswa_id`, ON DELETE CASCADE (atau RESTRICT sesuai keputusan Bagian 16). |
| `jenis_bantuan` | `varchar(100)` | NULL | Dari `penerima_bantuan_sosial` atau input manual. |
| `nomor_bantuan` | `varchar(100)` | NULL | Dari `nomor_bantuan_sosial`. |
| `penyelenggara` | `varchar(100)` | NULL | Opsional; mis. sekolah/pemerintah/yayasan. |
| `status_bantuan` | `enum('AKTIF','SELESAI','DIBATALKAN')` | NULL DEFAULT NULL | Status tidak diketahui dari SPMB; jangan diisi asumsi tanpa persetujuan. |
| `tanggal_mulai` | `date` | NULL | Awal periode bantuan. |
| `tanggal_selesai` | `date` | NULL | Akhir periode bantuan. |
| `keterangan` | `text` | NULL | Catatan. |
| `created_at`, `updated_at` | `timestamp` | NULL | Standar Laravel. |
| `deleted_at` | `timestamp` | NULL | SoftDeletes. |

### 5.9 `ms_penempatan_siswa` (existing, perubahan tipe/constraint)

| Kolom | Tipe target | Null/Default | Keterangan |
| --- | --- | --- | --- |
| `ms_penempatan_siswa_id` | `bigint unsigned` | NOT NULL, AUTO_INCREMENT | PK existing; tidak berubah. |
| `ms_siswa_id` | `bigint unsigned` | NOT NULL | FK ke `ms_siswa.ms_siswa_id`, ON DELETE RESTRICT. |
| `ms_kelas_id` | `int unsigned` | NOT NULL | **Diubah** dari `bigint unsigned` ke `int unsigned` agar cocok dengan `ms_kelas.ms_kelas_id`. FK ON DELETE RESTRICT. |
| `ms_tahun_ajar_id` | `int unsigned` | NOT NULL | **Diubah** dari `bigint unsigned` ke `int unsigned` agar cocok dengan `ms_tahun_ajar.ms_tahun_ajar_id`. FK ON DELETE RESTRICT. |
| `ms_jenjang_id` | `int unsigned` | NOT NULL | **Diubah** dari `bigint unsigned` ke `int unsigned` agar cocok dengan `ms_jenjang.ms_jenjang_id`. FK ON DELETE RESTRICT. |
| `ms_pengguna_id` | `bigint unsigned` | NULL DEFAULT NULL | **Diubah** dari `varchar(50) DEFAULT ''`; data `'7'` di-backfill ke `7` (user id 7 ada **[F]**). FK ke `ms_pengguna.ms_pengguna_id`, ON DELETE SET NULL. |
| `created_at`, `updated_at` | `timestamp` | NULL | Existing. |
| `deleted_at` | `timestamp` | NULL | Existing SoftDeletes. |

Tidak ditambahkan status siswa atau status penempatan lifecycle di tabel ini. Status siswa dikelola di `ms_siswa`/`ms_riwayat_status_siswa`; perubahan penempatan dicatat di `ms_riwayat_penempatan_siswa`.

### 5.10 `ms_riwayat_penempatan_siswa` (baru, 1:N)

| Kolom | Tipe | Null/Default | Keterangan |
| --- | --- | --- | --- |
| `ms_riwayat_penempatan_siswa_id` | `bigint unsigned` | NOT NULL, AUTO_INCREMENT | PK. |
| `ms_siswa_id` | `bigint unsigned` | NOT NULL | FK ke `ms_siswa.ms_siswa_id`, ON DELETE RESTRICT. Harus sama dengan siswa pada penempatan. |
| `ms_penempatan_siswa_id` | `bigint unsigned` | NOT NULL | FK ke `ms_penempatan_siswa.ms_penempatan_siswa_id`, ON DELETE RESTRICT; penempatan yang terpengaruh (baru untuk kenaikan, existing untuk pindah kelas/koreksi). |
| `jenis_perubahan` | `enum('PENEMPATAN_AWAL','KENAIKAN_KELAS','PINDAH_KELAS','PINDAH_JENJANG','MUTASI_MASUK','MUTASI_KELUAR','KOREKSI')` | NOT NULL | Jenis perubahan. |
| `ms_kelas_id_sebelum` | `int unsigned` | NULL | FK ke `ms_kelas.ms_kelas_id`, ON DELETE SET NULL. |
| `ms_kelas_id_sesudah` | `int unsigned` | NULL | FK ke `ms_kelas.ms_kelas_id`, ON DELETE SET NULL. |
| `ms_jenjang_id_sebelum` | `int unsigned` | NULL | FK ke `ms_jenjang.ms_jenjang_id`, ON DELETE SET NULL. |
| `ms_jenjang_id_sesudah` | `int unsigned` | NULL | FK ke `ms_jenjang.ms_jenjang_id`, ON DELETE SET NULL. |
| `ms_tahun_ajar_id_sebelum` | `int unsigned` | NULL | FK ke `ms_tahun_ajar.ms_tahun_ajar_id`, ON DELETE SET NULL. |
| `ms_tahun_ajar_id_sesudah` | `int unsigned` | NULL | FK ke `ms_tahun_ajar.ms_tahun_ajar_id`, ON DELETE SET NULL. |
| `tanggal_perubahan` | `date` | NOT NULL | Tanggal efektif perubahan. |
| `keterangan` | `text` | NULL | Alasan/catatan. |
| `ms_pengguna_id` | `bigint unsigned` | NULL | FK ke `ms_pengguna.ms_pengguna_id`, ON DELETE SET NULL; petugas. |
| `created_at`, `updated_at` | `timestamp` | NULL | Standar Laravel. |
| `deleted_at` | `timestamp` | NULL | SoftDeletes untuk koreksi audit. |

### 5.11 `ms_riwayat_status_siswa` (baru, 1:N)

| Kolom | Tipe | Null/Default | Keterangan |
| --- | --- | --- | --- |
| `ms_riwayat_status_siswa_id` | `bigint unsigned` | NOT NULL, AUTO_INCREMENT | PK. |
| `ms_siswa_id` | `bigint unsigned` | NOT NULL | FK ke `ms_siswa.ms_siswa_id`, ON DELETE RESTRICT. |
| `status_sebelum` | `enum('CALON','AKTIF','LULUS','PINDAH','KELUAR','NONAKTIF')` | NULL | `NULL` untuk status awal. |
| `status_sesudah` | `enum('CALON','AKTIF','LULUS','PINDAH','KELUAR','NONAKTIF')` | NOT NULL | Status baru. |
| `tanggal_efektif` | `date` | NOT NULL | Tanggal perubahan status. |
| `alasan` | `varchar(255)` | NULL | Alasan perubahan. |
| `nomor_berkas` | `varchar(100)` | NULL | Nomor surat/berkas pendukung (mis. surat pindah/lulus). |
| `ms_pengguna_id` | `bigint unsigned` | NULL | FK ke `ms_pengguna.ms_pengguna_id`, ON DELETE SET NULL. |
| `created_at`, `updated_at` | `timestamp` | NULL | Standar Laravel. |
| `deleted_at` | `timestamp` | NULL | SoftDeletes. |

### 5.12 Kolom tambahan pada `ppdb_pendaftaran` (aditif, Tahap 1)

| Kolom | Tipe | Null/Default | Keterangan |
| --- | --- | --- | --- |
| `converted_at` | `timestamp` | NULL | Waktu konversi berhasil. |
| `converted_by` | `bigint unsigned` | NULL | FK ke `ms_pengguna.ms_pengguna_id`, ON DELETE SET NULL; petugas konversi. |
| `ms_siswa_id` | `bigint unsigned` | NULL | Existing; FK ke `ms_siswa.ms_siswa_id` (opsional, lihat Bagian 8), ON DELETE SET NULL; ditambah index. |

---

## 6. Tipe Data dan Nullable

### 6.1 Konvensi tipe data

| Data | Tipe | Alasan |
| --- | --- | --- |
| ID siswa/profil/riwayat | `bigint unsigned` | Mengikuti PK existing `ms_siswa_id` dan `ms_penempatan_siswa_id`; cukup untuk pertumbuhan. |
| ID master akademik (`ms_kelas_id`, `ms_jenjang_id`, `ms_tahun_ajar_id`) | `int unsigned` | **Wajib mengikuti PK referensi live** (`int unsigned`) agar FK valid. |
| ID pengguna/petugas | `bigint unsigned` | Mengikuti PK live `ms_pengguna.ms_pengguna_id` (`bigint unsigned`). |
| NISN, NIK, No. KK | `varchar(20)` | Bukan angka aritmetik; leading zero dipertahankan; mengikuti lebar sumber SPMB. |
| Nama, sekolah, pekerjaan, jenis bantuan | `varchar` sesuai sumber | Lebar mengikuti kolom SPMB yang dipetakan; menghindari truncation. |
| Alamat lengkap, penyakit, alergi, catatan | `text` | Panjang bebas. |
| Tanggal (lahir, efektif, pemeriksaan) | `date` | Tanpa waktu. |
| Tinggi/berat/jarak | `decimal(10,2)` | Mengikuti sumber SPMB; menghindari pembulatan. |
| Tahun lulus | `smallint unsigned` | Mengikuti `ppdb_pendidikan.tahun_lulus`. |
| Waktu tempuh | `smallint` | Mengikuti `ppdb_alamat.waktu_tempuh_ke_sekolah`. |
| Flag (`is_utama`, `is_aktif`, `is_kontak_utama`) | `tinyint(1)`/`boolean` NOT NULL DEFAULT 0/1 | Sederhana dan kompatibel MySQL/Laravel. |
| Status terbatas (`status_siswa`, `jenis_kelamin`, `hubungan`, `jenis_alamat`, `status_bantuan`) | `enum` | Domain nilai kecil dan stabil; perubahan nilai memerlukan ALTER, jadi nilai yang mudah berkembang (agama, pekerjaan, pendidikan, jenis bantuan) memakai `varchar`. |
| Teks bebas (`status_yatim_piatu`, `penghasilan`, `jenjang_asal`) | `varchar` | Mengikuti sumber SPMB; kamus dapat dinormalisasi kemudian. |

### 6.2 Kebijakan nullable

| Kategori | Kebijakan |
| --- | --- |
| Data tidak diketahui | Simpan `NULL`. Jangan mengisi string kosong, `'0'`, atau nilai default palsu. |
| Identitas wajib | `ms_siswa.nama_siswa` NOT NULL. Kolom identitas lain nullable karena data SPMB/manual dapat belum lengkap. |
| Status terkini | `ms_siswa.status_siswa` NOT NULL DEFAULT `'AKTIF'` agar insert legacy tidak gagal dan 482 siswa existing dapat di-backfill `'AKTIF'`. |
| Jenis kelamin | Rekomendasi `NULL DEFAULT NULL` agar siswa dengan JK belum diketahui tidak dipaksa menjadi `'Laki-Laki'`; alternatif mempertahankan NOT NULL dibahas di Bagian 12 dan 16. |
| Flag | `is_utama`, `is_aktif`, `is_kontak_utama` NOT NULL dengan default 0/1. |
| Status bantuan | `NULL` bila tidak diketahui; tidak boleh diasumsikan dari SPMB tanpa persetujuan. |
| Tanggal pemeriksaan | `NULL` untuk data SPMB yang tidak menyediakan tanggal pemeriksaan. |
| Kolom legacy | Tetap nullable seperti kondisi existing. |

### 6.3 Soft delete dan timestamp

| Tabel | `created_at`/`updated_at` | `deleted_at` (SoftDeletes) | Alasan |
| --- | --- | --- | --- |
| `ms_siswa` | Ya | Ya (existing) | Soft delete untuk kesalahan input; bukan status keluar. |
| `ms_penempatan_siswa` | Ya | Ya (existing) | Existing; perlu penanganan khusus dengan unique constraint. |
| `ms_biodata_siswa` | Ya | Tidak | Profil 1:1 mengikuti siklus `ms_siswa`. |
| `ms_kesehatan_siswa` | Ya | Tidak | Profil 1:1 sensitif; koreksi mengubah baris. |
| `ms_alamat_siswa` | Ya | Ya | Riwayat alamat; koreksi dapat di-soft delete. |
| `ms_keluarga_siswa` | Ya | Ya | Riwayat keluarga/wali. |
| `ms_pemeriksaan_kesehatan_siswa` | Ya | Ya | Koreksi hasil pemeriksaan. |
| `ms_pendidikan_siswa` | Ya | Ya | Riwayat pendidikan. |
| `ms_bantuan_siswa` | Ya | Ya | Riwayat bantuan. |
| `ms_riwayat_penempatan_siswa` | Ya | Ya | Audit; koreksi tidak menghapus jejak fisik. |
| `ms_riwayat_status_siswa` | Ya | Ya | Audit status. |

### 6.4 Charset, collation, dan mesin

- Semua tabel baru: `ENGINE=InnoDB`, `CHARSET=utf8mb4`, `COLLATE=utf8mb4_unicode_ci` mengikuti tabel existing **[F]**.
- Tidak menggunakan `JSON` untuk kolom yang perlu difilter/di-join; biodata tetap kolom eksplisit.
- Tidak ada trigger database yang disarankan pada tahap awal; sinkronisasi mirror dan riwayat dilakukan di layer aplikasi/service dalam transaksi.

---

## 7. Relasi Antar Tabel

### 7.1 Relasi baru antar tabel MDS

| Induk | Anak | Kardinalitas | FK | Arti |
| --- | --- | --- | --- | --- |
| `ms_siswa` | `ms_biodata_siswa` | 1 : 0..1 | `ms_biodata_siswa.ms_siswa_id` | Profil umum satu baris per siswa. |
| `ms_siswa` | `ms_kesehatan_siswa` | 1 : 0..1 | `ms_kesehatan_siswa.ms_siswa_id` | Kondisi kesehatan terkini. |
| `ms_siswa` | `ms_alamat_siswa` | 1 : 0..N | `ms_alamat_siswa.ms_siswa_id` | Alamat domisili/KK/lainnya. |
| `ms_siswa` | `ms_keluarga_siswa` | 1 : 0..N | `ms_keluarga_siswa.ms_siswa_id` | Anggota keluarga/wali. |
| `ms_siswa` | `ms_pemeriksaan_kesehatan_siswa` | 1 : 0..N | `ms_pemeriksaan_kesehatan_siswa.ms_siswa_id` | Pemeriksaan fisik berkala. |
| `ms_siswa` | `ms_pendidikan_siswa` | 1 : 0..N | `ms_pendidikan_siswa.ms_siswa_id` | Pendidikan asal/sebelumnya. |
| `ms_siswa` | `ms_bantuan_siswa` | 1 : 0..N | `ms_bantuan_siswa.ms_siswa_id` | Bantuan yang pernah diterima. |
| `ms_siswa` | `ms_penempatan_siswa` | 1 : 0..N | `ms_penempatan_siswa.ms_siswa_id` | Penempatan per tahun ajar (idealnya satu per tahun). |
| `ms_siswa` | `ms_riwayat_status_siswa` | 1 : 0..N | `ms_riwayat_status_siswa.ms_siswa_id` | Riwayat status siswa. |
| `ms_penempatan_siswa` | `ms_riwayat_penempatan_siswa` | 1 : 0..N | `ms_riwayat_penempatan_siswa.ms_penempatan_siswa_id` | Audit perubahan penempatan. |
| `ms_siswa` | `ms_riwayat_penempatan_siswa` | 1 : 0..N | `ms_riwayat_penempatan_siswa.ms_siswa_id` | Denormalisasi untuk query per siswa; harus konsisten dengan penempatan. |
| `ms_kelas` | `ms_penempatan_siswa` | 1 : 0..N | `ms_penempatan_siswa.ms_kelas_id` | Kelas penempatan. |
| `ms_jenjang` | `ms_penempatan_siswa` | 1 : 0..N | `ms_penempatan_siswa.ms_jenjang_id` | Jenjang penempatan. |
| `ms_tahun_ajar` | `ms_penempatan_siswa` | 1 : 0..N | `ms_penempatan_siswa.ms_tahun_ajar_id` | Tahun ajar penempatan. |
| `ms_pengguna` | `ms_penempatan_siswa` | 1 : 0..N | `ms_penempatan_siswa.ms_pengguna_id` | Petugas pembuat/perubah penempatan (nullable). |
| `ms_pengguna` | `ms_pemeriksaan_kesehatan_siswa` | 1 : 0..N | `ms_pemeriksaan_kesehatan_siswa.ms_pengguna_id` | Petugas pencatat (nullable). |
| `ms_pengguna` | `ms_riwayat_penempatan_siswa` | 1 : 0..N | `ms_riwayat_penempatan_siswa.ms_pengguna_id` | Petugas perubahan (nullable). |
| `ms_pengguna` | `ms_riwayat_status_siswa` | 1 : 0..N | `ms_riwayat_status_siswa.ms_pengguna_id` | Petugas perubahan status (nullable). |
| `ms_siswa` | `ppdb_pendaftaran` | 0..1 : 0..N | `ppdb_pendaftaran.ms_siswa_id` | Tautan hasil konversi SPMB (nullable, saat ini 0 terisi). |

### 7.2 Relasi legacy yang dipertahankan

| Relasi | Kardinalitas | Status |
| --- | --- | --- |
| `ms_penempatan_siswa.ms_penempatan_siswa_id` ke `ms_tagihan_siswa`, `ms_transaksi_tagihan_siswa`, `ms_keranjang_tagihan_siswa`, `ms_penempatan_ekstrakurikuler`, `ms_transaksi_tabungan`, `ms_transaksi_edupay`, `ms_presensi_siswa` | 1 : 0..N | **[F]** existing; tidak diubah. |
| `ms_siswa.ms_siswa_id` ke `ms_educard`, `gtk_pemesanan`, `ms_presensi_siswa` | 1 : 0..N/1 | **[F]** existing; tidak diubah. |
| `user_id` + `user_type='siswa'` pada `ms_saldo_tabungan`, `ms_transaksi_tabungan`, `ms_saldo_edupay`, `ms_transaksi_edupay`, `ms_keranjang_kantin`, `ms_transaksi_kantin` | 1 : 0..N/1 | **[F]** polimorfik; tidak diubah. |

### 7.3 Relasi yang belum dijadikan FK

| Relasi | Alasan belum FK |
| --- | --- |
| Tabel Keuangan/Ekstrakurikuler/Gtk ke `ms_penempatan_siswa` / `ms_siswa` | Di luar lingkup MDS inti; tipe sebagian sudah cocok, tetapi penambahan FK dapat memblokir alur hapus/cleanup yang ada. Perlu tahap terpisah. |
| `ms_transaksi_edupay.ms_penempatan_siswa_id` | Tipe live `bigint` (signed) sedangkan target `bigint unsigned`; harus diubah dulu sebelum FK. |
| Polimorfik `user_id` + `user_type` | Tidak dapat dibuat FK tunggal karena menunjuk ke beberapa tabel. |
| Modul dormant | Tidak diaktifkan; perubahan FK bersamaan menambah risiko tanpa kebutuhan aktif. |

---

## 8. Primary Key, Foreign Key, Index, Unique Constraint

### 8.1 Primary key

| Tabel | Primary key | Tipe |
| --- | --- | --- |
| `ms_siswa` | `ms_siswa_id` | `bigint unsigned` AUTO_INCREMENT |
| `ms_biodata_siswa` | `ms_siswa_id` | `bigint unsigned` (PK = FK) |
| `ms_alamat_siswa` | `ms_alamat_siswa_id` | `bigint unsigned` AUTO_INCREMENT |
| `ms_keluarga_siswa` | `ms_keluarga_siswa_id` | `bigint unsigned` AUTO_INCREMENT |
| `ms_kesehatan_siswa` | `ms_siswa_id` | `bigint unsigned` (PK = FK) |
| `ms_pemeriksaan_kesehatan_siswa` | `ms_pemeriksaan_kesehatan_siswa_id` | `bigint unsigned` AUTO_INCREMENT |
| `ms_pendidikan_siswa` | `ms_pendidikan_siswa_id` | `bigint unsigned` AUTO_INCREMENT |
| `ms_bantuan_siswa` | `ms_bantuan_siswa_id` | `bigint unsigned` AUTO_INCREMENT |
| `ms_penempatan_siswa` | `ms_penempatan_siswa_id` | `bigint unsigned` AUTO_INCREMENT |
| `ms_riwayat_penempatan_siswa` | `ms_riwayat_penempatan_siswa_id` | `bigint unsigned` AUTO_INCREMENT |
| `ms_riwayat_status_siswa` | `ms_riwayat_status_siswa_id` | `bigint unsigned` AUTO_INCREMENT |

### 8.2 Kecocokan tipe untuk foreign key (fakta live + aksi)

| Kolom FK | Tipe live | Referensi | Tipe PK referensi | Status | Aksi |
| --- | --- | --- | --- | --- | --- |
| `ms_penempatan_siswa.ms_siswa_id` | `bigint unsigned` | `ms_siswa.ms_siswa_id` | `bigint unsigned` | Cocok **[F]** | Tambah FK. |
| `ms_penempatan_siswa.ms_kelas_id` | `bigint unsigned` | `ms_kelas.ms_kelas_id` | `int unsigned` | **Tidak cocok [F]** | Alter ke `int unsigned`. |
| `ms_penempatan_siswa.ms_tahun_ajar_id` | `bigint unsigned` | `ms_tahun_ajar.ms_tahun_ajar_id` | `int unsigned` | **Tidak cocok [F]** | Alter ke `int unsigned`. |
| `ms_penempatan_siswa.ms_jenjang_id` | `bigint unsigned` | `ms_jenjang.ms_jenjang_id` | `int unsigned` | **Tidak cocok [F]** | Alter ke `int unsigned`. |
| `ms_penempatan_siswa.ms_pengguna_id` | `varchar(50)` | `ms_pengguna.ms_pengguna_id` | `bigint unsigned` | **Tidak cocok [F]** | Alter ke `bigint unsigned NULL`; backfill `'7'` ke `7`; nilai non-numerik/tidak ditemukan menjadi `NULL` + log. |
| `ms_pendidikan_siswa.ms_siswa_id` | baru `bigint unsigned` | `ms_siswa.ms_siswa_id` | `bigint unsigned` | Cocok | FK. |
| Semua `ms_*_siswa.ms_siswa_id` baru | baru `bigint unsigned` | `ms_siswa.ms_siswa_id` | `bigint unsigned` | Cocok | FK. |
| `ms_pemeriksaan_kesehatan_siswa.ms_pengguna_id` | baru `bigint unsigned` | `ms_pengguna.ms_pengguna_id` | `bigint unsigned` | Cocok | FK. |
| `ms_riwayat_penempatan_siswa.ms_pengguna_id` | baru `bigint unsigned` | `ms_pengguna.ms_pengguna_id` | `bigint unsigned` | Cocok | FK. |
| `ms_riwayat_status_siswa.ms_pengguna_id` | baru `bigint unsigned` | `ms_pengguna.ms_pengguna_id` | `bigint unsigned` | Cocok | FK. |
| `ms_pemeriksaan_kesehatan_siswa.ms_tahun_ajar_id` | baru `int unsigned` | `ms_tahun_ajar.ms_tahun_ajar_id` | `int unsigned` | Cocok | FK opsional. |
| `ms_riwayat_penempatan_siswa.ms_kelas_id_sebelum/sesudah` | baru `int unsigned` | `ms_kelas.ms_kelas_id` | `int unsigned` | Cocok | FK opsional ON DELETE SET NULL. |
| `ms_riwayat_penempatan_siswa.ms_jenjang_id_sebelum/sesudah` | baru `int unsigned` | `ms_jenjang.ms_jenjang_id` | `int unsigned` | Cocok | FK opsional ON DELETE SET NULL. |
| `ms_riwayat_penempatan_siswa.ms_tahun_ajar_id_sebelum/sesudah` | baru `int unsigned` | `ms_tahun_ajar.ms_tahun_ajar_id` | `int unsigned` | Cocok | FK opsional ON DELETE SET NULL. |
| `ppdb_pendaftaran.ms_siswa_id` | `bigint unsigned` nullable | `ms_siswa.ms_siswa_id` | `bigint unsigned` | Cocok **[F]** | Tambah index; FK opsional ON DELETE SET NULL. |
| `ppdb_pendaftaran.converted_by` | baru `bigint unsigned` nullable | `ms_pengguna.ms_pengguna_id` | `bigint unsigned` | Cocok | FK opsional ON DELETE SET NULL. |
| `ms_transaksi_edupay.ms_penempatan_siswa_id` | `bigint` (signed) | `ms_penempatan_siswa.ms_penempatan_siswa_id` | `bigint unsigned` | **Tidak cocok [F]** | Bukan bagian FK MDS awal; catat untuk tahap lanjutan. |
| `ms_educard.ms_siswa_id`, `gtk_pemesanan.ms_siswa_id`, `ms_presensi_siswa.ms_siswa_id` | `bigint unsigned` | `ms_siswa.ms_siswa_id` | `bigint unsigned` | Cocok **[F]** | FK ditunda ke tahap lanjutan. |

### 8.3 Foreign key dan perilaku ON DELETE/ON UPDATE

| Tabel anak | Kolom | Referensi | ON DELETE | ON UPDATE | Alasan |
| --- | --- | --- | --- | --- | --- |
| `ms_biodata_siswa` | `ms_siswa_id` | `ms_siswa` | CASCADE | RESTRICT | Profil 1:1 ikut terhapus jika siswa dihapus permanen (jarang; aplikasi memakai soft delete). |
| `ms_kesehatan_siswa` | `ms_siswa_id` | `ms_siswa` | CASCADE | RESTRICT | Profil 1:1 sensitif. |
| `ms_alamat_siswa` | `ms_siswa_id` | `ms_siswa` | CASCADE | RESTRICT | Data profil. |
| `ms_keluarga_siswa` | `ms_siswa_id` | `ms_siswa` | CASCADE | RESTRICT | Data profil. |
| `ms_pemeriksaan_kesehatan_siswa` | `ms_siswa_id` | `ms_siswa` | CASCADE | RESTRICT | Riwayat kesehatan siswa. |
| `ms_pendidikan_siswa` | `ms_siswa_id` | `ms_siswa` | CASCADE | RESTRICT | Data profil/riwayat pendidikan. |
| `ms_bantuan_siswa` | `ms_siswa_id` | `ms_siswa` | CASCADE/RESTRICT **[A]** | RESTRICT | Rekomendasi CASCADE untuk konsistensi profil; RESTRICT jika bantuan dianggap dokumen audit. Keputusan Bagian 16. |
| `ms_penempatan_siswa` | `ms_siswa_id` | `ms_siswa` | RESTRICT | RESTRICT | Melindungi penempatan dan transaksi keuangan; siswa tidak boleh dihapus permanen jika punya penempatan. |
| `ms_penempatan_siswa` | `ms_kelas_id` | `ms_kelas` | RESTRICT | RESTRICT | Kelas yang masih dipakai tidak boleh dihapus. |
| `ms_penempatan_siswa` | `ms_tahun_ajar_id` | `ms_tahun_ajar` | RESTRICT | RESTRICT | Tahun ajar yang masih dipakai tidak boleh dihapus. |
| `ms_penempatan_siswa` | `ms_jenjang_id` | `ms_jenjang` | RESTRICT | RESTRICT | Jenjang yang masih dipakai tidak boleh dihapus. |
| `ms_penempatan_siswa` | `ms_pengguna_id` | `ms_pengguna` | SET NULL | RESTRICT | Riwayat penempatan tetap ada walau user dihapus; kolom nullable. |
| `ms_riwayat_penempatan_siswa` | `ms_penempatan_siswa_id` | `ms_penempatan_siswa` | RESTRICT | RESTRICT | Audit penempatan dilindungi. |
| `ms_riwayat_penempatan_siswa` | `ms_siswa_id` | `ms_siswa` | RESTRICT | RESTRICT | Audit siswa dilindungi. |
| `ms_riwayat_penempatan_siswa` | `ms_pengguna_id` | `ms_pengguna` | SET NULL | RESTRICT | Atribusi petugas opsional. |
| `ms_riwayat_penempatan_siswa` | `ms_kelas_id_sebelum/sesudah`, `ms_jenjang_id_sebelum/sesudah`, `ms_tahun_ajar_id_sebelum/sesudah` | master masing-masing | SET NULL | RESTRICT | Audit tetap ada; referensi master nullable. |
| `ms_riwayat_status_siswa` | `ms_siswa_id` | `ms_siswa` | RESTRICT | RESTRICT | Audit status dilindungi. |
| `ms_riwayat_status_siswa` | `ms_pengguna_id` | `ms_pengguna` | SET NULL | RESTRICT | Atribusi petugas opsional. |
| `ms_pemeriksaan_kesehatan_siswa` | `ms_pengguna_id` | `ms_pengguna` | SET NULL | RESTRICT | Atribusi petugas opsional. |
| `ms_pemeriksaan_kesehatan_siswa` | `ms_tahun_ajar_id` | `ms_tahun_ajar` | SET NULL | RESTRICT | Opsional. |
| `ppdb_pendaftaran` | `ms_siswa_id` | `ms_siswa` | SET NULL | RESTRICT | Arsip pendaftaran tetap ada walau siswa dihapus permanen (opsional; alternatif RESTRICT). |
| `ppdb_pendaftaran` | `converted_by` | `ms_pengguna` | SET NULL | RESTRICT | Audit konversi. |

### 8.4 Unique constraint

| Tabel | Unique | Kolom | Catatan |
| --- | --- | --- | --- |
| `ms_siswa` | `ms_siswa_nisn_unique` | `nisn` | Existing **[F]**. NULL boleh banyak; NISN valid 10 digit. |
| `ms_siswa` | `ms_siswa_nik_unique` (target) | `nik` | Rekomendasi unique nullable. Tambahkan **setelah** data bersih; tahap awal cukup index biasa. |
| `ms_penempatan_siswa` | `ms_penempatan_siswa_siswa_tahun_unique` | `(ms_siswa_id, ms_tahun_ajar_id)` | Satu penempatan per siswa per tahun ajar. Data saat ini 0 duplikat **[F]**. Perlu perhatian soft delete (lihat 8.6). |
| `ms_biodata_siswa` | Primary key | `ms_siswa_id` | Menjamin 1:1. |
| `ms_kesehatan_siswa` | Primary key | `ms_siswa_id` | Menjamin 1:1. |

Catatan:
- **NIK tidak unik di `ms_keluarga_siswa`** karena satu orang tua dapat memiliki beberapa anak di sekolah yang sama.
- **`no_kk` tidak unik** karena saudara kandung berbagi KK.
- Tidak ada unique pada `ms_alamat_siswa`, `ms_keluarga_siswa`, `ms_pendidikan_siswa`, `ms_bantuan_siswa`, `ms_pemeriksaan_kesehatan_siswa`; keunikan aktif diatur aplikasi (kecuali opsi generated column di 8.6).
- `ppdb_pendaftaran.ms_siswa_id`: index dulu; unique hanya jika bisnis memastikan satu siswa maksimal satu pendaftaran (Bagian 16).

### 8.5 Index

| Tabel | Index yang disarankan | Tujuan |
| --- | --- | --- |
| `ms_siswa` | `INDEX (status_siswa)` | Filter siswa aktif/nonaktif. |
| `ms_siswa` | `INDEX (nama_siswa)` atau `INDEX (nama_siswa, tanggal_lahir)` | Pencarian dan pra-cek duplikasi nama+TTL. |
| `ms_siswa` | `INDEX (nik)` (lalu unique bila disetujui) | Pra-cek dedup NIK. |
| `ms_penempatan_siswa` | `UNIQUE (ms_siswa_id, ms_tahun_ajar_id)` | Mencegah penempatan ganda per tahun; leftmost mendukung FK `ms_siswa_id`. |
| `ms_penempatan_siswa` | `INDEX (ms_kelas_id)`, `INDEX (ms_tahun_ajar_id)`, `INDEX (ms_jenjang_id)`, `INDEX (ms_pengguna_id)` | Mendukung FK dan query per kelas/tahun/jenjang/petugas. |
| `ms_penempatan_siswa` | `INDEX (ms_kelas_id, ms_tahun_ajar_id)` (opsional) | Daftar siswa per kelas-tahun. |
| `ms_alamat_siswa` | `INDEX (ms_siswa_id, jenis_alamat, is_aktif)` | Alamat aktif per siswa; leftmost mendukung FK `ms_siswa_id`. |
| `ms_keluarga_siswa` | `INDEX (ms_siswa_id, hubungan, is_aktif)` | Keluarga aktif per siswa; mendukung FK. |
| `ms_pemeriksaan_kesehatan_siswa` | `INDEX (ms_siswa_id, tanggal_pemeriksaan)`; `INDEX (ms_pengguna_id)`; `INDEX (ms_tahun_ajar_id)` | Riwayat pemeriksaan dan FK. |
| `ms_pendidikan_siswa` | `INDEX (ms_siswa_id, tahun_lulus)` | Riwayat pendidikan dan FK. |
| `ms_bantuan_siswa` | `INDEX (ms_siswa_id, status_bantuan)` | Bantuan aktif/riwayat dan FK. |
| `ms_riwayat_penempatan_siswa` | `INDEX (ms_siswa_id, tanggal_perubahan)`, `INDEX (ms_penempatan_siswa_id)`, `INDEX (ms_pengguna_id)` | Audit per siswa/penempatan; FK. |
| `ms_riwayat_penempatan_siswa` | Index pada kolom `master_id_sebelum/sesudah` yang ber-FK (MySQL membutuhkannya; dapat dibuat otomatis saat FK) | Mendukung FK. |
| `ms_riwayat_status_siswa` | `INDEX (ms_siswa_id, tanggal_efektif)`, `INDEX (ms_pengguna_id)` | Audit status dan FK. |
| `ppdb_pendaftaran` | `INDEX (ms_siswa_id)` (tetap meski tanpa FK), `INDEX (converted_by)` | Mencari hasil konversi; mendukung FK. |

### 8.6 Soft delete dan unique

- **Risiko:** `UNIQUE (ms_siswa_id, ms_tahun_ajar_id)` akan menolak insert baru jika baris penempatan lama di-soft-delete (karena `deleted_at` tidak dibuang dari index). Solusi yang direkomendasikan: aplikasi selalu mencari `withTrashed()` untuk `(ms_siswa_id, ms_tahun_ajar_id)` saat membuat penempatan; jika ada baris terhapus, restore/update baris itu alih-alih insert baru. Alternatif teknis MySQL 8.4: kolom generated `aktif_ref` (`CASE WHEN deleted_at IS NULL THEN CONCAT(ms_siswa_id, '-', ms_tahun_ajar_id) END`) dengan unique index pada kolom tersebut sehingga hanya baris aktif yang unik. Opsi alternatif ini perlu diuji sebelum dipakai.
- **Pola serupa untuk alamat aktif:** `UNIQUE (ms_siswa_id, jenis_alamat, aktif_ref)` dengan generated column untuk alamat `is_aktif=1`; atau cukup guard aplikasi. Rekomendasi awal: index + guard aplikasi; generated unique hanya untuk penempatan jika diinginkan.
- **Data existing:** 0 penempatan soft-deleted **[F]**, sehingga penambahan unique tidak gagal karena baris terhapus.

### 8.7 Urutan pembuatan constraint

1. Pra-cek data: orphan, duplikat, nilai non-numerik `ms_pengguna_id`, nilai di luar `int unsigned`.
2. Alter tipe kolom `ms_penempatan_siswa` (`ms_kelas_id`, `ms_tahun_ajar_id`, `ms_jenjang_id` ke `int unsigned`; `ms_pengguna_id` ke `bigint unsigned NULL` + backfill).
3. Tambah index dan unique pada `ms_penempatan_siswa`.
4. Tambah FK `ms_penempatan_siswa` ke `ms_siswa`, `ms_kelas`, `ms_jenjang`, `ms_tahun_ajar`, `ms_pengguna`.
5. Buat tabel profil/riwayat tanpa FK, isi struktur; lalu tambah FK internal (atau langsung dengan FK karena tipe sudah benar).
6. Tambah kolom audit + index pada `ppdb_pendaftaran`; FK `ms_siswa_id` dan `converted_by` opsional.
7. Jangan menambah FK tabel legacy/keuangan/dormant pada tahap MDS awal.

---

## 9. Desain Status Siswa

### 9.1 Evaluasi pendekatan

| Pendekatan | Kelebihan | Kekurangan | Rekomendasi |
| --- | --- | --- | --- |
| Kolom `status_siswa` saja di `ms_siswa` | Query cepat, sederhana, kompatibel dengan daftar siswa | Tidak ada riwayat, alasan, tanggal efektif, nomor berkas | Tidak cukup sendiri. |
| Tabel riwayat saja | Audit lengkap | Query status terkini harus agregasi/join; rawan inkonsisten | Tidak cukup sendiri. |
| **Kombinasi `ms_siswa.status_siswa` + `ms_riwayat_status_siswa`** | Query cepat + audit lengkap; status terkini selalu bisa diverifikasi | Perlu transaksi aplikasi untuk menjaga sinkronisasi | **Direkomendasikan**. |

### 9.2 Nilai status siswa

| Status | Arti | Pemicu utama | Status berikutnya yang wajar |
| --- | --- | --- | --- |
| `CALON` | Sudah terdaftar sebagai siswa hasil konversi SPMB tetapi belum memiliki penempatan/kelas aktif | Konversi SPMB tanpa penempatan (jika penempatan ditunda) | `AKTIF` setelah penempatan dibuat; `KELUAR`/`NONAKTIF` jika batal. |
| `AKTIF` | Siswa aktif bersekolah/memiliki penempatan berlaku | Siswa baru manual/import dengan penempatan; aktivasi `CALON` | `LULUS`, `PINDAH`, `KELUAR`, `NONAKTIF`. |
| `LULUS` | Telah menyelesaikan jenjang | Proses kelulusan | Final (koreksi hanya via audit). |
| `PINDAH` | Mutasi ke sekolah/lembaga lain | Surat pindah | Final (dapat kembali `AKTIF` jika batal pindah, dengan riwayat baru). |
| `KELUAR` | Berhenti sekolah/putus sekolah | Permohonan/berhenti | Final; dapat kembali `AKTIF` bila mendaftar lagi (riwayat baru). |
| `NONAKTIF` | Tidak aktif karena alasan lain (mis. cuti, ditangguhkan, data tidak valid) | Keputusan admin | `AKTIF` atau status lain sesuai keputusan. |

Catatan:
- **[A]** `CALON` disarankan jika konversi SPMB dapat menghasilkan siswa tanpa penempatan. Jika konversi selalu membuat penempatan sekaligus, siswa dapat langsung `AKTIF` dan `CALON` tidak perlu dipakai (tetap divalidasi di enum untuk fleksibilitas).
- Status siswa **tidak dicampur** dengan status penempatan atau `deleted_at`. Pindah kelas tidak mengubah `status_siswa`. Soft delete hanya untuk koreksi data, bukan keluar/pindah.

### 9.3 Aturan transisi dan integritas

1. Setiap perubahan status wajib dalam satu transaksi: update `ms_siswa.status_siswa`, `ms_siswa.status_berlaku_sejak`, lalu insert `ms_riwayat_status_siswa` (`status_sebelum`, `status_sesudah`, `tanggal_efektif`, `alasan`, `nomor_berkas`, `ms_pengguna_id`).
2. Untuk siswa baru: insert `ms_siswa` dengan status awal (`AKTIF` jika langsung ditempatkan; `CALON` jika belum) + insert riwayat status awal (`status_sebelum = NULL`).
3. `deleted_at` tidak boleh dipakai untuk menandai lulus/pindah/keluar.
4. Daftar siswa aktif sebaiknya memakai `status_siswa = 'AKTIF'` dan (bila perlu) penempatan pada tahun ajar berjalan. Modul Keuangan/Gtk existing tetap dapat memakai relasi penempatan/siswa tanpa perubahan.
5. Backfill 482 siswa existing: `status_siswa = 'AKTIF'`; `status_berlaku_sejak = DATE(COALESCE(created_at, CURRENT_DATE))` **[A]**; insert riwayat awal (`status_sebelum = NULL`, `status_sesudah = 'AKTIF'`, `tanggal_efektif` sama, `alasan = 'Backfill data awal'`).
6. Perubahan status tidak menghapus penempatan, tagihan, tabungan, EduPay, atau riwayat lain.
7. Status `LULUS`/`PINDAH`/`KELUAR` menjadi dasar pengecualian dari daftar aktif; laporan keuangan historis tetap mengakses transaksi lama.

### 9.4 Diagram transisi (ringkas)

```mermaid
stateDiagram-v2
    [*] --> CALON: konversi SPMB tanpa penempatan
    [*] --> AKTIF: siswa manual/import dengan penempatan
    CALON --> AKTIF: penempatan dibuat
    CALON --> KELUAR: batal/daftar ulang
    CALON --> NONAKTIF: data tidak dilanjutkan
    AKTIF --> LULUS
    AKTIF --> PINDAH
    AKTIF --> KELUAR
    AKTIF --> NONAKTIF
    NONAKTIF --> AKTIF
    PINDAH --> AKTIF: batal pindah (riwayat baru)
    KELUAR --> AKTIF: daftar kembali (riwayat baru)
```

---

## 10. Desain Riwayat Penempatan

### 10.1 Evaluasi dua pendekatan

| Pendekatan | Model data | Kelebihan | Kekurangan / risiko | Keputusan |
| --- | --- | --- | --- | --- |
| **A. Satu penempatan per siswa per tahun + tabel audit** | `ms_penempatan_siswa` unik `(ms_siswa_id, ms_tahun_ajar_id)`; pindah kelas mengubah baris yang sama; perubahan dicatat di `ms_riwayat_penempatan_siswa` | ID penempatan stabil untuk tagihan/transaksi; laporan Keuangan tidak double-count; `Promote` existing sudah membuat baris tahun berikut; `Change` existing sudah update in-place; perubahan relatif kecil | Riwayat kelas tidak terbaca dari `ms_penempatan_siswa` sendiri; harus join tabel audit | **Direkomendasikan** |
| **B. Beberapa baris penempatan per tahun** | Setiap pindah kelas membuat baris `ms_penempatan_siswa` baru; baris lama di-soft-delete/ditutup | Riwayat kelas langsung terlihat di tabel penempatan | Query Keuangan/laporan yang menjumlah per tahun berisiko menghitung siswa ganda; tagihan baru harus memilih penempatan aktif; unique per tahun tidak mungkin; soft delete + unique makin kompleks; `Change`/`Promote`/`Import` perlu dirombak | Tidak dipilih untuk tahap ini |
| **C. Hybrid (baris baru untuk perubahan tertentu)** | Contoh: baru untuk pindah jenjang, update untuk pindah kelas | Fleksibel | Aturan tidak konsisten dan sulit diprediksi; beban migrasi data/transaksi tinggi | Tidak disarankan |

**Alasan memilih A:**
- `ms_tagihan_siswa`, `ms_transaksi_tagihan_siswa`, `ms_keranjang_tagihan_siswa`, `ms_penempatan_ekstrakurikuler`, `ms_transaksi_tabungan`, `ms_transaksi_edupay` menaut ke `ms_penempatan_siswa_id`. ID harus stabil dalam tahun yang sama agar transaksi tidak terpecah.
- Laporan Keuangan dan tampilan Akademik mengandalkan relasi siswa → penempatan per tahun ajar.
- Kenaikan kelas sudah menghasilkan baris baru di tahun berikutnya (`Promote`), sehingga riwayat lintas tahun sudah tersimpan di `ms_penempatan_siswa`.
- Kebutuhan audit pindah kelas dalam tahun yang sama dapat dipenuhi tabel riwayat tanpa mengganggu query yang ada.

### 10.2 Perubahan yang dicatat

| Kejadian | Operasi `ms_penempatan_siswa` | Operasi `ms_riwayat_penempatan_siswa` | `jenis_perubahan` |
| --- | --- | --- | --- |
| Siswa baru manual/import | Insert penempatan | Insert riwayat awal | `PENEMPATAN_AWAL` |
| Siswa hasil konversi SPMB dengan penempatan | Insert penempatan | Insert riwayat awal | `PENEMPATAN_AWAL` |
| Kenaikan kelas (tahun ajar berikutnya) | Insert penempatan baru untuk tahun tujuan | Insert riwayat dengan penempatan baru; `kelas/jenjang/tahun` sebelum = tahun asal, sesudah = tahun tujuan | `KENAIKAN_KELAS` |
| Pindah kelas dalam tahun yang sama | Update `ms_kelas_id` pada penempatan yang sama | Insert riwayat dengan kelas sebelum/sesudah | `PINDAH_KELAS` |
| Pindah jenjang dalam tahun yang sama (bila diizinkan) | Update `ms_kelas_id` dan `ms_jenjang_id` pada penempatan yang sama | Insert riwayat dengan jenjang/kelas sebelum/sesudah | `PINDAH_JENJANG` |
| Mutasi masuk dari sekolah lain | Insert penempatan | Insert riwayat awal | `MUTASI_MASUK` |
| Mutasi keluar/keluar | Tidak menghapus penempatan | Insert riwayat penempatan; status siswa diubah | `MUTASI_KELUAR` |
| Koreksi data penempatan | Update baris terkait | Insert riwayat dengan nilai sebelum/sesudah | `KOREKSI` |
| Hapus/soft delete siswa (koreksi input) | Soft delete penempatan terkait (existing) | Opsional catat di audit aplikasi; bukan status siswa | — |

### 10.3 Aturan bisnis penempatan

1. **Satu penempatan per `(ms_siswa_id, ms_tahun_ajar_id)`** untuk baris aktif. Soft-deleted row ditangani dengan restore/update (lihat 8.6).
2. **Konsistensi jenjang:** `ms_penempatan_siswa.ms_jenjang_id` harus sama dengan `ms_kelas.ms_jenjang_id`; `ms_kelas.ms_tahun_ajar_id` harus sama dengan `ms_penempatan_siswa.ms_tahun_ajar_id`. Data existing 0 mismatch **[F]**; validasi dilakukan aplikasi/service saat Create/Edit/Promote/Change.
3. **Pindah kelas tidak mengganti `ms_penempatan_siswa_id`**, sehingga tagihan/transaksi yang sudah tertaut tetap valid.
4. **Kenaikan kelas membuat baris baru** untuk tahun ajar tujuan; baris tahun asal dipertahankan. `Promote` existing perlu dipastikan mengambil `ms_jenjang_id` dari kelas tujuan, bukan menyalin jenjang lama; ini bagian implementasi tahap lanjutan.
5. **Penempatan tidak menyimpan status siswa.** Siswa yang keluar/pindah tetap memiliki baris penempatan historis; status ada di `ms_siswa`/`ms_riwayat_status_siswa`.
6. **Setiap penulisan penempatan dan riwayat dalam satu transaksi**; kegagalan riwayat membatalkan perubahan penempatan.
7. **Petugas** (`ms_pengguna_id`) dicatat pada penempatan dan riwayat; nullable untuk data lama.
8. **Riwayat tidak boleh diubah diam-diam**; koreksi riwayat dilakukan dengan soft delete + baris koreksi (`KOREKSI`), bukan update nilai historis tanpa jejak.

### 10.4 Relasi dengan modul lain

- **Keuangan:** tetap memakai `ms_penempatan_siswa_id`; tidak perlu memahami tabel riwayat. Tagihan tahun berjalan tetap satu penempatan per siswa.
- **Akademik:** daftar siswa per kelas/tahun tetap query `ms_penempatan_siswa`; riwayat dipakai untuk halaman detail/audit.
- **Ekstrakurikuler:** tetap memakai `ms_penempatan_siswa_id`; pindah kelas tidak memutus ekskul.
- **Gtk:** tetap memakai `ms_siswa_id`; tidak terpengaruh.
- **SPMB:** konversi membuat penempatan awal dan riwayat `PENEMPATAN_AWAL` (atau `MUTASI_MASUK` bila relevan) dalam transaksi yang sama.

---

## 11. Mapping Data SPMB

### 11.1 Prinsip mapping

1. **Hanya pendaftaran berstatus `diterima`** yang boleh dikonversi. Status `draft`, `pengecekan`, `perbaikan` tidak boleh menghasilkan siswa.
2. **Tidak mengarang data:** string kosong/spasi → `NULL`; nilai dummy/invalid tidak dianggap identitas valid; tanggal tidak valid → `NULL` + catat untuk verifikasi.
3. **Satu sumber kebenaran:** setelah konversi, MDS adalah sumber kebenaran; data SPMB tetap menjadi arsip (termasuk berkas dan jawaban) dan dapat ditelusuri lewat `ppdb_pendaftaran.ms_siswa_id`.
4. **No auto-merge:** jika calon cocok dengan siswa existing, proses berhenti dan meminta keputusan admin; jangan menggabungkan ID siswa yang sudah punya transaksi/Gtk.
5. **Idempoten:** konversi berulang tidak membuat siswa baru.

### 11.2 Matriks mapping detail

#### Identitas siswa

| Sumber SPMB | Tujuan MDS | Transformasi | Catatan |
| --- | --- | --- | --- |
| `ppdb_calon_siswa.nama_siswa` | `ms_siswa.nama_siswa` | `trim`; uppercase oleh mutator; wajib tidak kosong | Jika kosong, konversi gagal validasi. |
| `ppdb_calon_siswa.nama_panggilan` | `ms_siswa.nama_panggilan` | `trim`; kosong → `NULL` | |
| `ppdb_calon_siswa.nisn` | `ms_siswa.nisn` | `trim`; kosong/dummy/bukan 10 digit → `NULL`; valid → simpan | Lihat Bagian 12.1. |
| `ppdb_calon_siswa.nik` | `ms_siswa.nik` | `trim`; kosong → `NULL`; validasi 16 digit; tidak valid → `NULL` + catat | Nilai asli tetap di arsip SPMB. |
| `ppdb_calon_siswa.no_kk` | `ms_siswa.no_kk` | `trim`; kosong → `NULL` | |
| `ppdb_calon_siswa.tempat_lahir` | `ms_siswa.tempat_lahir` | `trim`; kosong → `NULL` | |
| `ppdb_calon_siswa.tanggal_lahir` | `ms_siswa.tanggal_lahir` | parse `date`; tidak valid → `NULL` | |
| `ppdb_calon_siswa.jenis_kelamin` | `ms_siswa.jenis_kelamin` | langsung (`'Laki-Laki'`/`'Perempuan'` sudah kanonik) | Jika target memakai enum lama, lakukan transformasi (Bagian 12.2). |
| — | `ms_siswa.deskripsi` | `NULL` | Tidak ada sumber SPMB; jangan diisi. |
| — | `ms_siswa.status_siswa` | `'AKTIF'` jika penempatan dibuat; `'CALON'` jika belum | + insert `ms_riwayat_status_siswa`. |

#### Profil umum

| Sumber SPMB | Tujuan MDS | Transformasi |
| --- | --- | --- |
| `ppdb_calon_siswa.agama` | `ms_biodata_siswa.agama` | `trim`; kosong → `NULL` |
| `ppdb_calon_siswa.kewarganegaraan` | `ms_biodata_siswa.kewarganegaraan` | `trim`; kosong → `NULL` |
| `ppdb_calon_siswa.anak_ke` | `ms_biodata_siswa.anak_ke` | langsung; kosong → `NULL` |
| `ppdb_calon_siswa.jumlah_saudara_kandung` | `ms_biodata_siswa.jumlah_saudara_kandung` | langsung; kosong → `NULL` |
| `ppdb_calon_siswa.jumlah_saudara_tiri` | `ms_biodata_siswa.jumlah_saudara_tiri` | langsung; kosong → `NULL` |
| `ppdb_calon_siswa.status_yatim_piatu` | `ms_biodata_siswa.status_yatim_piatu` | `trim`; kosong → `NULL` |
| `ppdb_calon_siswa.cita_cita` | `ms_biodata_siswa.cita_cita` | `trim`; kosong → `NULL` |
| `ppdb_calon_siswa.hobi` | `ms_biodata_siswa.hobi` | `trim`; kosong → `NULL` |
| `ppdb_orangtua.bersedia_orang_tua_asuh` | `ms_biodata_siswa.bersedia_orang_tua_asuh` | `lower`; `'ya'` → `'Ya'`, `'tidak'` → `'Tidak'`, kosong → `NULL` |

#### Alamat

| Sumber SPMB | Tujuan MDS | Transformasi |
| --- | --- | --- |
| `ppdb_alamat.alamat_lengkap` | `ms_alamat_siswa.alamat_lengkap` | `trim`; buat baris `jenis_alamat='DOMISILI'`, `is_utama=1`, `is_aktif=1` jika ada minimal satu field alamat terisi |
| `ppdb_alamat.provinsi` | `ms_alamat_siswa.provinsi` | `trim`; kosong → `NULL` |
| `ppdb_alamat.kabupaten` | `ms_alamat_siswa.kabupaten` | `trim`; kosong → `NULL` |
| `ppdb_alamat.kecamatan` | `ms_alamat_siswa.kecamatan` | `trim`; kosong → `NULL` |
| `ppdb_alamat.kelurahan_desa` | `ms_alamat_siswa.kelurahan_desa` | `trim`; kosong → `NULL` |
| `ppdb_alamat.rt` | `ms_alamat_siswa.rt` | `trim`; kosong → `NULL` |
| `ppdb_alamat.rw` | `ms_alamat_siswa.rw` | `trim`; kosong → `NULL` |
| `ppdb_alamat.kode_pos` | `ms_alamat_siswa.kode_pos` | `trim`; kosong → `NULL` |
| `ppdb_alamat.jenis_tempat_tinggal` | `ms_alamat_siswa.jenis_tempat_tinggal` | `trim`; kosong → `NULL` |
| `ppdb_alamat.jarak_ke_sekolah` | `ms_alamat_siswa.jarak_ke_sekolah` | langsung; kosong → `NULL` |
| `ppdb_alamat.waktu_tempuh_ke_sekolah` | `ms_alamat_siswa.waktu_tempuh_ke_sekolah` | langsung; kosong → `NULL` |
| `ppdb_alamat.moda_transportasi` | `ms_alamat_siswa.moda_transportasi` | `trim`; kosong → `NULL` |
| `ppdb_alamat.alamat_lengkap` | `ms_siswa.alamat` (legacy mirror) | Salin nilai yang sama dengan alamat utama; kosong → `NULL` |
| — | `ms_alamat_siswa.jenis_alamat='KK'` | **Tidak dibuat otomatis** karena SPMB tidak menyediakan alamat KK terpisah; dapat diisi manual kemudian. |

#### Keluarga (ayah/ibu/wali)

| Sumber SPMB (`ppdb_orangtua`) | Tujuan `ms_keluarga_siswa` (`hubungan='AYAH'`) | Transformasi |
| --- | --- | --- |
| `nama_ayah` | `nama` | `trim`; kosong → `NULL` |
| `nik_ayah` | `nik` | `trim`; validasi; kosong/tidak valid → `NULL` + catat |
| `tempat_lahir_ayah` | `tempat_lahir` | `trim` |
| `tanggal_lahir_ayah` | `tanggal_lahir` | parse tanggal |
| `pendidikan_ayah` | `pendidikan` | `trim` |
| `pekerjaan_ayah` | `pekerjaan` | `trim` |
| `penghasilan_ayah` | `penghasilan` | `trim` |
| `telepon_ayah` | `telepon` | `trim`; normalisasi bila perlu |
| `berkebutuhan_khusus_ayah` | `berkebutuhan_khusus` | langsung (`'Ya'`/`'Tidak'`) |
| — | `hubungan` | `'AYAH'` |
| — | `is_kontak_utama` | Sesuai aturan kontak utama (Bagian 11.4). |

| Sumber SPMB (`ppdb_orangtua`) | Tujuan `ms_keluarga_siswa` (`hubungan='IBU'`) | Transformasi |
| --- | --- | --- |
| `nama_ibu` | `nama` | `trim`; kosong → `NULL` |
| `nik_ibu` | `nik` | `trim`; validasi; kosong/tidak valid → `NULL` + catat |
| `tempat_lahir_ibu` | `tempat_lahir` | `trim` |
| `tanggal_lahir_ibu` | `tanggal_lahir` | parse tanggal |
| `pendidikan_ibu` | `pendidikan` | `trim` |
| `pekerjaan_ibu` | `pekerjaan` | `trim` |
| `penghasilan_ibu` | `penghasilan` | `trim` |
| `telepon_ibu` | `telepon` | `trim`; normalisasi bila perlu |
| `berkebutuhan_khusus_ibu` | `berkebutuhan_khusus` | langsung |
| — | `hubungan` | `'IBU'` |
| — | `is_kontak_utama` | Sesuai aturan kontak utama (Bagian 11.4). |

| Sumber SPMB (`ppdb_orangtua`) | Tujuan `ms_keluarga_siswa` (`hubungan='WALI'`) | Transformasi |
| --- | --- | --- |
| `nama_wali` | `nama` | `trim`; baris WALI dibuat hanya jika minimal satu field wali terisi |
| `nik_wali` | `nik` | `trim`; validasi |
| `hubungan_wali` | `hubungan_wali` | `trim` |
| `telepon_wali` | `telepon` | `trim`; normalisasi bila perlu |
| `pekerjaan_wali` | `pekerjaan` | `trim` |
| `penghasilan_wali` | `penghasilan` | `trim` |
| `tempat_lahir_wali` | `tempat_lahir` | `trim` |
| `tanggal_lahir_wali` | `tanggal_lahir` | parse tanggal |
| `berkebutuhan_khusus_wali` | `berkebutuhan_khusus` | langsung |
| — | `pendidikan` | `NULL` (tidak ada di sumber) |
| — | `hubungan` | `'WALI'` |
| `ppdb_orangtua.nama_ayah` | `ms_siswa.nama_ayah` (legacy mirror) | Salin dari ayah; kosong → `NULL` |
| `ppdb_orangtua.nama_ibu` | `ms_siswa.nama_ibu` (legacy mirror) | Salin dari ibu; kosong → `NULL` |
| `ppdb_orangtua.telepon_*` | `ms_siswa.telepon` (legacy mirror) | Lihat aturan kontak utama 11.4. |

#### Kesehatan dan pemeriksaan

| Sumber SPMB | Tujuan MDS | Transformasi |
| --- | --- | --- |
| `ppdb_calon_siswa.berkebutuhan_khusus` | `ms_kesehatan_siswa.berkebutuhan_khusus` | langsung; kosong → `NULL` |
| `ppdb_calon_siswa.penyakit` | `ms_kesehatan_siswa.penyakit` | `trim`; kosong → `NULL` |
| `ppdb_calon_siswa.alergi` | `ms_kesehatan_siswa.alergi` | `trim`; kosong → `NULL` |
| — | `ms_kesehatan_siswa.catatan_khusus` | `NULL` (tidak ada di SPMB) |
| `ppdb_calon_siswa.tinggi_badan` | `ms_pemeriksaan_kesehatan_siswa.tinggi_badan` | langsung; buat baris pemeriksaan awal hanya jika minimal satu dari tinggi/berat/ukuran baju terisi |
| `ppdb_calon_siswa.berat_badan` | `ms_pemeriksaan_kesehatan_siswa.berat_badan` | langsung |
| `ppdb_calon_siswa.ukuran_baju` | `ms_pemeriksaan_kesehatan_siswa.ukuran_baju` | `trim`; kosong → `NULL` |
| — | `ms_pemeriksaan_kesehatan_siswa.tanggal_pemeriksaan` | `NULL` (tidak dikarang); `created_at` mencatat waktu input |
| — | `ms_pemeriksaan_kesehatan_siswa.ms_pengguna_id` | Petugas yang melakukan konversi |

#### Pendidikan asal

| Sumber SPMB (`ppdb_pendidikan`) | Tujuan MDS (`ms_pendidikan_siswa`) | Transformasi |
| --- | --- | --- |
| `asal_sekolah` | `asal_sekolah` | `trim`; buat baris hanya jika minimal satu field pendidikan terisi |
| `npsn_asal_sekolah` | `npsn_asal_sekolah` | `trim` |
| `alamat_asal_sekolah` | `alamat_asal_sekolah` | `trim` |
| `jenjang_asal` | `jenjang_asal` | `trim` |
| `tahun_lulus` | `tahun_lulus` | langsung; kosong → `NULL` |
| `nomor_ijazah` | `nomor_ijazah` | `trim` |

#### Bantuan

| Sumber SPMB | Tujuan MDS | Transformasi |
| --- | --- | --- |
| `ppdb_calon_siswa.penerima_bantuan_sosial` | `ms_bantuan_siswa.jenis_bantuan` | `trim`; buat baris hanya jika `penerima_bantuan_sosial` atau `nomor_bantuan_sosial` terisi |
| `ppdb_calon_siswa.nomor_bantuan_sosial` | `ms_bantuan_siswa.nomor_bantuan` | `trim` |
| — | `ms_bantuan_siswa.status_bantuan` | `NULL` (tidak diketahui; jangan diasumsikan `AKTIF` tanpa persetujuan) |
| — | `ms_bantuan_siswa.penyelenggara`, `tanggal_mulai`, `tanggal_selesai`, `keterangan` | `NULL` (tidak ada di SPMB) |

#### Penempatan dan tautan pendaftaran

| Sumber / masukan | Tujuan MDS | Transformasi / aturan |
| --- | --- | --- |
| `ppdb_periode.ms_jenjang_id` | `ms_penempatan_siswa.ms_jenjang_id` | Bila tersedia; validasi terhadap `ms_jenjang`. |
| — (tidak ada di SPMB) | `ms_penempatan_siswa.ms_kelas_id` | Dipilih admin atau ditentukan aturan penempatan; **tidak boleh dikarang**. |
| — (tidak ada di SPMB) | `ms_penempatan_siswa.ms_tahun_ajar_id` | Dipilih admin/aturan periode ke tahun ajar. |
| — | `ms_penempatan_siswa.ms_pengguna_id` | Petugas yang menjalankan konversi. |
| `ppdb_pendaftaran.ppdb_pendaftaran_id` | Tautan di `ppdb_pendaftaran.ms_siswa_id` | Diisi ID siswa baru setelah insert berhasil. |
| — | `ppdb_pendaftaran.converted_at` | Waktu konversi berhasil. |
| — | `ppdb_pendaftaran.converted_by` | ID petugas konversi. |
| `ppdb_berkas`, `ppdb_jawaban` | Tetap di PPDB | Tidak dimigrasikan ke MDS; akses lewat `ppdb_pendaftaran.ms_siswa_id`. |

### 11.3 Alur konversi idempoten (desain)

1. **Mulai transaksi** (gunakan pola transaksi yang konsisten dengan modul; di kode yang ada `DB::beginTransaction()` lebih umum).
2. **Lock baris pendaftaran** (`SELECT ... FOR UPDATE` pada `ppdb_pendaftaran` berdasarkan `ppdb_pendaftaran_id`).
3. **Validasi status:** hanya `status = 'diterima'` dan `deleted_at IS NULL`; selain itu tolak dengan pesan.
4. **Cek idempoten:** jika `ms_siswa_id IS NOT NULL`, kembalikan ID siswa yang sudah tertaut tanpa membuat data baru.
5. **Muat data calon** dari `ppdb_calon_siswa` (wajib ada); muat alamat, orang tua, pendidikan, bahasa; pastikan field wajib (nama) valid.
6. **Tentukan penempatan:** jenjang dari `ppdb_periode.ms_jenjang_id`; kelas dan tahun ajar dari pilihan admin/aturan. Jika penempatan belum tersedia, boleh membuat profil siswa dengan status `CALON` (sesuai keputusan Bagian 16); jika penempatan tersedia, status `AKTIF`.
7. **Pra-cek deduplikasi:** cari siswa existing berdasarkan NIK valid (prioritas), NISN valid, lalu kombinasi nama+TTL. Jika ditemukan kandidat, **hentikan** dan minta keputusan admin (tautkan ke siswa existing atau tolak). Jangan auto-merge.
8. **Insert data MDS** dalam transaksi: `ms_siswa`; `ms_biodata_siswa`; `ms_alamat_siswa` (jika ada); `ms_keluarga_siswa` (ayah/ibu/wali sesuai data); `ms_kesehatan_siswa` (jika ada data kesehatan); `ms_pemeriksaan_kesehatan_siswa` (jika ada data fisik); `ms_pendidikan_siswa` (jika ada); `ms_bantuan_siswa` (jika ada); `ms_penempatan_siswa` (jika penempatan dipilih); `ms_riwayat_status_siswa` (status awal); `ms_riwayat_penempatan_siswa` (`PENEMPATAN_AWAL`/`MUTASI_MASUK` bila penempatan dibuat).
9. **Isi mirror legacy** pada `ms_siswa` (`alamat`, `nama_ayah`, `nama_ibu`, `telepon`) sesuai aturan 11.4.
10. **Update `ppdb_pendaftaran`:** `ms_siswa_id`, `converted_at`, `converted_by`.
11. **Commit.** Jika ada error, rollback seluruhnya; pendaftaran tetap `diterima` dan `ms_siswa_id` tetap `NULL`.
12. **Panggilan ulang** mengembalikan siswa yang sama (idempoten).

### 11.4 Aturan kontak utama dan mirror legacy [A]

1. Sumber SPMB memiliki tiga telepon: `telepon_ayah`, `telepon_ibu`, `telepon_wali`. Belum ada aturan prioritas di kode existing **[F]**.
2. Rekomendasi: pilih kontak utama dengan urutan `telepon_ibu` → `telepon_ayah` → `telepon_wali` (ibu biasanya kontak utama pendaftaran), atau gunakan field kontak utama yang dipilih admin saat konversi. Tandai baris keluarga terpilih dengan `is_kontak_utama = 1`.
3. `ms_siswa.telepon` (legacy) diisi dari `ms_keluarga_siswa` dengan `is_kontak_utama = 1`; jika tidak ada yang ditandai, gunakan aturan prioritas di atas; jika semua kosong → `NULL`.
4. `ms_siswa.alamat` diisi dari `ms_alamat_siswa` aktif `is_utama = 1` (`alamat_lengkap`). Jika kosong → `NULL`.
5. `ms_siswa.nama_ayah`/`nama_ibu` diisi dari baris `AYAH`/`IBU` aktif. Jika tidak ada → `NULL`.
6. Aturan prioritas ini perlu persetujuan sebelum implementasi (Bagian 16).

### 11.5 Kehilangan data yang dicegah

- Semua field SPMB yang dipetakan di atas memiliki kolom tujuan; tidak ada lagi field penting yang hanya muat di `ms_siswa`.
- `ppdb_berkas` dan `ppdb_jawaban` tetap di PPDB dan dapat ditautkan lewat `ms_siswa_id`.
- `ppdb_jawaban` berisi jawaban dinamis yang tidak diketahui strukturnya; tidak dipetakan ke MDS.

---

## 12. Strategi Normalisasi NISN dan Jenis Kelamin

### 12.1 NISN

**Aturan kanonik:**
- NISN adalah string 10 digit numerik; leading zero dipertahankan (kolom `varchar`, bukan integer).
- `trim` spasi di awal/akhir; ubah string kosong menjadi `NULL`.
- Nilai yang bukan 10 digit numerik atau dummy diperlakukan tidak valid dan **tidak** disimpan sebagai NISN.
- `UNIQUE (nisn)` nullable dipertahankan; MySQL mengizinkan banyak `NULL`.
- Unique constraint menjaga agar dua siswa tidak berbagi NISN valid.

**Nilai dummy yang terdeteksi di SPMB [F]:**

| Nilai | Jumlah di `ppdb_calon_siswa` | Perlakuan |
| --- | --- | --- |
| `0000000000` | 17 | Tidak valid → `NULL` |
| `1234567890` | 2 | Tidak valid → `NULL` |
| Kosong | 123 | `NULL` |
| 10 digit lainnya | 3 sisanya (22 - 17 - 2) **[F]**; validitas isi belum diverifikasi **[A]** | Validasi format; simpan jika valid dan belum dipakai siswa lain. |

**Strategi normalisasi:**
1. Normalisasi di layanan konversi/aplikasi sebelum insert; tidak mengubah data SPMB asli (arsip).
2. Daftar dummy dapat diperluas: pola `0` berulang semua digit, `1234567890`, `1234567891`, dsb. **[A]**; catat nilai yang ditolak untuk tindak lanjut.
3. Validasi format: panjang 10 dan semua digit. Dapat ditambah `CHECK` constraint bila diuji kompatibel dengan MySQL 8.4; rekomendasi awal cukup validasi aplikasi + unique.
4. Sebelum konversi, cek `ms_siswa` existing dengan NISN valid yang sama:
   - Jika sudah ada → jangan insert duplikat; tampilkan kandidat siswa existing; admin memutuskan (kemungkinan anak yang sama).
   - Jika belum → insert.
5. Data existing `ms_siswa.nisn` seluruhnya `NULL` **[F]** → tidak diperlukan backfill/cleanup NISN saat ini.
6. Nilai `NISN` yang ditolak tidak hilang karena tetap tersimpan di `ppdb_calon_siswa.nisn`.

### 12.2 Jenis kelamin

**Nilai kanonik yang direkomendasikan:**
- `'Laki-Laki'`
- `'Perempuan'`

Alasan:
- Sudah dipakai di `ppdb_calon_siswa` dan form/validasi PPDB (`Rule::in(['Laki-Laki', 'Perempuan'])`) **[F]**.
- Menghindari transformasi ganda dan perbedaan penulisan.
- Tidak ditemukan kode PHP yang membandingkan literal `'Laki - Laki'`; Blade hanya menampilkan nilai mentah **[F]**.

**Pemetaan nilai:**

| Nilai sumber/lama | Nilai target | Catatan |
| --- | --- | --- |
| `'Laki - Laki'` | `'Laki-Laki'` | Data existing `ms_siswa` (482 baris) memakai nilai ini **[F]**. |
| `'Laki-Laki'` | `'Laki-Laki'` | Nilai SPMB dan form PPDB. |
| `'Perempuan'` | `'Perempuan'` | Sama di kedua sumber. |
| `'L'` / `'P'` | `'Laki-Laki'` / `'Perempuan'` | Hanya jika muncul di data impor manual; SPMB/siswa tidak memakai format ini (konvensi `L`/`P` ada di `pegawai`, bukan siswa). |
| `''` / `NULL` / tidak dikenal | `NULL` | Jangan diisi asumsi. |

**Strategi migration enum (bertahap, tanpa downtime panjang):**
1. Pra-cek: pastikan semua nilai existing hanya `'Laki - Laki'` dan `'Perempuan'` (482 baris saat ini; 0 nilai lain **[F]**).
2. Perluas enum agar menerima nilai lama dan baru:
   `ENUM('Laki - Laki','Laki-Laki','Perempuan')` (sementara, nullable atau tetap NOT NULL sesuai keputusan).
3. Backfill: `UPDATE ms_siswa SET jenis_kelamin = 'Laki-Laki' WHERE jenis_kelamin = 'Laki - Laki'`.
4. Persempit enum ke `ENUM('Laki-Laki','Perempuan')` dan set nullable/default sesuai keputusan Bagian 16.
5. Perbarui form/validasi/display yang mungkin menampilkan nilai lama; saat ini Blade hanya menampilkan nilai sehingga tampilan otomatis berubah.
6. Uji insert/update siswa, import, relasi, dan laporan setelah perubahan.

**Catatan khusus 482 siswa placeholder [A]:**
- Semua 482 siswa bernilai `'Laki - Laki'` karena default enum, bukan karena data terverifikasi.
- Opsi 1 (mekanis): ikut backfill menjadi `'Laki-Laki'`.
- Opsi 2 (data honesty): set menjadi `NULL` sampai diverifikasi.
- Rekomendasi: **Opsi 2** jika sekolah mengakui 482 baris adalah data placeholder; **Opsi 1** jika sekolah menganggap nilai default memang valid. Keputusan bisnis diperlukan sebelum migration.

**Konsistensi form dan validasi:**
- Gunakan nilai kanonik di semua form baru (bukan label tampilan).
- Validasi inline `Rule::in(['Laki-Laki','Perempuan'])` dengan opsi nullable bila disetujui.
- Jangan menyimpan string kosong; gunakan `NULL`.

---

## 13. Strategi Kompatibilitas Legacy

### 13.1 Kontrak yang tidak boleh diputus

| Kontrak | Pemakai | Strategi |
| --- | --- | --- |
| `ms_siswa_id` (nama kolom, tipe `bigint unsigned`, nilai ID) | `ms_penempatan_siswa`, `ms_educard`, `gtk_pemesanan` (473 baris), `ms_presensi_siswa`, polimorfik `user_id` + `user_type='siswa'`, relasi `Siswa` | Tidak di-rename, tidak di-replace, tidak di-merge otomatis; tetap PK tunggal. |
| `ms_penempatan_siswa_id` (nama, tipe, nilai) | `ms_tagihan_siswa`, `ms_transaksi_tagihan_siswa`, `ms_keranjang_tagihan_siswa`, `ms_penempatan_ekstrakurikuler`, `ms_transaksi_tabungan`, `ms_transaksi_edupay`, `ms_presensi_siswa` | Tidak di-rename/di-replace; pindah kelas dalam tahun yang sama tidak mengganti ID. |
| `user_id` + `user_type='siswa'` | Tabungan, EduPay, SmartCanteen/KoperasiPintar (dormant) | Pola polimorfik dipertahankan; `user_id` tetap berisi `ms_siswa_id`. |
| Nama tabel `ms_siswa`, `ms_penempatan_siswa` | 163 file menyebut `ms_siswa`, 116 file menyebut `ms_penempatan_siswa` **[F]** | Tidak diganti nama. |
| Kolom `ms_siswa.alamat`, `nama_ayah`, `nama_ibu`, `telepon` | Form/listing siswa, import/export, komponen Keuangan/Akademik | Tetap ada sebagai **mirror legacy**; ditulis bersamaan dengan tabel normalisasi dalam transaksi; tidak dihapus pada tahap ini. |
| Relasi Eloquent existing (`ms_penempatan_siswa`, `ms_tagihan_siswa`, `ms_educard`, `ms_saldo_*`, dll.) | 26 file memakai model `Siswa` **[F]** | Tidak diubah nama method/relasinya. Relasi baru ditambahkan secara aditif pada tahap implementasi. |
| `ppdb_pendaftaran.ms_siswa_id` | Relasi `PPDBPendaftaran::ms_siswa()` | Kolom sudah ada; hanya ditambah index/audit; nilai existing tetap. |

### 13.2 Sinkronisasi kolom mirror legacy

| Kolom legacy | Sumber kebenaran baru | Aturan penulisan | Aturan baca masa transisi |
| --- | --- | --- | --- |
| `ms_siswa.alamat` | `ms_alamat_siswa.alamat_lengkap` dari baris `is_utama=1` dan `is_aktif=1` | Tulis di transaksi yang sama saat alamat utama dibuat/diubah; jika alamat utama dihapus/nonaktif, kosongkan atau pindah ke alamat utama lain. | Prioritas: baris alamat utama di `ms_alamat_siswa` → fallback `ms_siswa.alamat` (data lama). |
| `ms_siswa.nama_ayah` | `ms_keluarga_siswa.nama` dengan `hubungan='AYAH'` dan `is_aktif=1` | Tulis bersamaan saat data ayah dibuat/diubah. | Prioritas: tabel keluarga → fallback legacy. |
| `ms_siswa.nama_ibu` | `ms_keluarga_siswa.nama` dengan `hubungan='IBU'` dan `is_aktif=1` | Sama seperti ayah. | Sama. |
| `ms_siswa.telepon` | `ms_keluarga_siswa.telepon` dengan `is_kontak_utama=1` dan `is_aktif=1` | Tulis bersamaan; jika tidak ada kontak utama, ikuti aturan prioritas 11.4. | Sama. |
| `ms_siswa.jenis_kelamin` | `ms_siswa.jenis_kelamin` (kanonik) | Tidak ada tabel turunan; migrasi nilai enum (Bagian 12.2). | Nilai baru `'Laki-Laki'`/`'Perempuan'`/`NULL`. |
| `ms_siswa.status_siswa` | tidak ada mirror | Kolom baru; consumer lama tetap berjalan karena default `'AKTIF'` dan tidak ada kolom wajib baru tanpa default. | Consumer baru memakai `status_siswa`. |

**Backfill data existing:** seluruh `alamat`, `nama_ayah`, `nama_ibu`, `telepon` di 482 siswa adalah `NULL` **[F]**, sehingga tidak ada data legacy yang perlu dipindahkan ke tabel baru dan tidak ada risiko kehilangan nilai. Profil baru akan terisi dari SPMB atau input manual.

### 13.3 Penyesuaian tipe dan struktural pada tabel existing

| Perubahan | Alasan | Kompatibilitas kode | Risiko | Strategi |
| --- | --- | --- | --- | --- |
| `ms_penempatan_siswa.ms_kelas_id`, `ms_tahun_ajar_id`, `ms_jenjang_id`: `bigint unsigned` → `int unsigned` | Menyamakan dengan PK `int unsigned` agar FK valid | Eloquent/PHP tidak membedakan selama nilai dalam rentang; query join tetap berjalan | Nilai di atas batas `int unsigned` akan gagal; data saat ini kecil (21 kelas, tahun ajar 1) **[F]** | Pra-cek `MAX()`; alter dalam maintenance window; backup. |
| `ms_penempatan_siswa.ms_pengguna_id`: `varchar(50)` → `bigint unsigned NULL` | Menyamakan dengan `ms_pengguna.ms_pengguna_id` | Relasi `belongsTo(User)` tetap; perbandingan string/int tidak lagi implisit | Nilai non-numerik/`''`/tidak ditemukan menjadi `NULL`; data saat ini seluruhnya `'7'` dan user id 7 ada **[F]** | Tambah kolom baru sementara atau ubah bertahap: backfill `CAST` untuk nilai valid, verifikasi, lalu swap; log nilai yang gagal. |
| Tambah kolom `ms_siswa.nik`, `no_kk`, `nama_panggilan`, `status_siswa`, `status_berlaku_sejak` | Kebutuhan MDS | Aditif; kolom nullable kecuali `status_siswa` ber-default | Insert existing tanpa kolom baru tetap sukses | Migrasi aditif di Tahap 1. |
| Perlebar `ms_siswa.nama_siswa` ke `varchar(150)` | Mencocokkan sumber SPMB | Aditif; tidak memotong data | Sedikit perubahan metadata | Tahap 1. |
| Ubah enum `jenis_kelamin` | Standardisasi | Tidak ada perbandingan literal di PHP **[F]**; tampilan Blade mengikuti nilai | Data 482 baris berubah; keputusan NULL vs mapping | Tahap 3 (expand → update → shrink). |
| Tambah index/unique/FK `ms_penempatan_siswa` | Integritas | Query existing tidak terpengaruh | FK RESTRICT dapat memblokir delete kelas/tahun/jenjang/siswa yang ada; unique dapat memblokir insert ganda/restore soft delete | Pra-cek, uji alur delete/hapus, tangani `withTrashed`, error handling UI. |
| Tambah kolom `converted_at`, `converted_by` pada `ppdb_pendaftaran` | Audit konversi | Aditif nullable; model `$fillable` perlu diperluas pada tahap implementasi | Tidak ada | Tahap 1. |
| Tabel baru profil/riwayat | Kebutuhan MDS | Tidak memengaruhi kode existing sampai diintegrasikan | Data belum terisi otomatis | Tahap 2 + integrasi Tahap 4. |

### 13.4 Dampak ke alur existing (untuk diperhitungkan saat implementasi nanti)

| Alur | File/komponen kunci | Dampak desain | Catatan kompatibilitas |
| --- | --- | --- | --- |
| Create siswa manual | `Akademik/Siswa/Create` | Perlu menulis status awal, riwayat awal, mirror legacy, opsi profil | Kolom baru nullable/default sehingga alur lama tetap jalan sebelum integrasi. |
| Edit siswa | `Akademik/Siswa/Edit` | Perlu sinkron mirror dari tabel baru; validasi JK/alamat/keluarga | Tanpa integrasi, edit legacy tetap mengubah kolom mirror saja; perlu aturan read precedence agar tidak menimpa data baru. |
| Import siswa | `Akademik/Siswa/Import` | Dedup saat ini hanya nama **[F]**; perlu dedup NIK/NISN/nama+TTL | Desain tidak mengubah import sekarang; catat sebagai perbaikan tahap implementasi. |
| Hapus/BulkDelete siswa | `Akademik/Siswa/Delete`, `BulkDelete` | Guard transaksi/tagihan sudah ada; perlu mempertimbangkan tabel riwayat/bantuan | FK RESTRICT pada penempatan/riwayat mencegah hapus permanen yang tidak sengaja. Soft delete tetap. |
| Kenaikan kelas | `Akademik/PenempatanSiswa/Kelas/Promote` dan `Akademik/Kelas/Promote` | Insert penempatan tahun berikut sudah sesuai desain; perlu riwayat + validasi jenjang dari kelas tujuan | Duplikasi komponen dicatat; desain tidak bergantung pada komponen mana yang dipakai. |
| Pindah kelas | `.../Change` (dua varian) | Update in-place sudah sesuai desain; perlu insert riwayat dalam transaksi | ID penempatan tetap; Keuangan tidak terpengaruh. |
| Hapus kelas/jenjang/tahun ajar | `Akademik/Kelas/Delete`, `Jenjang/Delete`, `TahunAjaran/Delete` | FK RESTRICT dapat menolak delete jika masih dipakai penempatan/riwayat | Perlu pesan validasi; saat ini belum dicek di DB. Uji sebelum FK diaktifkan. |
| Keuangan | `Transaksi*Siswa`, `TagihanSiswa`, laporan | Tidak ada perubahan skema target; tetap memakai `ms_penempatan_siswa_id` dan polimorfik | Tidak boleh ada perubahan pada FK/tipe `ms_penempatan_siswa_id` yang dipakai transaksi. |
| Gtk | `gtk_pemesanan.ms_siswa_id` (473 baris, NOT NULL) | Tidak ada perubahan; dedup/merge siswa berisiko memutus data | Tidak ada auto-merge; status hanya ditambah di `ms_siswa`. |
| Modul dormant | SmartCanteen, KoperasiPintar, SmartPass | Tidak diubah; tabel baru tidak mengganggu | Jika diaktifkan nanti, tetap memakai `user_id`+`user_type` dan `ms_siswa_id`/`ms_penempatan_siswa_id`. |

---

## 14. Matriks Risiko Perubahan

Skala: **Kemungkinan** (T/R/S = Tinggi/Rendah/Sedang), **Dampak** (T/S/R), **Prioritas** = kombinasi.

| ID | Perubahan / risiko | Kemungkinan | Dampak | Mitigasi | Tahap |
| --- | --- | --- | --- | --- | --- |
| R-01 | Penambahan FK gagal karena tipe kolom tidak cocok (`bigint` vs `int unsigned`, `varchar` vs `bigint`) | T (pasti terjadi bila tanpa alter) | T | Alter tipe lebih dulu; pra-cek `information_schema`; urutan di 8.7. | 1 |
| R-02 | Alter tipe `ms_penempatan_siswa` memotong/mengubah data atau gagal karena nilai di luar rentang | R | T | Pra-cek `MAX()` dan validasi nilai; backup; uji pada salinan DB; `ALGORITHM=INPLACE` bila memungkinkan. | 1 |
| R-03 | Backfill `ms_pengguna_id` varchar ke bigint menghasilkan `NULL`/salah untuk nilai aneh | R (data saat ini `'7'` semua) | S | Query distribusi nilai; hanya konversi numeric yang ada di `ms_pengguna`; log dan tinjau sebelum commit. | 1 |
| R-04 | FK RESTRICT memblokir alur hapus kelas/jenjang/tahun ajar/siswa yang sudah ada | S | S | Uji semua alur delete; tampilkan pesan error yang jelas; putuskan ON DELETE; jangan aktifkan FK sebelum UAT. | 1 |
| R-05 | Unique `(ms_siswa_id, ms_tahun_ajar_id)` gagal karena duplikat atau soft-deleted row | R (0 duplikat/0 soft-deleted saat ini **[F]**) | S | Pra-cek duplikat; desain restore `withTrashed`; opsi generated unique; uji Promote/Import/Change. | 1 |
| R-06 | Perubahan enum `jenis_kelamin` merusak insert/validasi/tampilan | R | S | Expand→update→shrink; tidak ada perbandingan literal PHP **[F]**; uji form/import/laporan; keputusan NULL vs mapping. | 3 |
| R-07 | NISN dummy/duplikat melanggar unique saat konversi SPMB | T (data SPMB saat ini mengandung 19 dummy) | T | Normalisasi dummy → `NULL`; validasi 10 digit; pra-cek duplikat; jangan auto-insert; uji dengan data SPMB nyata (read-only salinan). | 5 |
| R-08 | Konversi SPMB ganda membuat siswa duplikat | S | T | Transaksi + `FOR UPDATE`; cek `ms_siswa_id IS NULL`; audit `converted_at`/`converted_by`; optional unique; idempotent return. | 5 |
| R-09 | Auto-merge siswa memutus `gtk_pemesanan`/transaksi/`user_id` polimorfik | R | T | Larang auto-merge; keputusan manual; tidak mengubah ID existing; audit keputusan. | 5–6 |
| R-10 | Data SPMB hilang karena hanya sebagian field dipetakan | S | T | Matriks mapping lengkap (Bagian 11); tetap simpan arsip SPMB; berkas/jawaban tidak dihapus. | 5 |
| R-11 | Mirror legacy (`alamat`, `nama_ayah`, `nama_ibu`, `telepon`) tidak sinkron dengan tabel baru | S | S | Write-through dalam transaksi; job/query verifikasi berkala; dokumentasikan sebagai deprecated. | 4 |
| R-12 | Consumer lama (Keuangan/Akademik) tidak memahami `status_siswa` sehingga siswa nonaktif tetap muncul | S | S | Tidak menghapus/mengubah relasi lama; default `AKTIF`; tambahkan filter status di UI/report secara bertahap; uji laporan. | 4 |
| R-13 | Data kesehatan sensitif terekspos ke peran yang tidak berhak | S | T | Pisahkan tabel; rencana pembatasan akses berbasis peran/policy; jangan tampilkan di halaman umum; audit akses. | 2/4 |
| R-14 | Tabel baru tidak terisi (partial adoption) dan menjadi sumber data kosong | T | S | Read precedence + fallback legacy; isi dari SPMB/manual; jangan jadikan tabel baru sebagai satu-satunya sumber sampai backfill selesai. | 4 |
| R-15 | Penambahan tabel/kolom memperlambat query daftar siswa | R | R | Index sesuai Bagian 8.5; hindari `SELECT *` di listing; pagination existing; pantau query. | 2/4 |
| R-16 | Migration DDL MySQL auto-commit sehingga kegagalan di tengah meninggalkan skema parsial | S | S | Pecah migration per langkah kecil; backup penuh; jalankan di maintenance window; siapkan rollback per langkah; uji di salinan DB. | 1–3 |
| R-17 | `ms_transaksi_edupay.ms_penempatan_siswa_id` signed vs unsigned menjadi masalah saat FK ditambahkan kelak | S (bila FK ditambahkan) | S | Catat sebagai utang teknis; ubah tipe dan tambah FK hanya pada tahap Keuangan terpisah setelah uji. | Lanjutan |
| R-18 | Perubahan tipe `ms_penempatan_siswa.ms_pengguna_id` memengaruhi kode yang membandingkan string (mis. filter auth()->id()) | R | S | Audit query yang menyentuh kolom; setelah bigint, perbandingan integer lebih tepat; uji dashboard/insert/edit penempatan. | 1 |

---

## 15. Rekomendasi Migration Bertahap

Prinsip: **expand → migrate/backfill → contract (opsional, hanya dengan persetujuan terpisah)**. Tidak ada `migrate:fresh`, `migrate:refresh`, atau drop kolom lama pada tahap ini. Semua langkah DDL dijalankan di salinan DB dulu.

### 15.1 Tahap 0 — Konsolidasi keputusan dan baseline

- Putuskan butir-butir Bagian 16 yang memblokir skema (status, penempatan, FK delete behavior, JK, NISN, unique `ppdb_pendaftaran.ms_siswa_id`).
- Backup penuh database `myarrimayah`; catat baseline jumlah baris dan checksum ringkas.
- Pra-cek read-only:
  - distribusi `ms_pengguna_id` di `ms_penempatan_siswa`;
  - duplikat `(ms_siswa_id, ms_tahun_ajar_id)`;
  - orphan `ms_siswa_id`/master ID;
  - `MAX()` nilai FK vs batas `int unsigned`;
  - distribusi `jenis_kelamin` dan NISN SPMB.
- Tentukan lingkungan uji (salinan DB) dan checklist rollback.

### 15.2 Tahap 1 — Hardening aditif tabel existing

1. `ms_siswa`: tambah `nik`, `no_kk`, `nama_panggilan`, `status_siswa`, `status_berlaku_sejak`; perlebar `nama_siswa` ke `varchar(150)`; tambah index `status_siswa`, `nik`, `(nama_siswa, tanggal_lahir)`.
2. `ppdb_pendaftaran`: tambah `converted_at`, `converted_by`; tambah index `ms_siswa_id`; opsional unique pada `ms_siswa_id` setelah keputusan; FK ke `ms_siswa.ms_siswa_id` (nullable, ON DELETE SET NULL) dan `ms_pengguna.ms_pengguna_id` untuk `converted_by` bila disetujui.
3. `ms_penempatan_siswa`:
   - pra-cek nilai dan orphan;
   - ubah `ms_kelas_id`, `ms_tahun_ajar_id`, `ms_jenjang_id` menjadi `int unsigned`;
   - ubah `ms_pengguna_id` menjadi `bigint unsigned NULL` dengan backfill `'7'` → `7` dan mapping nilai valid lain;
   - tambah unique `(ms_siswa_id, ms_tahun_ajar_id)` dan index FK;
   - tambah FK `ms_siswa_id` (RESTRICT), `ms_kelas_id` (RESTRICT), `ms_tahun_ajar_id` (RESTRICT), `ms_jenjang_id` (RESTRICT), `ms_pengguna_id` (SET NULL).
4. Uji alur existing: Create/Edit/Import/Delete/BulkDelete siswa; Promote/Change; delete kelas/jenjang/tahun ajar.

### 15.3 Tahap 2 — Pembuatan tabel profil dan riwayat (aditif)

1. Buat `ms_biodata_siswa`, `ms_alamat_siswa`, `ms_keluarga_siswa`, `ms_kesehatan_siswa`, `ms_pemeriksaan_kesehatan_siswa`, `ms_pendidikan_siswa`, `ms_bantuan_siswa`, `ms_riwayat_status_siswa`, `ms_riwayat_penempatan_siswa` sesuai Bagian 5.
2. Tambah PK, FK internal, index, dan unique sesuai Bagian 8.
3. Belum ada integrasi aplikasi wajib; tabel kosong tidak memengaruhi modul existing.
4. Siapkan view/query verifikasi integritas.

### 15.4 Tahap 3 — Normalisasi data dan backfill status

1. **Jenis kelamin:** perluas enum → update `'Laki - Laki'` → `'Laki-Laki'` (atau `NULL` sesuai keputusan) → persempit enum → tambah nullable/default sesuai keputusan.
2. **Status siswa:** backfill 482 siswa menjadi `'AKTIF'`; `status_berlaku_sejak` dari `COALESCE(created_at, CURRENT_DATE)`; insert `ms_riwayat_status_siswa` awal.
3. **Riwayat penempatan:** insert `PENEMPATAN_AWAL` untuk 482 penempatan existing (opsional namun disarankan untuk kelengkapan audit); tanggal dari `created_at` penempatan.
4. **NIK/NISN:** tidak ada backfill dari data existing (semua NULL); NISN SPMB diproses saat konversi.
5. Jalankan query verifikasi: jumlah siswa = jumlah status aktif; tidak ada siswa tanpa riwayat status; tidak ada duplikat penempatan.

### 15.5 Tahap 4 — Integrasi aplikasi (di luar dokumen ini, untuk rencana kerja berikutnya)

- Tambah model relasi baru (`BiodataSiswa`, `AlamatSiswa`, `KeluargaSiswa`, `KesehatanSiswa`, `PemeriksaanKesehatanSiswa`, `PendidikanSiswa`, `BantuanSiswa`, `RiwayatStatusSiswa`, `RiwayatPenempatanSiswa`).
- Pusatkan penulisan transaksi (service/observer) untuk:
  - sinkronisasi mirror legacy;
  - pencatatan riwayat status;
  - pencatatan riwayat penempatan pada Create/Import/Promote/Change/mutasi;
  - dedup siswa (NIK/NISN/nama+TTL);
  - validasi JK/status/format identitas.
- Konsolidasi komponen duplikat penempatan (tentukan kanonik `Akademik/Kelas` atau `Akademik/PenempatanSiswa/Kelas`) — perlu keputusan terpisah.
- Uji regresi Keuangan, Akademik, Ekstrakurikuler, Gtk.

### 15.6 Tahap 5 — Implementasi konversi SPMB

- Implementasi layanan konversi sesuai Bagian 11.3 (transaksi, lock, validasi status, dedup, mapping, audit).
- Pengujian wajib:
  - pendaftaran `diterima` valid tanpa NIK/NISN;
  - NISN dummy/duplikat;
  - pemanggilan konversi dua kali (idempoten);
  - konkurensi dua petugas pada pendaftaran yang sama;
  - rollback saat insert gagal;
  - mapping keluarga/alamat/kesehatan/pendidikan/bantuan;
  - pendaftaran non-`diterima` ditolak.
- Backfill konversi 134 pendaftaran `diterima` hanya setelah keputusan penempatan (kelas/tahun ajar) dan uji coba terbatas.

### 15.7 Tahap 6 — Pembersihan data dan constraint lanjutan

- Verifikasi NIK/NISN hasil konversi; tambahkan unique NIK setelah data bersih.
- Lengkapi 482 siswa placeholder dari sumber data resmi (bukan asumsi); perbaiki JK/identitas.
- Opsional: unique `ppdb_pendaftaran.ms_siswa_id`; FK tabel Keuangan/Gtk/EduCard/presensi; alter `ms_transaksi_edupay.ms_penempatan_siswa_id` ke `bigint unsigned` + FK.
- Hapus kolom legacy hanya jika semua consumer sudah migrasi dan ada persetujuan eksplisit (di luar lingkup dokumen ini).

### 15.8 Verifikasi dan rollback

- **Verifikasi per tahap:** jumlah baris, orphan FK, duplikat unique, konsistensi mirror legacy, konsistensi jenjang/tahun kelas, kelengkapan riwayat status/penempatan.
- **Rollback:**
  - Tahap 1: DDL aditif dapat di-drop pada environment uji; untuk produksi siapkan backup dan script rollback per kolom/index/FK.
  - Tahap 2: drop tabel baru (belum ada data produksi).
  - Tahap 3: restore nilai enum lama dari backup/script inverse; status/riwayat dapat dihapus jika belum diintegrasikan.
  - Tahap 4–5: rollback aplikasi + backup; hindari perubahan yang tidak reversible tanpa audit.
- **Larangan:** `migrate:fresh`, `migrate:refresh`, `migrate:reset`, penghapusan kolom legacy, seed tanpa persetujuan.

---

## 16. Keputusan Arsitektur yang Memerlukan Persetujuan

### 16.1 Daftar keputusan

| No | Keputusan | Rekomendasi | Alternatif | Dampak bila salah |
| --- | --- | --- | --- | --- |
| 1 | Identitas tunggal siswa | Pertahankan `ms_siswa_id` sebagai satu-satunya ID siswa untuk semua modul | Membuat ID baru terpisah | Memutus 236 file/relasi, Gtk, transaksi, polimorfik. |
| 2 | Nama tabel dan pemisahan | Gunakan 11 tabel di Bagian 3.1 (termasuk 3 tabel audit/tambahan) | Gabung biodata ke `ms_siswa`; tanpa tabel riwayat | Data tidak ternormalisasi atau riwayat hilang. |
| 3 | Penempatan per tahun | Satu penempatan aktif per `(ms_siswa_id, ms_tahun_ajar_id)` + tabel riwayat | Beberapa baris penempatan per tahun | Risiko double-count Keuangan/laporan. |
| 4 | Penanganan soft delete + unique penempatan | Restore `withTrashed` saat membuat penempatan; opsi generated unique untuk baris aktif | Unique biasa tanpa restore; tanpa unique | Insert gagal setelah soft delete, atau duplikat penempatan. |
| 5 | Perilaku ON DELETE FK | Profil CASCADE; penempatan/riwayat RESTRICT; petugas SET NULL; `ppdb_pendaftaran.ms_siswa_id` SET NULL | Semua CASCADE; semua RESTRICT | Kehilangan audit atau alur hapus gagal. |
| 6 | Status siswa | `CALON`, `AKTIF`, `LULUS`, `PINDAH`, `KELUAR`, `NONAKTIF` + riwayat | Tanpa `CALON`; status lain | Alur SPMB tanpa penempatan tidak terakomodasi atau status tidak auditable. |
| 7 | Jenis kelamin kanonik | `'Laki-Laki'` / `'Perempuan'` | Pertahankan `'Laki - Laki'` | Transformasi ganda dan UI tidak konsisten. |
| 8 | Nullable jenis kelamin | `NULL DEFAULT NULL` (atau NOT NULL bila sekolah mewajibkan) | NOT NULL DEFAULT `'Laki-Laki'` | Data palsu untuk siswa yang belum diverifikasi. |
| 9 | 482 siswa placeholder JK | Set `NULL` bila diakui placeholder; map ke `'Laki-Laki'` bila nilai default dianggap valid | Biarkan `'Laki - Laki'` | Data jenis kelamin salah. |
| 10 | NISN | String 10 digit, dummy/invalid → `NULL`, unique nullable | Longgarkan validasi / non-unique | Duplikasi identitas atau konversi gagal. |
| 11 | NIK unik | Validasi 16 digit; index dulu, unique nullable setelah data bersih | Unique langsung | Migration gagal karena data kotor. |
| 12 | `nama_panggilan` | Tetap di `ms_siswa` | Pindah ke `ms_biodata_siswa` | Keputusan minor; join tambahan. |
| 13 | `bersedia_orang_tua_asuh` | Simpan di `ms_biodata_siswa` (`enum('Tidak','Ya')`) | Buat baris `ORANG_TUA_ASUH` di keluarga | Tidak ada data identitas orang tua asuh di SPMB. |
| 14 | Status bantuan dari SPMB | `NULL` sampai diverifikasi | Set `'AKTIF'` | Mengarang status bantuan. |
| 15 | Pemeriksaan kesehatan dari SPMB | Buat 1 baris awal jika tinggi/berat/ukuran baju terisi; `tanggal_pemeriksaan = NULL` | Tidak dibuat; atau isi tanggal konversi | Kehilangan data fisik atau mengarang tanggal. |
| 16 | `ms_bantuan_siswa` ON DELETE | CASCADE untuk konsistensi profil; RESTRICT jika dianggap dokumen audit | Pilih salah satu | Kehilangan riwayat bantuan atau hapus siswa gagal. |
| 17 | Kolom audit `ppdb_pendaftaran` | Tambah `converted_at`, `converted_by` | Tanpa audit | Sulit melacak siapa/kapan konversi. |
| 18 | Unique `ppdb_pendaftaran.ms_siswa_id` | Index dulu; unique hanya jika 1 siswa maks. 1 pendaftaran | Langsung unique | Pendaftaran ulang/mutasi gagal ditautkan. |
| 19 | Kontak utama telepon | `telepon_ibu` → `telepon_ayah` → `telepon_wali` atau dipilih admin | Simpan `NULL` di mirror legacy | Mirror legacy tidak terisi atau salah prioritas. |
| 20 | Sumber kebenaran setelah konversi | MDS menjadi sumber kebenaran; SPMB arsip | Sinkron dua arah | Konflik data dan kebingungan operasional. |
| 21 | Deduplikasi/merge siswa | Tidak auto-merge; verifikasi manual; ID existing tidak diubah | Auto-merge | Memutus `gtk_pemesanan`, transaksi, polimorfik. |
| 22 | FK tabel legacy/keuangan/Gtk | Ditunda ke tahap lanjutan setelah UAT | Langsung di Tahap 1 | Alur existing rusak/diblokir. |
| 23 | Komponen penempatan duplikat | Konsolidasi terpisah setelah keputusan komponen kanonik | Biarkan duplikat | Dua sumber logika riwayat tidak konsisten. |
| 24 | Akses data kesehatan | Rencanakan pembatasan peran/policy; jangan tampilkan di halaman umum | Akses terbuka semua peran | Pelanggaran privasi data sensitif. |
| 25 | Kolom legacy | Pertahankan sebagai mirror; penghapusan hanya dengan persetujuan terpisah | Hapus sekarang | Memutus 163 file/116 file yang menyebut tabel/kolom. |
| 26 | Kamus master (agama, pekerjaan, pendidikan, jenis bantuan) | Tetap free-text/varchar pada tahap ini; normalisasi kamus kemudian | Membuat tabel referensi sekarang | Over-engineering dan migrasi data SPMB tambahan. |

### 16.2 Keputusan yang memblokir tahap tertentu

- **Memblokir Tahap 1:** keputusan 3, 4, 5, 8, 10, 11, 17, 18, 22 (perlu kepastian unique/FK/tipe/TTL sebelum DDL).
- **Memblokir Tahap 3:** keputusan 7, 8, 9 (bentuk final enum JK dan perlakuan 482 baris).
- **Memblokir Tahap 4:** keputusan 6, 12, 19, 20, 23, 24 (status, mirror, kontak utama, akses kesehatan).
- **Memblokir Tahap 5:** keputusan 6, 10, 11, 15, 21, 25 (penempatan konversi, NISN/dedup, pemeriksaan, auto-merge).

### 16.3 Ringkasan akhir desain

1. **Struktur tabel final:** `ms_siswa` (identitas + status + mirror legacy), `ms_biodata_siswa` (1:1), `ms_alamat_siswa` (1:N), `ms_keluarga_siswa` (1:N), `ms_kesehatan_siswa` (1:1 sensitif), `ms_pemeriksaan_kesehatan_siswa` (1:N), `ms_pendidikan_siswa` (1:N), `ms_bantuan_siswa` (1:N), `ms_penempatan_siswa` (existing, diperketat), `ms_riwayat_penempatan_siswa` (audit 1:N), `ms_riwayat_status_siswa` (audit 1:N); ditambah kolom audit pada `ppdb_pendaftaran`.
2. **Alasan pemisahan tabel:** identitas/status tetap ramping dan stabil; biodata 1:1 opsional; alamat/keluarga/pendidikan/bantuan/riwayat pemeriksaan berulang; data kesehatan sensitif terpisah; status dan penempatan menjadi riwayat audit terpisah agar tidak mencampur status siswa, status penempatan, dan `deleted_at`.
3. **Relasi:** `ms_siswa` 1:1 ke biodata/kesehatan, 1:N ke alamat/keluarga/pemeriksaan/pendidikan/bantuan/penempatan/riwayat status; `ms_penempatan_siswa` 1:N ke riwayat penempatan dan N:1 ke kelas/jenjang/tahun ajar/pengguna; tabel Keuangan/Gtk existing tetap bertaut ke `ms_siswa_id`/`ms_penempatan_siswa_id` tanpa perubahan.
4. **Kebijakan identitas siswa:** `ms_siswa_id` tetap ID tunggal (bigint unsigned); NISN/NIK string nullable (NISN unique, NIK unique setelah bersih), No. KK non-unik; JK kanonik `'Laki-Laki'`/`'Perempuan'`; tidak ada auto-merge; penghapusan permanen siswa dengan riwayat/penempatan ditolak FK RESTRICT.
5. **Kebijakan riwayat penempatan:** satu penempatan aktif per siswa per tahun ajar (unique), pindah kelas update in-place agar ID penempatan dan transaksi Keuangan stabil, setiap perubahan dicatat di `ms_riwayat_penempatan_siswa`; kenaikan kelas membuat penempatan tahun berikutnya; status siswa tidak dicampur ke penempatan.
6. **Strategi konversi SPMB:** hanya `status='diterima'`; transaksi + lock baris + cek `ms_siswa_id IS NULL`; mapping ke tabel MDS sesuai Bagian 11; dummy/invalid → `NULL`; buat DATA hanya jika field relevan terisi; mirror legacy; update `ms_siswa_id`/`converted_at`/`converted_by`; pemanggilan ulang idempoten; tanpa auto-merge.
7. **Risiko kompatibilitas utama:** tipe FK mismatch (`bigint` vs `int unsigned`, `varchar` vs `bigint`), FK RESTRICT vs alur hapus existing, unique vs soft delete, perubahan enum JK, NISN dummy SPMB, konversi ganda, mirror legacy tidak sinkron, data kesehatan sensitif, DDL MySQL auto-commit, `ms_transaksi_edupay` signed vs unsigned.
8. **Keputusan pra-implementasi:** seluruh butir Bagian 16.1; minimal: model penempatan & unique, perilaku FK delete, status siswa & `CALON`, enum/nullable JK dan 482 baris placeholder, kebijakan NISN/NIK, unique `ppdb_pendaftaran.ms_siswa_id`, aturan kontak utama, lokasi `bersedia_orang_tua_asuh`, sumber kebenaran pasca-konversi, akses data kesehatan, dan penundaan FK tabel legacy/keuangan/Gtk.

---

*Dokumen ini hanya berisi analisis dan desain. Tidak ada migration, perubahan model/controller/service, perubahan database, penghapusan kolom, refactor, atau implementasi konversi SPMB yang dilakukan.*
