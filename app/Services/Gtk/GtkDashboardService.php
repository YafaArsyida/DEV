<?php

namespace App\Services\Gtk;

use App\Models\GelarTuturKarya\Jadwal;
use App\Models\GelarTuturKarya\Pemesanan;

class GtkDashboardService
{
    public function summary($jenjangId, $tahunAjarId): array
    {
        if (! $jenjangId || ! $tahunAjarId) {
            return [
                'total_siswa' => 0,
                'sudah_memilih' => 0,
                'belum_memilih' => 0,
                'total_kuota' => 0,
                'kuota_terisi' => 0,
                'kuota_tersedia' => 0,
                'persentase' => 0,
            ];
        }

        return app(RekapDataService::class)->summary((int) $jenjangId, (int) $tahunAjarId);
    }

    public function perTanggal($jenjangId, $tahunAjarId): array
    {
        if (! $jenjangId || ! $tahunAjarId) {
            return [];
        }

        return app(RekapDataService::class)->perTanggal((int) $jenjangId, (int) $tahunAjarId);
    }

    public function recentBookings($jenjangId, $tahunAjarId, int $limit = 6): array
    {
        if (! $jenjangId || ! $tahunAjarId) {
            return [];
        }

        return Pemesanan::query()
            ->with([
                'ms_siswa',
                'gtk_jadwal.ms_kelas',
                'gtk_jadwal.gtk_sesi.gtk_periode_jenjang.gtk_kegiatan',
            ])
            ->whereRaw('UPPER(status) = ?', ['AKTIF'])
            ->whereNotNull('gtk_jadwal_id')
            ->whereHas('gtk_kegiatan', function ($query) use ($tahunAjarId) {
                $query->where('ms_tahun_ajar_id', $tahunAjarId)
                    ->whereRaw('UPPER(status) = ?', ['AKTIF'])
                    ->whereNull('deleted_at');
            })
            ->whereHas('gtk_jadwal.ms_kelas', function ($query) use ($jenjangId, $tahunAjarId) {
                $query->where('status', 'Aktif')
                    ->whereNull('deleted_at')
                    ->where('ms_jenjang_id', $jenjangId)
                    ->where('ms_tahun_ajar_id', $tahunAjarId);
            })
            ->whereHas('gtk_jadwal.gtk_sesi', function ($query) use ($jenjangId) {
                $query->where('status', 'AKTIF')
                    ->whereHas('gtk_periode_jenjang', function ($periode) use ($jenjangId) {
                        $periode->where('status', 'AKTIF')
                            ->where('ms_jenjang_id', $jenjangId);
                    });
            })
            ->orderByDesc('dipesan_pada')
            ->orderByDesc('gtk_pemesanan_id')
            ->limit($limit)
            ->get()
            ->map(function (Pemesanan $booking) {
                $schedule = $booking->gtk_jadwal;
                $session = $schedule?->gtk_sesi;
                $class = $schedule?->ms_kelas;

                return [
                    'id' => (string) $booking->gtk_pemesanan_id,
                    'siswa_nama' => $booking->ms_siswa?->nama_siswa ?? '-',
                    'kelas_nama' => $class?->nama_kelas ?? '-',
                    'sesi_nama' => $session ? 'Sesi '.$session->urutan : '-',
                    'waktu_pemesanan' => optional($booking->dipesan_pada)->toDateTimeString()
                        ?? optional($booking->created_at)->toDateTimeString()
                        ?? now()->toDateTimeString(),
                ];
            })
            ->all();
    }

    public function upcomingSchedules($jenjangId, $tahunAjarId, int $limit = 5): array
    {
        if (! $jenjangId || ! $tahunAjarId) {
            return [];
        }

        return Jadwal::query()
            ->select('gtk_jadwal.*')
            ->join('gtk_sesi', 'gtk_sesi.gtk_sesi_id', '=', 'gtk_jadwal.gtk_sesi_id')
            ->join('gtk_periode_jenjang', 'gtk_periode_jenjang.gtk_periode_jenjang_id', '=', 'gtk_sesi.gtk_periode_jenjang_id')
            ->join('gtk_kegiatan', 'gtk_kegiatan.gtk_kegiatan_id', '=', 'gtk_periode_jenjang.gtk_kegiatan_id')
            ->join('ms_kelas', 'ms_kelas.ms_kelas_id', '=', 'gtk_jadwal.ms_kelas_id')
            ->join('gtk_pemesanan', 'gtk_pemesanan.gtk_jadwal_id', '=', 'gtk_jadwal.gtk_jadwal_id')
            ->whereRaw('UPPER(gtk_pemesanan.status) = ?', ['AKTIF'])
            ->whereRaw('UPPER(gtk_kegiatan.status) = ?', ['AKTIF'])
            ->whereNull('gtk_kegiatan.deleted_at')
            ->where('gtk_kegiatan.ms_tahun_ajar_id', $tahunAjarId)
            ->where('gtk_periode_jenjang.status', 'AKTIF')
            ->where('gtk_periode_jenjang.ms_jenjang_id', $jenjangId)
            ->where('gtk_sesi.status', 'AKTIF')
            ->where('ms_kelas.status', 'Aktif')
            ->whereNull('ms_kelas.deleted_at')
            ->where('ms_kelas.ms_tahun_ajar_id', $tahunAjarId)
            ->whereColumn('ms_kelas.ms_jenjang_id', 'gtk_periode_jenjang.ms_jenjang_id')
            ->with([
                'gtk_sesi.gtk_periode_jenjang',
                'ms_kelas',
                'gtk_pemesanan.ms_siswa',
            ])
            ->orderBy('gtk_sesi.tanggal')
            ->orderBy('gtk_sesi.jam_mulai')
            ->orderBy('gtk_sesi.urutan')
            ->limit($limit)
            ->get()
            ->map(function (Jadwal $schedule) {
                $session = $schedule->gtk_sesi;
                $date = $session?->tanggal;

                return [
                    'id' => (string) $schedule->gtk_jadwal_id,
                    'siswa_nama' => $schedule->gtk_pemesanan?->ms_siswa?->nama_siswa ?? '-',
                    'kelas_nama' => $schedule->ms_kelas?->nama_kelas ?? '-',
                    'sesi_nama' => $session ? 'Sesi '.$session->urutan : '-',
                    'jam' => $session
                        ? substr((string) $session->jam_mulai, 0, 5).' - '.substr((string) $session->jam_selesai, 0, 5)
                        : '-',
                    'hari' => $date?->locale('id')->translatedFormat('l') ?? '-',
                    'tanggal' => $date?->format('Y-m-d') ?? '',
                    'tanggal_label' => $date?->locale('id')->translatedFormat('d F Y') ?? '-',
                ];
            })
            ->all();
    }
}
