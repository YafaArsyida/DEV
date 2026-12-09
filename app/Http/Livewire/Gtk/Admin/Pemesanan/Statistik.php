<?php

namespace App\Http\Livewire\Gtk\Admin\Pemesanan;

use App\Models\GelarTuturKarya\Pemesanan as PemesananModel;
use App\Models\Jenjang;
use App\Models\PenempatanSiswa;
use App\Models\TahunAjar;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Statistik extends Component
{
    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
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
    }

    public function render()
    {
        $summary = [
            'total' => 0,
            'aktif' => 0,
            'dipindahkan' => 0,
            'dibatalkan' => 0,
        ];

        if ($this->selectedJenjang && $this->selectedTahunAjar) {
            $query = $this->bookingsQuery();

            $summary = [
                'total' => (clone $query)->count(),
                'aktif' => (clone $query)->whereRaw('UPPER(status) = ?', ['AKTIF'])->count(),
                'dipindahkan' => (clone $query)
                    ->where(function ($query) {
                        $query->whereHas('gtk_riwayat_pemesanan', function ($history) {
                            $history->whereRaw('UPPER(aksi) = ?', ['PINDAH']);
                        })->orWhereRaw('UPPER(status) = ?', ['DIPINDAHKAN']);
                    })
                    ->count(),
                'dibatalkan' => (clone $query)->whereRaw('UPPER(status) = ?', ['DIBATALKAN'])->count(),
            ];
        }

        return view('livewire.gtk.admin.pemesanan.statistik', [
            'summary' => $summary,
        ]);
    }

    private function bookingsQuery()
    {
        $query = PemesananModel::query()
            ->whereHas('gtk_kegiatan', function ($query) {
                $query->withTrashed()
                    ->where('ms_tahun_ajar_id', $this->selectedTahunAjar);
            });

        $placementStudentIds = PenempatanSiswa::query()
            ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
            ->where('ms_jenjang_id', $this->selectedJenjang)
            ->whereNull('deleted_at')
            ->pluck('ms_siswa_id');

        return $query->where(function ($query) use ($placementStudentIds) {
            $query->whereHas('gtk_jadwal.gtk_sesi.gtk_periode_jenjang', function ($periode) {
                $periode->where('ms_jenjang_id', $this->selectedJenjang);
            })->orWhere(function ($cancelled) use ($placementStudentIds) {
                $cancelled->whereNull('gtk_jadwal_id')
                    ->whereIn('ms_siswa_id', $placementStudentIds);
            });
        });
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
