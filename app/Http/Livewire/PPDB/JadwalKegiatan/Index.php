<?php

namespace App\Http\Livewire\PPDB\JadwalKegiatan;

use App\Models\Jenjang;
use App\Models\PPDBJadwalKegiatan;
use App\Models\PPDBPeriode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $selectedJenjang = null;

    public $selectedPeriode = null;

    public $search = '';

    protected $listeners = [
        'refreshJadwalKegiatans' => '$refresh',
        'dashboardParametersUpdated' => 'updateParameters',
    ];

    /**
     * Memperbarui parameter jenjang dan periode dari komponen parameter.
     */
    public function updateParameters($jenjangId = null, $periodeId = null)
    {
        $jenjang = Jenjang::query()
            ->whereKey($jenjangId)
            ->where('status', 'Aktif')
            ->whereHas('ms_pengguna', function ($query) {
                $query->whereKey(Auth::id());
            })
            ->first();

        $this->selectedJenjang = $jenjang?->ms_jenjang_id;
        $this->selectedPeriode = $this->selectedJenjang && $periodeId
            ? PPDBPeriode::query()
                ->forAuthorizedJenjang(Auth::id())
                ->whereKey($periodeId)
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->value('ppdb_periode_id')
            : null;

        $this->resetPage();
    }

    /**
     * Reset pagination ketika pencarian berubah.
     */
    public function updatingSearch()
    {
        $this->resetPage();
    }

    /**
     * Ubah status jadwal kegiatan antara aktif dan nonaktif.
     */
    public function toggleStatus($id, $status)
    {
        DB::beginTransaction();

        try {
            $jadwal = PPDBJadwalKegiatan::lockForUpdate()->find($id);

            if (! $jadwal) {
                DB::rollBack();

                $this->dispatchBrowserEvent('alertify-error', [
                    'message' => 'Jadwal kegiatan tidak ditemukan.',
                ]);

                return;
            }

            $jadwal->status = $status ? 'aktif' : 'nonaktif';
            $jadwal->save();

            DB::commit();

            $this->dispatchBrowserEvent('alertify-success', [
                'message' => 'Status jadwal kegiatan berhasil diubah.',
            ]);

            $this->emit('refreshJadwalKegiatans');
        } catch (\Throwable $e) {
            DB::rollBack();

            report($e);

            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Status jadwal kegiatan gagal diubah. Silakan coba kembali.',
            ]);
        }
    }

    public function render()
    {
        $periode = null;

        if ($this->selectedJenjang && $this->selectedPeriode) {
            $periode = PPDBPeriode::query()
                ->forAuthorizedJenjang(Auth::id())
                ->whereKey($this->selectedPeriode)
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->first();
        }

        $query = PPDBJadwalKegiatan::query()
            ->with('ppdb_periode.ms_jenjang')
            ->whereHas('ppdb_periode');

        if ($periode) {
            $query->where(
                'ppdb_periode_id',
                $periode->ppdb_periode_id
            );
        } else {
            // Jenjang atau periode belum dipilih atau pasangan tidak valid.
            $query->whereRaw('1 = 0');
        }

        $jadwals = $query
            ->when($this->search, function ($query) {
                $query->where(
                    'nama_kegiatan',
                    'like',
                    '%'.$this->search.'%'
                );
            })
            ->orderBy('urutan')
            ->orderBy('tanggal_mulai')
            ->orderBy('ppdb_jadwal_kegiatan_id')
            ->paginate(12);

        return view('livewire.p-p-d-b.jadwal-kegiatan.index', [
            'jadwals' => $jadwals,
            'periode' => $periode,
        ]);
    }
}
