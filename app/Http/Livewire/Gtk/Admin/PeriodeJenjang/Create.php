<?php

namespace App\Http\Livewire\Gtk\Admin\PeriodeJenjang;

use App\Models\GelarTuturKarya\Kegiatan as KegiatanModel;
use App\Models\GelarTuturKarya\PeriodeJenjang as PeriodeJenjangModel;
use App\Models\Jenjang;
use App\Models\TahunAjar;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Create extends Component
{
    public $selectedTahunAjar = null;

    public $form = [
        'gtk_kegiatan_id' => '',
        'ms_jenjang_id' => '',
        'tanggal_mulai' => '',
        'tanggal_selesai' => '',
        'status' => 'AKTIF',
    ];

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'showCreatePeriodeJenjang' => 'showCreate',
    ];

    protected $messages = [
        'form.gtk_kegiatan_id.required' => 'Kegiatan wajib dipilih.',
        'form.gtk_kegiatan_id.exists' => 'Kegiatan yang dipilih tidak tersedia pada tahun ajar ini.',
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
            'form.gtk_kegiatan_id' => [
                'required',
                Rule::exists('gtk_kegiatan', 'gtk_kegiatan_id')
                    ->where(fn ($query) => $query
                        ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                        ->whereNull('deleted_at')),
            ],
            'form.ms_jenjang_id' => [
                'required',
                Rule::exists('ms_jenjang', 'ms_jenjang_id')
                    ->where(fn ($query) => $query->where('status', 'Aktif')->whereNull('deleted_at')),
                Rule::unique('gtk_periode_jenjang', 'ms_jenjang_id')
                    ->where(fn ($query) => $query->where('gtk_kegiatan_id', $this->form['gtk_kegiatan_id'])),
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

            $kegiatan = $this->findKegiatan($this->form['gtk_kegiatan_id']);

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
        if ($propertyName === 'form.gtk_kegiatan_id') {
            $this->form['ms_jenjang_id'] = '';
            $this->resetValidation('form.ms_jenjang_id');
        }

        if (str_starts_with($propertyName, 'form.')) {
            $this->validateOnly($propertyName);
        }
    }

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        $this->selectedTahunAjar = $this->activeTahunAjarId($tahunAjarId);
        $this->resetForm();
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalCreatePeriodeJenjang']);
    }

    public function showCreate($kegiatanId = null): void
    {
        $this->resetForm();

        $kegiatan = $this->findKegiatan($kegiatanId);

        if (! $kegiatan) {
            $kegiatan = $this->availableKegiatans()->orderBy('nama_kegiatan')->first();
        }

        $this->form['gtk_kegiatan_id'] = $kegiatan->gtk_kegiatan_id ?? '';
    }

    public function save(): void
    {
        $this->normalizeDates();
        $validated = $this->validate();

        $kegiatan = $this->findKegiatan($validated['form']['gtk_kegiatan_id']);

        if (! $kegiatan) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Kegiatan tidak ditemukan pada tahun ajar yang dipilih.',
            ]);

            return;
        }

        try {
            DB::transaction(function () use ($validated, $kegiatan) {
                PeriodeJenjangModel::create([
                    'gtk_kegiatan_id' => $kegiatan->gtk_kegiatan_id,
                    'ms_jenjang_id' => $validated['form']['ms_jenjang_id'],
                    'tanggal_mulai' => $validated['form']['tanggal_mulai'],
                    'tanggal_selesai' => $validated['form']['tanggal_selesai'],
                    'status' => $validated['form']['status'],
                ]);
            });
        } catch (QueryException $exception) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Jenjang ini sudah memiliki periode pada kegiatan terpilih.',
            ]);

            return;
        }

        $this->resetForm();
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalCreatePeriodeJenjang']);
        $this->dispatchBrowserEvent('alertify-success', ['message' => 'Periode jenjang berhasil ditambahkan.']);
        $this->emit('refreshPeriodeJenjangs');
    }

    public function render()
    {
        $kegiatanList = $this->availableKegiatans()
            ->orderBy('nama_kegiatan')
            ->get();

        $kegiatan = $this->findKegiatan($this->form['gtk_kegiatan_id']);
        $jenjangList = collect();

        if ($kegiatan) {
            $usedJenjang = PeriodeJenjangModel::query()
                ->where('gtk_kegiatan_id', $kegiatan->gtk_kegiatan_id)
                ->pluck('ms_jenjang_id');

            $jenjangList = Jenjang::query()
                ->where('status', 'Aktif')
                ->whereNull('deleted_at')
                ->whereNotIn('ms_jenjang_id', $usedJenjang)
                ->orderBy('urutan')
                ->get();
        }

        return view('livewire.gtk.admin.periode-jenjang.create', [
            'kegiatanList' => $kegiatanList,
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

    private function availableKegiatans()
    {
        $query = KegiatanModel::query();

        if (! $this->selectedTahunAjar) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar);
    }

    private function findKegiatan($id): ?KegiatanModel
    {
        if (! $id) {
            return null;
        }

        return $this->availableKegiatans()
            ->with('ms_tahun_ajar')
            ->whereKey($id)
            ->whereHas('ms_tahun_ajar', function ($query) {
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
            'gtk_kegiatan_id' => '',
            'ms_jenjang_id' => '',
            'tanggal_mulai' => '',
            'tanggal_selesai' => '',
            'status' => 'AKTIF',
        ];
    }
}
