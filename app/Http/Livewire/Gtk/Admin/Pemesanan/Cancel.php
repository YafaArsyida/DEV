<?php

namespace App\Http\Livewire\Gtk\Admin\Pemesanan;

use App\Models\GelarTuturKarya\Pemesanan as PemesananModel;
use App\Models\GelarTuturKarya\RiwayatPemesanan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Cancel extends Component
{
    public $bookingId = null;

    protected $listeners = [
        'loadPemesanan' => 'show',
    ];

    public function show($id): void
    {
        $booking = PemesananModel::query()->with('gtk_jadwal')->find($id);

        if (! $booking || ! $this->isActive($booking) || ! $booking->gtk_jadwal) {
            $this->notifyError('Hanya pemesanan aktif yang dapat dibatalkan.');

            return;
        }

        $this->bookingId = $booking->gtk_pemesanan_id;
        $this->dispatchBrowserEvent('show-modal', ['modalId' => 'ModalCancelPemesanan']);
    }

    public function confirm(): void
    {
        if (! $this->bookingId) {
            return;
        }

        $booking = PemesananModel::query()->find($this->bookingId);

        if (! $booking || ! $this->isActive($booking) || ! $booking->gtk_jadwal_id) {
            $this->notifyError('Pemesanan aktif tidak ditemukan.');

            return;
        }

        $oldJadwalId = $booking->gtk_jadwal_id;

        DB::transaction(function () use ($booking, $oldJadwalId) {
            $booking->forceFill([
                'status' => 'DIBATALKAN',
                'gtk_jadwal_id' => null,
            ])->save();

            RiwayatPemesanan::create([
                'gtk_pemesanan_id' => $booking->gtk_pemesanan_id,
                'gtk_jadwal_lama_id' => $oldJadwalId,
                'gtk_jadwal_baru_id' => null,
                'aksi' => 'BATAL',
                'keterangan' => 'Pembatalan oleh '.(Auth::user()->nama ?? 'Admin'),
                'created_by' => Auth::id(),
                'created_at' => now(),
            ]);
        });

        $this->dispatchBrowserEvent('alertify-success', ['message' => 'Pemesanan berhasil dibatalkan.']);
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalCancelPemesanan']);
        $this->bookingId = null;
        $this->emitTo('gtk.admin.pemesanan.index', 'refreshPemesanan');
    }

    public function render()
    {
        $booking = $this->bookingId
            ? PemesananModel::query()
                ->with([
                    'ms_siswa' => fn ($query) => $query->withTrashed(),
                    'gtk_jadwal.ms_kelas',
                    'gtk_jadwal.gtk_sesi',
                ])
                ->find($this->bookingId)
            : null;

        return view('livewire.gtk.admin.pemesanan.cancel', [
            'booking' => $booking,
        ]);
    }

    private function isActive(PemesananModel $booking): bool
    {
        return strtoupper(trim((string) $booking->status)) === 'AKTIF';
    }

    private function notifyError(string $message): void
    {
        $this->dispatchBrowserEvent('alertify-error', ['message' => $message]);
    }
}
