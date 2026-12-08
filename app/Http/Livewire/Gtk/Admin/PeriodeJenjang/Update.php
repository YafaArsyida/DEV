<?php

namespace App\Http\Livewire\Gtk\Admin\PeriodeJenjang;

use App\Models\GelarTuturKarya\Kegiatan as KegiatanModel;
use App\Models\GelarTuturKarya\PeriodeJenjang as PeriodeJenjangModel;
use App\Models\Jenjang;
use App\Models\TahunAjar;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Update extends Component
{
    public $selectedTahunAjar = null;

    public $kegiatanId = null;

    public $periodeId = null;

    public $jenjangLocked = false;

    public $form = [
        'ms_jenjang_id' => '',
        'tanggal_mulai' => '',
        'tanggal_selesai' => '',
        'status' => 'AKTIF',
    ];

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'loadDataPeriodeJenjang' => 'loadData',
    ];

    protected $messages = [
        'form.ms_jenjang_id.required' => 'Jenjang wajib dipilih.',
        'form.ms_jenjang_id.exists' => 'Jenjang yang dipilih tidak tersedia.',
        'form.ms_jenjang_id.unique' => 'Jenjang ini sudah memiliki periode pada kegiatan terpilih.',
        'form.tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
        'form.tanggal_mulai.date' => 'Tanggal mulai tidak valid.',
        'form.tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
        'form.tanggal_selesai.date' => 'Tanggal selesai tidak valid.',
        'form.tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        'form.status.required' => 'Status wajib dipilih.',
        'form.status.in' => 'Status yang dipilih tidak valid.',
    ];

    public function mount(): void
    {
        $this->selectedTahunAjar = $this->activeTahunAjars()
            ->orderBy('urutan')
            ->value('ms_tahun_ajar_id');
    }

    protected function rules(): array
    {
        return [
            'form.ms_jenjang_id' => [
                'required',
                Rule::exists('ms_jenjang', 'ms_jenjang_id')
                    ->where(fn ($query) => $query->where('status', 'Aktif')->whereNull('deleted_at')),
                Rule::unique('gtk_periode_jenjang', 'ms_jenjang_id')
                    ->where(fn ($query) => $query->where('gtk_kegiatan_id', $this->kegiatanId))
                    ->ignore($this->periodeId, 'gtk_periode_jenjang_id'),
            ],
            'form.tanggal_mulai' => ['required', 'date', $this->withinKegiatanRangeRule()],
            'form.tanggal_selesai' => ['required', 'date', 'after_or_equal:form.tanggal_mulai', $this->withinKegiatanRangeRule()],
            'form.status' => 'required|in:AKTIF,NONAKTIF',
        ];
    }

    private function withinKegiatanRangeRule(): callable
    {
        return function ($attribute, $value, $fail) {
            if (empty($value)) {
                return;
            }

            $kegiatan = $this->findKegiatan($this->kegiatanId);

            if (! $kegiatan) {
                return;
            }

            $tanggal = Carbon::parse($value)->toDateString();

            if ($kegiatan->dibuka_pada && $tanggal < $kegiatan->dibuka_pada->toDateString()) {
                $fail('Tanggal tidak boleh sebelum tanggal dibuka kegiatan ('
                    .$kegiatan->dibuka_pada->locale('id')->translatedFormat('d F Y').').');
            }

            if ($kegiatan->ditutup_pada && $tanggal > $kegiatan->ditutup_pada->toDateString()) {
                $fail('Tanggal tidak boleh setelah tanggal ditutup kegiatan ('
                    .$kegiatan->ditutup_pada->locale('id')->translatedFormat('d F Y').').');
            }
        };
    }

    public function updated($propertyName): void
    {
        if (str_starts_with($propertyName, 'form.')) {
            $this->validateOnly($propertyName);
        }
    }

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        $this->selectedTahunAjar = $this->activeTahunAjarId($tahunAjarId);
        $this->kegiatanId = null;
        $this->periodeId = null;
        $this->jenjangLocked = false;
        $this->resetForm();
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalUpdatePeriodeJenjang']);
    }

    public function loadData($periodeId): void
    {
        $periode = $this->findPeriode($periodeId);

        if (! $periode) {
            $this->notifyNotFound();

            return;
        }

        $this->resetValidation();
        $this->periodeId = $periode->gtk_periode_jenjang_id;
        $this->kegiatanId = $periode->gtk_kegiatan_id;
        $this->selectedTahunAjar = $periode->gtk_kegiatan->ms_tahun_ajar_id;
        $this->jenjangLocked = $periode->gtk_sesi()->exists();
        $this->form = [
            'ms_jenjang_id' => $periode->ms_jenjang_id,
            'tanggal_mulai' => optional($periode->tanggal_mulai)->format('Y-m-d'),
            'tanggal_selesai' => optional($periode->tanggal_selesai)->format('Y-m-d'),
            'status' => $periode->status,
        ];
    }

    public function updatePeriode(): void
    {
        $this->normalizeDates();
        $validated = $this->validate();
        $periode = $this->findPeriode($this->periodeId);

        if (! $periode) {
            $this->notifyNotFound();

            return;
        }

        if ($this->jenjangLocked && (string) $validated['form']['ms_jenjang_id'] !== (string) $periode->ms_jenjang_id) {
            $this->addError('form.ms_jenjang_id', 'Jenjang tidak dapat diubah karena periode sudah memiliki sesi atau jadwal.');

            return;
        }

        DB::transaction(function () use ($periode, $validated) {
            $periode->fill([
                'ms_jenjang_id' => $validated['form']['ms_jenjang_id'],
                'tanggal_mulai' => $validated['form']['tanggal_mulai'],
                'tanggal_selesai' => $validated['form']['tanggal_selesai'],
                'status' => $validated['form']['status'],
            ]);
            $periode->save();
        });

        $this->periodeId = null;
        $this->jenjangLocked = false;
        $this->resetForm();
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalUpdatePeriodeJenjang']);
        $this->dispatchBrowserEvent('alertify-success', ['message' => 'Periode jenjang berhasil diperbarui.']);
        $this->emit('refreshPeriodeJenjangs');
    }

    public function render()
    {
        $kegiatan = $this->findKegiatan($this->kegiatanId);
        $jenjangList = collect();

        if ($kegiatan) {
            $usedByOthers = PeriodeJenjangModel::query()
                ->where('gtk_kegiatan_id', $kegiatan->gtk_kegiatan_id)
                ->when($this->periodeId, fn ($query) => $query->where('gtk_periode_jenjang_id', '!=', $this->periodeId))
                ->pluck('ms_jenjang_id');

            $jenjangList = Jenjang::query()
                ->where('status', 'Aktif')
                ->whereNull('deleted_at')
                ->whereNotIn('ms_jenjang_id', $usedByOthers)
                ->orderBy('urutan')
                ->get();
        }

        return view('livewire.gtk.admin.periode-jenjang.update', [
            'kegiatan' => $kegiatan,
            'jenjangList' => $jenjangList,
        ]);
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

    private function findKegiatan($id): ?KegiatanModel
    {
        if (! $id) {
            return null;
        }

        return KegiatanModel::query()
            ->with('ms_tahun_ajar')
            ->whereKey($id)
            ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
            ->whereHas('ms_tahun_ajar', function ($query) {
                $query->where('status', 'Aktif')->whereNull('deleted_at');
            })
            ->first();
    }

    private function findPeriode($periodeId): ?PeriodeJenjangModel
    {
        if (! $periodeId) {
            return null;
        }

        return PeriodeJenjangModel::query()
            ->with(['ms_jenjang', 'gtk_kegiatan.ms_tahun_ajar'])
            ->whereKey($periodeId)
            ->whereHas('gtk_kegiatan', fn ($query) => $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar))
            ->whereHas('gtk_kegiatan.ms_tahun_ajar', function ($query) {
                $query->where('status', 'Aktif')->whereNull('deleted_at');
            })
            ->first();
    }

    private function normalizeDates(): void
    {
        foreach (['tanggal_mulai', 'tanggal_selesai'] as $field) {
            if (empty($this->form[$field])) {
                $this->form[$field] = null;
            }
        }
    }

    private function resetForm(): void
    {
        $this->resetValidation();
        $this->form = [
            'ms_jenjang_id' => '',
            'tanggal_mulai' => '',
            'tanggal_selesai' => '',
            'status' => 'AKTIF',
        ];
    }

    private function notifyNotFound(): void
    {
        $this->dispatchBrowserEvent('alertify-error', [
            'message' => 'Periode jenjang tidak ditemukan pada tahun ajar yang dipilih.',
        ]);
    }
}
