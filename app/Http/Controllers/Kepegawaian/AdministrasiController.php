<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use App\Services\Kepegawaian\KepegawaianDemoService;

class AdministrasiController extends Controller
{
    public function dokumen()
    {
        return view('kepegawaian.dokumen.index', [
            'dokumen' => KepegawaianDemoService::documents(),
        ]);
    }

    public function riwayat()
    {
        return view('kepegawaian.riwayat.index', [
            'riwayat' => KepegawaianDemoService::riwayatKepegawaian(),
        ]);
    }

    public function kontrak()
    {
        return view('kepegawaian.kontrak.index', [
            'kontrak' => KepegawaianDemoService::kontrak(),
        ]);
    }

    public function cuti()
    {
        return view('kepegawaian.cuti.index', [
            'cuti' => KepegawaianDemoService::cuti(),
        ]);
    }
}
