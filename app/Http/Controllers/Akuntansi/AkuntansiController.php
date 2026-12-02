<?php

namespace App\Http\Controllers\Akuntansi;

use App\Http\Controllers\Controller;

class AkuntansiController extends Controller
{
    public function ringkasanSaldo()
    {
        return view('akuntansi.kas-bank.ringkasan');
    }

    public function mutasiKasBank()
    {
        return view('akuntansi.kas-bank.mutasi');
    }

    public function transferKasBank()
    {
        return view('akuntansi.kas-bank.transfer');
    }

    public function rekonsiliasiKasBank()
    {
        return view('akuntansi.kas-bank.rekonsiliasi');
    }
}
