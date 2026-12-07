<?php

namespace App\Services\Gtk;

use Carbon\Carbon;

/**
 * Penyimpan state demo Gelar Tutur Karya.
 *
 * Seluruh data pada class ini adalah data dummy. Tidak ada model, query,
 * migration, maupun penyimpanan permanen. State hanya disimpan pada session
 * browser agar antar halaman demo tetap konsisten selama sesi berjalan.
 */
class GtkDemoStore
{
    public const SESSION_KEY = 'gtk_demo_state';

    public const STUDENT_SESSION_KEY = 'gtk_demo_student';

    public const DEMO_NOW = '2026-11-25 10:00:00';

    public array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public static function load(): self
    {
        $data = session(self::SESSION_KEY);

        if (! is_array($data) || empty($data['kegiatan'])) {
            $data = self::seed();
            session([self::SESSION_KEY => $data]);
        }

        return new self($data);
    }

    public static function reset(): self
    {
        $data = self::seed();
        session([self::SESSION_KEY => $data]);

        return new self($data);
    }

    public function save(): void
    {
        session([self::SESSION_KEY => $this->data]);
    }

    /*
    |--------------------------------------------------------------------------
    | Master data
    |--------------------------------------------------------------------------
    */

    public static function jenjangMaster(): array
    {
        return [
            ['id' => 'SD', 'nama' => 'SD', 'sekolah' => 'SD Islam Al Hidayah', 'warna' => 'primary', 'icon' => 'ri-school-line'],
            ['id' => 'TK', 'nama' => 'TK', 'sekolah' => 'TK IT Al Hidayah', 'warna' => 'success', 'icon' => 'ri-parent-line'],
            ['id' => 'KB', 'nama' => 'KB', 'sekolah' => 'KB IT Al Hidayah', 'warna' => 'warning', 'icon' => 'ri-seedling-line'],
        ];
    }

    public static function kelasMaster(): array
    {
        return [
            ['id' => 'SD-1A', 'nama' => 'Kelas 1A', 'jenjang_id' => 'SD'],
            ['id' => 'SD-1B', 'nama' => 'Kelas 1B', 'jenjang_id' => 'SD'],
            ['id' => 'SD-2A', 'nama' => 'Kelas 2A', 'jenjang_id' => 'SD'],
            ['id' => 'SD-2B', 'nama' => 'Kelas 2B', 'jenjang_id' => 'SD'],
            ['id' => 'TK-A1', 'nama' => 'TK A1', 'jenjang_id' => 'TK'],
            ['id' => 'TK-A2', 'nama' => 'TK A2', 'jenjang_id' => 'TK'],
            ['id' => 'TK-B1', 'nama' => 'TK B1', 'jenjang_id' => 'TK'],
            ['id' => 'KB-A', 'nama' => 'KB A', 'jenjang_id' => 'KB'],
            ['id' => 'KB-B', 'nama' => 'KB B', 'jenjang_id' => 'KB'],
        ];
    }

    public static function siswaMaster(): array
    {
        return [
            ['id' => 'S001', 'nama' => 'Ahmad Fauzan', 'nomor_induk' => '2026001', 'jenjang_id' => 'SD', 'kelas_id' => 'SD-1A', 'username' => 'ahmad.fauzan'],
            ['id' => 'S002', 'nama' => 'Siti Aisyah', 'nomor_induk' => '2026002', 'jenjang_id' => 'SD', 'kelas_id' => 'SD-1A', 'username' => 'siti.aisyah'],
            ['id' => 'S003', 'nama' => 'Muhammad Rizky', 'nomor_induk' => '2026003', 'jenjang_id' => 'SD', 'kelas_id' => 'SD-1A', 'username' => 'muhammad.rizky'],
            ['id' => 'S004', 'nama' => 'Zahra Putri', 'nomor_induk' => '2026004', 'jenjang_id' => 'SD', 'kelas_id' => 'SD-1A', 'username' => 'zahra.putri'],
            ['id' => 'S005', 'nama' => 'Fatih Ramadhan', 'nomor_induk' => '2026005', 'jenjang_id' => 'SD', 'kelas_id' => 'SD-1B', 'username' => 'fatih.ramadhan'],
            ['id' => 'S006', 'nama' => 'Aulia Safitri', 'nomor_induk' => '2026006', 'jenjang_id' => 'SD', 'kelas_id' => 'SD-1B', 'username' => 'aulia.safitri'],
            ['id' => 'S007', 'nama' => 'Bintang Pratama', 'nomor_induk' => '2026007', 'jenjang_id' => 'SD', 'kelas_id' => 'SD-1B', 'username' => 'bintang.pratama'],
            ['id' => 'S008', 'nama' => 'Nadia Khairunnisa', 'nomor_induk' => '2026008', 'jenjang_id' => 'SD', 'kelas_id' => 'SD-1B', 'username' => 'nadia.khairunnisa'],
            ['id' => 'S009', 'nama' => 'Rafi Alfarizi', 'nomor_induk' => '2026009', 'jenjang_id' => 'SD', 'kelas_id' => 'SD-2A', 'username' => 'rafi.alfarizi'],
            ['id' => 'S010', 'nama' => 'Keisha Putri', 'nomor_induk' => '2026010', 'jenjang_id' => 'SD', 'kelas_id' => 'SD-2A', 'username' => 'keisha.putri'],
            ['id' => 'S011', 'nama' => 'Alifah Zahra', 'nomor_induk' => '2026011', 'jenjang_id' => 'TK', 'kelas_id' => 'TK-A1', 'username' => 'alifah.zahra'],
            ['id' => 'S012', 'nama' => 'Yusuf Abdurrahman', 'nomor_induk' => '2026012', 'jenjang_id' => 'TK', 'kelas_id' => 'TK-A1', 'username' => 'yusuf.abdurrahman'],
            ['id' => 'S013', 'nama' => 'Khansa Aulia', 'nomor_induk' => '2026013', 'jenjang_id' => 'TK', 'kelas_id' => 'TK-A2', 'username' => 'khansa.aulia'],
            ['id' => 'S014', 'nama' => 'Ibrahim Malik', 'nomor_induk' => '2026014', 'jenjang_id' => 'TK', 'kelas_id' => 'TK-A2', 'username' => 'ibrahim.malik'],
            ['id' => 'S015', 'nama' => 'Syakira Ramadhani', 'nomor_induk' => '2026015', 'jenjang_id' => 'TK', 'kelas_id' => 'TK-B1', 'username' => 'syakira.ramadhani'],
            ['id' => 'S016', 'nama' => 'Umar Faruq', 'nomor_induk' => '2026016', 'jenjang_id' => 'TK', 'kelas_id' => 'TK-B1', 'username' => 'umar.faruq'],
            ['id' => 'S017', 'nama' => 'Aisyah Humaira', 'nomor_induk' => '2026017', 'jenjang_id' => 'KB', 'kelas_id' => 'KB-A', 'username' => 'aisyah.humaira'],
            ['id' => 'S018', 'nama' => 'Zaid Alfarizi', 'nomor_induk' => '2026018', 'jenjang_id' => 'KB', 'kelas_id' => 'KB-A', 'username' => 'zaid.alfarizi'],
            ['id' => 'S019', 'nama' => 'Mumtaz Hafiz', 'nomor_induk' => '2026019', 'jenjang_id' => 'KB', 'kelas_id' => 'KB-B', 'username' => 'mumtaz.hafiz'],
            ['id' => 'S020', 'nama' => 'Naila Safira', 'nomor_induk' => '2026020', 'jenjang_id' => 'KB', 'kelas_id' => 'KB-B', 'username' => 'naila.safira'],
        ];
    }

    public static function sesiMaster(): array
    {
        return [
            ['id' => 1, 'nama' => 'Sesi 1', 'jam_mulai' => '07:00', 'jam_selesai' => '08:00', 'urutan' => 1, 'aktif' => true],
            ['id' => 2, 'nama' => 'Sesi 2', 'jam_mulai' => '08:00', 'jam_selesai' => '09:00', 'urutan' => 2, 'aktif' => true],
            ['id' => 3, 'nama' => 'Sesi 3', 'jam_mulai' => '09:00', 'jam_selesai' => '10:00', 'urutan' => 3, 'aktif' => true],
            ['id' => 4, 'nama' => 'Sesi 4', 'jam_mulai' => '10:00', 'jam_selesai' => '11:00', 'urutan' => 4, 'aktif' => true],
            ['id' => 5, 'nama' => 'Sesi 5', 'jam_mulai' => '11:00', 'jam_selesai' => '12:00', 'urutan' => 5, 'aktif' => true],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Seeder demo
    |--------------------------------------------------------------------------
    */

    protected static function seed(): array
    {
        $now = self::DEMO_NOW;

        $kegiatan = [
            [
                'id' => 'KG-1',
                'nama' => 'Gelar Tutur Karya Semester Ganjil 2026/2027',
                'tahun_ajaran' => '2026/2027',
                'deskripsi' => 'Presentasi raport siswa kepada orang tua/wali pada akhir semester ganjil.',
                'pemilihan_mulai' => '2026-11-15 08:00',
                'pemilihan_selesai' => '2026-12-06 23:59',
                'perubahan_selesai' => '2026-12-06 23:59',
                'status' => 'Aktif',
                'created_at' => '2026-11-01 08:00',
            ],
            [
                'id' => 'KG-2',
                'nama' => 'Gelar Tutur Karya Semester Genap 2026/2027',
                'tahun_ajaran' => '2026/2027',
                'deskripsi' => 'Rencana kegiatan presentasi raport semester genap.',
                'pemilihan_mulai' => '2027-05-01 08:00',
                'pemilihan_selesai' => '2027-06-05 23:59',
                'perubahan_selesai' => '2027-06-05 23:59',
                'status' => 'Draft',
                'created_at' => '2026-11-20 09:00',
            ],
        ];

        $periode = [
            ['id' => 'PRD-1', 'kegiatan_id' => 'KG-1', 'jenjang_id' => 'SD', 'tanggal_mulai' => '2026-12-01', 'tanggal_selesai' => '2026-12-03', 'status' => 'Aktif'],
            ['id' => 'PRD-2', 'kegiatan_id' => 'KG-1', 'jenjang_id' => 'TK', 'tanggal_mulai' => '2026-12-02', 'tanggal_selesai' => '2026-12-05', 'status' => 'Aktif'],
            ['id' => 'PRD-3', 'kegiatan_id' => 'KG-1', 'jenjang_id' => 'KB', 'tanggal_mulai' => '2026-12-04', 'tanggal_selesai' => '2026-12-06', 'status' => 'Aktif'],
        ];

        $sesi = self::sesiMaster();
        $slots = [];
        $sessionIds = [1, 2, 3, 4];

        foreach ($periode as $item) {
            $start = Carbon::parse($item['tanggal_mulai']);
            $end = Carbon::parse($item['tanggal_selesai']);
            $classes = array_values(array_filter(
                self::kelasMaster(),
                static fn (array $kelas) => $kelas['jenjang_id'] === $item['jenjang_id']
            ));

            for ($date = $start->copy(); $date->lessThanOrEqualTo($end); $date->addDay()) {
                foreach ($classes as $kelas) {
                    foreach ($sessionIds as $sesiId) {
                        $slots[] = [
                            'id' => self::slotKeyFor('KG-1', $kelas['id'], $date->format('Y-m-d'), $sesiId),
                            'kegiatan_id' => 'KG-1',
                            'jenjang_id' => $item['jenjang_id'],
                            'kelas_id' => $kelas['id'],
                            'tanggal' => $date->format('Y-m-d'),
                            'sesi_id' => $sesiId,
                            'status' => 'aktif',
                        ];
                    }
                }
            }
        }

        // Beberapa slot sengaja dinonaktifkan agar kondisi demo lebih lengkap.
        foreach (['SD-1A|2026-12-03|4', 'TK-B1|2026-12-05|3', 'KB-B|2026-12-06|4'] as $key) {
            [$kelasId, $tanggal, $sesiId] = explode('|', $key);
            foreach ($slots as &$slot) {
                if ($slot['kelas_id'] === $kelasId && $slot['tanggal'] === $tanggal && (int) $slot['sesi_id'] === (int) $sesiId) {
                    $slot['status'] = 'dinonaktifkan';
                }
            }
            unset($slot);
        }

        $pemesanan = [];
        $riwayat = [];
        $counter = 1;

        $aktifBookings = [
            ['S001', 'SD-1A', '2026-12-01', 1, '2026-11-20 09:12:00'],
            ['S002', 'SD-1A', '2026-12-01', 2, '2026-11-21 10:30:00'],
            ['S003', 'SD-1A', '2026-12-01', 3, '2026-11-20 11:05:00'],
            ['S004', 'SD-1A', '2026-12-02', 1, '2026-11-22 08:40:00'],
            ['S005', 'SD-1B', '2026-12-01', 1, '2026-11-20 09:20:00'],
            ['S006', 'SD-1B', '2026-12-01', 2, '2026-11-21 13:15:00'],
            ['S007', 'SD-1B', '2026-12-02', 2, '2026-11-22 15:00:00'],
            ['S009', 'SD-2A', '2026-12-01', 1, '2026-11-23 08:10:00'],
            ['S011', 'TK-A1', '2026-12-02', 1, '2026-11-21 09:00:00'],
            ['S013', 'TK-A2', '2026-12-02', 2, '2026-11-21 10:15:00'],
            ['S015', 'TK-B1', '2026-12-03', 1, '2026-11-22 11:20:00'],
            ['S017', 'KB-A', '2026-12-04', 1, '2026-11-23 09:30:00'],
            ['S018', 'KB-A', '2026-12-04', 2, '2026-11-23 10:05:00'],
            ['S019', 'KB-B', '2026-12-05', 1, '2026-11-24 08:45:00'],
        ];

        foreach ($aktifBookings as $booking) {
            [$siswaId, $kelasId, $tanggal, $sesiId, $waktu] = $booking;
            $siswa = self::findIn(self::siswaMaster(), 'id', $siswaId);
            $slotId = self::slotKeyFor('KG-1', $kelasId, $tanggal, $sesiId);

            $pemesanan[] = [
                'id' => 'PM-'.str_pad((string) $counter, 3, '0', STR_PAD_LEFT),
                'siswa_id' => $siswaId,
                'kegiatan_id' => 'KG-1',
                'slot_id' => $slotId,
                'kelas_id' => $kelasId,
                'tanggal' => $tanggal,
                'sesi_id' => (int) $sesiId,
                'waktu_pemesanan' => $waktu,
                'status' => 'Aktif',
            ];

            $riwayat[] = [
                'id' => 'RW-'.str_pad((string) count($riwayat) + 1, 3, '0', STR_PAD_LEFT),
                'siswa_id' => $siswaId,
                'siswa' => $siswa['nama'] ?? $siswaId,
                'aktivitas' => 'Memilih jadwal',
                'jadwal_lama' => '-',
                'jadwal_baru' => self::jadwalLabel($kelasId, $tanggal, $sesiId),
                'waktu' => $waktu,
                'pelaku' => $siswa['nama'] ?? 'Siswa',
            ];

            $counter++;
        }

        // Pemesanan lama Siti Aisyah sebelum pindah jadwal.
        $pemesanan[] = [
            'id' => 'PM-'.str_pad((string) $counter++, 3, '0', STR_PAD_LEFT),
            'siswa_id' => 'S002',
            'kegiatan_id' => 'KG-1',
            'slot_id' => self::slotKeyFor('KG-1', 'SD-1A', '2026-12-03', 4),
            'kelas_id' => 'SD-1A',
            'tanggal' => '2026-12-03',
            'sesi_id' => 4,
            'waktu_pemesanan' => '2026-11-20 10:00:00',
            'status' => 'Dipindahkan',
        ];

        $riwayat[] = [
            'id' => 'RW-'.str_pad((string) count($riwayat) + 1, 3, '0', STR_PAD_LEFT),
            'siswa_id' => 'S002',
            'siswa' => 'Siti Aisyah',
            'aktivitas' => 'Mengganti jadwal',
            'jadwal_lama' => self::jadwalLabel('SD-1A', '2026-12-03', 4),
            'jadwal_baru' => self::jadwalLabel('SD-1A', '2026-12-01', 2),
            'waktu' => '2026-11-21 10:30:00',
            'pelaku' => 'Siti Aisyah',
        ];

        // Contoh pemesanan yang dibatalkan.
        $pemesanan[] = [
            'id' => 'PM-'.str_pad((string) $counter++, 3, '0', STR_PAD_LEFT),
            'siswa_id' => 'S020',
            'kegiatan_id' => 'KG-1',
            'slot_id' => self::slotKeyFor('KG-1', 'KB-B', '2026-12-05', 4),
            'kelas_id' => 'KB-B',
            'tanggal' => '2026-12-05',
            'sesi_id' => 4,
            'waktu_pemesanan' => '2026-11-23 14:10:00',
            'status' => 'Dibatalkan',
        ];

        $riwayat[] = [
            'id' => 'RW-'.str_pad((string) count($riwayat) + 1, 3, '0', STR_PAD_LEFT),
            'siswa_id' => 'S020',
            'siswa' => 'Naila Safira',
            'aktivitas' => 'Membatalkan jadwal',
            'jadwal_lama' => self::jadwalLabel('KB-B', '2026-12-05', 4),
            'jadwal_baru' => '-',
            'waktu' => '2026-11-24 09:00:00',
            'pelaku' => 'Naila Safira',
        ];

        $riwayat[] = [
            'id' => 'RW-'.str_pad((string) count($riwayat) + 1, 3, '0', STR_PAD_LEFT),
            'siswa_id' => null,
            'siswa' => 'Admin GTK',
            'aktivitas' => 'Menonaktifkan slot',
            'jadwal_lama' => self::jadwalLabel('SD-1A', '2026-12-03', 4),
            'jadwal_baru' => '-',
            'waktu' => '2026-11-24 10:15:00',
            'pelaku' => 'Admin GTK',
        ];

        usort($riwayat, static fn (array $a, array $b) => strcmp($b['waktu'], $a['waktu']));

        return [
            'demo_now' => $now,
            'tahun_ajaran' => '2026/2027',
            'jenjang' => self::jenjangMaster(),
            'kelas' => self::kelasMaster(),
            'siswa' => self::siswaMaster(),
            'sesi' => $sesi,
            'kegiatan' => $kegiatan,
            'periode_jenjang' => $periode,
            'slots' => $slots,
            'pemesanan' => $pemesanan,
            'riwayat' => $riwayat,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Lookup
    |--------------------------------------------------------------------------
    */

    public function jenjang(?string $id = null): ?array
    {
        return $id === null ? null : self::findIn($this->data['jenjang'], 'id', $id);
    }

    public function kelas(?string $id = null): ?array
    {
        return $id === null ? null : self::findIn($this->data['kelas'], 'id', $id);
    }

    public function siswa(?string $id = null): ?array
    {
        return $id === null ? null : self::findIn($this->data['siswa'], 'id', $id);
    }

    public function siswaByUsername(?string $username = null): ?array
    {
        return $username === null ? null : self::findIn($this->data['siswa'], 'username', $username);
    }

    public function sesi($id = null): ?array
    {
        return $id === null ? null : self::findIn($this->data['sesi'], 'id', (int) $id);
    }

    public function kegiatan(?string $id = null): ?array
    {
        if ($id === null) {
            return $this->kegiatanAktif();
        }

        return self::findIn($this->data['kegiatan'], 'id', $id);
    }

    public function kegiatanAktif(): ?array
    {
        foreach ($this->data['kegiatan'] as $kegiatan) {
            if ($kegiatan['status'] === 'Aktif') {
                return $kegiatan;
            }
        }

        return $this->data['kegiatan'][0] ?? null;
    }

    public function periodeFor(string $jenjangId, ?string $kegiatanId = null): ?array
    {
        $kegiatanId = $kegiatanId ?: ($this->kegiatanAktif()['id'] ?? 'KG-1');

        foreach ($this->data['periode_jenjang'] as $periode) {
            if ($periode['jenjang_id'] === $jenjangId && $periode['kegiatan_id'] === $kegiatanId) {
                return $periode;
            }
        }

        return null;
    }

    public function datesForJenjang(string $jenjangId, ?string $kegiatanId = null): array
    {
        $periode = $this->periodeFor($jenjangId, $kegiatanId);

        if (! $periode) {
            return [];
        }

        $dates = [];
        $cursor = Carbon::parse($periode['tanggal_mulai']);
        $end = Carbon::parse($periode['tanggal_selesai']);

        while ($cursor->lessThanOrEqualTo($end)) {
            $dates[] = $cursor->format('Y-m-d');
            $cursor->addDay();
        }

        return $dates;
    }

    /**
     * Jenjang yang memiliki periode aktif pada kegiatan. Dipakai untuk
     * membatasi pencarian siswa hanya pada jenjang yang relevan.
     *
     * @return array<int, string>
     */
    public function eligibleJenjangIds(?string $kegiatanId = null): array
    {
        $kegiatanId = $kegiatanId ?: ($this->kegiatanAktif()['id'] ?? null);

        $ids = [];
        foreach ($this->data['periode_jenjang'] as $periode) {
            if ($periode['kegiatan_id'] === $kegiatanId && ($periode['status'] ?? 'Aktif') === 'Aktif') {
                $ids[$periode['jenjang_id']] = true;
            }
        }

        return array_keys($ids);
    }

    /**
     * Pencarian siswa terbatas berdasarkan jenjang/kelas dan kata kunci
     * nama atau nomor induk. Pemanggil bertanggung jawab membatasi limit.
     */
    public function searchSiswa(string $keyword, ?string $jenjangId = null, ?string $kelasId = null, ?string $kegiatanId = null): array
    {
        $keyword = mb_strtolower(trim($keyword));
        $eligible = $this->eligibleJenjangIds($kegiatanId);

        $rows = array_filter($this->data['siswa'], static function (array $siswa) use ($keyword, $jenjangId, $kelasId, $eligible) {
            if (! empty($eligible) && ! in_array($siswa['jenjang_id'], $eligible, true)) {
                return false;
            }

            if ($jenjangId && $siswa['jenjang_id'] !== $jenjangId) {
                return false;
            }

            if ($kelasId && $siswa['kelas_id'] !== $kelasId) {
                return false;
            }

            if ($keyword !== '') {
                $haystack = mb_strtolower($siswa['nama'].' '.$siswa['nomor_induk']);

                if (mb_strpos($haystack, $keyword) === false) {
                    return false;
                }
            }

            return true;
        });

        return array_values($rows);
    }

    public function classesForJenjang(string $jenjangId, ?string $kegiatanId = null): array
    {
        $hasSlots = [];
        if ($kegiatanId) {
            foreach ($this->data['slots'] as $slot) {
                if ($slot['kegiatan_id'] === $kegiatanId && $slot['jenjang_id'] === $jenjangId) {
                    $hasSlots[$slot['kelas_id']] = true;
                }
            }
        }

        $classes = array_values(array_filter(
            $this->data['kelas'],
            static fn (array $kelas) => $kelas['jenjang_id'] === $jenjangId
        ));

        if (empty($hasSlots)) {
            return $classes;
        }

        return array_values(array_filter(
            $classes,
            static fn (array $kelas) => isset($hasSlots[$kelas['id']])
        ));
    }

    public function slotById(?string $slotId): ?array
    {
        return $slotId === null ? null : self::findIn($this->data['slots'], 'id', $slotId);
    }

    public static function slotKeyFor(string $kegiatanId, string $kelasId, string $tanggal, $sesiId): string
    {
        return 'SLT-'.$kegiatanId.'-'.$kelasId.'-'.$tanggal.'-S'.(int) $sesiId;
    }

    /*
    |--------------------------------------------------------------------------
    | Pemesanan
    |--------------------------------------------------------------------------
    */

    public function activeBooking(?string $siswaId, ?string $kegiatanId = null): ?array
    {
        if ($siswaId === null) {
            return null;
        }

        $kegiatanId = $kegiatanId ?: ($this->kegiatanAktif()['id'] ?? null);

        foreach ($this->data['pemesanan'] as $pemesanan) {
            if (
                $pemesanan['siswa_id'] === $siswaId
                && $pemesanan['status'] === 'Aktif'
                && ($kegiatanId === null || $pemesanan['kegiatan_id'] === $kegiatanId)
            ) {
                return $pemesanan;
            }
        }

        return null;
    }

    public function bookingForSlot(?string $slotId): ?array
    {
        $bookings = $this->activeBookingsForSlot($slotId);

        return $bookings[0] ?? null;
    }

    public function activeBookingsForSlot(?string $slotId): array
    {
        if ($slotId === null) {
            return [];
        }

        return array_values(array_filter(
            $this->data['pemesanan'],
            static fn (array $pemesanan) => $pemesanan['slot_id'] === $slotId && $pemesanan['status'] === 'Aktif'
        ));
    }

    public function slotCapacity(array $slot): int
    {
        return max(1, (int) ($slot['kapasitas'] ?? 1));
    }

    public function bookingById(?string $bookingId): ?array
    {
        return $bookingId === null ? null : self::findIn($this->data['pemesanan'], 'id', $bookingId);
    }

    public function slotStatus(array $slot): string
    {
        $booked = count($this->activeBookingsForSlot($slot['id']));
        $capacity = $this->slotCapacity($slot);

        if ($booked >= $capacity) {
            return 'terisi';
        }

        if ($slot['status'] === 'dinonaktifkan') {
            return 'dinonaktifkan';
        }

        if ($capacity > 1 && $booked === $capacity - 1) {
            return 'hampir_penuh';
        }

        return 'tersedia';
    }

    public function slotStatusLabel(array $slot): string
    {
        return match ($this->slotStatus($slot)) {
            'terisi' => 'Penuh',
            'hampir_penuh' => 'Hampir Penuh',
            'dinonaktifkan' => 'Dinonaktifkan',
            default => 'Tersedia',
        };
    }

    public function availableSlotsForStudent(array $siswa, ?string $kegiatanId = null): array
    {
        return array_values(array_filter(
            $this->decoratedSlots(),
            function (array $slot) use ($siswa, $kegiatanId) {
                if ($slot['kelas_id'] !== $siswa['kelas_id']) {
                    return false;
                }

                if ($kegiatanId && $slot['kegiatan_id'] !== $kegiatanId) {
                    return false;
                }

                return in_array($slot['status_key'], ['tersedia', 'hampir_penuh'], true);
            }
        ));
    }

    /**
     * @return array{ok: bool, message: string, booking: array|null}
     */
    public function createBooking(string $siswaId, string $slotId, string $pelaku): array
    {
        $siswa = $this->siswa($siswaId);
        $slot = $this->slotById($slotId);

        if (! $siswa || ! $slot) {
            return ['ok' => false, 'message' => 'Data siswa atau slot tidak ditemukan.', 'booking' => null];
        }

        if ($slot['kelas_id'] !== $siswa['kelas_id']) {
            return ['ok' => false, 'message' => 'Siswa hanya dapat memilih slot kelasnya sendiri.', 'booking' => null];
        }

        if ($this->activeBooking($siswaId, $slot['kegiatan_id'])) {
            return ['ok' => false, 'message' => 'Siswa sudah memiliki satu jadwal aktif pada kegiatan ini.', 'booking' => null];
        }

        $availability = $this->checkSlotAvailable($slotId);

        if (! $availability['ok']) {
            return ['ok' => false, 'message' => $availability['message'], 'booking' => null];
        }

        $booking = [
            'id' => $this->nextId('PM', 'pemesanan'),
            'siswa_id' => $siswaId,
            'kegiatan_id' => $slot['kegiatan_id'],
            'slot_id' => $slot['id'],
            'kelas_id' => $slot['kelas_id'],
            'tanggal' => $slot['tanggal'],
            'sesi_id' => (int) $slot['sesi_id'],
            'waktu_pemesanan' => $this->demoNow()->format('Y-m-d H:i:s'),
            'status' => 'Aktif',
        ];

        $this->data['pemesanan'][] = $booking;
        $this->appendRiwayat($siswaId, $siswa['nama'], 'Memilih jadwal', '-', $this->jadwalLabel($slot['kelas_id'], $slot['tanggal'], $slot['sesi_id']), $pelaku);
        $this->save();

        return ['ok' => true, 'message' => 'Jadwal presentasi berhasil dipilih.', 'booking' => $booking];
    }

    /**
     * @return array{ok: bool, message: string, booking: array|null}
     */
    public function changeBooking(string $bookingId, string $newSlotId, string $pelaku, ?string $pelakuNama = null): array
    {
        $booking = $this->bookingById($bookingId);

        if (! $booking || $booking['status'] !== 'Aktif') {
            return ['ok' => false, 'message' => 'Pemesanan aktif tidak ditemukan.', 'booking' => null];
        }

        $newSlot = $this->slotById($newSlotId);

        if (! $newSlot) {
            return ['ok' => false, 'message' => 'Slot tujuan tidak ditemukan.', 'booking' => null];
        }

        if ($newSlot['kelas_id'] !== $booking['kelas_id']) {
            return ['ok' => false, 'message' => 'Slot tujuan harus berada pada kelas yang sama.', 'booking' => null];
        }

        if ($newSlot['id'] === $booking['slot_id']) {
            return ['ok' => false, 'message' => 'Pilih slot yang berbeda dari jadwal saat ini.', 'booking' => null];
        }

        $availability = $this->checkSlotAvailable($newSlotId);

        if (! $availability['ok']) {
            return ['ok' => false, 'message' => $availability['message'], 'booking' => null];
        }

        $siswa = $this->siswa($booking['siswa_id']);
        $oldSlot = $this->slotById($booking['slot_id']);

        // Perubahan atomik: pemesanan lama baru diubah setelah slot tujuan tervalidasi.
        foreach ($this->data['pemesanan'] as &$item) {
            if ($item['id'] === $bookingId) {
                $item['status'] = 'Dipindahkan';
                break;
            }
        }
        unset($item);

        $newBooking = $booking;
        $newBooking['id'] = $this->nextId('PM', 'pemesanan');
        $newBooking['slot_id'] = $newSlot['id'];
        $newBooking['tanggal'] = $newSlot['tanggal'];
        $newBooking['sesi_id'] = (int) $newSlot['sesi_id'];
        $newBooking['waktu_pemesanan'] = $this->demoNow()->format('Y-m-d H:i:s');

        $this->data['pemesanan'][] = $newBooking;

        $this->appendRiwayat(
            $booking['siswa_id'],
            $siswa['nama'] ?? $booking['siswa_id'],
            'Mengganti jadwal',
            $oldSlot ? $this->jadwalLabel($oldSlot['kelas_id'], $oldSlot['tanggal'], $oldSlot['sesi_id']) : '-',
            $this->jadwalLabel($newSlot['kelas_id'], $newSlot['tanggal'], $newSlot['sesi_id']),
            $pelakuNama ?: $pelaku
        );

        $this->save();

        return ['ok' => true, 'message' => 'Jadwal berhasil dipindahkan.', 'booking' => $newBooking];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function cancelBooking(string $bookingId, string $pelaku): array
    {
        $booking = $this->bookingById($bookingId);

        if (! $booking || $booking['status'] !== 'Aktif') {
            return ['ok' => false, 'message' => 'Pemesanan aktif tidak ditemukan.'];
        }

        foreach ($this->data['pemesanan'] as &$item) {
            if ($item['id'] === $bookingId) {
                $item['status'] = 'Dibatalkan';
                break;
            }
        }
        unset($item);

        $siswa = $this->siswa($booking['siswa_id']);
        $slot = $this->slotById($booking['slot_id']);

        $this->appendRiwayat(
            $booking['siswa_id'],
            $siswa['nama'] ?? $booking['siswa_id'],
            'Membatalkan jadwal',
            $slot ? $this->jadwalLabel($slot['kelas_id'], $slot['tanggal'], $slot['sesi_id']) : '-',
            '-',
            $pelaku
        );

        $this->save();

        return ['ok' => true, 'message' => 'Pemesanan berhasil dibatalkan.'];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function checkSlotAvailable(string $slotId, ?string $ignoreBookingId = null): array
    {
        $slot = $this->slotById($slotId);

        if (! $slot) {
            return ['ok' => false, 'message' => 'Slot tidak ditemukan.'];
        }

        if ($slot['status'] === 'dinonaktifkan') {
            return ['ok' => false, 'message' => 'Slot ini sedang dinonaktifkan oleh admin.'];
        }

        $booked = 0;

        foreach ($this->data['pemesanan'] as $pemesanan) {
            if (
                $pemesanan['slot_id'] === $slotId
                && $pemesanan['status'] === 'Aktif'
                && $pemesanan['id'] !== $ignoreBookingId
            ) {
                $booked++;
            }
        }

        if ($booked >= $this->slotCapacity($slot)) {
            return ['ok' => false, 'message' => 'Slot sudah penuh untuk kelas ini.'];
        }

        return ['ok' => true, 'message' => 'Slot tersedia.'];
    }

    public function appendRiwayat(?string $siswaId, string $siswaNama, string $aktivitas, string $lama, string $baru, string $pelaku): void
    {
        $this->data['riwayat'][] = [
            'id' => $this->nextId('RW', 'riwayat'),
            'siswa_id' => $siswaId,
            'siswa' => $siswaNama,
            'aktivitas' => $aktivitas,
            'jadwal_lama' => $lama,
            'jadwal_baru' => $baru,
            'waktu' => $this->demoNow()->format('Y-m-d H:i:s'),
            'pelaku' => $pelaku,
        ];

        usort($this->data['riwayat'], static fn (array $a, array $b) => strcmp($b['waktu'], $a['waktu']));
    }

    /*
    |--------------------------------------------------------------------------
    | Generator slot
    |--------------------------------------------------------------------------
    */

    /**
     * @param  array<int, string>  $kelasIds
     * @param  array<int, int|string>  $sesiIds
     * @return array{created: int, skipped: int, total: int, slots: array}
     */
    public function generateSlots(string $kegiatanId, string $jenjangId, string $tanggal, array $kelasIds, array $sesiIds): array
    {
        $created = 0;
        $skipped = 0;
        $result = [];

        foreach ($kelasIds as $kelasId) {
            $kelas = $this->kelas($kelasId);

            if (! $kelas || $kelas['jenjang_id'] !== $jenjangId) {
                continue;
            }

            foreach ($sesiIds as $sesiId) {
                $sesiId = (int) $sesiId;

                if (! $this->sesi($sesiId)) {
                    continue;
                }

                $slotId = self::slotKeyFor($kegiatanId, $kelasId, $tanggal, $sesiId);
                $existing = $this->slotById($slotId);

                if ($existing) {
                    $skipped++;
                    $result[] = $this->decorateSlot($existing);

                    // Slot yang sudah ada tidak dihapus/diubah agar pemesanan lama tetap aman.
                    continue;
                }

                $slot = [
                    'id' => $slotId,
                    'kegiatan_id' => $kegiatanId,
                    'jenjang_id' => $jenjangId,
                    'kelas_id' => $kelasId,
                    'tanggal' => $tanggal,
                    'sesi_id' => $sesiId,
                    'status' => 'aktif',
                ];

                $this->data['slots'][] = $slot;
                $result[] = $this->decorateSlot($slot);
                $created++;
            }
        }

        $this->save();

        return [
            'created' => $created,
            'skipped' => $skipped,
            'total' => $created + $skipped,
            'slots' => $result,
        ];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function toggleSlot(string $slotId): array
    {
        $slot = $this->slotById($slotId);

        if (! $slot) {
            return ['ok' => false, 'message' => 'Slot tidak ditemukan.'];
        }

        if ($this->bookingForSlot($slotId)) {
            return ['ok' => false, 'message' => 'Slot yang sudah terisi tidak dapat dinonaktifkan.'];
        }

        foreach ($this->data['slots'] as &$item) {
            if ($item['id'] === $slotId) {
                $item['status'] = $item['status'] === 'aktif' ? 'dinonaktifkan' : 'aktif';
                $this->appendRiwayat(null, 'Admin GTK', $item['status'] === 'aktif' ? 'Mengaktifkan slot' : 'Menonaktifkan slot', $this->jadwalLabel($item['kelas_id'], $item['tanggal'], $item['sesi_id']), '-', 'Admin GTK');
                $this->save();

                return ['ok' => true, 'message' => $item['status'] === 'aktif' ? 'Slot diaktifkan.' : 'Slot dinonaktifkan.'];
            }
        }
        unset($item);

        return ['ok' => false, 'message' => 'Slot tidak ditemukan.'];
    }

    /*
    |--------------------------------------------------------------------------
    | Statistik dan rekapitulasi
    |--------------------------------------------------------------------------
    */

    public function stats(): array
    {
        $kegiatan = $this->kegiatanAktif();
        $slots = $this->slotsForKegiatan($kegiatan['id'] ?? null);
        $filled = 0;

        foreach ($slots as $slot) {
            if ($this->bookingForSlot($slot['id'])) {
                $filled++;
            }
        }

        $selectedSiswa = $this->selectedSiswaIds($kegiatan['id'] ?? null);
        $totalSiswa = count($this->data['siswa']);

        return [
            'total_kegiatan' => count($this->data['kegiatan']),
            'kegiatan_aktif' => $kegiatan['nama'] ?? '-',
            'total_siswa' => $totalSiswa,
            'sudah_memilih' => count($selectedSiswa),
            'belum_memilih' => max(0, $totalSiswa - count($selectedSiswa)),
            'total_slot' => count($slots),
            'slot_terisi' => $filled,
            'slot_tersedia' => max(0, count($slots) - $filled),
            'persentase' => count($slots) > 0 ? round(($filled / count($slots)) * 100, 1) : 0,
        ];
    }

    public function statsPerJenjang(): array
    {
        $kegiatan = $this->kegiatanAktif();
        $result = [];

        foreach ($this->data['jenjang'] as $jenjang) {
            $slots = array_values(array_filter(
                $this->slotsForKegiatan($kegiatan['id'] ?? null),
                static fn (array $slot) => $slot['jenjang_id'] === $jenjang['id']
            ));

            $filled = 0;
            foreach ($slots as $slot) {
                if ($this->bookingForSlot($slot['id'])) {
                    $filled++;
                }
            }

            $siswa = array_values(array_filter(
                $this->data['siswa'],
                static fn (array $item) => $item['jenjang_id'] === $jenjang['id']
            ));

            $selected = count(array_filter(
                $siswa,
                fn (array $item) => $this->activeBooking($item['id'], $kegiatan['id'] ?? null) !== null
            ));

            $result[] = [
                'jenjang' => $jenjang,
                'total_slot' => count($slots),
                'terisi' => $filled,
                'tersedia' => count($slots) - $filled,
                'total_siswa' => count($siswa),
                'sudah_memilih' => $selected,
                'belum_memilih' => count($siswa) - $selected,
                'persentase' => count($slots) > 0 ? round(($filled / count($slots)) * 100, 1) : 0,
            ];
        }

        return $result;
    }

    public function statsPerHari(): array
    {
        $kegiatan = $this->kegiatanAktif();
        $result = [];

        foreach ($this->slotsForKegiatan($kegiatan['id'] ?? null) as $slot) {
            $tanggal = $slot['tanggal'];
            if (! isset($result[$tanggal])) {
                $result[$tanggal] = [
                    'tanggal' => $tanggal,
                    'label' => self::formatTanggal($tanggal, false),
                    'hari' => self::hari($tanggal),
                    'total' => 0,
                    'terisi' => 0,
                ];
            }

            $result[$tanggal]['total']++;
            if ($this->bookingForSlot($slot['id'])) {
                $result[$tanggal]['terisi']++;
            }
        }

        ksort($result);

        return array_values(array_map(static function (array $item) {
            $item['persentase'] = $item['total'] > 0 ? round(($item['terisi'] / $item['total']) * 100, 1) : 0;

            return $item;
        }, $result));
    }

    public function selectedSiswaIds(?string $kegiatanId = null): array
    {
        $kegiatanId = $kegiatanId ?: ($this->kegiatanAktif()['id'] ?? null);
        $ids = [];

        foreach ($this->data['pemesanan'] as $pemesanan) {
            if ($pemesanan['status'] === 'Aktif' && ($kegiatanId === null || $pemesanan['kegiatan_id'] === $kegiatanId)) {
                $ids[$pemesanan['siswa_id']] = true;
            }
        }

        return array_keys($ids);
    }

    public function selectedStudents(?string $kegiatanId = null): array
    {
        $ids = $this->selectedSiswaIds($kegiatanId);

        return array_values(array_filter(
            $this->data['siswa'],
            static fn (array $siswa) => in_array($siswa['id'], $ids, true)
        ));
    }

    public function unselectedStudents(?string $kegiatanId = null): array
    {
        $ids = $this->selectedSiswaIds($kegiatanId);

        return array_values(array_filter(
            $this->data['siswa'],
            static fn (array $siswa) => ! in_array($siswa['id'], $ids, true)
        ));
    }

    public function recents(int $limit = 6): array
    {
        $rows = array_values(array_filter(
            $this->data['pemesanan'],
            static fn (array $pemesanan) => $pemesanan['status'] === 'Aktif'
        ));

        usort($rows, static fn (array $a, array $b) => strcmp($b['waktu_pemesanan'], $a['waktu_pemesanan']));

        return array_slice(array_map(fn (array $row) => $this->decorateBooking($row), $rows), 0, $limit);
    }

    public function upcomingSchedules(int $limit = 6): array
    {
        $rows = array_values(array_filter(
            $this->decoratedSlots(),
            static fn (array $slot) => $slot['status_key'] === 'terisi'
        ));

        usort($rows, static function (array $a, array $b) {
            return [$a['tanggal'], $a['sesi_id']] <=> [$b['tanggal'], $b['sesi_id']];
        });

        return array_slice($rows, 0, $limit);
    }

    public function rekapPerJenjang(): array
    {
        return $this->statsPerJenjang();
    }

    public function rekapPerKelas(): array
    {
        $result = [];

        foreach ($this->data['kelas'] as $kelas) {
            $slots = array_values(array_filter(
                $this->data['slots'],
                static fn (array $slot) => $slot['kelas_id'] === $kelas['id']
            ));

            $filled = 0;
            foreach ($slots as $slot) {
                if ($this->bookingForSlot($slot['id'])) {
                    $filled++;
                }
            }

            $siswa = array_values(array_filter(
                $this->data['siswa'],
                static fn (array $item) => $item['kelas_id'] === $kelas['id']
            ));

            $selected = count(array_filter(
                $siswa,
                fn (array $item) => $this->activeBooking($item['id']) !== null
            ));

            $result[] = [
                'kelas' => $kelas,
                'jenjang_id' => $kelas['jenjang_id'],
                'total_slot' => count($slots),
                'terisi' => $filled,
                'tersedia' => count($slots) - $filled,
                'total_siswa' => count($siswa),
                'sudah_memilih' => $selected,
                'belum_memilih' => count($siswa) - $selected,
                'persentase' => count($slots) > 0 ? round(($filled / count($slots)) * 100, 1) : 0,
            ];
        }

        return $result;
    }

    public function rekapPerTanggal(): array
    {
        return $this->statsPerHari();
    }

    public function rekapSlot(): array
    {
        $slots = $this->decoratedSlots();
        $tersedia = count(array_filter($slots, static fn (array $slot) => $slot['status_key'] === 'tersedia'));
        $terisi = count(array_filter($slots, static fn (array $slot) => $slot['status_key'] === 'terisi'));
        $nonaktif = count(array_filter($slots, static fn (array $slot) => $slot['status_key'] === 'dinonaktifkan'));

        return [
            'tersedia' => $tersedia,
            'terisi' => $terisi,
            'dinonaktifkan' => $nonaktif,
            'total' => count($slots),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Decorators
    |--------------------------------------------------------------------------
    */

    public function slotsForKegiatan(?string $kegiatanId): array
    {
        if ($kegiatanId === null) {
            return [];
        }

        return array_values(array_filter(
            $this->data['slots'],
            static fn (array $slot) => $slot['kegiatan_id'] === $kegiatanId
        ));
    }

    public function decoratedSlots(): array
    {
        return array_map(fn (array $slot) => $this->decorateSlot($slot), $this->data['slots']);
    }

    public function decorateSlot(array $slot): array
    {
        $kelas = $this->kelas($slot['kelas_id']);
        $jenjang = $this->jenjang($slot['jenjang_id']);
        $sesi = $this->sesi($slot['sesi_id']);
        $kegiatan = $this->kegiatan($slot['kegiatan_id']);
        $booking = $this->bookingForSlot($slot['id']);
        $siswa = $booking ? $this->siswa($booking['siswa_id']) : null;
        $statusKey = $this->slotStatus($slot);
        $capacity = $this->slotCapacity($slot);
        $booked = count($this->activeBookingsForSlot($slot['id']));

        return $slot + [
            'kelas_nama' => $kelas['nama'] ?? $slot['kelas_id'],
            'jenjang_nama' => $jenjang['nama'] ?? $slot['jenjang_id'],
            'jenjang_warna' => $jenjang['warna'] ?? 'secondary',
            'sesi_nama' => $sesi['nama'] ?? ('Sesi '.$slot['sesi_id']),
            'jam' => $sesi ? self::formatJam($sesi['jam_mulai']).' - '.self::formatJam($sesi['jam_selesai']) : '-',
            'kegiatan_nama' => $kegiatan['nama'] ?? $slot['kegiatan_id'],
            'siswa_id' => $booking['siswa_id'] ?? null,
            'siswa_nama' => $siswa['nama'] ?? null,
            'waktu_pemesanan' => $booking['waktu_pemesanan'] ?? null,
            'kapasitas' => $capacity,
            'terisi' => $booked,
            'sisa' => max(0, $capacity - $booked),
            'status_key' => $statusKey,
            'status_label' => $this->slotStatusLabel($slot),
            'tanggal_label' => self::formatTanggal($slot['tanggal']),
            'hari' => self::hari($slot['tanggal']),
        ];
    }

    public function decorateBooking(array $pemesanan): array
    {
        $siswa = $this->siswa($pemesanan['siswa_id']);
        $kelas = $this->kelas($pemesanan['kelas_id']);
        $jenjang = $this->jenjang($siswa['jenjang_id'] ?? null);
        $sesi = $this->sesi($pemesanan['sesi_id']);
        $slot = $this->slotById($pemesanan['slot_id']);
        $kegiatan = $this->kegiatan($pemesanan['kegiatan_id']);

        return $pemesanan + [
            'siswa_nama' => $siswa['nama'] ?? $pemesanan['siswa_id'],
            'nomor_induk' => $siswa['nomor_induk'] ?? '-',
            'kelas_nama' => $kelas['nama'] ?? $pemesanan['kelas_id'],
            'jenjang_id' => $siswa['jenjang_id'] ?? '-',
            'jenjang_nama' => $jenjang['nama'] ?? '-',
            'sesi_nama' => $sesi['nama'] ?? ('Sesi '.$pemesanan['sesi_id']),
            'jam' => $sesi ? self::formatJam($sesi['jam_mulai']).' - '.self::formatJam($sesi['jam_selesai']) : '-',
            'tanggal_label' => self::formatTanggal($pemesanan['tanggal']),
            'hari' => self::hari($pemesanan['tanggal']),
            'kegiatan_nama' => $kegiatan['nama'] ?? '-',
            'status_key' => $this->bookingStatusKey($pemesanan['status']),
            'slot_ada' => $slot !== null,
        ];
    }

    public function pemesananRows(): array
    {
        $rows = array_map(fn (array $item) => $this->decorateBooking($item), $this->data['pemesanan']);

        usort($rows, static fn (array $a, array $b) => strcmp($b['waktu_pemesanan'], $a['waktu_pemesanan']));

        return $rows;
    }

    public function bookingStatusKey(string $status): string
    {
        return match ($status) {
            'Aktif' => 'aktif',
            'Dipindahkan' => 'dipindahkan',
            default => 'dibatalkan',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Utilities
    |--------------------------------------------------------------------------
    */

    public function demoNow(): Carbon
    {
        return Carbon::parse($this->data['demo_now'] ?? self::DEMO_NOW);
    }

    public function isSelectionOpen(?array $kegiatan = null): bool
    {
        $kegiatan = $kegiatan ?: $this->kegiatanAktif();

        if (! $kegiatan) {
            return false;
        }

        return $this->demoNow()->between(
            Carbon::parse($kegiatan['pemilihan_mulai']),
            Carbon::parse($kegiatan['pemilihan_selesai'])
        );
    }

    public function isChangeOpen(?array $kegiatan = null): bool
    {
        $kegiatan = $kegiatan ?: $this->kegiatanAktif();

        if (! $kegiatan) {
            return false;
        }

        return $this->demoNow()->between(
            Carbon::parse($kegiatan['pemilihan_mulai']),
            Carbon::parse($kegiatan['perubahan_selesai'])
        );
    }

    public function nextId(string $prefix, string $key): string
    {
        $max = 0;

        foreach ($this->data[$key] as $item) {
            if (preg_match('/^'.preg_quote($prefix, '/').'-(\d+)$/', $item['id'], $matches)) {
                $max = max($max, (int) $matches[1]);
            }
        }

        return $prefix.'-'.str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }

    public function addKegiatan(array $payload): array
    {
        $kegiatan = [
            'id' => $this->nextId('KG', 'kegiatan'),
            'nama' => $payload['nama'],
            'tahun_ajaran' => $payload['tahun_ajaran'],
            'deskripsi' => $payload['deskripsi'] ?? '',
            'pemilihan_mulai' => $payload['pemilihan_mulai'],
            'pemilihan_selesai' => $payload['pemilihan_selesai'],
            'perubahan_selesai' => $payload['perubahan_selesai'],
            'status' => $payload['status'] ?? 'Draft',
            'created_at' => $this->demoNow()->format('Y-m-d H:i:s'),
        ];

        $this->data['kegiatan'][] = $kegiatan;
        $this->save();

        return $kegiatan;
    }

    public function updateKegiatan(string $id, array $payload): ?array
    {
        foreach ($this->data['kegiatan'] as &$kegiatan) {
            if ($kegiatan['id'] === $id) {
                $kegiatan['nama'] = $payload['nama'];
                $kegiatan['tahun_ajaran'] = $payload['tahun_ajaran'];
                $kegiatan['deskripsi'] = $payload['deskripsi'] ?? '';
                $kegiatan['pemilihan_mulai'] = $payload['pemilihan_mulai'];
                $kegiatan['pemilihan_selesai'] = $payload['pemilihan_selesai'];
                $kegiatan['perubahan_selesai'] = $payload['perubahan_selesai'];
                $kegiatan['status'] = $payload['status'];
                $this->save();

                return $kegiatan;
            }
        }
        unset($kegiatan);

        return null;
    }

    public function setKegiatanStatus(string $id, string $status): bool
    {
        foreach ($this->data['kegiatan'] as &$kegiatan) {
            if ($kegiatan['id'] === $id) {
                $kegiatan['status'] = $status;
                $this->save();

                return true;
            }
        }
        unset($kegiatan);

        return false;
    }

    public function addPeriode(array $payload): array
    {
        $periode = [
            'id' => $this->nextId('PRD', 'periode_jenjang'),
            'kegiatan_id' => $payload['kegiatan_id'],
            'jenjang_id' => $payload['jenjang_id'],
            'tanggal_mulai' => $payload['tanggal_mulai'],
            'tanggal_selesai' => $payload['tanggal_selesai'],
            'status' => $payload['status'] ?? 'Aktif',
        ];

        $this->data['periode_jenjang'][] = $periode;
        $this->save();

        return $periode;
    }

    public function updatePeriode(string $id, array $payload): ?array
    {
        foreach ($this->data['periode_jenjang'] as &$periode) {
            if ($periode['id'] === $id) {
                $periode['kegiatan_id'] = $payload['kegiatan_id'];
                $periode['jenjang_id'] = $payload['jenjang_id'];
                $periode['tanggal_mulai'] = $payload['tanggal_mulai'];
                $periode['tanggal_selesai'] = $payload['tanggal_selesai'];
                $periode['status'] = $payload['status'];
                $this->save();

                return $periode;
            }
        }
        unset($periode);

        return null;
    }

    public function addSesi(array $payload): array
    {
        $sesi = [
            'id' => $this->nextNumericId('sesi'),
            'nama' => $payload['nama'],
            'jam_mulai' => $payload['jam_mulai'],
            'jam_selesai' => $payload['jam_selesai'],
            'urutan' => (int) $payload['urutan'],
            'aktif' => (bool) ($payload['aktif'] ?? true),
        ];

        $this->data['sesi'][] = $sesi;
        usort($this->data['sesi'], static fn (array $a, array $b) => $a['urutan'] <=> $b['urutan']);
        $this->save();

        return $sesi;
    }

    public function updateSesi($id, array $payload): ?array
    {
        foreach ($this->data['sesi'] as &$sesi) {
            if ((int) $sesi['id'] === (int) $id) {
                $sesi['nama'] = $payload['nama'];
                $sesi['jam_mulai'] = $payload['jam_mulai'];
                $sesi['jam_selesai'] = $payload['jam_selesai'];
                $sesi['urutan'] = (int) $payload['urutan'];
                $sesi['aktif'] = (bool) ($payload['aktif'] ?? true);
                usort($this->data['sesi'], static fn (array $a, array $b) => $a['urutan'] <=> $b['urutan']);
                $this->save();

                return $sesi;
            }
        }
        unset($sesi);

        return null;
    }

    public function nextNumericId(string $key): int
    {
        $max = 0;

        foreach ($this->data[$key] as $item) {
            $max = max($max, (int) $item['id']);
        }

        return $max + 1;
    }

    public static function findIn(array $items, string $key, $value): ?array
    {
        foreach ($items as $item) {
            if (isset($item[$key]) && (string) $item[$key] === (string) $value) {
                return $item;
            }
        }

        return null;
    }

    public static function hari(string $tanggal): string
    {
        $days = [
            0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
            4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu',
        ];

        return $days[(int) Carbon::parse($tanggal)->format('w')] ?? '-';
    }

    public static function formatTanggal(string $tanggal, bool $withDay = true): string
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $date = Carbon::parse($tanggal);
        $label = $date->format('j').' '.($months[(int) $date->format('n')] ?? $date->format('M')).' '.$date->format('Y');

        return $withDay ? self::hari($tanggal).', '.$label : $label;
    }

    public static function formatJam(string $jam): string
    {
        return str_replace(':', '.', substr($jam, 0, 5));
    }

    public static function jadwalLabel(string $kelasId, string $tanggal, $sesiId): string
    {
        $kelas = self::findIn(self::kelasMaster(), 'id', $kelasId);
        $sesi = self::findIn(self::sesiMaster(), 'id', (int) $sesiId);

        $sesiLabel = $sesi
            ? $sesi['nama'].' ('.self::formatJam($sesi['jam_mulai']).'-'.self::formatJam($sesi['jam_selesai']).')'
            : 'Sesi '.$sesiId;

        return self::formatTanggal($tanggal).' • '.($kelas['nama'] ?? $kelasId).' • '.$sesiLabel;
    }
}
