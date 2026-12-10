<?php

namespace App\Http\Livewire\Gtk\Admin\LaporanJadwal;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkParameters;
use App\Models\Kelas;
use App\Services\Gtk\JadwalKelasReportService;
use Livewire\Component;

class Index extends Component
{
    use InteractsWithGtkParameters {
        mount as mountGtkParameters;
    }

    public $selectedKelas = null;

    public $filterHari = '';

    public $filterStatus = '';

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
    ];

    public function mount(): void
    {
        $this->mountGtkParameters();
        $this->selectedKelas = $this->classesQuery()->value('ms_kelas_id');
    }

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        $this->selectedJenjang = $this->activeJenjangId($jenjangId);
        $this->selectedTahunAjar = $this->activeTahunAjarId($tahunAjarId);
        $this->selectedKelas = $this->classesQuery()->value('ms_kelas_id');
        $this->filterHari = '';
        $this->filterStatus = '';
    }

    public function unduhLaporan(): void
    {
        if (! $this->selectedJenjang || ! $this->selectedTahunAjar || ! $this->selectedKelas) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Pilih jenjang, tahun ajar, dan kelas terlebih dahulu.',
            ]);

            return;
        }

        if (! $this->classesQuery()->whereKey($this->selectedKelas)->exists()) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Kelas yang dipilih tidak tersedia untuk parameter ini.',
            ]);

            return;
        }

        $this->dispatchBrowserEvent('alertify-success', [
            'message' => 'Laporan PDF sedang disiapkan.',
        ]);

        $this->emit('openNewTab', route('gtk.laporan.jadwal-kelas.pdf', array_filter([
            'jenjang' => $this->selectedJenjang,
            'tahun_ajar' => $this->selectedTahunAjar,
            'kelas' => $this->selectedKelas,
            'tanggal' => $this->filterHari,
            'status' => $this->filterStatus,
        ])));
    }

    public function render()
    {
        $classes = $this->classesQuery()->get();
        $days = collect();
        $report = null;

        if ($this->selectedJenjang && $this->selectedTahunAjar) {
            $days = app(JadwalKelasReportService::class)->dayOptions(
                (int) $this->selectedJenjang,
                (int) $this->selectedTahunAjar
            );
        }

        if ($this->selectedJenjang && $this->selectedTahunAjar && $this->selectedKelas) {
            $report = app(JadwalKelasReportService::class)->getData(
                (int) $this->selectedJenjang,
                (int) $this->selectedTahunAjar,
                (int) $this->selectedKelas,
                $this->filterHari ?: null,
                $this->filterStatus ?: null
            );
        }

        return view('livewire.gtk.admin.laporan-jadwal.index', [
            'classes' => $classes,
            'days' => $days,
            'report' => $report,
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
