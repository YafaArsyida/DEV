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

class Edit extends Component
{
    public $penugasanGuruId;

    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    public $ms_pegawai_id = '';

    public $ms_kelas_id = '';

    public $ms_mata_pelajaran_id = '';

    public $ms_tahun_ajar_id = '';

    public $status = 'AKTIF';

    public $deskripsi = '';

    protected $listeners = ['loadPenugasanGuru'];

    public function loadPenugasanGuru($id, $jenjang, $tahunAjar)
    {
        $this->resetValidation();
        $this->selectedJenjang = $jenjang;
        $this->selectedTahunAjar = $tahunAjar;

        $assignment = PenugasanGuru::query()
            ->whereKey($id)
            ->whereHas('ms_pegawai', function ($query) use ($jenjang) {
                $query->where('ms_jenjang_id', $jenjang);
            })
            ->whereHas('ms_kelas', function ($query) use ($jenjang, $tahunAjar) {
                $query->where('ms_jenjang_id', $jenjang)
                    ->where('ms_tahun_ajar_id', $tahunAjar);
            })
            ->firstOrFail();

        $this->penugasanGuruId = $assignment->ms_penugasan_guru_id;
        $this->ms_pegawai_id = $assignment->ms_pegawai_id;
        $this->ms_kelas_id = $assignment->ms_kelas_id;
        $this->ms_mata_pelajaran_id = $assignment->ms_mata_pelajaran_id ?? '';
        $this->ms_tahun_ajar_id = $assignment->ms_tahun_ajar_id ?: $tahunAjar;
        $this->status = $assignment->status;
        $this->deskripsi = $assignment->deskripsi;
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

    public function updatePenugasanGuru()
    {
        abort_unless($this->penugasanGuruId, 404);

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

        $assignment = PenugasanGuru::query()
            ->whereKey($this->penugasanGuruId)
            ->whereHas('ms_pegawai', function ($query) {
                $query->where('ms_jenjang_id', $this->selectedJenjang);
            })
            ->whereHas('ms_kelas', function ($query) {
                $query->where('ms_jenjang_id', $this->selectedJenjang)
                    ->where('ms_tahun_ajar_id', $this->selectedTahunAjar);
            })
            ->firstOrFail();

        DB::beginTransaction();

        try {
            $guruJabatanIds = Jabatan::query()
                ->get()
                ->filter(fn (Jabatan $jabatan) => HelperController::mapRoleDariJabatan($jabatan->ms_jabatan_id) === 'GURU')
                ->modelKeys();

            $keepTeacher = (int) $assignment->ms_pegawai_id === (int) $validated['ms_pegawai_id'];

            $teacherExists = Pegawai::query()
                ->whereKey($validated['ms_pegawai_id'])
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->when(! $keepTeacher, fn ($query) => $query->where('status', 'Aktif'))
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

            $subjectId = $validated['ms_mata_pelajaran_id'];

            if ($subjectId !== null) {
                $keepSubject = (int) $assignment->ms_mata_pelajaran_id === (int) $subjectId;

                $subjectExists = MataPelajaran::query()
                    ->whereKey($subjectId)
                    ->where('ms_jenjang_id', $this->selectedJenjang)
                    ->when(! $keepSubject, fn ($query) => $query->where('status', 'AKTIF'))
                    ->exists();

                if (! $subjectExists) {
                    throw ValidationException::withMessages([
                        'ms_mata_pelajaran_id' => 'Mata pelajaran tidak aktif atau bukan bagian dari jenjang yang dipilih.',
                    ]);
                }
            }

            $duplicate = PenugasanGuru::withTrashed()
                ->where('ms_pegawai_id', $validated['ms_pegawai_id'])
                ->where('ms_kelas_id', $validated['ms_kelas_id'])
                ->where('ms_tahun_ajar_id', $validated['ms_tahun_ajar_id'])
                ->when(
                    $validated['ms_mata_pelajaran_id'] !== null,
                    fn ($query) => $query->where('ms_mata_pelajaran_id', $validated['ms_mata_pelajaran_id']),
                    fn ($query) => $query->whereNull('ms_mata_pelajaran_id')
                )
                ->where('ms_penugasan_guru_id', '!=', $assignment->ms_penugasan_guru_id)
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'ms_mata_pelajaran_id' => 'Kombinasi guru, kelas, mata pelajaran, dan tahun ajaran ini sudah pernah digunakan.',
                ]);
            }

            $assignment->update($validated);

            DB::commit();

            $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalEditPenugasanGuru']);
            $this->dispatchBrowserEvent('alertify-success', [
                'message' => 'Penugasan guru berhasil diperbarui.',
            ]);
            $this->emit('refreshPenugasanGurus');
        } catch (ValidationException $e) {
            DB::rollBack();

            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();

            report($e);

            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Penugasan guru gagal diperbarui. Silakan coba kembali.',
            ]);
        }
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

            $subjects = MataPelajaran::query()
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->where('status', 'AKTIF')
                ->orderBy('urutan')
                ->orderBy('nama_mapel')
                ->get();

            $classes = Kelas::query()
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                ->orderBy('urutan')
                ->orderBy('nama_kelas')
                ->get();

            $tahunAjar = TahunAjar::find($this->ms_tahun_ajar_id ?: $this->selectedTahunAjar);

            if ($this->penugasanGuruId) {
                $currentTeacher = Pegawai::query()
                    ->whereKey($this->ms_pegawai_id)
                    ->where('ms_jenjang_id', $this->selectedJenjang)
                    ->first();

                $currentSubject = $this->ms_mata_pelajaran_id
                    ? MataPelajaran::query()
                        ->whereKey($this->ms_mata_pelajaran_id)
                        ->where('ms_jenjang_id', $this->selectedJenjang)
                        ->first()
                    : null;

                if ($currentTeacher && ! $teachers->contains('ms_pegawai_id', $currentTeacher->ms_pegawai_id)) {
                    $teachers->prepend($currentTeacher);
                }

                if ($currentSubject && ! $subjects->contains('ms_mata_pelajaran_id', $currentSubject->ms_mata_pelajaran_id)) {
                    $subjects->prepend($currentSubject);
                }
            }
        }

        return view('livewire.akademik.penugasan-guru.edit', [
            'teachers' => $teachers,
            'classes' => $classes,
            'subjects' => $subjects,
            'tahunAjar' => $tahunAjar,
            'contextIsValid' => $contextIsValid,
        ]);
    }
}
