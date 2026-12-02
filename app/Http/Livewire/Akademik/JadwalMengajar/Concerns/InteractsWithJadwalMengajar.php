<?php

namespace App\Http\Livewire\Akademik\JadwalMengajar\Concerns;

use App\Http\Controllers\HelperController;
use App\Models\Jabatan;
use App\Models\JadwalMengajar;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pegawai;
use App\Models\PenugasanGuru;
use App\Models\TahunAjar;
use App\Services\Akademik\JadwalMengajarConflictService;
use App\Services\Akademik\JadwalMengajarService;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

trait InteractsWithJadwalMengajar
{
    protected function allowedJenjangIds(): array
    {
        return auth()->user()->ms_jenjang()
            ->pluck('ms_jenjang.ms_jenjang_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    protected function hasValidContext($jenjangId, $tahunAjarId): bool
    {
        return $jenjangId
            && in_array((int) $jenjangId, $this->allowedJenjangIds(), true)
            && TahunAjar::query()
                ->whereKey($tahunAjarId)
                ->where('status', 'Aktif')
                ->exists();
    }

    protected function assertValidContext($jenjangId, $tahunAjarId): void
    {
        if (! $this->hasValidContext($jenjangId, $tahunAjarId)) {
            throw ValidationException::withMessages([
                'context' => 'Pilih jenjang dan tahun ajar yang valid serta dapat diakses.',
            ]);
        }
    }

    protected function assignmentsForContext($jenjangId, $tahunAjarId)
    {
        return PenugasanGuru::query()
            ->where('ms_tahun_ajar_id', $tahunAjarId)
            ->whereHas('ms_pegawai', fn ($query) => $query->where('ms_jenjang_id', $jenjangId))
            ->whereHas('ms_kelas', function ($query) use ($jenjangId, $tahunAjarId) {
                $query->where('ms_jenjang_id', $jenjangId)
                    ->where('ms_tahun_ajar_id', $tahunAjarId);
            })
            ->where(function ($query) use ($jenjangId) {
                $query->whereNull('ms_mata_pelajaran_id')
                    ->orWhereHas('ms_mata_pelajaran', fn ($related) => $related->where('ms_jenjang_id', $jenjangId));
            });
    }

    protected function jadwalForContext($jenjangId, $tahunAjarId)
    {
        return JadwalMengajar::query()
            ->whereHas('ms_penugasan_guru', function ($query) use ($jenjangId, $tahunAjarId) {
                $query->where('ms_tahun_ajar_id', $tahunAjarId)
                    ->whereHas('ms_pegawai', fn ($related) => $related->where('ms_jenjang_id', $jenjangId))
                    ->whereHas('ms_kelas', function ($related) use ($jenjangId, $tahunAjarId) {
                        $related->where('ms_jenjang_id', $jenjangId)
                            ->where('ms_tahun_ajar_id', $tahunAjarId);
                    })
                    ->whereHas('ms_mata_pelajaran', fn ($related) => $related->where('ms_jenjang_id', $jenjangId));
            });
    }

    protected function jadwalRelations(): array
    {
        return [
            'ms_penugasan_guru.ms_pegawai',
            'ms_penugasan_guru.ms_kelas.ms_jenjang',
            'ms_penugasan_guru.ms_mata_pelajaran',
            'ms_penugasan_guru.ms_tahun_ajar',
        ];
    }

    protected function authorizeManage(): void
    {
        $peran = strtoupper(trim(auth()->user()->peran ?? ''));

        abort_unless(
            in_array($peran, ['SUPERADMIN', 'ADMIN', 'KEUANGAN', 'PETUGAS_SPMB'], true),
            403
        );
    }

    protected function resolveAssignment($jenjangId, $tahunAjarId, $assignmentId, bool $activeOnly = true)
    {
        return $this->assignmentsForContext($jenjangId, $tahunAjarId)
            ->when($activeOnly, fn ($query) => $query->where('status', 'AKTIF'))
            ->with(['ms_pegawai', 'ms_kelas', 'ms_mata_pelajaran', 'ms_tahun_ajar'])
            ->find($assignmentId);
    }

    protected function conflictService(): JadwalMengajarConflictService
    {
        return app(JadwalMengajarConflictService::class);
    }

    protected function jadwalService(): JadwalMengajarService
    {
        return app(JadwalMengajarService::class);
    }

    protected function classOptionsForContext($jenjangId, $tahunAjarId)
    {
        return Kelas::query()
            ->where('ms_jenjang_id', $jenjangId)
            ->where('ms_tahun_ajar_id', $tahunAjarId)
            ->orderBy('urutan')
            ->orderBy('nama_kelas')
            ->get();
    }

    protected function subjectOptionsForContext($jenjangId)
    {
        return MataPelajaran::query()
            ->where('ms_jenjang_id', $jenjangId)
            ->where('status', 'AKTIF')
            ->orderBy('urutan')
            ->orderBy('nama_mapel')
            ->get();
    }

    protected function teacherOptionsForContext($jenjangId)
    {
        $guruJabatanIds = Jabatan::query()
            ->get()
            ->filter(fn (Jabatan $jabatan) => HelperController::mapRoleDariJabatan($jabatan->ms_jabatan_id) === 'GURU')
            ->modelKeys();

        return Pegawai::query()
            ->where('ms_jenjang_id', $jenjangId)
            ->where('status', 'Aktif')
            ->where(function ($query) use ($guruJabatanIds) {
                $query->where('jenis_pegawai', 'GURU');

                if ($guruJabatanIds) {
                    $query->orWhereIn('ms_jabatan_id', $guruJabatanIds);
                }
            })
            ->orderBy('nama_pegawai')
            ->get();
    }

    protected function effectiveDatesForContext($tahunAjarId): array
    {
        $tahunAjar = TahunAjar::find($tahunAjarId);

        $mulai = $tahunAjar?->tanggal_mulai
            ? \Illuminate\Support\Carbon::parse($tahunAjar->tanggal_mulai)->format('Y-m-d')
            : now()->startOfYear()->format('Y-m-d');

        $selesai = $tahunAjar?->tanggal_selesai
            ? \Illuminate\Support\Carbon::parse($tahunAjar->tanggal_selesai)->format('Y-m-d')
            : now()->endOfYear()->format('Y-m-d');

        return [
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
        ];
    }

    protected function defaultSlots(): array
    {
        return [
            ['key' => '07:00:00|07:45:00', 'mulai' => '07:00:00', 'selesai' => '07:45:00'],
            ['key' => '07:45:00|08:30:00', 'mulai' => '07:45:00', 'selesai' => '08:30:00'],
            ['key' => '08:30:00|09:15:00', 'mulai' => '08:30:00', 'selesai' => '09:15:00'],
            ['key' => '09:15:00|10:00:00', 'mulai' => '09:15:00', 'selesai' => '10:00:00'],
            ['key' => '10:15:00|11:00:00', 'mulai' => '10:15:00', 'selesai' => '11:00:00'],
            ['key' => '11:00:00|11:45:00', 'mulai' => '11:00:00', 'selesai' => '11:45:00'],
        ];
    }

    protected function conflictingScheduleIds(Collection $schedules): array
    {
        $items = $schedules
            ->filter(fn ($jadwal) => $jadwal->status === 'AKTIF')
            ->values();

        $conflicts = [];

        for ($i = 0; $i < $items->count(); $i++) {
            for ($j = $i + 1; $j < $items->count(); $j++) {
                $first = $items[$i];
                $second = $items[$j];

                if (strtoupper((string) $first->hari) !== strtoupper((string) $second->hari)) {
                    continue;
                }

                if (! JadwalMengajarConflictService::timeOverlaps(
                    $this->normalizeTime($first->jam_mulai),
                    $this->normalizeTime($first->jam_selesai),
                    $this->normalizeTime($second->jam_mulai),
                    $this->normalizeTime($second->jam_selesai)
                )) {
                    continue;
                }

                if (! JadwalMengajarConflictService::dateRangesOverlap(
                    $first->tanggal_mulai?->format('Y-m-d') ?? '0000-01-01',
                    $first->tanggal_selesai?->format('Y-m-d') ?? '9999-12-31',
                    $second->tanggal_mulai?->format('Y-m-d') ?? '0000-01-01',
                    $second->tanggal_selesai?->format('Y-m-d') ?? '9999-12-31'
                )) {
                    continue;
                }

                $firstAssignment = $first->ms_penugasan_guru;
                $secondAssignment = $second->ms_penugasan_guru;

                if (! $firstAssignment || ! $secondAssignment) {
                    continue;
                }

                $sameTeacher = (int) $firstAssignment->ms_pegawai_id === (int) $secondAssignment->ms_pegawai_id;
                $sameClass = (int) $firstAssignment->ms_kelas_id === (int) $secondAssignment->ms_kelas_id;

                if ($sameTeacher || $sameClass) {
                    $conflicts[$first->getKey()] = true;
                    $conflicts[$second->getKey()] = true;
                }
            }
        }

        return array_keys($conflicts);
    }

    protected function hariOptions(): array
    {
        return [
            'SENIN' => 'Senin',
            'SELASA' => 'Selasa',
            'RABU' => 'Rabu',
            'KAMIS' => 'Kamis',
            'JUMAT' => 'Jumat',
            'SABTU' => 'Sabtu',
            'MINGGU' => 'Minggu',
        ];
    }

    protected function hariLabel(?string $hari): string
    {
        return $this->hariOptions()[strtoupper((string) $hari)] ?? '-';
    }

    protected function formatTime(?string $time): string
    {
        return $time ? substr($time, 0, 5) : '-';
    }

    protected function normalizeTime(?string $time): string
    {
        if (! $time) {
            return '';
        }

        return strlen($time) === 5 ? $time.':00' : $time;
    }

    protected function summarizeSchedules(Collection $schedules): array
    {
        $today = now()->startOfDay();

        $summary = [
            'total' => $schedules->count(),
            'aktif' => 0,
            'belum_berlaku' => 0,
            'berakhir' => 0,
            'guru' => $schedules
                ->map(fn ($jadwal) => $jadwal->ms_penugasan_guru?->ms_pegawai_id)
                ->filter()
                ->unique()
                ->count(),
            'kelas' => $schedules
                ->map(fn ($jadwal) => $jadwal->ms_penugasan_guru?->ms_kelas_id)
                ->filter()
                ->unique()
                ->count(),
        ];

        foreach ($schedules as $jadwal) {
            if ($jadwal->status !== 'AKTIF') {
                continue;
            }

            $mulai = $jadwal->tanggal_mulai?->copy()->startOfDay();
            $selesai = $jadwal->tanggal_selesai?->copy()->endOfDay();

            if ($mulai && $mulai->greaterThan($today)) {
                $summary['belum_berlaku']++;
            } elseif ($selesai && $selesai->lessThan($today)) {
                $summary['berakhir']++;
            } else {
                $summary['aktif']++;
            }
        }

        return $summary;
    }

    protected function matrixData(Collection $schedules, string $selectedHari = ''): array
    {
        $schedules = collect($schedules);

        $days = array_keys($this->hariOptions());

        if ($selectedHari !== '') {
            $days = [$selectedHari];
        } else {
            $days = array_values(array_filter(
                $days,
                fn ($day) => $day !== 'MINGGU' || $schedules->where('hari', 'MINGGU')->isNotEmpty()
            ));
        }

        $slots = $schedules
            ->map(fn ($jadwal) => [
                'key' => $jadwal->jam_mulai.'|'.$jadwal->jam_selesai,
                'mulai' => $jadwal->jam_mulai,
                'selesai' => $jadwal->jam_selesai,
            ])
            ->merge(collect($this->defaultSlots()))
            ->unique('key')
            ->sortBy('mulai')
            ->values();

        $matrix = [];

        foreach ($schedules as $jadwal) {
            $matrix[$jadwal->jam_mulai.'|'.$jadwal->jam_selesai][$jadwal->hari][] = $jadwal;
        }

        return [
            'days' => $days,
            'slots' => $slots,
            'matrix' => $matrix,
        ];
    }
}
