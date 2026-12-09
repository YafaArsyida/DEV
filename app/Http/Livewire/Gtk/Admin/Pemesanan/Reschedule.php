<?php

namespace App\Http\Livewire\Gtk\Admin\Pemesanan;

use App\Models\GelarTuturKarya\Jadwal as JadwalModel;
use App\Models\GelarTuturKarya\Pemesanan as PemesananModel;
use App\Models\GelarTuturKarya\RiwayatPemesanan;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Reschedule extends Component
{
    public $bookingId = null;

    public $newSlotId = null;

    protected $listeners = [
        'loadPemesanan' => 'show',
    ];

    public function show($id): void
    {
        $booking = PemesananModel::query()->with('gtk_jadwal')->find($id);

        if (! $booking || ! $this->isActive($booking) || ! $booking->gtk_jadwal) {
            $this->notifyError('Hanya pemesanan aktif yang dapat diubah.');

            return;
        }

        $this->bookingId = $booking->gtk_pemesanan_id;
        $this->newSlotId = null;
        $this->dispatchBrowserEvent('show-modal', ['modalId' => 'ModalReschedule']);
    }

    public function confirm(): void
    {
        if (! $this->bookingId || ! $this->newSlotId) {
            $this->notifyError('Pilih kuota tujuan terlebih dahulu.');

            return;
        }

        $booking = PemesananModel::query()
            ->with(['gtk_jadwal.gtk_sesi.gtk_periode_jenjang'])
            ->find($this->bookingId);

        if (! $booking || ! $this->isActive($booking) || ! $booking->gtk_jadwal) {
            $this->notifyError('Pemesanan aktif tidak ditemukan.');

            return;
        }

        $newJadwal = JadwalModel::query()
            ->with(['gtk_sesi.gtk_periode_jenjang'])
            ->find($this->newSlotId);

        if (! $newJadwal || ! $newJadwal->gtk_sesi?->gtk_periode_jenjang) {
            $this->notifyError('Kuota tujuan tidak ditemukan.');

            return;
        }

        if ((int) $newJadwal->ms_kelas_id !== (int) $booking->gtk_jadwal->ms_kelas_id) {
            $this->notifyError('Kuota tujuan harus berada pada kelas yang sama.');

            return;
        }

        if ((int) $newJadwal->gtk_jadwal_id === (int) $booking->gtk_jadwal_id) {
            $this->notifyError('Pilih kuota yang berbeda dari jadwal saat ini.');

            return;
        }

        if ((int) $newJadwal->gtk_sesi->gtk_periode_jenjang->gtk_kegiatan_id !== (int) $booking->gtk_kegiatan_id) {
            $this->notifyError('Kuota tujuan tidak berada pada kegiatan yang sama.');

            return;
        }

        if ($newJadwal->gtk_pemesanan()->exists()) {
            $this->notifyError('Kuota tujuan sudah terisi.');

            return;
        }

        $oldJadwalId = $booking->gtk_jadwal_id;

        try {
            DB::transaction(function () use ($booking, $newJadwal, $oldJadwalId) {
                $booking->forceFill(['gtk_jadwal_id' => $newJadwal->gtk_jadwal_id])->save();

                RiwayatPemesanan::create([
                    'gtk_pemesanan_id' => $booking->gtk_pemesanan_id,
                    'gtk_jadwal_lama_id' => $oldJadwalId,
                    'gtk_jadwal_baru_id' => $newJadwal->gtk_jadwal_id,
                    'aksi' => 'PINDAH',
                    'keterangan' => 'Perubahan jadwal oleh '.(Auth::user()->nama ?? 'Admin'),
                    'created_by' => Auth::id(),
                    'created_at' => now(),
                ]);
            });
        } catch (QueryException $e) {
            $this->notifyError('Kuota tujuan tidak tersedia. Muat ulang data dan coba lagi.');

            return;
        }

        $this->notifySuccess('Jadwal siswa berhasil dipindahkan.');
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalReschedule']);
        $this->bookingId = null;
        $this->newSlotId = null;
        $this->emitTo('gtk.admin.pemesanan.index', 'refreshPemesanan');
    }

    public function render()
    {
        $booking = $this->bookingId
            ? PemesananModel::query()
                ->with(['ms_siswa' => fn ($query) => $query->withTrashed(), 'gtk_jadwal.ms_kelas', 'gtk_jadwal.gtk_sesi'])
                ->find($this->bookingId)
            : null;

        return view('livewire.gtk.admin.pemesanan.reschedule', [
            'booking' => $booking,
            'options' => $booking ? $this->availableSlots($booking) : [],
        ]);
    }

    private function availableSlots(PemesananModel $booking): array
    {
        $jadwal = $booking->gtk_jadwal;

        if (! $jadwal || ! $this->isActive($booking)) {
            return [];
        }

        return JadwalModel::query()
            ->with(['gtk_sesi.gtk_periode_jenjang'])
            ->where('ms_kelas_id', $jadwal->ms_kelas_id)
            ->where('gtk_jadwal_id', '!=', $jadwal->gtk_jadwal_id)
            ->whereHas('gtk_sesi.gtk_periode_jenjang', function ($query) use ($booking) {
                $query->where('gtk_kegiatan_id', $booking->gtk_kegiatan_id);
            })
            ->whereDoesntHave('gtk_pemesanan')
            ->get()
            ->sortBy(fn (JadwalModel $item) => ($item->gtk_sesi?->tanggal?->format('Y-m-d') ?? '9999-12-31').' '.($item->gtk_sesi?->jam_mulai ?? '99:99'))
            ->map(function (JadwalModel $item) {
                $sesi = $item->gtk_sesi;
                $tanggal = $sesi?->tanggal;

                return [
                    'id' => $item->gtk_jadwal_id,
                    'hari' => $tanggal?->locale('id')->translatedFormat('l') ?? '-',
                    'tanggal_label' => $tanggal?->locale('id')->translatedFormat('d M Y') ?? '-',
                    'sesi_nama' => $sesi ? 'Sesi '.$sesi->urutan : '-',
                    'jam' => $sesi ? substr($sesi->jam_mulai, 0, 5).' - '.substr($sesi->jam_selesai, 0, 5) : '-',
                ];
            })
            ->values()
            ->all();
    }

    private function isActive(PemesananModel $booking): bool
    {
        return strtoupper(trim((string) $booking->status)) === 'AKTIF';
    }

    private function notifySuccess(string $message): void
    {
        $this->dispatchBrowserEvent('alertify-success', ['message' => $message]);
    }

    private function notifyError(string $message): void
    {
        $this->dispatchBrowserEvent('alertify-error', ['message' => $message]);
    }
}
