<?php

namespace App\Http\Livewire\Gtk\Admin\Kegiatan;

use App\Models\GelarTuturKarya\Kegiatan as KegiatanModel;
use App\Models\TahunAjar;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Create extends Component
{
    public $selectedTahunAjar = null;

    public $form = [
        'nama_kegiatan' => '',
        'deskripsi' => '',
        'dibuka_pada' => null,
        'ditutup_pada' => null,
        'status' => 'DRAFT',
    ];

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'showCreateKegiatan' => 'showCreate',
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
            $this->resetForm();
            $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalCreateKegiatan']);
        }
    }

    public function showCreate(): void
    {
        if (! $this->activeTahunAjarId($this->selectedTahunAjar)) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Pilih tahun ajar aktif sebelum menambahkan kegiatan.',
            ]);

            return;
        }

        $this->resetForm();
    }

    public function save(): void
    {
        $this->normalizeDates();
        $validated = $this->validate();

        $attributes = $validated['form'];
        $attributes['ms_tahun_ajar_id'] = $this->activeTahunAjarId($this->selectedTahunAjar);
        KegiatanModel::create($attributes);

        $this->resetForm();
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalCreateKegiatan']);
        $this->dispatchBrowserEvent('alertify-success', ['message' => 'Kegiatan berhasil ditambahkan.']);
        $this->emit('refreshKegiatans');
    }

    public function render()
    {
        return view('livewire.gtk.admin.kegiatan.create');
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
}
