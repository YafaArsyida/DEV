<?php

namespace App\Services\Kepegawaian;

use Carbon\Carbon;

class KepegawaianDemoService
{
    public const PERIODE_AKTIF = '2026-11';

    public const TANGGAL_REFERENSI = '2026-11-30';

    /**
     * Data pegawai mentah (sumber tunggal seluruh data demo kepegawaian).
     *
     * @return array<int, array<string, mixed>>
     */
    protected static function baseEmployees(): array
    {
        return [
            [
                'id' => 1,
                'nip' => '19700512 200601 1 001',
                'nik' => '3171011205700001',
                'nama' => 'Ahmad Fauzi, S.Pd., M.M.',
                'jenis_kelamin' => 'L',
                'jabatan' => 'Kepala Sekolah',
                'unit_kerja' => 'Pimpinan',
                'status_kepegawaian' => 'Guru Tetap Yayasan',
                'kategori' => 'Guru',
                'tanggal_bergabung' => '2006-01-02',
                'status_aktif' => 'Aktif',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1970-05-12',
                'agama' => 'Islam',
                'pendidikan' => 'S2',
                'jurusan' => 'Manajemen Pendidikan',
                'email' => 'ahmad.fauzi@temansekolah.sch.id',
                'telepon' => '0812-3456-7801',
                'alamat' => 'Jl. Merdeka No. 12, Jakarta Pusat',
                'bank' => 'Bank Mandiri',
                'no_rekening' => '1370012345678',
                'npwp' => '09.254.294.3-407.000',
                'gaji_pokok' => 8500000,
                'tunjangan_jabatan' => 3000000,
                'tunjangan_transportasi' => 750000,
                'tunjangan_makan' => 600000,
                'tunjangan_kehadiran' => 500000,
                'tunjangan_masa_kerja' => 900000,
                'tunjangan_fungsional' => 1200000,
                'potongan_bpjs_kesehatan' => 85000,
                'potongan_bpjs_ketenagakerjaan' => 170000,
                'potongan_pinjaman' => 0,
            ],
            [
                'id' => 2,
                'nip' => '19720818 200801 2 002',
                'nik' => '3171011808720002',
                'nama' => 'Siti Nurhaliza, S.Pd.',
                'jenis_kelamin' => 'P',
                'jabatan' => 'Wakil Kepala Sekolah',
                'unit_kerja' => 'Pimpinan',
                'status_kepegawaian' => 'Guru Tetap Yayasan',
                'kategori' => 'Guru',
                'tanggal_bergabung' => '2008-07-01',
                'status_aktif' => 'Aktif',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1972-08-18',
                'agama' => 'Islam',
                'pendidikan' => 'S1',
                'jurusan' => 'Pendidikan Bahasa Indonesia',
                'email' => 'siti.nurhaliza@temansekolah.sch.id',
                'telepon' => '0812-3456-7802',
                'alamat' => 'Jl. Asia Afrika No. 8, Bandung',
                'bank' => 'Bank BRI',
                'no_rekening' => '020601000123301',
                'npwp' => '09.254.294.3-407.001',
                'gaji_pokok' => 7500000,
                'tunjangan_jabatan' => 2000000,
                'tunjangan_transportasi' => 700000,
                'tunjangan_makan' => 550000,
                'tunjangan_kehadiran' => 450000,
                'tunjangan_masa_kerja' => 750000,
                'tunjangan_fungsional' => 900000,
                'potongan_bpjs_kesehatan' => 75000,
                'potongan_bpjs_ketenagakerjaan' => 150000,
                'potongan_pinjaman' => 500000,
            ],
            [
                'id' => 3,
                'nip' => '19850310 201201 1 003',
                'nik' => '3171011003850003',
                'nama' => 'Budi Santoso, S.Pd.',
                'jenis_kelamin' => 'L',
                'jabatan' => 'Guru Kelas',
                'unit_kerja' => 'Tenaga Pendidik',
                'status_kepegawaian' => 'Pegawai Tetap',
                'kategori' => 'Guru',
                'tanggal_bergabung' => '2012-01-09',
                'status_aktif' => 'Aktif',
                'tempat_lahir' => 'Solo',
                'tanggal_lahir' => '1985-03-10',
                'agama' => 'Islam',
                'pendidikan' => 'S1',
                'jurusan' => 'Pendidikan Guru Sekolah Dasar',
                'email' => 'budi.santoso@temansekolah.sch.id',
                'telepon' => '0812-3456-7803',
                'alamat' => 'Jl. Slamet Riyadi No. 45, Solo',
                'bank' => 'Bank BNI',
                'no_rekening' => '0123456789012',
                'npwp' => '09.254.294.3-407.002',
                'gaji_pokok' => 6200000,
                'tunjangan_jabatan' => 750000,
                'tunjangan_transportasi' => 600000,
                'tunjangan_makan' => 500000,
                'tunjangan_kehadiran' => 400000,
                'tunjangan_masa_kerja' => 500000,
                'tunjangan_fungsional' => 600000,
                'potongan_bpjs_kesehatan' => 62000,
                'potongan_bpjs_ketenagakerjaan' => 124000,
                'potongan_pinjaman' => 0,
            ],
            [
                'id' => 4,
                'nip' => '19871122 201101 2 004',
                'nik' => '3171012211870004',
                'nama' => 'Dewi Lestari, S.Pd.',
                'jenis_kelamin' => 'P',
                'jabatan' => 'Guru Mata Pelajaran',
                'unit_kerja' => 'Tenaga Pendidik',
                'status_kepegawaian' => 'Guru Tetap Yayasan',
                'kategori' => 'Guru',
                'tanggal_bergabung' => '2011-07-18',
                'status_aktif' => 'Aktif',
                'tempat_lahir' => 'Yogyakarta',
                'tanggal_lahir' => '1987-11-22',
                'agama' => 'Islam',
                'pendidikan' => 'S1',
                'jurusan' => 'Pendidikan Matematika',
                'email' => 'dewi.lestari@temansekolah.sch.id',
                'telepon' => '0812-3456-7804',
                'alamat' => 'Jl. Malioboro No. 27, Yogyakarta',
                'bank' => 'Bank BSI',
                'no_rekening' => '7112345678',
                'npwp' => '09.254.294.3-407.003',
                'gaji_pokok' => 6500000,
                'tunjangan_jabatan' => 700000,
                'tunjangan_transportasi' => 600000,
                'tunjangan_makan' => 500000,
                'tunjangan_kehadiran' => 400000,
                'tunjangan_masa_kerja' => 650000,
                'tunjangan_fungsional' => 750000,
                'potongan_bpjs_kesehatan' => 65000,
                'potongan_bpjs_ketenagakerjaan' => 130000,
                'potongan_pinjaman' => 0,
            ],
            [
                'id' => 5,
                'nip' => '19940215 202507 1 005',
                'nik' => '3171011502940005',
                'nama' => 'Rudi Hartono, S.Pd.',
                'jenis_kelamin' => 'L',
                'jabatan' => 'Guru Pendamping',
                'unit_kerja' => 'Tenaga Pendidik',
                'status_kepegawaian' => 'Guru Tidak Tetap',
                'kategori' => 'Guru',
                'tanggal_bergabung' => '2025-07-01',
                'status_aktif' => 'Aktif',
                'tempat_lahir' => 'Bogor',
                'tanggal_lahir' => '1994-02-15',
                'agama' => 'Islam',
                'pendidikan' => 'S1',
                'jurusan' => 'Pendidikan Olahraga',
                'email' => 'rudi.hartono@temansekolah.sch.id',
                'telepon' => '0812-3456-7805',
                'alamat' => 'Jl. Raya Bogor No. 10, Bogor',
                'bank' => 'Bank Mandiri',
                'no_rekening' => '1370098765432',
                'npwp' => '09.254.294.3-407.004',
                'gaji_pokok' => 3800000,
                'tunjangan_jabatan' => 300000,
                'tunjangan_transportasi' => 400000,
                'tunjangan_makan' => 350000,
                'tunjangan_kehadiran' => 250000,
                'tunjangan_masa_kerja' => 150000,
                'tunjangan_fungsional' => 300000,
                'potongan_bpjs_kesehatan' => 38000,
                'potongan_bpjs_ketenagakerjaan' => 76000,
                'potongan_pinjaman' => 0,
            ],
            [
                'id' => 6,
                'nip' => '19840128 201401 2 006',
                'nik' => '3171012801840006',
                'nama' => 'Nining Kurniasih, A.Md.',
                'jenis_kelamin' => 'P',
                'jabatan' => 'Tata Usaha',
                'unit_kerja' => 'Tata Usaha',
                'status_kepegawaian' => 'Pegawai Tetap',
                'kategori' => 'Tenaga Kependidikan',
                'tanggal_bergabung' => '2014-04-01',
                'status_aktif' => 'Aktif',
                'tempat_lahir' => 'Cirebon',
                'tanggal_lahir' => '1984-01-28',
                'agama' => 'Islam',
                'pendidikan' => 'D3',
                'jurusan' => 'Administrasi Perkantoran',
                'email' => 'nining.kurniasih@temansekolah.sch.id',
                'telepon' => '0812-3456-7806',
                'alamat' => 'Jl. Siliwangi No. 33, Cirebon',
                'bank' => 'Bank BRI',
                'no_rekening' => '020601000987601',
                'npwp' => '09.254.294.3-407.005',
                'gaji_pokok' => 4500000,
                'tunjangan_jabatan' => 450000,
                'tunjangan_transportasi' => 450000,
                'tunjangan_makan' => 400000,
                'tunjangan_kehadiran' => 300000,
                'tunjangan_masa_kerja' => 350000,
                'tunjangan_fungsional' => 250000,
                'potongan_bpjs_kesehatan' => 45000,
                'potongan_bpjs_ketenagakerjaan' => 90000,
                'potongan_pinjaman' => 300000,
            ],
            [
                'id' => 7,
                'nip' => '19800905 201001 1 007',
                'nik' => '3171010509800007',
                'nama' => 'Agus Setiawan, S.E.',
                'jenis_kelamin' => 'L',
                'jabatan' => 'Bendahara',
                'unit_kerja' => 'Bidang Keuangan',
                'status_kepegawaian' => 'Pegawai Tetap',
                'kategori' => 'Tenaga Kependidikan',
                'tanggal_bergabung' => '2010-02-15',
                'status_aktif' => 'Aktif',
                'tempat_lahir' => 'Semarang',
                'tanggal_lahir' => '1980-09-05',
                'agama' => 'Islam',
                'pendidikan' => 'S1',
                'jurusan' => 'Akuntansi',
                'email' => 'agus.setiawan@temansekolah.sch.id',
                'telepon' => '0812-3456-7807',
                'alamat' => 'Jl. Pandanaran No. 19, Semarang',
                'bank' => 'Bank BNI',
                'no_rekening' => '0123456789013',
                'npwp' => '09.254.294.3-407.006',
                'gaji_pokok' => 5500000,
                'tunjangan_jabatan' => 900000,
                'tunjangan_transportasi' => 500000,
                'tunjangan_makan' => 450000,
                'tunjangan_kehadiran' => 350000,
                'tunjangan_masa_kerja' => 450000,
                'tunjangan_fungsional' => 500000,
                'potongan_bpjs_kesehatan' => 55000,
                'potongan_bpjs_ketenagakerjaan' => 110000,
                'potongan_pinjaman' => 0,
            ],
            [
                'id' => 8,
                'nip' => '19960819 202407 2 008',
                'nik' => '3171011908960008',
                'nama' => 'Rina Marlina, S.Kom.',
                'jenis_kelamin' => 'P',
                'jabatan' => 'Operator Sekolah',
                'unit_kerja' => 'Tata Usaha',
                'status_kepegawaian' => 'Pegawai Kontrak',
                'kategori' => 'Tenaga Kependidikan',
                'tanggal_bergabung' => '2024-07-01',
                'status_aktif' => 'Aktif',
                'tempat_lahir' => 'Tangerang',
                'tanggal_lahir' => '1996-08-19',
                'agama' => 'Kristen',
                'pendidikan' => 'S1',
                'jurusan' => 'Sistem Informasi',
                'email' => 'rina.marlina@temansekolah.sch.id',
                'telepon' => '0812-3456-7808',
                'alamat' => 'Jl. Ahmad Yani No. 5, Tangerang',
                'bank' => 'Bank BCA',
                'no_rekening' => '5220123456',
                'npwp' => '09.254.294.3-407.007',
                'gaji_pokok' => 3200000,
                'tunjangan_jabatan' => 250000,
                'tunjangan_transportasi' => 350000,
                'tunjangan_makan' => 300000,
                'tunjangan_kehadiran' => 200000,
                'tunjangan_masa_kerja' => 100000,
                'tunjangan_fungsional' => 150000,
                'potongan_bpjs_kesehatan' => 32000,
                'potongan_bpjs_ketenagakerjaan' => 64000,
                'potongan_pinjaman' => 0,
            ],
            [
                'id' => 9,
                'nip' => '19900117 202301 1 009',
                'nik' => '3171011701900009',
                'nama' => 'Joko Prasetyo',
                'jenis_kelamin' => 'L',
                'jabatan' => 'Tenaga Perpustakaan',
                'unit_kerja' => 'Sarana dan Prasarana',
                'status_kepegawaian' => 'Pegawai Tidak Tetap',
                'kategori' => 'Tenaga Kependidikan',
                'tanggal_bergabung' => '2023-01-02',
                'status_aktif' => 'Aktif',
                'tempat_lahir' => 'Klaten',
                'tanggal_lahir' => '1990-01-17',
                'agama' => 'Islam',
                'pendidikan' => 'D3',
                'jurusan' => 'Ilmu Perpustakaan',
                'email' => 'joko.prasetyo@temansekolah.sch.id',
                'telepon' => '0812-3456-7809',
                'alamat' => 'Jl. Pemuda No. 21, Klaten',
                'bank' => 'Bank BSI',
                'no_rekening' => '7112345679',
                'npwp' => '09.254.294.3-407.008',
                'gaji_pokok' => 2900000,
                'tunjangan_jabatan' => 200000,
                'tunjangan_transportasi' => 300000,
                'tunjangan_makan' => 250000,
                'tunjangan_kehadiran' => 200000,
                'tunjangan_masa_kerja' => 100000,
                'tunjangan_fungsional' => 100000,
                'potongan_bpjs_kesehatan' => 29000,
                'potongan_bpjs_ketenagakerjaan' => 58000,
                'potongan_pinjaman' => 0,
            ],
            [
                'id' => 10,
                'nip' => '19820530 202508 2 010',
                'nik' => '3171013005820010',
                'nama' => 'Sri Wahyuni',
                'jenis_kelamin' => 'P',
                'jabatan' => 'Petugas Kebersihan',
                'unit_kerja' => 'Sarana dan Prasarana',
                'status_kepegawaian' => 'Pegawai Honorer',
                'kategori' => 'Tenaga Kependidikan',
                'tanggal_bergabung' => '2025-08-01',
                'status_aktif' => 'Aktif',
                'tempat_lahir' => 'Demak',
                'tanggal_lahir' => '1982-05-30',
                'agama' => 'Islam',
                'pendidikan' => 'SMA',
                'jurusan' => 'Umum',
                'email' => 'sri.wahyuni@temansekolah.sch.id',
                'telepon' => '0812-3456-7810',
                'alamat' => 'Jl. Sultan Fatah No. 7, Demak',
                'bank' => 'Bank BRI',
                'no_rekening' => '020601000555101',
                'npwp' => '09.254.294.3-407.009',
                'gaji_pokok' => 2300000,
                'tunjangan_jabatan' => 100000,
                'tunjangan_transportasi' => 250000,
                'tunjangan_makan' => 200000,
                'tunjangan_kehadiran' => 150000,
                'tunjangan_masa_kerja' => 50000,
                'tunjangan_fungsional' => 0,
                'potongan_bpjs_kesehatan' => 23000,
                'potongan_bpjs_ketenagakerjaan' => 46000,
                'potongan_pinjaman' => 0,
            ],
            [
                'id' => 11,
                'nip' => '19930811 202607 1 011',
                'nik' => '3171011108930011',
                'nama' => 'Hendra Gunawan, S.Pd.',
                'jenis_kelamin' => 'L',
                'jabatan' => 'Guru Mata Pelajaran',
                'unit_kerja' => 'Bidang Akademik',
                'status_kepegawaian' => 'Guru Tidak Tetap',
                'kategori' => 'Guru',
                'tanggal_bergabung' => '2026-07-01',
                'status_aktif' => 'Aktif',
                'tempat_lahir' => 'Malang',
                'tanggal_lahir' => '1993-08-11',
                'agama' => 'Islam',
                'pendidikan' => 'S1',
                'jurusan' => 'Pendidikan Fisika',
                'email' => 'hendra.gunawan@temansekolah.sch.id',
                'telepon' => '0812-3456-7811',
                'alamat' => 'Jl. Ijen No. 14, Malang',
                'bank' => 'Bank Mandiri',
                'no_rekening' => '1370055512345',
                'npwp' => '09.254.294.3-407.010',
                'gaji_pokok' => 3600000,
                'tunjangan_jabatan' => 300000,
                'tunjangan_transportasi' => 400000,
                'tunjangan_makan' => 350000,
                'tunjangan_kehadiran' => 250000,
                'tunjangan_masa_kerja' => 120000,
                'tunjangan_fungsional' => 250000,
                'potongan_bpjs_kesehatan' => 36000,
                'potongan_bpjs_ketenagakerjaan' => 72000,
                'potongan_pinjaman' => 0,
            ],
            [
                'id' => 12,
                'nip' => '19950507 202407 2 012',
                'nik' => '3171010705950012',
                'nama' => 'Maya Anggraini, S.Pd.',
                'jenis_kelamin' => 'P',
                'jabatan' => 'Guru Kelas',
                'unit_kerja' => 'Bidang Kesiswaan',
                'status_kepegawaian' => 'Pegawai Kontrak',
                'kategori' => 'Guru',
                'tanggal_bergabung' => '2024-07-01',
                'status_aktif' => 'Nonaktif',
                'tempat_lahir' => 'Depok',
                'tanggal_lahir' => '1995-05-07',
                'agama' => 'Islam',
                'pendidikan' => 'S1',
                'jurusan' => 'Pendidikan Guru Sekolah Dasar',
                'email' => 'maya.anggraini@temansekolah.sch.id',
                'telepon' => '0812-3456-7812',
                'alamat' => 'Jl. Margonda No. 88, Depok',
                'bank' => 'Bank BCA',
                'no_rekening' => '5220987654',
                'npwp' => '09.254.294.3-407.011',
                'gaji_pokok' => 3400000,
                'tunjangan_jabatan' => 300000,
                'tunjangan_transportasi' => 350000,
                'tunjangan_makan' => 300000,
                'tunjangan_kehadiran' => 200000,
                'tunjangan_masa_kerja' => 100000,
                'tunjangan_fungsional' => 200000,
                'potongan_bpjs_kesehatan' => 34000,
                'potongan_bpjs_ketenagakerjaan' => 68000,
                'potongan_pinjaman' => 0,
            ],
            [
                'id' => 13,
                'nip' => '19820214 201507 1 013',
                'nik' => '3171011402820013',
                'nama' => 'Yusuf Maulana, S.Kom.',
                'jenis_kelamin' => 'L',
                'jabatan' => 'Guru Mata Pelajaran',
                'unit_kerja' => 'Tenaga Pendidik',
                'status_kepegawaian' => 'Guru Tetap Yayasan',
                'kategori' => 'Guru',
                'tanggal_bergabung' => '2015-07-01',
                'status_aktif' => 'Aktif',
                'tempat_lahir' => 'Bekasi',
                'tanggal_lahir' => '1982-02-14',
                'agama' => 'Islam',
                'pendidikan' => 'S1',
                'jurusan' => 'Teknik Informatika',
                'email' => 'yusuf.maulana@temansekolah.sch.id',
                'telepon' => '0812-3456-7813',
                'alamat' => 'Jl. Ahmad Yani No. 44, Bekasi',
                'bank' => 'Bank BNI',
                'no_rekening' => '0123456789014',
                'npwp' => '09.254.294.3-407.012',
                'gaji_pokok' => 6800000,
                'tunjangan_jabatan' => 700000,
                'tunjangan_transportasi' => 600000,
                'tunjangan_makan' => 500000,
                'tunjangan_kehadiran' => 400000,
                'tunjangan_masa_kerja' => 600000,
                'tunjangan_fungsional' => 700000,
                'potongan_bpjs_kesehatan' => 68000,
                'potongan_bpjs_ketenagakerjaan' => 136000,
                'potongan_pinjaman' => 750000,
            ],
            [
                'id' => 14,
                'nip' => '19880625 202301 2 014',
                'nik' => '3171012506880014',
                'nama' => 'Lilis Suryani',
                'jenis_kelamin' => 'P',
                'jabatan' => 'Tata Usaha',
                'unit_kerja' => 'Tata Usaha',
                'status_kepegawaian' => 'Pegawai Honorer',
                'kategori' => 'Tenaga Kependidikan',
                'tanggal_bergabung' => '2023-01-02',
                'status_aktif' => 'Nonaktif',
                'tempat_lahir' => 'Subang',
                'tanggal_lahir' => '1988-06-25',
                'agama' => 'Islam',
                'pendidikan' => 'SMA',
                'jurusan' => 'Umum',
                'email' => 'lilis.suryani@temansekolah.sch.id',
                'telepon' => '0812-3456-7814',
                'alamat' => 'Jl. Otista No. 18, Subang',
                'bank' => 'Bank BRI',
                'no_rekening' => '020601000777801',
                'npwp' => '09.254.294.3-407.013',
                'gaji_pokok' => 2500000,
                'tunjangan_jabatan' => 150000,
                'tunjangan_transportasi' => 250000,
                'tunjangan_makan' => 200000,
                'tunjangan_kehadiran' => 150000,
                'tunjangan_masa_kerja' => 50000,
                'tunjangan_fungsional' => 100000,
                'potongan_bpjs_kesehatan' => 25000,
                'potongan_bpjs_ketenagakerjaan' => 50000,
                'potongan_pinjaman' => 0,
            ],
        ];
    }

    /**
     * Pegawai lengkap dengan komponen gaji dan nilai turunan.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function employees(): array
    {
        return array_map([self::class, 'hydrateEmployee'], self::baseEmployees());
    }

    protected static function hydrateEmployee(array $employee): array
    {
        $tunjangan = [
            'Tunjangan Jabatan' => $employee['tunjangan_jabatan'],
            'Tunjangan Transportasi' => $employee['tunjangan_transportasi'],
            'Tunjangan Makan' => $employee['tunjangan_makan'],
            'Tunjangan Kehadiran' => $employee['tunjangan_kehadiran'],
            'Tunjangan Masa Kerja' => $employee['tunjangan_masa_kerja'],
            'Tunjangan Fungsional' => $employee['tunjangan_fungsional'],
        ];

        $potongan = [
            'BPJS Kesehatan' => $employee['potongan_bpjs_kesehatan'],
            'BPJS Ketenagakerjaan' => $employee['potongan_bpjs_ketenagakerjaan'],
            'Potongan Pinjaman' => $employee['potongan_pinjaman'],
        ];

        $totalTunjangan = array_sum($tunjangan);
        $totalPotongan = array_sum($potongan);
        $bruto = $employee['gaji_pokok'] + $totalTunjangan;

        $employee['tunjangan'] = $tunjangan;
        $employee['potongan'] = $potongan;
        $employee['total_tunjangan'] = $totalTunjangan;
        $employee['total_potongan'] = $totalPotongan;
        $employee['gaji_bruto'] = $bruto;
        $employee['gaji_bersih'] = $bruto - $totalPotongan;
        $employee['masa_kerja'] = self::masaKerja($employee['tanggal_bergabung']);
        $employee['umur'] = Carbon::parse($employee['tanggal_lahir'])->age;
        $employee['inisial'] = self::initials($employee['nama']);
        $employee['status_proses'] = self::currentPayrollStatus($employee['id']);

        return $employee;
    }

    protected static function initials(string $name): string
    {
        $words = preg_split('/\s+/', trim($name));
        $words = array_filter($words, static fn ($word) => $word !== '' && ! str_contains($word, '.'));

        return strtoupper(implode('', array_map(
            static fn ($word) => mb_substr($word, 0, 1),
            array_slice(array_values($words), 0, 2)
        )));
    }

    protected static function masaKerja(string $tanggalBergabung): string
    {
        $start = Carbon::parse($tanggalBergabung);
        $end = Carbon::parse(self::TANGGAL_REFERENSI);

        if ($start->greaterThan($end)) {
            return '0 Tahun 0 Bulan';
        }

        $diff = $start->diff($end);

        return $diff->y.' Tahun '.$diff->m.' Bulan';
    }

    protected static function currentPayrollStatus(int $employeeId): string
    {
        return in_array($employeeId, [1, 2, 3, 4, 5, 6, 7, 8], true)
            ? 'Sudah Diproses'
            : 'Belum Diproses';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function activeEmployees(): array
    {
        return array_values(array_filter(
            self::employees(),
            static fn (array $employee) => $employee['status_aktif'] === 'Aktif'
        ));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function inactiveEmployees(): array
    {
        return array_values(array_filter(
            self::employees(),
            static fn (array $employee) => $employee['status_aktif'] !== 'Aktif'
        ));
    }

    public static function findEmployee(int $id): ?array
    {
        foreach (self::employees() as $employee) {
            if ((int) $employee['id'] === $id) {
                return $employee;
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function jabatan(): array
    {
        $employees = self::employees();
        $master = [
            'Kepala Sekolah' => 'Memimpin dan mengoordinasikan seluruh kegiatan sekolah.',
            'Wakil Kepala Sekolah' => 'Membantu kepala sekolah pada bidang akademik dan kesiswaan.',
            'Guru Kelas' => 'Mengampu pembelajaran tematik pada kelas tertentu.',
            'Guru Mata Pelajaran' => 'Mengampu mata pelajaran sesuai bidang keahlian.',
            'Guru Pendamping' => 'Mendampingi pembelajaran dan kegiatan siswa.',
            'Tata Usaha' => 'Mengelola administrasi umum dan kearsipan sekolah.',
            'Bendahara' => 'Mengelola administrasi keuangan sekolah.',
            'Operator Sekolah' => 'Mengelola data dan sistem informasi sekolah.',
            'Tenaga Perpustakaan' => 'Mengelola layanan dan koleksi perpustakaan.',
            'Petugas Kebersihan' => 'Menjaga kebersihan dan kenyamanan lingkungan sekolah.',
        ];

        $result = [];

        foreach ($master as $nama => $keterangan) {
            $filtered = array_filter(
                $employees,
                static fn (array $employee) => $employee['jabatan'] === $nama
            );

            $aktif = array_filter(
                $filtered,
                static fn (array $employee) => $employee['status_aktif'] === 'Aktif'
            );

            $result[] = [
                'nama' => $nama,
                'keterangan' => $keterangan,
                'jumlah' => count($filtered),
                'jumlah_aktif' => count($aktif),
                'pegawai' => array_values($filtered),
            ];
        }

        return $result;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function unitKerja(): array
    {
        $employees = self::employees();
        $master = [
            'Pimpinan' => 'Kepala sekolah dan wakil kepala sekolah.',
            'Tata Usaha' => 'Administrasi umum, operator, dan kearsipan.',
            'Bidang Akademik' => 'Pengembangan kurikulum dan pembelajaran.',
            'Bidang Kesiswaan' => 'Pembinaan siswa dan kegiatan sekolah.',
            'Bidang Keuangan' => 'Pengelolaan administrasi keuangan sekolah.',
            'Sarana dan Prasarana' => 'Perpustakaan, kebersihan, dan fasilitas sekolah.',
            'Tenaga Pendidik' => 'Guru kelas dan guru mata pelajaran.',
        ];

        $result = [];

        foreach ($master as $nama => $keterangan) {
            $filtered = array_filter(
                $employees,
                static fn (array $employee) => $employee['unit_kerja'] === $nama
            );

            $aktif = array_filter(
                $filtered,
                static fn (array $employee) => $employee['status_aktif'] === 'Aktif'
            );

            $result[] = [
                'nama' => $nama,
                'keterangan' => $keterangan,
                'jumlah' => count($filtered),
                'jumlah_aktif' => count($aktif),
                'pegawai' => array_values($filtered),
            ];
        }

        return $result;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function statusKepegawaian(): array
    {
        $employees = self::employees();
        $master = [
            'Pegawai Tetap' => 'Pegawai dengan status tetap dan hak penuh.',
            'Pegawai Tidak Tetap' => 'Pegawai dengan masa kerja terbatas.',
            'Pegawai Kontrak' => 'Pegawai dengan perjanjian kerja waktu tertentu.',
            'Pegawai Honorer' => 'Pegawai honorer dengan imbalan bulanan.',
            'Guru Tetap Yayasan' => 'Guru tetap yang diangkat oleh yayasan.',
            'Guru Tidak Tetap' => 'Guru tidak tetap dengan kontrak berkala.',
        ];

        $result = [];

        foreach ($master as $nama => $keterangan) {
            $filtered = array_filter(
                $employees,
                static fn (array $employee) => $employee['status_kepegawaian'] === $nama
            );

            $aktif = array_filter(
                $filtered,
                static fn (array $employee) => $employee['status_aktif'] === 'Aktif'
            );

            $result[] = [
                'nama' => $nama,
                'keterangan' => $keterangan,
                'jumlah' => count($filtered),
                'jumlah_aktif' => count($aktif),
                'pegawai' => array_values($filtered),
            ];
        }

        return $result;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function documents(): array
    {
        $employees = self::employees();
        $jenis = [
            ['jenis' => 'SK Pengangkatan', 'prefix' => 'SK-PNG', 'kode' => 'SK'],
            ['jenis' => 'SK Pembagian Tugas', 'prefix' => 'SK-TGS', 'kode' => 'SK'],
            ['jenis' => 'Ijazah', 'prefix' => 'IJZ', 'kode' => 'IJ'],
            ['jenis' => 'KTP', 'prefix' => 'KTP', 'kode' => 'KTP'],
            ['jenis' => 'Kartu Keluarga', 'prefix' => 'KK', 'kode' => 'KK'],
            ['jenis' => 'Sertifikat', 'prefix' => 'SRT', 'kode' => 'SRT'],
            ['jenis' => 'Dokumen Lainnya', 'prefix' => 'DOC', 'kode' => 'DLL'],
        ];

        $statuses = ['Tersedia', 'Tersedia', 'Menunggu Verifikasi', 'Tersedia', 'Tidak Ada', 'Tersedia', 'Tersedia'];
        $result = [];
        $counter = 1;

        foreach ($employees as $index => $employee) {
            $jumlah = 3 + ($employee['id'] % 4);

            for ($i = 0; $i < $jumlah; $i++) {
                $item = $jenis[($index + $i) % count($jenis)];
                $status = $statuses[($index + $i) % count($statuses)];

                $result[] = [
                    'id' => $counter,
                    'pegawai_id' => $employee['id'],
                    'pegawai' => $employee['nama'],
                    'jabatan' => $employee['jabatan'],
                    'jenis' => $item['jenis'],
                    'kode' => $item['kode'],
                    'nomor' => $item['prefix'].'/'.str_pad((string) $counter, 3, '0', STR_PAD_LEFT).'/2026',
                    'tanggal' => Carbon::parse('2026-01-05')->addDays(($index * 9 + $i * 3) % 300)->format('Y-m-d'),
                    'status' => $status,
                    'keterangan' => $status === 'Tersedia'
                        ? 'Dokumen sudah diunggah dan terverifikasi.'
                        : ($status === 'Menunggu Verifikasi'
                            ? 'Dokumen menunggu verifikasi bagian kepegawaian.'
                            : 'Dokumen belum diunggah oleh pegawai.'),
                ];

                $counter++;
            }
        }

        return $result;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function riwayatKepegawaian(): array
    {
        $employees = self::employees();
        $result = [];
        $counter = 1;

        $referensi = Carbon::parse(self::TANGGAL_REFERENSI);

        foreach ($employees as $employee) {
            $mulai = Carbon::parse($employee['tanggal_bergabung']);

            $pengangkatan = $mulai->copy()->addYear();
            if ($pengangkatan->greaterThan($referensi)) {
                $pengangkatan = $referensi->copy()->subMonth();
            }
            if ($pengangkatan->lessThan($mulai)) {
                $pengangkatan = $mulai->copy();
            }

            $perubahan = $referensi->copy()->subMonths(6)->subDays($employee['id']);
            if ($perubahan->lessThan($mulai)) {
                $perubahan = $mulai->copy()->addMonth();
            }
            if ($perubahan->greaterThan($referensi)) {
                $perubahan = $referensi->copy();
            }

            $events = [
                [
                    'tanggal' => $mulai->format('Y-m-d'),
                    'jenis' => 'Mulai Bekerja',
                    'keterangan' => 'Mulai bertugas sebagai '.$employee['jabatan'].' di '.$employee['unit_kerja'].'.',
                    'no_sk' => 'SK-MULAI/'.str_pad((string) $employee['id'], 3, '0', STR_PAD_LEFT),
                ],
                [
                    'tanggal' => $pengangkatan->format('Y-m-d'),
                    'jenis' => 'Pengangkatan',
                    'keterangan' => 'Diangkat pada posisi '.$employee['jabatan'].' dengan status '.$employee['status_kepegawaian'].'.',
                    'no_sk' => 'SK-ANGKAT/'.str_pad((string) $employee['id'], 3, '0', STR_PAD_LEFT),
                ],
                [
                    'tanggal' => $perubahan->format('Y-m-d'),
                    'jenis' => 'Perubahan Jabatan',
                    'keterangan' => 'Penyesuaian jabatan menjadi '.$employee['jabatan'].'.',
                    'no_sk' => 'SK-JABAT/'.str_pad((string) $employee['id'], 3, '0', STR_PAD_LEFT),
                ],
            ];

            $perubahanUnit = $perubahan->copy()->subDays(20);
            if ($perubahanUnit->lessThan($mulai)) {
                $perubahanUnit = $mulai->copy();
            }

            $perubahanStatus = $perubahan->copy()->addDays(20);
            if ($perubahanStatus->greaterThan($referensi)) {
                $perubahanStatus = $referensi->copy();
            }

            $events[] = [
                'tanggal' => $perubahanUnit->format('Y-m-d'),
                'jenis' => 'Perubahan Unit Kerja',
                'keterangan' => 'Penempatan unit kerja pada '.$employee['unit_kerja'].'.',
                'no_sk' => 'SK-UNIT/'.str_pad((string) $employee['id'], 3, '0', STR_PAD_LEFT),
            ];

            $events[] = [
                'tanggal' => $perubahanStatus->format('Y-m-d'),
                'jenis' => 'Perubahan Status',
                'keterangan' => 'Penetapan status kepegawaian menjadi '.$employee['status_kepegawaian'].'.',
                'no_sk' => 'SK-STAT/'.str_pad((string) $employee['id'], 3, '0', STR_PAD_LEFT),
            ];

            foreach ($events as $event) {
                $result[] = array_merge($event, [
                    'id' => $counter++,
                    'pegawai_id' => $employee['id'],
                    'pegawai' => $employee['nama'],
                    'jabatan' => $employee['jabatan'],
                ]);
            }
        }

        usort($result, static fn ($a, $b) => strcmp($b['tanggal'], $a['tanggal']));

        return $result;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function kontrak(): array
    {
        $employees = self::employees();
        $byId = [];
        foreach ($employees as $employee) {
            $byId[$employee['id']] = $employee;
        }

        $raw = [
            ['pegawai_id' => 8, 'jenis' => 'PKWT', 'mulai' => '2026-07-01', 'akhir' => '2027-06-30', 'status' => 'Aktif'],
            ['pegawai_id' => 12, 'jenis' => 'PKWT', 'mulai' => '2025-07-01', 'akhir' => '2026-06-30', 'status' => 'Selesai'],
            ['pegawai_id' => 14, 'jenis' => 'Kontrak Honorer', 'mulai' => '2025-01-01', 'akhir' => '2025-12-31', 'status' => 'Selesai'],
            ['pegawai_id' => 5, 'jenis' => 'PKWT', 'mulai' => '2026-07-01', 'akhir' => '2027-06-30', 'status' => 'Aktif'],
            ['pegawai_id' => 9, 'jenis' => 'PKWT', 'mulai' => '2026-01-01', 'akhir' => '2026-12-31', 'status' => 'Akan Berakhir'],
            ['pegawai_id' => 10, 'jenis' => 'Kontrak Honorer', 'mulai' => '2026-08-01', 'akhir' => '2027-07-31', 'status' => 'Aktif'],
            ['pegawai_id' => 11, 'jenis' => 'PKWT', 'mulai' => '2026-07-01', 'akhir' => '2027-06-30', 'status' => 'Aktif'],
            ['pegawai_id' => 6, 'jenis' => 'PKWT', 'mulai' => '2024-07-01', 'akhir' => '2027-06-30', 'status' => 'Aktif'],
        ];

        $result = [];
        $counter = 1;

        foreach ($raw as $item) {
            $employee = $byId[$item['pegawai_id']] ?? null;

            if (! $employee) {
                continue;
            }

            $result[] = [
                'id' => $counter,
                'nomor' => 'PK/'.str_pad((string) $counter, 3, '0', STR_PAD_LEFT).'/HRD/2026',
                'pegawai_id' => $employee['id'],
                'pegawai' => $employee['nama'],
                'jabatan' => $employee['jabatan'],
                'jenis' => $item['jenis'],
                'mulai' => $item['mulai'],
                'akhir' => $item['akhir'],
                'status' => $item['status'],
            ];

            $counter++;
        }

        return $result;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function cuti(): array
    {
        $employees = self::employees();
        $byId = [];
        foreach ($employees as $employee) {
            $byId[$employee['id']] = $employee;
        }

        $raw = [
            ['pegawai_id' => 7, 'jenis' => 'Cuti Tahunan', 'mulai' => '2026-12-21', 'selesai' => '2026-12-24', 'alasan' => 'Liburan keluarga akhir tahun.', 'status' => 'Disetujui'],
            ['pegawai_id' => 4, 'jenis' => 'Cuti Tahunan', 'mulai' => '2026-12-28', 'selesai' => '2026-12-31', 'alasan' => 'Keperluan keluarga.', 'status' => 'Menunggu'],
            ['pegawai_id' => 8, 'jenis' => 'Izin', 'mulai' => '2026-11-18', 'selesai' => '2026-11-18', 'alasan' => 'Mengurus dokumen kependudukan.', 'status' => 'Disetujui'],
            ['pegawai_id' => 3, 'jenis' => 'Cuti Sakit', 'mulai' => '2026-11-10', 'selesai' => '2026-11-12', 'alasan' => 'Istirahat sesuai surat keterangan dokter.', 'status' => 'Disetujui'],
            ['pegawai_id' => 10, 'jenis' => 'Izin Keperluan Keluarga', 'mulai' => '2026-11-25', 'selesai' => '2026-11-26', 'alasan' => 'Mendampingi anggota keluarga yang sakit.', 'status' => 'Menunggu'],
            ['pegawai_id' => 6, 'jenis' => 'Cuti Tahunan', 'mulai' => '2026-12-07', 'selesai' => '2026-12-09', 'alasan' => 'Acara keluarga.', 'status' => 'Ditolak'],
            ['pegawai_id' => 9, 'jenis' => 'Izin', 'mulai' => '2026-11-27', 'selesai' => '2026-11-27', 'alasan' => 'Keperluan administrasi pribadi.', 'status' => 'Disetujui'],
            ['pegawai_id' => 11, 'jenis' => 'Cuti Tahunan', 'mulai' => '2026-12-14', 'selesai' => '2026-12-16', 'alasan' => 'Pulang kampung.', 'status' => 'Menunggu'],
            ['pegawai_id' => 4, 'jenis' => 'Cuti Tahunan', 'mulai' => '2026-11-05', 'selesai' => '2026-11-06', 'alasan' => 'Keperluan keluarga.', 'status' => 'Disetujui'],
            ['pegawai_id' => 7, 'jenis' => 'Izin', 'mulai' => '2026-11-13', 'selesai' => '2026-11-13', 'alasan' => 'Menghadiri acara sekolah anak.', 'status' => 'Disetujui'],
            ['pegawai_id' => 13, 'jenis' => 'Cuti Tahunan', 'mulai' => '2026-11-23', 'selesai' => '2026-11-24', 'alasan' => 'Keperluan keluarga.', 'status' => 'Disetujui'],
        ];

        $result = [];
        $counter = 1;

        foreach ($raw as $item) {
            $employee = $byId[$item['pegawai_id']] ?? null;

            if (! $employee) {
                continue;
            }

            $mulai = Carbon::parse($item['mulai']);
            $selesai = Carbon::parse($item['selesai']);
            $durasi = $mulai->diffInDays($selesai) + 1;

            $result[] = [
                'id' => $counter,
                'pegawai_id' => $employee['id'],
                'pegawai' => $employee['nama'],
                'jabatan' => $employee['jabatan'],
                'jenis' => $item['jenis'],
                'mulai' => $item['mulai'],
                'selesai' => $item['selesai'],
                'durasi' => $durasi,
                'alasan' => $item['alasan'],
                'status' => $item['status'],
            ];

            $counter++;
        }

        usort($result, static fn ($a, $b) => strcmp($b['mulai'], $a['mulai']));

        return $result;
    }

    /**
     * Pemetaan cuti/izin yang disetujui untuk membentuk data presensi yang konsisten.
     *
     * @return array<int, array<string, string>>
     */
    protected static function approvedLeaveMap(): array
    {
        $map = [];

        foreach (self::cuti() as $cuti) {
            if ($cuti['status'] !== 'Disetujui') {
                continue;
            }

            $status = match ($cuti['jenis']) {
                'Cuti Sakit' => 'Sakit',
                'Izin', 'Izin Keperluan Keluarga' => 'Izin',
                default => 'Cuti',
            };

            $cursor = Carbon::parse($cuti['mulai']);
            $end = Carbon::parse($cuti['selesai']);

            while ($cursor->lessThanOrEqualTo($end)) {
                $map[$cuti['pegawai_id']][$cursor->format('Y-m-d')] = $status;
                $cursor->addDay();
            }
        }

        return $map;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function presensiRecords(): array
    {
        $employees = self::activeEmployees();
        $leaveMap = self::approvedLeaveMap();
        $start = Carbon::parse('2026-11-02');
        $end = Carbon::parse(self::TANGGAL_REFERENSI);
        $records = [];

        for ($date = $start->copy(); $date->lessThanOrEqualTo($end); $date->addDay()) {
            if ($date->isWeekend()) {
                continue;
            }

            $tanggal = $date->format('Y-m-d');
            $hari = (int) $date->format('j');

            foreach ($employees as $employee) {
                $status = $leaveMap[$employee['id']][$tanggal] ?? null;

                if (! $status) {
                    $seed = ($employee['id'] * 7 + $hari + (int) $date->format('N')) % 23;

                    if ($seed === 0) {
                        $status = 'Alpha';
                    } elseif ($seed <= 2) {
                        $status = 'Terlambat';
                    } else {
                        $status = 'Hadir';
                    }
                }

                $hadir = in_array($status, ['Hadir', 'Terlambat'], true);

                if ($hadir) {
                    $seedJam = ($employee['id'] * 3 + $hari) % 20;
                    $jamMasuk = $status === 'Terlambat'
                        ? sprintf('07:%02d', 20 + ($seedJam % 40))
                        : sprintf('07:%02d', $seedJam % 10);
                    $jamPulang = sprintf('15:%02d', $seedJam % 20);
                } else {
                    $jamMasuk = '-';
                    $jamPulang = '-';
                }

                $records[] = [
                    'tanggal' => $tanggal,
                    'tanggal_label' => $date->translatedFormat('d M Y'),
                    'pegawai_id' => $employee['id'],
                    'pegawai' => $employee['nama'],
                    'inisial' => $employee['inisial'],
                    'jabatan' => $employee['jabatan'],
                    'unit_kerja' => $employee['unit_kerja'],
                    'jam_masuk' => $jamMasuk,
                    'jam_pulang' => $jamPulang,
                    'status' => $status,
                ];
            }
        }

        return $records;
    }

    /**
     * @return array<int, string>
     */
    public static function presensiDates(): array
    {
        $dates = array_values(array_unique(array_column(self::presensiRecords(), 'tanggal')));
        rsort($dates);

        return $dates;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function presensiByDate(string $tanggal, ?string $status = null): array
    {
        $records = array_values(array_filter(
            self::presensiRecords(),
            static fn (array $record) => $record['tanggal'] === $tanggal
        ));

        if ($status) {
            $records = array_values(array_filter(
                $records,
                static fn (array $record) => $record['status'] === $status
            ));
        }

        return $records;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function rekapPresensi(): array
    {
        $records = self::presensiRecords();
        $statuses = ['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Cuti', 'Alpha'];
        $result = [];

        foreach (self::activeEmployees() as $employee) {
            $counts = array_fill_keys($statuses, 0);
            $hariKerja = 0;

            foreach ($records as $record) {
                if ($record['pegawai_id'] !== $employee['id']) {
                    continue;
                }

                $counts[$record['status']] = ($counts[$record['status']] ?? 0) + 1;
                $hariKerja++;
            }

            $persentase = $hariKerja > 0
                ? round((($counts['Hadir'] + $counts['Terlambat']) / $hariKerja) * 100, 1)
                : 0;

            $result[] = [
                'pegawai_id' => $employee['id'],
                'pegawai' => $employee['nama'],
                'inisial' => $employee['inisial'],
                'jabatan' => $employee['jabatan'],
                'unit_kerja' => $employee['unit_kerja'],
                'hari_kerja' => $hariKerja,
                'hadir' => $counts['Hadir'],
                'terlambat' => $counts['Terlambat'],
                'izin' => $counts['Izin'],
                'sakit' => $counts['Sakit'],
                'cuti' => $counts['Cuti'],
                'alpha' => $counts['Alpha'],
                'persentase' => $persentase,
            ];
        }

        usort($result, static fn ($a, $b) => $b['persentase'] <=> $a['persentase']);

        return $result;
    }

    /**
     * @return array<string, mixed>
     */
    public static function rekapPresensiSummary(): array
    {
        $rows = self::rekapPresensi();

        $summary = [
            'jumlah_pegawai' => count($rows),
            'hari_kerja' => $rows[0]['hari_kerja'] ?? 0,
            'hadir' => array_sum(array_column($rows, 'hadir')),
            'terlambat' => array_sum(array_column($rows, 'terlambat')),
            'izin' => array_sum(array_column($rows, 'izin')),
            'sakit' => array_sum(array_column($rows, 'sakit')),
            'cuti' => array_sum(array_column($rows, 'cuti')),
            'alpha' => array_sum(array_column($rows, 'alpha')),
        ];

        $total = max(1, $summary['hadir'] + $summary['terlambat'] + $summary['izin'] + $summary['sakit'] + $summary['cuti'] + $summary['alpha']);
        $summary['persentase'] = round((($summary['hadir'] + $summary['terlambat']) / $total) * 100, 1);

        return $summary;
    }

    /**
     * Master komponen penggajian.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function komponenGaji(): array
    {
        return [
            ['kode' => 'GAPOK', 'nama' => 'Gaji Pokok', 'kategori' => 'Pendapatan', 'jenis_perhitungan' => 'Nominal Tetap', 'nominal' => 4500000, 'status' => 'Aktif'],
            ['kode' => 'TJ-JAB', 'nama' => 'Tunjangan Jabatan', 'kategori' => 'Pendapatan', 'jenis_perhitungan' => 'Nominal Tetap', 'nominal' => 750000, 'status' => 'Aktif'],
            ['kode' => 'TJ-TRA', 'nama' => 'Tunjangan Transportasi', 'kategori' => 'Pendapatan', 'jenis_perhitungan' => 'Nominal Tetap', 'nominal' => 500000, 'status' => 'Aktif'],
            ['kode' => 'TJ-MAK', 'nama' => 'Tunjangan Makan', 'kategori' => 'Pendapatan', 'jenis_perhitungan' => 'Nominal Tetap', 'nominal' => 400000, 'status' => 'Aktif'],
            ['kode' => 'TJ-HAD', 'nama' => 'Tunjangan Kehadiran', 'kategori' => 'Pendapatan', 'jenis_perhitungan' => 'Nominal Tetap', 'nominal' => 300000, 'status' => 'Aktif'],
            ['kode' => 'TJ-MSK', 'nama' => 'Tunjangan Masa Kerja', 'kategori' => 'Pendapatan', 'jenis_perhitungan' => 'Persentase', 'nominal' => 2, 'status' => 'Aktif'],
            ['kode' => 'TJ-FUN', 'nama' => 'Tunjangan Fungsional', 'kategori' => 'Pendapatan', 'jenis_perhitungan' => 'Nominal Tetap', 'nominal' => 500000, 'status' => 'Aktif'],
            ['kode' => 'TJ-LAIN', 'nama' => 'Tunjangan Lainnya', 'kategori' => 'Pendapatan', 'jenis_perhitungan' => 'Nominal Tetap', 'nominal' => 0, 'status' => 'Nonaktif'],
            ['kode' => 'PT-BPJS-KES', 'nama' => 'BPJS Kesehatan', 'kategori' => 'Potongan', 'jenis_perhitungan' => 'Persentase', 'nominal' => 1, 'status' => 'Aktif'],
            ['kode' => 'PT-BPJS-TK', 'nama' => 'BPJS Ketenagakerjaan', 'kategori' => 'Potongan', 'jenis_perhitungan' => 'Persentase', 'nominal' => 2, 'status' => 'Aktif'],
            ['kode' => 'PT-TELAT', 'nama' => 'Potongan Keterlambatan', 'kategori' => 'Potongan', 'jenis_perhitungan' => 'Nominal Tetap', 'nominal' => 25000, 'status' => 'Aktif'],
            ['kode' => 'PT-ABSEN', 'nama' => 'Potongan Ketidakhadiran', 'kategori' => 'Potongan', 'jenis_perhitungan' => 'Nominal Tetap', 'nominal' => 100000, 'status' => 'Aktif'],
            ['kode' => 'PT-PINJ', 'nama' => 'Potongan Pinjaman', 'kategori' => 'Potongan', 'jenis_perhitungan' => 'Nominal Tetap', 'nominal' => 0, 'status' => 'Aktif'],
            ['kode' => 'PT-LAIN', 'nama' => 'Potongan Lainnya', 'kategori' => 'Potongan', 'jenis_perhitungan' => 'Nominal Tetap', 'nominal' => 0, 'status' => 'Nonaktif'],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function periodes(): array
    {
        return [
            ['kode' => '2026-06', 'label' => 'Juni 2026', 'singkat' => 'Jun', 'tanggal_proses' => '2026-07-01'],
            ['kode' => '2026-07', 'label' => 'Juli 2026', 'singkat' => 'Jul', 'tanggal_proses' => '2026-08-01'],
            ['kode' => '2026-08', 'label' => 'Agustus 2026', 'singkat' => 'Agu', 'tanggal_proses' => '2026-09-01'],
            ['kode' => '2026-09', 'label' => 'September 2026', 'singkat' => 'Sep', 'tanggal_proses' => '2026-10-01'],
            ['kode' => '2026-10', 'label' => 'Oktober 2026', 'singkat' => 'Okt', 'tanggal_proses' => '2026-11-01'],
            ['kode' => '2026-11', 'label' => 'November 2026', 'singkat' => 'Nov', 'tanggal_proses' => '2026-12-01'],
        ];
    }

    public static function periodeLabel(string $kode): string
    {
        foreach (self::periodes() as $periode) {
            if ($periode['kode'] === $kode) {
                return $periode['label'];
            }
        }

        return $kode;
    }

    /**
     * Rincian penggajian untuk periode tertentu.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function payrollForPeriod(string $periode): array
    {
        $rows = [];

        foreach (self::activeEmployees() as $employee) {
            $status = $periode === self::PERIODE_AKTIF
                ? $employee['status_proses']
                : 'Dibayarkan';

            $rows[] = [
                'pegawai_id' => $employee['id'],
                'nip' => $employee['nip'],
                'pegawai' => $employee['nama'],
                'inisial' => $employee['inisial'],
                'jabatan' => $employee['jabatan'],
                'unit_kerja' => $employee['unit_kerja'],
                'status_kepegawaian' => $employee['status_kepegawaian'],
                'gaji_pokok' => $employee['gaji_pokok'],
                'tunjangan' => $employee['tunjangan'],
                'potongan' => $employee['potongan'],
                'total_tunjangan' => $employee['total_tunjangan'],
                'total_potongan' => $employee['total_potongan'],
                'gaji_bruto' => $employee['gaji_bruto'],
                'gaji_bersih' => $employee['gaji_bersih'],
                'status_proses' => $status,
                'periode' => $periode,
                'bank' => $employee['bank'],
                'no_rekening' => $employee['no_rekening'],
            ];
        }

        return $rows;
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array<string, mixed>
     */
    public static function payrollSummary(array $rows): array
    {
        return [
            'jumlah_pegawai' => count($rows),
            'gaji_pokok' => array_sum(array_column($rows, 'gaji_pokok')),
            'total_tunjangan' => array_sum(array_column($rows, 'total_tunjangan')),
            'total_potongan' => array_sum(array_column($rows, 'total_potongan')),
            'gaji_bruto' => array_sum(array_column($rows, 'gaji_bruto')),
            'gaji_bersih' => array_sum(array_column($rows, 'gaji_bersih')),
            'sudah_diproses' => count(array_filter($rows, static fn ($row) => $row['status_proses'] !== 'Belum Diproses')),
            'belum_diproses' => count(array_filter($rows, static fn ($row) => $row['status_proses'] === 'Belum Diproses')),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function payrollHistory(): array
    {
        $result = [];

        foreach (self::periodes() as $periode) {
            $rows = self::payrollForPeriod($periode['kode']);
            $summary = self::payrollSummary($rows);

            $result[] = [
                'periode' => $periode['kode'],
                'label' => $periode['label'],
                'singkat' => $periode['singkat'],
                'tanggal_proses' => $periode['tanggal_proses'],
                'jumlah_pegawai' => $summary['jumlah_pegawai'],
                'gaji_pokok' => $summary['gaji_pokok'],
                'total_tunjangan' => $summary['total_tunjangan'],
                'total_potongan' => $summary['total_potongan'],
                'gaji_bruto' => $summary['gaji_bruto'],
                'gaji_bersih' => $summary['gaji_bersih'],
                'status' => $periode['kode'] === self::PERIODE_AKTIF ? 'Diproses' : 'Dibayarkan',
                'rows' => $rows,
            ];
        }

        usort($result, static fn ($a, $b) => strcmp($b['periode'], $a['periode']));

        return $result;
    }

    /**
     * @return array<string, mixed>
     */
    public static function payrollDashboard(?string $periode = null): array
    {
        $periode = $periode ?: self::PERIODE_AKTIF;
        $rows = self::payrollForPeriod($periode);
        $summary = self::payrollSummary($rows);
        $history = self::payrollHistory();

        $summary['periode'] = $periode;
        $summary['periode_label'] = self::periodeLabel($periode);
        $summary['rows'] = $rows;
        $summary['history'] = $history;
        $summary['chart_labels'] = array_reverse(array_column($history, 'singkat'));
        $summary['chart_bruto'] = array_map(
            static fn ($item) => round($item['gaji_bruto'] / 1000000, 1),
            array_reverse($history)
        );
        $summary['chart_bersih'] = array_map(
            static fn ($item) => round($item['gaji_bersih'] / 1000000, 1),
            array_reverse($history)
        );

        return $summary;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function slip(string $periode, ?int $employeeId = null): ?array
    {
        $rows = self::payrollForPeriod($periode);

        if (empty($rows)) {
            return null;
        }

        $row = null;

        foreach ($rows as $item) {
            if ($employeeId !== null && (int) $item['pegawai_id'] === $employeeId) {
                $row = $item;
                break;
            }
        }

        $row = $row ?: $rows[0];
        $row['periode_label'] = self::periodeLabel($periode);
        $row['tanggal_pembayaran'] = self::periodeLabel($periode);
        $row['keterangan'] = 'Slip gaji ini merupakan dokumen simulasi. Nilai dan tanggal pembayaran belum berasal dari transaksi keuangan.';

        return $row;
    }

    /**
     * Statistik dashboard kepegawaian.
     *
     * @return array<string, mixed>
     */
    public static function dashboardStats(): array
    {
        $employees = self::employees();
        $aktif = self::activeEmployees();
        $nonaktif = self::inactiveEmployees();

        $guru = array_filter($employees, static fn ($employee) => $employee['kategori'] === 'Guru');
        $tendik = array_filter($employees, static fn ($employee) => $employee['kategori'] === 'Tenaga Kependidikan');

        $unit = [];
        foreach (self::unitKerja() as $item) {
            $unit[] = ['nama' => $item['nama'], 'jumlah' => $item['jumlah'], 'aktif' => $item['jumlah_aktif']];
        }

        $status = [];
        foreach (self::statusKepegawaian() as $item) {
            $status[] = ['nama' => $item['nama'], 'jumlah' => $item['jumlah'], 'aktif' => $item['jumlah_aktif']];
        }

        $terbaru = $employees;
        usort($terbaru, static fn ($a, $b) => strcmp($b['tanggal_bergabung'], $a['tanggal_bergabung']));

        $pensiun = array_values(array_filter(
            $employees,
            static fn ($employee) => $employee['umur'] >= 54 && $employee['status_aktif'] === 'Aktif'
        ));
        usort($pensiun, static fn ($a, $b) => $b['umur'] <=> $a['umur']);

        $payroll = self::payrollDashboard();

        return [
            'total' => count($employees),
            'aktif' => count($aktif),
            'nonaktif' => count($nonaktif),
            'guru' => count($guru),
            'tendik' => count($tendik),
            'guru_aktif' => count(array_filter($guru, static fn ($employee) => $employee['status_aktif'] === 'Aktif')),
            'tendik_aktif' => count(array_filter($tendik, static fn ($employee) => $employee['status_aktif'] === 'Aktif')),
            'unit' => $unit,
            'status' => $status,
            'terbaru' => array_slice($terbaru, 0, 5),
            'pensiun' => array_slice($pensiun, 0, 5),
            'payroll' => $payroll,
        ];
    }

    /**
     * Data untuk halaman laporan penggajian.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function laporanPenggajian(): array
    {
        $history = self::payrollHistory();

        usort($history, static fn ($a, $b) => strcmp($b['periode'], $a['periode']));

        return $history;
    }
}
