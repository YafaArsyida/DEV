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
        $siswa = $this->requireStudent($store);
        $kegiatan = $store->kegiatanAktif();
        $kegiatanId = $kegiatan['id'] ?? null;
        $booking = $store->activeBooking($siswa['id'], $kegiatanId);
        $slot = $booking ? $store->slotById($booking['slot_id']) : null;

        $availableSlots = $store->availableSlotsForStudent($siswa, $kegiatanId);

        $periode = $store->periodeFor($siswa['jenjang_id'], $kegiatanId);

        return view('livewire.gtk.portal.dashboard', [
            'siswa' => $siswa,
            'kelas' => $store->kelas($siswa['kelas_id']),
            'jenjang' => $store->jenjang($siswa['jenjang_id']),
            'kegiatan' => $kegiatan,
            'periode' => $periode,
            'booking' => $booking ? $store->decorateBooking($booking) : null,
            'slot' => $slot ? $store->decorateSlot($slot) : null,
            'selectionOpen' => $store->isSelectionOpen($kegiatan),
            'changeOpen' => $store->isChangeOpen($kegiatan),
            'hasAvailableSlots' => count($availableSlots) > 0,
            'availableSlotCount' => count($availableSlots),
            'hasSchedule' => $booking !== null,
        ]);
    }
}
