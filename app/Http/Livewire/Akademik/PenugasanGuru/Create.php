<?php

namespace App\Http\Livewire\Akademik\PenugasanGuru;

use App\Http\Controllers\HelperController;
use App\Models\Jabatan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pegawai;
use App\Models\PenugasanGuru;
use App\Models\TahunAjar;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Create extends Component
{
    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    public $ms_pegawai_id = '';

    public $ms_kelas_id = '';

    public $ms_mata_pelajaran_id = '';

    public $ms_tahun_ajar_id = '';

    public $status = 'AKTIF';

    public $deskripsi = '';

    protected $listeners = ['showCreatePenugasanGuru'];

    protected $messages = [
        'ms_pegawai_id.required' => 'Pilih guru pengampu.',
        'ms_kelas_id.required' => 'Pilih kelas.',
        'ms_tahun_ajar_id.required' => 'Tahun ajaran belum dipilih.',
        'ms_tahun_ajar_id.exists' => 'Tahun ajaran yang dipilih tidak valid.',
        'status.in' => 'Status penugasan tidak valid.',
    ];

    public function showCreatePenugasanGuru($jenjang, $tahunAjar)
    {
        $this->resetValidation();
        $this->selectedJenjang = $jenjang;
        $this->selectedTahunAjar = $tahunAjar;
        $this->resetForm();
    }

    protected function rules(): array
    {
        return [
            'ms_pegawai_id' => ['required', 'integer', Rule::exists('ms_pegawai', 'ms_pegawai_id')->whereNull('deleted_at')],
            'ms_kelas_id' => ['required', 'integer', Rule::exists('ms_kelas', 'ms_kelas_id')->whereNull('deleted_at')],
            'ms_mata_pelajaran_id' => ['nullable', 'integer', Rule::exists('ms_mata_pelajaran', 'ms_mata_pelajaran_id')->whereNull('deleted_at')],
            'ms_tahun_ajar_id' => ['required', 'integer', Rule::exists('ms_tahun_ajar', 'ms_tahun_ajar_id')->whereNull('deleted_at')],
            'status' => ['required', Rule::in(['AKTIF', 'NONAKTIF'])],
            'deskripsi' => 'nullable|string|max:1000',
        ];
    }

    public function save()
    {
        if ($this->ms_mata_pelajaran_id === '') {
            $this->ms_mata_pelajaran_id = null;
        }

        $validated = $this->validate();
        $validated['ms_mata_pelajaran_id'] = $validated['ms_mata_pelajaran_id'] ?? null;

        if (! $this->selectedJenjang || ! $this->selectedTahunAjar) {
            throw ValidationException::withMessages([
                'context' => 'Pilih jenjang dan tahun ajar terlebih dahulu.',
            ]);
        }

        $validated['ms_tahun_ajar_id'] = $this->selectedTahunAjar;

        DB::beginTransaction();

        try {
            $guruJabatanIds = Jabatan::query()
                ->get()
                ->filter(fn (Jabatan $jabatan) => HelperController::mapRoleDariJabatan($jabatan->ms_jabatan_id) === 'GURU')
                ->modelKeys();

            $teacherExists = Pegawai::query()
                ->whereKey($validated['ms_pegawai_id'])
                ->where('ms_jenjang_id', $this->selectedJenjang)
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

            $classExists = Kelas::query()
                ->whereKey($validated['ms_kelas_id'])
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                ->exists();

            if (! $classExists) {
                throw ValidationException::withMessages([
                    'ms_kelas_id' => 'Kelas tidak termasuk dalam jenjang dan tahun ajaran yang dipilih.',
                ]);
            }

            if ($validated['ms_mata_pelajaran_id'] !== null) {
                $subjectExists = MataPelajaran::query()
                    ->whereKey($validated['ms_mata_pelajaran_id'])
                    ->where('ms_jenjang_id', $this->selectedJenjang)
                    ->where('status', 'AKTIF')
                    ->exists();

                if (! $subjectExists) {
                    throw ValidationException::withMessages([
                        'ms_mata_pelajaran_id' => 'Mata pelajaran tidak aktif atau bukan bagian dari jenjang yang dipilih.',
                    ]);
                }
            }

            $existing = PenugasanGuru::withTrashed()
                ->where('ms_pegawai_id', $validated['ms_pegawai_id'])
                ->where('ms_kelas_id', $validated['ms_kelas_id'])
                ->where('ms_tahun_ajar_id', $validated['ms_tahun_ajar_id'])
                ->when(
                    $validated['ms_mata_pelajaran_id'] !== null,
                    fn ($query) => $query->where('ms_mata_pelajaran_id', $validated['ms_mata_pelajaran_id']),
                    fn ($query) => $query->whereNull('ms_mata_pelajaran_id')
                )
                ->first();

            if ($existing && ! $existing->trashed()) {
                throw ValidationException::withMessages([
                    'ms_mata_pelajaran_id' => 'Penugasan untuk guru, kelas, mata pelajaran, dan tahun ajaran ini sudah ada.',
                ]);
            }

            if ($existing) {
                $existing->restore();
                $existing->update($validated);
            } else {
                PenugasanGuru::create($validated);
            }

            DB::commit();

            $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalAddPenugasanGuru']);
            $this->dispatchBrowserEvent('alertify-success', [
                'message' => 'Penugasan guru berhasil ditambahkan.',
            ]);
            $this->emit('refreshPenugasanGurus');
            $this->resetForm();
        } catch (ValidationException $e) {
            DB::rollBack();

            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();

            report($e);

            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Penugasan guru gagal disimpan. Silakan coba kembali.',
            ]);
        }
    }

    private function resetForm()
    {
        $this->reset([
            'ms_pegawai_id',
            'ms_kelas_id',
            'ms_mata_pelajaran_id',
            'deskripsi',
        ]);
        $this->ms_tahun_ajar_id = $this->selectedTahunAjar;
        $this->status = 'AKTIF';
    }

    public function render()
    {
        $teachers = collect();

        $classes = collect();

        $subjects = collect();

        $tahunAjar = null;

        $contextIsValid = $this->selectedJenjang && $this->selectedTahunAjar;

        if ($contextIsValid) {
            $guruJabatanIds = Jabatan::query()
                ->get()
                ->filter(fn (Jabatan $jabatan) => HelperController::mapRoleDariJabatan($jabatan->ms_jabatan_id) === 'GURU')
                ->modelKeys();

            $teachers = Pegawai::query()
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->where('status', 'Aktif')
                ->where(function ($query) use ($guruJabatanIds) {
                    $query->where('jenis_pegawai', 'GURU');

                    if ($guruJabatanIds) {
                        $query->orWhereIn('ms_jabatan_id', $guruJabatanIds);
                    }
                })
                ->orderBy('nama_pegawai')
                ->get();

            $classes = Kelas::query()
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                ->orderBy('urutan')
                ->orderBy('nama_kelas')
                ->get();

            $subjects = MataPelajaran::query()
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->where('status', 'AKTIF')
                ->orderBy('urutan')
                ->orderBy('nama_mapel')
                ->get();

            $tahunAjar = TahunAjar::find($this->selectedTahunAjar);
        }

        return view('livewire.akademik.penugasan-guru.create', [
            'teachers' => $teachers,
            'classes' => $classes,
            'subjects' => $subjects,
            'tahunAjar' => $tahunAjar,
            'contextIsValid' => $contextIsValid,
        ]);
    }
}
