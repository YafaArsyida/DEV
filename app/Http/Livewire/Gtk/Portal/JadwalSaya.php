<?php

namespace App\Http\Livewire\Gtk\Portal;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkPortal;
use Livewire\Component;

class JadwalSaya extends Component
{
    use InteractsWithGtkPortal;

    public function render()
    {
        $context = $this->requireStudentContext();
        $portal = $this->portal();
        $booking = $portal->bookingForStudent($context['siswa']['id'], (int) $context['kegiatan']['id']);
        $availableSlots = array_filter(
            $portal->slotsForStudent($context),
            static fn (array $slot) => $slot['status_key'] === 'tersedia'
        );

        return view('livewire.gtk.portal.jadwal-saya', $context + [
            'booking' => $booking,
            'slot' => $booking['slot'] ?? null,
            'bookingSuccess' => session()->pull('gtk_booking_success'),
            'changeOpen' => true,
            'selectionOpen' => true,
            'hasAvailableSlots' => count($availableSlots) > 0,
        ]);
    }
}
