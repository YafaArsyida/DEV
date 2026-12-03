<?php

namespace App\Http\Livewire\Akuntansi\KasBank;

use App\Models\AkuntansiJurnalDetail;
use App\Models\AkuntansiRekening;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Delete extends Component
{
    public $akuntansi_rekening_id;

    public $kode_rekening;

    public $nama_rekening;

    protected $listeners = [
        'confirmDeleteAkuntansiKasBank',
    ];

    public function confirmDeleteAkuntansiKasBank($akuntansi_rekening_id)
    {
        $rekening = AkuntansiRekening::where('tipe_akun', 'Kas & Bank')
            ->find($akuntansi_rekening_id);

        if (! $rekening) {
            $this->dispatchBrowserEvent('alertify-error', ['message' => 'Rekening tidak ditemukan.']);

            return;
        }

        $this->akuntansi_rekening_id = $rekening->akuntansi_rekening_id;
        $this->kode_rekening = $rekening->kode_rekening;
        $this->nama_rekening = $rekening->nama_rekening;
    }

    public function deleteAkuntansiKasBank()
    {
        if (! $this->akuntansi_rekening_id) {
            $this->dispatchBrowserEvent('alertify-error', ['message' => 'ID rekening tidak valid.']);

            return;
        }

        $isUsed = false;

        try {
            DB::transaction(function () use (&$isUsed) {
                $rekening = AkuntansiRekening::where('tipe_akun', 'Kas & Bank')
                    ->lockForUpdate()
                    ->find($this->akuntansi_rekening_id);

                if (! $rekening) {
                    throw new \Exception('Rekening tidak ditemukan.');
                }

                // Detail jurnal menyimpan kode_rekening (bukan id rekening).
                // Jangan hapus rekening yang sudah digunakan pada jurnal.
                $isUsed = AkuntansiJurnalDetail::where('kode_rekening', $rekening->kode_rekening)->exists();

                if ($isUsed) {
                    return;
                }

                $rekening->delete(); // SoftDeletes, tanpa force delete
            });

            if ($isUsed) {
                $this->dispatchBrowserEvent('alertify-error', [
                    'message' => 'Rekening tidak dapat dihapus karena sudah digunakan pada jurnal.',
                ]);

                return;
            }

            $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'DeleteAkuntansiKasBank']);
            $this->emit('refreshAkuntansiRekening');
            $this->dispatchBrowserEvent('alertify-success', ['message' => 'Rekening Kas & Bank berhasil dihapus.']);
            $this->resetInput();
        } catch (\Exception $e) {
            $this->dispatchBrowserEvent('alertify-error', ['message' => 'Gagal menghapus rekening: '.$e->getMessage()]);
        }
    }

    public function resetInput()
    {
        $this->akuntansi_rekening_id = null;
        $this->kode_rekening = null;
        $this->nama_rekening = null;
    }

    public function render()
    {
        return view('livewire.akuntansi.kas-bank.delete');
    }
}
