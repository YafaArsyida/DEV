<?php

namespace App\Http\Livewire\Gtk\Admin\Sesi;

use App\Models\GelarTuturKarya\Sesi as SesiModel;
use App\Models\Jenjang;
use App\Models\TahunAjar;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Detail extends Component
{
    public $selectedTahunAjar = null;

    public $selectedJenjang = null;

    public $kegiatanId = null;

    public $sesiId = null;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'loadDetailSesi' => 'loadDetail',
    ];

    public function mount(): void
    {
        $this->selectedJenjang = $this->availableJenjangs()->orderBy('urutan')->value('ms_jenjang_id');
        $this->selectedTahunAjar = $this->activeTahunAjars()->orderBy('urutan')->value('ms_tahun_ajar_id');
    }

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        $this->selectedJenjang = $this->activeJenjangId($jenjangId);
        $this->selectedTahunAjar = $this->activeTahunAjarId($tahunAjarId);
        $this->sesiId = null;
        $this->kegiatanId = null;
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalDetailSesi']);
    }

    public function loadDetail($sesiId = null, $kegiatanId = null): void
    {
        $this->sesiId = $sesiId;
        $this->kegiatanId = $kegiatanId;

        if (! $this->findSesi()) {
            $this->sesiId = null;
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Sesi tidak ditemukan pada tahun ajar, jenjang, dan kegiatan yang dipilih.',
            ]);
        }
    }

    public function render()
    {
        $sesi = $this->sesiId ? $this->findSesi() : null;

        return view('livewire.gtk.admin.sesi.detail', compact('sesi'));
    }

    private function findSesi(): ?SesiModel
    {
        if (! $this->sesiId || ! $this->selectedTahunAjar || ! $this->selectedJenjang) {
            return null;
        }

        return SesiModel::query()
            ->with(['gtk_periode_jenjang.ms_jenjang', 'gtk_periode_jenjang.gtk_kegiatan', 'gtk_jadwal.ms_kelas'])
            ->whereKey($this->sesiId)
            ->whereHas('gtk_periode_jenjang', function ($query) {
                $query->where('ms_jenjang_id', $this->selectedJenjang);
            })
            ->whereHas('gtk_periode_jenjang.gtk_kegiatan', function ($query) {
                $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar);

                if ($this->kegiatanId) {
                    $query->where('gtk_kegiatan_id', $this->kegiatanId);
                }
            })
            ->whereHas('gtk_periode_jenjang.gtk_kegiatan.ms_tahun_ajar', function ($query) {
                $query->where('status', 'Aktif')->whereNull('deleted_at');
            })
            ->first();
    }

    private function activeTahunAjars()
    {
        return TahunAjar::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at');
    }

    private function activeTahunAjarId($id)
    {
        return $this->activeTahunAjars()
            ->whereKey($id)
            ->value('ms_tahun_ajar_id');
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
        return $this->availableJenjangs()
            ->whereKey($id)
            ->value('ms_jenjang_id');
    }
}
