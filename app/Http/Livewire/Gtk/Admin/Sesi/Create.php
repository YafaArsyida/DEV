<?php

namespace App\Http\Livewire\Gtk\Admin\Sesi;

use App\Models\GelarTuturKarya\PeriodeJenjang as PeriodeJenjangModel;
use App\Models\GelarTuturKarya\Sesi as SesiModel;
use App\Models\Jenjang;
use App\Models\TahunAjar;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Create extends Component
{
    public $selectedTahunAjar = null;

    public $selectedJenjang = null;

    public $kegiatanId = null;

    public $periodeId = null;

    public $mode = 'generate';

    public $generate = [
        'jam_mulai' => '07:00',
        'durasi' => 60,
        'jeda' => 15,
        'jam_terakhir' => '12:00',
    ];

    public $manual = [
        'tanggal' => '',
        'jam_mulai' => '07:00',
        'jam_selesai' => '08:00',
        'status' => 'AKTIF',
    ];

    public $previewSummary = null;

    public $previewPattern = [];

    public $previewDates = [];

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'showCreateSesi' => 'showCreate',
    ];

    protected $messages = [
        'generate.jam_mulai.required' => 'Jam mulai wajib diisi.',
        'generate.jam_mulai.date_format' => 'Format jam mulai harus HH:MM.',
        'generate.durasi.required' => 'Durasi sesi wajib diisi.',
        'generate.durasi.integer' => 'Durasi sesi harus berupa angka.',
        'generate.durasi.min' => 'Durasi sesi minimal 1 menit.',
        'generate.durasi.max' => 'Durasi sesi terlalu besar.',
        'generate.jeda.required' => 'Waktu jeda wajib diisi.',
        'generate.jeda.integer' => 'Waktu jeda harus berupa angka.',
        'generate.jeda.min' => 'Waktu jeda tidak boleh negatif.',
        'generate.jeda.max' => 'Waktu jeda terlalu besar.',
        'generate.jam_terakhir.date_format' => 'Format jam terakhir harus HH:MM.',
        'manual.tanggal.required' => 'Tanggal sesi wajib diisi.',
        'manual.tanggal.date' => 'Tanggal sesi tidak valid.',
        'manual.jam_mulai.required' => 'Jam mulai wajib diisi.',
        'manual.jam_mulai.date_format' => 'Format jam mulai harus HH:MM.',
        'manual.jam_selesai.required' => 'Jam selesai wajib diisi.',
        'manual.jam_selesai.date_format' => 'Format jam selesai harus HH:MM.',
        'manual.status.required' => 'Status wajib dipilih.',
        'manual.status.in' => 'Status yang dipilih tidak valid.',
    ];

    public function mount(): void
    {
        $this->selectedJenjang = $this->availableJenjangs()->orderBy('urutan')->value('ms_jenjang_id');
        $this->selectedTahunAjar = $this->activeTahunAjars()
            ->orderBy('urutan')
            ->value('ms_tahun_ajar_id');
    }

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        $this->selectedJenjang = $this->activeJenjangId($jenjangId);
        $this->selectedTahunAjar = $this->activeTahunAjarId($tahunAjarId);
        $this->resetContext();
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalCreateSesi']);
    }

    public function showCreate($kegiatanId = null): void
    {
        $this->resetContext();
        $this->kegiatanId = $kegiatanId;

        $periode = $this->findPeriode();

        if (! $periode) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Periode jenjang tidak ditemukan pada tahun ajar, jenjang, dan kegiatan yang dipilih.',
            ]);

            return;
        }

        $this->periodeId = $periode->gtk_periode_jenjang_id;
        $this->manual['tanggal'] = $periode->tanggal_mulai
            ? $periode->tanggal_mulai->format('Y-m-d')
            : '';
    }

    public function switchMode($mode): void
    {
        if (! in_array($mode, ['generate', 'manual'], true)) {
            return;
        }

        $this->mode = $mode;
        $this->resetValidation();
        $this->clearPreview();
    }

    protected function rules(): array
    {
        return $this->mode === 'manual'
            ? $this->manualRules()
            : $this->generateRules();
    }

    protected function generateRules(): array
    {
        return [
            'generate.jam_mulai' => ['required', 'date_format:H:i'],
            'generate.durasi' => ['required', 'integer', 'min:1', 'max:720'],
            'generate.jeda' => ['required', 'integer', 'min:0', 'max:720'],
            'generate.jam_terakhir' => [
                'nullable',
                'date_format:H:i',
                function ($attribute, $value, $fail) {
                    if ($value && $this->timeToMinutes($value) <= $this->timeToMinutes($this->generate['jam_mulai'])) {
                        $fail('Jam terakhir harus lebih besar dari jam mulai pertama.');
                    }
                },
            ],
        ];
    }

    protected function manualRules(): array
    {
        return [
            'manual.tanggal' => ['required', 'date', $this->withinPeriodeRangeRule()],
            'manual.jam_mulai' => ['required', 'date_format:H:i'],
            'manual.jam_selesai' => [
                'required',
                'date_format:H:i',
                function ($attribute, $value, $fail) {
                    if ($this->timeToMinutes($value) <= $this->timeToMinutes($this->manual['jam_mulai'])) {
                        $fail('Jam selesai harus lebih besar dari jam mulai.');
                    }
                },
            ],
            'manual.status' => ['required', 'in:AKTIF,NONAKTIF'],
        ];
    }

    private function withinPeriodeRangeRule(): callable
    {
        return function ($attribute, $value, $fail) {
            if (empty($value)) {
                return;
            }

            $periode = $this->findPeriode();

            if (! $periode) {
                $fail('Periode jenjang tidak ditemukan pada tahun ajar, jenjang, dan kegiatan yang dipilih.');

                return;
            }

            $tanggal = Carbon::parse($value)->toDateString();
            $mulai = optional($periode->tanggal_mulai)->toDateString();
            $selesai = optional($periode->tanggal_selesai)->toDateString();

            if ($mulai && $tanggal < $mulai) {
                $fail('Tanggal tidak boleh sebelum tanggal mulai periode ('
                    .$periode->tanggal_mulai->locale('id')->translatedFormat('d F Y').').');
            }

            if ($selesai && $tanggal > $selesai) {
                $fail('Tanggal tidak boleh setelah tanggal selesai periode ('
                    .$periode->tanggal_selesai->locale('id')->translatedFormat('d F Y').').');
            }
        };
    }

    public function updated($propertyName): void
    {
        if (str_starts_with($propertyName, 'generate.')) {
            $this->clearPreview();

            if ($this->mode === 'generate') {
                $this->validateOnly($propertyName, $this->generateRules());
            }
        }

        if (str_starts_with($propertyName, 'manual.')) {
            if ($this->mode === 'manual') {
                $this->validateOnly($propertyName, $this->manualRules());
            }
        }
    }

    public function previewGenerate(): void
    {
        $this->mode = 'generate';
        $this->validate($this->generateRules());

        $periode = $this->findPeriode();

        if (! $periode) {
            $this->notifyPeriodeNotFound();

            return;
        }

        $days = $this->buildSlots($periode);

        if (empty($days)) {
            $this->addError('generate.jam_mulai', 'Pola sesi tidak menghasilkan sesi. Periksa jam mulai, durasi, dan batas jam terakhir.');

            return;
        }

        $planned = collect($days)->flatMap(fn (array $day) => $day['slots']);
        $existing = $this->existingKeys($periode, $days);
        $existingMatching = $planned->filter(
            fn (array $slot) => isset($existing[$this->slotKey($slot)])
        )->count();

        $this->previewSummary = [
            'hari' => count($days),
            'per_hari' => count($days[0]['slots']),
            'total' => $planned->count(),
            'sudah' => $existingMatching,
            'baru' => $planned->count() - $existingMatching,
        ];
        $this->previewPattern = $days[0]['slots'];
        $this->previewDates = collect($days)->pluck('label')->all();
    }

    public function saveGenerate(): void
    {
        $this->mode = 'generate';
        $this->validate($this->generateRules());

        $periode = $this->findPeriode();

        if (! $periode) {
            $this->notifyPeriodeNotFound();

            return;
        }

        $days = $this->buildSlots($periode);

        if (empty($days)) {
            $this->addError('generate.jam_mulai', 'Pola sesi tidak menghasilkan sesi. Periksa jam mulai, durasi, dan batas jam terakhir.');

            return;
        }

        try {
            $inserted = 0;

            DB::transaction(function () use ($periode, $days, &$inserted) {
                $existing = $this->existingKeys($periode, $days);
                $now = now();
                $rows = [];

                foreach ($days as $day) {
                    foreach ($day['slots'] as $slot) {
                        $key = $this->slotKey($slot);

                        if (isset($existing[$key])) {
                            continue;
                        }

                        $rows[] = [
                            'gtk_periode_jenjang_id' => $periode->gtk_periode_jenjang_id,
                            'tanggal' => $slot['tanggal'],
                            'jam_mulai' => $slot['jam_mulai'].':00',
                            'jam_selesai' => $slot['jam_selesai'].':00',
                            'urutan' => $slot['urutan'],
                            'status' => 'AKTIF',
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];

                        $existing[$key] = true;
                    }
                }

                foreach (array_chunk($rows, 500) as $chunk) {
                    SesiModel::insert($chunk);
                }

                $inserted = count($rows);
            });
        } catch (QueryException $exception) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Generate sesi dibatalkan karena terjadi duplikasi atau kesalahan penyimpanan. Silakan coba lagi.',
            ]);

            return;
        }

        $this->resetContext();
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalCreateSesi']);

        if ($inserted === 0) {
            $this->dispatchBrowserEvent('alertify-success', [
                'message' => 'Tidak ada sesi baru. Semua sesi pada pola ini sudah tersedia.',
            ]);
        } else {
            $this->dispatchBrowserEvent('alertify-success', [
                'message' => $inserted.' sesi baru berhasil dibuat.',
            ]);
        }

        $this->emit('refreshSesis');
    }

    public function saveManual(): void
    {
        $this->mode = 'manual';
        $this->validate($this->manualRules());

        $periode = $this->findPeriode();

        if (! $periode) {
            $this->notifyPeriodeNotFound();

            return;
        }

        $tanggal = $this->manual['tanggal'];
        $jamMulai = substr($this->manual['jam_mulai'], 0, 5);
        $jamSelesai = substr($this->manual['jam_selesai'], 0, 5);

        $duplicate = SesiModel::query()
            ->where('gtk_periode_jenjang_id', $periode->gtk_periode_jenjang_id)
            ->whereDate('tanggal', $tanggal)
            ->where('jam_mulai', $jamMulai.':00')
            ->where('jam_selesai', $jamSelesai.':00')
            ->exists();

        if ($duplicate) {
            $this->addError('manual.jam_mulai', 'Sesi dengan tanggal dan jam tersebut sudah ada pada periode ini.');

            return;
        }

        try {
            DB::transaction(function () use ($periode, $tanggal, $jamMulai, $jamSelesai) {
                $urutan = (int) SesiModel::query()
                    ->where('gtk_periode_jenjang_id', $periode->gtk_periode_jenjang_id)
                    ->whereDate('tanggal', $tanggal)
                    ->max('urutan');

                SesiModel::create([
                    'gtk_periode_jenjang_id' => $periode->gtk_periode_jenjang_id,
                    'tanggal' => $tanggal,
                    'jam_mulai' => $jamMulai.':00',
                    'jam_selesai' => $jamSelesai.':00',
                    'urutan' => $urutan + 1,
                    'status' => $this->manual['status'],
                ]);
            });
        } catch (QueryException $exception) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Sesi gagal disimpan karena duplikasi atau kesalahan penyimpanan.',
            ]);

            return;
        }

        $this->resetContext();
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalCreateSesi']);
        $this->dispatchBrowserEvent('alertify-success', ['message' => 'Sesi berhasil ditambahkan.']);
        $this->emit('refreshSesis');
    }

    public function submit(): void
    {
        if ($this->mode === 'manual') {
            $this->saveManual();

            return;
        }

        $this->saveGenerate();
    }

    public function render()
    {
        return view('livewire.gtk.admin.sesi.create', [
            'periode' => $this->findPeriode(),
        ]);
    }

    private function buildSlots(PeriodeJenjangModel $periode): array
    {
        if (! $periode->tanggal_mulai || ! $periode->tanggal_selesai) {
            return [];
        }

        $startDate = $periode->tanggal_mulai->copy()->startOfDay();
        $endDate = $periode->tanggal_selesai->copy()->startOfDay();

        if ($endDate->lt($startDate)) {
            return [];
        }

        $startMinute = $this->timeToMinutes($this->generate['jam_mulai']);
        $duration = max(1, (int) $this->generate['durasi']);
        $gap = max(0, (int) $this->generate['jeda']);
        $limit = $this->generate['jam_terakhir']
            ? $this->timeToMinutes($this->generate['jam_terakhir'])
            : 1439;

        $days = [];
        $cursorDate = $startDate->copy();

        while ($cursorDate->lte($endDate)) {
            $slots = [];
            $minute = $startMinute;
            $urutan = 1;

            while (true) {
                $slotEnd = $minute + $duration;

                if ($slotEnd > $limit || $slotEnd > 1439) {
                    break;
                }

                $slots[] = [
                    'tanggal' => $cursorDate->toDateString(),
                    'jam_mulai' => $this->minutesToTime($minute),
                    'jam_selesai' => $this->minutesToTime($slotEnd),
                    'urutan' => $urutan,
                ];

                $urutan++;
                $minute = $slotEnd + $gap;
            }

            if (! empty($slots)) {
                $days[] = [
                    'tanggal' => $cursorDate->toDateString(),
                    'label' => $cursorDate->locale('id')->translatedFormat('d F Y'),
                    'slots' => $slots,
                ];
            }

            $cursorDate->addDay();
        }

        return $days;
    }

    private function existingKeys(PeriodeJenjangModel $periode, array $days): array
    {
        if (empty($days)) {
            return [];
        }

        $start = $days[0]['tanggal'];
        $end = $days[count($days) - 1]['tanggal'];

        $existing = SesiModel::query()
            ->where('gtk_periode_jenjang_id', $periode->gtk_periode_jenjang_id)
            ->whereBetween('tanggal', [$start, $end])
            ->get();

        $keys = [];

        foreach ($existing as $sesi) {
            $keys[$this->slotKey([
                'tanggal' => optional($sesi->tanggal)->format('Y-m-d'),
                'jam_mulai' => $sesi->jam_mulai,
                'jam_selesai' => $sesi->jam_selesai,
            ])] = true;
        }

        return $keys;
    }

    private function slotKey(array $slot): string
    {
        return $slot['tanggal']
            .'|'.substr($slot['jam_mulai'], 0, 5)
            .'|'.substr($slot['jam_selesai'], 0, 5);
    }

    private function timeToMinutes($time): int
    {
        $parts = explode(':', (string) $time);

        return ((int) ($parts[0] ?? 0) * 60) + (int) ($parts[1] ?? 0);
    }

    private function minutesToTime(int $minutes): string
    {
        return sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
    }

    private function activeTahunAjars()
    {
        return TahunAjar::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at');
    }

    private function activeTahunAjarId($id)
    {
        return $this->activeTahunAjars()
            ->whereKey($id)
            ->value('ms_tahun_ajar_id');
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
        return $this->availableJenjangs()
            ->whereKey($id)
            ->value('ms_jenjang_id');
    }

    private function findPeriode(): ?PeriodeJenjangModel
    {
        if (! $this->selectedTahunAjar || ! $this->selectedJenjang) {
            return null;
        }

        return PeriodeJenjangModel::query()
            ->with(['ms_jenjang', 'gtk_kegiatan'])
            ->when($this->periodeId, function ($query) {
                $query->whereKey($this->periodeId);
            })
            ->where('ms_jenjang_id', $this->selectedJenjang)
            ->whereHas('gtk_kegiatan', function ($query) {
                $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar);

                if ($this->kegiatanId) {
                    $query->where('gtk_kegiatan_id', $this->kegiatanId);
                }
            })
            ->whereHas('gtk_kegiatan.ms_tahun_ajar', function ($query) {
                $query->where('status', 'Aktif')->whereNull('deleted_at');
            })
            ->first();
    }

    private function clearPreview(): void
    {
        $this->previewSummary = null;
        $this->previewPattern = [];
        $this->previewDates = [];
    }

    private function resetContext(): void
    {
        $this->resetValidation();
        $this->mode = 'generate';
        $this->periodeId = null;
        $this->kegiatanId = null;
        $this->generate = [
            'jam_mulai' => '07:00',
            'durasi' => 60,
            'jeda' => 15,
            'jam_terakhir' => '12:00',
        ];
        $this->manual = [
            'tanggal' => '',
            'jam_mulai' => '07:00',
            'jam_selesai' => '08:00',
            'status' => 'AKTIF',
        ];
        $this->clearPreview();
    }

    private function notifyPeriodeNotFound(): void
    {
        $this->dispatchBrowserEvent('alertify-error', [
            'message' => 'Periode jenjang tidak ditemukan pada tahun ajar, jenjang, dan kegiatan yang dipilih.',
        ]);
    }
}
