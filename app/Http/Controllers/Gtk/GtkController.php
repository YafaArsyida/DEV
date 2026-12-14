<?php

namespace App\Http\Controllers\Gtk;

use App\Http\Controllers\Controller;
use App\Services\Gtk\JadwalKelasReportService;
use App\Services\Gtk\RekapDataService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GtkController extends Controller
{
    public function dashboard()
    {
        return view('gtk.dashboard');
    }

    public function kegiatan()
    {
        return view('gtk.kegiatan');
    }

    public function periode()
    {
        return view('gtk.periode');
    }

    public function sesi()
    {
        return view('gtk.sesi');
    }

    public function generator()
    {
        return view('gtk.generator');
    }

    public function jadwal()
    {
        return view('gtk.jadwal');
    }

    public function monitoring()
    {
        return view('gtk.monitoring');
    }

    public function pemesanan()
    {
        return view('gtk.pemesanan');
    }

    public function riwayat()
    {
        return view('gtk.riwayat');
    }

    public function rekap()
    {
        return view('gtk.rekap');
    }

    public function laporanJadwalKelas()
    {
        return view('gtk.laporan.jadwal-kelas');
    }

    public function cetakJadwalKelas(Request $request, JadwalKelasReportService $reportService)
    {
        $validated = $request->validate([
            'jenjang' => ['required', 'integer'],
            'tahun_ajar' => ['required', 'integer'],
            'kelas' => ['required', 'integer'],
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
            'status' => ['nullable', 'in:tersedia,terisi,belum_dibuat'],
        ]);

        $jenjangId = (int) $validated['jenjang'];
        $tahunAjarId = (int) $validated['tahun_ajar'];
        $kelasId = (int) $validated['kelas'];

        $jenjangAktif = DB::table('ms_jenjang')
            ->where('ms_jenjang_id', $jenjangId)
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->exists();
        $tahunAjarAktif = DB::table('ms_tahun_ajar')
            ->where('ms_tahun_ajar_id', $tahunAjarId)
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->exists();
        $hasJenjangAccess = DB::table('ms_akses_jenjang')
            ->where('ms_pengguna_id', Auth::id())
            ->where('ms_jenjang_id', $jenjangId)
            ->exists();
        $kelasAktif = DB::table('ms_kelas')
            ->where('ms_kelas_id', $kelasId)
            ->where('ms_jenjang_id', $jenjangId)
            ->where('ms_tahun_ajar_id', $tahunAjarId)
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->exists();

        abort_unless($jenjangAktif && $tahunAjarAktif && $hasJenjangAccess && $kelasAktif, 403);

        $data = $reportService->getData(
            $jenjangId,
            $tahunAjarId,
            $kelasId,
            $validated['tanggal'] ?? null,
            $validated['status'] ?? null
        );

        return Pdf::loadView('reports.gtk.jadwal-kelas', $data)
            ->setPaper('a4', 'portrait')
            ->download('laporan-jadwal-kelas-'.date('Ymd-His').'.pdf');
    }

    public function cetakRekap(Request $request, RekapDataService $rekapData)
    {
        $validated = $request->validate([
            'jenjang' => ['required', 'integer'],
            'tahun_ajar' => ['required', 'integer'],
            'status' => ['required', 'in:selected,unselected'],
            'kelas' => ['nullable', 'integer'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $jenjangId = (int) $validated['jenjang'];
        $tahunAjarId = (int) $validated['tahun_ajar'];
        $status = $validated['status'];
        $kelasId = isset($validated['kelas']) ? (int) $validated['kelas'] : null;

        $jenjangAktif = DB::table('ms_jenjang')
            ->where('ms_jenjang_id', $jenjangId)
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->exists();
        $tahunAjarAktif = DB::table('ms_tahun_ajar')
            ->where('ms_tahun_ajar_id', $tahunAjarId)
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->exists();
        $hasJenjangAccess = DB::table('ms_akses_jenjang')
            ->where('ms_pengguna_id', Auth::id())
            ->where('ms_jenjang_id', $jenjangId)
            ->exists();

        abort_unless($jenjangAktif && $tahunAjarAktif && $hasJenjangAccess, 403);

        if ($kelasId !== null) {
            $kelasAktif = DB::table('ms_kelas')
                ->where('ms_kelas_id', $kelasId)
                ->where('ms_jenjang_id', $jenjangId)
                ->where('ms_tahun_ajar_id', $tahunAjarId)
                ->where('status', 'Aktif')
                ->whereNull('deleted_at')
                ->exists();

            abort_unless($kelasAktif, 403);
        }

        $data = $rekapData->studentsReport(
            $jenjangId,
            $tahunAjarId,
            $status,
            $kelasId,
            $validated['search'] ?? null
        );

        return Pdf::loadView('reports.gtk.rekap-siswa', $data)
            ->setPaper('a4', 'portrait')
            ->download('rekap-siswa-'.$status.'-'.date('Ymd-His').'.pdf');
    }

    public function exportRekap(Request $request, RekapDataService $rekapData): StreamedResponse
    {
        $validated = $request->validate([
            'jenjang' => ['required', 'integer'],
            'tahun_ajar' => ['required', 'integer'],
        ]);

        $jenjangId = (int) $validated['jenjang'];
        $tahunAjarId = (int) $validated['tahun_ajar'];
        $jenjangAktif = DB::table('ms_jenjang')
            ->where('ms_jenjang_id', $jenjangId)
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->exists();
        $tahunAjarAktif = DB::table('ms_tahun_ajar')
            ->where('ms_tahun_ajar_id', $tahunAjarId)
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->exists();
        $hasJenjangAccess = DB::table('ms_akses_jenjang')
            ->where('ms_pengguna_id', Auth::id())
            ->where('ms_jenjang_id', $jenjangId)
            ->exists();

        abort_unless($jenjangAktif && $tahunAjarAktif && $hasJenjangAccess, 403);

        $rows = $rekapData->perKelas($jenjangId, $tahunAjarId);

        $filename = 'rekap-gelar-tutur-karya-'.date('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Jenjang',
                'Kelas',
                'Total Siswa',
                'Sudah Memilih',
                'Belum Memilih',
                'Total Kuota',
                'Kuota Terisi',
                'Kuota Tersedia',
                'Persentase Keterisian',
            ]);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row['jenjang_nama'],
                    $row['kelas_nama'],
                    $row['total_siswa'],
                    $row['sudah_memilih'],
                    $row['belum_memilih'],
                    $row['total_kuota'],
                    $row['kuota_terisi'],
                    $row['kuota_tersedia'],
                    $row['persentase'].'%',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
