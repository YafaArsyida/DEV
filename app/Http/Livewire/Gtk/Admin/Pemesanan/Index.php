<?php

namespace App\Http\Livewire\Gtk\Admin\Pemesanan;

use App\Models\GelarTuturKarya\Pemesanan as PemesananModel;
use App\Models\Jenjang;
use App\Models\PenempatanSiswa;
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

    public $search = '';

    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    public $kelas_id = '';

    public $status = '';

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'refreshPemesanan' => '$refresh',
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
        $this->kelas_id = '';
        $this->resetPage();
    }

    public function updating($name): void
    {
        if (in_array($name, ['search', 'kelas_id', 'status'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilter(): void
    {
        $this->search = '';
        $this->kelas_id = '';
        $this->status = '';
        $this->resetPage();
    }

    public function showDetail($id): void
    {
        $this->emitTo('gtk.admin.pemesanan.detail', 'loadPemesanan', $id);
    }

    public function openReschedule($id): void
    {
        $this->emitTo('gtk.admin.pemesanan.reschedule', 'loadPemesanan', $id);
    }

    public function openCancel($id): void
    {
        $this->emitTo('gtk.admin.pemesanan.cancel', 'loadPemesanan', $id);
    }

    public function render()
    {
        $bookings = $this->bookingsQuery();
        $placementMap = $this->placementMap($bookings);

        $allRows = $bookings
            ->map(fn (PemesananModel $booking) => $this->decorateBooking($booking, $placementMap))
            ->filter(function (array $row) {
                if (! $this->selectedJenjang || ! $this->selectedTahunAjar) {
                    return false;
                }

                if ($this->selectedJenjang && $row['jenjang_id'] !== (string) $this->selectedJenjang) {
                    return false;
                }

                if ($this->selectedTahunAjar && $row['tahun_ajar_id'] !== (string) $this->selectedTahunAjar) {
                    return false;
                }

                return true;
            })
            ->values();

        $kelasList = $allRows
            ->filter(fn (array $row) => $row['kelas_id'] !== '')
            ->unique('kelas_id')
            ->map(fn (array $row) => ['id' => $row['kelas_id'], 'nama' => $row['kelas_nama']])
            ->sortBy('nama')
            ->values()
            ->all();

        $search = mb_strtolower(trim($this->search));

        $filtered = $allRows->filter(function (array $row) use ($search) {
            if ($search !== ''
                && ! str_contains(mb_strtolower($row['siswa_nama'].' '.$row['nomor_induk'].' '.$row['id']), $search)) {
                return false;
            }

            if ($this->kelas_id && $row['kelas_id'] !== (string) $this->kelas_id) {
                return false;
            }

            if ($this->status === 'dipindahkan' && ! $row['has_reschedule'] && $row['status_key'] !== 'dipindahkan') {
                return false;
            }

            if ($this->status && $this->status !== 'dipindahkan' && $row['status_key'] !== $this->status) {
                return false;
            }

            return true;
        })->values();

        $perPage = 20;
        $page = max(1, (int) $this->page);

        $rows = new LengthAwarePaginator(
            $filtered->forPage($page, $perPage)->values(),
            $filtered->count(),
            $perPage,
            $page,
            ['path' => Paginator::resolveCurrentPath()]
        );

        return view('livewire.gtk.admin.pemesanan.index', [
            'rows' => $rows,
            'kelasList' => $kelasList,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Query & decoration helpers
    |--------------------------------------------------------------------------
    */

    private function bookingsQuery()
    {
        return PemesananModel::query()
            ->with([
                'ms_siswa' => fn ($query) => $query->withTrashed(),
                'gtk_kegiatan' => fn ($query) => $query->withTrashed(),
                'gtk_jadwal.ms_kelas',
                'gtk_jadwal.gtk_sesi.gtk_periode_jenjang.ms_jenjang',
                'gtk_riwayat_pemesanan',
            ])
            ->orderByDesc('dipesan_pada')
            ->orderByDesc('gtk_pemesanan_id')
            ->get();
    }

    private function placementMap($bookings): array
    {
        $studentIds = $bookings->pluck('ms_siswa_id')->filter()->unique()->values()->all();
        $tahunAjarIds = $bookings
            ->map(fn (PemesananModel $booking) => $booking->gtk_kegiatan?->ms_tahun_ajar_id)
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($studentIds) || empty($tahunAjarIds)) {
            return [];
        }

        return PenempatanSiswa::query()
            ->with(['ms_kelas.ms_jenjang', 'ms_jenjang'])
            ->whereIn('ms_siswa_id', $studentIds)
            ->whereIn('ms_tahun_ajar_id', $tahunAjarIds)
            ->whereNull('deleted_at')
            ->get()
            ->keyBy(fn (PenempatanSiswa $placement) => $placement->ms_siswa_id.'|'.$placement->ms_tahun_ajar_id)
            ->all();
    }

    private function decorateBooking(PemesananModel $booking, array $placementMap): array
    {
        $jadwal = $booking->gtk_jadwal;
        $sesi = $jadwal?->gtk_sesi;
        $periode = $sesi?->gtk_periode_jenjang;
        $siswa = $booking->ms_siswa;

        $tahunAjarId = $booking->gtk_kegiatan?->ms_tahun_ajar_id;
        $placement = $tahunAjarId
            ? ($placementMap[$booking->ms_siswa_id.'|'.$tahunAjarId] ?? null)
            : null;

        $kelas = $jadwal?->ms_kelas ?? $placement?->ms_kelas;
        $jenjang = $periode?->ms_jenjang ?? $placement?->ms_jenjang;

        $tanggal = $sesi?->tanggal;
        $statusKey = $this->normalizeStatusKey($booking->status);
        $statusLabel = $this->statusLabel($statusKey, $booking->status);

        $hasReschedule = $booking->gtk_riwayat_pemesanan
            ->contains(fn ($riwayat) => strtoupper(trim((string) $riwayat->aksi)) === 'PINDAH');

        return [
            'id' => $booking->gtk_pemesanan_id,
            'siswa_nama' => $siswa?->nama_siswa ?? ('Siswa #'.$booking->ms_siswa_id),
            'nomor_induk' => $siswa?->nisn ?: '-',
            'tahun_ajar_id' => (string) ($booking->gtk_kegiatan?->ms_tahun_ajar_id ?? ''),
            'jenjang_id' => (string) ($jenjang?->ms_jenjang_id ?? ''),
            'kelas_id' => (string) ($kelas?->ms_kelas_id ?? ''),
            'kelas_nama' => $kelas?->nama_kelas ?? '-',
            'tanggal_label' => $tanggal?->locale('id')->translatedFormat('d M Y') ?? '-',
            'hari' => $tanggal?->locale('id')->translatedFormat('l') ?? '-',
            'sesi_nama' => $sesi ? 'Sesi '.$sesi->urutan : '-',
            'jam' => $sesi ? substr($sesi->jam_mulai, 0, 5).' - '.substr($sesi->jam_selesai, 0, 5) : '-',
            'waktu_pemesanan_label' => $booking->dipesan_pada?->locale('id')->translatedFormat('d M Y H:i') ?? '-',
            'status' => $statusLabel,
            'status_key' => $statusKey,
            'has_reschedule' => $hasReschedule,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Small helpers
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

    private function normalizeStatusKey($status): string
    {
        $value = strtoupper(trim((string) $status));

        return match ($value) {
            'AKTIF' => 'aktif',
            'DIBATALKAN' => 'dibatalkan',
            'DIPINDAHKAN' => 'dipindahkan',
            '' => 'lainnya',
            default => strtolower($value),
        };
    }

    private function statusLabel(string $key, $rawStatus): string
    {
        return match ($key) {
            'aktif' => 'Aktif',
            'dibatalkan' => 'Dibatalkan',
            'dipindahkan' => 'Dipindahkan',
            default => $rawStatus ? ucfirst(strtolower((string) $rawStatus)) : 'Lainnya',
        };
    }
}
