<?php

namespace App\Http\Livewire\Gtk\Jadwal;

use App\Models\GelarTuturKarya\Jadwal as JadwalModel;
use App\Models\GelarTuturKarya\Kegiatan as KegiatanModel;
use App\Models\GelarTuturKarya\PeriodeJenjang as PeriodeJenjangModel;
use App\Models\GelarTuturKarya\Sesi as SesiModel;
use App\Models\Jenjang;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public const MAX_KUOTA = 1;

    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    public $selectedKegiatan = null;

    public $selectedPeriode = null;

    public $selectedKelas = [];

    public $selectedSesi = [];

    public $filterSesi = '';

    public $filterKelas = '';

    public $filterStatus = '';

    public $search = '';

    public $lastResult = null;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'refreshJadwal' => '$refresh',
    ];

    protected $messages = [
        'selectedKegiatan.required' => 'Kegiatan wajib dipilih.',
        'selectedPeriode.required' => 'Periode jenjang wajib dipilih.',
        'selectedKelas.required' => 'Pilih minimal satu kelas.',
        'selectedKelas.min' => 'Pilih minimal satu kelas.',
        'selectedSesi.required' => 'Pilih minimal satu sesi.',
        'selectedSesi.min' => 'Pilih minimal satu sesi.',
    ];

    public function mount(): void
    {
        $this->selectedJenjang = $this->firstAvailableJenjangId();
        $this->selectedTahunAjar = $this->firstActiveTahunAjarId();
        $this->selectedKegiatan = $this->firstKegiatanId();
        $this->selectedPeriode = $this->firstPeriodeId();
        $this->syncPeriodeContext();
    }

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        $jenjangId = $this->activeJenjangId($jenjangId);
        $tahunAjarId = $this->activeTahunAjarId($tahunAjarId);

        if ((string) $this->selectedJenjang === (string) $jenjangId
            && (string) $this->selectedTahunAjar === (string) $tahunAjarId) {
            return;
        }

        $this->selectedJenjang = $jenjangId;
        $this->selectedTahunAjar = $tahunAjarId;
        $this->selectedKegiatan = $this->firstKegiatanId();
        $this->selectedPeriode = $this->firstPeriodeId();
        $this->lastResult = null;
        $this->syncPeriodeContext();
        $this->resetPage();
    }

    public function updatedSelectedKegiatan(): void
    {
        $this->selectedPeriode = $this->firstPeriodeId();
        $this->lastResult = null;
        $this->syncPeriodeContext();
        $this->resetPage();
    }

    public function updatedFilterSesi(): void
    {
        $this->resetPage();
    }

    public function updatedFilterKelas(): void
    {
        $this->resetPage();
    }

    public function updatedFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function selectAllKelas(): void
    {
        $ids = $this->kelasQuery()->pluck('ms_kelas_id')->all();

        $this->selectedKelas = array_map('intval', $ids);
    }

    public function clearKelas(): void
    {
        $this->selectedKelas = [];
    }

    public function selectAllSesi(): void
    {
        $periode = $this->currentPeriode();

        if (! $periode) {
            return;
        }

        $this->selectedSesi = SesiModel::query()
            ->where('gtk_periode_jenjang_id', $periode->gtk_periode_jenjang_id)
            ->where('status', 'AKTIF')
            ->orderBy('tanggal')
            ->orderBy('urutan')
            ->orderBy('jam_mulai')
            ->pluck('gtk_sesi_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    public function clearSesi(): void
    {
        $this->selectedSesi = [];
    }

    public function generate(): void
    {
        $periode = $this->currentPeriode();

        if (! $periode) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Periode jenjang tidak ditemukan pada tahun ajar dan kegiatan yang dipilih.',
            ]);

            return;
        }

        $this->validate($this->generateRules());

        $kelasIds = $this->validKelasIds($periode);
        $sesiIds = $this->validSesiIds($periode);

        $selectedKelasCount = count(array_unique(array_map('intval', $this->selectedKelas)));
        $selectedSesiCount = count(array_unique(array_map('intval', $this->selectedSesi)));

        if (count($kelasIds) !== $selectedKelasCount) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Sebagian kelas tidak valid untuk jenjang dan tahun ajar ini. Muat ulang halaman lalu coba lagi.',
            ]);

            return;
        }

        if (count($sesiIds) !== $selectedSesiCount) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Sebagian sesi tidak berasal dari periode jenjang yang dipilih. Muat ulang halaman lalu coba lagi.',
            ]);

            return;
        }

        if (empty($kelasIds) || empty($sesiIds)) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Pilih minimal satu kelas dan satu sesi untuk dibuatkan kuota.',
            ]);

            return;
        }

        $now = now();
        $rows = [];

        // Satu kelas hanya memiliki satu guru pendamping GTK per sesi, sehingga
        // kuota per sesi per kelas selalu 1. insertOrIgnore menjaga unique
        // constraint sehingga kuota yang sudah ada tidak diduplikasi.
        foreach ($sesiIds as $sesiId) {
            foreach ($kelasIds as $kelasId) {
                $rows[] = [
                    'gtk_sesi_id' => $sesiId,
                    'ms_kelas_id' => $kelasId,
                    'nomor_slot' => self::MAX_KUOTA,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        $requested = count($rows);
        $created = 0;

        if ($requested > 0) {
            try {
                DB::transaction(function () use ($rows, &$created) {
                    foreach (array_chunk($rows, 500) as $chunk) {
                        $created += DB::table('gtk_jadwal')->insertOrIgnore($chunk);
                    }
                });
            } catch (\Throwable $exception) {
                $this->dispatchBrowserEvent('alertify-error', [
                    'message' => 'Generate jadwal dibatalkan karena terjadi kesalahan penyimpanan. Silakan coba lagi.',
                ]);

                return;
            }
        }

        $skipped = $requested - $created;

        $this->lastResult = [
            'created' => $created,
            'skipped' => $skipped,
            'requested' => $requested,
        ];

        $this->dispatchBrowserEvent('hide-modal', [
            'modalId' => 'ModalConfirmGenerateJadwal',
        ]);

        if ($created > 0) {
            $this->dispatchBrowserEvent('alertify-success', [
                'message' => $created.' kuota baru berhasil dibuat. '.$skipped.' kuota sudah tersedia dan dipertahankan.',
            ]);
        } else {
            $this->dispatchBrowserEvent('alertify-success', [
                'message' => 'Tidak ada kuota baru. '.$skipped.' kuota sudah tersedia sebelumnya.',
            ]);
        }

        $this->resetPage();
    }

    public function render()
    {
        $kegiatanList = collect();
        $periodeOptions = collect();
        $periode = null;
        $kelasOptions = collect();
        $sesiOptions = collect();
        $preview = $this->emptyPreview();
        $slots = null;
        $siswaNames = collect();

        if ($this->selectedJenjang && $this->selectedTahunAjar) {
            $kegiatanList = KegiatanModel::query()
                ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                ->whereNull('deleted_at')
                ->whereHas('gtk_periode_jenjang', function ($query) {
                    $query->where('ms_jenjang_id', $this->selectedJenjang);
                })
                ->orderBy('nama_kegiatan')
                ->get();

            $periodeOptions = PeriodeJenjangModel::query()
                ->with(['ms_jenjang', 'gtk_kegiatan'])
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->whereHas('gtk_kegiatan', function ($query) {
                    $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                        ->whereNull('deleted_at');
                })
                ->when(
                    $this->selectedKegiatan,
                    function ($query) {
                        $query->where('gtk_kegiatan_id', $this->selectedKegiatan);
                    },
                    function ($query) {
                        $query->whereRaw('1 = 0');
                    }
                )
                ->orderBy('gtk_kegiatan_id')
                ->orderBy('ms_jenjang_id')
                ->get();

            $periode = $this->currentPeriode();

            if ($periode) {
                $kelasOptions = $this->kelasQuery($periode)->get();

                $sesiOptions = SesiModel::query()
                    ->where('gtk_periode_jenjang_id', $periode->gtk_periode_jenjang_id)
                    ->orderBy('tanggal')
                    ->orderBy('urutan')
                    ->orderBy('jam_mulai')
                    ->get();

                $validKelasIds = array_values(array_intersect(
                    array_map('intval', $this->selectedKelas),
                    $kelasOptions->pluck('ms_kelas_id')->map(fn ($id) => (int) $id)->all()
                ));

                $validSesiIds = array_values(array_intersect(
                    array_map('intval', $this->selectedSesi),
                    $sesiOptions->pluck('gtk_sesi_id')->map(fn ($id) => (int) $id)->all()
                ));

                $preview = $this->buildPreview($validKelasIds, $validSesiIds);

                $slots = $this->slotsQuery($periode)->paginate(20);

                $siswaIds = $slots->getCollection()
                    ->map(fn ($slot) => optional($slot->gtk_pemesanan)->ms_siswa_id)
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                if (! empty($siswaIds)) {
                    $siswaNames = Siswa::query()
                        ->whereIn('ms_siswa_id', $siswaIds)
                        ->pluck('nama_siswa', 'ms_siswa_id');
                }
            }
        }

        return view('livewire.gtk.jadwal.index', [
            'kegiatanList' => $kegiatanList,
            'periodeOptions' => $periodeOptions,
            'periode' => $periode,
            'kelasOptions' => $kelasOptions,
            'sesiOptions' => $sesiOptions,
            'preview' => $preview,
            'slots' => $slots,
            'siswaNames' => $siswaNames,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Query helpers
    |--------------------------------------------------------------------------
    */

    private function generateRules(): array
    {
        return [
            'selectedKegiatan' => ['required'],
            'selectedPeriode' => ['required'],
            'selectedKelas' => ['required', 'array', 'min:1'],
            'selectedSesi' => ['required', 'array', 'min:1'],
        ];
    }

    private function syncPeriodeContext(): void
    {
        $this->resetValidation();
        $this->selectedKelas = [];
        $this->selectedSesi = [];
        $this->filterSesi = '';
        $this->filterKelas = '';
        $this->filterStatus = '';
        $this->search = '';
        $this->resetPage();

        $periode = $this->currentPeriode();

        if (! $periode) {
            return;
        }

        $kelasIds = $this->kelasQuery($periode)->pluck('ms_kelas_id')->all();

        $this->selectedKelas = array_map('intval', $kelasIds);

        $this->selectedSesi = SesiModel::query()
            ->where('gtk_periode_jenjang_id', $periode->gtk_periode_jenjang_id)
            ->where('status', 'AKTIF')
            ->orderBy('tanggal')
            ->orderBy('urutan')
            ->orderBy('jam_mulai')
            ->pluck('gtk_sesi_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    private function buildPreview(array $kelasIds, array $sesiIds): array
    {
        $preview = $this->emptyPreview();
        $preview['kelas_count'] = count($kelasIds);
        $preview['sesi_count'] = count($sesiIds);

        if (empty($kelasIds) || empty($sesiIds)) {
            return $preview;
        }

        // Setiap kelas memperoleh satu kuota guru pendamping per sesi.
        $requested = count($kelasIds) * count($sesiIds);

        $existing = JadwalModel::query()
            ->whereIn('gtk_sesi_id', $sesiIds)
            ->whereIn('ms_kelas_id', $kelasIds)
            ->get(['gtk_sesi_id', 'ms_kelas_id', 'nomor_slot']);

        $existingWithin = $existing
            ->filter(fn ($slot) => (int) $slot->nomor_slot <= self::MAX_KUOTA)
            ->count();

        $preview['requested'] = $requested;
        $preview['existing'] = $existingWithin;
        $preview['existing_beyond'] = max(0, $existing->count() - $existingWithin);
        $preview['new'] = max(0, $requested - $existingWithin);

        return $preview;
    }

    private function emptyPreview(): array
    {
        return [
            'kelas_count' => 0,
            'sesi_count' => 0,
            'requested' => 0,
            'existing' => 0,
            'existing_beyond' => 0,
            'new' => 0,
        ];
    }

    private function validKelasIds(PeriodeJenjangModel $periode): array
    {
        $selected = array_unique(array_map('intval', $this->selectedKelas));

        if (empty($selected)) {
            return [];
        }

        return $this->kelasQuery($periode)
            ->whereIn('ms_kelas_id', $selected)
            ->pluck('ms_kelas_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    private function validSesiIds(PeriodeJenjangModel $periode): array
    {
        $selected = array_unique(array_map('intval', $this->selectedSesi));

        if (empty($selected)) {
            return [];
        }

        return SesiModel::query()
            ->where('gtk_periode_jenjang_id', $periode->gtk_periode_jenjang_id)
            ->whereIn('gtk_sesi_id', $selected)
            ->orderBy('tanggal')
            ->orderBy('urutan')
            ->orderBy('jam_mulai')
            ->pluck('gtk_sesi_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    private function kelasQuery(?PeriodeJenjangModel $periode = null)
    {
        $periode = $periode ?: $this->currentPeriode();

        $query = Kelas::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->orderBy('urutan')
            ->orderBy('nama_kelas');

        if (! $periode || ! $this->selectedTahunAjar) {
            return $query->whereRaw('1 = 0');
        }

        return $query
            ->where('ms_jenjang_id', $periode->ms_jenjang_id)
            ->where('ms_tahun_ajar_id', $this->selectedTahunAjar);
    }

    private function slotsQuery(PeriodeJenjangModel $periode)
    {
        return JadwalModel::query()
            ->select('gtk_jadwal.*')
            ->with(['ms_kelas', 'gtk_sesi', 'gtk_pemesanan'])
            ->join('gtk_sesi', 'gtk_sesi.gtk_sesi_id', '=', 'gtk_jadwal.gtk_sesi_id')
            ->join('gtk_periode_jenjang', 'gtk_periode_jenjang.gtk_periode_jenjang_id', '=', 'gtk_sesi.gtk_periode_jenjang_id')
            ->join('gtk_kegiatan', 'gtk_kegiatan.gtk_kegiatan_id', '=', 'gtk_periode_jenjang.gtk_kegiatan_id')
            ->join('ms_kelas', 'ms_kelas.ms_kelas_id', '=', 'gtk_jadwal.ms_kelas_id')
            ->where('gtk_periode_jenjang.gtk_periode_jenjang_id', $periode->gtk_periode_jenjang_id)
            ->where('gtk_kegiatan.ms_tahun_ajar_id', $this->selectedTahunAjar)
            ->whereNull('gtk_kegiatan.deleted_at')
            ->when($this->filterSesi, function ($query) {
                $query->where('gtk_jadwal.gtk_sesi_id', $this->filterSesi);
            })
            ->when($this->filterKelas, function ($query) {
                $query->where('gtk_jadwal.ms_kelas_id', $this->filterKelas);
            })
            ->when($this->filterStatus === 'dipesan', function ($query) {
                $query->whereHas('gtk_pemesanan');
            })
            ->when($this->filterStatus === 'tersedia', function ($query) {
                $query->whereDoesntHave('gtk_pemesanan');
            })
            ->when($this->search !== '', function ($query) {
                $term = '%'.$this->search.'%';

                $query->where(function ($subQuery) use ($term) {
                    $subQuery->where('ms_kelas.nama_kelas', 'like', $term)
                        ->orWhere('gtk_sesi.jam_mulai', 'like', $term)
                        ->orWhere('gtk_sesi.jam_selesai', 'like', $term);
                });
            })
            ->orderBy('gtk_sesi.tanggal')
            ->orderBy('gtk_sesi.jam_mulai')
            ->orderBy('ms_kelas.urutan')
            ->orderBy('ms_kelas.nama_kelas')
            ->orderBy('gtk_jadwal.nomor_slot');
    }

    /*
    |--------------------------------------------------------------------------
    | Lookup helpers
    |--------------------------------------------------------------------------
    */

    private function currentPeriode(): ?PeriodeJenjangModel
    {
        if (! $this->selectedJenjang || ! $this->selectedTahunAjar || ! $this->selectedPeriode || ! $this->selectedKegiatan) {
            return null;
        }

        return PeriodeJenjangModel::query()
            ->with(['ms_jenjang', 'gtk_kegiatan'])
            ->whereKey($this->selectedPeriode)
            ->where('ms_jenjang_id', $this->selectedJenjang)
            ->where('gtk_kegiatan_id', $this->selectedKegiatan)
            ->whereHas('gtk_kegiatan', function ($query) {
                $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                    ->whereNull('deleted_at');
            })
            ->first();
    }

    private function firstKegiatanId()
    {
        if (! $this->selectedJenjang || ! $this->selectedTahunAjar) {
            return null;
        }

        return KegiatanModel::query()
            ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
            ->whereNull('deleted_at')
            ->whereHas('gtk_periode_jenjang', function ($query) {
                $query->where('ms_jenjang_id', $this->selectedJenjang);
            })
            ->orderBy('nama_kegiatan')
            ->value('gtk_kegiatan_id');
    }

    private function firstPeriodeId()
    {
        if (! $this->selectedJenjang || ! $this->selectedTahunAjar || ! $this->selectedKegiatan) {
            return null;
        }

        return PeriodeJenjangModel::query()
            ->where('ms_jenjang_id', $this->selectedJenjang)
            ->where('gtk_kegiatan_id', $this->selectedKegiatan)
            ->whereHas('gtk_kegiatan', function ($query) {
                $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                    ->whereNull('deleted_at');
            })
            ->orderBy('gtk_periode_jenjang_id')
            ->value('gtk_periode_jenjang_id');
    }

    private function firstAvailableJenjangId()
    {
        return $this->availableJenjangs()
            ->orderBy('urutan')
            ->value('ms_jenjang_id');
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

    private function firstActiveTahunAjarId()
    {
        return TahunAjar::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->orderBy('urutan')
            ->value('ms_tahun_ajar_id');
    }

    private function activeTahunAjarId($id)
    {
        return TahunAjar::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->whereKey($id)
            ->value('ms_tahun_ajar_id');
    }
}
