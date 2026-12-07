<?php

namespace App\Http\Livewire\Gtk\Portal;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkDemo;
use Livewire\Component;

class JadwalSaya extends Component
{
    use InteractsWithGtkDemo;

    public function render()
    {
        $store = $this->demo();
        $siswa = $this->requireStudent($store);
        $kegiatan = $store->kegiatanAktif();
        $kegiatanId = $kegiatan['id'] ?? null;
        $booking = $store->activeBooking($siswa['id'], $kegiatanId);
        $slot = $booking ? $store->slotById($booking['slot_id']) : null;
        $availableSlots = $store->availableSlotsForStudent($siswa, $kegiatanId);

        return view('livewire.gtk.portal.jadwal-saya', [
            'siswa' => $siswa,
            'kelas' => $store->kelas($siswa['kelas_id']),
            'jenjang' => $store->jenjang($siswa['jenjang_id']),
            'kegiatan' => $kegiatan,
            'periode' => $store->periodeFor($siswa['jenjang_id'], $kegiatanId),
            'booking' => $booking ? $store->decorateBooking($booking) : null,
            'slot' => $slot ? $store->decorateSlot($slot) : null,
            'changeOpen' => $store->isChangeOpen($kegiatan),
            'selectionOpen' => $store->isSelectionOpen($kegiatan),
            'hasAvailableSlots' => count($availableSlots) > 0,
        ]);
    }
}
