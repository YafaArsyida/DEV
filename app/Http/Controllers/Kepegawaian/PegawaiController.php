<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use App\Services\Kepegawaian\KepegawaianDemoService;

class PegawaiController extends Controller
{
    public function index()
    {
        return view('kepegawaian.pegawai.index', [
            'employees' => KepegawaianDemoService::employees(),
            'jabatan' => KepegawaianDemoService::jabatan(),
            'unitKerja' => KepegawaianDemoService::unitKerja(),
            'statusKepegawaian' => KepegawaianDemoService::statusKepegawaian(),
        ]);
    }
}
