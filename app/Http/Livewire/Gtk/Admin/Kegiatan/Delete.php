<?php

namespace App\Http\Livewire\Gtk\Admin\Kegiatan;

use App\Models\GelarTuturKarya\Kegiatan as KegiatanModel;
use App\Models\TahunAjar;
use Livewire\Component;

class Delete extends Component
{
    public $selectedTahunAjar = null;

    public $kegiatanId = null;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'confirmDeleteKegiatan' => 'confirmDelete',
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
            $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalDeleteKegiatan']);
        }

        $this->selectedTahunAjar = $this->activeTahunAjarId($tahunAjarId);
    }

    public function confirmDelete($id): void
    {
        if (! $this->findKegiatan($id)) {
            $this->notifyNotFound();

            return;
        }

        $this->kegiatanId = $id;
    }

    public function deleteKegiatan(): void
    {
        $kegiatan = $this->findKegiatan($this->kegiatanId);
        if (! $kegiatan) {
            $this->notifyNotFound();

            return;
        }

        if ($kegiatan->gtk_periode_jenjang()->exists() || $kegiatan->gtk_pemesanan()->exists()) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Kegiatan tidak dapat dihapus karena sudah memiliki periode jenjang atau pemesanan.',
            ]);

            return;
        }

        $kegiatan->delete();
        $this->kegiatanId = null;
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalDeleteKegiatan']);
        $this->dispatchBrowserEvent('alertify-success', ['message' => 'Kegiatan berhasil dihapus.']);
        $this->emit('refreshKegiatans');
    }

    public function render()
    {
        return view('livewire.gtk.admin.kegiatan.delete');
    }

    private function findKegiatan($id): ?KegiatanModel
    {
        if (! $id || ! $this->activeTahunAjarId($this->selectedTahunAjar)) {
            return null;
        }

        return KegiatanModel::query()
            ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
            ->whereKey($id)
            ->first();
    }

    private function activeTahunAjarId($id)
    {
        return TahunAjar::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->whereKey($id)
            ->value('ms_tahun_ajar_id');
    }

    private function notifyNotFound(): void
    {
        $this->dispatchBrowserEvent('alertify-error', [
            'message' => 'Kegiatan tidak ditemukan pada tahun ajar yang dipilih.',
        ]);
    }
}
