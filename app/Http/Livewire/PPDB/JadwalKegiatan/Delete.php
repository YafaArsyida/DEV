<?php

namespace App\Http\Livewire\PPDB\JadwalKegiatan;

use App\Models\PPDBJadwalKegiatan;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Delete extends Component
{
    public $ppdb_jadwal_kegiatan_id;

    protected $listeners = [
        'confirmDeleteJadwalKegiatan' => 'setJadwalKegiatanId',
    ];

    /**
     * Menyiapkan ID jadwal kegiatan yang akan dihapus.
     */
    public function setJadwalKegiatanId($id)
    {
        $this->ppdb_jadwal_kegiatan_id = $id;
    }

    /**
     * Hapus jadwal kegiatan SPMB.
     */
    public function deleteJadwalKegiatan()
    {
        if (! $this->ppdb_jadwal_kegiatan_id) {
            return;
        }

        DB::beginTransaction();

        try {
            $jadwal = PPDBJadwalKegiatan::lockForUpdate()
                ->find($this->ppdb_jadwal_kegiatan_id);

            // VALIDASI DATA
            if (! $jadwal) {
                DB::rollBack();

                $this->dispatchBrowserEvent('alertify-error', [
                    'message' => 'Jadwal kegiatan tidak ditemukan.',
                ]);

                return;
            }

            $namaKegiatan = $jadwal->nama_kegiatan;

            $jadwal->delete();

            DB::commit();

            $this->dispatchBrowserEvent('hide-modal', [
                'modalId' => 'ModalDeleteJadwalKegiatan',
            ]);

            $this->dispatchBrowserEvent('alertify-success', [
                'message' => "Jadwal kegiatan {$namaKegiatan} berhasil dihapus.",
            ]);

            $this->reset('ppdb_jadwal_kegiatan_id');

            $this->emit('refreshJadwalKegiatans');
        } catch (\Throwable $e) {
            DB::rollBack();

            report($e);

            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Jadwal kegiatan gagal dihapus. Periksa relasi data atau coba kembali.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.p-p-d-b.jadwal-kegiatan.delete');
    }
}
