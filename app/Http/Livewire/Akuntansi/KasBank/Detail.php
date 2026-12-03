<?php

namespace App\Http\Livewire\Akuntansi\KasBank;

use App\Models\AkuntansiRekening;
use Livewire\Component;

class Detail extends Component
{
    public $akuntansi_rekening_id;

    public $kode_rekening;

    public $nama_rekening;

    public $nama_kelompok_rekening;

    public $tipe_akun;

    public $posisi_normal;

    public $deskripsi;

    public $dibuat_pada;

    public $diperbarui_pada;

    protected $listeners = [
        'detailAkuntansiKasBank',
    ];

    public function detailAkuntansiKasBank($akuntansi_rekening_id)
    {
        $rekening = AkuntansiRekening::with(['akuntansi_kelompok_rekening'])
            ->where('tipe_akun', 'Kas & Bank')
            ->find($akuntansi_rekening_id);

        if (! $rekening) {
            $this->dispatchBrowserEvent('alertify-error', ['message' => 'Rekening tidak ditemukan.']);

            return;
        }

        $this->akuntansi_rekening_id = $rekening->akuntansi_rekening_id;
        $this->kode_rekening = $rekening->kode_rekening;
        $this->nama_rekening = $rekening->nama_rekening;
        $this->nama_kelompok_rekening = $rekening->akuntansi_kelompok_rekening->nama_kelompok_rekening ?? '-';
        $this->tipe_akun = $rekening->tipe_akun;
        $this->posisi_normal = $rekening->posisi_normal;
        $this->deskripsi = $rekening->deskripsi;
        $this->dibuat_pada = optional($rekening->created_at)->format('d M Y H:i');
        $this->diperbarui_pada = optional($rekening->updated_at)->format('d M Y H:i');
    }

    public function render()
    {
        return view('livewire.akuntansi.kas-bank.detail');
    }
}
