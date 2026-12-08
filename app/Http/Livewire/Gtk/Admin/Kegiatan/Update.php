<?php

namespace App\Http\Livewire\Gtk\Admin\Kegiatan;

use App\Models\GelarTuturKarya\Kegiatan as KegiatanModel;
use App\Models\TahunAjar;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Update extends Component
{
    public $selectedTahunAjar = null;

    public $kegiatanId = null;

    public $form = [
        'nama_kegiatan' => '',
        'deskripsi' => '',
        'dibuka_pada' => null,
        'ditutup_pada' => null,
        'status' => 'DRAFT',
    ];

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'loadDataKegiatan' => 'loadData',
    ];

    protected $messages = [
        'selectedTahunAjar.required' => 'Tahun ajar wajib dipilih.',
        'selectedTahunAjar.exists' => 'Tahun ajar yang dipilih tidak tersedia.',
        'form.nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
        'form.ditutup_pada.after' => 'Waktu tutup portal harus setelah waktu buka portal.',
    ];

    public function mount(): void
    {
        $this->selectedTahunAjar = $this->activeTahunAjars()
            ->orderBy('urutan')
            ->value('ms_tahun_ajar_id');
    }

    protected function rules(): array
    {
        $ditutupRules = ['nullable', 'date'];
        if (! empty($this->form['dibuka_pada']) && ! empty($this->form['ditutup_pada'])) {
            $ditutupRules[] = 'after:form.dibuka_pada';
        }

        return [
            'selectedTahunAjar' => [
                'required',
                Rule::exists('ms_tahun_ajar', 'ms_tahun_ajar_id')
                    ->where(fn ($query) => $query->where('status', 'Aktif')->whereNull('deleted_at')),
            ],
            'form.nama_kegiatan' => 'required|string|max:150',
            'form.deskripsi' => 'nullable|string',
            'form.dibuka_pada' => 'nullable|date',
            'form.ditutup_pada' => $ditutupRules,
            'form.status' => 'required|in:DRAFT,AKTIF,SELESAI,NONAKTIF',
        ];
    }

    public function updated($propertyName): void
    {
        if (str_starts_with($propertyName, 'form.')) {
            $this->validateOnly($propertyName);
        }
    }

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        if ((string) $this->selectedTahunAjar !== (string) $tahunAjarId) {
            $this->selectedTahunAjar = $this->activeTahunAjarId($tahunAjarId);
            $this->kegiatanId = null;
            $this->resetForm();
            $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalUpdateKegiatan']);
        }
    }

    public function loadData($id): void
    {
        $kegiatan = $this->findKegiatan($id);
        if (! $kegiatan) {
            $this->notifyNotFound();

            return;
        }

        $this->resetValidation();
        $this->kegiatanId = $kegiatan->gtk_kegiatan_id;
        $this->form = [
            'nama_kegiatan' => $kegiatan->nama_kegiatan,
            'deskripsi' => $kegiatan->deskripsi ?? '',
            'dibuka_pada' => optional($kegiatan->dibuka_pada)->format('Y-m-d\TH:i'),
            'ditutup_pada' => optional($kegiatan->ditutup_pada)->format('Y-m-d\TH:i'),
            'status' => $kegiatan->status,
        ];
    }

    public function updateKegiatan(): void
    {
        $this->normalizeDates();
        $validated = $this->validate();
        $kegiatan = $this->findKegiatan($this->kegiatanId);

        if (! $kegiatan) {
            $this->notifyNotFound();

            return;
        }

        $kegiatan->fill($validated['form']);
        $kegiatan->save();

        $this->kegiatanId = null;
        $this->resetForm();
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalUpdateKegiatan']);
        $this->dispatchBrowserEvent('alertify-success', ['message' => 'Kegiatan berhasil diperbarui.']);
        $this->emit('refreshKegiatans');
    }

    public function render()
    {
        return view('livewire.gtk.admin.kegiatan.update');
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
        if (! $id || ! $this->activeTahunAjarId($this->selectedTahunAjar)) {
            return null;
        }

        return KegiatanModel::query()
            ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
            ->whereKey($id)
            ->first();
    }

    private function normalizeDates(): void
    {
        foreach (['dibuka_pada', 'ditutup_pada'] as $field) {
            if (empty($this->form[$field])) {
                $this->form[$field] = null;
            }
        }
    }

    private function resetForm(): void
    {
        $this->resetValidation();
        $this->form = [
            'nama_kegiatan' => '',
            'deskripsi' => '',
            'dibuka_pada' => null,
            'ditutup_pada' => null,
            'status' => 'DRAFT',
        ];
    }

    private function notifyNotFound(): void
    {
        $this->dispatchBrowserEvent('alertify-error', [
            'message' => 'Kegiatan tidak ditemukan pada tahun ajar yang dipilih.',
        ]);
    }
}
