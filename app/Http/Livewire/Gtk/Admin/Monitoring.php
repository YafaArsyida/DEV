<?php

namespace App\Http\Livewire\Gtk\Admin;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkDemo;
use Livewire\Component;

class Monitoring extends Component
{
    use InteractsWithGtkDemo;

    public $kegiatan_id = 'KG-1';

    public $jenjang_id = '';

    public $tanggal = '';

    public $kelas_id = '';

    public $status = '';

    public $mode = 'tabel';

    public function mount(): void
    {
        $this->kegiatan_id = $this->demo()->kegiatanAktif()['id'] ?? 'KG-1';
    }

    public function setMode(string $mode): void
    {
        $this->mode = $mode === 'kalender' ? 'kalender' : 'tabel';
    }

    public function resetFilter(): void
    {
        $this->jenjang_id = '';
        $this->tanggal = '';
        $this->kelas_id = '';
        $this->status = '';
    }

    public function render()
    {
        $store = $this->demo();

        $rows = array_values(array_filter(
            $store->decoratedSlots(),
            function (array $slot) {
                if ($slot['kegiatan_id'] !== $this->kegiatan_id) {
                    return false;
                }
                if ($this->jenjang_id && $slot['jenjang_id'] !== $this->jenjang_id) {
                    return false;
                }
                if ($this->tanggal && $slot['tanggal'] !== $this->tanggal) {
                    return false;
                }
                if ($this->kelas_id && $slot['kelas_id'] !== $this->kelas_id) {
                    return false;
                }
                if ($this->status && $slot['status_key'] !== $this->status) {
                    return false;
                }

                return true;
            }
        ));

        usort($rows, static function (array $a, array $b) {
            return [$a['tanggal'], $a['kelas_id'], $a['sesi_id']] <=> [$b['tanggal'], $b['kelas_id'], $b['sesi_id']];
        });

        $summary = [
            'total' => count($rows),
            'terisi' => count(array_filter($rows, static fn (array $slot) => $slot['status_key'] === 'terisi')),
            'tersedia' => count(array_filter($rows, static fn (array $slot) => $slot['status_key'] === 'tersedia')),
            'nonaktif' => count(array_filter($rows, static fn (array $slot) => $slot['status_key'] === 'dinonaktifkan')),
        ];
        $summary['persentase'] = $summary['total'] > 0 ? round(($summary['terisi'] / $summary['total']) * 100, 1) : 0;

        $dates = array_values(array_unique(array_column($rows, 'tanggal')));
        sort($dates);

        $sessionIds = array_values(array_unique(array_column($rows, 'sesi_id')));
        sort($sessionIds);

        $calendar = [];
        foreach ($rows as $slot) {
            $calendar[$slot['tanggal']][$slot['sesi_id']][] = $slot;
        }

        $sessions = [];
        foreach ($sessionIds as $sessionId) {
            $sessions[$sessionId] = $store->sesi($sessionId);
        }

        return view('livewire.gtk.admin.monitoring', [
            'rows' => $rows,
            'summary' => $summary,
            'dates' => $dates,
            'sessions' => $sessions,
            'calendar' => $calendar,
            'kegiatanList' => $store->data['kegiatan'],
            'jenjangList' => $store->data['jenjang'],
            'kelasList' => $store->data['kelas'],
            'slotStats' => $store->rekapSlot(),
        ]);
    }
}
