<?php

namespace App\Http\Livewire\Gtk\Admin\PeriodeJenjang;

use App\Models\GelarTuturKarya\PeriodeJenjang as PeriodeJenjangModel;
use App\Models\TahunAjar;
use Livewire\Component;

class Delete extends Component
{
    public $selectedTahunAjar = null;

    public $periodeId = null;

    public $jenjangNama = null;

    public $kegiatanNama = null;

    public $tanggalLabel = null;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'confirmDeletePeriodeJenjang' => 'confirmDelete',
    ];

    public function mount(): void
    {
        $this->selectedTahunAjar = TahunAjar::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->orderBy('urutan')
            ->value('ms_tahun_ajar_id');
    }

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        $this->selectedTahunAjar = $this->activeTahunAjarId($tahunAjarId);
        $this->periodeId = null;
        $this->jenjangNama = null;
        $this->kegiatanNama = null;
        $this->tanggalLabel = null;
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalDeletePeriodeJenjang']);
    }

    public function confirmDelete($periodeId): void
    {
        $periode = $this->findPeriode($periodeId);

        if (! $periode) {
            $this->notifyNotFound();

            return;
        }

        $this->periodeId = $periode->gtk_periode_jenjang_id;
        $this->jenjangNama = $periode->ms_jenjang->nama_jenjang ?? '-';
        $this->kegiatanNama = $periode->gtk_kegiatan->nama_kegiatan ?? '-';
        $this->tanggalLabel = ($periode->tanggal_mulai?->locale('id')->translatedFormat('d F Y') ?? '-')
            .' s.d. '
            .($periode->tanggal_selesai?->locale('id')->translatedFormat('d F Y') ?? '-');
    }

    public function deletePeriode(): void
    {
        $periode = $this->findPeriode($this->periodeId);

        if (! $periode) {
            $this->notifyNotFound();

            return;
        }

        if ($periode->gtk_sesi()->exists()) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Periode jenjang tidak dapat dihapus karena sudah memiliki sesi atau jadwal.',
            ]);

            return;
        }

        $periode->delete();

        $this->periodeId = null;
        $this->jenjangNama = null;
        $this->kegiatanNama = null;
        $this->tanggalLabel = null;
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalDeletePeriodeJenjang']);
        $this->dispatchBrowserEvent('alertify-success', ['message' => 'Periode jenjang berhasil dihapus.']);
        $this->emit('refreshPeriodeJenjangs');
    }

    public function render()
    {
        return view('livewire.gtk.admin.periode-jenjang.delete');
    }

    private function activeTahunAjarId($id)
    {
        return TahunAjar::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->whereKey($id)
            ->value('ms_tahun_ajar_id');
    }

    private function findPeriode($periodeId): ?PeriodeJenjangModel
    {
        if (! $periodeId) {
            return null;
        }

        return PeriodeJenjangModel::query()
            ->with(['ms_jenjang', 'gtk_kegiatan.ms_tahun_ajar'])
            ->whereKey($periodeId)
            ->whereHas('gtk_kegiatan', fn ($query) => $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar))
            ->whereHas('gtk_kegiatan.ms_tahun_ajar', function ($query) {
                $query->where('status', 'Aktif')->whereNull('deleted_at');
            })
            ->first();
    }

    private function notifyNotFound(): void
    {
        $this->dispatchBrowserEvent('alertify-error', [
            'message' => 'Periode jenjang tidak ditemukan pada tahun ajar yang dipilih.',
        ]);
    }
}
