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

class Create extends Component
{
    public $nama_kelas;

    public $ms_jenjang_id;

    public $ms_tahun_ajar_id;

    public $urutan;

    public $deskripsi;

    public $ms_pegawai_id = '';

    protected $listeners = [
        'showCreateKelas',
    ];

    public function showCreateKelas($jenjang, $tahunAjar)
    {
        $this->resetValidation();
        $this->resetInput();

        $this->ms_jenjang_id = $jenjang;
        $this->ms_tahun_ajar_id = $tahunAjar;
    }

    protected function rules()
    {
        return [
            'nama_kelas' => 'required|string|max:255',
            'ms_jenjang_id' => 'required',
            'ms_tahun_ajar_id' => 'required',
            'urutan' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'ms_pegawai_id' => ['nullable', 'integer', Rule::exists('ms_pegawai', 'ms_pegawai_id')->whereNull('deleted_at')],
        ];
    }

    protected $messages = [
        'nama_kelas.required' => 'Nama kelas tidak boleh kosong',
        'ms_jenjang_id.required' => 'Pilih jenjang',
        'ms_tahun_ajar_id.required' => 'Pilih tahun ajar',
        'urutan.required' => 'Urutan tidak boleh kosong',
        'urutan.integer' => 'Urutan harus berupa angka',
        'urutan.min' => 'Urutan harus minimal 1',
        'ms_pegawai_id.exists' => 'Guru yang dipilih tidak valid.',
        // 'urutan.unique' => 'Urutan ini sudah digunakan, pilih angka lain',
    ];

    public function updated($fields)
    {
        $this->validateOnly($fields);
    }

    public function save()
    {
        DB::beginTransaction();

        try {
            $validated = $this->validate();

            if ($this->ms_pegawai_id) {
                $this->validateWaliKelas();
            }

            $kelas = KelasModel::create([
                'nama_kelas' => $validated['nama_kelas'],
                'ms_jenjang_id' => $validated['ms_jenjang_id'],
                'ms_tahun_ajar_id' => $validated['ms_tahun_ajar_id'],
                'urutan' => $validated['urutan'],
                'deskripsi' => $validated['deskripsi'],
            ]);

            if ($this->ms_pegawai_id) {
                PenugasanWaliKelas::create([
                    'ms_pegawai_id' => $this->ms_pegawai_id,
                    'ms_kelas_id' => $kelas->ms_kelas_id,
                    'ms_tahun_ajar_id' => $this->ms_tahun_ajar_id,
                    'status' => 'AKTIF',
                ]);
            }

            DB::commit();

            $this->dispatchBrowserEvent('alertify-success', [
                'message' => 'Kelas berhasil ditambahkan',
            ]);

            // $this->dispatchBrowserEvent('hide-modal', [
            //     'modalId' => 'ModalAddKelas'
            // ]);

            $this->resetInput();
            $this->emit('refreshKelass');
        } catch (ValidationException $e) {
            DB::rollBack();

            // 🔥 OPTIONAL notif
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Validasi gagal, cek input!',
            ]);

            throw $e; // 🔥 WAJIB agar @error tampil
        } catch (\Throwable $e) {
            DB::rollBack();

            $this->dispatchBrowserEvent('alertify-error', [
                'message' => $e->getMessage() ?? 'Terjadi kesalahan sistem',
            ]);
        }
    }

    protected function validateWaliKelas(): void
    {
        $guruJabatanIds = Jabatan::query()
            ->get()
            ->filter(fn (Jabatan $jabatan) => HelperController::mapRoleDariJabatan($jabatan->ms_jabatan_id) === 'GURU')
            ->modelKeys();

        $teacherExists = Pegawai::query()
            ->whereKey($this->ms_pegawai_id)
            ->where('ms_jenjang_id', $this->ms_jenjang_id)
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

        $teacherConflict = PenugasanWaliKelas::query()
            ->where('ms_pegawai_id', $this->ms_pegawai_id)
            ->where('ms_tahun_ajar_id', $this->ms_tahun_ajar_id)
            ->exists();

        if ($teacherConflict) {
            throw ValidationException::withMessages([
                'ms_pegawai_id' => 'Guru ini sudah menjadi wali kelas lain pada tahun ajaran yang dipilih.',
            ]);
        }
    }

    public function resetInput()
    {
        $this->nama_kelas = '';
        $this->urutan = '';
        $this->deskripsi = '';
        $this->ms_pegawai_id = '';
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
        }

        return view('livewire.akademik.kelas.create', [
            'teachers' => $teachers,
        ]);
    }
}
