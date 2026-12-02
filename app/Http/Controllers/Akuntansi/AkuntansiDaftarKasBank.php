<?php

namespace App\Http\Controllers\Akuntansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AkuntansiDaftarKasBank extends Controller
{
    public function index()
    {
        return view('akuntansi.daftar-kas-bank');
    }
}
