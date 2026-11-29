<?php

namespace App\Http\Livewire\PPDB\JadwalKegiatan;

use App\Models\PPDBJadwalKegiatan;
use App\Models\PPDBPeriode;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Edit extends Component
{
    public $ppdb_jadwal_kegiatan_id;

    public $ppdb_periode_id;

    public $nama_kegiatan = '';

    public $tanggal_mulai = '';

    public $tanggal_selesai = '';

    public $deskripsi = '';

    public $urutan = 0;

    public $status = 'aktif';

    protected $listeners = [
        'loadDataJadwalKegiatan' => 'loadJadwalKegiatan',
    ];

    /**
     * Memuat data jadwal kegiatan untuk diedit.
     */
    public function loadJadwalKegiatan($id)
    {
        $jadwal = PPDBJadwalKegiatan::findOrFail($id);

        $this->resetValidation();

        $this->ppdb_jadwal_kegiatan_id = $jadwal->ppdb_jadwal_kegiatan_id;
        $this->ppdb_periode_id = $jadwal->ppdb_periode_id;
        $this->nama_kegiatan = $jadwal->nama_kegiatan;

        $this->tanggal_mulai = $jadwal->tanggal_mulai
            ? \Carbon\Carbon::parse($jadwal->tanggal_mulai)->format('Y-m-d')
            : '';

        $this->tanggal_selesai = $jadwal->tanggal_selesai
            ? \Carbon\Carbon::parse($jadwal->tanggal_selesai)->format('Y-m-d')
            : '';

        $this->deskripsi = $jadwal->deskripsi ?? '';
        $this->urutan = $jadwal->urutan ?? 0;
        $this->status = $jadwal->status;
    }

    /**
     * Aturan validasi form.
     */
    protected function rules()
    {
        return [
            'ppdb_jadwal_kegiatan_id' => [
                'required',
                'integer',
                'exists:ppdb_jadwal_kegiatan,ppdb_jadwal_kegiatan_id',
            ],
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
        'ppdb_jadwal_kegiatan_id.required' => 'Data jadwal kegiatan belum dipilih.',
        'ppdb_jadwal_kegiatan_id.exists' => 'Jadwal kegiatan tidak ditemukan.',

        'ppdb_periode_id.required' => 'Periode SPMB wajib dipilih.',
        'ppdb_periode_id.exists' => 'Periode SPMB tidak ditemukan.',

        'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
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
     * Simpan perubahan jadwal kegiatan.
     */
    public function updateJadwalKegiatan()
    {
        $this->validate();

        DB::beginTransaction();

        try {
            $jadwal = PPDBJadwalKegiatan::where(
                'ppdb_jadwal_kegiatan_id',
                $this->ppdb_jadwal_kegiatan_id
            )->lockForUpdate()->firstOrFail();

            PPDBPeriode::where(
                'ppdb_periode_id',
                $this->ppdb_periode_id
            )->firstOrFail();

            $jadwal->update([
                'ppdb_periode_id' => $this->ppdb_periode_id,
                'nama_kegiatan' => $this->nama_kegiatan,
                'tanggal_mulai' => $this->tanggal_mulai,
                'tanggal_selesai' => $this->tanggal_selesai ?: null,
                'deskripsi' => $this->deskripsi ?: null,
                'urutan' => $this->urutan,
                'status' => $this->status,
            ]);

            DB::commit();

            $this->dispatchBrowserEvent('hide-modal', [
                'modalId' => 'ModalEditJadwalKegiatan',
            ]);

            $this->dispatchBrowserEvent('alertify-success', [
                'message' => 'Jadwal kegiatan SPMB berhasil diperbarui.',
            ]);

            $this->emit('refreshJadwalKegiatans');
        } catch (ValidationException $e) {
            DB::rollBack();

            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();

            report($e);

            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Jadwal kegiatan SPMB gagal diperbarui. Silakan coba kembali.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.p-p-d-b.jadwal-kegiatan.edit', [
            'select_periode' => PPDBPeriode::query()
                ->with('ms_jenjang')
                ->orderBy('ms_jenjang_id')
                ->orderBy('nama_periode')
                ->get(),
        ]);
    }
}
