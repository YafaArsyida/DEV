<?php

namespace App\Http\Livewire\Gtk\Admin;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkDemo;
use Livewire\Component;

class Rekap extends Component
{
    use InteractsWithGtkDemo;

    public $jenjang_id = '';

    public function render()
    {
        $store = $this->demo();

        $perKelas = array_values(array_filter(
            $store->rekapPerKelas(),
            fn (array $row) => $this->jenjang_id === '' || $row['jenjang_id'] === $this->jenjang_id
        ));

        $selected = $store->selectedStudents();
        $unselected = $store->unselectedStudents();

        if ($this->jenjang_id !== '') {
            $selected = array_values(array_filter($selected, fn (array $row) => $row['jenjang_id'] === $this->jenjang_id));
            $unselected = array_values(array_filter($unselected, fn (array $row) => $row['jenjang_id'] === $this->jenjang_id));
        }

        return view('livewire.gtk.admin.rekap', [
            'stats' => $store->stats(),
            'perJenjang' => $store->rekapPerJenjang(),
            'perKelas' => $perKelas,
            'perTanggal' => $store->rekapPerTanggal(),
            'selected' => $selected,
            'unselected' => $unselected,
            'slotStats' => $store->rekapSlot(),
            'jenjangList' => $store->data['jenjang'],
            'kegiatan' => $store->kegiatanAktif(),
        ]);
    }
}
