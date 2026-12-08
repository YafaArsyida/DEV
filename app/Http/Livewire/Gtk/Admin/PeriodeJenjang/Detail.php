<?php

namespace App\Http\Livewire\Gtk\Admin\PeriodeJenjang;

use App\Models\GelarTuturKarya\PeriodeJenjang as PeriodeJenjangModel;
use App\Models\Kelas;
use App\Models\TahunAjar;
use Livewire\Component;

class Detail extends Component
{
    public $selectedTahunAjar = null;

    public $periodeId = null;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'loadDetailPeriodeJenjang' => 'loadDetail',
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
        if ((string) $this->selectedTahunAjar !== (string) $tahunAjarId) {
            $this->periodeId = null;
            $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalDetailPeriodeJenjang']);
        }

        $this->selectedTahunAjar = TahunAjar::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->whereKey($tahunAjarId)
            ->value('ms_tahun_ajar_id');
    }

    public function loadDetail($id): void
    {
        if (! $this->findPeriode($id)) {
            $this->periodeId = null;
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Periode jenjang tidak ditemukan pada tahun ajar yang dipilih.',
            ]);

            return;
        }

        $this->periodeId = $id;
    }

    public function render()
    {
        $periode = $this->periodeId ? $this->findPeriode($this->periodeId) : null;

        $jumlahKelas = 0;
        if ($periode) {
            $jumlahKelas = Kelas::query()
                ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                ->where('ms_jenjang_id', $periode->ms_jenjang_id)
                ->count();
        }

        return view('livewire.gtk.admin.periode-jenjang.detail', compact('periode', 'jumlahKelas'));
    }

    private function findPeriode($id): ?PeriodeJenjangModel
    {
        if (! $id || ! $this->selectedTahunAjar) {
            return null;
        }

        return PeriodeJenjangModel::query()
            ->with(['ms_jenjang', 'gtk_kegiatan.ms_tahun_ajar'])
            ->withCount('gtk_sesi')
            ->whereKey($id)
            ->whereHas('gtk_kegiatan', fn ($query) => $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar))
            ->whereHas('gtk_kegiatan.ms_tahun_ajar', function ($query) {
                $query->where('status', 'Aktif')->whereNull('deleted_at');
            })
            ->first();
    }
}
