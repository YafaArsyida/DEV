<?php

namespace App\Http\Livewire\Gtk\Admin\Sesi;

use App\Models\GelarTuturKarya\Sesi as SesiModel;
use App\Models\Jenjang;
use App\Models\TahunAjar;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Delete extends Component
{
    public $selectedTahunAjar = null;

    public $selectedJenjang = null;

    public $kegiatanId = null;

    public $sesiId = null;

    public $tanggalLabel = null;

    public $jamLabel = null;

    public $jenjangNama = null;

    public $kegiatanNama = null;

    public $jadwalCount = 0;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'confirmDeleteSesi' => 'confirmDelete',
    ];

    public function mount(): void
    {
        $this->selectedJenjang = $this->availableJenjangs()->orderBy('urutan')->value('ms_jenjang_id');
        $this->selectedTahunAjar = $this->activeTahunAjars()
            ->orderBy('urutan')
            ->value('ms_tahun_ajar_id');
    }

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        $this->selectedJenjang = $this->activeJenjangId($jenjangId);
        $this->selectedTahunAjar = $this->activeTahunAjarId($tahunAjarId);
        $this->resetContext();
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalDeleteSesi']);
    }

    public function confirmDelete($sesiId = null, $kegiatanId = null): void
    {
        $this->resetContext();
        $this->sesiId = $sesiId;
        $this->kegiatanId = $kegiatanId;

        $sesi = $this->findSesi();

        if (! $sesi) {
            $this->notifyNotFound();

            return;
        }

        $periode = $sesi->gtk_periode_jenjang;

        $this->tanggalLabel = optional($sesi->tanggal)->locale('id')->translatedFormat('d F Y') ?? '-';
        $this->jamLabel = substr($sesi->jam_mulai, 0, 5).' - '.substr($sesi->jam_selesai, 0, 5);
        $this->jenjangNama = $periode?->ms_jenjang?->nama_jenjang;
        $this->kegiatanNama = $periode?->gtk_kegiatan?->nama_kegiatan;
        $this->jadwalCount = $sesi->gtk_jadwal()->count();
    }

    public function deleteSesi(): void
    {
        $sesi = $this->findSesi();

        if (! $sesi) {
            $this->notifyNotFound();

            return;
        }

        if ($sesi->gtk_jadwal()->exists()) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Sesi tidak dapat dihapus karena sudah memiliki jadwal.',
            ]);

            return;
        }

        $sesi->delete();

        $this->resetContext();
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalDeleteSesi']);
        $this->dispatchBrowserEvent('alertify-success', ['message' => 'Sesi berhasil dihapus.']);
        $this->emit('refreshSesis');
    }

    public function render()
    {
        return view('livewire.gtk.admin.sesi.delete');
    }

    private function findSesi(): ?SesiModel
    {
        if (! $this->sesiId || ! $this->selectedTahunAjar || ! $this->selectedJenjang) {
            return null;
        }

        return SesiModel::query()
            ->with(['gtk_periode_jenjang.ms_jenjang', 'gtk_periode_jenjang.gtk_kegiatan'])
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

    private function resetContext(): void
    {
        $this->sesiId = null;
        $this->kegiatanId = null;
        $this->tanggalLabel = null;
        $this->jamLabel = null;
        $this->jenjangNama = null;
        $this->kegiatanNama = null;
        $this->jadwalCount = 0;
    }

    private function notifyNotFound(): void
    {
        $this->dispatchBrowserEvent('alertify-error', [
            'message' => 'Sesi tidak ditemukan pada tahun ajar, jenjang, dan kegiatan yang dipilih.',
        ]);
    }
}
