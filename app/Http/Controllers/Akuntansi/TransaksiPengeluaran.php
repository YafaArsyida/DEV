<?php

namespace App\Http\Controllers\Akuntansi;

use App\Http\Controllers\Controller;
use App\Services\Reports\TransaksiPengeluaranReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class TransaksiPengeluaran extends Controller
{
    protected TransaksiPengeluaranReportService $reportService;

    public function __construct(TransaksiPengeluaranReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function index()
    {
        return view('akuntansi.transaksi.pengeluaran');
    }

    public function cetakPDF(Request $request)
    {
        if (!$request->input('jenjang')) {
            return response()->json(['error' => 'Jenjang wajib dipilih'], 400);
        }

        $data = $this->reportService->getData($request);

        return Pdf::loadView(
            'reports.akuntansi.transaksi-pengeluaran',
            $data
        )
            ->setPaper('a4', 'landscape')
            ->stream('laporan_pengeluaran.pdf');
    }
}
