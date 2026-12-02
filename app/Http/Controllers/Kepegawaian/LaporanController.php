<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use App\Services\Kepegawaian\KepegawaianDemoService;

class LaporanController extends Controller
{
    public function pegawai()
    {
        $employees = KepegawaianDemoService::employees();

        return view('kepegawaian.laporan.pegawai', [
            'employees' => $employees,
            'total' => count($employees),
            'aktif' => count(array_filter($employees, static fn ($employee) => $employee['status_aktif'] === 'Aktif')),
            'nonaktif' => count(array_filter($employees, static fn ($employee) => $employee['status_aktif'] !== 'Aktif')),
            'guru' => count(array_filter($employees, static fn ($employee) => $employee['kategori'] === 'Guru')),
            'tendik' => count(array_filter($employees, static fn ($employee) => $employee['kategori'] === 'Tenaga Kependidikan')),
        ]);
    }

    public function presensi()
    {
        return view('kepegawaian.laporan.presensi', [
            'rekap' => KepegawaianDemoService::rekapPresensi(),
            'summary' => KepegawaianDemoService::rekapPresensiSummary(),
            'periode' => 'November 2026',
        ]);
    }

    public function penggajian()
    {
        return view('kepegawaian.laporan.penggajian', [
            'history' => KepegawaianDemoService::payrollHistory(),
        ]);
    }
}
