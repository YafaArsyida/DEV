<?php

namespace App\Http\Controllers\Akuntansi;

use App\Http\Controllers\Controller;
use App\Services\Reports\TransaksiPendapatanLainnyaReportService;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;

class TransaksiPendapatanLainnya extends Controller
{
    protected TransaksiPendapatanLainnyaReportService $reportService;

    public function __construct(TransaksiPendapatanLainnyaReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function index()
    {
        return view('akuntansi.transaksi.pendapatan-lainnya');
    }

    public function cetakPDF(Request $request)
    {
        if (!$request->input('jenjang')) {
            return response()->json(['error' => 'Jenjang wajib dipilih'], 400);
        }

        $data = $this->reportService->getData($request);

        return Pdf::loadView('reports.akuntansi.transaksi-pendapatan-lainnya',
            $data
        )
            ->setPaper('a4', 'landscape')
            ->stream('laporan_pendapatan_lainnya.pdf');
    }
}
