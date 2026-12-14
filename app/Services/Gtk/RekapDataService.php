<?php

namespace App\Services\Gtk;

use App\Models\GelarTuturKarya\Pemesanan as PemesananModel;
use App\Models\Jenjang;
use App\Models\Kelas;
use App\Models\PenempatanSiswa;
use App\Models\TahunAjar;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RekapDataService
{
    public function summary(int $jenjangId, int $tahunAjarId): array
    {
        $placements = $this->placementsQuery($jenjangId, $tahunAjarId)
            ->get(['ms_siswa_id']);
        $studentIds = $placements->pluck('ms_siswa_id')->unique()->values();
        $selectedIds = $studentIds->isEmpty()
            ? collect()
            : $this->activeBookingsQuery($jenjangId, $tahunAjarId)
                ->whereIn('ms_siswa_id', $studentIds)
                ->distinct()
                ->pluck('ms_siswa_id');
        $kuota = $this->kuotaQuery($jenjangId, $tahunAjarId)
            ->selectRaw('
                COUNT(jadwal.gtk_jadwal_id) AS total_kuota,
                COUNT(pemesanan.gtk_pemesanan_id) AS kuota_terisi
            ')
            ->first();

        $totalKuota = (int) $kuota->total_kuota;
        $filledKuota = (int) $kuota->kuota_terisi;

        return [
            'total_siswa' => $studentIds->count(),
            'sudah_memilih' => $selectedIds->unique()->count(),
            'belum_memilih' => max(0, $studentIds->count() - $selectedIds->unique()->count()),
            'total_kuota' => $totalKuota,
            'kuota_terisi' => $filledKuota,
            'kuota_tersedia' => max(0, $totalKuota - $filledKuota),
            'persentase' => $totalKuota > 0 ? round(($filledKuota / $totalKuota) * 100, 1) : 0,
        ];
    }

    public function perJenjang(int $jenjangId, int $tahunAjarId): array
    {
        $jenjang = Jenjang::query()->find($jenjangId);

        if (! $jenjang) {
            return [];
        }

        return [[
            'jenjang_nama' => $jenjang->nama_jenjang,
            ...$this->summary($jenjangId, $tahunAjarId),
        ]];
    }

    public function perTanggal(int $jenjangId, int $tahunAjarId): array
    {
        return $this->kuotaQuery($jenjangId, $tahunAjarId)
            ->select('sesi.tanggal')
            ->selectRaw('
                COUNT(jadwal.gtk_jadwal_id) AS total_kuota,
                COUNT(pemesanan.gtk_pemesanan_id) AS kuota_terisi
            ')
            ->groupBy('sesi.tanggal')
            ->orderBy('sesi.tanggal')
            ->get()
            ->map(function ($row) {
                $tanggal = Carbon::parse($row->tanggal);
                $total = (int) $row->total_kuota;
                $filled = (int) $row->kuota_terisi;

                return [
                    'tanggal' => $row->tanggal,
                    'label' => $tanggal->locale('id')->translatedFormat('d M Y'),
                    'hari' => $tanggal->locale('id')->translatedFormat('l'),
                    'total_kuota' => $total,
                    'kuota_terisi' => $filled,
                    'persentase' => $total > 0 ? round(($filled / $total) * 100, 1) : 0,
                ];
            })
            ->all();
    }

    public function perKelas(int $jenjangId, int $tahunAjarId): array
    {
        $classes = Kelas::query()
            ->with('ms_jenjang')
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->where('ms_jenjang_id', $jenjangId)
            ->where('ms_tahun_ajar_id', $tahunAjarId)
            ->orderBy('urutan')
            ->orderBy('nama_kelas')
            ->get();

        $placements = $this->placementsQuery($jenjangId, $tahunAjarId)
            ->get(['ms_siswa_id', 'ms_kelas_id'])
            ->groupBy('ms_kelas_id')
            ->map(fn ($rows) => $rows->pluck('ms_siswa_id')->unique()->count());

        $studentIds = $this->placementsQuery($jenjangId, $tahunAjarId)
            ->pluck('ms_siswa_id')
            ->unique()
            ->values();

        $selectedByClass = $studentIds->isEmpty()
            ? collect()
            : $this->activeBookingsQuery($jenjangId, $tahunAjarId)
                ->whereIn('gtk_pemesanan.ms_siswa_id', $studentIds)
                ->join('gtk_jadwal as booking_jadwal', 'booking_jadwal.gtk_jadwal_id', '=', 'gtk_pemesanan.gtk_jadwal_id')
                ->get(['gtk_pemesanan.ms_siswa_id', 'booking_jadwal.ms_kelas_id'])
                ->groupBy('ms_kelas_id')
                ->map(fn ($rows) => $rows->pluck('ms_siswa_id')->unique()->count());

        $kuotaByClass = $this->kuotaQuery($jenjangId, $tahunAjarId)
            ->select('jadwal.ms_kelas_id')
            ->selectRaw('
                COUNT(jadwal.gtk_jadwal_id) AS total_kuota,
                COUNT(pemesanan.gtk_pemesanan_id) AS kuota_terisi
            ')
            ->groupBy('jadwal.ms_kelas_id')
            ->get()
            ->keyBy('ms_kelas_id');

        return $classes->map(function (Kelas $kelas) use ($placements, $selectedByClass, $kuotaByClass) {
            $totalSiswa = (int) ($placements[$kelas->ms_kelas_id] ?? 0);
            $selected = (int) ($selectedByClass[$kelas->ms_kelas_id] ?? 0);
            $kuota = $kuotaByClass[$kelas->ms_kelas_id] ?? null;
            $totalKuota = (int) ($kuota->total_kuota ?? 0);
            $filledKuota = (int) ($kuota->kuota_terisi ?? 0);

            return [
                'jenjang_nama' => $kelas->ms_jenjang?->nama_jenjang ?? '-',
                'kelas_nama' => $kelas->nama_kelas,
                'total_siswa' => $totalSiswa,
                'sudah_memilih' => $selected,
                'belum_memilih' => max(0, $totalSiswa - $selected),
                'total_kuota' => $totalKuota,
                'kuota_terisi' => $filledKuota,
                'kuota_tersedia' => max(0, $totalKuota - $filledKuota),
                'persentase' => $totalKuota > 0 ? round(($filledKuota / $totalKuota) * 100, 1) : 0,
            ];
        })->all();
    }

    public function students(int $jenjangId, int $tahunAjarId): array
    {
        $placements = $this->placementsQuery($jenjangId, $tahunAjarId)
            ->with(['ms_siswa', 'ms_kelas', 'ms_jenjang'])
            ->orderBy('ms_kelas_id')
            ->get()
            ->unique('ms_siswa_id')
            ->values();
        $studentIds = $placements->pluck('ms_siswa_id')->values();
        $selectedIds = $studentIds->isEmpty()
            ? collect()
            : $this->activeBookingsQuery($jenjangId, $tahunAjarId)
                ->whereIn('ms_siswa_id', $studentIds)
                ->distinct()
                ->pluck('ms_siswa_id')
                ->map(fn ($id) => (string) $id)
                ->all();

        $rows = $placements->map(function (PenempatanSiswa $placement) use ($selectedIds) {
            return [
                'ms_siswa_id' => (string) $placement->ms_siswa_id,
                'ms_kelas_id' => (string) $placement->ms_kelas_id,
                'nama' => $placement->ms_siswa?->nama_siswa ?? '-',
                'nomor_induk' => $placement->ms_siswa?->nisn ?: '-',
                'kelas_nama' => $placement->ms_kelas?->nama_kelas ?? '-',
                'jenjang_nama' => $placement->ms_jenjang?->nama_jenjang ?? '-',
                'selected' => in_array((string) $placement->ms_siswa_id, $selectedIds, true),
            ];
        });

        return [
            'selected' => $rows->where('selected', true)->values()->all(),
            'unselected' => $rows->where('selected', false)->values()->all(),
        ];
    }

    public function filterStudentRows(array $rows, ?int $kelasId = null, ?string $search = null): array
    {
        $search = $search !== null ? trim($search) : null;
        $needle = $search !== null && $search !== '' ? mb_strtolower($search) : null;

        return collect($rows)
            ->filter(function (array $row) use ($kelasId, $needle) {
                if ($kelasId && (int) ($row['ms_kelas_id'] ?? 0) !== $kelasId) {
                    return false;
                }

                if ($needle === null) {
                    return true;
                }

                $haystack = mb_strtolower(($row['nama'] ?? '').' '.($row['nomor_induk'] ?? ''));

                return mb_strpos($haystack, $needle) !== false;
            })
            ->values()
            ->all();
    }

    public function studentsReport(
        int $jenjangId,
        int $tahunAjarId,
        string $status,
        ?int $kelasId = null,
        ?string $search = null
    ): array {
        $lists = $this->students($jenjangId, $tahunAjarId);
        $rows = $this->filterStudentRows($lists[$status] ?? [], $kelasId, $search);

        $jenjang = Jenjang::query()->find($jenjangId);
        $tahunAjar = TahunAjar::query()->find($tahunAjarId);
        $kelas = $kelasId ? Kelas::query()->find($kelasId) : null;

        return [
            'judul' => $status === 'selected'
                ? 'Rekapitulasi Siswa Sudah Memilih'
                : 'Rekapitulasi Siswa Belum Memilih',
            'status_label' => $status === 'selected' ? 'Sudah Memilih' : 'Belum Memilih',
            'jenjang' => $jenjang?->nama_jenjang ?? '-',
            'tahunAjar' => $tahunAjar?->nama_tahun_ajar ?? '-',
            'kelas' => $kelas?->nama_kelas ?? 'Semua Kelas',
            'pencarian' => $search !== null && trim($search) !== '' ? trim($search) : null,
            'dicetakPada' => now()->format('d/m/Y H:i'),
            'rows' => $rows,
            'summary' => [
                'total' => count($rows),
            ],
        ];
    }

    public function kuotaStats(int $jenjangId, int $tahunAjarId): array
    {
        $kuota = $this->kuotaQuery($jenjangId, $tahunAjarId)
            ->selectRaw('
                COUNT(jadwal.gtk_jadwal_id) AS total_kuota,
                COUNT(pemesanan.gtk_pemesanan_id) AS kuota_terisi
            ')
            ->first();

        $total = (int) $kuota->total_kuota;
        $filled = (int) $kuota->kuota_terisi;

        return [
            'kuota_tersedia' => max(0, $total - $filled),
            'kuota_terisi' => $filled,
            'total_kuota' => $total,
        ];
    }

    private function placementsQuery(int $jenjangId, int $tahunAjarId)
    {
        return PenempatanSiswa::query()
            ->where('ms_jenjang_id', $jenjangId)
            ->where('ms_tahun_ajar_id', $tahunAjarId)
            ->whereNull('deleted_at')
            ->whereHas('ms_siswa');
    }

    private function activeBookingsQuery(int $jenjangId, int $tahunAjarId)
    {
        return PemesananModel::query()
            ->where('gtk_pemesanan.status', 'AKTIF')
            ->whereNotNull('gtk_pemesanan.gtk_jadwal_id')
            ->whereHas('gtk_kegiatan', function ($query) use ($jenjangId, $tahunAjarId) {
                $query->where('status', 'AKTIF')
                    ->where('ms_tahun_ajar_id', $tahunAjarId)
                    ->whereHas('gtk_periode_jenjang', function ($periode) use ($jenjangId) {
                        $periode->where('ms_jenjang_id', $jenjangId)
                            ->where('status', 'AKTIF');
                    });
            })
            ->whereHas('gtk_jadwal.gtk_sesi', function ($query) {
                $query->where('status', 'AKTIF');
            })
            ->whereHas('gtk_jadwal.ms_kelas', function ($query) use ($jenjangId, $tahunAjarId) {
                $query->where('status', 'Aktif')
                    ->whereNull('deleted_at')
                    ->where('ms_jenjang_id', $jenjangId)
                    ->where('ms_tahun_ajar_id', $tahunAjarId);
            });
    }

    private function kuotaQuery(int $jenjangId, int $tahunAjarId)
    {
        return DB::table('gtk_jadwal as jadwal')
            ->join('gtk_sesi as sesi', 'sesi.gtk_sesi_id', '=', 'jadwal.gtk_sesi_id')
            ->join('gtk_periode_jenjang as periode', 'periode.gtk_periode_jenjang_id', '=', 'sesi.gtk_periode_jenjang_id')
            ->join('gtk_kegiatan as kegiatan', 'kegiatan.gtk_kegiatan_id', '=', 'periode.gtk_kegiatan_id')
            ->join('ms_kelas as kelas', 'kelas.ms_kelas_id', '=', 'jadwal.ms_kelas_id')
            ->leftJoin('gtk_pemesanan as pemesanan', function ($join) {
                $join->on('pemesanan.gtk_jadwal_id', '=', 'jadwal.gtk_jadwal_id')
                    ->where('pemesanan.status', 'AKTIF');
            })
            ->where('kegiatan.status', 'AKTIF')
            ->whereNull('kegiatan.deleted_at')
            ->where('periode.status', 'AKTIF')
            ->where('sesi.status', 'AKTIF')
            ->where('kelas.status', 'Aktif')
            ->whereNull('kelas.deleted_at')
            ->where('kegiatan.ms_tahun_ajar_id', $tahunAjarId)
            ->where('periode.ms_jenjang_id', $jenjangId)
            ->where('kelas.ms_jenjang_id', $jenjangId)
            ->where('kelas.ms_tahun_ajar_id', $tahunAjarId);
    }
}
