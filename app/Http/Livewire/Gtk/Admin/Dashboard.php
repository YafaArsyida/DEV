<?php

namespace App\Http\Livewire\Gtk\Admin;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkDemo;
use App\Services\Gtk\GtkDemoStore;
use Livewire\Component;

class Dashboard extends Component
{
    use InteractsWithGtkDemo;

    public function resetDemo(): void
    {
        GtkDemoStore::reset();
        $this->notifySuccess('State demo berhasil dikembalikan ke data awal.');
    }

    public function render()
    {
        $store = $this->demo();

        return view('livewire.gtk.admin.dashboard', [
            'stats' => $store->stats(),
            'perJenjang' => $store->statsPerJenjang(),
            'perHari' => $store->statsPerHari(),
            'recent' => $store->recents(6),
            'upcoming' => $store->upcomingSchedules(5),
            'kegiatan' => $store->kegiatanAktif(),
            'rekapSlot' => $store->rekapSlot(),
        ]);
    }
}
