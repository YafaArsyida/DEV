<?php

namespace App\Http\Livewire\Gtk\Admin\Monitoring;

use App\Models\GelarTuturKarya\Jadwal as JadwalModel;
use App\Models\GelarTuturKarya\Sesi as SesiModel;
use App\Models\Jenjang;
use App\Models\Kelas;
use App\Models\TahunAjar;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Statistik extends Component
{
    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'refreshMonitoring' => '$refresh',
    ];

    public function mount(): void
    {
        $this->selectedJenjang = $this->availableJenjangs()
            ->orderBy('urutan')
            ->value('ms_jenjang_id');
        $this->selectedTahunAjar = $this->activeTahunAjars()
            ->orderBy('urutan')
            ->value('ms_tahun_ajar_id');
    }

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        $this->selectedJenjang = $this->activeJenjangId($jenjangId);
        $this->selectedTahunAjar = $this->activeTahunAjarId($tahunAjarId);
    }

    public function render()
    {
        $summary = [
            'sessions' => 0,
            'classes' => 0,
            'total_kuota' => 0,
            'booked_kuota' => 0,
            'available_kuota' => 0,
            'classes_without_jadwal' => 0,
            'percentage' => 0,
        ];

        if ($this->selectedJenjang && $this->selectedTahunAjar) {
            $summary['sessions'] = SesiModel::query()
                ->whereHas('gtk_periode_jenjang', function ($query) {
                    $query->where('ms_jenjang_id', $this->selectedJenjang);
                })
                ->whereHas('gtk_periode_jenjang.gtk_kegiatan', function ($query) {
                    $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                        ->whereNull('deleted_at');
                })
                ->count();

            $summary['classes'] = Kelas::query()
                ->where('status', 'Aktif')
                ->whereNull('deleted_at')
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                ->count();

            $aggregate = JadwalModel::query()
                ->join('gtk_sesi', 'gtk_sesi.gtk_sesi_id', '=', 'gtk_jadwal.gtk_sesi_id')
                ->join('gtk_periode_jenjang', 'gtk_periode_jenjang.gtk_periode_jenjang_id', '=', 'gtk_sesi.gtk_periode_jenjang_id')
                ->join('gtk_kegiatan', 'gtk_kegiatan.gtk_kegiatan_id', '=', 'gtk_periode_jenjang.gtk_kegiatan_id')
                ->leftJoin('ms_kelas', 'ms_kelas.ms_kelas_id', '=', 'gtk_jadwal.ms_kelas_id')
                ->leftJoin('gtk_pemesanan', 'gtk_pemesanan.gtk_jadwal_id', '=', 'gtk_jadwal.gtk_jadwal_id')
                ->where('gtk_periode_jenjang.ms_jenjang_id', $this->selectedJenjang)
                ->where('gtk_kegiatan.ms_tahun_ajar_id', $this->selectedTahunAjar)
                ->whereNull('gtk_kegiatan.deleted_at')
                ->select([])
                ->selectRaw('
                    COUNT(gtk_jadwal.gtk_jadwal_id) AS total_kuota,
                    COUNT(gtk_pemesanan.ms_siswa_id) AS booked_kuota,
                    COUNT(DISTINCT CASE
                        WHEN ms_kelas.status = ?
                            AND ms_kelas.deleted_at IS NULL
                            AND ms_kelas.ms_jenjang_id = ?
                            AND ms_kelas.ms_tahun_ajar_id = ?
                        THEN gtk_jadwal.ms_kelas_id
                    END) AS classes_with_jadwal
                ', ['Aktif', $this->selectedJenjang, $this->selectedTahunAjar])
                ->first();

            $summary['total_kuota'] = (int) $aggregate->total_kuota;
            $summary['booked_kuota'] = (int) $aggregate->booked_kuota;
            $summary['available_kuota'] = max(0, $summary['total_kuota'] - $summary['booked_kuota']);
            $summary['classes_without_jadwal'] = max(0, $summary['classes'] - (int) $aggregate->classes_with_jadwal);
            $summary['percentage'] = $summary['total_kuota'] > 0
                ? round(($summary['booked_kuota'] / $summary['total_kuota']) * 100, 1)
                : 0;
        }

        return view('livewire.gtk.admin.monitoring.statistik', [
            'summary' => $summary,
        ]);
    }

    private function availableJenjangs()
    {
        return Jenjang::query()
            ->whereIn('ms_jenjang_id', function ($query) {
                $query->select('ms_jenjang_id')
                    ->from('ms_akses_jenjang')
                    ->where('ms_pengguna_id', Auth::id());
            })
            ->where('status', 'Aktif')
            ->whereNull('deleted_at');
    }

    private function activeJenjangId($id)
    {
        if (! $id) {
            return null;
        }

        return $this->availableJenjangs()
            ->whereKey($id)
            ->value('ms_jenjang_id');
    }

    private function activeTahunAjars()
    {
        return TahunAjar::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at');
    }

    private function activeTahunAjarId($id)
    {
        if (! $id) {
            return null;
        }

        return $this->activeTahunAjars()
            ->whereKey($id)
            ->value('ms_tahun_ajar_id');
    }
}
