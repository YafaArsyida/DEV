<?php

namespace App\Http\Livewire\Akademik\PenugasanWaliKelas;

use App\Http\Controllers\HelperController;
use App\Models\Jabatan;
use App\Models\Kelas;
use App\Models\Pegawai;
use App\Models\PenugasanWaliKelas;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Edit extends Component
{
    public $penugasanWaliKelasId;

    public $selectedJenjang = null;

    public $selectedTahunAjar = null;

    public $ms_pegawai_id = '';

    public $ms_kelas_id = '';

    public $status = 'AKTIF';

    public $deskripsi = '';

    protected $listeners = ['loadPenugasanWaliKelas'];

    public function loadPenugasanWaliKelas($params)
    {
        $this->resetValidation();

        $assignment = PenugasanWaliKelas::query()
            ->whereKey($params['id'])
            ->whereHas('ms_kelas', function ($query) use ($params) {
                $query->where('ms_jenjang_id', $params['jenjang'])
                    ->where('ms_tahun_ajar_id', $params['tahunAjar']);
            })
            ->firstOrFail();

        $this->penugasanWaliKelasId = $assignment->ms_penugasan_wali_kelas_id;
        $this->selectedJenjang = $params['jenjang'];
        $this->selectedTahunAjar = $params['tahunAjar'];
        $this->ms_pegawai_id = $assignment->ms_pegawai_id;
        $this->ms_kelas_id = $assignment->ms_kelas_id;
        $this->status = $assignment->status;
        $this->deskripsi = $assignment->deskripsi;
    }

    protected function rules(): array
    {
        return [
            'ms_pegawai_id' => ['required', 'integer', Rule::exists('ms_pegawai', 'ms_pegawai_id')->whereNull('deleted_at')],
            'ms_kelas_id' => ['required', 'integer', Rule::exists('ms_kelas', 'ms_kelas_id')->whereNull('deleted_at')],
            'status' => ['required', Rule::in(['AKTIF', 'NONAKTIF'])],
            'deskripsi' => 'nullable|string|max:1000',
        ];
    }

    public function updatePenugasanWaliKelas()
    {
        abort_unless($this->penugasanWaliKelasId, 404);

        $validated = $this->validate();
        $validated['ms_tahun_ajar_id'] = $this->selectedTahunAjar;

        $assignment = PenugasanWaliKelas::query()
            ->whereKey($this->penugasanWaliKelasId)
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

            $classOccupant = PenugasanWaliKelas::withTrashed()
                ->where('ms_kelas_id', $validated['ms_kelas_id'])
                ->where('ms_tahun_ajar_id', $validated['ms_tahun_ajar_id'])
                ->where('ms_penugasan_wali_kelas_id', '!=', $assignment->ms_penugasan_wali_kelas_id)
                ->first();

            if ($classOccupant && ! $classOccupant->trashed()) {
                throw ValidationException::withMessages([
                    'ms_kelas_id' => 'Kelas ini sudah memiliki wali kelas pada tahun ajaran yang dipilih.',
                ]);
            }

            $teacherConflict = PenugasanWaliKelas::query()
                ->where('ms_pegawai_id', $validated['ms_pegawai_id'])
                ->where('ms_tahun_ajar_id', $validated['ms_tahun_ajar_id'])
                ->where('ms_penugasan_wali_kelas_id', '!=', $assignment->ms_penugasan_wali_kelas_id)
                ->when($classOccupant, fn ($query) => $query->where('ms_penugasan_wali_kelas_id', '!=', $classOccupant->ms_penugasan_wali_kelas_id))
                ->exists();

            if ($teacherConflict) {
                throw ValidationException::withMessages([
                    'ms_pegawai_id' => 'Guru ini sudah menjadi wali kelas lain pada tahun ajaran yang dipilih.',
                ]);
            }

            if ($classOccupant) {
                $classOccupant->forceDelete();
            }

            $assignment->update($validated);

            DB::commit();

            $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalEditPenugasanWaliKelas']);
            $this->dispatchBrowserEvent('alertify-success', [
                'message' => 'Penugasan wali kelas berhasil diperbarui.',
            ]);
            $this->emit('refreshPenugasanWaliKelas');
        } catch (ValidationException $e) {
            DB::rollBack();

            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();

            report($e);

            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Penugasan wali kelas gagal diperbarui. Silakan coba kembali.',
            ]);
        }
    }

    public function render()
    {
        $teachers = collect();

        $select_kelas = collect();

        $hasParameters = $this->selectedJenjang && $this->selectedTahunAjar;

        if ($hasParameters) {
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

            $select_kelas = Kelas::query()
                ->where('ms_jenjang_id', $this->selectedJenjang)
                ->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                ->orderBy('urutan')
                ->orderBy('nama_kelas')
                ->get();

            if ($this->penugasanWaliKelasId) {
                $currentTeacher = Pegawai::query()
                    ->whereKey($this->ms_pegawai_id)
                    ->where('ms_jenjang_id', $this->selectedJenjang)
                    ->first();

                if ($currentTeacher && ! $teachers->contains('ms_pegawai_id', $currentTeacher->ms_pegawai_id)) {
                    $teachers->prepend($currentTeacher);
                }
            }
        }

        return view('livewire.akademik.penugasan-wali-kelas.edit', [
            'teachers' => $teachers,
            'select_kelas' => $select_kelas,
            'hasParameters' => $hasParameters,
        ]);
    }
}
