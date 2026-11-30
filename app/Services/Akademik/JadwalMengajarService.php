<?php

namespace App\Services\Akademik;

use App\Http\Controllers\HelperController;
use App\Models\Jabatan;
use App\Models\JadwalMengajar;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pegawai;
use App\Models\PenugasanGuru;
use App\Models\TahunAjar;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JadwalMengajarService
{
    public function __construct(
        private readonly JadwalMengajarConflictService $conflictService
    ) {}

    public function findOrCreateAssignment(
        int $jenjangId,
        int $tahunAjarId,
        int $kelasId,
        int $mataPelajaranId,
        int $pegawaiId
    ): PenugasanGuru {
        $this->assertEntitiesInContext($jenjangId, $tahunAjarId, $kelasId, $mataPelajaranId, $pegawaiId);

        return DB::transaction(function () use ($tahunAjarId, $kelasId, $mataPelajaranId, $pegawaiId) {
            $query = PenugasanGuru::withTrashed()
                ->where('ms_pegawai_id', $pegawaiId)
                ->where('ms_kelas_id', $kelasId)
                ->where('ms_mata_pelajaran_id', $mataPelajaranId)
                ->where('ms_tahun_ajar_id', $tahunAjarId);

            $assignment = $query->lockForUpdate()->first();

            if ($assignment) {
                return $this->activateAssignment($assignment);
            }

            try {
                return PenugasanGuru::create([
                    'ms_pegawai_id' => $pegawaiId,
                    'ms_kelas_id' => $kelasId,
                    'ms_mata_pelajaran_id' => $mataPelajaranId,
                    'ms_tahun_ajar_id' => $tahunAjarId,
                    'status' => 'AKTIF',
                ]);
            } catch (QueryException $exception) {
                $assignment = $query->first();

                if (! $assignment) {
                    throw $exception;
                }

                return $this->activateAssignment($assignment);
            }
        });
    }

    public function create(array $data): JadwalMengajar
    {
        return $this->createMany(array_merge($data, [
            'hari' => [$data['hari']],
        ]))->first();
    }

    public function createMany(array $data): Collection
    {
        $days = collect($data['hari'] ?? [])
            ->map(fn ($day) => strtoupper(trim((string) $day)))
            ->filter()
            ->unique()
            ->values();

        if ($days->isEmpty()) {
            throw ValidationException::withMessages([
                'hari' => 'Pilih minimal satu hari untuk jadwal.',
            ]);
        }

        return DB::transaction(function () use ($data, $days) {
            $assignment = $this->findOrCreateAssignment(
                (int) $data['jenjang_id'],
                (int) $data['tahun_ajar_id'],
                (int) $data['kelas_id'],
                (int) $data['mata_pelajaran_id'],
                (int) $data['pegawai_id']
            );

            $dates = $this->effectiveDates((int) $data['tahun_ajar_id']);
            $status = $data['status'] ?? 'AKTIF';
            $deskripsi = $data['deskripsi'] ?? null;
            $jamMulai = $this->normalizeTime($data['jam_mulai']);
            $jamSelesai = $this->normalizeTime($data['jam_selesai']);

            $created = collect();

            foreach ($days as $day) {
                $payload = [
                    'hari' => $day,
                    'jam_mulai' => $jamMulai,
                    'jam_selesai' => $jamSelesai,
                    'tanggal_mulai' => $dates['tanggal_mulai'],
                    'tanggal_selesai' => $dates['tanggal_selesai'],
                    'status' => $status,
                    'deskripsi' => $deskripsi,
                ];

                $this->assertNotDuplicate($assignment, $payload);
                $this->assertNoConflict($assignment, $payload);

                $created->push(JadwalMengajar::create([
                    'ms_penugasan_guru_id' => $assignment->getKey(),
                    'hari' => $day,
                    'jam_mulai' => $jamMulai,
                    'jam_selesai' => $jamSelesai,
                    'tanggal_mulai' => $dates['tanggal_mulai'],
                    'tanggal_selesai' => $dates['tanggal_selesai'],
                    'status' => $status,
                    'deskripsi' => $deskripsi,
                ]));
            }

            return $created;
        });
    }

    public function update(JadwalMengajar $jadwal, array $data): JadwalMengajar
    {
        return DB::transaction(function () use ($jadwal, $data) {
            $assignment = $this->findOrCreateAssignment(
                (int) $data['jenjang_id'],
                (int) $data['tahun_ajar_id'],
                (int) $data['kelas_id'],
                (int) $data['mata_pelajaran_id'],
                (int) $data['pegawai_id']
            );

            $dates = $this->effectiveDates((int) $data['tahun_ajar_id']);

            $payload = [
                'hari' => strtoupper(trim((string) $data['hari'])),
                'jam_mulai' => $this->normalizeTime($data['jam_mulai']),
                'jam_selesai' => $this->normalizeTime($data['jam_selesai']),
                'tanggal_mulai' => $data['tanggal_mulai']
                    ?? $jadwal->tanggal_mulai?->format('Y-m-d')
                    ?? $dates['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai']
                    ?? $jadwal->tanggal_selesai?->format('Y-m-d')
                    ?? $dates['tanggal_selesai'],
                'status' => $data['status'] ?? $jadwal->status ?? 'AKTIF',
                'deskripsi' => $data['deskripsi'] ?? $jadwal->deskripsi,
            ];

            $this->assertNotDuplicate($assignment, $payload, (int) $jadwal->getKey());
            $this->assertNoConflict($assignment, $payload, (int) $jadwal->getKey());

            $jadwal->update([
                'ms_penugasan_guru_id' => $assignment->getKey(),
                'hari' => $payload['hari'],
                'jam_mulai' => $payload['jam_mulai'],
                'jam_selesai' => $payload['jam_selesai'],
                'tanggal_mulai' => $payload['tanggal_mulai'],
                'tanggal_selesai' => $payload['tanggal_selesai'],
                'status' => $payload['status'],
                'deskripsi' => $payload['deskripsi'],
            ]);

            return $jadwal->refresh();
        });
    }

    public function delete(JadwalMengajar $jadwal): bool
    {
        return (bool) $jadwal->delete();
    }

    private function activateAssignment(PenugasanGuru $assignment): PenugasanGuru
    {
        if ($assignment->trashed()) {
            $assignment->restore();
        }

        if ($assignment->status !== 'AKTIF') {
            $assignment->update(['status' => 'AKTIF']);
        }

        return $assignment;
    }

    private function assertNotDuplicate(PenugasanGuru $assignment, array $payload, ?int $ignoreId = null): void
    {
        $jamMulai = $this->normalizeTime($payload['jam_mulai']);
        $jamSelesai = $this->normalizeTime($payload['jam_selesai']);
        $tanggalMulai = $this->normalizeDate($payload['tanggal_mulai'] ?? null);
        $tanggalSelesai = $this->normalizeDate($payload['tanggal_selesai'] ?? null);

        $duplicate = JadwalMengajar::query()
            ->where('ms_penugasan_guru_id', $assignment->getKey())
            ->where('hari', strtoupper(trim((string) $payload['hari'])))
            ->where('jam_mulai', $jamMulai)
            ->where('jam_selesai', $jamSelesai)
            ->where('status', 'AKTIF')
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->get()
            ->first(function (JadwalMengajar $candidate) use ($tanggalMulai, $tanggalSelesai) {
                return JadwalMengajarConflictService::dateRangesOverlap(
                    $tanggalMulai,
                    $tanggalSelesai,
                    $candidate->tanggal_mulai?->format('Y-m-d') ?? '0000-01-01',
                    $candidate->tanggal_selesai?->format('Y-m-d') ?? '9999-12-31'
                );
            });

        if (! $duplicate) {
            return;
        }

        $mapel = $assignment->ms_mata_pelajaran?->nama_mapel ?? 'Mata pelajaran';
        $kelas = $assignment->ms_kelas?->nama_kelas ?? 'kelas';
        $jam = substr($jamMulai, 0, 5).'-'.substr($jamSelesai, 0, 5);

        throw ValidationException::withMessages([
            'jadwal' => 'Jadwal '.$mapel.' kelas '.$kelas.' pada hari '
                .$this->dayLabel($payload['hari']).' pukul '.$jam.' sudah ada. '
                .'Ubah jadwal tersebut atau pilih waktu lain.',
        ]);
    }

    private function assertNoConflict(PenugasanGuru $assignment, array $payload, ?int $ignoreId = null): void
    {
        $conflicts = $this->conflictService->detect($assignment, $payload, $ignoreId);

        if (! $conflicts['teacher'] && ! $conflicts['class']) {
            return;
        }

        $type = $conflicts['teacher'] ? 'teacher' : 'class';
        $message = 'Hari '.$this->dayLabel($payload['hari']).': '
            .$this->conflictService->describe($conflicts[$type], $type);

        throw ValidationException::withMessages([
            'jadwal' => $message,
        ]);
    }

    private function assertEntitiesInContext(
        int $jenjangId,
        int $tahunAjarId,
        int $kelasId,
        int $mataPelajaranId,
        int $pegawaiId
    ): void {
        $classExists = Kelas::query()
            ->whereKey($kelasId)
            ->where('ms_jenjang_id', $jenjangId)
            ->where('ms_tahun_ajar_id', $tahunAjarId)
            ->exists();

        if (! $classExists) {
            throw ValidationException::withMessages([
                'kelas' => 'Kelas tidak termasuk dalam jenjang dan tahun ajar yang dipilih.',
            ]);
        }

        $subjectExists = MataPelajaran::query()
            ->whereKey($mataPelajaranId)
            ->where('ms_jenjang_id', $jenjangId)
            ->where('status', 'AKTIF')
            ->exists();

        if (! $subjectExists) {
            throw ValidationException::withMessages([
                'ms_mata_pelajaran_id' => 'Mata pelajaran tidak aktif atau bukan bagian dari jenjang yang dipilih.',
            ]);
        }

        $guruJabatanIds = Jabatan::query()
            ->get()
            ->filter(fn (Jabatan $jabatan) => HelperController::mapRoleDariJabatan($jabatan->ms_jabatan_id) === 'GURU')
            ->modelKeys();

        $teacherExists = Pegawai::query()
            ->whereKey($pegawaiId)
            ->where('ms_jenjang_id', $jenjangId)
            ->where('status', 'Aktif')
            ->where(function ($query) use ($guruJabatanIds) {
                $query->where('jenis_pegawai', 'GURU');

                if ($guruJabatanIds) {
                    $query->orWhereIn('ms_jabatan_id', $guruJabatanIds);
                }
            })
            ->exists();

        if (! $teacherExists) {
            throw ValidationException::withMessages([
                'ms_pegawai_id' => 'Guru tidak aktif atau bukan bagian dari jenjang yang dipilih.',
            ]);
        }
    }

    private function effectiveDates(int $tahunAjarId): array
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

    private function normalizeTime(?string $time): string
    {
        if (! $time) {
            return '00:00:00';
        }

        return strlen($time) === 5 ? $time.':00' : $time;
    }

    private function normalizeDate($date): string
    {
        if ($date instanceof \DateTimeInterface) {
            return $date->format('Y-m-d');
        }

        return (string) $date;
    }

    private function dayLabel(string $day): string
    {
        return match (strtoupper($day)) {
            'SENIN' => 'Senin',
            'SELASA' => 'Selasa',
            'RABU' => 'Rabu',
            'KAMIS' => 'Kamis',
            'JUMAT' => 'Jumat',
            'SABTU' => 'Sabtu',
            'MINGGU' => 'Minggu',
            default => $day,
        };
    }
}
