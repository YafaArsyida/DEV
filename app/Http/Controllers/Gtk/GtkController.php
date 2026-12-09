<?php

namespace App\Http\Controllers\Gtk;

use App\Http\Controllers\Controller;
use App\Services\Gtk\GtkDemoStore;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GtkController extends Controller
{
    public function dashboard()
    {
        return view('gtk.dashboard');
    }

    public function kegiatan()
    {
        return view('gtk.kegiatan');
    }

    public function periode()
    {
        return view('gtk.periode');
    }

    public function sesi()
    {
        return view('gtk.sesi');
    }

    public function generator()
    {
        return view('gtk.generator');
    }

    public function jadwal()
    {
        return view('gtk.jadwal');
    }

    public function monitoring()
    {
        return view('gtk.monitoring');
    }

    public function pemesanan()
    {
        return view('gtk.pemesanan');
    }

    public function riwayat()
    {
        return view('gtk.riwayat');
    }

    public function rekap()
    {
        return view('gtk.rekap');
    }

    public function exportRekap(): StreamedResponse
    {
        $store = GtkDemoStore::load();
        $rows = $store->rekapPerKelas();

        $filename = 'rekap-gelar-tutur-karya-'.date('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows, $store) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Jenjang',
                'Kelas',
                'Total Siswa',
                'Sudah Memilih',
                'Belum Memilih',
                'Total Slot',
                'Slot Terisi',
                'Slot Tersedia',
                'Persentase Keterisian',
            ]);

            foreach ($rows as $row) {
                $jenjang = $store->jenjang($row['jenjang_id']);

                fputcsv($handle, [
                    $jenjang['nama'] ?? $row['jenjang_id'],
                    $row['kelas']['nama'] ?? $row['kelas']['id'],
                    $row['total_siswa'],
                    $row['sudah_memilih'],
                    $row['belum_memilih'],
                    $row['total_slot'],
                    $row['terisi'],
                    $row['tersedia'],
                    $row['persentase'].'%',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
