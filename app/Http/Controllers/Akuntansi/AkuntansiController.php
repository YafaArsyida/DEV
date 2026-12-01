<?php

namespace App\Http\Controllers\Akuntansi;

use App\Http\Controllers\Controller;

class AkuntansiController extends Controller
{
    public function dashboard()
    {
        return view('akuntansi.dashboard');
    }

    public function ringkasanSaldo()
    {
        return view('akuntansi.kas-bank.ringkasan');
    }

    public function daftarKasBank()
    {
        return view('akuntansi.kas-bank.index');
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

    public function pendapatan()
    {
        return view('akuntansi.pendapatan.index');
    }

    public function pengeluaran()
    {
        return view('akuntansi.pengeluaran.index');
    }

    public function jurnalUmum()
    {
        return view('akuntansi.jurnal.index');
    }

    public function bukuBesar()
    {
        return view('akuntansi.buku-besar.index');
    }

    public function laporanKeuangan()
    {
        return view('akuntansi.laporan.index');
    }
}
