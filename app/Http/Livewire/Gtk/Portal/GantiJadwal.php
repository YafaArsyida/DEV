<?php

namespace App\Http\Livewire\Gtk\Portal;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkDemo;
use Livewire\Component;

class GantiJadwal extends Component
{
    use InteractsWithGtkDemo;

    public $selectedDate = '';

    public $selectedSlotId = null;

    public function mount(): void
    {
        $store = $this->demo();
        $siswa = $this->requireStudent($store);
        $kegiatan = $store->kegiatanAktif();
        $booking = $store->activeBooking($siswa['id'], $kegiatan['id'] ?? null);

        if (! $booking) {
            $this->redirect(route('gtk.portal.pilih'));

            return;
        }

        $dates = $store->datesForJenjang($siswa['jenjang_id'], $kegiatan['id'] ?? null);
        $this->selectedDate = $dates[0] ?? '';
    }

    public function updatedSelectedDate(): void
    {
        $this->selectedSlotId = null;
    }

    public function selectSlot(string $slotId): void
    {
        $store = $this->demo();
        $siswa = $this->requireStudent($store);
        $slot = $store->slotById($slotId);

        if (! $slot || $slot['kelas_id'] !== $siswa['kelas_id']) {
            $this->notifyError('Slot tidak sesuai dengan kelas Anda.');

            return;
        }

        $availability = $store->checkSlotAvailable($slotId);

        if (! $availability['ok']) {
            $this->notifyError($availability['message']);

            return;
        }

        $this->selectedSlotId = $slotId;
    }

    public function confirm(): void
    {
        $store = $this->demo();
        $siswa = $this->requireStudent($store);
        $kegiatan = $store->kegiatanAktif();
        $booking = $store->activeBooking($siswa['id'], $kegiatan['id'] ?? null);

        if (! $booking) {
            $this->notifyError('Anda belum memiliki jadwal untuk diubah.');

            return;
        }

        if (! $store->isChangeOpen($kegiatan)) {
            $this->notifyError('Periode perubahan jadwal sedang tidak dibuka.');

            return;
        }

        if (! $this->selectedSlotId) {
            $this->notifyError('Pilih sesi tujuan terlebih dahulu.');

            return;
        }

        $result = $store->changeBooking($booking['id'], $this->selectedSlotId, $siswa['nama']);

        if (! $result['ok']) {
            $this->notifyError($result['message'].' Jadwal lama tetap berlaku.');

            return;
        }

        $this->notifySuccess($result['message']);
        $this->redirect(route('gtk.portal.jadwal'));
    }

    public function render()
    {
        $store = $this->demo();
        $siswa = $this->requireStudent($store);
        $kegiatan = $store->kegiatanAktif();
        $kegiatanId = $kegiatan['id'] ?? null;
        $booking = $store->activeBooking($siswa['id'], $kegiatanId);
        $dates = $store->datesForJenjang($siswa['jenjang_id'], $kegiatanId);

        if (! $this->selectedDate || ! in_array($this->selectedDate, $dates, true)) {
            $this->selectedDate = $dates[0] ?? '';
        }

        $currentSlotId = $booking['slot_id'] ?? null;

        $slots = array_values(array_filter(
            $store->decoratedSlots(),
            function (array $slot) use ($siswa, $kegiatanId, $currentSlotId) {
                return $slot['kelas_id'] === $siswa['kelas_id']
                    && $slot['kegiatan_id'] === $kegiatanId
                    && $slot['tanggal'] === $this->selectedDate
                    && $slot['id'] !== $currentSlotId;
            }
        ));

        usort($slots, static fn (array $a, array $b) => $a['sesi_id'] <=> $b['sesi_id']);

        $currentSlot = $currentSlotId ? $store->slotById($currentSlotId) : null;
        $selectedSlot = $this->selectedSlotId ? $store->slotById($this->selectedSlotId) : null;

        return view('livewire.gtk.portal.ganti-jadwal', [
            'siswa' => $siswa,
            'kelas' => $store->kelas($siswa['kelas_id']),
            'jenjang' => $store->jenjang($siswa['jenjang_id']),
            'kegiatan' => $kegiatan,
            'periode' => $store->periodeFor($siswa['jenjang_id'], $kegiatanId),
            'booking' => $booking ? $store->decorateBooking($booking) : null,
            'currentSlot' => $currentSlot ? $store->decorateSlot($currentSlot) : null,
            'dates' => $dates,
            'slots' => $slots,
            'changeOpen' => $store->isChangeOpen($kegiatan),
            'selectedSlot' => $selectedSlot ? $store->decorateSlot($selectedSlot) : null,
        ]);
    }
}
