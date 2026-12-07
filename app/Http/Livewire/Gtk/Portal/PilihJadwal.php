<?php

namespace App\Http\Livewire\Gtk\Portal;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkDemo;
use Livewire\Component;

class PilihJadwal extends Component
{
    use InteractsWithGtkDemo;

    public $selectedDate = '';

    public $selectedSlotId = null;

    public function mount(): void
    {
        $store = $this->demo();
        $siswa = $this->requireStudent($store);
        $kegiatan = $store->kegiatanAktif();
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

        if (! $store->isSelectionOpen($kegiatan)) {
            $this->notifyError('Periode pemilihan jadwal sedang tidak dibuka.');

            return;
        }

        if ($store->activeBooking($siswa['id'], $kegiatan['id'] ?? null)) {
            $this->notifyError('Anda sudah memiliki jadwal aktif. Gunakan menu Ganti Jadwal.');

            return;
        }

        if (! $this->selectedSlotId) {
            $this->notifyError('Pilih salah satu sesi yang tersedia terlebih dahulu.');

            return;
        }

        $result = $store->createBooking($siswa['id'], $this->selectedSlotId, $siswa['nama']);

        if (! $result['ok']) {
            $this->notifyError($result['message']);
            $this->selectedSlotId = null;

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

        $decorated = $store->decoratedSlots();

        $slots = array_values(array_filter(
            $decorated,
            function (array $slot) use ($siswa, $kegiatanId) {
                return $slot['kelas_id'] === $siswa['kelas_id']
                    && $slot['kegiatan_id'] === $kegiatanId
                    && $slot['tanggal'] === $this->selectedDate;
            }
        ));

        usort($slots, static fn (array $a, array $b) => $a['sesi_id'] <=> $b['sesi_id']);

        $dateStats = [];
        foreach ($dates as $date) {
            $dateSlots = array_values(array_filter(
                $decorated,
                static fn (array $slot) => $slot['kelas_id'] === $siswa['kelas_id']
                    && $slot['kegiatan_id'] === $kegiatanId
                    && $slot['tanggal'] === $date
            ));

            $dateStats[$date] = [
                'tersedia' => count(array_filter($dateSlots, static fn (array $slot) => $slot['status_key'] === 'tersedia')),
                'total' => count($dateSlots),
            ];
        }

        $availableSlots = $store->availableSlotsForStudent($siswa, $kegiatanId);
        $selectedSlot = $this->selectedSlotId ? $store->slotById($this->selectedSlotId) : null;

        return view('livewire.gtk.portal.pilih-jadwal', [
            'siswa' => $siswa,
            'kelas' => $store->kelas($siswa['kelas_id']),
            'jenjang' => $store->jenjang($siswa['jenjang_id']),
            'kegiatan' => $kegiatan,
            'periode' => $store->periodeFor($siswa['jenjang_id'], $kegiatanId),
            'booking' => $booking ? $store->decorateBooking($booking) : null,
            'dates' => $dates,
            'dateStats' => $dateStats,
            'slots' => $slots,
            'selectionOpen' => $store->isSelectionOpen($kegiatan),
            'hasAvailableSlots' => count($availableSlots) > 0,
            'selectedSlot' => $selectedSlot ? $store->decorateSlot($selectedSlot) : null,
        ]);
    }
}
