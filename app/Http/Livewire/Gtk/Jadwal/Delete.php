<?php

namespace App\Http\Livewire\Gtk\Jadwal;

use App\Models\GelarTuturKarya\Jadwal as JadwalModel;
use App\Models\TahunAjar;
use Livewire\Component;

class Delete extends Component
{
    public $selectedTahunAjar = null;

    public $jadwalId = null;

    public $kegiatanNama = null;

    public $jenjangNama = null;

    public $kelasNama = null;

    public $tanggalLabel = null;

    public $jamLabel = null;

    public $nomorSlot = null;

    public $isBooked = false;

    protected $listeners = [
        'parameterUpdated' => 'updateParameters',
        'confirmDeleteJadwal' => 'confirmDelete',
    ];

    public function mount(): void
    {
        $this->selectedTahunAjar = $this->firstActiveTahunAjarId();
    }

    public function updateParameters($jenjangId = null, $tahunAjarId = null): void
    {
        $this->selectedTahunAjar = $this->activeTahunAjarId($tahunAjarId);
        $this->resetData();
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalDeleteJadwal']);
    }

    public function confirmDelete($jadwalId): void
    {
        $jadwal = $this->findJadwal($jadwalId);

        if (! $jadwal) {
            $this->notifyNotFound();

            return;
        }

        $this->jadwalId = $jadwal->gtk_jadwal_id;
        $this->kegiatanNama = $jadwal->gtk_sesi->gtk_periode_jenjang->gtk_kegiatan->nama_kegiatan ?? '-';
        $this->jenjangNama = $jadwal->gtk_sesi->gtk_periode_jenjang->ms_jenjang->nama_jenjang ?? '-';
        $this->kelasNama = $jadwal->ms_kelas->nama_kelas ?? '-';
        $this->tanggalLabel = $jadwal->gtk_sesi?->tanggal?->locale('id')->translatedFormat('d F Y') ?? '-';
        $this->jamLabel = $jadwal->gtk_sesi
            ? substr($jadwal->gtk_sesi->jam_mulai, 0, 5).' - '.substr($jadwal->gtk_sesi->jam_selesai, 0, 5)
            : '-';
        $this->nomorSlot = $jadwal->nomor_slot;
        $this->isBooked = $jadwal->gtk_pemesanan()->exists();
    }

    public function deleteJadwal(): void
    {
        $jadwal = $this->findJadwal($this->jadwalId);

        if (! $jadwal) {
            $this->notifyNotFound();

            return;
        }

        // Pemeriksaan ulang di sisi server: kuota yang memiliki pemesanan
        // tidak boleh dihapus meskipun tombol di UI sudah dinonaktifkan.
        if ($jadwal->gtk_pemesanan()->exists()) {
            $this->dispatchBrowserEvent('alertify-error', [
                'message' => 'Kuota ini sudah memiliki pemesanan sehingga tidak dapat dihapus.',
            ]);
            $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalDeleteJadwal']);

            return;
        }

        $jadwal->delete();

        $this->resetData();
        $this->dispatchBrowserEvent('hide-modal', ['modalId' => 'ModalDeleteJadwal']);
        $this->dispatchBrowserEvent('alertify-success', ['message' => 'Kuota jadwal berhasil dihapus.']);
        $this->emit('refreshJadwal');
    }

    public function render()
    {
        return view('livewire.gtk.jadwal.delete');
    }

    private function findJadwal($jadwalId): ?JadwalModel
    {
        if (! $jadwalId || ! $this->selectedTahunAjar) {
            return null;
        }

        return JadwalModel::query()
            ->with([
                'ms_kelas',
                'gtk_sesi.gtk_periode_jenjang.ms_jenjang',
                'gtk_sesi.gtk_periode_jenjang.gtk_kegiatan',
            ])
            ->whereKey($jadwalId)
            ->whereHas('gtk_sesi.gtk_periode_jenjang.gtk_kegiatan', function ($query) {
                $query->where('ms_tahun_ajar_id', $this->selectedTahunAjar)
                    ->whereNull('deleted_at');
            })
            ->first();
    }

    private function resetData(): void
    {
        $this->jadwalId = null;
        $this->kegiatanNama = null;
        $this->jenjangNama = null;
        $this->kelasNama = null;
        $this->tanggalLabel = null;
        $this->jamLabel = null;
        $this->nomorSlot = null;
        $this->isBooked = false;
    }

    private function notifyNotFound(): void
    {
        $this->dispatchBrowserEvent('alertify-error', [
            'message' => 'Kuota jadwal tidak ditemukan pada tahun ajar yang dipilih.',
        ]);
    }

    private function firstActiveTahunAjarId()
    {
        return TahunAjar::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->orderBy('urutan')
            ->value('ms_tahun_ajar_id');
    }

    private function activeTahunAjarId($id)
    {
        return TahunAjar::query()
            ->where('status', 'Aktif')
            ->whereNull('deleted_at')
            ->whereKey($id)
            ->value('ms_tahun_ajar_id');
    }
}
