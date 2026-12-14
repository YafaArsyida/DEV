<?php

namespace App\Http\Livewire\Gtk\Admin\Rekap;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkParameters;
use App\Models\Kelas;
use App\Services\Gtk\RekapDataService;
use Livewire\Component;

class DaftarSiswa extends Component
{
    use InteractsWithGtkParameters;

    public $filterSearch = '';

    public $filterKelas = '';

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
    ];

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        $this->selectedJenjang = $this->activeJenjangId($jenjangId);
        $this->selectedTahunAjar = $this->activeTahunAjarId($tahunAjarId);
        $this->filterKelas = '';
        $this->filterSearch = '';
    }

    public function unduhLaporan(): void
    {
        if (! $this->selectedJenjang || ! $this->selectedTahunAjar) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Pilih jenjang dan tahun ajar terlebih dahulu.',
            ]);

            return;
        }

        if ($this->filterKelas && ! $this->classesQuery()->whereKey($this->filterKelas)->exists()) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Kelas yang dipilih tidak tersedia untuk parameter ini.',
            ]);

            return;
        }

        $this->dispatchBrowserEvent('alertify-success', [
            'message' => 'Laporan PDF sedang disiapkan.',
        ]);

        $this->emit('openNewTab', route('gtk.rekap.pdf', array_filter([
            'jenjang' => $this->selectedJenjang,
            'tahun_ajar' => $this->selectedTahunAjar,
            'kelas' => $this->filterKelas,
            'search' => $this->filterSearch,
        ])));
    }

    public function render()
    {
        $lists = $this->selectedJenjang && $this->selectedTahunAjar
            ? app(RekapDataService::class)->students(
                $this->selectedJenjang,
                $this->selectedTahunAjar,
                $this->filterKelas ? (int) $this->filterKelas : null,
                $this->filterSearch ?: null
            )
            : ['selected' => [], 'unselected' => []];

        return view('livewire.gtk.admin.rekap.daftar-siswa', [
            'selected' => $lists['selected'],
            'unselected' => $lists['unselected'],
            'classes' => $this->classesQuery()->get(),
        ]);
    }

    private function classesQuery()
    {
        $query = Kelas::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->orderBy('urutan')
            ->orderBy('nama_kelas');

        if (! $this->selectedJenjang || ! $this->selectedTahunAjar) {
            return $query->whereRaw('1 = 0');
        }

        return $query
            ->where('ms_jenjang_id', $this->selectedJenjang)
            ->where('ms_tahun_ajar_id', $this->selectedTahunAjar);
    }
}
