<?php

namespace App\Http\Livewire\PPDB\JadwalKegiatan;

use App\Models\Jenjang;
use App\Models\PPDBJadwalKegiatan;
use App\Models\PPDBPeriode;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Statistik extends Component
{
    public $selectedJenjang = null;

    public $selectedPeriode = null;

    protected $listeners = [
        'dashboardParametersUpdated' => 'updateParameters',
        'refreshJadwalKegiatans' => '$refresh',
    ];

    /**
     * Memperbarui parameter jenjang dan periode dari komponen parameter.
     */
    public function updateParameters($jenjangId = null, $periodeId = null)
    {
        $jenjang = Jenjang::query()
            ->whereKey($jenjangId)
            ->where('status', 'Aktif')
            ->whereHas('ms_pengguna', function ($query) {
                $query->whereKey(Auth::id());
            })
            ->first();

        $this->selectedJenjang = $jenjang?->ms_jenjang_id;
        $this->selectedPeriode = $this->selectedJenjang && $periodeId
            ? PPDBPeriode::query()
                ->forAuthorizedJenjang(Auth::id())
                ->whereKey($periodeId)
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->value('ppdb_periode_id')
            : null;
    }

    public function render()
    {
        $totalKegiatan = 0;
        $totalAktif = 0;
        $totalNonaktif = 0;

        if ($this->selectedJenjang && $this->selectedPeriode) {
            $periode = PPDBPeriode::query()
                ->forAuthorizedJenjang(Auth::id())
                ->whereKey($this->selectedPeriode)
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->first();

            if ($periode) {
                $query = PPDBJadwalKegiatan::query()
                    ->where('ppdb_periode_id', $periode->ppdb_periode_id);

                $totalKegiatan = (clone $query)->count();
                $totalAktif = (clone $query)
                    ->where('status', 'aktif')
                    ->count();
                $totalNonaktif = (clone $query)
                    ->where('status', 'nonaktif')
                    ->count();
            }
        }

        return view(
            'livewire.p-p-d-b.jadwal-kegiatan.statistik',
            compact('totalKegiatan', 'totalAktif', 'totalNonaktif')
        );
    }
}
