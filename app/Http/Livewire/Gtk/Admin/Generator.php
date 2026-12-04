<?php

namespace App\Http\Livewire\Gtk\Admin;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkDemo;
use Livewire\Component;

class Generator extends Component
{
    use InteractsWithGtkDemo;

    public $kegiatan_id = 'KG-1';

    public $jenjang_id = 'SD';

    public $tanggal = '2026-12-01';

    public $selectedKelas = [];

    public $selectedSesi = [1, 2, 3, 4];

    public $lastResult = null;

    public $filter_jenjang = '';

    public $filter_tanggal = '';

    public $filter_kelas = '';

    public function mount(): void
    {
        $store = $this->demo();
        $kegiatan = $store->kegiatanAktif();
        $this->kegiatan_id = $kegiatan['id'] ?? 'KG-1';
        $this->syncJenjang($store);
    }

    public function updatedJenjangId(): void
    {
        $this->syncJenjang($this->demo());
    }

    public function updatedKegiatanId(): void
    {
        $this->syncJenjang($this->demo());
    }

    protected function syncJenjang($store): void
    {
        $classes = $store->classesForJenjang($this->jenjang_id, $this->kegiatan_id);
        $this->selectedKelas = array_column($classes, 'id');

        $dates = $store->datesForJenjang($this->jenjang_id, $this->kegiatan_id);
        $this->tanggal = $dates[0] ?? $this->tanggal;
    }

    public function generate(): void
    {
        if (empty($this->selectedKelas) || empty($this->selectedSesi)) {
            $this->notifyError('Pilih minimal satu kelas dan satu sesi.');

            return;
        }

        if (! $this->tanggal) {
            $this->notifyError('Tanggal wajib dipilih.');

            return;
        }

        $store = $this->demo();
        $result = $store->generateSlots(
            $this->kegiatan_id,
            $this->jenjang_id,
            $this->tanggal,
            $this->selectedKelas,
            $this->selectedSesi
        );

        $this->lastResult = $result;

        if ($result['created'] > 0) {
            $this->notifySuccess($result['created'].' slot baru berhasil dibuat. '.$result['skipped'].' slot sudah ada dan dipertahankan.');
        } else {
            $this->notifySuccess('Tidak ada slot baru. '.$result['skipped'].' slot sudah tersedia sebelumnya.');
        }
    }

    public function toggleSlot(string $slotId): void
    {
        $result = $this->demo()->toggleSlot($slotId);

        if ($result['ok']) {
            $this->notifySuccess($result['message']);
        } else {
            $this->notifyError($result['message']);
        }
    }

    public function render()
    {
        $store = $this->demo();
        $classes = $store->classesForJenjang($this->jenjang_id, $this->kegiatan_id);
        $sessions = array_values(array_filter($store->data['sesi'], static fn (array $sesi) => $sesi['aktif']));
        $dates = $store->datesForJenjang($this->jenjang_id, $this->kegiatan_id);

        $preview = [];
        $seen = [];

        foreach ($this->selectedKelas as $kelasId) {
            $kelas = $store->kelas($kelasId);
            if (! $kelas) {
                continue;
            }

            foreach ($this->selectedSesi as $sesiId) {
                $sesi = $store->sesi($sesiId);
                if (! $sesi) {
                    continue;
                }

                $slotId = \App\Services\Gtk\GtkDemoStore::slotKeyFor($this->kegiatan_id, $kelasId, $this->tanggal, $sesiId);
                $preview[] = [
                    'kelas_id' => $kelasId,
                    'kelas_nama' => $kelas['nama'],
                    'sesi_id' => (int) $sesiId,
                    'sesi_nama' => $sesi['nama'],
                    'jam' => \App\Services\Gtk\GtkDemoStore::formatJam($sesi['jam_mulai']).' - '.\App\Services\Gtk\GtkDemoStore::formatJam($sesi['jam_selesai']),
                    'exists' => $store->slotById($slotId) !== null,
                ];
            }
        }

        $resultSlots = array_values(array_filter(
            $store->decoratedSlots(),
            function (array $slot) {
                if ($slot['kegiatan_id'] !== $this->kegiatan_id) {
                    return false;
                }
                if ($this->filter_jenjang && $slot['jenjang_id'] !== $this->filter_jenjang) {
                    return false;
                }
                if ($this->filter_tanggal && $slot['tanggal'] !== $this->filter_tanggal) {
                    return false;
                }
                if ($this->filter_kelas && $slot['kelas_id'] !== $this->filter_kelas) {
                    return false;
                }

                return true;
            }
        ));

        usort($resultSlots, static function (array $a, array $b) {
            return [$a['tanggal'], $a['kelas_id'], $a['sesi_id']] <=> [$b['tanggal'], $b['kelas_id'], $b['sesi_id']];
        });

        return view('livewire.gtk.admin.generator', [
            'classes' => $classes,
            'sessions' => $sessions,
            'dates' => $dates,
            'preview' => $preview,
            'previewCount' => count($preview),
            'resultSlots' => array_slice($resultSlots, 0, 400),
            'resultCount' => count($resultSlots),
            'kegiatanList' => $store->data['kegiatan'],
            'jenjangList' => $store->data['jenjang'],
            'kelasList' => $store->data['kelas'],
            'slotStats' => $store->rekapSlot(),
        ]);
    }
}
