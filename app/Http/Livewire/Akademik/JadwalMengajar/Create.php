<?php

namespace App\Http\Livewire\Akademik\JadwalMengajar;

use App\Http\Livewire\Akademik\JadwalMengajar\Concerns\InteractsWithJadwalMengajar;
use App\Models\TahunAjar;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Create extends Component
{
    use InteractsWithJadwalMengajar;

    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    public $selectedKelas = null;

    public $ms_mata_pelajaran_id = '';

    public $ms_pegawai_id = '';

    public $hari = ['SENIN'];

    public $jam_mulai = '';

    public $jam_selesai = '';

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'showCreateJadwal' => 'showCreateJadwal',
    ];

    protected $messages = [
        'selectedKelas.required' => 'Pilih kelas terlebih dahulu.',
        'ms_mata_pelajaran_id.required' => 'Pilih mata pelajaran.',
        'ms_mata_pelajaran_id.exists' => 'Mata pelajaran tidak ditemukan.',
        'ms_pegawai_id.required' => 'Pilih guru pengampu.',
        'ms_pegawai_id.exists' => 'Guru tidak ditemukan.',
        'hari.required' => 'Pilih minimal satu hari.',
        'hari.array' => 'Pilihan hari tidak valid.',
        'hari.min' => 'Pilih minimal satu hari.',
        'hari.*.in' => 'Hari tidak valid.',
        'jam_mulai.required' => 'Jam mulai wajib diisi.',
        'jam_mulai.date_format' => 'Format jam mulai tidak valid.',
        'jam_selesai.required' => 'Jam selesai wajib diisi.',
        'jam_selesai.date_format' => 'Format jam selesai tidak valid.',
        'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
    ];

    public function updateParameters($jenjangId = null, $tahunAjarId = null)
    {
        $this->selectedJenjang = $jenjangId;
        $this->selectedTahunAjar = $tahunAjarId;
    }

    public function showCreateJadwal(
        $jenjangId = null,
        $tahunAjarId = null,
        $kelasId = null,
        $hari = null,
        $jamMulai = null,
        $jamSelesai = null
    ) {
        $this->resetValidation();

        if ($jenjangId !== null || $tahunAjarId !== null) {
            $this->selectedJenjang = $jenjangId;
            $this->selectedTahunAjar = $tahunAjarId;
        }

        if ($kelasId !== null) {
            $this->selectedKelas = $kelasId;
        }

        $this->resetForm();

        if ($hari && array_key_exists($hari, $this->hariOptions())) {
            $this->hari = [$hari];
        }

        if ($jamMulai) {
            $this->jam_mulai = substr((string) $jamMulai, 0, 5);
        }

        if ($jamSelesai) {
            $this->jam_selesai = substr((string) $jamSelesai, 0, 5);
        }
    }

    protected function rules(): array
    {
        return [
            'selectedKelas' => [
                'required',
                'integer',
                Rule::exists('ms_kelas', 'ms_kelas_id')->whereNull('deleted_at'),
            ],
            'ms_mata_pelajaran_id' => [
                'required',
                'integer',
                Rule::exists('ms_mata_pelajaran', 'ms_mata_pelajaran_id')->whereNull('deleted_at'),
            ],
            'ms_pegawai_id' => [
                'required',
                'integer',
                Rule::exists('ms_pegawai', 'ms_pegawai_id')->whereNull('deleted_at'),
            ],
            'hari' => ['required', 'array', 'min:1'],
            'hari.*' => [Rule::in(array_keys($this->hariOptions()))],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ];
    }

    public function save()
    {
        $this->authorizeManage();
        $validated = $this->validate();
        $this->assertValidContext($this->selectedJenjang, $this->selectedTahunAjar);

        try {
            $created = $this->jadwalService()->createMany([
                'jenjang_id' => (int) $this->selectedJenjang,
                'tahun_ajar_id' => (int) $this->selectedTahunAjar,
                'kelas_id' => (int) $validated['selectedKelas'],
                'mata_pelajaran_id' => (int) $validated['ms_mata_pelajaran_id'],
                'pegawai_id' => (int) $validated['ms_pegawai_id'],
                'hari' => $validated['hari'],
                'jam_mulai' => $validated['jam_mulai'],
                'jam_selesai' => $validated['jam_selesai'],
            ]);
        } catch (ValidationException $exception) {
            $this->handleValidationException($exception);

            return;
        } catch (\Throwable $exception) {
            report($exception);

            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Jadwal gagal disimpan. Silakan coba kembali.',
            ]);

            return;
        }

        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalAddJadwal']);
        $this->dispatchBrowserEvent('alertify-success', [
            'message' => $created->count().' jadwal mengajar berhasil ditambahkan.',
        ]);
        $this->emit('refreshJadwalMengajar');
        $this->resetForm();
    }

    public function render()
    {
        $contextIsValid = $this->hasValidContext(
            $this->selectedJenjang,
            $this->selectedTahunAjar
        );

        $classes = $contextIsValid
            ? $this->classOptionsForContext($this->selectedJenjang, $this->selectedTahunAjar)
            : collect();

        $subjects = $contextIsValid
            ? $this->subjectOptionsForContext($this->selectedJenjang)
            : collect();

        $teachers = $contextIsValid
            ? $this->teacherOptionsForContext($this->selectedJenjang)
            : collect();

        $kelas = $this->selectedKelas
            ? $classes->firstWhere('ms_kelas_id', (int) $this->selectedKelas)
            : null;

        $tahunAjar = $this->selectedTahunAjar
            ? TahunAjar::find($this->selectedTahunAjar)
            : null;

        return view('livewire.akademik.jadwal-mengajar.create', [
            'contextIsValid' => $contextIsValid,
            'classes' => $classes,
            'subjects' => $subjects,
            'teachers' => $teachers,
            'kelas' => $kelas,
            'tahunAjar' => $tahunAjar,
            'hariOptions' => $this->hariOptions(),
            'effectiveDates' => $this->effectiveDatesForContext($this->selectedTahunAjar),
        ]);
    }

    private function handleValidationException(ValidationException $exception): void
    {
        $messages = $exception->errors();
        $first = collect($messages)->flatten()->first() ?? 'Jadwal gagal disimpan.';

        foreach ($messages as $key => $items) {
            foreach ($items as $message) {
                $this->addError($key, $message);
            }
        }

        $this->dispatchBrowserEvent('alertify-error', ['message' => $first]);
    }

    private function resetForm()
    {
        $this->reset([
            'ms_mata_pelajaran_id',
            'ms_pegawai_id',
            'jam_mulai',
            'jam_selesai',
        ]);

        $this->hari = ['SENIN'];
    }
}
