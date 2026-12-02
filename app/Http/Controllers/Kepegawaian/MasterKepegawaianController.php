<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use App\Services\Kepegawaian\KepegawaianDemoService;

class MasterKepegawaianController extends Controller
{
    public function jabatan()
    {
        return view('kepegawaian.jabatan.index', [
            'jabatan' => KepegawaianDemoService::jabatan(),
            'totalPegawai' => count(KepegawaianDemoService::employees()),
        ]);
    }

    public function unitKerja()
    {
        return view('kepegawaian.unit-kerja.index', [
            'unitKerja' => KepegawaianDemoService::unitKerja(),
            'totalPegawai' => count(KepegawaianDemoService::employees()),
        ]);
    }

    public function status()
    {
        return view('kepegawaian.status.index', [
            'statusKepegawaian' => KepegawaianDemoService::statusKepegawaian(),
            'totalPegawai' => count(KepegawaianDemoService::employees()),
        ]);
    }
}
