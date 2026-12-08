<?php

namespace App\Http\Livewire\Gtk\Parameter;

use App\Models\GelarTuturKarya\PeriodeJenjang as PeriodeJenjangModel;
use App\Models\Jenjang;
use App\Models\TahunAjar as TahunAjarModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Sesi extends Component
{
    public $heading = 'Sesi Gelar Tutur Karya';

    public $selectedTahunAjar = null;

    public $selectedJenjang = null;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'refreshSesis' => '$refresh',
    ];

    public function mount($heading = null): void
    {
        if ($heading) {
            $this->heading = $heading;
        }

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
        $periodes = collect();

        if ($this->selectedJenjang && $this->selectedTahunAjar) {
            $periodes = PeriodeJenjangModel::query()
                ->with(['ms_jenjang', 'gtk_kegiatan'])
                ->withCount('gtk_sesi')
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->whereHas('gtk_kegiatan', function ($query) {
                    $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar);
                })
                ->orderBy('gtk_kegiatan_id')
                ->orderBy('gtk_periode_jenjang_id')
                ->get();
        }

        return view('livewire.gtk.parameter.sesi', [
            'periodes' => $periodes,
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
        return TahunAjarModel::query()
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
