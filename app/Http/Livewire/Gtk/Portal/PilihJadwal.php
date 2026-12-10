<?php

namespace App\Http\Livewire\Gtk\Portal;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkPortal;
use Livewire\Component;

class PilihJadwal extends Component
{
    use InteractsWithGtkPortal;

    public $selectedDate = '';

    public $selectedSlotId = null;

    public function mount(): void
    {
        $context = $this->requireStudentContext();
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
            $this->notifyError('Pilih salah satu sesi yang tersedia terlebih dahulu.');

            return;
        }

        $result = $this->portal()->createBooking($context['siswa']['id'], $this->selectedSlotId);

        if (! $result['ok']) {
            $this->notifyError($result['message']);
            $this->selectedSlotId = null;

            return;
        }

        $booking = $this->portal()->bookingForStudent($context['siswa']['id'], (int) $context['kegiatan']['id']);

        session()->flash('gtk_booking_success', [
            'type' => 'created',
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

        $slots = array_values(array_filter($allSlots, fn (array $slot) => $slot['tanggal'] === $this->selectedDate));
        $dateStats = [];
        foreach ($dates as $date) {
            $dateSlots = array_filter($allSlots, static fn (array $slot) => $slot['tanggal'] === $date);
            $dateStats[$date] = [
                'tersedia' => count(array_filter($dateSlots, static fn (array $slot) => $slot['status_key'] === 'tersedia')),
                'total' => count($dateSlots),
            ];
        }

        $availableSlots = array_filter($allSlots, static fn (array $slot) => $slot['status_key'] === 'tersedia');
        $selectedSlot = collect($allSlots)->firstWhere('id', (string) $this->selectedSlotId);

        return view('livewire.gtk.portal.pilih-jadwal', $context + [
            'booking' => $booking,
            'dates' => $dates,
            'dateStats' => $dateStats,
            'slots' => $slots,
            'selectionOpen' => true,
            'changeOpen' => true,
            'hasAvailableSlots' => count($availableSlots) > 0,
            'selectedSlot' => $selectedSlot,
        ]);
    }
}
