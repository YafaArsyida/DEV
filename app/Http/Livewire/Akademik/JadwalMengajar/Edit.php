<?php

namespace App\Http\Livewire\Akademik\JadwalMengajar;

use App\Http\Livewire\Akademik\JadwalMengajar\Concerns\InteractsWithJadwalMengajar;
use App\Models\Kelas;
use App\Models\TahunAjar;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Edit extends Component
{
    use InteractsWithJadwalMengajar;

    public $jadwalId = null;

    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    public $kelasId = null;

    public $ms_mata_pelajaran_id = '';

    public $ms_pegawai_id = '';

    public $hari = 'SENIN';

    public $jam_mulai = '';

    public $jam_selesai = '';

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'loadJadwal' => 'loadJadwal',
    ];

    protected $messages = [
        'ms_mata_pelajaran_id.required' => 'Pilih mata pelajaran.',
        'ms_mata_pelajaran_id.exists' => 'Mata pelajaran tidak ditemukan.',
        'ms_pegawai_id.required' => 'Pilih guru pengampu.',
        'ms_pegawai_id.exists' => 'Guru tidak ditemukan.',
        'hari.required' => 'Pilih hari.',
        'hari.in' => 'Hari tidak valid.',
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

    public function loadJadwal($id, $jenjangId = null, $tahunAjarId = null)
    {
        $this->resetValidation();

        if ($jenjangId !== null || $tahunAjarId !== null) {
            $this->selectedJenjang = $jenjangId;
            $this->selectedTahunAjar = $tahunAjarId;
        }

        $this->assertValidContext($this->selectedJenjang, $this->selectedTahunAjar);

        $jadwal = $this->jadwalForContext(
            $this->selectedJenjang,
            $this->selectedTahunAjar
        )->with($this->jadwalRelations())->findOrFail($id);

        $assignment = $jadwal->ms_penugasan_guru;

        $this->jadwalId = $jadwal->ej_jadwal_mengajar_id;
        $this->kelasId = $assignment?->ms_kelas_id;
        $this->ms_mata_pelajaran_id = $assignment?->ms_mata_pelajaran_id ?? '';
        $this->ms_pegawai_id = $assignment?->ms_pegawai_id ?? '';
        $this->hari = $jadwal->hari;
        $this->jam_mulai = $this->formatTime($jadwal->jam_mulai);
        $this->jam_selesai = $this->formatTime($jadwal->jam_selesai);
    }

    protected function rules(): array
    {
        return [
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
            'hari' => ['required', Rule::in(array_keys($this->hariOptions()))],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ];
    }

    public function updateJadwal()
    {
        $this->authorizeManage();
        abort_unless($this->jadwalId && $this->kelasId, 404);

        $validated = $this->validate();
        $this->assertValidContext($this->selectedJenjang, $this->selectedTahunAjar);

        $jadwal = $this->jadwalForContext(
            $this->selectedJenjang,
            $this->selectedTahunAjar
        )->findOrFail($this->jadwalId);

        try {
            $this->jadwalService()->update($jadwal, [
                'jenjang_id' => (int) $this->selectedJenjang,
                'tahun_ajar_id' => (int) $this->selectedTahunAjar,
                'kelas_id' => (int) $this->kelasId,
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
                'message' => 'Jadwal gagal diperbarui. Silakan coba kembali.',
            ]);

            return;
        }

        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalEditJadwal']);
        $this->dispatchBrowserEvent('alertify-success', [
            'message' => 'Jadwal mengajar berhasil diperbarui.',
        ]);
        $this->emit('refreshJadwalMengajar');
    }

    public function render()
    {
        $contextIsValid = $this->hasValidContext(
            $this->selectedJenjang,
            $this->selectedTahunAjar
        );

        $subjects = $contextIsValid
            ? $this->subjectOptionsForContext($this->selectedJenjang)
            : collect();

        $teachers = $contextIsValid
            ? $this->teacherOptionsForContext($this->selectedJenjang)
            : collect();

        $kelas = $this->kelasId ? Kelas::find($this->kelasId) : null;

        $tahunAjar = $this->selectedTahunAjar
            ? TahunAjar::find($this->selectedTahunAjar)
            : null;

        return view('livewire.akademik.jadwal-mengajar.edit', [
            'contextIsValid' => $contextIsValid,
            'subjects' => $subjects,
            'teachers' => $teachers,
            'kelas' => $kelas,
            'tahunAjar' => $tahunAjar,
            'hariOptions' => $this->hariOptions(),
        ]);
    }

    private function handleValidationException(ValidationException $exception): void
    {
        $messages = $exception->errors();
        $first = collect($messages)->flatten()->first() ?? 'Jadwal gagal diperbarui.';

        foreach ($messages as $key => $items) {
            foreach ($items as $message) {
                $this->addError($key, $message);
            }
        }

        $this->dispatchBrowserEvent('alertify-error', ['message' => $first]);
    }
}
