<?php

namespace App\Http\Livewire\Gtk\Portal;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkDemo;
use Livewire\Component;

class Dashboard extends Component
{
    use InteractsWithGtkDemo;

    public function render()
    {
        $store = $this->demo();
        $siswa = $this->currentStudent($store);
        $kegiatan = $store->kegiatanAktif();
        $booking = $store->activeBooking($siswa['id'], $kegiatan['id'] ?? null);
        $slot = $booking ? $store->slotById($booking['slot_id']) : null;

        return view('livewire.gtk.portal.dashboard', [
            'siswa' => $siswa,
            'kelas' => $store->kelas($siswa['kelas_id']),
            'jenjang' => $store->jenjang($siswa['jenjang_id']),
            'kegiatan' => $kegiatan,
            'booking' => $booking ? $store->decorateBooking($booking) : null,
            'slot' => $slot ? $store->decorateSlot($slot) : null,
            'selectionOpen' => $store->isSelectionOpen($kegiatan),
            'changeOpen' => $store->isChangeOpen($kegiatan),
        ]);
    }
}
