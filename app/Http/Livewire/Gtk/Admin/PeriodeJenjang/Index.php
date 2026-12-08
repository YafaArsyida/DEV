<?php

namespace App\Http\Livewire\Gtk\Admin\PeriodeJenjang;

use App\Models\GelarTuturKarya\Kegiatan as KegiatanModel;
use App\Models\GelarTuturKarya\PeriodeJenjang as PeriodeJenjangModel;
use App\Models\Kelas;
use App\Models\TahunAjar;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $selectedTahunAjar = null;

    public $filterKegiatan = null;

    public $search = '';

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'refreshPeriodeJenjangs' => '$refresh',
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
        $tahunAjarId = TahunAjar::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->whereKey($tahunAjarId)
            ->value('ms_tahun_ajar_id');

        if ((string) $this->selectedTahunAjar !== (string) $tahunAjarId) {
            $this->filterKegiatan = null;
        }

        $this->selectedTahunAjar = $tahunAjarId;
        $this->resetPage();
    }

    public function updatedFilterKegiatan(): void
    {
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $kegiatanList = collect();
        $periodes = null;
        $kelasCounts = collect();

        if ($this->selectedTahunAjar) {
            $kegiatanList = KegiatanModel::query()
                ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                ->orderBy('nama_kegiatan')
                ->get();

            $periodes = PeriodeJenjangModel::query()
                ->with(['ms_jenjang', 'gtk_kegiatan'])
                ->join('ms_jenjang', 'ms_jenjang.ms_jenjang_id', '=', 'gtk_periode_jenjang.ms_jenjang_id')
                ->join('gtk_kegiatan', 'gtk_kegiatan.gtk_kegiatan_id', '=', 'gtk_periode_jenjang.gtk_kegiatan_id')
                ->where('gtk_kegiatan.ms_tahun_ajar_id', $this->selectedTahunAjar)
                ->whereNull('gtk_kegiatan.deleted_at')
                ->when($this->filterKegiatan, function ($query) {
                    $query->where('gtk_periode_jenjang.gtk_kegiatan_id', $this->filterKegiatan);
                })
                ->when($this->search !== '', function ($query) {
                    $query->where(function ($subQuery) {
                        $subQuery->where('ms_jenjang.nama_jenjang', 'like', '%'.$this->search.'%')
                            ->orWhere('gtk_kegiatan.nama_kegiatan', 'like', '%'.$this->search.'%');
                    });
                })
                ->orderBy('gtk_kegiatan.nama_kegiatan')
                ->orderBy('ms_jenjang.urutan')
                ->orderBy('gtk_periode_jenjang.gtk_periode_jenjang_id')
                ->select('gtk_periode_jenjang.*')
                ->paginate(10);

            $kelasCounts = Kelas::query()
                ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                ->selectRaw('ms_jenjang_id, COUNT(*) as total')
                ->groupBy('ms_jenjang_id')
                ->pluck('total', 'ms_jenjang_id');
        }

        return view('livewire.gtk.admin.periode-jenjang.index', [
            'kegiatanList' => $kegiatanList,
            'periodes' => $periodes,
            'kelasCounts' => $kelasCounts,
        ]);
    }
}
