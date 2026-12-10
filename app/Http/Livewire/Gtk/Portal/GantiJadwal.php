<?php

namespace App\Http\Livewire\Gtk\Portal;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkPortal;
use Livewire\Component;

class GantiJadwal extends Component
{
    use InteractsWithGtkPortal;

    public $selectedDate = '';

    public $selectedSlotId = null;

    public function mount(): void
    {
        $context = $this->requireStudentContext();
        $booking = $this->portal()->bookingForStudent($context['siswa']['id'], (int) $context['kegiatan']['id']);

        if (! $booking) {
            $this->redirect(route('gtk.portal.pilih'));

            return;
        }

        $this->selectedDate = $this->portal()->datesForStudent($context)[0] ?? '';
    }

    public function updatedSelectedDate(): void
    {
        $this->selectedSlotId = null;
    }

    public function selectSlot(string $slotId): void
    {
        $context = $this->requireStudentContext();
        $slot = $this->portal()->slotForStudent($context, $slotId);

        if (! $slot || $slot['status_key'] !== 'tersedia') {
            $this->notifyError('Slot tidak sesuai dengan kelas Anda.');

            return;
        }

        $this->selectedSlotId = $slotId;
    }

    public function confirm(): void
    {
        $context = $this->requireStudentContext();

        if (! $this->selectedSlotId) {
            $this->notifyError('Pilih sesi tujuan terlebih dahulu.');

            return;
        }

        $result = $this->portal()->changeBooking($context['siswa']['id'], $this->selectedSlotId);

        if (! $result['ok']) {
            $this->notifyError($result['message'].' Jadwal lama tetap berlaku.');

            return;
        }

        $booking = $this->portal()->bookingForStudent($context['siswa']['id'], (int) $context['kegiatan']['id']);

        session()->flash('gtk_booking_success', [
            'type' => 'changed',
            'message' => $result['message'],
            'booking_id' => $booking['id'] ?? null,
            'hari' => $booking['hari'] ?? null,
            'tanggal' => $booking['tanggal'] ?? null,
            'sesi_nama' => $booking['sesi_nama'] ?? null,
            'jam' => $booking['jam'] ?? null,
        ]);

        $this->redirect(route('gtk.portal.jadwal'));
    }

    public function render()
    {
        $context = $this->requireStudentContext();
        $portal = $this->portal();
        $siswa = $context['siswa'];
        $booking = $portal->bookingForStudent($siswa['id'], (int) $context['kegiatan']['id']);
        $allSlots = $portal->slotsForStudent($context);
        $dates = array_values(array_unique(array_column($allSlots, 'tanggal')));

        if (! $this->selectedDate || ! in_array($this->selectedDate, $dates, true)) {
            $this->selectedDate = $dates[0] ?? '';
        }

        $currentSlotId = $booking['slot_id'] ?? null;
        $slots = array_values(array_filter(
            $allSlots,
            fn (array $slot) => $slot['tanggal'] === $this->selectedDate
                && $slot['id'] !== $currentSlotId
        ));
        $currentSlot = $booking['slot'] ?? null;
        $selectedSlot = collect($allSlots)->firstWhere('id', (string) $this->selectedSlotId);

        return view('livewire.gtk.portal.ganti-jadwal', $context + [
            'booking' => $booking,
            'currentSlot' => $currentSlot,
            'dates' => $dates,
            'slots' => $slots,
            'changeOpen' => true,
            'selectedSlot' => $selectedSlot,
        ]);
    }
}
