<?php

namespace App\Http\Livewire\PPDB\JadwalKegiatan;

use App\Models\PPDBJadwalKegiatan;
use App\Models\PPDBPeriode;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Create extends Component
{
    public $ppdb_periode_id;

    public $nama_kegiatan = '';

    public $tanggal_mulai = '';

    public $tanggal_selesai = '';

    public $deskripsi = '';

    public $urutan = 0;

    public $status = 'aktif';

    protected $listeners = [
        'showCreateJadwalKegiatan',
    ];

    /**
     * Menyiapkan form tambah jadwal kegiatan.
     */
    public function showCreateJadwalKegiatan($periodeId = null)
    {
        $this->resetValidation();
        $this->resetInput();

        $this->ppdb_periode_id = $periodeId ?: null;
    }

    /**
     * Aturan validasi form.
     */
    protected function rules()
    {
        return [
            'ppdb_periode_id' => [
                'required',
                'integer',
                'exists:ppdb_periode,ppdb_periode_id',
            ],
            'nama_kegiatan' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'deskripsi' => 'nullable|string|max:1000',
            'urutan' => 'required|integer|min:0',
            'status' => 'required|in:aktif,nonaktif',
        ];
    }

    /**
     * Pesan validasi dalam bahasa Indonesia.
     */
    protected $messages = [
        'ppdb_periode_id.required' => 'Periode SPMB belum dipilih.',
        'ppdb_periode_id.integer' => 'Periode SPMB tidak valid.',
        'ppdb_periode_id.exists' => 'Periode SPMB yang dipilih tidak ditemukan.',

        'nama_kegiatan.required' => 'Nama kegiatan tidak boleh kosong.',
        'nama_kegiatan.max' => 'Nama kegiatan maksimal 255 karakter.',

        'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
        'tanggal_mulai.date' => 'Tanggal mulai tidak valid.',

        'tanggal_selesai.date' => 'Tanggal selesai tidak valid.',
        'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama dengan atau setelah tanggal mulai.',

        'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',

        'urutan.required' => 'Urutan wajib diisi.',
        'urutan.integer' => 'Urutan harus berupa bilangan bulat.',
        'urutan.min' => 'Urutan tidak boleh negatif.',

        'status.required' => 'Status jadwal kegiatan wajib dipilih.',
        'status.in' => 'Status jadwal kegiatan tidak valid.',
    ];

    /**
     * Validasi input saat diperbarui.
     */
    public function updated($fields)
    {
        $this->validateOnly($fields);
    }

    /**
     * Simpan jadwal kegiatan SPMB.
     */
    public function save()
    {
        $this->validate();

        DB::beginTransaction();

        try {
            // Pastikan periode yang dipilih masih tersedia.
            PPDBPeriode::where(
                'ppdb_periode_id',
                $this->ppdb_periode_id
            )->firstOrFail();

            PPDBJadwalKegiatan::create([
                'ppdb_periode_id' => $this->ppdb_periode_id,
                'nama_kegiatan' => $this->nama_kegiatan,
                'tanggal_mulai' => $this->tanggal_mulai,
                'tanggal_selesai' => $this->tanggal_selesai ?: null,
                'deskripsi' => $this->deskripsi ?: null,
                'urutan' => $this->urutan,
                'status' => $this->status,
            ]);

            DB::commit();

            $this->dispatchBrowserEvent('alertify-success', [
                'message' => 'Jadwal kegiatan SPMB berhasil ditambahkan.',
            ]);

            $this->dispatchBrowserEvent('hide-modal', [
                'modalId' => 'ModalAddJadwalKegiatan',
            ]);

            $this->resetInput();

            $this->emit('refreshJadwalKegiatans');
        } catch (ValidationException $e) {
            DB::rollBack();

            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();

            report($e);

            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Jadwal kegiatan SPMB gagal disimpan. Silakan coba kembali.',
            ]);
        }
    }

    /**
     * Reset seluruh input form.
     */
    public function resetInput()
    {
        $this->ppdb_periode_id = null;
        $this->nama_kegiatan = '';
        $this->tanggal_mulai = '';
        $this->tanggal_selesai = '';
        $this->deskripsi = '';
        $this->urutan = 0;
        $this->status = 'aktif';
    }

    public function render()
    {
        return view('livewire.p-p-d-b.jadwal-kegiatan.create', [
            'select_periode' => PPDBPeriode::query()
                ->with('ms_jenjang')
                ->orderBy('ms_jenjang_id')
                ->orderBy('nama_periode')
                ->get(),
        ]);
    }
}
