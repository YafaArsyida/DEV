<?php

namespace App\Services\Gtk;

use App\Models\GelarTuturKarya\Jadwal;
use App\Models\GelarTuturKarya\Sesi;
use App\Models\Jenjang;
use App\Models\Kelas;
use App\Models\TahunAjar;
use Illuminate\Support\Collection;

class JadwalKelasReportService
{
    public function getData(
        int $jenjangId,
        int $tahunAjarId,
        int $kelasId,
        ?string $tanggal = null,
        ?string $status = null
    ): array {
        $jenjang = Jenjang::query()->find($jenjangId);
        $tahunAjar = TahunAjar::query()->find($tahunAjarId);
        $kelas = Kelas::query()
            ->where('ms_jenjang_id', $jenjangId)
            ->where('ms_tahun_ajar_id', $tahunAjarId)
            ->find($kelasId);

        if (! $jenjang || ! $tahunAjar || ! $kelas) {
            return $this->emptyData($jenjang, $tahunAjar, $kelas);
        }

        $sessions = $this->sessionsQuery($jenjangId, $tahunAjarId)
            ->when($tanggal, fn ($query) => $query->whereDate('tanggal', $tanggal))
            ->get();

        if ($sessions->isEmpty()) {
            return $this->buildData($jenjang, $tahunAjar, $kelas, collect());
        }

        $schedules = Jadwal::query()
            ->with(['gtk_pemesanan.ms_siswa'])
            ->where('ms_kelas_id', $kelasId)
            ->whereIn('gtk_sesi_id', $sessions->pluck('gtk_sesi_id'))
            ->get()
            ->groupBy('gtk_sesi_id');

        $rows = $sessions->map(function (Sesi $session) use ($schedules) {
            $base = [
                'sesi_id' => (string) $session->gtk_sesi_id,
                'tanggal' => $session->tanggal?->format('Y-m-d') ?? '',
                'tanggal_label' => $session->tanggal?->locale('id')->translatedFormat('d F Y') ?? '-',
                'hari' => $session->tanggal?->locale('id')->translatedFormat('l') ?? '-',
                'sesi' => 'Sesi '.$session->urutan,
                'jam' => substr((string) $session->jam_mulai, 0, 5)
                    .' - '.substr((string) $session->jam_selesai, 0, 5),
                'kegiatan' => $session->gtk_periode_jenjang?->gtk_kegiatan?->nama_kegiatan ?? '-',
            ];

            $slot = $schedules->get($session->gtk_sesi_id)?->first();

            if (! $slot) {
                return [
                    ...$base,
                    'jadwal_id' => null,
                    'siswa_nama' => '-',
                    'status' => 'belum_dibuat',
                    'status_label' => 'Belum Dibuat',
                ];
            }

            $booking = $slot->gtk_pemesanan;

            return [
                ...$base,
                'jadwal_id' => (string) $slot->gtk_jadwal_id,
                'siswa_nama' => $booking?->ms_siswa?->nama_siswa ?? '-',
                'status' => $booking ? 'terisi' : 'tersedia',
                'status_label' => $booking ? 'Terisi' : 'Tersedia',
            ];
        })->values();

        if (in_array($status, ['tersedia', 'terisi', 'belum_dibuat'], true)) {
            $rows = $rows->where('status', $status)->values();
        }

        return $this->buildData($jenjang, $tahunAjar, $kelas, $rows);
    }

    public function dayOptions(int $jenjangId, int $tahunAjarId): Collection
    {
        if (! $jenjangId || ! $tahunAjarId) {
            return collect();
        }

        return $this->sessionsQuery($jenjangId, $tahunAjarId)
            ->get()
            ->map(fn (Sesi $session) => [
                'tanggal' => $session->tanggal?->format('Y-m-d'),
                'label' => $session->tanggal?->locale('id')->translatedFormat('l, d F Y'),
            ])
            ->filter(fn (array $day) => $day['tanggal'] !== null)
            ->unique('tanggal')
            ->values();
    }

    private function buildData(Jenjang $jenjang, TahunAjar $tahunAjar, Kelas $kelas, Collection $rows): array
    {
        return [
            'judul' => 'Laporan Jadwal per Kelas',
            'jenjang' => $jenjang->nama_jenjang,
            'tahunAjar' => $tahunAjar->nama_tahun_ajar,
            'kelas' => $kelas->nama_kelas,
            'kegiatan' => $rows->first()['kegiatan'] ?? '-',
            'dicetakPada' => now()->format('d/m/Y H:i'),
            'rows' => $rows,
            'summary' => [
                'total' => $rows->count(),
                'terisi' => $rows->where('status', 'terisi')->count(),
                'tersedia' => $rows->where('status', 'tersedia')->count(),
                'belum_dibuat' => $rows->where('status', 'belum_dibuat')->count(),
            ],
        ];
    }

    private function emptyData(?Jenjang $jenjang, ?TahunAjar $tahunAjar, ?Kelas $kelas): array
    {
        return [
            'judul' => 'Laporan Jadwal per Kelas',
            'jenjang' => $jenjang?->nama_jenjang ?? '-',
            'tahunAjar' => $tahunAjar?->nama_tahun_ajar ?? '-',
            'kelas' => $kelas?->nama_kelas ?? '-',
            'kegiatan' => '-',
            'dicetakPada' => now()->format('d/m/Y H:i'),
            'rows' => collect(),
            'summary' => [
                'total' => 0,
                'terisi' => 0,
                'tersedia' => 0,
                'belum_dibuat' => 0,
            ],
        ];
    }

    private function sessionsQuery(int $jenjangId, int $tahunAjarId)
    {
        return Sesi::query()
            ->with(['gtk_periode_jenjang.gtk_kegiatan'])
            ->whereHas('gtk_periode_jenjang', function ($query) use ($jenjangId) {
                $query->where('ms_jenjang_id', $jenjangId);
            })
            ->whereHas('gtk_periode_jenjang.gtk_kegiatan', function ($query) use ($tahunAjarId) {
                $query->where('ms_tahun_ajar_id', $tahunAjarId)
                    ->whereNull('deleted_at');
            })
            ->orderBy('tanggal')
            ->orderBy('urutan')
            ->orderBy('jam_mulai');
    }
}
