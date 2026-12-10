<?php

namespace App\Services\Gtk;

use App\Models\GelarTuturKarya\Jadwal;
use App\Models\GelarTuturKarya\Kegiatan;
use App\Models\GelarTuturKarya\Pemesanan;
use App\Models\GelarTuturKarya\PeriodeJenjang;
use App\Models\GelarTuturKarya\RiwayatPemesanan;
use App\Models\Kelas;
use App\Models\PenempatanSiswa;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GtkPublicPortalService
{
    public const STUDENT_SESSION_KEY = 'gtk_student_id';

    public function activeActivity(): ?Kegiatan
    {
        return Kegiatan::query()
            ->with('ms_tahun_ajar')
            ->where('status', 'AKTIF')
            ->whereHas('gtk_periode_jenjang', function ($query) {
                $query->where('status', 'AKTIF')
                    ->whereHas('ms_jenjang', function ($jenjang) {
                        $jenjang->where('status', 'Aktif');
                    });
            })
            ->orderByDesc('gtk_kegiatan_id')
            ->first();
    }

    public function landingData(): array
    {
        $activity = $this->activeActivity();

        if (! $activity) {
            return [
                'kegiatan' => null,
                'jenjang' => [],
                'stats' => ['total_siswa' => 0, 'sudah_memilih' => 0],
                'tahunAjaran' => '-',
            ];
        }

        $periods = $this->activePeriods($activity);
        $eligibleJenjangIds = $periods->pluck('ms_jenjang_id')->all();
        $students = $this->eligibleStudentsQuery($activity, $eligibleJenjangIds);
        $totalStudents = (clone $students)->count();
        $bookedStudents = Pemesanan::query()
            ->where('gtk_kegiatan_id', $activity->gtk_kegiatan_id)
            ->where('status', 'AKTIF')
            ->whereNotNull('gtk_jadwal_id')
            ->whereIn('ms_siswa_id', (clone $students)->select('ms_siswa.ms_siswa_id'))
            ->distinct()
            ->count('ms_siswa_id');

        return [
            'kegiatan' => $this->activityData($activity),
            'jenjang' => $periods
                ->map(fn (PeriodeJenjang $period) => $this->jenjangData($period->ms_jenjang))
                ->filter()
                ->unique('id')
                ->values()
                ->all(),
            'stats' => [
                'total_siswa' => $totalStudents,
                'sudah_memilih' => $bookedStudents,
            ],
            'tahunAjaran' => $activity->ms_tahun_ajar?->nama_tahun_ajar ?? '-',
        ];
    }

    public function studentContext($studentId): ?array
    {
        $activity = $this->activeActivity();

        if (! $activity) {
            return null;
        }

        $periods = $this->activePeriods($activity);
        $placement = $this->placementQuery($activity, $periods->pluck('ms_jenjang_id')->all())
            ->where('ms_siswa_id', $studentId)
            ->with(['ms_siswa', 'ms_kelas.ms_jenjang'])
            ->orderByDesc('ms_penempatan_siswa_id')
            ->first();

        if (! $placement || ! $placement->ms_siswa || ! $placement->ms_kelas) {
            return null;
        }

        $jenjang = $placement->ms_kelas->ms_jenjang;
        $period = $periods->firstWhere('ms_jenjang_id', $placement->ms_jenjang_id);

        if (! $jenjang || ! $period) {
            return null;
        }

        return [
            'siswa' => [
                'id' => (string) $placement->ms_siswa_id,
                'nama' => $placement->ms_siswa->nama_siswa,
                'nomor_induk' => $placement->ms_siswa->nisn ?: '-',
                'kelas_id' => (string) $placement->ms_kelas_id,
                'jenjang_id' => (string) $placement->ms_jenjang_id,
            ],
            'kelas' => $this->kelasData($placement->ms_kelas),
            'jenjang' => $this->jenjangData($jenjang),
            'kegiatan' => $this->activityData($activity),
            'periode' => $this->periodData($period),
            'placement' => $placement,
            'activityModel' => $activity,
        ];
    }

    public function searchStudents(
        string $keyword,
        ?string $jenjangId,
        ?string $kelasId,
        int $limit
    ): array {
        $activity = $this->activeActivity();

        if (! $activity) {
            return ['total' => 0, 'students' => []];
        }

        $periods = $this->activePeriods($activity);
        $eligibleJenjangIds = $periods->pluck('ms_jenjang_id')->all();

        if (! $eligibleJenjangIds) {
            return ['total' => 0, 'students' => []];
        }

        $term = trim($keyword);
        $students = $this->eligibleStudentsQuery($activity, $eligibleJenjangIds)
            ->whereHas('ms_penempatan_siswa', function ($query) use ($activity, $eligibleJenjangIds, $jenjangId, $kelasId) {
                $query->where('ms_tahun_ajar_id', $activity->ms_tahun_ajar_id)
                    ->whereIn('ms_jenjang_id', $eligibleJenjangIds)
                    ->whereHas('ms_kelas', function ($kelas) use ($activity) {
                        $kelas->where('status', 'Aktif')
                            ->where('ms_tahun_ajar_id', $activity->ms_tahun_ajar_id)
                            ->whereColumn('ms_kelas.ms_jenjang_id', 'ms_penempatan_siswa.ms_jenjang_id');
                    });

                if ($jenjangId) {
                    $query->where('ms_jenjang_id', $jenjangId);
                }

                if ($kelasId) {
                    $query->where('ms_kelas_id', $kelasId);
                }
            });

        if ($term !== '') {
            $term = str_replace(['\\', '%', '_'], '', $term);

            if ($term === '') {
                return ['total' => 0, 'students' => []];
            }

            $students->where(function ($query) use ($term) {
                $query->where('nama_siswa', 'like', '%'.$term.'%')
                    ->orWhere('nisn', 'like', '%'.$term.'%');
            });
        }

        $total = (clone $students)->count();
        $rows = $students
            ->with(['ms_penempatan_siswa' => function ($query) use ($activity, $eligibleJenjangIds, $jenjangId, $kelasId) {
                $query->where('ms_tahun_ajar_id', $activity->ms_tahun_ajar_id)
                    ->whereIn('ms_jenjang_id', $eligibleJenjangIds)
                    ->whereHas('ms_kelas', function ($kelas) use ($activity) {
                        $kelas->where('status', 'Aktif')
                            ->where('ms_tahun_ajar_id', $activity->ms_tahun_ajar_id)
                            ->whereColumn('ms_kelas.ms_jenjang_id', 'ms_penempatan_siswa.ms_jenjang_id');
                    })
                    ->with(['ms_kelas.ms_jenjang']);

                if ($jenjangId) {
                    $query->where('ms_jenjang_id', $jenjangId);
                }

                if ($kelasId) {
                    $query->where('ms_kelas_id', $kelasId);
                }

                $query->orderByDesc('ms_penempatan_siswa_id');
            }])
            ->orderBy('nama_siswa')
            ->limit($limit)
            ->get()
            ->map(function (Siswa $student) {
                $placement = $student->ms_penempatan_siswa->first();

                return $placement
                    ? $this->studentData($student, $placement)
                    : null;
            })
            ->filter()
            ->values()
            ->all();

        return ['total' => $total, 'students' => $rows];
    }

    public function jenjangOptions(): array
    {
        $activity = $this->activeActivity();

        if (! $activity) {
            return [];
        }

        return $this->activePeriods($activity)
            ->map(fn (PeriodeJenjang $period) => $this->jenjangData($period->ms_jenjang))
            ->filter()
            ->unique('id')
            ->values()
            ->all();
    }

    public function kelasOptions(string $jenjangId): array
    {
        $context = $this->studentContextForJenjang($jenjangId);

        if (! $context) {
            return [];
        }

        $classes = Kelas::query()
            ->where('ms_jenjang_id', $jenjangId)
            ->where('ms_tahun_ajar_id', $context['activityModel']->ms_tahun_ajar_id)
            ->where('status', 'Aktif')
            ->whereIn('ms_kelas_id', Jadwal::query()
                ->whereHas('gtk_sesi', function ($session) use ($context, $jenjangId) {
                    $session->where('status', 'AKTIF')
                        ->whereHas('gtk_periode_jenjang', function ($period) use ($context, $jenjangId) {
                            $period->where('gtk_kegiatan_id', $context['activityModel']->gtk_kegiatan_id)
                                ->where('ms_jenjang_id', $jenjangId)
                                ->where('status', 'AKTIF');
                        });
                })
                ->select('ms_kelas_id'))
            ->whereHas('ms_penempatan_siswa', function ($query) use ($context) {
                $query->where('ms_tahun_ajar_id', $context['activityModel']->ms_tahun_ajar_id)
                    ->whereIn('ms_jenjang_id', $context['eligibleJenjangIds'])
                    ->whereHas('ms_siswa');
            })
            ->orderBy('urutan')
            ->orderBy('nama_kelas')
            ->get();

        return $classes->map(fn ($kelas) => $this->kelasData($kelas))->all();
    }

    public function bookingForStudent(string $studentId, ?int $activityId = null): ?array
    {
        $activity = $activityId
            ? Kegiatan::query()->whereKey($activityId)->where('status', 'AKTIF')->first()
            : $this->activeActivity();

        if (! $activity) {
            return null;
        }

        $booking = Pemesanan::query()
            ->with(['gtk_jadwal.gtk_sesi.gtk_periode_jenjang', 'gtk_jadwal.ms_kelas'])
            ->where('ms_siswa_id', $studentId)
            ->where('gtk_kegiatan_id', $activity->gtk_kegiatan_id)
            ->where('status', 'AKTIF')
            ->whereNotNull('gtk_jadwal_id')
            ->orderByDesc('gtk_pemesanan_id')
            ->first();

        if (! $booking) {
            return null;
        }

        return $this->bookingData($booking);
    }

    public function slotsForStudent(array $context, ?string $date = null): array
    {
        $placement = $context['placement'];
        $activity = $context['activityModel'];

        $query = Jadwal::query()
            ->with([
                'gtk_sesi.gtk_periode_jenjang',
                'ms_kelas',
                'gtk_pemesanan' => fn ($booking) => $booking->where('status', 'AKTIF'),
            ])
            ->where('ms_kelas_id', $placement->ms_kelas_id)
            ->whereHas('ms_kelas', function ($kelas) use ($activity, $placement) {
                $kelas->where('status', 'Aktif')
                    ->where('ms_tahun_ajar_id', $activity->ms_tahun_ajar_id)
                    ->where('ms_jenjang_id', $placement->ms_jenjang_id);
            })
            ->whereHas('gtk_sesi', function ($sesi) use ($activity, $placement) {
                $sesi->where('status', 'AKTIF')
                    ->whereHas('gtk_periode_jenjang', function ($period) use ($activity, $placement) {
                        $period->where('gtk_kegiatan_id', $activity->gtk_kegiatan_id)
                            ->where('ms_jenjang_id', $placement->ms_jenjang_id)
                            ->where('status', 'AKTIF');
                    });
            });

        if ($date) {
            $query->whereHas('gtk_sesi', fn ($sesi) => $sesi->whereDate('tanggal', $date));
        }

        return $query->get()
            ->sortBy(fn (Jadwal $schedule) => $schedule->gtk_sesi->tanggal->format('Y-m-d').' '.$schedule->gtk_sesi->jam_mulai.' '.$schedule->gtk_sesi->urutan)
            ->map(fn (Jadwal $schedule) => $this->slotData($schedule))
            ->values()
            ->all();
    }

    public function datesForStudent(array $context): array
    {
        return collect($this->slotsForStudent($context))
            ->pluck('tanggal')
            ->unique()
            ->values()
            ->all();
    }

    public function slotForStudent(array $context, $slotId): ?array
    {
        foreach ($this->slotsForStudent($context) as $slot) {
            if ((string) $slot['id'] === (string) $slotId) {
                return $slot;
            }
        }

        return null;
    }

    public function createBooking(string $studentId, $slotId): array
    {
        return DB::transaction(function () use ($studentId, $slotId) {
            $student = Siswa::query()->lockForUpdate()->find($studentId);
            $context = $student ? $this->studentContext($student->getKey()) : null;

            if (! $context) {
                return ['ok' => false, 'message' => 'Data siswa tidak lagi tersedia. Silakan cari kembali.'];
            }

            $activity = $context['activityModel'];
            $slot = $this->lockSlotForActivity(
                $slotId,
                $activity,
                $context['placement']->ms_jenjang_id
            );

            if (! $slot || (int) $slot->ms_kelas_id !== (int) $context['placement']->ms_kelas_id) {
                return ['ok' => false, 'message' => 'Sesi tidak sesuai dengan kelas siswa atau sudah tidak tersedia.'];
            }

            if ($this->activeBookingQuery($studentId, $activity->gtk_kegiatan_id)->exists()) {
                return ['ok' => false, 'message' => 'Siswa sudah memiliki jadwal aktif pada kegiatan ini.'];
            }

            if ($this->slotBooked($slot->gtk_jadwal_id)) {
                return ['ok' => false, 'message' => 'Sesi ini sudah dipesan. Silakan pilih sesi lain.'];
            }

            Pemesanan::query()->create([
                'gtk_kegiatan_id' => $activity->gtk_kegiatan_id,
                'gtk_jadwal_id' => $slot->gtk_jadwal_id,
                'ms_siswa_id' => $studentId,
                'status' => 'AKTIF',
                'dipesan_pada' => now(),
            ]);

            return ['ok' => true, 'message' => 'Jadwal presentasi berhasil dipilih.'];
        });
    }

    public function changeBooking(string $studentId, $newSlotId): array
    {
        return DB::transaction(function () use ($studentId, $newSlotId) {
            $student = Siswa::query()->lockForUpdate()->find($studentId);
            $context = $student ? $this->studentContext($student->getKey()) : null;

            if (! $context) {
                return ['ok' => false, 'message' => 'Data siswa tidak lagi tersedia. Silakan cari kembali.'];
            }

            $activity = $context['activityModel'];
            $booking = $this->activeBookingQuery($studentId, $activity->gtk_kegiatan_id)
                ->lockForUpdate()
                ->first();

            if (! $booking) {
                return ['ok' => false, 'message' => 'Jadwal aktif tidak ditemukan.'];
            }

            $newSlot = $this->lockSlotForActivity(
                $newSlotId,
                $activity,
                $context['placement']->ms_jenjang_id
            );

            if (! $newSlot || (int) $newSlot->ms_kelas_id !== (int) $context['placement']->ms_kelas_id) {
                return ['ok' => false, 'message' => 'Sesi tujuan tidak sesuai dengan kelas siswa atau sudah tidak tersedia.'];
            }

            if ((int) $newSlot->gtk_jadwal_id === (int) $booking->gtk_jadwal_id) {
                return ['ok' => false, 'message' => 'Pilih sesi yang berbeda dari jadwal saat ini.'];
            }

            if ($this->slotBooked($newSlot->gtk_jadwal_id)) {
                return ['ok' => false, 'message' => 'Sesi tujuan sudah dipesan. Jadwal lama tetap berlaku.'];
            }

            $oldSlotId = $booking->gtk_jadwal_id;
            $booking->forceFill([
                'gtk_jadwal_id' => $newSlot->gtk_jadwal_id,
            ])->save();

            RiwayatPemesanan::query()->create([
                'gtk_pemesanan_id' => $booking->gtk_pemesanan_id,
                'gtk_jadwal_lama_id' => $oldSlotId,
                'gtk_jadwal_baru_id' => $newSlot->gtk_jadwal_id,
                'aksi' => 'PINDAH',
                'keterangan' => 'Perubahan jadwal oleh orang tua',
                'created_by' => null,
                'created_at' => now(),
            ]);

            return ['ok' => true, 'message' => 'Jadwal berhasil dipindahkan.'];
        });
    }

    public function activityData(Kegiatan $activity): array
    {
        return [
            'id' => (string) $activity->gtk_kegiatan_id,
            'nama' => $activity->nama_kegiatan,
            'deskripsi' => $activity->deskripsi ?? '',
            'tahun_ajaran' => $activity->ms_tahun_ajar?->nama_tahun_ajar ?? '-',
            'status' => $activity->status,
        ];
    }

    public function periodData(PeriodeJenjang $period): array
    {
        return [
            'id' => (string) $period->gtk_periode_jenjang_id,
            'kegiatan_id' => (string) $period->gtk_kegiatan_id,
            'jenjang_id' => (string) $period->ms_jenjang_id,
            'tanggal_mulai' => optional($period->tanggal_mulai)->toDateString(),
            'tanggal_selesai' => optional($period->tanggal_selesai)->toDateString(),
        ];
    }

    public function slotData(Jadwal $schedule): array
    {
        $session = $schedule->gtk_sesi;
        $period = $session?->gtk_periode_jenjang;
        $class = $schedule->ms_kelas;
        $booking = $schedule->gtk_pemesanan;
        $date = $session?->tanggal;
        $isBooked = $booking !== null;

        return [
            'id' => (string) $schedule->gtk_jadwal_id,
            'kelas_id' => (string) $schedule->ms_kelas_id,
            'kelas_nama' => $class?->nama_kelas ?? '-',
            'tanggal' => $date?->format('Y-m-d') ?? '',
            'tanggal_label' => $date?->locale('id')->translatedFormat('d M Y') ?? '-',
            'hari' => $date?->locale('id')->translatedFormat('l') ?? '-',
            'sesi_id' => (string) $session?->gtk_sesi_id,
            'sesi_nama' => $session ? 'Sesi '.$session->urutan : '-',
            'jam' => $session
                ? self::formatJam($session->jam_mulai).' - '.self::formatJam($session->jam_selesai)
                : '-',
            'kegiatan_id' => (string) $period?->gtk_kegiatan_id,
            'status_key' => $isBooked ? 'terisi' : 'tersedia',
            'status_label' => $isBooked ? 'Terisi' : 'Tersedia',
            'kapasitas' => 1,
            'terisi' => $isBooked ? 1 : 0,
            'sisa' => $isBooked ? 0 : 1,
        ];
    }

    public function bookingData(Pemesanan $booking): array
    {
        $schedule = $booking->gtk_jadwal;
        $slot = $schedule ? $this->slotData($schedule) : null;

        return [
            'id' => (string) $booking->gtk_pemesanan_id,
            'siswa_id' => (string) $booking->ms_siswa_id,
            'kegiatan_id' => (string) $booking->gtk_kegiatan_id,
            'slot_id' => $schedule ? (string) $schedule->gtk_jadwal_id : null,
            'status' => $booking->status,
            'waktu_pemesanan' => optional($booking->dipesan_pada)->toDateTimeString(),
            'tanggal' => $slot['tanggal'] ?? '',
            'hari' => $slot['hari'] ?? '-',
            'sesi_nama' => $slot['sesi_nama'] ?? '-',
            'jam' => $slot['jam'] ?? '-',
            'slot_ada' => $slot !== null,
            'slot' => $slot,
        ];
    }

    public static function formatTanggal(string $date, bool $includeDay = true): string
    {
        $format = $includeDay ? 'l, d F Y' : 'd F Y';

        return Carbon::parse($date)->locale('id')->translatedFormat($format);
    }

    public static function hari(string $date): string
    {
        return Carbon::parse($date)->locale('id')->translatedFormat('l');
    }

    public static function formatJam(?string $time): string
    {
        return $time ? substr($time, 0, 5) : '-';
    }

    private function activePeriods(Kegiatan $activity): Collection
    {
        return PeriodeJenjang::query()
            ->with('ms_jenjang')
            ->where('gtk_kegiatan_id', $activity->gtk_kegiatan_id)
            ->where('status', 'AKTIF')
            ->whereHas('ms_jenjang', function ($query) {
                $query->where('status', 'Aktif');
            })
            ->orderBy('gtk_periode_jenjang_id')
            ->get();
    }

    private function eligibleStudentsQuery(Kegiatan $activity, array $jenjangIds): Builder
    {
        return Siswa::query()
            ->whereHas('ms_penempatan_siswa', function ($query) use ($activity, $jenjangIds) {
                $query->where('ms_tahun_ajar_id', $activity->ms_tahun_ajar_id)
                    ->whereIn('ms_jenjang_id', $jenjangIds)
                    ->whereHas('ms_kelas', function ($kelas) use ($activity) {
                        $kelas->where('status', 'Aktif')
                            ->where('ms_tahun_ajar_id', $activity->ms_tahun_ajar_id)
                            ->whereColumn('ms_kelas.ms_jenjang_id', 'ms_penempatan_siswa.ms_jenjang_id');
                    });
            });
    }

    private function placementQuery(Kegiatan $activity, array $jenjangIds): Builder
    {
        return PenempatanSiswa::query()
            ->where('ms_tahun_ajar_id', $activity->ms_tahun_ajar_id)
            ->whereIn('ms_jenjang_id', $jenjangIds)
            ->whereHas('ms_siswa')
            ->whereHas('ms_kelas', function ($query) use ($activity) {
                $query->where('status', 'Aktif')
                    ->where('ms_tahun_ajar_id', $activity->ms_tahun_ajar_id)
                    ->whereColumn('ms_kelas.ms_jenjang_id', 'ms_penempatan_siswa.ms_jenjang_id');
            });
    }

    private function studentContextForJenjang(string $jenjangId): ?array
    {
        $activity = $this->activeActivity();

        if (! $activity) {
            return null;
        }

        $periods = $this->activePeriods($activity);
        $eligibleJenjangIds = $periods->pluck('ms_jenjang_id')->all();

        if (! in_array($jenjangId, array_map('strval', $eligibleJenjangIds), true)) {
            return null;
        }

        return [
            'activityModel' => $activity,
            'eligibleJenjangIds' => $eligibleJenjangIds,
        ];
    }

    private function studentData(Siswa $student, PenempatanSiswa $placement): array
    {
        $class = $placement->ms_kelas;
        $jenjang = $class?->ms_jenjang;
        $nisn = (string) ($student->nisn ?? '');

        return [
            'id' => (string) $student->ms_siswa_id,
            'nama' => $student->nama_siswa,
            'nomor_induk_masked' => self::maskIdentity($nisn),
            'kelas_id' => (string) $placement->ms_kelas_id,
            'kelas_nama' => $class?->nama_kelas ?? '-',
            'jenjang_id' => (string) $placement->ms_jenjang_id,
            'jenjang_nama' => $jenjang?->nama_jenjang ?? '-',
            'jenjang_warna' => self::jenjangColor($jenjang?->nama_jenjang),
            'jenjang_icon' => self::jenjangIcon($jenjang?->nama_jenjang),
            'sekolah' => $jenjang?->nama_jenjang ?? config('app.name'),
            'inisial' => mb_strtoupper(mb_substr($student->nama_siswa, 0, 1)),
        ];
    }

    private function kelasData($kelas): array
    {
        return [
            'id' => (string) $kelas->ms_kelas_id,
            'nama' => $kelas->nama_kelas,
            'jenjang_id' => (string) $kelas->ms_jenjang_id,
        ];
    }

    private function jenjangData($jenjang): ?array
    {
        if (! $jenjang) {
            return null;
        }

        return [
            'id' => (string) $jenjang->ms_jenjang_id,
            'nama' => $jenjang->nama_jenjang,
            'sekolah' => $jenjang->nama_jenjang,
            'warna' => self::jenjangColor($jenjang->nama_jenjang),
            'icon' => self::jenjangIcon($jenjang->nama_jenjang),
        ];
    }

    private function activeBookingQuery(string $studentId, $activityId): Builder
    {
        return Pemesanan::query()
            ->where('ms_siswa_id', $studentId)
            ->where('gtk_kegiatan_id', $activityId)
            ->where('status', 'AKTIF')
            ->whereNotNull('gtk_jadwal_id');
    }

    private function lockSlotForActivity($slotId, Kegiatan $activity, $jenjangId): ?Jadwal
    {
        return Jadwal::query()
            ->whereKey($slotId)
            ->whereHas('ms_kelas', function ($kelas) use ($activity, $jenjangId) {
                $kelas->where('status', 'Aktif')
                    ->where('ms_tahun_ajar_id', $activity->ms_tahun_ajar_id)
                    ->where('ms_jenjang_id', $jenjangId);
            })
            ->whereHas('gtk_sesi', function ($session) use ($activity, $jenjangId) {
                $session->where('status', 'AKTIF')
                    ->whereHas('gtk_periode_jenjang', function ($period) use ($activity, $jenjangId) {
                        $period->where('gtk_kegiatan_id', $activity->gtk_kegiatan_id)
                            ->where('ms_jenjang_id', $jenjangId)
                            ->where('status', 'AKTIF');
                    });
            })
            ->lockForUpdate()
            ->first();
    }

    private function slotBooked($slotId): bool
    {
        return Pemesanan::query()
            ->where('gtk_jadwal_id', $slotId)
            ->where('status', 'AKTIF')
            ->lockForUpdate()
            ->first() !== null;
    }

    private function jenjangColor(?string $name): string
    {
        $name = mb_strtoupper((string) $name);

        if (str_contains($name, 'TK')) {
            return 'success';
        }

        if (str_contains($name, 'KB') || str_contains($name, 'KELOMPOK')) {
            return 'warning';
        }

        return 'primary';
    }

    private function jenjangIcon(?string $name): string
    {
        $name = mb_strtoupper((string) $name);

        if (str_contains($name, 'TK')) {
            return 'ri-parent-line';
        }

        if (str_contains($name, 'KB') || str_contains($name, 'KELOMPOK')) {
            return 'ri-seedling-line';
        }

        return 'ri-school-line';
    }

    private static function maskIdentity(string $value): string
    {
        $length = mb_strlen($value);

        if ($length <= 4) {
            return str_repeat('•', $length);
        }

        return mb_substr($value, 0, 2).str_repeat('•', max(2, $length - 4)).mb_substr($value, -2);
    }
}
