<?php

namespace App\Http\Livewire\Akademik\Kelas;

use App\Http\Controllers\HelperController;
use App\Models\Jabatan;
use App\Models\Kelas as KelasModel;
use App\Models\Pegawai;
use App\Models\PenugasanWaliKelas;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Edit extends Component
{
    public $kelas;

    public $nama_kelas;

    public $ms_kelas_id;

    public $ms_jenjang_id;

    public $ms_tahun_ajar_id;

    public $urutan;

    public $deskripsi;

    public $ms_pegawai_id = '';

    protected $listeners = [
        'loadDataKelas',
    ];

    public function loadDataKelas($ms_kelas_id)
    {
        $this->resetValidation();

        $this->kelas = KelasModel::findOrFail($ms_kelas_id);

        if (! $this->kelas) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Data tidak ditemukan!',
            ]);

            return;
        }

        $this->dispatchBrowserEvent('alertify-success', [
            'message' => 'Data dimuat',
        ]);

        $this->ms_kelas_id = $this->kelas->ms_kelas_id;
        $this->ms_jenjang_id = $this->kelas->ms_jenjang_id;
        $this->ms_tahun_ajar_id = $this->kelas->ms_tahun_ajar_id;
        $this->nama_kelas = $this->kelas->nama_kelas;
        $this->urutan = $this->kelas->urutan;
        $this->deskripsi = $this->kelas->deskripsi;
        $this->ms_pegawai_id = PenugasanWaliKelas::query()
            ->where('ms_kelas_id', $this->kelas->ms_kelas_id)
            ->where('ms_tahun_ajar_id', $this->kelas->ms_tahun_ajar_id)
            ->value('ms_pegawai_id') ?? '';
    }

    public function rules()
    {
        return [
            'nama_kelas' => 'required|string|max:255',
            'urutan' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'ms_pegawai_id' => ['nullable', 'integer', Rule::exists('ms_pegawai', 'ms_pegawai_id')->whereNull('deleted_at')],
        ];
    }

    protected $messages = [
        'nama_kelas.required' => 'Nama kelas tidak boleh kosong',
        'urutan.required' => 'Urutan tidak boleh kosong',
        'urutan.integer' => 'Urutan harus berupa angka',
        'urutan.min' => 'Urutan harus minimal 1',
        'ms_pegawai_id.exists' => 'Guru yang dipilih tidak valid.',
    ];

    public function updated($fields)
    {
        $this->validateOnly($fields);
    }

    public function updateKelas()
    {
        DB::beginTransaction();

        try {
            $validatedData = $this->validate();

            $oldNamaKelas = $this->kelas->nama_kelas;

            $this->kelas->update([
                'nama_kelas' => $validatedData['nama_kelas'],
                'urutan' => $validatedData['urutan'],
                'deskripsi' => $validatedData['deskripsi'] ?? null,
            ]);

            $this->syncWaliKelas();

            DB::commit();

            $this->dispatchBrowserEvent('alertify-success', [
                'message' => "Berhasil mengubah kelas {$oldNamaKelas}",
            ]);

            $this->dispatchBrowserEvent('hide-modal', [
                'modalId' => 'ModalEditKelas',
            ]);

            $this->emit('refreshKelass');
        } catch (ValidationException $e) {
            DB::rollBack();

            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Gagal validasi, cek input!',
            ]);

            throw $e; // 🔥 WAJIB agar @error tampil
        } catch (\Throwable $e) {
            DB::rollBack();

            // report($e);

            $this->dispatchBrowserEvent('alertify-error', [
                'message' => $e->getMessage() ?? 'Terjadi kesalahan sistem',
            ]);
        }
    }

    protected function syncWaliKelas(): void
    {
        $assignment = PenugasanWaliKelas::query()
            ->where('ms_kelas_id', $this->kelas->ms_kelas_id)
            ->where('ms_tahun_ajar_id', $this->kelas->ms_tahun_ajar_id)
            ->first();

        if (! $this->ms_pegawai_id) {
            if ($assignment) {
                $assignment->delete();
            }

            return;
        }

        $guruJabatanIds = Jabatan::query()
            ->get()
            ->filter(fn (Jabatan $jabatan) => HelperController::mapRoleDariJabatan($jabatan->ms_jabatan_id) === 'GURU')
            ->modelKeys();

        $keepTeacher = $assignment && (int) $assignment->ms_pegawai_id === (int) $this->ms_pegawai_id;

        $teacherExists = Pegawai::query()
            ->whereKey($this->ms_pegawai_id)
            ->where('ms_jenjang_id', $this->kelas->ms_jenjang_id)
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

        $teacherConflict = PenugasanWaliKelas::query()
            ->where('ms_pegawai_id', $this->ms_pegawai_id)
            ->where('ms_tahun_ajar_id', $this->kelas->ms_tahun_ajar_id)
            ->when($assignment, fn ($query) => $query->where('ms_penugasan_wali_kelas_id', '!=', $assignment->ms_penugasan_wali_kelas_id))
            ->exists();

        if ($teacherConflict) {
            throw ValidationException::withMessages([
                'ms_pegawai_id' => 'Guru ini sudah menjadi wali kelas lain pada tahun ajaran yang dipilih.',
            ]);
        }

        if ($assignment) {
            $assignment->update([
                'ms_pegawai_id' => $this->ms_pegawai_id,
                'status' => 'AKTIF',
            ]);
        } else {
            PenugasanWaliKelas::create([
                'ms_pegawai_id' => $this->ms_pegawai_id,
                'ms_kelas_id' => $this->kelas->ms_kelas_id,
                'ms_tahun_ajar_id' => $this->kelas->ms_tahun_ajar_id,
                'status' => 'AKTIF',
            ]);
        }
    }

    public function render()
    {
        $teachers = collect();

        if ($this->ms_jenjang_id) {
            $guruJabatanIds = Jabatan::query()
                ->get()
                ->filter(fn (Jabatan $jabatan) => HelperController::mapRoleDariJabatan($jabatan->ms_jabatan_id) === 'GURU')
                ->modelKeys();

            $teachers = Pegawai::query()
                ->where('ms_jenjang_id', $this->ms_jenjang_id)
                ->where('status', 'Aktif')
                ->where(function ($query) use ($guruJabatanIds) {
                    $query->where('jenis_pegawai', 'GURU');

                    if ($guruJabatanIds) {
                        $query->orWhereIn('ms_jabatan_id', $guruJabatanIds);
                    }
                })
                ->orderBy('nama_pegawai')
                ->get();

            if ($this->ms_pegawai_id && ! $teachers->contains('ms_pegawai_id', (int) $this->ms_pegawai_id)) {
                $currentTeacher = Pegawai::query()
                    ->whereKey($this->ms_pegawai_id)
                    ->where('ms_jenjang_id', $this->ms_jenjang_id)
                    ->first();

                if ($currentTeacher) {
                    $teachers->prepend($currentTeacher);
                }
            }
        }

        return view('livewire.akademik.kelas.edit', [
            'teachers' => $teachers,
        ]);
    }
}
