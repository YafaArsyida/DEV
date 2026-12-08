<?php

namespace App\Http\Livewire\Gtk\Admin\Sesi;

use App\Models\GelarTuturKarya\Kegiatan as KegiatanModel;
use App\Models\GelarTuturKarya\PeriodeJenjang as PeriodeJenjangModel;
use App\Models\Jenjang;
use App\Models\TahunAjar;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $selectedTahunAjar = null;

    public $selectedJenjang = null;

    public $filterKegiatan = null;

    public $search = '';

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'refreshSesis' => '$refresh',
    ];

    public function mount(): void
    {
        $this->selectedTahunAjar = $this->activeTahunAjarId(
            $this->activeTahunAjars()->orderBy('urutan')->value('ms_tahun_ajar_id')
        );
        $this->selectedJenjang = $this->availableJenjangs()->orderBy('urutan')->value('ms_jenjang_id');
    }

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        $tahunAjarId = $this->activeTahunAjarId($tahunAjarId);
        $jenjangId = $this->activeJenjangId($jenjangId);

        if (
            (string) $this->selectedTahunAjar !== (string) $tahunAjarId
            || (string) $this->selectedJenjang !== (string) $jenjangId
        ) {
            $this->selectedTahunAjar = $tahunAjarId;
            $this->selectedJenjang = $jenjangId;
            $this->filterKegiatan = null;
            $this->search = '';
            $this->resetPage();
        }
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

        if ($this->selectedTahunAjar && $this->selectedJenjang) {
            $kegiatanList = KegiatanModel::query()
                ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                ->whereHas('gtk_periode_jenjang', function ($query) {
                    $query->where('ms_jenjang_id', $this->selectedJenjang);
                })
                ->orderBy('nama_kegiatan')
                ->get();

            $periodes = PeriodeJenjangModel::query()
                ->with([
                    'ms_jenjang',
                    'gtk_kegiatan',
                    'gtk_sesi' => function ($query) {
                        $query->withCount('gtk_jadwal')
                            ->orderBy('tanggal')
                            ->orderBy('urutan')
                            ->orderBy('jam_mulai');
                    },
                ])
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->whereHas('gtk_kegiatan', function ($query) {
                    $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                        ->when($this->filterKegiatan, function ($kegiatanQuery) {
                            $kegiatanQuery->whereKey($this->filterKegiatan);
                        });
                })
                ->when($this->search !== '', function ($query) {
                    $query->where(function ($periodeQuery) {
                        $periodeQuery->whereHas('gtk_kegiatan', function ($kegiatanQuery) {
                            $kegiatanQuery->where('nama_kegiatan', 'like', '%'.$this->search.'%');
                        })->orWhereHas('gtk_sesi', function ($sessionQuery) {
                            $this->applySessionSearch($sessionQuery);
                        });
                    });
                })
                ->orderBy('gtk_kegiatan_id')
                ->orderBy('gtk_periode_jenjang_id')
                ->paginate(10);
        }

        return view('livewire.gtk.admin.sesi.index', [
            'kegiatanList' => $kegiatanList,
            'periodes' => $periodes,
        ]);
    }

    private function applySessionSearch($query): void
    {
        $query->where(function ($sessionQuery) {
            $sessionQuery->where('tanggal', 'like', '%'.$this->search.'%')
                ->orWhere('jam_mulai', 'like', '%'.$this->search.'%')
                ->orWhere('jam_selesai', 'like', '%'.$this->search.'%');
        });
    }

    private function activeJenjangId($id)
    {
        if (! $id) {
            return null;
        }

        return $this->availableJenjangs()
            ->whereKey($id)
            ->value('ms_jenjang_id');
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
}
