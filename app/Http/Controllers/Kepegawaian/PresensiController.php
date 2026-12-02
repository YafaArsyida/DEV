<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use App\Services\Kepegawaian\KepegawaianDemoService;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        $dates = KepegawaianDemoService::presensiDates();
        $tanggal = $request->query('tanggal', $dates[0] ?? KepegawaianDemoService::TANGGAL_REFERENSI);

        if (! in_array($tanggal, $dates, true)) {
            $tanggal = $dates[0] ?? KepegawaianDemoService::TANGGAL_REFERENSI;
        }

        $status = $request->query('status');

        return view('kepegawaian.presensi.index', [
            'records' => KepegawaianDemoService::presensiByDate($tanggal, $status),
            'dates' => $dates,
            'tanggal' => $tanggal,
            'status' => $status,
        ]);
    }

    public function rekap()
    {
        return view('kepegawaian.presensi.rekap', [
            'rekap' => KepegawaianDemoService::rekapPresensi(),
            'summary' => KepegawaianDemoService::rekapPresensiSummary(),
            'periode' => 'November 2026',
        ]);
    }
}
