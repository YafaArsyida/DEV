<?php

namespace App\Http\Livewire\Gtk\Admin\Monitoring;

use App\Models\GelarTuturKarya\Jadwal as JadwalModel;
use App\Models\GelarTuturKarya\Sesi as SesiModel;
use App\Models\Jenjang;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjar;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Detail extends Component
{
    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    public $sesiId = null;

    public $kelasId = null;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'loadDetailMonitoring' => 'loadDetail',
    ];

    public function mount(): void
    {
        $this->selectedJenjang = $this->availableJenjangs()
            ->orderBy('urutan')
            ->value('ms_jenjang_id');
        $this->selectedTahunAjar = $this->activeTahunAjars()
            ->orderBy('urutan')
            ->value('ms_tahun_ajar_id');
    }

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        $this->selectedJenjang = $this->activeJenjangId($jenjangId);
        $this->selectedTahunAjar = $this->activeTahunAjarId($tahunAjarId);
        $this->sesiId = null;
        $this->kelasId = null;
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalDetailMonitoring']);
    }

    public function loadDetail($sesiId = null, $kelasId = null): void
    {
        $this->sesiId = $sesiId;
        $this->kelasId = $kelasId;

        if (! $this->findSesi() || ! $this->findKelas()) {
            $this->sesiId = null;
            $this->kelasId = null;
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Detail kuota tidak ditemukan pada tahun ajar dan jenjang yang dipilih.',
            ]);
        }
    }

    public function render()
    {
        $sesi = $this->sesiId ? $this->findSesi() : null;
        $kelas = $this->kelasId ? $this->findKelas() : null;
        $kuotaList = collect();

        if ($sesi && $kelas) {
            $kuotaList = JadwalModel::query()
                ->with(['gtk_pemesanan'])
                ->where('gtk_sesi_id', $sesi->gtk_sesi_id)
                ->where('ms_kelas_id', $kelas->ms_kelas_id)
                ->orderBy('nomor_slot')
                ->get();
        }

        $booked = $kuotaList->filter(fn ($kuota) => $kuota->gtk_pemesanan !== null)->count();

        $siswaIds = $kuotaList
            ->map(fn ($kuota) => optional($kuota->gtk_pemesanan)->ms_siswa_id)
            ->filter()
            ->unique()
            ->values()
            ->all();

        $siswaNames = empty($siswaIds)
            ? collect()
            : Siswa::query()
                ->whereIn('ms_siswa_id', $siswaIds)
                ->pluck('nama_siswa', 'ms_siswa_id');

        return view('livewire.gtk.admin.monitoring.detail', [
            'sesi' => $sesi,
            'kelas' => $kelas,
            'kuotaList' => $kuotaList,
            'siswaNames' => $siswaNames,
            'totalKuota' => $kuotaList->count(),
            'bookedKuota' => $booked,
            'availableKuota' => max(0, $kuotaList->count() - $booked),
        ]);
    }

    private function findSesi(): ?SesiModel
    {
        if (! $this->sesiId || ! $this->selectedJenjang || ! $this->selectedTahunAjar) {
            return null;
        }

        return SesiModel::query()
            ->with(['gtk_periode_jenjang.ms_jenjang', 'gtk_periode_jenjang.gtk_kegiatan'])
            ->whereKey($this->sesiId)
            ->whereHas('gtk_periode_jenjang', function ($query) {
                $query->where('ms_jenjang_id', $this->selectedJenjang);
            })
            ->whereHas('gtk_periode_jenjang.gtk_kegiatan', function ($query) {
                $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                    ->whereNull('deleted_at');
            })
            ->first();
    }

    private function findKelas(): ?Kelas
    {
        if (! $this->kelasId || ! $this->selectedJenjang || ! $this->selectedTahunAjar) {
            return null;
        }

        return Kelas::query()
            ->whereKey($this->kelasId)
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->where('ms_jenjang_id', $this->selectedJenjang)
            ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
            ->first();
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
        if (! $id) {
            return null;
        }

        return $this->availableJenjangs()
            ->whereKey($id)
            ->value('ms_jenjang_id');
    }

    private function activeTahunAjars()
    {
        return TahunAjar::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at');
    }

    private function activeTahunAjarId($id)
    {
        if (! $id) {
            return null;
        }

        return $this->activeTahunAjars()
            ->whereKey($id)
            ->value('ms_tahun_ajar_id');
    }
}
