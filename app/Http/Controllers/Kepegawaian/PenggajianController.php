<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use App\Services\Kepegawaian\KepegawaianDemoService;
use Illuminate\Http\Request;

class PenggajianController extends Controller
{
    public function dashboard(Request $request)
    {
        $periode = $this->resolvePeriode($request->query('periode'));

        return view('kepegawaian.penggajian.dashboard', [
            'dashboard' => KepegawaianDemoService::payrollDashboard($periode),
            'periodes' => KepegawaianDemoService::periodes(),
            'periode' => $periode,
        ]);
    }

    public function komponen()
    {
        return view('kepegawaian.penggajian.komponen', [
            'komponen' => KepegawaianDemoService::komponenGaji(),
        ]);
    }

    public function pengaturan()
    {
        return view('kepegawaian.penggajian.pengaturan', [
            'employees' => KepegawaianDemoService::activeEmployees(),
        ]);
    }

    public function proses(Request $request)
    {
        $periode = $this->resolvePeriode($request->query('periode'));
        $rows = KepegawaianDemoService::payrollForPeriod($periode);

        return view('kepegawaian.penggajian.proses', [
            'rows' => $rows,
            'summary' => KepegawaianDemoService::payrollSummary($rows),
            'periodes' => KepegawaianDemoService::periodes(),
            'periode' => $periode,
            'periodeLabel' => KepegawaianDemoService::periodeLabel($periode),
        ]);
    }

    public function riwayat()
    {
        return view('kepegawaian.penggajian.riwayat', [
            'history' => KepegawaianDemoService::payrollHistory(),
        ]);
    }

    public function slip(Request $request)
    {
        $periode = $this->resolvePeriode($request->query('periode'));
        $pegawaiId = $request->query('pegawai');

        $pegawaiId = $pegawaiId !== null && $pegawaiId !== ''
            ? (int) $pegawaiId
            : null;

        return view('kepegawaian.penggajian.slip', [
            'slip' => KepegawaianDemoService::slip($periode, $pegawaiId),
            'periodes' => KepegawaianDemoService::periodes(),
            'pegawaiList' => KepegawaianDemoService::activeEmployees(),
            'periode' => $periode,
            'pegawaiId' => $pegawaiId,
        ]);
    }

    protected function resolvePeriode(?string $periode): string
    {
        $valid = array_column(KepegawaianDemoService::periodes(), 'kode');

        return in_array($periode, $valid, true) ? $periode : KepegawaianDemoService::PERIODE_AKTIF;
    }
}
