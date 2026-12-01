<?php

namespace App\Services\Akademik;

/**
 * Sumber data sementara untuk Dashboard Akademik.
 *
 * Seluruh angka pada service ini masih dummy dan diturunkan secara deterministik
 * dari kombinasi ID jenjang dan tahun ajar. Tujuannya agar komunikasi parameter
 * dapat diuji sebelum query database asli diimplementasikan.
 */
class AkademikDashboardDataService
{
    public static function statistik($jenjangId = null, $tahunAjarId = null): array
    {
        $context = self::context($jenjangId, $tahunAjarId);

        if (! $context) {
            return [];
        }

        return [
            [
                'label' => 'Total Siswa',
                'value' => $context['total_siswa'],
                'deskripsi' => 'Siswa aktif pada jenjang ini',
                'icon' => 'mdi-account-school-outline',
                'tone' => 'primary',
            ],
            [
                'label' => 'Total Guru',
                'value' => $context['total_guru'],
                'deskripsi' => 'Guru terdaftar pada jenjang ini',
                'icon' => 'mdi-account-tie-outline',
                'tone' => 'success',
            ],
            [
                'label' => 'Total Kelas',
                'value' => $context['total_kelas'],
                'deskripsi' => 'Kelas aktif pada tahun ajar ini',
                'icon' => 'mdi-home-outline',
                'tone' => 'warning',
            ],
            [
                'label' => 'Mata Pelajaran',
                'value' => $context['total_mapel'],
                'deskripsi' => 'Mata pelajaran aktif',
                'icon' => 'mdi-book-open-outline',
                'tone' => 'info',
            ],
        ];
    }

    public static function distribusiKelas($jenjangId = null, $tahunAjarId = null): array
    {
        $context = self::context($jenjangId, $tahunAjarId);

        if (! $context) {
            return ['labels' => [], 'values' => []];
        }

        $labels = ['Rombel 1', 'Rombel 2', 'Rombel 3', 'Rombel 4', 'Rombel 5', 'Rombel 6'];
        $total = $context['sudah_ditempatkan'];
        $seed = $context['seed'];
        $weights = [];
        $totalWeight = 0;

        foreach ($labels as $index => $label) {
            $weight = 60 + (($seed + ($index * 17)) % 45);
            $weights[] = $weight;
            $totalWeight += $weight;
        }

        $values = [];
        $allocated = 0;

        foreach ($weights as $weight) {
            $value = $totalWeight > 0 ? (int) floor($total * $weight / $totalWeight) : 0;
            $values[] = $value;
            $allocated += $value;
        }

        $leftover = $total - $allocated;
        $count = count($values);

        for ($index = 0; $index < $leftover; $index++) {
            $values[$index % $count]++;
        }

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }

    public static function komposisiGuru($jenjangId = null, $tahunAjarId = null): array
    {
        $context = self::context($jenjangId, $tahunAjarId);

        if (! $context) {
            return ['labels' => [], 'values' => [], 'colors' => [], 'details' => [], 'total' => 0];
        }

        return [
            'labels' => ['Guru Tetap', 'Guru Tidak Tetap'],
            'values' => [$context['guru_tetap'], $context['guru_tidak_tetap']],
            'colors' => ['#0ab39c', '#f7b84b'],
            'total' => $context['total_guru'],
            'details' => [
                [
                    'label' => 'Guru Tetap',
                    'value' => $context['guru_tetap'],
                    'tone' => 'success',
                    'color' => '#0ab39c',
                ],
                [
                    'label' => 'Guru Tidak Tetap',
                    'value' => $context['guru_tidak_tetap'],
                    'tone' => 'warning',
                    'color' => '#f7b84b',
                ],
            ],
        ];
    }

    public static function informasiPembelajaran($jenjangId = null, $tahunAjarId = null): array
    {
        $context = self::context($jenjangId, $tahunAjarId);

        if (! $context) {
            return [];
        }

        return [
            'penugasan_guru' => [
                'judul' => 'Penugasan Guru',
                'icon' => 'mdi-book-account-outline',
                'tone' => 'primary',
                'total' => $context['penugasan_total'],
                'utama_label' => 'Sudah terjadwal',
                'utama_value' => $context['penugasan_terjadwal'],
                'persen' => self::percentage($context['penugasan_terjadwal'], $context['penugasan_total']),
                'bar' => 'success',
                'rincian' => [
                    [
                        'label' => 'Terjadwal',
                        'value' => $context['penugasan_terjadwal'],
                        'tone' => 'success',
                    ],
                    [
                        'label' => 'Belum terjadwal',
                        'value' => $context['penugasan_belum'],
                        'tone' => 'warning',
                    ],
                ],
            ],
            'wali_kelas' => [
                'judul' => 'Wali Kelas',
                'icon' => 'mdi-account-star-outline',
                'tone' => 'success',
                'total' => $context['total_kelas'],
                'utama_label' => 'Sudah memiliki wali kelas',
                'utama_value' => $context['wali_sudah'],
                'persen' => self::percentage($context['wali_sudah'], $context['total_kelas']),
                'bar' => 'success',
                'rincian' => [
                    [
                        'label' => 'Sudah memiliki',
                        'value' => $context['wali_sudah'],
                        'tone' => 'success',
                    ],
                    [
                        'label' => 'Belum memiliki',
                        'value' => $context['wali_belum'],
                        'tone' => 'warning',
                    ],
                ],
            ],
            'ekstrakurikuler' => [
                'judul' => 'Ekstrakurikuler',
                'icon' => 'mdi-run',
                'tone' => 'info',
                'total_kegiatan' => $context['ekstra_total'],
                'peserta_aktif' => $context['ekstra_peserta'],
            ],
        ];
    }

    public static function ringkasanAkademik($jenjangId = null, $tahunAjarId = null): array
    {
        $context = self::context($jenjangId, $tahunAjarId);

        if (! $context) {
            return [];
        }

        return [
            [
                'label' => 'Siswa sudah ditempatkan',
                'value' => number_format($context['sudah_ditempatkan'], 0, ',', '.'),
                'icon' => 'mdi-account-check-outline',
                'tone' => 'success',
            ],
            [
                'label' => 'Siswa belum ditempatkan',
                'value' => number_format($context['belum_ditempatkan'], 0, ',', '.'),
                'icon' => 'mdi-account-clock-outline',
                'tone' => 'secondary',
            ],
            [
                'label' => 'Jadwal mengajar tersedia',
                'value' => number_format($context['penugasan_terjadwal'], 0, ',', '.'),
                'icon' => 'mdi-calendar-check-outline',
                'tone' => 'primary',
            ],
            [
                'label' => 'Mata pelajaran dengan penugasan',
                'value' => $context['mapel_dengan_penugasan'].' / '.$context['total_mapel'],
                'icon' => 'mdi-book-check-outline',
                'tone' => 'info',
                'persen' => self::percentage($context['mapel_dengan_penugasan'], $context['total_mapel']),
            ],
        ];
    }

    private static function context($jenjangId, $tahunAjarId): array
    {
        $jenjangId = (int) $jenjangId;
        $tahunAjarId = (int) $tahunAjarId;

        if ($jenjangId <= 0 || $tahunAjarId <= 0) {
            return [];
        }

        $seed = ($jenjangId * 97) + ($tahunAjarId * 53);

        $totalSiswa = 280 + ($seed % 220);
        $belumDitempatkan = $seed % 7;
        $sudahDitempatkan = $totalSiswa - $belumDitempatkan;

        $guruTetap = 18 + ($seed % 12);
        $guruTidakTetap = 4 + ($seed % 8);
        $totalGuru = $guruTetap + $guruTidakTetap;

        $totalKelas = 12 + ($seed % 8);
        $totalMapel = 16 + ($seed % 10);

        $penugasanTotal = ($totalKelas * 3) + ($seed % 12);
        $penugasanBelum = $seed % 9;
        $penugasanTerjadwal = max($penugasanTotal - $penugasanBelum, 0);

        $waliBelum = $seed % 4;
        $waliSudah = max($totalKelas - $waliBelum, 0);

        $ekstraTotal = 6 + ($seed % 5);
        $ekstraPeserta = 70 + ($seed % 140);

        $mapelDenganPenugasan = max($totalMapel - ($seed % 4), 0);

        return [
            'seed' => $seed,
            'total_siswa' => $totalSiswa,
            'sudah_ditempatkan' => $sudahDitempatkan,
            'belum_ditempatkan' => $belumDitempatkan,
            'guru_tetap' => $guruTetap,
            'guru_tidak_tetap' => $guruTidakTetap,
            'total_guru' => $totalGuru,
            'total_kelas' => $totalKelas,
            'total_mapel' => $totalMapel,
            'penugasan_total' => $penugasanTotal,
            'penugasan_terjadwal' => $penugasanTerjadwal,
            'penugasan_belum' => $penugasanTotal - $penugasanTerjadwal,
            'wali_sudah' => $waliSudah,
            'wali_belum' => $totalKelas - $waliSudah,
            'ekstra_total' => $ekstraTotal,
            'ekstra_peserta' => $ekstraPeserta,
            'mapel_dengan_penugasan' => $mapelDenganPenugasan,
        ];
    }

    private static function percentage($value, $total): int
    {
        $total = (int) $total;

        if ($total <= 0) {
            return 0;
        }

        return (int) round(((int) $value / $total) * 100);
    }
}
