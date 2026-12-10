<?php

namespace App\Http\Livewire\Gtk\Admin\Monitoring;

use App\Models\GelarTuturKarya\Jadwal as JadwalModel;
use App\Models\GelarTuturKarya\Sesi as SesiModel;
use App\Models\Jenjang;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjar;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    public $search = '';

    public $filterSesi = '';

    public $filterKelas = '';

    public $filterStatus = '';

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'refreshMonitoring' => '$refresh',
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
        $jenjangId = $this->activeJenjangId($jenjangId);
        $tahunAjarId = $this->activeTahunAjarId($tahunAjarId);

        if ((string) $this->selectedJenjang === (string) $jenjangId
            && (string) $this->selectedTahunAjar === (string) $tahunAjarId) {
            return;
        }

        $this->selectedJenjang = $jenjangId;
        $this->selectedTahunAjar = $tahunAjarId;
        $this->search = '';
        $this->filterSesi = '';
        $this->filterKelas = '';
        $this->filterStatus = '';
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

    public function cetakLaporanKelas(): void
    {
        if (! $this->selectedJenjang || ! $this->selectedTahunAjar || ! $this->filterKelas) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Pilih kelas terlebih dahulu untuk mencetak laporan jadwal.',
            ]);

            return;
        }

        $tanggal = $this->filterSesi
            ? SesiModel::query()->whereKey($this->filterSesi)->first()?->tanggal?->format('Y-m-d')
            : null;

        $this->redirectRoute('gtk.laporan.jadwal-kelas.pdf', array_filter([
            'jenjang' => $this->selectedJenjang,
            'tahun_ajar' => $this->selectedTahunAjar,
            'kelas' => $this->filterKelas,
            'tanggal' => $tanggal,
            'status' => $this->filterStatus,
        ]));
    }

    public function render()
    {
        $sessions = collect();
        $classes = collect();
        $summary = $this->emptySummary();
        $rows = collect();
        $paginator = null;

        if ($this->selectedJenjang && $this->selectedTahunAjar) {
            $sessions = $this->sessionsQuery();
            $classes = $this->classesQuery();
            $aggregate = $this->jadwalAggregate();

            $summary = $this->buildSummary($sessions, $classes, $aggregate);

            $rows = $this->buildRows($sessions, $classes, $aggregate)
                ->filter(function (array $row) {
                    if ($this->search !== '') {
                        $haystack = mb_strtolower($row['kelas']->nama_kelas ?? '');

                        if (mb_strpos($haystack, mb_strtolower($this->search)) === false) {
                            return false;
                        }
                    }

                    if ($this->filterSesi && (string) $row['sesi']->gtk_sesi_id !== (string) $this->filterSesi) {
                        return false;
                    }

                    if ($this->filterKelas && (string) $row['kelas']->ms_kelas_id !== (string) $this->filterKelas) {
                        return false;
                    }

                    if ($this->filterStatus && $row['status'] !== $this->filterStatus) {
                        return false;
                    }

                    return true;
                })
                ->values();

            $perPage = 20;
            $page = max(1, (int) $this->page);

            $paginator = new LengthAwarePaginator(
                $rows->forPage($page, $perPage)->values(),
                $rows->count(),
                $perPage,
                $page,
                ['path' => Paginator::resolveCurrentPath()]
            );
        }

        return view('livewire.gtk.admin.monitoring.index', [
            'sessions' => $sessions,
            'classes' => $classes,
            'summary' => $summary,
            'rows' => $paginator,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Query helpers
    |--------------------------------------------------------------------------
    */

    private function sessionsQuery()
    {
        return SesiModel::query()
            ->with(['gtk_periode_jenjang.ms_jenjang', 'gtk_periode_jenjang.gtk_kegiatan'])
            ->whereHas('gtk_periode_jenjang', function ($query) {
                $query->where('ms_jenjang_id', $this->selectedJenjang);
            })
            ->whereHas('gtk_periode_jenjang.gtk_kegiatan', function ($query) {
                $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                    ->whereNull('deleted_at');
            })
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->orderBy('urutan')
            ->get();
    }

    private function classesQuery()
    {
        return Kelas::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->where('ms_jenjang_id', $this->selectedJenjang)
            ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
            ->orderBy('urutan')
            ->orderBy('nama_kelas')
            ->get();
    }

    /**
     * Agregat kuota, pemesanan, dan nama siswa per kombinasi sesi + kelas.
     *
     * @return array<string, array{total: int, booked: int, siswa_nama: ?string}>
     */
    private function jadwalAggregate(): array
    {
        $rows = JadwalModel::query()
            ->join('gtk_sesi', 'gtk_sesi.gtk_sesi_id', '=', 'gtk_jadwal.gtk_sesi_id')
            ->join('gtk_periode_jenjang', 'gtk_periode_jenjang.gtk_periode_jenjang_id', '=', 'gtk_sesi.gtk_periode_jenjang_id')
            ->join('gtk_kegiatan', 'gtk_kegiatan.gtk_kegiatan_id', '=', 'gtk_periode_jenjang.gtk_kegiatan_id')
            ->leftJoin('gtk_pemesanan', 'gtk_pemesanan.gtk_jadwal_id', '=', 'gtk_jadwal.gtk_jadwal_id')
            ->where('gtk_periode_jenjang.ms_jenjang_id', $this->selectedJenjang)
            ->where('gtk_kegiatan.ms_tahun_ajar_id', $this->selectedTahunAjar)
            ->whereNull('gtk_kegiatan.deleted_at')
            ->select([
                'gtk_jadwal.gtk_sesi_id',
                'gtk_jadwal.ms_kelas_id',
                'gtk_jadwal.gtk_jadwal_id',
                'gtk_jadwal.nomor_slot',
                'gtk_pemesanan.ms_siswa_id',
            ])
            ->orderBy('gtk_jadwal.nomor_slot')
            ->get();

        $aggregate = [];

        foreach ($rows as $row) {
            $key = $row->gtk_sesi_id.'|'.$row->ms_kelas_id;

            if (! isset($aggregate[$key])) {
                $aggregate[$key] = [
                    'total' => 0,
                    'booked' => 0,
                    'siswa_id' => null,
                ];
            }

            $aggregate[$key]['total']++;

            if ($row->ms_siswa_id) {
                $aggregate[$key]['booked']++;

                if ($aggregate[$key]['siswa_id'] === null) {
                    $aggregate[$key]['siswa_id'] = $row->ms_siswa_id;
                }
            }
        }

        $siswaIds = collect($aggregate)
            ->pluck('siswa_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $siswaNames = empty($siswaIds)
            ? collect()
            : Siswa::query()
                ->whereIn('ms_siswa_id', $siswaIds)
                ->pluck('nama_siswa', 'ms_siswa_id');

        foreach ($aggregate as $key => $item) {
            $aggregate[$key]['siswa_nama'] = $item['siswa_id']
                ? ($siswaNames[$item['siswa_id']] ?? 'Siswa #'.$item['siswa_id'])
                : null;
        }

        return $aggregate;
    }

    /*
    |--------------------------------------------------------------------------
    | Builders
    |--------------------------------------------------------------------------
    */

    private function buildRows($sessions, $classes, array $aggregate)
    {
        $rows = [];

        foreach ($sessions as $sesi) {
            foreach ($classes as $kelas) {
                $key = $sesi->gtk_sesi_id.'|'.$kelas->ms_kelas_id;
                $total = $aggregate[$key]['total'] ?? 0;
                $booked = $aggregate[$key]['booked'] ?? 0;

                $rows[] = [
                    'sesi' => $sesi,
                    'kelas' => $kelas,
                    'total' => $total,
                    'booked' => $booked,
                    'available' => max(0, $total - $booked),
                    'siswa_nama' => $aggregate[$key]['siswa_nama'] ?? null,
                    'status' => $this->resolveStatus($total, $booked),
                ];
            }
        }

        return collect($rows);
    }

    private function buildSummary($sessions, $classes, array $aggregate): array
    {
        $totalKuota = 0;
        $bookedKuota = 0;
        $classesWithKuota = [];

        foreach ($aggregate as $key => $item) {
            $totalKuota += $item['total'];
            $bookedKuota += $item['booked'];

            if ($item['total'] > 0) {
                $kelasId = explode('|', $key, 2)[1] ?? null;

                if ($kelasId !== null) {
                    $classesWithKuota[$kelasId] = true;
                }
            }
        }

        $classIds = $classes->pluck('ms_kelas_id')->map(fn ($id) => (string) $id)->all();
        $classesWithoutJadwal = count(array_filter(
            $classIds,
            static fn ($id) => ! isset($classesWithKuota[$id])
        ));

        return [
            'sessions' => $sessions->count(),
            'classes' => $classes->count(),
            'total_kuota' => $totalKuota,
            'booked_kuota' => $bookedKuota,
            'available_kuota' => max(0, $totalKuota - $bookedKuota),
            'classes_without_jadwal' => $classesWithoutJadwal,
            'percentage' => $totalKuota > 0 ? round(($bookedKuota / $totalKuota) * 100, 1) : 0,
        ];
    }

    private function emptySummary(): array
    {
        return [
            'sessions' => 0,
            'classes' => 0,
            'total_kuota' => 0,
            'booked_kuota' => 0,
            'available_kuota' => 0,
            'classes_without_jadwal' => 0,
            'percentage' => 0,
        ];
    }

    private function resolveStatus(int $total, int $booked): string
    {
        if ($total <= 0) {
            return 'belum_dibuat';
        }

        if ($booked > 0) {
            return 'terisi';
        }

        return 'tersedia';
    }

    /*
    |--------------------------------------------------------------------------
    | Parameter helpers
    |--------------------------------------------------------------------------
    */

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
