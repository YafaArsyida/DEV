<?php

namespace App\Http\Livewire\Gtk\Admin\Sesi;

use App\Models\GelarTuturKarya\Sesi as SesiModel;
use App\Models\Jenjang;
use App\Models\TahunAjar;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Update extends Component
{
    public $selectedTahunAjar = null;

    public $selectedJenjang = null;

    public $kegiatanId = null;

    public $sesiId = null;

    public $periodeId = null;

    public $tanggalMulai = null;

    public $tanggalSelesai = null;

    public $hasJadwal = false;

    public $jadwalCount = 0;

    public $jenjangNama = null;

    public $kegiatanNama = null;

    public $form = [
        'tanggal' => '',
        'jam_mulai' => '07:00',
        'jam_selesai' => '08:00',
        'status' => 'AKTIF',
    ];

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'loadDataSesi' => 'loadData',
    ];

    protected $messages = [
        'form.tanggal.required' => 'Tanggal sesi wajib diisi.',
        'form.tanggal.date' => 'Tanggal sesi tidak valid.',
        'form.jam_mulai.required' => 'Jam mulai wajib diisi.',
        'form.jam_mulai.date_format' => 'Format jam mulai harus HH:MM.',
        'form.jam_selesai.required' => 'Jam selesai wajib diisi.',
        'form.jam_selesai.date_format' => 'Format jam selesai harus HH:MM.',
        'form.status.required' => 'Status wajib dipilih.',
        'form.status.in' => 'Status yang dipilih tidak valid.',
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
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalUpdateSesi']);
    }

    public function loadData($sesiId = null, $kegiatanId = null): void
    {
        $this->resetContext();
        $this->sesiId = $sesiId;
        $this->kegiatanId = $kegiatanId;

        $sesi = $this->findSesi();

        if (! $sesi) {
            $this->notifyNotFound();

            return;
        }

        $periode = $sesi->gtk_periode_jenjang;

        $this->periodeId = $sesi->gtk_periode_jenjang_id;
        $this->kegiatanId = $periode->gtk_kegiatan_id ?? $kegiatanId;
        $this->tanggalMulai = $periode?->tanggal_mulai?->format('Y-m-d');
        $this->tanggalSelesai = $periode?->tanggal_selesai?->format('Y-m-d');
        $this->jenjangNama = $periode?->ms_jenjang?->nama_jenjang;
        $this->kegiatanNama = $periode?->gtk_kegiatan?->nama_kegiatan;
        $this->hasJadwal = $sesi->gtk_jadwal()->exists();
        $this->jadwalCount = $sesi->gtk_jadwal()->count();
        $this->form = [
            'tanggal' => optional($sesi->tanggal)->format('Y-m-d'),
            'jam_mulai' => substr($sesi->jam_mulai, 0, 5),
            'jam_selesai' => substr($sesi->jam_selesai, 0, 5),
            'status' => $sesi->status,
        ];
    }

    protected function rules(): array
    {
        return [
            'form.tanggal' => ['required', 'date', $this->withinPeriodeRangeRule()],
            'form.jam_mulai' => ['required', 'date_format:H:i'],
            'form.jam_selesai' => [
                'required',
                'date_format:H:i',
                function ($attribute, $value, $fail) {
                    if ($this->timeToMinutes($value) <= $this->timeToMinutes($this->form['jam_mulai'])) {
                        $fail('Jam selesai harus lebih besar dari jam mulai.');
                    }
                },
            ],
            'form.status' => ['required', 'in:AKTIF,NONAKTIF'],
        ];
    }

    private function withinPeriodeRangeRule(): callable
    {
        return function ($attribute, $value, $fail) {
            if (empty($value)) {
                return;
            }

            if (! $this->tanggalMulai || ! $this->tanggalSelesai) {
                $fail('Periode jenjang sesi tidak ditemukan.');

                return;
            }

            $tanggal = Carbon::parse($value)->toDateString();

            if ($tanggal < $this->tanggalMulai) {
                $fail('Tanggal tidak boleh sebelum tanggal mulai periode ('
                    .Carbon::parse($this->tanggalMulai)->locale('id')->translatedFormat('d F Y').').');
            }

            if ($tanggal > $this->tanggalSelesai) {
                $fail('Tanggal tidak boleh setelah tanggal selesai periode ('
                    .Carbon::parse($this->tanggalSelesai)->locale('id')->translatedFormat('d F Y').').');
            }
        };
    }

    public function updated($propertyName): void
    {
        if (str_starts_with($propertyName, 'form.')) {
            $this->validateOnly($propertyName);
        }
    }

    public function updateSesi(): void
    {
        $validated = $this->validate();
        $sesi = $this->findSesi();

        if (! $sesi) {
            $this->notifyNotFound();

            return;
        }

        $oldTanggal = optional($sesi->tanggal)->format('Y-m-d');
        $oldMulai = substr($sesi->jam_mulai, 0, 5);
        $oldSelesai = substr($sesi->jam_selesai, 0, 5);
        $newTanggal = $validated['form']['tanggal'];
        $newMulai = $validated['form']['jam_mulai'];
        $newSelesai = $validated['form']['jam_selesai'];
        $timeChanged = $oldTanggal !== $newTanggal
            || $oldMulai !== $newMulai
            || $oldSelesai !== $newSelesai;

        if ($sesi->gtk_jadwal()->exists() && $timeChanged) {
            $this->addError('form.tanggal', 'Tanggal dan jam sesi tidak dapat diubah karena sesi sudah memiliki jadwal.');

            return;
        }

        $duplicate = SesiModel::query()
            ->where('gtk_periode_jenjang_id', $sesi->gtk_periode_jenjang_id)
            ->where('gtk_sesi_id', '!=', $sesi->gtk_sesi_id)
            ->whereDate('tanggal', $newTanggal)
            ->where('jam_mulai', $newMulai.':00')
            ->where('jam_selesai', $newSelesai.':00')
            ->exists();

        if ($duplicate) {
            $this->addError('form.jam_mulai', 'Sesi dengan tanggal dan jam tersebut sudah ada pada periode ini.');

            return;
        }

        $urutan = $sesi->urutan;

        if ($oldTanggal !== $newTanggal) {
            $urutan = (int) SesiModel::query()
                ->where('gtk_periode_jenjang_id', $sesi->gtk_periode_jenjang_id)
                ->where('gtk_sesi_id', '!=', $sesi->gtk_sesi_id)
                ->whereDate('tanggal', $newTanggal)
                ->max('urutan') + 1;
        }

        try {
            DB::transaction(function () use ($sesi, $validated, $urutan) {
                $sesi->fill([
                    'tanggal' => $validated['form']['tanggal'],
                    'jam_mulai' => $validated['form']['jam_mulai'].':00',
                    'jam_selesai' => $validated['form']['jam_selesai'].':00',
                    'urutan' => $urutan,
                    'status' => $validated['form']['status'],
                ]);
                $sesi->save();
            });
        } catch (QueryException $exception) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Sesi gagal diperbarui karena duplikasi atau kesalahan penyimpanan.',
            ]);

            return;
        }

        $this->resetContext();
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalUpdateSesi']);
        $this->dispatchBrowserEvent('alertify-success', ['message' => 'Sesi berhasil diperbarui.']);
        $this->emit('refreshSesis');
    }

    public function render()
    {
        return view('livewire.gtk.admin.sesi.update');
    }

    private function findSesi(): ?SesiModel
    {
        if (! $this->sesiId || ! $this->selectedTahunAjar || ! $this->selectedJenjang) {
            return null;
        }

        return SesiModel::query()
            ->with(['gtk_periode_jenjang.ms_jenjang', 'gtk_periode_jenjang.gtk_kegiatan'])
            ->whereKey($this->sesiId)
            ->whereHas('gtk_periode_jenjang', function ($query) {
                $query->where('ms_jenjang_id', $this->selectedJenjang);
            })
            ->whereHas('gtk_periode_jenjang.gtk_kegiatan', function ($query) {
                $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar);

                if ($this->kegiatanId) {
                    $query->where('gtk_kegiatan_id', $this->kegiatanId);
                }
            })
            ->whereHas('gtk_periode_jenjang.gtk_kegiatan.ms_tahun_ajar', function ($query) {
                $query->where('status', 'Aktif')->whereNull('deleted_at');
            })
            ->first();
    }

    private function timeToMinutes($time): int
    {
        $parts = explode(':', (string) $time);

        return ((int) ($parts[0] ?? 0) * 60) + (int) ($parts[1] ?? 0);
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

    private function resetContext(): void
    {
        $this->resetValidation();
        $this->sesiId = null;
        $this->kegiatanId = null;
        $this->periodeId = null;
        $this->tanggalMulai = null;
        $this->tanggalSelesai = null;
        $this->hasJadwal = false;
        $this->jadwalCount = 0;
        $this->jenjangNama = null;
        $this->kegiatanNama = null;
        $this->form = [
            'tanggal' => '',
            'jam_mulai' => '07:00',
            'jam_selesai' => '08:00',
            'status' => 'AKTIF',
        ];
    }

    private function notifyNotFound(): void
    {
        $this->dispatchBrowserEvent('alertify-error', [
            'message' => 'Sesi tidak ditemukan pada tahun ajar, jenjang, dan kegiatan yang dipilih.',
        ]);
    }
}
