<?php

namespace App\Http\Livewire\Gtk\Public;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkDemo;
use App\Services\Gtk\GtkDemoStore;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class StudentSearch extends Component
{
    use InteractsWithGtkDemo;

    public $jenjangId = '';

    public $kelasId = '';

    public $search = '';

    public $limit = 6;

    public $step = 'search';

    public $candidateId = null;

    public $verifiedStudentId = null;

    public $verificationNis = '';

    public $verificationError = '';

    public $searchError = '';

    protected const MAX_RESULTS = 24;

    protected const SEARCH_ATTEMPTS = 40;

    public function updatedSearch(): void
    {
        $this->limit = 6;
        $this->step = 'search';
        $this->resetCandidate();
        $this->guardRateLimit();
    }

    public function updatedJenjangId(): void
    {
        $this->kelasId = '';
        $this->limit = 6;
        $this->step = 'search';
        $this->resetCandidate();
        $this->guardRateLimit();
    }

    public function updatedKelasId(): void
    {
        $this->limit = 6;
        $this->step = 'search';
        $this->resetCandidate();
        $this->guardRateLimit();
    }

    public function loadMore(): void
    {
        $this->limit = min(self::MAX_RESULTS, $this->limit + 6);
    }

    public function selectStudent(string $studentId): void
    {
        $store = $this->demo();
        $siswa = $store->siswa($studentId);

        if (! $siswa || ! $this->isEligible($store, $siswa)) {
            $this->searchError = 'Data siswa tidak ditemukan atau tidak memenuhi ketentuan kegiatan.';

            return;
        }

        $this->candidateId = $siswa['id'];
        $this->verifiedStudentId = null;
        $this->verificationNis = '';
        $this->verificationError = '';
        $this->step = 'verify';
        $this->dispatchBrowserEvent('gtk-scroll-to-portal');
    }

    public function backToSearch(): void
    {
        $this->step = 'search';
        $this->resetCandidate();
    }

    public function verify(): void
    {
        $store = $this->demo();
        $siswa = $this->candidateId ? $store->siswa($this->candidateId) : null;

        if (! $siswa) {
            $this->step = 'search';
            $this->resetCandidate();
            $this->searchError = 'Data siswa tidak lagi tersedia. Silakan cari kembali.';

            return;
        }

        $input = preg_replace('/\s+/', '', (string) $this->verificationNis);

        if ($input === '' || $input !== (string) $siswa['nomor_induk']) {
            $this->verificationError = 'NIS tidak cocok. Periksa kembali NIS siswa.';

            return;
        }

        $this->verificationError = '';
        $this->verifiedStudentId = $siswa['id'];
        $this->step = 'confirm';
        $this->dispatchBrowserEvent('gtk-scroll-to-portal');
    }

    public function enterPortal(): void
    {
        $store = $this->demo();
        $siswa = $this->candidateId ? $store->siswa($this->candidateId) : null;

        if (! $siswa || ! $this->verifiedStudentId || $this->verifiedStudentId !== $siswa['id']) {
            $this->step = 'search';
            $this->resetCandidate();
            $this->searchError = 'Verifikasi siswa tidak valid. Silakan ulangi pencarian.';

            return;
        }

        session([GtkDemoStore::STUDENT_SESSION_KEY => $siswa['id']]);

        $this->redirect(route('gtk.portal.dashboard'));
    }

    public function render()
    {
        $store = $this->demo();
        $kegiatan = $store->kegiatanAktif();
        $kegiatanId = $kegiatan['id'] ?? null;

        $eligibleIds = $store->eligibleJenjangIds($kegiatanId);
        $jenjangOptions = array_values(array_filter(
            $store->data['jenjang'],
            static fn (array $item) => empty($eligibleIds) || in_array($item['id'], $eligibleIds, true)
        ));

        $kelasOptions = $this->jenjangId !== ''
            ? $store->classesForJenjang($this->jenjangId, $kegiatanId)
            : [];

        $hasQuery = $this->jenjangId !== '' || $this->kelasId !== '' || mb_strlen(trim($this->search)) >= 2;
        $results = [];
        $total = 0;

        if ($hasQuery && $this->step === 'search' && $this->searchError === '') {
            $rows = $store->searchSiswa($this->search, $this->jenjangId ?: null, $this->kelasId ?: null, $kegiatanId);

            $total = count($rows);
            $results = array_map(
                fn (array $siswa) => $this->decorateStudent($store, $siswa),
                array_slice($rows, 0, $this->limit)
            );
        }

        $candidate = $this->candidateId ? $store->siswa($this->candidateId) : null;

        return view('livewire.gtk.public.student-search', [
            'jenjangOptions' => $jenjangOptions,
            'kelasOptions' => $kelasOptions,
            'results' => $results,
            'total' => $total,
            'hasQuery' => $hasQuery,
            'candidate' => $candidate ? $this->decorateStudent($store, $candidate) : null,
            'activityName' => $kegiatan['nama'] ?? 'Gelar Tutur Karya',
            'tahunAjaran' => $store->data['tahun_ajaran'] ?? '-',
        ]);
    }

    protected function decorateStudent(GtkDemoStore $store, array $siswa): array
    {
        $kelas = $store->kelas($siswa['kelas_id']);
        $jenjang = $store->jenjang($siswa['jenjang_id']);

        return $siswa + [
            'kelas_nama' => $kelas['nama'] ?? $siswa['kelas_id'],
            'jenjang_nama' => $jenjang['nama'] ?? $siswa['jenjang_id'],
            'jenjang_warna' => $jenjang['warna'] ?? 'primary',
            'jenjang_icon' => $jenjang['icon'] ?? 'ri-school-line',
            'sekolah' => $jenjang['sekolah'] ?? '-',
            'nomor_induk_masked' => $this->maskNis((string) $siswa['nomor_induk']),
            'inisial' => mb_strtoupper(mb_substr($siswa['nama'], 0, 1)),
        ];
    }

    protected function maskNis(string $nis): string
    {
        $length = mb_strlen($nis);

        if ($length <= 4) {
            return str_repeat('•', $length);
        }

        return mb_substr($nis, 0, 2).str_repeat('•', max(2, $length - 4)).mb_substr($nis, -2);
    }

    protected function isEligible(GtkDemoStore $store, array $siswa): bool
    {
        $eligibleIds = $store->eligibleJenjangIds($store->kegiatanAktif()['id'] ?? null);

        if (! empty($eligibleIds) && ! in_array($siswa['jenjang_id'], $eligibleIds, true)) {
            return false;
        }

        return true;
    }

    protected function resetCandidate(): void
    {
        $this->candidateId = null;
        $this->verifiedStudentId = null;
        $this->verificationNis = '';
        $this->verificationError = '';
    }

    protected function guardRateLimit(): void
    {
        $key = 'gtk-student-search:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, self::SEARCH_ATTEMPTS)) {
            $this->searchError = 'Terlalu banyak pencarian. Silakan tunggu sebentar sebelum mencari lagi.';

            return;
        }

        $this->searchError = '';
        RateLimiter::hit($key, 60);
    }
}
