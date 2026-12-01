<?php

namespace App\Http\Controllers\Akuntansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AkuntansiJurnalDetail extends Controller
{
    public function index()
    {
        return view('keuangan.akuntansi.jurnal-detail');
    }
}
