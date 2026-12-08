<?php

namespace App\Http\Livewire\Gtk\Admin\Kegiatan;

use App\Models\GelarTuturKarya\Kegiatan as KegiatanModel;
use App\Models\TahunAjar;
use Livewire\Component;

class Detail extends Component
{
    public $selectedTahunAjar = null;

    public $kegiatanId = null;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'loadDetailKegiatan' => 'loadDetail',
    ];

    public function mount(): void
    {
        $this->selectedTahunAjar = TahunAjar::query()
            ->where('status', 'Aktif')
            ->orderBy('urutan')
            ->value('ms_tahun_ajar_id');
    }

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        if ((string) $this->selectedTahunAjar !== (string) $tahunAjarId) {
            $this->kegiatanId = null;
            $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalDetailKegiatan']);
        }

        $this->selectedTahunAjar = TahunAjar::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->whereKey($tahunAjarId)
            ->value('ms_tahun_ajar_id');
    }

    public function loadDetail($id): void
    {
        if (! $this->findKegiatan($id)) {
            $this->kegiatanId = null;
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Kegiatan tidak ditemukan pada tahun ajar yang dipilih.',
            ]);

            return;
        }

        $this->kegiatanId = $id;
    }

    public function render()
    {
        $kegiatan = $this->kegiatanId ? $this->findKegiatan($this->kegiatanId) : null;

        return view('livewire.gtk.admin.kegiatan.detail', compact('kegiatan'));
    }

    private function findKegiatan($id): ?KegiatanModel
    {
        if (! $id || ! $this->selectedTahunAjar) {
            return null;
        }

        return KegiatanModel::query()
            ->with('ms_tahun_ajar')
            ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
            ->whereKey($id)
            ->first();
    }
}
