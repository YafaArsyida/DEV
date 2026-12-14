<?php

namespace App\Http\Livewire\Gtk\Admin\Rekap;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkParameters;
use App\Models\Kelas;
use App\Services\Gtk\RekapDataService;
use Livewire\Component;

class DaftarSiswa extends Component
{
    use InteractsWithGtkParameters;

    public $selectedSearch = '';

    public $selectedKelas = '';

    public $unselectedSearch = '';

    public $unselectedKelas = '';

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
    ];

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        $this->selectedJenjang = $this->activeJenjangId($jenjangId);
        $this->selectedTahunAjar = $this->activeTahunAjarId($tahunAjarId);
        $this->selectedSearch = '';
        $this->selectedKelas = '';
        $this->unselectedSearch = '';
        $this->unselectedKelas = '';
    }

    public function unduhLaporan(string $status): void
    {
        if (! in_array($status, ['selected', 'unselected'], true)) {
            return;
        }

        if (! $this->selectedJenjang || ! $this->selectedTahunAjar) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Pilih jenjang dan tahun ajar terlebih dahulu.',
            ]);

            return;
        }

        $kelas = $status === 'selected' ? $this->selectedKelas : $this->unselectedKelas;
        $search = $status === 'selected' ? $this->selectedSearch : $this->unselectedSearch;

        if ($kelas && ! $this->classesQuery()->whereKey($kelas)->exists()) {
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
            'status' => $status,
            'kelas' => $kelas,
            'search' => $search,
        ])));
    }

    public function render()
    {
        $lists = $this->selectedJenjang && $this->selectedTahunAjar
            ? app(RekapDataService::class)->students($this->selectedJenjang, $this->selectedTahunAjar)
            : ['selected' => [], 'unselected' => []];

        $service = app(RekapDataService::class);

        return view('livewire.gtk.admin.rekap.daftar-siswa', [
            'selected' => $service->filterStudentRows(
                $lists['selected'],
                $this->selectedKelas ? (int) $this->selectedKelas : null,
                $this->selectedSearch ?: null
            ),
            'unselected' => $service->filterStudentRows(
                $lists['unselected'],
                $this->unselectedKelas ? (int) $this->unselectedKelas : null,
                $this->unselectedSearch ?: null
            ),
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
