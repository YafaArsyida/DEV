<?php

namespace App\Http\Livewire\Gtk\Public;

use App\Services\Gtk\GtkPublicPortalService;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class StudentSearch extends Component
{
    public $jenjangId = '';

    public $kelasId = '';

    public $search = '';

    public $limit = 6;

    public $searchError = '';

    protected const MAX_RESULTS = 24;

    protected const SEARCH_ATTEMPTS = 40;

    public function updatedSearch(): void
    {
        $this->limit = 6;
        $this->guardRateLimit();
    }

    public function updatedJenjangId(): void
    {
        $this->kelasId = '';
        $this->limit = 6;
        $this->guardRateLimit();
    }

    public function updatedKelasId(): void
    {
        $this->limit = 6;
        $this->guardRateLimit();
    }

    public function loadMore(): void
    {
        $this->limit = min(self::MAX_RESULTS, $this->limit + 6);
    }

    public function selectStudent(string $studentId): void
    {
        if (! app(GtkPublicPortalService::class)->studentContext($studentId)) {
            $this->searchError = 'Data siswa tidak ditemukan atau tidak memenuhi ketentuan kegiatan.';

            return;
        }

        session()->regenerate();
        session([GtkPublicPortalService::STUDENT_SESSION_KEY => $studentId]);
        session()->forget('gtk_demo_student');

        $this->redirect(route('gtk.portal.dashboard'));
    }

    public function render()
    {
        $portal = app(GtkPublicPortalService::class);
        $jenjangOptions = $portal->jenjangOptions();
        $kelasOptions = $this->jenjangId !== ''
            ? $portal->kelasOptions($this->jenjangId)
            : [];
        $term = trim((string) $this->search);
        $hasQuery = $this->jenjangId !== ''
            || $this->kelasId !== ''
            || mb_strlen($term) >= 2;
        $results = [];
        $total = 0;

        if ($hasQuery && $this->searchError === '') {
            $search = $portal->searchStudents(
                mb_strlen($term) >= 2 ? $term : '',
                $this->jenjangId ?: null,
                $this->kelasId ?: null,
                $this->limit
            );
            $results = $search['students'];
            $total = $search['total'];
        }

        return view('livewire.gtk.public.student-search', [
            'jenjangOptions' => $jenjangOptions,
            'kelasOptions' => $kelasOptions,
            'results' => $results,
            'total' => $total,
            'hasQuery' => $hasQuery,
        ]);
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
