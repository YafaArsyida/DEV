<?php

namespace App\Http\Livewire\Gtk\Admin\Pemesanan;

use App\Models\GelarTuturKarya\Pemesanan as PemesananModel;
use Livewire\Component;

class Detail extends Component
{
    public $bookingId = null;

    protected $listeners = [
        'loadPemesanan' => 'show',
    ];

    public function show($id): void
    {
        $this->bookingId = (int) $id;
        $this->dispatchBrowserEvent('show-modal', ['modalId' => 'ModalDetailPemesanan']);
    }

    public function render()
    {
        $detail = $this->bookingId
            ? PemesananModel::query()
                ->with([
                    'ms_siswa' => fn ($query) => $query->withTrashed(),
                    'gtk_kegiatan' => fn ($query) => $query->withTrashed(),
                    'gtk_jadwal.ms_kelas',
                    'gtk_jadwal.gtk_sesi.gtk_periode_jenjang.ms_jenjang',
                    'gtk_riwayat_pemesanan.jadwalLama.gtk_sesi',
                    'gtk_riwayat_pemesanan.jadwalBaru.gtk_sesi',
                ])
                ->find($this->bookingId)
            : null;

        return view('livewire.gtk.admin.pemesanan.detail', [
            'detail' => $detail,
        ]);
    }
}
