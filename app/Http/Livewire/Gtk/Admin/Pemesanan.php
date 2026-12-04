<?php

namespace App\Http\Livewire\Gtk\Admin;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkDemo;
use Livewire\Component;

class Pemesanan extends Component
{
    use InteractsWithGtkDemo;

    public $search = '';

    public $jenjang_id = '';

    public $kelas_id = '';

    public $tanggal = '';

    public $status = '';

    public $detailId = null;

    public $rescheduleId = null;

    public $newSlotId = null;

    public $cancelId = null;

    public function resetFilter(): void
    {
        $this->search = '';
        $this->jenjang_id = '';
        $this->kelas_id = '';
        $this->tanggal = '';
        $this->status = '';
    }

    public function showDetail(string $id): void
    {
        $this->detailId = $id;
        $this->dispatchBrowserEvent('show-modal', ['modalId' => 'ModalDetailPemesanan']);
    }

    public function openReschedule(string $id): void
    {
        $booking = $this->demo()->bookingById($id);

        if (! $booking || $booking['status'] !== 'Aktif') {
            $this->notifyError('Hanya pemesanan aktif yang dapat diubah.');

            return;
        }

        $this->rescheduleId = $id;
        $this->newSlotId = null;
        $this->dispatchBrowserEvent('show-modal', ['modalId' => 'ModalReschedule']);
    }

    public function confirmReschedule(): void
    {
        if (! $this->rescheduleId || ! $this->newSlotId) {
            $this->notifyError('Pilih slot tujuan terlebih dahulu.');

            return;
        }

        $result = $this->demo()->changeBooking($this->rescheduleId, $this->newSlotId, 'Admin GTK');

        if (! $result['ok']) {
            $this->notifyError($result['message']);

            return;
        }

        $this->notifySuccess('Jadwal siswa berhasil dipindahkan oleh admin.');
        $this->closeModal('ModalReschedule');
        $this->rescheduleId = null;
        $this->newSlotId = null;
    }

    public function openCancel(string $id): void
    {
        $booking = $this->demo()->bookingById($id);

        if (! $booking || $booking['status'] !== 'Aktif') {
            $this->notifyError('Hanya pemesanan aktif yang dapat dibatalkan.');

            return;
        }

        $this->cancelId = $id;
        $this->dispatchBrowserEvent('show-modal', ['modalId' => 'ModalCancelPemesanan']);
    }

    public function confirmCancel(): void
    {
        if (! $this->cancelId) {
            return;
        }

        $result = $this->demo()->cancelBooking($this->cancelId, 'Admin GTK');

        if (! $result['ok']) {
            $this->notifyError($result['message']);

            return;
        }

        $this->notifySuccess($result['message']);
        $this->closeModal('ModalCancelPemesanan');
        $this->cancelId = null;
    }

    public function render()
    {
        $store = $this->demo();
        $search = mb_strtolower(trim($this->search));

        $rows = array_values(array_filter(
            $store->pemesananRows(),
            function (array $row) use ($search) {
                if ($search !== '' && ! str_contains(mb_strtolower($row['siswa_nama'].' '.$row['nomor_induk']), $search)) {
                    return false;
                }
                if ($this->jenjang_id && $row['jenjang_id'] !== $this->jenjang_id) {
                    return false;
                }
                if ($this->kelas_id && $row['kelas_id'] !== $this->kelas_id) {
                    return false;
                }
                if ($this->tanggal && $row['tanggal'] !== $this->tanggal) {
                    return false;
                }
                if ($this->status && $row['status_key'] !== $this->status) {
                    return false;
                }

                return true;
            }
        ));

        $detail = $this->detailId ? $store->bookingById($this->detailId) : null;
        $detail = $detail ? $store->decorateBooking($detail) : null;

        $reschedule = $this->rescheduleId ? $store->bookingById($this->rescheduleId) : null;
        $rescheduleOptions = [];

        if ($reschedule) {
            $rescheduleOptions = array_values(array_filter(
                $store->decoratedSlots(),
                function (array $slot) use ($reschedule) {
                    return $slot['kelas_id'] === $reschedule['kelas_id']
                        && $slot['kegiatan_id'] === $reschedule['kegiatan_id']
                        && $slot['status_key'] === 'tersedia'
                        && $slot['id'] !== $reschedule['slot_id'];
                }
            ));
        }

        $cancel = $this->cancelId ? $store->bookingById($this->cancelId) : null;
        $cancel = $cancel ? $store->decorateBooking($cancel) : null;

        return view('livewire.gtk.admin.pemesanan', [
            'rows' => $rows,
            'detail' => $detail,
            'reschedule' => $reschedule ? $store->decorateBooking($reschedule) : null,
            'rescheduleOptions' => $rescheduleOptions,
            'cancelRow' => $cancel,
            'jenjangList' => $store->data['jenjang'],
            'kelasList' => $store->data['kelas'],
            'dates' => array_values(array_unique(array_column($store->data['slots'], 'tanggal'))),
            'summary' => [
                'total' => count($rows),
                'aktif' => count(array_filter($rows, static fn (array $row) => $row['status_key'] === 'aktif')),
                'dipindahkan' => count(array_filter($rows, static fn (array $row) => $row['status_key'] === 'dipindahkan')),
                'dibatalkan' => count(array_filter($rows, static fn (array $row) => $row['status_key'] === 'dibatalkan')),
            ],
        ]);
    }
}
